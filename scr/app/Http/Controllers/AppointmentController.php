<?php

namespace App\Http\Controllers;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use App\Models\Appointment;
use App\Models\AppointmentStatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Hiển thị form đăng ký tư vấn cho một giảng viên cố vấn.
     * Chỉ sinh viên được phép; nhận sẵn khung giờ (availability) nếu chọn từ trang cố vấn.
     */
    public function create(Request $request, AdvisorProfile $advisor): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isStudent()) {
            abort(403, 'Chỉ sinh viên mới có thể gửi yêu cầu đăng ký tư vấn.');
        }

        $availabilityId = $request->integer('availability');
        $availability = $availabilityId
            ? $advisor->availabilities()->whereKey($availabilityId)->first()
            : null;

        if ($availabilityId && ! $availability) {
            return back()->withErrors(['availability' => 'Khung giờ không thuộc giảng viên này.']);
        }

        $availabilities = $advisor->availabilities()
            ->where('is_active', true)
            ->where('available_date', '>=', now()->toDateString())
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        $topics = $advisor->topics()->where('is_active', true)->orderBy('name')->get();

        return view('appointments.create', compact('advisor', 'availability', 'availabilities', 'topics'));
    }

    /**
     * Lưu yêu cầu đặt lịch tư vấn của sinh viên.
     * Kiểm tra dữ liệu, kiểm tra khung giờ còn hợp lệ và không bị trùng lịch
     * (pending/approved), sau đó tạo appointment + ghi lịch sử trạng thái trong transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isStudent()) {
            abort(403, 'Chỉ sinh viên mới có thể gửi yêu cầu đăng ký tư vấn.');
        }

        $validated = $request->validate([
            'advisor_profile_id' => ['required', 'exists:advisor_profiles,id'],
            'availability_id' => ['required', 'exists:advisor_availabilities,id'],
            'advising_topic_id' => ['nullable', 'exists:advising_topics,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'advisor_profile_id.required' => 'Vui lòng chọn giảng viên.',
            'availability_id.required' => 'Vui lòng chọn khung giờ tư vấn.',
            'title.required' => 'Vui lòng nhập tiêu đề buổi tư vấn.',
            'title.max' => 'Tiêu đề không được vượt quá 150 ký tự.',
        ]);

        $advisor = AdvisorProfile::with('user')->findOrFail($validated['advisor_profile_id']);
        $availability = AdvisorAvailability::whereKey($validated['availability_id'])
            ->where('advisor_profile_id', $advisor->id)
            ->where('is_active', true)
            ->first();

        if (! $availability || $availability->available_date->lt(now()->startOfDay())) {
            return back()->withInput()->withErrors(['availability' => 'Khung giờ đã hết hạn hoặc không còn mở.']);
        }

        if ($this->hasConflict($advisor->id, $availability->available_date->toDateString(), $availability->start_time, $availability->end_time)) {
            return back()->withInput()->withErrors(['availability' => 'Khung giờ này đã có lịch hẹn chờ duyệt hoặc đã duyệt. Vui lòng chọn khung giờ khác.']);
        }

        $appointment = DB::transaction(function () use ($validated, $user, $advisor, $availability) {
            $nextId = (int) Appointment::max('id') + 1;
            $appointment = Appointment::create([
                'code' => 'APT-'.now()->format('Y').'-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT),
                'student_id' => $user->id,
                'advisor_profile_id' => $advisor->id,
                'advising_topic_id' => $validated['advising_topic_id'] ?? null,
                'availability_id' => $availability->id,
                'scheduled_date' => $availability->available_date,
                'start_time' => $availability->start_time,
                'end_time' => $availability->end_time,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => Appointment::STATUS_PENDING,
            ]);

            $this->logStatus($appointment, null, Appointment::STATUS_PENDING, 'Sinh viên gửi yêu cầu đăng ký tư vấn');

            return $appointment;
        });

        return redirect()->route('appointments.index')
            ->with('success', 'Đã gửi yêu cầu '.$appointment->code.' tới '.$advisor->displayName().'.');
    }

    /**
     * Danh sách lịch hẹn theo vai trò:
     * - Sinh viên: chỉ lịch của mình.
     * - Giảng viên: chỉ lịch gửi đến mình.
     * - Quản trị: toàn bộ.
     * Hỗ trợ lọc đa tiêu chí: từ khóa (mã/tiêu đề/tên/MSSV/cố vấn), trạng thái, cố vấn, khoảng ngày.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Appointment::with(['student', 'advisorProfile.user', 'topic', 'availability']);

        if ($user->isStudent()) {
            $query->where('student_id', $user->id);
        } elseif ($user->isLecturer()) {
            $profile = $user->advisorProfile;
            $query->when($profile, fn ($q) => $q->where('advisor_profile_id', $profile->id));
        }

        // Bộ lọc đa tiêu chí (đầy đủ cho admin, one-filter cho các vai trò khác)
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', "%{$search}%")
                        ->orWhere('student_code', 'like', "%{$search}%"))
                    ->orWhereHas('advisorProfile.user', fn ($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($advisorId = $request->integer('advisor')) {
            $query->where('advisor_profile_id', $advisorId);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('scheduled_date', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('scheduled_date', '<=', $to);
        }

        $appointments = $query->orderByDesc('scheduled_date')->orderByDesc('id')->paginate(12)->withQueryString();
        $advisors = AdvisorProfile::with('user')->where('is_active', true)->get();

        return view('appointments.index', compact('appointments', 'advisors'));
    }

    /**
     * Xem chi tiết một lịch hẹn (kèm lịch sử thay đổi trạng thái).
     * Có kiểm tra quyền truy cập theo vai trò/sở hữu.
     */
    public function show(Appointment $appointment): View
    {
        $this->checkAccess($appointment);
        $appointment->load(['student', 'advisorProfile.user', 'topic', 'availability', 'statusLogs.changedBy']);

        return view('appointments.show', compact('appointment'));
    }

    /**
     * Giảng viên/admin duyệt lịch hẹn đang chờ:
     * yêu cầu meeting_link hợp lệ, kiểm tra trùng lịch đã duyệt, cập nhật trạng thái và ghi log.
     */
    public function approve(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->checkAccess($appointment, true);

        if ($appointment->status !== Appointment::STATUS_PENDING) {
            return back()->withErrors(['status' => 'Chỉ có thể duyệt lịch ở trạng thái chờ duyệt.']);
        }

        $validated = $request->validate([
            'meeting_link' => ['required', 'url', 'max:500'],
            'lecturer_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'meeting_link.required' => 'Vui lòng cung cấp đường dẫn phòng họp trực tuyến.',
            'meeting_link.url' => 'Đường dẫn phòng họp phải là URL hợp lệ (https://...).',
        ]);

        if ($this->hasConflict(
            $appointment->advisor_profile_id,
            $appointment->scheduled_date->toDateString(),
            $appointment->start_time,
            $appointment->end_time,
            $appointment->id,
            [Appointment::STATUS_APPROVED]
        )) {
            return back()->withErrors(['status' => 'Đã tồn tại lịch đã duyệt trùng khung giờ này.']);
        }

        DB::transaction(function () use ($appointment, $validated) {
            $from = $appointment->status;
            $appointment->update([
                'status' => Appointment::STATUS_APPROVED,
                'meeting_link' => $validated['meeting_link'],
                'lecturer_note' => $validated['lecturer_note'] ?? null,
                'rejection_reason' => null,
                'approved_at' => now(),
            ]);
            $this->logStatus($appointment, $from, Appointment::STATUS_APPROVED, 'Duyệt lịch, đính kèm link phòng họp trực tuyến');
        });

        return back()->with('success', 'Đã duyệt lịch '.$appointment->code.' và gửi link phòng họp cho sinh viên.');
    }

    /**
     * Giảng viên/admin từ chối lịch hẹn đang chờ: bắt buộc nhập lý do và ghi log trạng thái.
     */
    public function reject(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->checkAccess($appointment, true);

        if ($appointment->status !== Appointment::STATUS_PENDING) {
            return back()->withErrors(['status' => 'Chỉ có thể từ chối lịch ở trạng thái chờ duyệt.']);
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], ['rejection_reason.required' => 'Vui lòng nhập lý do từ chối.']);

        DB::transaction(function () use ($appointment, $validated) {
            $from = $appointment->status;
            $appointment->update([
                'status' => Appointment::STATUS_REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
            ]);
            $this->logStatus($appointment, $from, Appointment::STATUS_REJECTED, 'Từ chối: '.$validated['rejection_reason']);
        });

        return back()->with('success', 'Đã từ chối lịch '.$appointment->code.'.');
    }

    /**
     * Giảng viên/admin đánh dấu lịch hẹn đã duyệt là hoàn thành và ghi log.
     */
    public function complete(Appointment $appointment): RedirectResponse
    {
        $this->checkAccess($appointment, true);

        if ($appointment->status !== Appointment::STATUS_APPROVED) {
            return back()->withErrors(['status' => 'Chỉ có thể hoàn thành lịch đã được duyệt.']);
        }

        DB::transaction(function () use ($appointment) {
            $from = $appointment->status;
            $appointment->update(['status' => Appointment::STATUS_COMPLETED]);
            $this->logStatus($appointment, $from, Appointment::STATUS_COMPLETED, 'Hoàn thành buổi tư vấn');
        });

        return back()->with('success', 'Đã đánh dấu hoàn thành buổi tư vấn '.$appointment->code.'.');
    }

    /**
     * Hủy lịch hẹn (sinh viên chủ lịch hoặc giảng viên/admin phụ trách).
     * Chỉ cho phép hủy khi lịch đang pending/approved.
     */
    public function cancel(Appointment $appointment): RedirectResponse
    {
        $this->checkAccess($appointment);

        if (! in_array($appointment->status, [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED], true)) {
            return back()->withErrors(['status' => 'Lịch hẹn này không thể hủy.']);
        }

        DB::transaction(function () use ($appointment) {
            $from = $appointment->status;
            $appointment->update(['status' => Appointment::STATUS_CANCELLED]);
            $this->logStatus($appointment, $from, Appointment::STATUS_CANCELLED, 'Hủy lịch hẹn');
        });

        return back()->with('success', 'Đã hủy lịch hẹn '.$appointment->code.'.');
    }

    /**
     * Kiểm tra quyền truy cập lịch hẹn.
     * - Admin: luôn được phép.
     * - lecturerOnly=true: chỉ giảng viên phụ trách (hoặc admin) mới được xử lý.
     * - Mặc định: sinh viên chủ lịch hoặc giảng viên phụ trách mới được xem.
     */
    private function checkAccess(Appointment $appointment, bool $lecturerOnly = false): void
    {
        $user = Auth::user();
        $isOwnerStudent = $appointment->student_id === $user->id;
        $isOwnerLecturer = $user->isLecturer()
            && $user->advisorProfile?->id === $appointment->advisor_profile_id;

        if ($user->isAdmin()) {
            return;
        }

        if ($lecturerOnly && ! $isOwnerLecturer) {
            abort(403, 'Bạn không có quyền xử lý lịch hẹn này.');
        }

        if (! $isOwnerStudent && ! $isOwnerLecturer) {
            abort(403, 'Bạn không có quyền xem lịch hẹn này.');
        }
    }

    /**
     * Kiểm tra trùng lịch của một giảng viên trong cùng ngày/khoảng giờ.
     * Dùng giao đoạn thời gian (start < end2 && end > start2) và chỉ xét các trạng thái chỉ định.
     * Có thể bỏ qua một appointment (khi duyệt lại chính lịch đó).
     */
    private function hasConflict(
        int $advisorProfileId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreAppointmentId = null,
        array $statuses = [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED]
    ): bool {
        return Appointment::where('advisor_profile_id', $advisorProfileId)
            ->whereDate('scheduled_date', $date)
            ->whereIn('status', $statuses)
            ->when($ignoreAppointmentId, fn ($q) => $q->where('id', '!=', $ignoreAppointmentId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    /**
     * Ghi lịch sử chuyển trạng thái lịch hẹn (phục vụ truy vết trong bảng appointment_status_logs).
     */
    private function logStatus(Appointment $appointment, ?string $from, string $to, string $note): void
    {
        AppointmentStatusLog::create([
            'appointment_id' => $appointment->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => Auth::id(),
            'note' => $note,
        ]);
    }
}
