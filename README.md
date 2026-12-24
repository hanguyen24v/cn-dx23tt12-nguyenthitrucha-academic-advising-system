# Website đăng ký tư vấn học tập cho sinh viên

Đồ án xây dựng hệ thống web hỗ trợ sinh viên tra cứu giảng viên cố vấn, đăng ký lịch tư vấn trực tuyến và giúp giảng viên quản lý lịch hẹn khoa học.

## Thông tin đồ án

- **Tên đề tài:** Xây dựng Website đăng ký tư vấn học tập cho sinh viên
- **Sinh viên thực hiện:** Nguyễn Thị Trúc Hà
- **MSSV:** 170123701
- **Lớp:** DX23TT12
- **Ngành:** Công nghệ thông tin
- **Học phần:** Thực tập đồ án chuyên ngành (220266)
- **Giảng viên hướng dẫn:** ThS. Nguyễn Hoàng Duy Thiện (thiennhd@tvu.edu.vn)

## Thông tin liên lạc

- **Tác giả:** Nguyễn Thị Trúc Hà
- **Email:** hantt240698@sv-onuni.edu.vn

## Chức năng chính

- **Chung:** đăng nhập/đăng xuất, phân quyền 3 vai trò (`student`, `lecturer`, `admin`), danh sách giảng viên theo lĩnh vực.
- **Sinh viên:** xem khung giờ rảnh, chọn ca phù hợp, gửi yêu cầu kèm nội dung hỗ trợ, chống trùng lịch, theo dõi trạng thái (`pending`, `approved`, `rejected`, `cancelled`, `completed`), xem link phòng họp, hủy lịch.
- **Giảng viên:** thiết lập khung giờ rảnh, duyệt lịch kèm `meeting_link` và ghi chú, từ chối kèm lý do, đánh dấu hoàn thành.
- **Quản trị:** quản lý giảng viên/lĩnh vực, tìm kiếm & lọc lịch đa tiêu chí (tên/MSSV sinh viên, cố vấn, trạng thái, khoảng thời gian), xem `appointment_status_logs`, sao lưu & phục hồi CSDL với `backup_logs`.
- **Vận hành:** sao lưu/phục hồi dữ liệu MySQL trực tiếp trên giao diện quản trị hoặc qua file SQL trong `setup/`.

## Công nghệ sử dụng

- **Backend:** Laravel 13 (PHP 8.5), Eloquent ORM, Migration, Middleware phân quyền, Validation
- **Frontend:** HTML5, Bootstrap 5, Blade, JavaScript, Vite
- **CSDL:** MySQL 8.4 (8 bảng nghiệp vụ: `users`, `advisor_profiles`, `advising_topics`, `advisor_topic`, `advisor_availabilities`, `appointments`, `appointment_status_logs`, `backup_logs`)
- **Triển khai:** Docker Compose, Nginx, PHP-FPM, phpMyAdmin

## Cấu trúc thư mục

```text
.
├── docker/                 # Cấu hình triển khai Docker (nginx, php, docker-compose)
├── progress-report/        # [Bắt buộc] Báo cáo tiến độ
├── scr/                    # Mã nguồn ứng dụng Laravel + dữ liệu thử (seeders)
├── setup/                  # Tập tin cài đặt, dữ liệu thử, hướng dẫn triển khai
├── soft/                   # Phần mềm liên quan (nếu có)
├── thesis/                 # [Bắt buộc] Tài liệu đồ án
│   ├── abs/                # Báo cáo trình bày (.PPT, .AVI, ...)
│   ├── doc/                # Tài liệu dạng .DOC
│   ├── html/               # Tài liệu dạng web
│   ├── pdf/                # Tài liệu dạng .PDF
│   └── refs/               # Tài liệu tham khảo
├── .gitignore
└── README.md
```

## Chạy nhanh bằng Docker

```bash
cp scr/.env.example scr/.env
docker compose -f docker/docker-compose.yml up -d --build   # dịch vụ assets tự build Bootstrap 5
docker compose -f docker/docker-compose.yml exec -T app php artisan key:generate
docker compose -f docker/docker-compose.yml exec -T app php artisan migrate:fresh --seed --force
```

- Ứng dụng: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- Tài khoản demo (mật khẩu `password`): `170123701@tvu.edu.vn` (sinh viên), `thiennhd@tvu.edu.vn` (giảng viên), `admin@tvu.edu.vn` (quản trị)

Hướng dẫn chi tiết và sơ đồ triển khai xem tại [`setup/INSTALL.md`](setup/INSTALL.md).

## Kiểm thử

```bash
cd scr
php artisan test
```
