<?php

namespace App\Http\Controllers;

use App\Models\BackupLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\Process\Process;

class BackupController extends Controller
{
    private const DISK = 'local';
    private const FOLDER = 'backups';

    /**
     * Trang quản trị sao lưu: liệt kê lịch sử backup_logs và các file sao lưu hiện có.
     */
    public function index(): View
    {
        $logs = BackupLog::with('performedBy')->latest()->paginate(15);
        $files = collect(Storage::disk(self::DISK)->files(self::FOLDER))
            ->map(fn (string $path) => [
                'name' => basename($path),
                'size' => Storage::disk(self::DISK)->size($path),
                'modified' => Storage::disk(self::DISK)->lastModified($path),
            ])
            ->sortByDesc('modified')
            ->values();

        return view('admin.backups', compact('logs', 'files'));
    }

    /**
     * Tạo bản sao lưu CSDL hiện tại.
     * - MySQL: chạy mysqldump (truyền mật khẩu qua biến môi trường MYSQL_PWD).
     * - SQLite: sao chép file .sqlite.
     * Kết quả (thành công/thất bại) được ghi vào bảng backup_logs.
     */
    public function backup(): RedirectResponse
    {
        $disk = Storage::disk(self::DISK);
        $disk->makeDirectory(self::FOLDER);
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $extension = $connection === 'sqlite' ? 'sqlite' : 'sql';
        $fileName = 'backup-'.$connection.'-'.now()->format('Ymd-His').'.'.$extension;
        $path = $disk->path(self::FOLDER.'/'.$fileName);

        try {
            if ($connection === 'mysql') {
                $command = [
                    'mysqldump',
                    '--host='.($config['host'] ?? '127.0.0.1'),
                    '--port='.($config['port'] ?? '3306'),
                    '--user='.($config['username'] ?? 'root'),
                    '--single-transaction',
                    '--routines',
                    '--triggers',
                    $config['database'],
                ];
                $process = new Process($command, env: ['MYSQL_PWD' => (string) ($config['password'] ?? '')], timeout: 180);
                $handle = fopen($path, 'wb');
                $process->run(function ($type, $buffer) use ($handle) {
                    if ($type === Process::OUT) {
                        fwrite($handle, $buffer);
                    }
                });
                fclose($handle);

                if (! $process->isSuccessful()) {
                    throw new \RuntimeException($process->getErrorOutput() ?: 'mysqldump thất bại.');
                }
            } elseif ($connection === 'sqlite') {
                if (! copy($config['database'], $path)) {
                    throw new \RuntimeException('Không thể sao chép file SQLite.');
                }
            } else {
                throw new \RuntimeException('Chưa hỗ trợ sao lưu cho kết nối '.$connection.'.');
            }

            BackupLog::create([
                'type' => 'backup',
                'target' => $connection,
                'file_name' => $fileName,
                'file_size' => filesize($path),
                'status' => 'success',
                'performed_by' => Auth::id(),
                'note' => 'Sao lưu cơ sở dữ liệu bằng lệnh hệ thống.',
            ]);

            return back()->with('success', 'Đã tạo bản sao lưu '.$fileName.'.');
        } catch (\Throwable $e) {
            @unlink($path);
            BackupLog::create([
                'type' => 'backup',
                'target' => $connection,
                'file_name' => $fileName,
                'status' => 'failed',
                'performed_by' => Auth::id(),
                'note' => mb_substr($e->getMessage(), 0, 800),
            ]);

            return back()->withErrors(['backup' => 'Sao lưu thất bại: '.$e->getMessage()]);
        }
    }

    /**
     * Phục hồi CSDL từ file sao lưu đã chọn hoặc file tải lên.
     * - MySQL: chạy mysql và nạp nội dung .sql.
     * - SQLite: ghi đè file cơ sở dữ liệu.
     * Luôn ghi log trạng thái phục hồi vào backup_logs.
     */
    public function restore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'backup_file' => ['nullable', 'string'],
            'upload' => ['nullable', 'file', 'max:10240', 'mimes:sql,sqlite,db'],
        ], ['upload.max' => 'File sao lưu không được vượt quá 10 MB.']);

        $disk = Storage::disk(self::DISK);
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $fileName = 'restore-'.now()->format('Ymd-His').'-'.preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $disk->putFileAs(self::FOLDER, $file, $fileName);
        } else {
            $fileName = basename((string) ($validated['backup_file'] ?? ''));
            if ($fileName === '' || ! $disk->exists(self::FOLDER.'/'.$fileName)) {
                return back()->withErrors(['restore' => 'Vui lòng chọn một bản sao lưu hợp lệ.']);
            }
        }

        $path = $disk->path(self::FOLDER.'/'.$fileName);
        $log = BackupLog::create([
            'type' => 'restore',
            'target' => $connection,
            'file_name' => $fileName,
            'file_size' => filesize($path),
            'status' => 'failed',
            'performed_by' => Auth::id(),
            'note' => 'Đang thực hiện phục hồi...',
        ]);

        try {
            if ($connection === 'mysql') {
                $command = [
                    'mysql',
                    '--host='.($config['host'] ?? '127.0.0.1'),
                    '--port='.($config['port'] ?? '3306'),
                    '--user='.($config['username'] ?? 'root'),
                    $config['database'],
                ];
                $process = new Process(
                    $command,
                    env: ['MYSQL_PWD' => (string) ($config['password'] ?? '')],
                    input: file_get_contents($path),
                    timeout: 180
                );
                $process->run();

                if (! $process->isSuccessful()) {
                    throw new \RuntimeException($process->getErrorOutput() ?: 'Phục hồi MySQL thất bại.');
                }
            } elseif ($connection === 'sqlite') {
                if (! copy($path, $config['database'])) {
                    throw new \RuntimeException('Không thể ghi đè file SQLite.');
                }
            } else {
                throw new \RuntimeException('Chưa hỗ trợ phục hồi cho kết nối '.$connection.'.');
            }

            $log->update(['status' => 'success', 'note' => 'Phục hồi thành công từ '.$fileName]);

            return back()->with('success', 'Đã phục hồi cơ sở dữ liệu từ '.$fileName.'.');
        } catch (\Throwable $e) {
            $log->update(['note' => mb_substr($e->getMessage(), 0, 800)]);

            return back()->withErrors(['restore' => 'Phục hồi thất bại: '.$e->getMessage()]);
        }
    }

    /**
     * Tải về một file sao lưu (chỉ lấy tên file an toàn bằng basename để tránh path traversal).
     */
    public function download(string $fileName): \Symfony\Component\HttpFoundation\StreamedResponse|RedirectResponse
    {
        $fileName = basename($fileName);
        $path = self::FOLDER.'/'.$fileName;

        if (! Storage::disk(self::DISK)->exists($path)) {
            return back()->withErrors(['download' => 'Không tìm thấy file sao lưu.']);
        }

        return Storage::disk(self::DISK)->download($path);
    }
}
