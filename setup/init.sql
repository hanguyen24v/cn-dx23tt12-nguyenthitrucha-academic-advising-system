-- Khởi tạo cơ sở dữ liệu cho Website đăng ký tư vấn học tập
-- File này được MySQL tự động chạy khi container db khởi tạo lần đầu.

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- CSDL `academic_advising` được tạo tự động qua MYSQL_DATABASE trong docker-compose.yml.
-- Các bảng ứng dụng được tạo bằng Laravel migrations và nạp dữ liệu mẫu bằng seeders:
--   docker compose -f docker/docker-compose.yml exec -T app php artisan migrate:fresh --seed --force
-- Ngoài ra có thể nhập trực tiếp file setup/sample-data.sql qua phpMyAdmin.
