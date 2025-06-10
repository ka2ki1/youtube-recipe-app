<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 管理者以外を削除
        User::where('email', '!=', 'keshupinglin@gmail.com')->delete();

        // 管理者アカウントを作成（存在しない場合のみ）
        User::firstOrCreate(
            ['email' => 'keshupinglin@gmail.com'],
            [
                'name' => '管理者',
                'password' => bcrypt('90721100'), // お好みで変更可
                'email_verified_at' => now(),
            ]
        );

        // 追加でダミーユーザーを作りたい場合
        User::factory()->count(5)->create();
    }
}
