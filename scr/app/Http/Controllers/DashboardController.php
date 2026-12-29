<?php

namespace App\Http\Controllers;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use App\Models\Appointment;
use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Hiển thị trang chủ theo vai trò người dùng:
     * - Sinh viên: lịch hẹn của mình, số lịch sắp tới, số khung giờ đang mở.
     * - Giảng viên: lịch hẹn gửi đến, số yêu cầu chờ duyệt, số khung giờ.
     * - Quản trị: thống kê tổng quan và 10 lịch hẹn mới nhất.
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isStudent()) {
            $appointments = $user->studentAppointments()
                ->with(['advisorProfile.user', 'topic'])
                ->latest('scheduled_date')
                ->get();
            $upcoming = $appointments->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED]);
            $openSlots = AdvisorAvailability::where('is_active', true)
                ->where('available_date', '>=', now()->toDateString())
                ->count();

            return view('dashboard', compact('appointments', 'upcoming', 'openSlots'));
        }

        if ($user->isLecturer()) {
            $profile = $user->advisorProfile;
            $appointments = $profile
                ? $profile->appointments()->with(['student', 'topic'])->latest('scheduled_date')->get()
                : collect();
            $pending = $appointments->where('status', Appointment::STATUS_PENDING);
            $slotCount = $profile
                ? $profile->availabilities()->where('available_date', '>=', now()->toDateString())->count()
                : 0;

            return view('dashboard', compact('appointments', 'pending', 'slotCount', 'profile'));
        }

        $appointments = Appointment::with(['student', 'advisorProfile.user'])->latest()->limit(10)->get();
        $statusCounts = [];
        foreach (Appointment::statusLabels() as $status => $label) {
            $statusCounts[$status] = Appointment::where('status', $status)->count();
        }
        $stats = [
            'students' => User::where('role', User::ROLE_STUDENT)->count(),
            'lecturers' => AdvisorProfile::count(),
            'total_appointments' => Appointment::count(),
            'backups' => BackupLog::where('type', 'backup')->count(),
        ];

        return view('dashboard', compact('appointments', 'statusCounts', 'stats'));
    }
}
