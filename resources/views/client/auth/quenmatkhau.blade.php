@extends('client.layouts.master')
@section('title', 'Quên mật khẩu')

@section('styles')
    {{-- Tận dụng lại CSS của trang Login cho đồng bộ --}}
    <link rel="stylesheet" href="{{ asset('frontend/asset/css/register.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/asset/css/login.css') }}">
    
    {{-- CSS cho Breadcrumb --}}
    <style>
        .breadcrumb-section {
            background-color: #f5f5f5;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        .breadcrumb-content a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .breadcrumb-content a:hover {
            color: #d70018;
        }
        .breadcrumb-content .sep {
            margin: 0 8px;
            color: #ccc;
            font-size: 12px;
        }
        .breadcrumb-content .current {
            color: #d70018;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
@endsection

@section('contents')
    {{-- 1. THANH ĐIỀU HƯỚNG (BREADCRUMB) --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="{{ route('client.home') }}">
                    <i class="ri-home-line"></i> Trang chủ
                </a>
                <span class="sep">/</span>
                <span class="current">Quên mật khẩu</span>
            </div>
        </div>
    </div>

    {{-- 2. FORM QUÊN MẬT KHẨU --}}
    <div class="container">
        <div class="login-box"> {{-- Dùng class login-box để khung giống hệt trang đăng nhập --}}
            <h2 style="text-align: center; color: #d70018; margin-bottom: 15px;">Quên mật khẩu?</h2>
            
            <p style="font-size: 14px; color: #666; margin-bottom: 25px; text-align: center; line-height: 1.5;">
                Đừng lo lắng! Hãy nhập <strong>Email</strong> bạn đã đăng ký.<br>
                Chúng tôi sẽ gửi mã xác thực để bạn đặt lại mật khẩu.
            </p>

            {{-- Hiển thị thông báo thành công nếu có --}}
            @if(session('success'))
                <div style="background: #e6f9f0; color: #06bc60; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
                    <i class="ri-checkbox-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Hiển thị lỗi nếu email không tồn tại --}}
            @if(session('error'))
                <div class="alert-error">
                    <i class="ri-error-warning-fill"></i> {{ session('error') }}
                </div>
            @endif

            <form action="" method="POST"> {{-- Bạn điền route xử lý sau --}}
                @csrf
                
                <div class="form-group @error('email') error @enderror">
                    <label>Email đăng ký</label>
                    <input type="text" name="email" id="email" 
                           class="form-input" 
                           placeholder="Ví dụ: abc@gmail.com" 
                           value="{{ old('email') }}" autocomplete="off">
                    
                    <div class="text-danger">
                        @error('email') <i class="ri-error-warning-fill"></i> {{ $message }} @enderror
                    </div>
                </div>

                <button type="submit" class="btn-login">Gửi mã xác thực</button>
                
                <div style="margin-top: 20px; text-align: center; font-size: 13px;">
                    <a href="{{ route('client.login') }}" style="color: #666; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="ri-arrow-left-s-line"></i> Quay lại đăng nhập
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection