@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<h1 class="h3 fw-bold mb-1">Xin chào, {{ auth()->user()->name }}</h1>
<p class="text-muted mb-4">Hệ thống đăng ký tư vấn học tập trực tuyến</p>

@if (auth()->user()->isStudent())
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Lịch đang chờ / đã duyệt</div>
                    <div class="display-6 fw-bold text-primary">{{ $upcoming->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Khung giờ rảnh đang mở</div>
                    <div class="display-6 fw-bold text-success">{{ $openSlots }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <a href="{{ route('advisors.index') }}" class="btn btn-primary w-100">Tìm cố vấn & đặt lịch</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span>Lịch hẹn của tôi</span>
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Mã</th><th>Giảng viên</th><th>Thời gian</th><th>Tiêu đề</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @forelse ($appointments->take(5) as $item)
                        <tr>
                            <td><a href="{{ route('appointments.show', $item) }}">{{ $item->code }}</a></td>
                            <td>{{ $item->advisorProfile->displayName() }}</td>
                            <td>{{ $item->scheduled_date->format('d/m/Y') }} · {{ substr($item->start_time, 0, 5) }}</td>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge bg-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có lịch hẹn nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@elseif (auth()->user()->isLecturer())
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Yêu cầu chờ duyệt</div>
                <div class="display-6 fw-bold text-warning">{{ $pending->count() }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Tổng lịch hẹn</div>
                <div class="display-6 fw-bold text-primary">{{ $appointments->count() }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Khung giờ sắp tới</div>
                <div class="display-6 fw-bold text-success">{{ $slotCount }}</div>
            </div></div>
        </div>
    </div>

    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('appointments.index') }}" class="btn btn-primary">Xử lý yêu cầu tư vấn</a>
        <a href="{{ route('availabilities.index') }}" class="btn btn-outline-primary">Thiết lập khung giờ rảnh</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Lịch hẹn gần đây</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Mã</th><th>Sinh viên</th><th>Thời gian</th><th>Tiêu đề</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @forelse ($appointments->take(6) as $item)
                        <tr>
                            <td><a href="{{ route('appointments.show', $item) }}">{{ $item->code }}</a></td>
                            <td>{{ $item->student->name }} <small class="text-muted">({{ $item->student->student_code }})</small></td>
                            <td>{{ $item->scheduled_date->format('d/m/Y') }} · {{ substr($item->start_time, 0, 5) }}</td>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge bg-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có lịch hẹn nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="row g-3 mb-4">
        @foreach ([['Sinh viên', $stats['students'], 'primary'], ['Cố vấn', $stats['lecturers'], 'success'], ['Lịch hẹn', $stats['total_appointments'], 'warning'], ['Bản sao lưu', $stats['backups'], 'info']] as [$label, $value, $color])
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="display-6 fw-bold text-{{ $color }}">{{ $value }}</div>
                </div></div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Thống kê trạng thái lịch hẹn</div>
        <div class="card-body d-flex flex-wrap gap-2">
            @foreach ($statusCounts as $status => $count)
                @php($label = \App\Models\Appointment::statusLabels()[$status])
                <span class="badge bg-{{ \App\Models\Appointment::statusBadges()[$status] }} fs-6 px-3 py-2">
                    {{ $label }}: {{ $count }}
                </span>
            @endforeach
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span>Lịch hẹn mới nhất</span>
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">Quản lý & lọc</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Mã</th><th>Sinh viên</th><th>Cố vấn</th><th>Ngày</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @forelse ($appointments as $item)
                        <tr>
                            <td><a href="{{ route('appointments.show', $item) }}">{{ $item->code }}</a></td>
                            <td>{{ $item->student->name }}</td>
                            <td>{{ $item->advisorProfile->displayName() }}</td>
                            <td>{{ $item->scheduled_date->format('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
