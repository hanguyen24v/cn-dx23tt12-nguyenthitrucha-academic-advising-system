# Báo cáo rà soát dự án & tiến độ thực hiện

- **Ngày rà soát:** 24/12/2026
- **Dự án:** Website đăng ký tư vấn học tập cho sinh viên (`academic-advising-system`)
- **Sinh viên thực hiện:** Nguyễn Thị Trúc Hà — MSSV 170123701 — DX23TT12
- **Giảng viên hướng dẫn:** ThS. Nguyễn Hoàng Duy Thiện
- **Phạm vi:** Toàn bộ repository (cấu trúc thư mục, mã nguồn Laravel, CSDL, Docker, giao diện Bootstrap 5, tài liệu, kiểm thử)

---

## 1. Tổng quan kết quả

| Hạng mục | Trạng thái | Ghi chú |
|---|---|---|
| Cấu trúc thư mục theo quy định đồ án | Đạt | `setup/`, `scr/`, `progress-report/`, `thesis/{doc,pdf,html,abs,refs}/`, `soft/`, `docker/`, `README.md`, `.gitignore` |
| `.gitignore` | Đạt | Loại trừ `task.md`, `note/`, `.env`, `vendor/`, `node_modules/`, `public/build`, log, file IDE/HĐH |
| Ứng dụng Laravel + Bootstrap 5 | Đạt | Laravel 13, 8 bảng nghiệp vụ, 3 vai trò, giao diện Blade + Bootstrap 5/Vite |
| Docker hosting + MySQL + phpMyAdmin | Đạt | Đã chạy thực tế: `web=200`, `phpmyadmin=200`, `db` healthy |
| Dữ liệu thử | Đạt | `setup/sample-data.sql` (dump MySQL thật) + seeders trong `scr/database/seeders/` |
| Kiểm thử tự động | Đạt | `php artisan test`: 9 tests / 43 assertions (chạy tốt cả host lẫn container) |
| Sao lưu & phục hồi | Đạt | Chạy thành công qua giao diện quản trị (MySQL `mysqldump`/`mysql`), có `backup_logs` |
| README.md & thông tin liên lạc | Đạt | Đã bổ sung Email của tác giả |
| Tài liệu đồ án (`thesis/`, báo cáo tiến độ) | Một phần | Đã có đề cương tại `thesis/doc/`; các thư mục còn lại chờ bổ sung sản phẩm cuối kỳ |

---

## 2. Chi tiết rà soát

### 2.1. Cấu trúc repository

- Đề cương đã nằm đúng chỗ: `thesis/doc/DE_CUONG_DO_AN_NGUYEN_THI_TRUC_HA.docx`.
- `scr/README.md` trước đây là README mặc định của Laravel → **đã thay** bằng hướng dẫn ngắn gọn, trỏ tới `README.md` gốc, `setup/INSTALL.md` và `progress-report/`.
- Các thư mục trống (`progress-report/`, `thesis/{pdf,html,abs,refs}/`, `soft/`) có `.gitkeep` để Git lưu cấu trúc; báo cáo rà soát này là báo cáo tiến độ đầu tiên trong `progress-report/`.

### 2.2. Mã nguồn & CSDL

- **8 bảng theo đề cương:** `users`, `advisor_profiles`, `advising_topics`, `advisor_topic`, `advisor_availabilities`, `appointments`, `appointment_status_logs`, `backup_logs`.
- **Phân quyền:** middleware `EnsureRole` (`role:student|lecturer|admin`) + kiểm tra quyền sở hữu bản ghi trong `AppointmentController::checkAccess()` (sinh viên chỉ xem lịch của mình; giảng viên chỉ xử lý lịch của mình; admin toàn quyền).
- **Chống trùng lịch:** kiểm tra giao đoạn thời gian trong `AppointmentController::hasConflict()` (khi đặt và khi duyệt) và `AvailabilityController::store()` (khi mở ca).
  - **Lỗi phát hiện & đã sửa:** so sánh `available_date` bằng `where()` trên SQLite lưu dạng `YYYY-MM-DD 00:00:00` → đã đổi sang `whereDate()` trong `AvailabilityController`, `ScheduleSeeder`, `SampleAppointmentsSeeder`.
- **Kiểm thử:** `tests/Feature/AdvisingSystemTest.php` phủ đăng nhập, đặt lịch, chống trùng, duyệt kèm link họp, từ chối, hoàn thành, phân quyền, lọc đa tiêu chí, quản lý khung giờ, sao lưu/phục hồi.
  - **Lỗi phát hiện & đã sửa:** `phpunit.xml` thêm `force="true"` cho `APP_ENV=testing` và bỏ `APP_ENV: local` khỏi `docker-compose.yml` để test không bị CSRF 419 khi chạy trong container; test dùng file SQLite thực để kiểm thử backup/restore.
- Rà soát cú pháp: `php -l` toàn bộ file PHP → **không lỗi**; không còn `dd()`, `dump()`, `TODO`, `FIXME`, log debug.

### 2.3. Docker & triển khai

Các điểm đã khắc phục trong đợt ràsoát để `docker compose up -d --build` chạy ổn định trên máy có PHP 8.5:

