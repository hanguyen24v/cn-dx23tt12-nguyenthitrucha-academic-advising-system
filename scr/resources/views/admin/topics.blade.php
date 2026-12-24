@extends('layouts.app')

@section('title', 'Quản lý lĩnh vực tư vấn')

@section('content')
<h1 class="h3 fw-bold mb-4">Quản lý lĩnh vực tư vấn</h1>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Thêm lĩnh vực</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.topics.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small">Mã</label><input name="code" class="form-control" maxlength="30" value="{{ old('code') }}" required></div>
                    <div class="mb-2"><label class="form-label small">Tên lĩnh vực</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
                    <div class="mb-3"><label class="form-label small">Mô tả</label><textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea></div>
                    <button type="submit" class="btn btn-primary btn-sm">Thêm lĩnh vực</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Danh sách lĩnh vực</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Mã</th><th>Tên</th><th>Mô tả</th><th>Số cố vấn</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($topics as $topic)
                            <tr>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $topic->code }}</span></td>
                                <td class="fw-semibold">{{ $topic->name }}</td>
                                <td class="small text-muted">{{ $topic->description }}</td>
                                <td>{{ $topic->advisors_count }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.topics.destroy', $topic) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa lĩnh vực này?')">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Chưa có lĩnh vực nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $topics->links() }}</div>
    </div>
</div>
@endsection
