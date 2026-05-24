@extends('client.layouts.member')

@section('title', 'Đổi mật khẩu')
@section('breadcrumb-name', 'Đổi mật khẩu')

@section('member-content')

    {{-- Header của trang Password --}}
    <div class="content-header">
        <div class="header-icon">
            <i class="ri-lock-password-line"></i>
        </div>
        <div>
            <h2>Đổi mật khẩu</h2>
            <p>Để bảo mật tài khoản, vui lòng không chia sẻ mật khẩu cho người khác.</p>
        </div>
    </div>

    {{-- CSS riêng cho form password (nếu chưa có trong file css chung) --}}
    <style>
        .custom-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        .password-input-wrapper { position: relative; }
        .password-input-wrapper input { width: 100%; padding: 10px 15px 10px 45px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        .password-input-wrapper .field-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #888; font-size: 18px; }
        .btn-password { margin-top: 20px; }
    </style>

    <div class="password-form-container">
        <form action="{{ route('client.account.change_password') }}" method="POST">
            @csrf
            
            {{-- Mật khẩu hiện tại --}}
            <div class="form-group custom-group" style="margin-bottom: 20px;">
                <label>Mật khẩu hiện tại</label>
                <div class="password-input-wrapper">
                    <input type="password" name="current_password" placeholder="Nhập mật khẩu cũ">
                    <i class="ri-lock-password-line field-icon"></i>
                </div>
                @error('current_password') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="row-password" style="display: flex; gap: 20px; flex-wrap: wrap;">
                {{-- Mật khẩu mới --}}
                <div class="form-group custom-group" style="flex: 1; min-width: 250px;">
                    <label>Mật khẩu mới</label>
                    <div class="password-input-wrapper">
                        <input type="password" name="password" placeholder="Nhập mật khẩu mới">
                        <i class="ri-key-2-line field-icon"></i>
                    </div>
                    @error('password') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                {{-- Xác nhận mật khẩu mới --}}
                <div class="form-group custom-group" style="flex: 1; min-width: 250px;">
                    <label>Nhập lại mật khẩu mới</label>
                    <div class="password-input-wrapper">
                        <input type="password" name="password_confirmation" placeholder="Xác nhận mật khẩu">
                        <i class="ri-check-double-line field-icon"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary-custom btn-password">
                <i class="ri-lock-unlock-line"></i> Xác nhận đổi
            </button>
        </form>
    </div>
@endsection