| Vấn đề đã gặp | Cách xử lý |
|---|---|
| `php:8.3-fpm` không chạy được dependency yêu cầu PHP >= 8.4.1 | Đổi sang `php:8.5-fpm` |
| `tempnam(): file created in the system's temporary directory` (500) do `www-data` không ghi `storage/framework/views` | Thêm `user: "${UID:-1000}:${GID:-1000}"` cho dịch vụ `app` |
| Chưa có `mysqldump`/`mysql` trong image PHP | Cài `default-mysql-client` trong `docker/php/Dockerfile` |
| `scr/public/build` bị `.gitignore` loại trừ → thiếu manifest Vite nếu chỉ chạy Docker | Thêm dịch vụ `assets` (Node 22) tự `npm install && npm run build` trước khi `app` chạy |
| `app`/`phpmyadmin` có thể khởi động trước khi MySQL sẵn sàng | Thêm `healthcheck` cho `db` và `depends_on: condition: service_healthy` |

### 2.4. Bảo mật

- CSRF bật cho mọi form POST/DELETE; mật khẩu hash; không có đăng ký công khai gán role.
- Thông tin DB truyền qua biến môi trường; sao lưu/phục hồi dùng `MYSQL_PWD` (không lộ mật khẩu trên command line), giới hạn tên file bằng `basename()` và chỉ admin truy cập.
- **Khuyến nghị cho môi trường thật:** đổi mật khẩu mặc định `password`, tắt `APP_DEBUG=false`, đổi `rootsecret`, giới hạn quyền upload restore và cân nhắc tạo mã lịch hẹn bằng UUID/sequence an toàn dưới tải đồng thời.

---

## 3. Kết quả kiểm chứng sau rà soát

```bash
# Cú pháp PHP
find scr/app scr/bootstrap scr/config scr/database scr/routes scr/tests -name '*.php' \
  -print0 | xargs -0 -n1 php -l        # OK

# Kiểm thử (host & container)
php artisan test                       # 9 passed, 43 assertions
docker compose -f docker/docker-compose.yml exec -T app php artisan test   # 9 passed, 43 assertions

# Docker
docker compose -f docker/docker-compose.yml config --quiet                 # OK
docker compose -f docker/docker-compose.yml up -d --build                  # assets build xong, db healthy
curl -I http://localhost:8080/         # 200
curl -I http://localhost:8081/         # 200
docker compose -f docker/docker-compose.yml exec -T app php artisan migrate:fresh --seed --force   # OK
```

---

## 4. Công việc còn lại trước khi nộp

1. **Bắt buộc:** điền email và số điện thoại liên hệ thật của tác giả vào `README.md` (mục *Thông tin liên lạc*).
2. Bổ sung báo cáo tiến độ theo tuần vào `progress-report/` (đề cương có kế hoạch 7 tuần từ 06/12/2026 đến 24/01/2027).
3. Bổ sung tài liệu đồ án vào `thesis/{doc,pdf,html,abs,refs}/` (báo cáo, slide, tài liệu tham khảo đặt tên theo quy ước).
4. Chụp ảnh giao diện & ghi kết quả kiểm thử trùng lịch/phân quyền/phục hồi vào Chương 4 của báo cáo.
5. Không commit `note/`, `task.md`, `scr/.env`, `scr/vendor/`, `scr/node_modules/`, `scr/storage/logs/` (đã được `.gitignore` lo).

---

## 5. Gợi ý commit message (Conventional Commits)

Thứ tự đề xuất khi đưa toàn bộ dự án lên GitHub (mỗi commit một ý nghĩa rõ ràng, tiếng Việt hoặc tiếng Anh nhất quán):

| STT | Phạm vi | Commit message gợi ý |
|---|---|---|
| 1 | Khởi tạo | `chore: initialize Laravel 13 project with Bootstrap 5 and repo structure` |
| 2 | Cấu trúc & bỏ qua tệp | `chore: add .gitignore and required thesis folder layout` |
| 3 | Cơ sở dữ liệu | `feat(db): add migrations and seeders for 8 advising tables` |
| 4 | Xác thực & phân quyền | `feat(auth): add role-based login and EnsureRole middleware` |
| 5 | Tra cứu cố vấn | `feat(advisors): list advisors by topic and show available slots` |
| 6 | Đặt lịch | `feat(appointments): allow students to book slots with overlap prevention` |
| 7 | Phê duyệt & trạng thái | `feat(appointments): approve with meeting link, reject with reason, track status logs` |
| 8 | Khung giờ & quản trị | `feat(admin): manage advisor schedules, topics and multi-criteria appointment search` |
| 9 | Sao lưu/phục hồi | `feat(backup): add MySQL dump/restore with backup_logs` |
| 10 | Giao diện | `style(ui): build Bootstrap 5 Blade layout for all roles` |
| 11 | Docker | `feat(docker): add nginx, php-fpm 8.5, mysql, phpmyadmin and asset builder` |
| 12 | Tài liệu & dữ liệu mẫu | `docs: add README, deployment guide and sample SQL dump` |
| 13 | Kiểm thử | `test: add feature tests for booking, roles, scheduling and backup` |
| 14 | Rà soát | `fix: resolve Docker permissions, PHP version and date comparison issues` |
| 15 | Báo cáo tiến độ | `docs(progress-report): add project review report dated 2026-12-24` |

Ví dụ tạo commit cuối cùng:

```bash
git add progress-report/BAO_CAO_RA_SOAT_2026-12-24.md
git commit -m "docs(progress-report): add project review report dated 2026-12-24"
```

> Nếu nộp một lần duy nhất cho toàn bộ đồ án, có thể dùng message tổng hợp:
> `feat: complete academic advising system with Laravel, Bootstrap 5 and Docker`
