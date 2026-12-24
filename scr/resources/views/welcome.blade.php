<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Website đăng ký tư vấn học tập') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">CVHT</a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Đăng nhập</a>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="p-5 bg-white rounded-3 shadow-sm border text-center">
                    <h1 class="display-6 fw-bold text-primary mb-3">Website đăng ký tư vấn học tập cho sinh viên</h1>
                    <p class="lead text-secondary mb-4">
                        Hệ thống hỗ trợ sinh viên tra cứu giảng viên cố vấn, chọn khung giờ rảnh và đăng ký buổi tư vấn trực tuyến; giúp giảng viên quản lý lịch hẹn, duyệt/từ chối kèm link phòng họp và lưu vết trạng thái.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">Vào hệ thống</a>
                    <hr class="my-5">
                    <div class="row g-3 text-start">
                        <div class="col-md-4"><div class="p-3 bg-light rounded h-100"><h5 class="fw-bold">Sinh viên</h5><p class="small text-secondary mb-0">Xem cố vấn theo lĩnh vực, chọn khung giờ, gửi yêu cầu và tham gia phòng họp trực tuyến.</p></div></div>
                        <div class="col-md-4"><div class="p-3 bg-light rounded h-100"><h5 class="fw-bold">Giảng viên</h5><p class="small text-secondary mb-0">Mở ca tư vấn, duyệt kèm meeting_link, từ chối có lý do và đánh dấu hoàn thành.</p></div></div>
                        <div class="col-md-4"><div class="p-3 bg-light rounded h-100"><h5 class="fw-bold">Quản trị viên</h5><p class="small text-secondary mb-0">Quản lý danh mục, lọc lịch đa tiêu chí, sao lưu và phục hồi cơ sở dữ liệu.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-top bg-white py-3">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} Nguyễn Thị Trúc Hà &middot; DX23TT12 &middot; Laravel + Bootstrap 5 + MySQL
        </div>
    </footer>
</body>
</html>
