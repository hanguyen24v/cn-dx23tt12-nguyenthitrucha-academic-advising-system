<?php

namespace Tests\Feature;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use App\Models\AdvisingTopic;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdvisingSystemTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = parent::createApplication();

        // Sao lưu/phục hồi cần file SQLite thực tế thay vì :memory:
        $dbFile = sys_get_temp_dir().'/advising-test.sqlite';
        if (! file_exists($dbFile)) {
            touch($dbFile);
        }
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', $dbFile);

        return $app;
    }

    private User $student;
    private User $lecturer;
    private User $admin;
    private AdvisorProfile $advisor;
    private AdvisorAvailability $slot;
    private AdvisingTopic $topic;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\DemoUsersSeeder::class);
        $this->seed(\Database\Seeders\CatalogSeeder::class);
        $this->seed(\Database\Seeders\ScheduleSeeder::class);

        $this->student = User::where('role', User::ROLE_STUDENT)->firstOrFail();
        $this->lecturer = User::where('email', 'thiennhd@tvu.edu.vn')->firstOrFail();
        $this->admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->advisor = $this->lecturer->advisorProfile;
        $this->topic = AdvisingTopic::firstOrFail();
        $this->slot = $this->advisor->availabilities()->firstOrFail();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_student_can_book_an_availability_and_conflict_is_blocked(): void
    {
        $this->actingAs($this->student)
            ->get(route('advisors.index'))
            ->assertOk()
            ->assertSee($this->lecturer->name);

        $this->actingAs($this->student)
            ->post(route('appointments.store'), [
                'advisor_profile_id' => $this->advisor->id,
                'availability_id' => $this->slot->id,
                'advising_topic_id' => $this->topic->id,
                'title' => 'Tư vấn đồ án',
                'description' => 'Cần góp ý đề cương',
            ])
            ->assertRedirect(route('appointments.index'));

        $appointment = Appointment::firstOrFail();
        $this->assertSame(Appointment::STATUS_PENDING, $appointment->status);
        $this->assertSame($this->student->id, $appointment->student_id);
        $this->assertDatabaseHas('appointment_status_logs', [
            'appointment_id' => $appointment->id,
            'to_status' => Appointment::STATUS_PENDING,
        ]);

        // Trùng khung giờ phải bị từ chối
        $this->actingAs($this->student)
            ->post(route('appointments.store'), [
                'advisor_profile_id' => $this->advisor->id,
                'availability_id' => $this->slot->id,
                'title' => 'Đặt trùng giờ',
            ])
            ->assertSessionHasErrors('availability');

        $this->assertSame(1, Appointment::count());
    }

    public function test_lecturer_can_approve_with_meeting_link_and_complete(): void
    {
        $appointment = $this->createPendingAppointment();

        $this->actingAs($this->lecturer)
            ->post(route('appointments.approve', $appointment), [
                'meeting_link' => 'https://meet.google.com/abc-defg-hij',
                'lecturer_note' => 'Đã chuẩn bị tài liệu',
            ])
            ->assertSessionHasNoErrors();

        $appointment->refresh();
        $this->assertSame(Appointment::STATUS_APPROVED, $appointment->status);
        $this->assertSame('https://meet.google.com/abc-defg-hij', $appointment->meeting_link);

        $this->actingAs($this->student)
            ->get(route('appointments.show', $appointment))
            ->assertOk()
            ->assertSee('https://meet.google.com/abc-defg-hij');

        $this->actingAs($this->lecturer)
            ->post(route('appointments.complete', $appointment))
            ->assertSessionHasNoErrors();

        $this->assertSame(Appointment::STATUS_COMPLETED, $appointment->refresh()->status);
        $this->assertDatabaseHas('appointment_status_logs', ['to_status' => Appointment::STATUS_COMPLETED]);
    }

    public function test_lecturer_can_reject_with_reason(): void
    {
        $appointment = $this->createPendingAppointment();

        $this->actingAs($this->lecturer)
            ->post(route('appointments.reject', $appointment), [
                'rejection_reason' => 'Trùng lịch họp khoa',
            ])
            ->assertSessionHasNoErrors();

        $appointment->refresh();
        $this->assertSame(Appointment::STATUS_REJECTED, $appointment->status);
        $this->assertSame('Trùng lịch họp khoa', $appointment->rejection_reason);
    }

    public function test_admin_can_filter_appointments_and_role_permissions_are_enforced(): void
    {
        $appointment = $this->createPendingAppointment();

        $this->actingAs($this->admin)
            ->get(route('appointments.index', ['q' => $this->student->student_code, 'status' => 'pending']))
            ->assertOk()
            ->assertSee($appointment->code);

        $this->actingAs($this->student)
            ->get(route('admin.backups'))
            ->assertForbidden();

        $this->actingAs($this->student)
            ->get(route('appointments.create', $this->advisor))
            ->assertOk();

        $this->actingAs($this->lecturer)
            ->get(route('appointments.create', $this->advisor))
            ->assertForbidden();
    }

    public function test_lecturer_can_manage_availabilities(): void
    {
        $date = now()->addDays(10)->toDateString();
        $this->actingAs($this->lecturer)
            ->post(route('availabilities.store'), [
                'available_date' => $date,
                'start_time' => '16:00',
                'end_time' => '17:00',
            ])
            ->assertRedirect()
            ->assertSessionHas('success')
            ->assertSessionHasNoErrors();

        $slot = AdvisorAvailability::where('advisor_profile_id', $this->advisor->id)
            ->whereDate('available_date', $date)
            ->where('start_time', '16:00:00')
            ->firstOrFail();
        $this->assertSame('16:00:00', $slot->start_time);

        // Trùng lấn khung giờ bị chặn
        $this->actingAs($this->lecturer)
            ->post(route('availabilities.store'), [
                'available_date' => $date,
                'start_time' => '16:30',
                'end_time' => '17:30',
            ])
            ->assertSessionHasErrors('start_time');

        $this->actingAs($this->lecturer)
            ->delete(route('availabilities.destroy', $slot))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('advisor_availabilities', ['id' => $slot->id]);
    }

    public function test_admin_can_backup_and_restore_database(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.backups.backup'))
            ->assertSessionHasNoErrors();

        $log = \App\Models\BackupLog::where('type', 'backup')->where('status', 'success')->latest()->first();
        $this->assertNotNull($log);
        $this->assertNotNull($log->file_name);

        $this->actingAs($this->admin)
            ->post(route('admin.backups.restore'), ['backup_file' => $log->file_name])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('backup_logs', ['type' => 'restore', 'status' => 'success', 'file_name' => $log->file_name]);
    }

    private function createPendingAppointment(): Appointment
    {
        return Appointment::create([
            'code' => 'APT-TEST-0001',
            'student_id' => $this->student->id,
            'advisor_profile_id' => $this->advisor->id,
            'advising_topic_id' => $this->topic->id,
            'availability_id' => $this->slot->id,
            'scheduled_date' => $this->slot->available_date,
            'start_time' => $this->slot->start_time,
            'end_time' => $this->slot->end_time,
            'title' => 'Tư vấn học tập',
            'status' => Appointment::STATUS_PENDING,
        ]);
    }
}
