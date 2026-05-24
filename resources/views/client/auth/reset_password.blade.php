@extends('client.layouts.master')
@section('title', 'Đặt lại mật khẩu')

@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/asset/css/login.css') }}">
    <style>
        .breadcrumb-section {
            background-color: #f5f5f5;
            padding: 15px 0;
            margin-bottom: 30px;
        }
    </style>
@endsection

@section('contents')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-section">
        <div class="container">
             <a href="{{ route('client.home') }}" style="color: #666; text-decoration: none;">Trang chủ</a> 
             <span style="margin: 0 5px; color: #ccc;">/</span> 
             <span style="color: #d70018; font-weight: 600;">Đặt lại mật khẩu</span>
        </div>
    </div>

    <div class="container">
        <div class="login-box">
            <h2 style="text-align: center; color: #d70018; margin-bottom: 20px;">Đặt lại mật khẩu</h2>
            
            @if(session('success'))
                <div style="background: #e6f9f0; color: #06bc60; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: #fff5f5; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    {{ session('error') }}
                </div>
            @endif

          <form action="{{ route('client.password.update') }}" method="POST">
                @csrf
                
                {{-- 1. Nhập OTP --}}
                <div class="form-group">
                    <label>Mã xác thực (OTP) <span style="color:red">*</span></label>
                    <input type="text" name="otp" class="form-input" placeholder="Nhập 6 số trong email" required autocomplete="off">
                </div>

                {{-- 2. Mật khẩu mới --}}
                <div class="form-group">
                    <label>Mật khẩu mới <span style="color:red">*</span></label>
                    <input type="password" name="password" class="form-input" placeholder="Nhập mật khẩu mới" required>
                    @error('password') <span style="color:red; font-size:12px;">{{ $message }}</span> @enderror
                </div>

                {{-- 3. Nhập lại mật khẩu --}}
                <div class="form-group">
                    <label>Nhập lại mật khẩu <span style="color:red">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Xác nhận mật khẩu" required>
                </div>

                <button type="submit" class="btn-login">Xác nhận đổi mật khẩu</button>
            </form>
        </div>
    </div>
@endsection