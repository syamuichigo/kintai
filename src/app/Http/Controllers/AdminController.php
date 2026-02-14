<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AdminAttendanceRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\User;
use App\Models\AttendanceRequest;

class AdminController extends Controller
{
    /**
     * 管理者ログインページを表示
     */
    public function admin()
    {
        return view('admin');
    }

    /**
     * 管理者一覧ページを表示
     */
    public function adminList(Request $request)
    {
        $date = $request->input('date') 
            ? Carbon::parse($request->input('date')) 
            : now();
        
        $prevDate = $date->copy()->subDay();
        $nextDate = $date->copy()->addDay();
        
        $attendances = Attendance::with('user')
            ->whereDate('date', $date->format('Y-m-d'))
            ->get()
            ->map(function ($attendance) use ($date) {
                $totalMinutes = 0;
                if ($attendance->start_time && $attendance->end_time) {
                    $startDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time);
                    $endDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time);
                    $totalMinutes = $endDateTime->diffInMinutes($startDateTime) - ($attendance->rest_minutes ?? 0);
                }
                
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;
                $totalTime = sprintf('%d:%02d', $hours, $minutes);
                
                $restHours = floor(($attendance->rest_minutes ?? 0) / 60);
                $restMins = ($attendance->rest_minutes ?? 0) % 60;
                $restTime = sprintf('%d:%02d', $restHours, $restMins);
                
                return [
                    'id' => $attendance->id,
                    'user_name' => $attendance->user->name,
                    'start_time' => $attendance->start_time ? Carbon::parse($attendance->start_time)->format('H:i') : '-',
                    'end_time' => $attendance->end_time ? Carbon::parse($attendance->end_time)->format('H:i') : '-',
                    'rest_time' => $restTime,
                    'total_time' => $totalTime,
                ];
            });
        
        return view('admin-list', [
            'today' => $date,
            'prevDate' => $prevDate,
            'nextDate' => $nextDate,
            'attendances' => $attendances,
        ]);
    }

    /**
     * スタッフ一覧ページを表示
     */
    public function staffList()
    {
        $staffs = User::where('role', '!=', 'admin')->get();
        
        return view('staff', [
            'staffs' => $staffs,
        ]);
    }

    /**
     * スタッフ詳細ページを表示
     */
    public function staffDetail(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $monthParam = $request->input('month');
        $currentMonth = $monthParam 
            ? Carbon::parse($monthParam . '-01')
            : Carbon::now()->startOfMonth();
        
        $prevMonth = $currentMonth->copy()->subMonth();
        $nextMonth = $currentMonth->copy()->addMonth();
        
        $startDate = $currentMonth->copy()->startOfMonth();
        $endDate = $currentMonth->copy()->endOfMonth();
        
        $attendances = Attendance::where('user_id', $id)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get()
            ->keyBy(function ($attendance) {
                return $attendance->date->format('Y-m-d');
            });
        
        $daysData = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $dateKey = $currentDate->format('Y-m-d');
            $attendance = $attendances->get($dateKey);
            
            $dayOfWeek = $currentDate->format('w');
            $dayName = ['日', '月', '火', '水', '木', '金', '土'][$dayOfWeek];
            
            $dayData = [
                'date' => $currentDate->format('j'),
                'day_name' => $dayName,
                'attendance' => null,
            ];
            
            if ($attendance) {
                $totalMinutes = 0;
                if ($attendance->start_time && $attendance->end_time) {
                    $startDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time);
                    $endDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time);
                    $totalMinutes = $endDateTime->diffInMinutes($startDateTime) - ($attendance->rest_minutes ?? 0);
                }
                
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;
                $totalTime = sprintf('%d:%02d', $hours, $minutes);
                
                $restHours = floor(($attendance->rest_minutes ?? 0) / 60);
                $restMins = ($attendance->rest_minutes ?? 0) % 60;
                $restTime = sprintf('%d:%02d', $restHours, $restMins);
                
                $dayData['attendance'] = [
                    'id' => $attendance->id,
                    'start_time' => $attendance->start_time ? Carbon::parse($attendance->start_time)->format('H:i') : '',
                    'end_time' => $attendance->end_time ? Carbon::parse($attendance->end_time)->format('H:i') : '',
                    'rest_time' => $restTime,
                    'total_time' => $totalTime,
                ];
            }
            
            $daysData[] = $dayData;
            $currentDate->addDay();
        }
        
        return view('staff-detail', [
            'user' => $user,
            'currentMonth' => $currentMonth,
            'prevMonth' => $prevMonth,
            'nextMonth' => $nextMonth,
            'daysData' => $daysData,
        ]);
    }

    /**
     * 勤怠詳細ページを表示
     */
    public function adminDetail($id)
    {
        $attendance = Attendance::with('user')->findOrFail($id);
        
        $restTimes = [];
        
        if ($attendance->rest_minutes > 0) {
            $restStart = Carbon::parse('12:00');
            $restEnd = $restStart->copy()->addMinutes($attendance->rest_minutes);
            
            $restTimes[0] = [
                'start' => $restStart->format('H:i'),
                'end' => $restEnd->format('H:i'),
            ];
            
            $restTimes[1] = [
                'start' => '',
                'end' => '',
            ];
        } else {
            $restTimes[0] = ['start' => '', 'end' => ''];
            $restTimes[1] = ['start' => '', 'end' => ''];
        }
        
        return view('admin-detail', [
            'attendance' => $attendance,
            'user' => $attendance->user,
            'restTimes' => $restTimes,
        ]);
    }

    /**
     * 勤怠詳細を更新
     */
    public function adminDetailUpdate(AdminAttendanceRequest $request, $id)
    {
        $attendance = Attendance::findOrFail($id);
        if ($request->filled("start_time")) {
            $attendance->start_time = $request->start_time;
        }
        if ($request->filled("end_time")) {
            $attendance->end_time = $request->end_time;
        }

        $restMinutes = 0;

        if ($request->filled("rest_start_time") && $request->filled("rest_end_time")) {
            $restStart = Carbon::parse($request->rest_start_time);
            $restEnd = Carbon::parse($request->rest_end_time);
            $restMinutes += $restStart->diffInMinutes($restEnd);
        }
        
        if ($request->has("remarks")) {
            $attendance->detail = $request->remarks ?? "";
        }
        if ($request->filled('rest_start_time') && $request->filled('rest_end_time')) {
            $restStart = Carbon::parse($request->rest_start_time);
            $restEnd = Carbon::parse($request->rest_end_time);
            $restMinutes += $restStart->diffInMinutes($restEnd);
        }
        
        if ($request->filled('rest2_start_time') && $request->filled('rest2_end_time')) {
            $restMinutes += $rest2Start->diffInMinutes($rest2End);
        }
        
        $attendance->rest_minutes = $restMinutes;
        
        $attendance->save();
        
        return redirect()->route('admin-list', ['date' => $attendance->date->format('Y-m-d')])
            ->with('success', '勤怠情報を更新しました。');
    }

    /**
     * 申請一覧ページを表示
     */
    public function adminFixes(Request $request)
    {
        $activeTab = $request->input("tab", "pending");

        $pendingRequests = AttendanceRequest::with(["user", "attendance"])
            ->where("approval_status", AttendanceRequest::STATUS_PENDING)
            ->orderBy("created_at", "desc")
            ->get()
            ->map(function ($request) {
                return [
                    "id" => $request->id,
                    "user_name" => $request->user->name,
                    "target_date" => $request->attendance->date->format("Y/m/d"),
                    "reason" => $request->reason,
                    "requested_date" => $request->created_at->format("Y/m/d"),
                    "approval_status" => $request->approval_status,
                    "status" => $request->approval_status === 0 ? "承認待ち" : ($request->approval_status === 1 ? "承認済み" : "-"),
                ];
            })
            ->toArray();

        $approvedRequests = AttendanceRequest::with(['user', 'attendance'])
            ->where('approval_status', AttendanceRequest::STATUS_APPROVED)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'user_name' => $request->user->name,
                    'target_date' => $request->attendance->date->format('Y/m/d'),
                    'reason' => $request->reason,
                    'requested_date' => $request->created_at->format('Y/m/d'),
                    'approval_status' => $request->approval_status,
                    'status' => $request->approval_status === 0 ? '承認待ち' : ($request->approval_status === 1 ? '承認済み' : '-'),
                ];
            })
            ->toArray();

        return view('admin-fixes', [
            'pendingRequests' => $pendingRequests,
            'approvedRequests' => $approvedRequests,
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * 申請詳細ページを表示
     */
    public function adminFixesDetail($id)
    {
        $attendanceRequest = AttendanceRequest::with(['user', 'attendance'])->findOrFail($id);
        
        $restMinutes = $attendanceRequest->requested_rest_minutes ?? 0;
        
        $restStart = null;
        $restEnd = null;
        if ($restMinutes > 0) {
            $restStart = Carbon::parse('12:00');
            $restEnd = $restStart->copy()->addMinutes($restMinutes);
        }
        
        return view('fixes-detail', [
            'attendanceRequest' => $attendanceRequest,
            'attendance' => $attendanceRequest->attendance,
            'user' => $attendanceRequest->user,
            'restStart' => $restStart ? $restStart->format('H:i') : null,
            'restEnd' => $restEnd ? $restEnd->format('H:i') : null,
            'restStart2' => null,
            'restEnd2' => null,
        ]);
    }

    /**
     * 申請を承認
     */
    public function adminFixesApprove(Request $request, $attendance_correct_request_id)
    {
        try {
            DB::beginTransaction();
            
            $attendanceRequest = AttendanceRequest::with(['attendance'])->findOrFail($attendance_correct_request_id);
            
            if ($attendanceRequest->approval_status === AttendanceRequest::STATUS_APPROVED) {
                DB::rollBack();
                return redirect()->route('admin-fixes-detail', $attendance_correct_request_id)
                    ->with('error', 'この申請は既に承認されています。');
            }
            
            $attendance = $attendanceRequest->attendance;
            if (!$attendance) {
                DB::rollBack();
                return redirect()->route('admin-fixes-detail', $attendance_correct_request_id)
                    ->with('error', '関連する勤怠情報が見つかりません。');
            }
            
            $attendance->start_time = $attendanceRequest->requested_start_time;
            $attendance->end_time = $attendanceRequest->requested_end_time;
            $attendance->rest_minutes = $attendanceRequest->requested_rest_minutes;
            $attendance->status = Attendance::STATUS_APPROVED;
            
            if ($attendanceRequest->reason) {
                $attendance->detail = $attendanceRequest->reason;
            }
            
            $attendance->save();
            
            $attendanceRequest->approval_status = AttendanceRequest::STATUS_APPROVED;
            $attendanceRequest->approved_by = Auth::id();
            $attendanceRequest->save();
            
            DB::commit();
            
            return redirect()->route('request.index')
                ->with('success', '申請を承認しました。勤怠データを更新しました。');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('admin-fixes-detail', $attendance_correct_request_id)
                ->with('error', '承認処理中にエラーが発生しました: ' . $e->getMessage());
        }
    }

    /**
     * スタッフ詳細のCSV出力
     */
    public function staffDetailExport(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $monthParam = $request->input('month');
        $currentMonth = $monthParam 
            ? Carbon::parse($monthParam . '-01')
            : Carbon::now()->startOfMonth();
        
        $startDate = $currentMonth->copy()->startOfMonth();
        $endDate = $currentMonth->copy()->endOfMonth();
        
        $attendances = Attendance::where('user_id', $id)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get()
            ->keyBy(function ($attendance) {
                return $attendance->date->format('Y-m-d');
            });
        
        $csvData = [];
        $csvData[] = ['日付', '曜日', '出勤', '退勤', '休憩', '合計'];
        
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dateKey = $currentDate->format('Y-m-d');
            $attendance = $attendances->get($dateKey);
            
            $dayOfWeek = $currentDate->format('w');
            $dayName = ['日', '月', '火', '水', '木', '金', '土'][$dayOfWeek];
            
            $dateStr = $currentDate->format('Y/m/d');
            $startTime = '';
            $endTime = '';
            $restTime = '';
            $totalTime = '';
            
            if ($attendance) {
                $startTime = $attendance->start_time ? Carbon::parse($attendance->start_time)->format('H:i') : '';
                $endTime = $attendance->end_time ? Carbon::parse($attendance->end_time)->format('H:i') : '';
                
                if ($attendance->rest_minutes > 0) {
                    $restHours = floor($attendance->rest_minutes / 60);
                    $restMins = $attendance->rest_minutes % 60;
                    $restTime = sprintf('%d:%02d', $restHours, $restMins);
                }
                
                if ($attendance->start_time && $attendance->end_time) {
                    $startDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time);
                    $endDateTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time);
                    $totalMinutes = $endDateTime->diffInMinutes($startDateTime) - ($attendance->rest_minutes ?? 0);
                    
                    $hours = floor($totalMinutes / 60);
                    $minutes = $totalMinutes % 60;
                    $totalTime = sprintf('%d:%02d', $hours, $minutes);
                }
            }
            
            $csvData[] = [
                $dateStr,
                $dayName,
                $startTime,
                $endTime,
                $restTime,
                $totalTime,
            ];
            
            $currentDate->addDay();
        }
        
        $filename = $user->name . '_' . $currentMonth->format('Y年m月') . '_勤怠.csv';
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            
            // BOMを追加してExcelで文字化けしないようにする
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return Response::streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * 管理者ログアウト処理
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin');
    }
}
