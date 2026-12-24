@extends('layouts.app')

@section('title', 'Quản lý lịch hẹn')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Lịch hẹn tư vấn</h1>
    @if (auth()->user()->isStudent())
        <a href="{{ route('advisors.index') }}" class="btn btn-primary btn-sm">+ Đăng ký lịch mới</a>
    @endif
</div>

<form method="GET" class="card border-0 shadow-sm mb-4">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tìm kiếm</label>
            <input type="text" name="q" class="form-control" placeholder="Mã, tiêu đề, tên/MSSV SV, cố vấn" value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">Tất cả</option>
                @foreach (\App\Models\Appointment::statusLabels() as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Cố vấn</label>
                <select name="advisor" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach ($advisors as $advisor)
                        <option value="{{ $advisor->id }}" @selected(request('advisor') == $advisor->id)>{{ $advisor->displayName() }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Từ ngày</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Đến ngày</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-primary">Lọc</button>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã</th>
                    @if (! auth()->user()->isStudent())<th>Sinh viên</th>@endif
                    @if (auth()->user()->isAdmin())<th>Cố vấn</th>@endif
                    <th>Thời gian</th>
                    <th>Tiêu đề</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $item)
                    <tr>
                        <td><span class="fw-semibold">{{ $item->code }}</span></td>
                        @if (! auth()->user()->isStudent())
                            <td>{{ $item->student->name }}<br><small class="text-muted">{{ $item->student->student_code }}</small></td>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <td>{{ $item->advisorProfile->displayName() }}</td>
                        @endif
                        <td>{{ $item->scheduled_date->format('d/m/Y') }}<br><small class="text-muted">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</small></td>
                        <td>{{ $item->title }}</td>
                        <td><span class="badge bg-{{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                        <td class="text-end"><a href="{{ route('appointments.show', $item) }}" class="btn btn-sm btn-outline-primary">Xem / Xử lý</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không có lịch hẹn nào phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $appointments->links() }}</div>
@endsection
