<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            ['name' => 'Quản trị viên', 'email' => 'admin@tvu.edu.vn', 'role' => User::ROLE_ADMIN, 'department' => 'Khoa Kỹ thuật và Công nghệ'],
            ['name' => 'Nguyễn Hoàng Duy Thiện', 'email' => 'thiennhd@tvu.edu.vn', 'role' => User::ROLE_LECTURER, 'department' => 'Khoa Kỹ thuật và Công nghệ'],
            ['name' => 'Trần Thị Lan', 'email' => 'lantt@tvu.edu.vn', 'role' => User::ROLE_LECTURER, 'department' => 'Khoa Kỹ thuật và Công nghệ'],
            ['name' => 'Nguyễn Văn Minh', 'email' => 'minhnv@tvu.edu.vn', 'role' => User::ROLE_LECTURER, 'department' => 'Khoa Kỹ thuật và Công nghệ'],
            ['name' => 'Nguyễn Thị Trúc Hà', 'email' => '170123701@tvu.edu.vn', 'student_code' => '170123701', 'role' => User::ROLE_STUDENT, 'department' => 'DX23TT12'],
            ['name' => 'Lê Văn Bình', 'email' => '170123702@tvu.edu.vn', 'student_code' => '170123702', 'role' => User::ROLE_STUDENT, 'department' => 'DX23TT12'],
            ['name' => 'Phạm Thị Chiều', 'email' => '170123703@tvu.edu.vn', 'student_code' => '170123703', 'role' => User::ROLE_STUDENT, 'department' => 'DX23TT12'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge(['password' => $password], $data)
            );
        }
    }
}
