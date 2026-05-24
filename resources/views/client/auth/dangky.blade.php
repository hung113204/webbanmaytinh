@extends('client.layouts.master')
@section('title', 'Đăng ký tài khoản')

@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/asset/css/register.css') }}">
@endsection

@section('contents')

    {{-- 👇 2. HTML BREADCRUMB (ĐẶT TRƯỚC CONTAINER FORM) --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                {{-- Link về trang chủ --}}
                <a href="{{ route('client.home') }}">
                    <i class="ri-home-line"></i> Trang chủ
                </a>
                
                <span class="sep">/</span>
                
                {{-- Trang hiện tại --}}
                <span class="current">Đăng ký tài khoản</span>
            </div>
        </div>
    </div>

    {{-- 👇 3. PHẦN FORM ĐĂNG KÝ (GIỮ NGUYÊN CODE CỦA BẠN) --}}
    <div class="auth-container">
        <div class="auth-header">
            <h1 class="auth-title">Đăng ký thành viên</h1>
            <div class="auth-mascot">
                <img src="{{ asset('frontend/asset/images/img/rong_tf_like.png') }}" alt="linh thú LaptopTF">
            </div>
        </div>

        <form class="register-form" id="registerForm" action="{{ route('client.register') }}" method="POST">
            @csrf

            <h3 class="form-section-title">Thông tin cá nhân</h3>

            {{-- HỌ TÊN --}}
            <div class="form-row">
                <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}" id="group-name">
                    <label>Họ và tên <span style="color:red">*</span></label>
                    <input type="text" name="name" id="name" spellcheck="false" autocomplete="off"
                        placeholder="Ví dụ: Nguyễn Văn A" value="{{ old('name') }}">
                    <div class="text-danger">
                        <i class="ri-error-warning-fill"></i>
                        <span class="error-text">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                {{-- NGÀY SINH --}}
                <div class="form-group" id="group-ngay_sinh">
                    <label>Ngày sinh</label>
                    <div class="input-with-icon">
                        <input type="text" name="ngay_sinh" id="ngay_sinh" class="input-date" placeholder="dd/mm/yyyy"
                            value="{{ old('ngay_sinh') }}" autocomplete="off">
                        <i class="ri-calendar-line trigger-date" style="cursor: pointer;"></i>
                    </div>
                    <div class="text-danger">
                        @error('ngay_sinh')
                            {{ $message }}
                        @enderror
                    </div>
                </div>
            </div>

            {{-- GIỚI TÍNH --}}
            <div class="form-group" style="margin: 25px 0;">
                <label>Giới tính</label>
                <div style="display: flex; gap: 20px; margin-top: 1px;">
                    <label style="display:flex; align-items:center; gap:5px; cursor:pointer">
                        <input type="radio" name="gioi_tinh" value="1" checked> Nam
                    </label>
                    <label style="display:flex; align-items:center; gap:5px; cursor:pointer">
                        <input type="radio" name="gioi_tinh" value="0"> Nữ
                    </label>
                </div>
            </div>

            <div class="form-row">
                {{-- SỐ ĐIỆN THOẠI --}}
                <div class="form-group {{ $errors->has('so_dien_thoai') ? 'has-error' : '' }}" id="group-so_dien_thoai">
                    <label>Số điện thoại <span style="color:red">*</span></label>
                    <input type="text" name="so_dien_thoai" id="so_dien_thoai" placeholder="Nhập số điện thoại"
                        value="{{ old('so_dien_thoai') }}" autocomplete="off">
                    <div class="text-danger">
                        <i class="ri-error-warning-fill"></i>
                        <span class="error-text">
                            @error('so_dien_thoai')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>
                {{-- EMAIL --}}
                <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}" id="group-email">
                    <label>Email <span style="color:red">*</span></label>
                    <input type="text" name="email" id="email" readonly onfocus="this.removeAttribute('readonly');"
                        placeholder="abc@gmail.com" value="{{ old('email') }}" autocomplete="off">
                    <div class="text-danger">
                        <i class="ri-error-warning-fill"></i>
                        <span class="error-text">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>
            </div>

            {{-- ĐỊA CHỈ --}}
            <div class="form-group" id="group-dia_chi">
                <label>Địa chỉ</label>
                <input type="text" name="dia_chi" id="dia_chi" placeholder="Số nhà, đường, phường/xã..."
                    value="{{ old('dia_chi') }}">
                <div class="text-danger">
                    @error('dia_chi')
                        {{ $message }}
                    @enderror
                </div>
            </div>

            <h3 class="form-section-title">Tạo mật khẩu</h3>
            <div class="form-row">
                {{-- MẬT KHẨU --}}
                <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}" id="group-password">
                    <label>Mật khẩu <span style="color:red">*</span></label>
                    <input type="password" name="password" id="password" readonly
                        onfocus="this.removeAttribute('readonly');" placeholder="Nhập mật khẩu"
                        autocomplete="new-password">
                    <div class="text-danger">
                        <i class="ri-error-warning-fill"></i>
                        <span class="error-text">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                {{-- NHẬP LẠI MẬT KHẨU --}}
                <div class="form-group" id="group-password_confirmation">
                    <label>Nhập lại mật khẩu <span style="color:red">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" readonly
                        onfocus="this.removeAttribute('readonly');" placeholder="Nhập lại mật khẩu"
                        autocomplete="new-password">
                    <div class="text-danger" id="error-password_confirmation">
                        <i class="ri-error-warning-fill"></i>
                        <span class="error-text">Mật khẩu nhập lại không khớp.</span>
                    </div>
                </div>
            </div>

            <div class="policy-container">
                <label class="cps-checkbox">
                    <input type="checkbox" name="newsletter" value="1">
                    <span class="checkmark"></span>
                    <span class="label-text">Đăng ký nhận tin khuyến mãi</span>
                </label>
            </div>

            <div class="bottom-actions">
                {{-- 👇 Link quay lại trang Đăng Nhập --}}
                <a href="{{ route('client.login') }}" class="btn-back">
                    <i class="ri-arrow-left-s-line"></i> Quay lại đăng nhập
                </a>
                <button type="submit" class="btn-submit" id="btnSubmit">Hoàn tất đăng ký</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
@include('client.auth.scripts.cliendangky')
@endpush
