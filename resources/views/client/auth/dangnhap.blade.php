@extends('client.layouts.master')
@section('title', 'Đăng nhập tài khoản')
@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/asset/css/login.css') }}">
@endsection

@section('contents')
<div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                {{-- Link về trang chủ --}}
                <a href="{{ route('client.home') }}">
                    <i class="ri-home-line"></i> Trang chủ
                </a>
                <span class="sep">/</span>
                {{-- Trang hiện tại --}}
                <span class="current">Đăng nhập tài khoản</span>
            </div>
        </div>
    </div>
<div class="container">
    <div class="login-box">
        <h2 style="text-align: center; color: #d70018; margin-bottom: 25px;">Đăng nhập</h2>

      {{--  @if(session('success'))
            <div style="background: #e6f9f0; color: #06bc60; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
                <i class="ri-checkbox-circle-fill"></i> {{ session('success') }}
            </div>
        @endif --}}
        <form action="{{ route('client.login') }}" method="POST" id="loginForm">
            @csrf
            
            {{-- QUAN TRỌNG: Đổi so_dien_thoai thành email để khớp với Controller --}}
            <div class="form-group @error('email') error @enderror">
                <label>Email đăng nhập</label> 
                <input type="text" name="email" id="email" 
                       class="form-input" 
                       placeholder="Nhập email của bạn" autocomplete="off"
                       value="{{ old('email') }}">
                
                <div class="text-danger" id="error-email">
                    @error('email') <i class="ri-error-warning-fill"></i> {{ $message }} @enderror
                </div>
            </div>

            {{-- QUAN TRỌNG: Đổi mat_khau thành password để khớp với Controller --}}
            <div class="form-group @error('password') error @enderror">
                <label>Mật khẩu</label>
                <input type="password" name="password" id="password"  
                       class="form-input" autocomplete="new-password"
                       placeholder="Nhập mật khẩu">
                
                <div class="text-danger" id="error-pass">
                    @error('password') <i class="ri-error-warning-fill"></i> {{ $message }} @enderror
                </div>

              <a href="{{ route('client.forgot_password') }}" class="forgot-link">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn-login" id="btnLogin">Đăng nhập ngay</button>
            
            <p style="text-align: center; font-size: 13px; margin-top: 20px;">
                Chưa có tài khoản? 
                {{-- Sửa link sang trang đăng ký --}}
                <a href="{{ route('client.register') }}" style="color: #d70018; font-weight: 600; text-decoration: none;">Đăng ký</a>
            </p>
        </form>
    </div>
</div>
@endsection