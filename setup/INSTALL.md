# Hướng dẫn cài đặt và triển khai

Hướng dẫn cài đặt, khởi chạy và khôi phục hệ thống **Website đăng ký tư vấn học tập cho sinh viên** (Laravel + Bootstrap 5 + MySQL + phpMyAdmin + Docker).

## 1. Yêu cầu

- Docker >= 24 và Docker Compose v2 (`docker compose`)
- Git
- (Không bắt buộc) Node.js >= 20 nếu cần build lại giao diện ngoài Docker

## 2. Sơ đồ triển khai

```text
                          ┌───────────────────────────────┐
   Trình duyệt  ──:8080──▶│  web (nginx:1.27-alpine)      │
                          │  root: /var/www/html/public   │
                          └──────────────┬────────────────┘
                                         │ fastcgi_pass app:9000
                                         ▼
                          ┌───────────────────────────────┐
                          │  app (php:8.5-fpm + Composer) │
                          │  Laravel 13                   │
                          │  volume: ../scr               │
                          └──────────────┬────────────────┘
                                         │ PDO MySQL (db:3306)
                                         ▼
   Trình duyệt  ──:8081──▶┌───────────────────────────────┐
                          │  db (mysql:8.4)               │
                          │  volume: db_data              │
                          └──────────────▲────────────────┘
                                         │ PMA_HOST=db
                          ┌──────────────┴────────────────┐
                          │  phpmyadmin:5                 │
                          └───────────────────────────────┘
```

| Dịch vụ | Vai trò | Cổng / URL |
|---|---|---|
| `assets` | Node 22, tự `npm install && npm run build` (Bootstrap 5) | chạy một lần lúc khởi động |
| `web` | Nginx, phục vụ ứng dụng | http://localhost:8080 |
| `app` | PHP-FPM 8.5, chạy Laravel | nội bộ `app:9000` |
| `db` | MySQL 8.4, lưu 8 bảng nghiệp vụ | `localhost:3306` |
| `phpmyadmin` | Quản trị CSDL bằng web | http://localhost:8081 |

## 3. Cài đặt bằng Docker (khuyến nghị)

Thực hiện tại **thư mục gốc** của repository:

```bash
# 1. Tạo file môi trường cho Laravel (đã cấu hình kết nối đến service db)
cp scr/.env.example scr/.env

# 2. Khởi tạo khóa ứng dụng (nếu chưa có)
docker compose -f docker/docker-compose.yml exec -T app php artisan key:generate

# 3. Khởi động toàn bộ dịch vụ (lần đầu sẽ build image PHP)
docker compose -f docker/docker-compose.yml up -d --build

# 4. Cài dependency PHP (nếu chưa có thư mục scr/vendor)
docker compose -f docker/docker-compose.yml exec -T app composer install

# 5. Tạo bảng và nạp dữ liệu mẫu (8 bảng nghiệp vụ + tài khoản demo)
docker compose -f docker/docker-compose.yml exec -T app php artisan migrate:fresh --seed --force

# 6. (Không bắt buộc) Build lại giao diện Bootstrap 5
docker compose -f docker/docker-compose.yml run --rm assets
```

> Dịch vụ `assets` tự chạy `npm install && npm run build` khi `up --build`, nên `scr/public/build` luôn sẵn sàng trước khi `app` khởi động.

> Lưu ý: `docker-compose.yml` dùng biến `UID`/`GID` (mặc định `1000:1000`) để tiến trình PHP có quyền ghi vào `scr/storage` và `scr/bootstrap/cache` trên host.

Truy cập:

- Ứng dụng: **http://localhost:8080**
- phpMyAdmin: **http://localhost:8081**
  - Giảng viên/CSDL: `academic_advising` / `secret`
  - Quản trị MySQL (root): `root` / `rootsecret`

## 4. Tài khoản demo

Tất cả tài khoản có mật khẩu: `password`

| Vai trò | Email | Ghi chú |
|---|---|---|
| Sinh viên | `170123701@tvu.edu.vn` | MSSV 170123701 |
| Giảng viên | `thiennhd@tvu.edu.vn` | Cố vấn môn Lập trình web / CSDL / Đồ án |
| Giảng viên | `lantt@tvu.edu.vn` | Cố vấn môn CSDL / SDD / Đồ án |
| Giảng viên | `minhnv@tvu.edu.vn` | Cố vấn môn Web / Mạng / Đồ án |
| Quản trị | `admin@tvu.edu.vn` | Quản lý danh mục, lọc lịch, sao lưu/phục hồi |

## 5. Dữ liệu thử

- `setup/init.sql`: script khởi tạo chạy tự động lần đầu khi container MySQL được tạo.
- `setup/sample-data.sql`: bản dump MySQL đầy đủ cấu trúc + dữ liệu mẫu (8 bảng nghiệp vụ, 3 giảng viên, 3 sinh viên, 5 lĩnh vực, các khung giờ và 4 lịch hẹn mẫu ở các trạng thái `pending`, `approved`, `rejected`, `completed`). Có thể nhập trực tiếp qua phpMyAdmin → Import.
- Seeders trong `scr/database/seeders/`: nguồn tạo dữ liệu mẫu bằng `php artisan db:seed`.

Nạp dữ liệu mẫu bằng lệnh:

```bash
docker compose -f docker/docker-compose.yml exec -T app php artisan migrate:fresh --seed --force
```

Hoặc nạp file SQL:

```bash
docker compose -f docker/docker-compose.yml exec -T db sh -c 'MYSQL_PWD=secret mysql -uacademic_advising academic_advising' < setup/sample-data.sql
```

## 6. Chạy không dùng Docker (localhost / XAMPP / Laragon)

Yêu cầu PHP >= 8.4.1, Composer, Node.js, MySQL 8+.

```bash
cd scr
cp .env.example .env
# Sửa DB_HOST=127.0.0.1, DB_DATABASE, DB_USERNAME, DB_PASSWORD trong .env
composer install
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

## 7. Các lệnh hữu ích

```bash
# Xem trạng thái dịch vụ
docker compose -f docker/docker-compose.yml ps

# Xem log ứng dụng
docker compose -f docker/docker-compose.yml logs -f app

# Chạy kiểm thử tự động
docker compose -f docker/docker-compose.yml exec -T app php artisan test

# Dừng dịch vụ (giữ dữ liệu)
docker compose -f docker/docker-compose.yml down

# Dừng và xóa toàn bộ dữ liệu CSDL
docker compose -f docker/docker-compose.yml down -v
```
