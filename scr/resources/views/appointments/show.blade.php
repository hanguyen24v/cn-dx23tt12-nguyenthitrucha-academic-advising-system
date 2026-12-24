@extends('layouts.app')

@section('title', 'Chi tiết lịch hẹn '.$appointment->code)

@section('content')
<a href="{{ route('appointments.index') }}" class="btn btn-link ps-0 mb-3">&larr; Quay lại danh sách lịch hẹn</a>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">{{ $appointment->code }} · {{ $appointment->title }}</span>
                <span class="badge bg-{{ $appointment->statusBadge() }}">{{ $appointment->statusLabel() }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Sinh viên</dt>
                    <dd class="col-sm-8">{{ $appointment->student->name }} (MSSV: {{ $appointment->student->student_code ?? '—' }})</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Giảng viên cố vấn</dt>
                    <dd class="col-sm-8">{{ $appointment->advisorProfile->displayName() }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Lĩnh vực</dt>
                    <dd class="col-sm-8">{{ $appointment->topic?->name ?? 'Tư vấn chung' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Thời gian</dt>
                    <dd class="col-sm-8">{{ $appointment->scheduled_date->format('d/m/Y') }} · {{ substr($appointment->start_time, 0, 5) }} - {{ substr($appointment->end_time, 0, 5) }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Nội dung cần hỗ trợ</dt>
                    <dd class="col-sm-8">{{ $appointment->description ?: '—' }}</dd>

                    @if ($appointment->meeting_link)
                        <dt class="col-sm-4 text-muted fw-normal">Link phòng họp</dt>
                        <dd class="col-sm-8">
                            <a href="{{ $appointment->meeting_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success">
                                Tham gia phòng họp trực tuyến
                            </a>
                            <div class="small text-muted mt-1 text-break">{{ $appointment->meeting_link }}</div>
                        </dd>
                    @endif

                    @if ($appointment->lecturer_note)
                        <dt class="col-sm-4 text-muted fw-normal">Ghi chú cố vấn</dt>
                        <dd class="col-sm-8">{{ $appointment->lecturer_note }}</dd>
                    @endif

                    @if ($appointment->rejection_reason)
                        <dt class="col-sm-4 text-muted fw-normal">Lý do từ chối</dt>
                        <dd class="col-sm-8 text-danger">{{ $appointment->rejection_reason }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        @php
            $canManage = auth()->user()->isAdmin()
                || (auth()->user()->isLecturer() && auth()->user()->advisorProfile?->id === $appointment->advisor_profile_id);
            $canCancel = $canManage || $appointment->student_id === auth()->id();
        @endphp

        @if ($canManage && $appointment->status === \App\Models\Appointment::STATUS_PENDING)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Duyệt hoặc từ chối yêu cầu</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('appointments.approve', $appointment) }}" class="mb-4">
                        @csrf
                        <h2 class="h6 fw-semibold text-success">Xác nhận lịch hẹn</h2>
                        <div class="mb-3">
                            <label class="form-label small">Link phòng họp trực tuyến (Google Meet / Zoom / Teams) <span class="text-danger">*</span></label>
                            <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/..." value="{{ old('meeting_link') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Ghi chú cho sinh viên</label>
                            <textarea name="lecturer_note" rows="2" class="form-control">{{ old('lecturer_note') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Duyệt & gửi link họp</button>
                    </form>

                    <hr>

                    <form method="POST" action="{{ route('appointments.reject', $appointment) }}">
                        @csrf
                        <h2 class="h6 fw-semibold text-danger">Từ chối yêu cầu</h2>
                        <div class="mb-3">
                            <label class="form-label small">Lý do từ chối <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" rows="2" class="form-control" placeholder="Nhập lý do cụ thể..." required>{{ old('rejection_reason') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-danger">Từ chối lịch hẹn</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="d-flex gap-2">
            @if ($canManage && $appointment->status === \App\Models\Appointment::STATUS_APPROVED)
                <form method="POST" action="{{ route('appointments.complete', $appointment) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Đánh dấu buổi tư vấn đã hoàn thành?')">Đánh dấu hoàn thành</button>
                </form>
            @endif

            @if ($canCancel && in_array($appointment->status, [\App\Models\Appointment::STATUS_PENDING, \App\Models\Appointment::STATUS_APPROVED], true))
                <form method="POST" action="{{ route('appointments.cancel', $appointment) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Bạn có chắc muốn hủy lịch hẹn này?')">Hủy lịch hẹn</button>
                </form>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Lịch sử thay đổi trạng thái</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse ($appointment->statusLogs as $log)
                        <li class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-{{ \App\Models\Appointment::statusBadges()[$log->to_status] ?? 'secondary' }}">
                                    {{ \App\Models\Appointment::statusLabels()[$log->to_status] ?? $log->to_status }}
                                </span>
                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="small mt-1">{{ $log->note }}</div>
                            @if ($log->changedBy)
                                <div class="small text-muted">Bởi: {{ $log->changedBy->name }}</div>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted small">Chưa có lịch sử.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
