<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
    <link rel="stylesheet" href="{{ asset('asset/css/register.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/login.css') }}">
    <style>
        .login-box { margin-top: 80px; }
    </style>
</head>
<body>
    <header class="register-header">
        <div class="header-content">
            <a href="{{ route('home') }}" class="header-logo">
                <img src="{{ asset('asset/img/logolaptoptfd.png') }}" alt="LaptopTF">
            </a>
        </div>
    </header>

    <div class="login-box">
        <h2 style="text-align: center; color: #d70018;">Đặt lại mật khẩu</h2>
        <p style="text-align: center; font-size: 13px; margin-bottom: 20px;">
            Hãy nhập mật khẩu mới cho tài khoản: <b>{{ session('phone') }}</b>
        </p>

        <form action="{{ route('password.change.update') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Mật khẩu mới</label>
                <input type="password" name="mat_khau_moi" class="form-input" placeholder="Nhập mật khẩu mới" required>
                @error('mat_khau_moi') 
                    <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div> 
                @enderror
            </div>

            <div class="form-group">
                <label>Nhập lại mật khẩu</label>
                <input type="password" name="nhap_lai_mat_khau" class="form-input" placeholder="Xác nhận mật khẩu mới" required>
                @error('nhap_lai_mat_khau') 
                    <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div> 
                @enderror
            </div>

            <button type="submit" class="btn-login">Đổi mật khẩu & Đăng nhập</button>
        </form>
    </div>
</body>
</html>