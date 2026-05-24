
@extends('client.layouts.member')

@section('title', 'Thông tin tài khoản')
@section('breadcrumb-name', 'Hồ sơ cá nhân')

{{-- 2. Đẩy nội dung vào section 'member-content' --}}
@section('member-content')

    {{-- Header của trang Profile --}}
    <div class="content-header">
        <div class="header-icon">
            <i class="ri-user-settings-line"></i>
        </div>
        <div>
            <h2>Hồ sơ của tôi</h2>
            <p>Quản lý thông tin hồ sơ để bảo mật tài khoản</p>
        </div>
    </div>

    {{-- Form thông tin --}}
    <div class="profile-form-container">
        
        <form action="{{ route('client.account.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row" style="display: flex; gap: 30px; flex-wrap: wrap;">
                
                {{-- CỘT TRÁI: AVATAR --}}
                <div class="col-left" style="width: 250px; text-align: center; border-right: 1px solid #eee; padding-right: 20px;">
                    <div class="avatar-wrapper" style="margin-bottom: 20px;">
                        <div style="width: 120px; height: 120px; background: #f8f9fa; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            @if(isset($user->avatar) && $user->avatar)
                                <img src="{{ asset($user->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <span style="font-size: 48px; font-weight: bold; color: #d70018;">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Input chọn ảnh (ẩn) và nút bấm giả --}}
                    <input type="file" id="avatarInput" name="avatar" style="display: none;" accept="image/*">
                    <button type="button" onclick="document.getElementById('avatarInput').click()" 
                            style="border: 1px solid #ddd; background: #fff; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; color: #555; transition: 0.3s;">
                        <i class="ri-camera-line"></i> Chọn ảnh
                    </button>
                    <div style="margin-top: 10px; font-size: 12px; color: #888;">
                        Dung lượng file tối đa: 2MB<br>Định dạng: .JPEG, .PNG
                    </div>
                </div>

                {{-- CỘT PHẢI: FORM INPUT --}}
                <div class="col-right" style="flex: 1; min-width: 300px;">
                    
                    {{-- Tên --}}
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Họ và tên</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                        @error('name') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    {{-- Email (Readonly) --}}
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; color: #666; cursor: not-allowed;">
                    </div>

                    {{-- Số điện thoại (Sửa name="phone" thành "so_dien_thoai") --}}
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $user->so_dien_thoai ?? '') }}" 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                        @error('so_dien_thoai') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    {{-- Ngày sinh & Giới tính (Hai cái này nằm trên 1 dòng) --}}
                    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Ngày sinh</label>
                            <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $user->ngay_sinh ?? '') }}"
                                   style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Giới tính</label>
                            <div style="display: flex; gap: 20px; align-items: center; height: 42px;">
                                <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                    <input type="radio" name="gioi_tinh" value="1" {{ old('gioi_tinh', $user->gioi_tinh) == 1 ? 'checked' : '' }}> Nam
                                </label>
                                <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                    <input type="radio" name="gioi_tinh" value="0" {{ old('gioi_tinh', $user->gioi_tinh) === 0 ? 'checked' : '' }}> Nữ
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Địa chỉ (Sửa name="address" thành "dia_chi") --}}
                    <div class="form-group" style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Địa chỉ</label>
                        <input type="text" name="dia_chi" value="{{ old('dia_chi', $user->dia_chi ?? '') }}" 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                    </div>

                    {{-- Nút Lưu --}}
                    <button type="submit" class="btn-primary-custom">
                        <i class="ri-save-3-line"></i> Lưu thay đổi
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection