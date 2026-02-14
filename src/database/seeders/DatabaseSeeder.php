<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 一般ユーザー（10個）
        $userLabels = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j'];
        for ($i = 0; $i < 10; $i++) {
            User::create([
                'name' => '一般ユーザー' . ($i + 1),
                'email' => 'user' . $userLabels[$i] . '@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        // 管理者ユーザー
        User::create([
            'name' => '管理者ユーザー',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // 勤怠データのシーディング
        $this->call([
            AttendanceSeeder::class,
        ]);
    }
}
