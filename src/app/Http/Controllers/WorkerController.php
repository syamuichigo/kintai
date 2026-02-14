<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\AttendanceRequest as AttendanceRequestModel;
use App\Http\Requests\AttendanceRequest;

class WorkerController extends Controller
{
    /**
     * 勤怠トップページを表示
     */
    public function index()
    {
        $now = Carbon::now();
        $date = $now->format('Y年n月j日');
        $dayOfWeek = $now->locale('ja')->dayName;
        $time = $now->format('H:i');

        // 今日の勤怠状態を確認
        $attendance = null;
        $isWorking = false;
        $isResting = false;
        $isClockedOut = false;
        
        if (Auth::check()) {
            $user = Auth::user();
            $today = Carbon::today();
            
            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();
            
            if ($attendance && $attendance->start_time) {
                // 退勤済みかどうかを確認
                if ($attendance->end_time) {
                    $isClockedOut = true;
                } else {
                    $isWorking = true;
                    // セッションから休憩中かどうかを確認
                    $isResting = session('is_resting', false);
                }
            }
        }

        return view('index', [
            'date' => $date,
            'dayOfWeek' => $dayOfWeek,
            'time' => $time,
            'attendance' => $attendance,
            'isWorking' => $isWorking,
            'isResting' => $isResting,
            'isClockedOut' => $isClockedOut,
        ]);
    }

    /**
     * 出勤打刻処理
     */
    public function clockIn(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($attendance && $attendance->start_time) {
            if ($attendance->end_time) {
                return redirect()->route('attendance.index')
                    ->with('error', '本日は既に退勤済みです。');
            }
            return redirect()->route('attendance.index')
                ->with('error', '本日は既に出勤済みです。');
        }

        if (!$attendance) {
            $attendance = new Attendance();
            $attendance->user_id = $user->id;
            $attendance->date = $today;
        }

        $attendance->start_time = Carbon::now();
        $attendance->save();

        return redirect()->route('attendance.index');
    }

