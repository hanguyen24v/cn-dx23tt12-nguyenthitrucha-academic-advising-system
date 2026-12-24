@extends('layouts.app')

@section('title', 'Danh sách giảng viên cố vấn')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 fw-bold mb-0">Danh sách giảng viên cố vấn</h1>
        <p class="text-muted small">Tra cứu theo lĩnh vực chuyên môn và chọn khung giờ phù hợp</p>
    </div>
</div>

<form method="GET" class="card border-0 shadow-sm mb-4">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Tìm kiếm</label>
            <input type="text" name="q" class="form-control" placeholder="Tên giảng viên, email..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Lĩnh vực tư vấn</label>
            <select name="topic" class="form-select">
                <option value="">Tất cả lĩnh vực</option>
                @foreach ($topics as $topic)
                    <option value="{{ $topic->id }}" @selected(request('topic') == $topic->id)>{{ $topic->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Lọc</button>
            <a href="{{ route('advisors.index') }}" class="btn btn-outline-secondary">Xóa</a>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse ($advisors as $advisor)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;font-weight:700">
                            {{ mb_substr($advisor->user->name, -1) }}
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0">{{ $advisor->displayName() }}</h2>
                            <div class="text-muted small">{{ $advisor->department ?? $advisor->user->department }}</div>
                        </div>
                    </div>
                    <p class="small text-secondary flex-grow-1">{{ $advisor->bio }}</p>
                    <div class="mb-3">
                        @foreach ($advisor->topics as $topic)
                            <span class="badge bg-light text-primary border border-primary-subtle me-1 mb-1">{{ $topic->name }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('advisors.show', $advisor) }}" class="btn btn-outline-primary btn-sm">Xem khung giờ & đặt lịch</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-light border text-center">Không tìm thấy giảng viên cố vấn phù hợp.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $advisors->links() }}</div>
@endsection
