<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 一般ユーザーを取得
        $users = User::where('role', 'user')->get();
        $today = Carbon::today();
        // 過去3か月（約90日）の範囲
        $daysRange = 90;
        
        foreach ($users as $user) {
            $data = [];
            $usedDates = []; // 使用済みの日付を記録
            
            // 各ユーザーに対して20件の勤怠データを作成
            for ($i = 0; $i < 20; $i++) {
                // 重複しない日付が見つかるまで繰り返し
                do {
                    // 過去3か月以内でランダムな日数を生成（0〜89日）
                    $randomDays = rand(0, $daysRange - 1);
                    $randomDate = $today->copy()->subDays($randomDays);
                    $dateString = $randomDate->format('Y-m-d');
                } while (in_array($dateString, $usedDates));
                
                // 使用済み日付リストに追加
                $usedDates[] = $dateString;
                
                $data[] = [
                    'user_id' => $user->id,
                    'date' => $dateString,
                    'start_time' => sprintf('%02d:%02d:00', rand(7, 12), rand(0, 1) * 30),
                    'end_time' => sprintf('%02d:%02d:00', rand(17, 23), rand(0, 1) * 30),
                    'rest_minutes' => rand(0, 4) * 30,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            DB::table('attendances')->insert($data);
        }
    }
}
