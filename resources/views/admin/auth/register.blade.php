@extends('admin.auth.layout')

@section('title', 'Đăng ký')

@section('content')
<div class="login-box">
    <div class="logo">
        <h1>ĐĂNG KÝ TÀI KHOẢN</h1>
    </div>

    <form action="{{ route('admin.register.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="fullname" placeholder="Họ và Tên" required value="{{ old('fullname') }}">
        </div>

        <div class="form-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Địa chỉ Email" required value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <i class="fas fa-phone"></i>
            <input type="tel" name="phone" placeholder="Số điện thoại" required value="{{ old('phone') }}">
        </div>

        <div class="form-group date-group">
            <i class="fas fa-calendar-alt"></i>
            <input type="date" name="birthday" placeholder="Ngày sinh">
        </div>

        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Mật khẩu" required>
        </div>

        <div class="form-group">
            <i class="fas fa-key"></i>
            <input type="password" name="password_confirmation" placeholder="Xác nhận Mật khẩu" required>
        </div>

        <button type="submit" class="login-btn">Đăng ký</button>
    </form>

    <div class="register-prompt-box">
        Đã có tài khoản?
        <a href="{{ route('admin.login') }}" class="register-link-footer">Quay lại Đăng nhập</a>
    </div>
</div>
@endsection