@extends('layouts.app')

@section('title', 'Khung giờ tư vấn - '.$advisor->displayName())

@section('content')
<a href="{{ route('advisors.index') }}" class="btn btn-link ps-0 mb-3">&larr; Quay lại danh sách cố vấn</a>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h1 class="h4 fw-bold mb-1">{{ $advisor->displayName() }}</h1>
        <p class="text-muted mb-2">{{ $advisor->department }} @if ($advisor->office) · {{ $advisor->office }} @endif · {{ $advisor->user->email }}</p>
        <p class="mb-2">{{ $advisor->bio }}</p>
        <div>
            @foreach ($advisor->topics as $topic)
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">{{ $topic->name }}</span>
            @endforeach
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Khung giờ rảnh sắp tới</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Ngày</th><th>Thời gian</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                @forelse ($availabilities as $slot)
                    @php($booked = $slot->appointments->isNotEmpty())
                    <tr>
                        <td>{{ $slot->available_date->format('d/m/Y') }} <small class="text-muted">({{ $slot->available_date->dayName }})</small></td>
                        <td>{{ $slot->timeRange() }}</td>
                        <td>
                            @if ($booked)
                                <span class="badge bg-secondary">Đã có lịch</span>
                            @else
                                <span class="badge bg-success">Còn trống</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if (auth()->user()->isStudent())
                                @if ($booked)
                                    <button class="btn btn-sm btn-outline-secondary" disabled>Đã đặt</button>
                                @else
                                    <a href="{{ route('appointments.create', [$advisor, 'availability' => $slot->id]) }}" class="btn btn-sm btn-primary">Đăng ký</a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Giảng viên chưa mở khung giờ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