    /**
     * 退勤打刻処理
     */
    public function clockOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->start_time) {
            return redirect()->route('attendance.index')
                ->with('error', '出勤記録がありません。');
        }

        if ($attendance->end_time) {
            return redirect()->route('attendance.index')
                ->with('error', '本日は既に退勤済みです。');
        }

        if (session('is_resting', false)) {
            $restStartTime = session('rest_start_time');
            if ($restStartTime) {
                $restStart = Carbon::parse($restStartTime);
                $restEnd = Carbon::now();
                $restMinutes = $restStart->diffInMinutes($restEnd);
                $attendance->rest_minutes = ($attendance->rest_minutes ?? 0) + $restMinutes;
                $attendance->save();
            }
            session()->forget(['is_resting', 'rest_start_time']);
        }

        $attendance->end_time = Carbon::now();
        $attendance->save();

        return redirect()->route('attendance.index');
    }

    /**
     * 休憩開始処理
     */
    public function restStart(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->start_time) {
            return redirect()->route('attendance.index')
                ->with('error', '出勤記録がありません。');
        }

        if ($attendance->end_time) {
            return redirect()->route('attendance.index')
                ->with('error', '既に退勤済みです。');
        }

        if (session('is_resting', false)) {
            return redirect()->route('attendance.index')
                ->with('error', '既に休憩中です。');
        }

        session([
            'is_resting' => true,
            'rest_start_time' => Carbon::now()->toDateTimeString(),
        ]);

        return redirect()->route('attendance.index');
    }

    /**
     * 休憩終了処理
     */
    public function restEnd(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->start_time) {
            return redirect()->route('attendance.index')
                ->with('error', '出勤記録がありません。');
        }

        if (!session('is_resting', false)) {
            return redirect()->route('attendance.index')
                ->with('error', '休憩中ではありません。');
        }

        $restStartTime = session('rest_start_time');
        if ($restStartTime) {
            $restStart = Carbon::parse($restStartTime);
            $restEnd = Carbon::now();
            $restMinutes = $restStart->diffInMinutes($restEnd);
            $attendance->rest_minutes = ($attendance->rest_minutes ?? 0) + $restMinutes;
            $attendance->save();
        }

        session()->forget(['is_resting', 'rest_start_time']);

        return redirect()->route('attendance.index');
    }

    /**
     * 勤怠一覧を表示
     */
    public function list(Request $request)
    {
        $user = Auth::user();
        
        // dateパラメータ（YYYY-MM形式）が指定されている場合はそれを使用
        if ($request->has('date')) {
            $date = Carbon::parse($request->input('date') . '-01');
            $year = $date->year;
            $month = $date->month;
        } else {
            $year = $request->input('year', Carbon::now()->year);
            $month = $request->input('month', Carbon::now()->month);
        }
        
        $currentMonth = Carbon::create($year, $month, 1);
        $prevMonth = $currentMonth->copy()->subMonth();
        $nextMonth = $currentMonth->copy()->addMonth();
        
        $startDate = $currentMonth->copy()->startOfMonth();
        $endDate = $currentMonth->copy()->endOfMonth();
        
        $attendances = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('date', 'asc')
            ->get()
            ->keyBy(function ($attendance) {
                return $attendance->date->format('Y-m-d');
            });
        
        $attendanceList = [];
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $dateKey = $currentDate->format('Y-m-d');
            $attendance = $attendances->get($dateKey);
            
            $dayOfWeek = $currentDate->format('w');
            $dayName = ['日', '月', '火', '水', '木', '金', '土'][$dayOfWeek];
            
            $startTime = null;
            $endTime = null;
            $restTime = null;
            $totalTime = null;
            
            if ($attendance) {
                $startTime = $attendance->start_time ? Carbon::parse($attendance->start_time)->format('H:i') : null;
                $endTime = $attendance->end_time ? Carbon::parse($attendance->end_time)->format('H:i') : null;
                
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
            
            $attendanceList[] = [
                'date' => $currentDate->format('m/d') . '(' . $dayName . ')',
                'date_key' => $dateKey,
                'attendance_id' => $attendance ? $attendance->id : null,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'rest_time' => $restTime,
                'total_time' => $totalTime,
            ];
            
            $currentDate->addDay();
        }
        
        return view('list', [
            'currentMonth' => $currentMonth,
            'prevMonth' => $prevMonth,
            'nextMonth' => $nextMonth,
            'attendanceList' => $attendanceList,
        ]);
    }

    /**
     * 勤怠詳細ページを表示
     */
    public function detail($id)
    {
        $user = Auth::user();
        
        $attendance = Attendance::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        $attendanceRequest = AttendanceRequestModel::where('attendance_id', $attendance->id)
            ->where('user_id', $user->id)
            ->whereIn('approval_status', [
                AttendanceRequestModel::STATUS_PENDING,
                AttendanceRequestModel::STATUS_APPROVED
            ])
            ->orderBy('approval_status', 'asc')
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($attendanceRequest) {
            $startTime = $attendanceRequest->requested_start_time;
            $endTime = $attendanceRequest->requested_end_time;
            $restMinutes = $attendanceRequest->requested_rest_minutes;
            $remarks = $attendanceRequest->reason;
            
            $restStart = null;
            $restEnd = null;
            $restStart2 = null;
            $restEnd2 = null;
            if ($restMinutes > 0) {
                $restStart = Carbon::parse('12:00');
                $restEnd = $restStart->copy()->addMinutes($restMinutes);
                $restStart = $restStart->format('H:i');
                $restEnd = $restEnd->format('H:i');
            }
        } else {
            $startTime = $attendance->start_time;
            $endTime = $attendance->end_time;
            $restMinutes = $attendance->rest_minutes;
            $remarks = $attendance->detail;
            
            $restStart = null;
            $restEnd = null;
            $restStart2 = null;
            $restEnd2 = null;
            if ($attendance->rest_minutes > 0) {
                $restStart = '12:00';
                $restEnd = Carbon::parse('12:00')->addMinutes($attendance->rest_minutes)->format('H:i');
            }
        }
        
        return view('detail', [
            'attendance' => $attendance,
            'user' => $user,
            'attendanceRequest' => $attendanceRequest,
            'startTime' => $startTime,
            'endTime' => $endTime,
            'restStart' => $restStart,
            'restEnd' => $restEnd,
            'restStart2' => $restStart2,
            'restEnd2' => $restEnd2,
            'remarks' => $remarks,
        ]);
    }

    /**
     * 勤怠詳細を更新（修正申請を作成）
     */
    public function update(AttendanceRequest $request, $id)
    {
        $user = Auth::user();
        
        $attendance = Attendance::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        $pendingRequest = AttendanceRequestModel::where('attendance_id', $attendance->id)
            ->where('user_id', $user->id)
            ->where('approval_status', AttendanceRequestModel::STATUS_PENDING)
            ->first();
        
        if ($pendingRequest) {
            return redirect()->route('attendance.detail', $id);
        }
        
        $restMinutes = 0;
        if ($request->rest_start && $request->rest_end) {
            $restStart = Carbon::parse($request->rest_start);
            $restEnd = Carbon::parse($request->rest_end);
            $restMinutes += $restStart->diffInMinutes($restEnd);
        }
        if ($request->rest_start2 && $request->rest_end2) {
            $restStart2 = Carbon::parse($request->rest_start2);
            $restEnd2 = Carbon::parse($request->rest_end2);
            $restMinutes += $restStart2->diffInMinutes($restEnd2);
        }
        
        $attendanceRequest = new AttendanceRequestModel();
        $attendanceRequest->attendance_id = $attendance->id;
        $attendanceRequest->user_id = $user->id;
        $attendanceRequest->requested_start_time = $request->start_time;
        $attendanceRequest->requested_end_time = $request->end_time;
        $attendanceRequest->requested_rest_minutes = $restMinutes;
        $attendanceRequest->reason = $request->remarks ?? '勤怠修正申請';
        $attendanceRequest->approval_status = AttendanceRequestModel::STATUS_PENDING;
        $attendanceRequest->save();
        
        $attendance->status = Attendance::STATUS_PENDING;
        $attendance->save();
        
        return redirect()->route('attendance.detail', $id);
    }

    /**
     * 申請一覧ページを表示（一般ユーザーと管理者の両方で使用）
     */
    public function requestIndex(Request $request)
    {
        $user = Auth::user();
        
        // 管理者の場合は管理者用の処理を実行
        if ($user->role === 'admin') {
            $adminController = new AdminController();
            return $adminController->adminFixes($request);
        }
        
        // 一般ユーザーの場合（statusまたはtabパラメータに対応）
        $activeTab = $request->input('status', $request->input('tab', 'pending'));
        
        $pendingRequests = AttendanceRequestModel::where('user_id', $user->id)
            ->where('approval_status', 0)
            ->with(['user', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $approvedRequests = AttendanceRequestModel::where('user_id', $user->id)
            ->where('approval_status', 1)
            ->with(['user', 'attendance'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('fixes', [
            'pendingRequests' => $pendingRequests,
            'approvedRequests' => $approvedRequests,
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * 申請詳細ページを表示
     */
    public function requestDetail($id)
    {
        $user = Auth::user();
        
        $attendanceRequest = AttendanceRequestModel::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['user', 'attendance'])
            ->firstOrFail();
        
        $restMinutes = $attendanceRequest->requested_rest_minutes ?? 0;
        
        $restStart = null;
        $restEnd = null;
        $restStart2 = null;
        $restEnd2 = null;
        
        if ($restMinutes > 0) {
            $restStart = Carbon::parse('12:00');
            $restEnd = $restStart->copy()->addMinutes($restMinutes);
            $restStart = $restStart->format('H:i');
            $restEnd = $restEnd->format('H:i');
        }
        
        return view('request-detail', [
            'attendanceRequest' => $attendanceRequest,
            'attendance' => $attendanceRequest->attendance,
            'user' => $attendanceRequest->user,
            'restStart' => $restStart,
            'restEnd' => $restEnd,
            'restStart2' => $restStart2,
            'restEnd2' => $restEnd2,
        ]);
    }

    /**
     * 認証リンクを表示するページ
     */
    public function showVerificationLink(Request $request)
    {
        $user = Auth::user();
        
        if (!$user || $user->hasVerifiedEmail()) {
            return redirect()->route('attendance.index');
        }

        // メール認証メールを送信
        $user->sendEmailVerificationNotification();

        // 認証リンクを生成
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );

        return view('verification-link', [
            'verificationUrl' => $verificationUrl,
        ]);
    }
}
