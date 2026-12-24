@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold text-primary mb-1">Đăng nhập hệ thống</h1>
                <p class="text-muted small mb-4">Website đăng ký tư vấn học tập cho sinh viên</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>
            </div>
        </div>

        <div class="card border-0 bg-light mt-3">
            <div class="card-body p-3 small">
                <div class="fw-semibold mb-2">Tài khoản demo (mật khẩu: <code>password</code>)</div>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Sinh viên</td><td><code>170123701@tvu.edu.vn</code></td></tr>
                    <tr><td class="text-muted">Giảng viên</td><td><code>thiennhd@tvu.edu.vn</code></td></tr>
                    <tr><td class="text-muted">Quản trị</td><td><code>admin@tvu.edu.vn</code></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
