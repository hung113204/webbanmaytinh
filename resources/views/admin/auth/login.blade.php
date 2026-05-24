@extends('admin.auth.layout')

@section('title', 'Đăng nhập')

@section('content')
<div class="login-box">
    <div class="logo">
        <h1>ADMIN PANEL</h1>
    </div>
    
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px; text-align: center;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.auth.login') }}" method="POST">
        @csrf
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="email" name="email" placeholder="Email đăng nhập" autocomplete="off" required value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" autocomplete="new-password" placeholder="Mật khẩu" required>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0 30px; font-size: 14px;">
            <label><input type="checkbox" name="remember"> Ghi nhớ đăng nhập</label>
        </div>

        <button type="submit" class="login-btn">Đăng nhập ngay</button>
    </form>
</div>
@endsection