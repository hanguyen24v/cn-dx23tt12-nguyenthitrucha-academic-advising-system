@extends('layouts.app')

@section('title', 'Sao lưu & phục hồi')

@section('content')
<h1 class="h3 fw-bold mb-1">Sao lưu & phục hồi hệ thống</h1>
<p class="text-muted mb-4">Sao lưu cơ sở dữ liệu MySQL, phục hồi từ bản sao lưu và xem lịch sử thao tác</p>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Tạo bản sao lưu</div>
            <div class="card-body">
                <p class="small text-muted">Tạo file <code>.sql</code> chứa toàn bộ cấu trúc và dữ liệu của cơ sở dữ liệu hiện tại.</p>
                <form method="POST" action="{{ route('admin.backups.backup') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Sao lưu ngay</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Phục hồi cơ sở dữ liệu</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.backups.restore') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Chọn bản sao lưu có sẵn</label>
                        <select name="backup_file" class="form-select">
                            <option value="">-- Không chọn --</option>
                            @foreach ($files as $file)
                                <option value="{{ $file['name'] }}">{{ $file['name'] }} ({{ number_format($file['size'] / 1024, 1) }} KB)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Hoặc tải lên file .sql</label>
                        <input type="file" name="upload" class="form-control" accept=".sql,.sqlite,.db">
                    </div>
                    <button type="submit" class="btn btn-warning" onclick="return confirm('CẢNH BÁO: Phục hồi sẽ ghi đè dữ liệu hiện tại. Tiếp tục?')">Phục hồi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">File bản sao lưu</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Tên file</th><th>Kích thước</th><th>Ngày tạo</th><th class="text-end">Tải về</th></tr></thead>
            <tbody>
                @forelse ($files as $file)
                    <tr>
                        <td><code>{{ $file['name'] }}</code></td>
                        <td>{{ number_format($file['size'] / 1024, 1) }} KB</td>
                        <td>{{ date('d/m/Y H:i', $file['modified']) }}</td>
                        <td class="text-end"><a href="{{ route('admin.backups.download', $file['name']) }}" class="btn btn-sm btn-outline-primary">Tải</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">Chưa có file sao lưu nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Lịch sử sao lưu / phục hồi (backup_logs)</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light"><tr><th>Thời gian</th><th>Thao tác</th><th>File</th><th>Trạng thái</th><th>Người thực hiện</th><th>Ghi chú</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-{{ $log->type === 'backup' ? 'primary' : 'warning' }}">{{ $log->type }}</span></td>
                        <td><code>{{ $log->file_name ?? '—' }}</code></td>
                        <td><span class="badge bg-{{ $log->status === 'success' ? 'success' : 'danger' }}">{{ $log->status }}</span></td>
                        <td>{{ $log->performedBy?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ $log->note }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Chưa có bản ghi nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
