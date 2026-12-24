@extends('layouts.app')

@section('title', 'Quản lý giảng viên cố vấn')

@section('content')
<h1 class="h3 fw-bold mb-4">Quản lý giảng viên cố vấn</h1>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Thêm giảng viên</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.advisors.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Họ tên</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
                    <div class="mb-2"><label class="form-label small">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                    <div class="mb-2"><label class="form-label small">Chức danh</label><input name="academic_title" class="form-control" placeholder="ThS., TS." value="{{ old('academic_title') }}"></div>
                    <div class="mb-2"><label class="form-label small">Khoa / Bộ môn</label><input name="department" class="form-control" value="{{ old('department') }}"></div>
                    <div class="mb-2"><label class="form-label small">Phòng làm việc</label><input name="office" class="form-control" value="{{ old('office') }}"></div>
                    <div class="mb-2"><label class="form-label small">Giới thiệu</label><textarea name="bio" rows="2" class="form-control">{{ old('bio') }}</textarea></div>
                    <div class="mb-3">
                        <label class="form-label small">Lĩnh vực tư vấn</label>
                        @foreach ($topics as $topic)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="topics[]" value="{{ $topic->id }}" id="topic{{ $topic->id }}">
                                <label class="form-check-label small" for="topic{{ $topic->id }}">{{ $topic->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Thêm giảng viên</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Danh sách cố vấn</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Cố vấn</th><th>Lĩnh vực</th><th>Hiển thị</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($advisors as $advisor)
                            <tr>
                                <td><strong>{{ $advisor->displayName() }}</strong><br><small class="text-muted">{{ $advisor->user->email }}</small></td>
                                <td>
                                    @foreach ($advisor->topics as $topic)
                                        <span class="badge bg-light text-primary border me-1">{{ $topic->name }}</span>
                                    @endforeach
                                </td>
                                <td><span class="badge bg-{{ $advisor->is_active ? 'success' : 'secondary' }}">{{ $advisor->is_active ? 'Đang mở' : 'Ẩn' }}</span></td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.advisors.toggle', $advisor) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $advisor->is_active ? 'Ẩn' : 'Mở' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Chưa có giảng viên.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $advisors->links() }}</div>
    </div>
</div>
@endsection
