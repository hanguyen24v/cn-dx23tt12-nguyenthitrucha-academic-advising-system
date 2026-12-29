<?php

namespace App\Http\Controllers;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    /**
     * Hiển thị danh sách khung giờ rảnh của giảng viên.
     * Giảng viên chỉ xem khung giờ của mình; admin có thể chọn xem theo từng cố vấn.
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();
        $profile = $user->advisorProfile;

        if (! $profile && ! $user->isAdmin()) {
            return redirect()->route('dashboard')->withErrors(['profile' => 'Tài khoản chưa có hồ sơ giảng viên cố vấn.']);
        }

        $advisors = $user->isAdmin()
            ? AdvisorProfile::with('user')->where('is_active', true)->get()
            : collect([$profile]);

        $selectedAdvisorId = request()->integer('advisor') ?: $profile?->id;
        $availabilities = AdvisorAvailability::where('advisor_profile_id', $selectedAdvisorId)
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->withCount(['appointments as active_bookings' => fn ($q) => $q->whereIn('status', ['pending', 'approved'])])
            ->get();

        return view('availabilities.index', compact('advisors', 'selectedAdvisorId', 'availabilities'));
    }

    /**
     * Tạo khung giờ rảnh mới cho giảng viên.
     * Kiểm tra ngày không ở quá khứ, giờ kết thúc sau giờ bắt đầu và không bị chồng lấn.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $profileId = $user->isAdmin()
            ? $request->integer('advisor_profile_id')
            : $user->advisorProfile?->id;

        $validated = $request->validate([
            'advisor_profile_id' => ['sometimes', 'exists:advisor_profiles,id'],
            'available_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'available_date.after_or_equal' => 'Ngày mở lịch không được nhỏ hơn hôm nay.',
            'end_time.after' => 'Giờ kết thúc phải sau giờ bắt đầu.',
        ]);

        if (! $profileId) {
            return back()->withErrors(['advisor_profile_id' => 'Vui lòng chọn giảng viên.']);
        }

        $start = $validated['start_time'].':00';
        $end = $validated['end_time'].':00';

        $overlap = AdvisorAvailability::where('advisor_profile_id', $profileId)
            ->whereDate('available_date', $validated['available_date'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors(['start_time' => 'Khung giờ này đã tồn tại hoặc bị chồng lấn.']);
        }

        AdvisorAvailability::create([
            'advisor_profile_id' => $profileId,
            'available_date' => $validated['available_date'],
            'start_time' => $start,
            'end_time' => $end,
            'is_active' => true,
        ]);

        return back()->with('success', 'Đã mở thêm khung giờ tư vấn.');
    }

    /**
     * Xóa khung giờ rảnh (chỉ chủ sở hữu hoặc admin).
     * Không cho xóa nếu khung giờ đang có lịch hẹn chờ duyệt/đã duyệt.
     */
    public function destroy(AdvisorAvailability $availability): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isAdmin() && $user->advisorProfile?->id !== $availability->advisor_profile_id) {
            abort(403, 'Bạn không có quyền xóa khung giờ này.');
        }

        if ($availability->appointments()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->withErrors(['delete' => 'Không thể xóa khung giờ đang có lịch hẹn chờ duyệt hoặc đã duyệt.']);
        }

        $availability->delete();

        return back()->with('success', 'Đã xóa khung giờ tư vấn.');
    }
}
