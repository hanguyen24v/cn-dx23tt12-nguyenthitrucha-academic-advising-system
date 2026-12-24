<?php

namespace Database\Seeders;

use App\Models\AdvisorProfile;
use App\Models\AdvisingTopic;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['code' => 'WEB', 'name' => 'Lập trình web', 'description' => 'Laravel, Bootstrap, bảo mật ứng dụng web'],
            ['code' => 'DB', 'name' => 'Cơ sở dữ liệu', 'description' => 'Thiết kế ERD, MySQL, tối ưu truy vấn'],
            ['code' => 'SDD', 'name' => 'Phân tích thiết kế hệ thống', 'description' => 'Use Case, ERD, mô hình MVC'],
            ['code' => 'NET', 'name' => 'Mạng máy tính', 'description' => 'Docker, triển khai hệ thống, mạng nội bộ'],
            ['code' => 'THESIS', 'name' => 'Hướng dẫn đồ án chuyên ngành', 'description' => 'Đề cương, báo cáo và kiểm thử đồ án'],
        ];

        $topicIds = [];
        foreach ($topics as $topic) {
            $topicIds[$topic['code']] = AdvisingTopic::updateOrCreate(
                ['code' => $topic['code']],
                $topic
            )->id;
        }

        $advisors = [
            'thiennhd@tvu.edu.vn' => [
                'academic_title' => 'ThS.',
                'office' => 'Phòng Khoa Kỹ thuật và Công nghệ',
                'bio' => 'Chuyên môn: lập trình web, xây dựng hệ thống thông tin với Laravel và MySQL.',
                'topics' => ['WEB', 'DB', 'THESIS'],
            ],
            'lantt@tvu.edu.vn' => [
                'academic_title' => 'TS.',
                'office' => 'Phòng 302 - Tòa nhà Công nghệ',
                'bio' => 'Chuyên môn: phân tích thiết kế hệ thống, kỹ thuật dữ liệu và chuẩn hóa CSDL.',
                'topics' => ['DB', 'SDD', 'THESIS'],
            ],
            'minhnv@tvu.edu.vn' => [
                'academic_title' => 'ThS.',
                'office' => 'Phòng 305 - Tòa nhà Công nghệ',
                'bio' => 'Chuyên môn: mạng máy tính, triển khai ứng dụng bằng Docker.',
                'topics' => ['WEB', 'NET', 'THESIS'],
            ],
        ];

        foreach ($advisors as $email => $info) {
            $user = User::where('email', $email)->firstOrFail();
            $profile = AdvisorProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'academic_title' => $info['academic_title'],
                    'department' => $user->department,
                    'office' => $info['office'],
                    'bio' => $info['bio'],
                    'is_active' => true,
                ]
            );
            $profile->topics()->sync(array_map(fn ($code) => $topicIds[$code], $info['topics']));
        }
    }
}
