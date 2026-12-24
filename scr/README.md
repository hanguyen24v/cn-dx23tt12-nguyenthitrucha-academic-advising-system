# Mã nguồn ứng dụng Laravel

Thư mục này chứa toàn bộ mã nguồn của **Website đăng ký tư vấn học tập cho sinh viên** (Laravel 13 + Bootstrap 5).

- Hướng dẫn cài đặt, chạy Docker và dữ liệu mẫu: [`../setup/INSTALL.md`](../setup/INSTALL.md)
- Hướng dẫn chung và thông tin tác giả: [`../README.md`](../README.md)
- Báo cáo rà soát dự án: [`../progress-report/`](../progress-report/)

## Cấu trúc chính

```text
app/            Controllers, Models, Middleware
bootstrap/      Cấu hình khởi tạo ứng dụng
config/         Cấu hình Laravel
database/       Migrations, Factories, Seeders (dữ liệu thử)
resources/      Blade views, CSS/JS (Bootstrap 5 qua Vite)
routes/         Định nghĩa route web
storage/        Log, cache, file sao lưu
tests/          Kiểm thử Feature/Unit
```

## Lệnh thường dùng

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan test
php artisan serve
```
