<?php

namespace App\Http\Controllers;

use App\Models\AdvisorProfile;
use App\Models\AdvisingTopic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Hiển thị danh sách giảng viên cố vấn và form thêm mới (kèm lĩnh vực tư vấn).
     */
    public function advisors(): View
    {
        $advisors = AdvisorProfile::with(['user', 'topics'])->orderBy('id')->paginate(15);
        $topics = AdvisingTopic::where('is_active', true)->orderBy('name')->get();

        return view('admin.advisors', compact('advisors', 'topics'));
    }

    /**
     * Tạo tài khoản giảng viên mới + hồ sơ cố vấn + gán lĩnh vực tư vấn.
     * Mật khẩu mặc định là "password" (dùng cho môi trường demo/đồ án).
     */
    public function storeAdvisor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'academic_title' => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:150'],
            'office' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'topics' => ['array'],
            'topics.*' => ['exists:advising_topics,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => User::ROLE_LECTURER,
            'department' => $validated['department'] ?? null,
        ]);

        $profile = AdvisorProfile::create([
            'user_id' => $user->id,
            'academic_title' => $validated['academic_title'] ?? null,
            'department' => $validated['department'] ?? null,
            'office' => $validated['office'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_active' => true,
        ]);
        $profile->topics()->sync($validated['topics'] ?? []);

        return back()->with('success', 'Đã thêm giảng viên cố vấn '.$user->name.' (mật khẩu mặc định: password).');
    }

    /**
     * Bật/tắt trạng thái hiển thị của giảng viên cố vấn (ẩn/mở).
     */
    public function toggleAdvisor(AdvisorProfile $advisor): RedirectResponse
    {
        $advisor->update(['is_active' => ! $advisor->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái hiển thị của '.$advisor->displayName().'.');
    }

    /**
     * Hiển thị danh sách lĩnh vực tư vấn (kèm số lượng cố vấn phụ trách).
     */
    public function topics(): View
    {
        $topics = AdvisingTopic::withCount('advisors')->orderBy('code')->paginate(15);

        return view('admin.topics', compact('topics'));
    }

    /**
     * Thêm lĩnh vực tư vấn mới (mã, tên, mô tả).
     */
    public function storeTopic(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:advising_topics,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        AdvisingTopic::create($validated);

        return back()->with('success', 'Đã thêm lĩnh vực tư vấn.');
    }

    /**
     * Xóa lĩnh vực tư vấn; chặn xóa nếu lĩnh vực đã được gắn với lịch hẹn.
     */
    public function destroyTopic(AdvisingTopic $topic): RedirectResponse
    {
        if ($topic->appointments()->exists()) {
            return back()->withErrors(['delete' => 'Lĩnh vực này đã được sử dụng trong lịch hẹn, không thể xóa.']);
        }

        $topic->delete();

        return back()->with('success', 'Đã xóa lĩnh vực tư vấn.');
    }
}
