@extends('layouts.app')

@section('title', 'Quản lý khung giờ rảnh')

@section('content')
<h1 class="h3 fw-bold mb-1">Quản lý khung giờ rảnh</h1>
<p class="text-muted mb-4">Mở ca tư vấn để sinh viên có thể chọn ngày/giờ phù hợp</p>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Thêm khung giờ mới</div>
            <div class="card-body">
                <form method="POST" action="{{ route('availabilities.store') }}">
                    @csrf
                    @if (auth()->user()->isAdmin())
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Giảng viên</label>
                            <select name="advisor_profile_id" class="form-select" required>
                                @foreach ($advisors as $advisor)
                                    <option value="{{ $advisor->id }}" @selected($selectedAdvisorId == $advisor->id)>{{ $advisor->displayName() }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ngày</label>
                        <input type="date" name="available_date" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('available_date') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Từ giờ</label>
                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', '08:00') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Đến giờ</label>
                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', '09:30') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Mở khung giờ</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if (auth()->user()->isAdmin())
            <form method="GET" class="mb-3 d-flex gap-2 align-items-center">
                <label class="form-label small mb-0">Xem cố vấn:</label>
                <select name="advisor" class="form-select" onchange="this.form.submit()">
                    @foreach ($advisors as $advisor)
                        <option value="{{ $advisor->id }}" @selected($selectedAdvisorId == $advisor->id)>{{ $advisor->displayName() }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Danh sách khung giờ</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Ngày</th><th>Thời gian</th><th>Lịch đã đặt</th><th class="text-end"></th></tr></thead>
                    <tbody>
                        @forelse ($availabilities as $slot)
                            <tr>
                                <td>{{ $slot->available_date->format('d/m/Y') }}</td>
                                <td>{{ $slot->timeRange() }}</td>
                                <td><span class="badge bg-{{ $slot->active_bookings ? 'warning' : 'success' }}">{{ $slot->active_bookings }} lịch</span></td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('availabilities.destroy', $slot) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa khung giờ này?')">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Chưa có khung giờ nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
