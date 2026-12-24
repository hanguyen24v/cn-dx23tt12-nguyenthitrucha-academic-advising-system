<?php

namespace Database\Seeders;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use App\Models\AdvisingTopic;
use App\Models\Appointment;
use App\Models\AppointmentStatusLog;
use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleAppointmentsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $student = User::where('student_code', '170123701')->firstOrFail();
        $student2 = User::where('student_code', '170123702')->firstOrFail();
        $advisor = AdvisorProfile::whereHas('user', fn ($q) => $q->where('email', 'thiennhd@tvu.edu.vn'))->firstOrFail();
        $advisor2 = AdvisorProfile::whereHas('user', fn ($q) => $q->where('email', 'lantt@tvu.edu.vn'))->firstOrFail();
        $topic = AdvisingTopic::where('code', 'THESIS')->firstOrFail();

        $availability = AdvisorAvailability::where('advisor_profile_id', $advisor->id)
            ->whereDate('available_date', '>=', now()->toDateString())
            ->first();

        $samples = [
            [
                'code' => 'APT-2026-0001',
                'student_id' => $student->id,
                'advisor_profile_id' => $advisor->id,
                'advising_topic_id' => $topic->id,
                'availability_id' => $availability?->id,
                'scheduled_date' => $availability?->available_date ?? now()->addDay()->toDateString(),
                'start_time' => $availability?->start_time ?? '08:00:00',
                'end_time' => $availability?->end_time ?? '09:30:00',
                'title' => 'Tư vấn đề cương đồ án chuyên ngành',
                'description' => 'Cần góp ý về đề cương và hướng thiết kế CSDL cho website đăng ký tư vấn học tập.',
                'status' => Appointment::STATUS_APPROVED,
                'meeting_link' => 'https://meet.google.com/tvu-advising-001',
                'lecturer_note' => 'Đã duyệt, chuẩn bị slide đề cương trước khi họp.',
                'approved_at' => now()->subDay(),
                'logs' => [
                    [null, Appointment::STATUS_PENDING, $student->id, 'Gửi yêu cầu đăng ký tư vấn'],
                    [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED, $advisor->user_id, 'Duyệt lịch và cung cấp link họp trực tuyến'],
                ],
            ],
            [
                'code' => 'APT-2026-0002',
                'student_id' => $student2->id,
                'advisor_profile_id' => $advisor->id,
                'advising_topic_id' => AdvisingTopic::where('code', 'WEB')->first()?->id,
                'availability_id' => null,
                'scheduled_date' => now()->addDays(2)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '11:30:00',
                'title' => 'Hỗ trợ triển khai Laravel trên Docker',
                'description' => 'Cấu hình Nginx, PHP-FPM và kết nối MySQL trong container.',
                'status' => Appointment::STATUS_PENDING,
                'logs' => [
                    [null, Appointment::STATUS_PENDING, $student2->id, 'Gửi yêu cầu đăng ký tư vấn'],
                ],
            ],
            [
                'code' => 'APT-2026-0003',
                'student_id' => $student->id,
                'advisor_profile_id' => $advisor2->id,
                'advising_topic_id' => AdvisingTopic::where('code', 'DB')->first()?->id,
                'availability_id' => null,
                'scheduled_date' => now()->subDays(3)->toDateString(),
                'start_time' => '14:00:00',
                'end_time' => '15:30:00',
                'title' => 'Tư vấn thiết kế ERD',
                'description' => 'Rà soát quan hệ giữa các bảng và khóa ngoại.',
                'status' => Appointment::STATUS_REJECTED,
                'rejection_reason' => 'Khung giờ này trùng lịch họp khoa, vui lòng chọn ca khác.',
                'logs' => [
                    [null, Appointment::STATUS_PENDING, $student->id, 'Gửi yêu cầu đăng ký tư vấn'],
                    [Appointment::STATUS_PENDING, Appointment::STATUS_REJECTED, $advisor2->user_id, 'Trùng lịch họp khoa'],
                ],
            ],
            [
                'code' => 'APT-2026-0004',
                'student_id' => $student2->id,
                'advisor_profile_id' => $advisor2->id,
                'advising_topic_id' => AdvisingTopic::where('code', 'SDD')->first()?->id,
                'availability_id' => null,
                'scheduled_date' => now()->subDays(7)->toDateString(),
                'start_time' => '08:00:00',
                'end_time' => '09:30:00',
                'title' => 'Review sơ đồ Use Case',
                'description' => 'Kiểm tra luồng phân quyền student/lecturer/admin.',
                'status' => Appointment::STATUS_COMPLETED,
                'meeting_link' => 'https://meet.google.com/tvu-advising-002',
                'logs' => [
                    [null, Appointment::STATUS_PENDING, $student2->id, 'Gửi yêu cầu đăng ký tư vấn'],
                    [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED, $advisor2->user_id, 'Duyệt lịch'],
                    [Appointment::STATUS_APPROVED, Appointment::STATUS_COMPLETED, $advisor2->user_id, 'Hoàn thành buổi tư vấn'],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $logs = $sample['logs'];
            unset($sample['logs']);

            $appointment = Appointment::updateOrCreate(['code' => $sample['code']], $sample);

            if ($appointment->wasRecentlyCreated) {
                foreach ($logs as [$from, $to, $changedBy, $note]) {
                    AppointmentStatusLog::create([
                        'appointment_id' => $appointment->id,
                        'from_status' => $from,
                        'to_status' => $to,
                        'changed_by' => $changedBy,
                        'note' => $note,
                    ]);
                }
            }
        }

        BackupLog::firstOrCreate(
            ['type' => 'backup', 'target' => 'database', 'file_name' => 'academic_advising_sample.sql'],
            [
                'file_size' => 24576,
                'status' => 'success',
                'performed_by' => $admin?->id,
                'note' => 'Bản sao lưu dữ liệu mẫu phục vụ demo đồ án.',
            ]
        );
    }
}
