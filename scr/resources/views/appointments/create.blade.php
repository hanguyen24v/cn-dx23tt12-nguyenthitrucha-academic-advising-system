@extends('layouts.app')

@section('title', 'Đăng ký tư vấn')

@section('content')
<a href="{{ route('advisors.show', $advisor) }}" class="btn btn-link ps-0 mb-3">&larr; Quay lại khung giờ cố vấn</a>

<h1 class="h3 fw-bold mb-1">Gửi yêu cầu đăng ký tư vấn</h1>
<p class="text-muted mb-4">Cố vấn: <strong>{{ $advisor->displayName() }}</strong></p>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <input type="hidden" name="advisor_profile_id" value="{{ $advisor->id }}">

                    <div class="mb-3">
                        <label for="availability_id" class="form-label fw-semibold">Chọn khung giờ <span class="text-danger">*</span></label>
                        <select name="availability_id" id="availability_id" class="form-select" required>
                            <option value="">-- Chọn ngày và giờ --</option>
                            @foreach ($availabilities as $slot)
                                <option value="{{ $slot->id }}" @selected(old('availability_id', $availability?->id) == $slot->id)>
                                    {{ $slot->available_date->format('d/m/Y') }} ({{ $slot->available_date->dayName }}) · {{ $slot->timeRange() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="advising_topic_id" class="form-label fw-semibold">Lĩnh vực tư vấn</label>
                        <select name="advising_topic_id" id="advising_topic_id" class="form-select">
                            <option value="">-- Không chọn / tư vấn chung --</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic->id }}" @selected(old('advising_topic_id') == $topic->id)>{{ $topic->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Tiêu đề buổi tư vấn <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" maxlength="150" value="{{ old('title') }}" placeholder="Ví dụ: Tư vấn đề cương đồ án chuyên ngành" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Nội dung cần hỗ trợ</label>
                        <textarea name="description" id="description" rows="5" class="form-control" maxlength="2000" placeholder="Mô tả câu hỏi, vấn đề cần được cố vấn giải đáp...">{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
                        <a href="{{ route('advisors.show', $advisor) }}" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 bg-light">
            <div class="card-body small">
                <div class="fw-semibold mb-2">Quy trình xử lý</div>
                <ol class="mb-0 ps-3">
                    <li>Sinh viên chọn khung giờ rảnh và gửi yêu cầu (trạng thái: chờ duyệt).</li>
                    <li>Giảng viên xác nhận kèm link phòng họp trực tuyến hoặc từ chối kèm lý do.</li>
                    <li>Sinh viên bấm link tham gia khi lịch được duyệt; giảng viên đánh dấu hoàn thành.</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
