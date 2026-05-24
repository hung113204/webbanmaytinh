@extends('admin.layouts.main')
@section('title', 'Thêm Mã giảm giá')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tạo mã giảm giá mới</h2>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('admin.coupons.store') }}" method="POST" >
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            
                {{-- Mã Code --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Mã Code <span class="text-red-500">*</span></label>
                    <input type="text" name="ma_code" value="{{ old('ma_code') }}" 
                           class="w-full border p-2 rounded focus:ring-blue-500 uppercase font-bold" 
                           placeholder="VD: SALE50, TET2025...">
                    @error('ma_code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                {{-- Loại giảm giá --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Loại giảm giá <span class="text-red-500">*</span></label>
                    <select name="loai_giam_gia" class="w-full border p-2 rounded">
                        <option value="percent" {{ old('loai_giam_gia') == 'percent' ? 'selected' : '' }}>Giảm theo Phần trăm (%)</option>
                        <option value="fixed" {{ old('loai_giam_gia') == 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (VNĐ)</option>
                    </select>
                </div>

                {{-- Giá trị giảm --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Giá trị giảm <span class="text-red-500">*</span></label>
                    <input type="number" name="gia_tri_giam" value="{{ old('gia_tri_giam') }}" 
                           class="w-full border p-2 rounded" placeholder="Nhập số % hoặc số tiền">
                    @error('gia_tri_giam') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                {{-- Số lượng mã --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Số lượng mã phát hành <span class="text-red-500">*</span></label>
                    <input type="number" name="so_luong" value="{{ old('so_luong', 100) }}" 
                           class="w-full border p-2 rounded">
                    @error('so_luong') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                {{-- Đơn tối thiểu --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Đơn hàng tối thiểu (VNĐ)</label>
                    <input type="number" name="don_hang_toi_thieu" value="{{ old('don_hang_toi_thieu', 0) }}" 
                           class="w-full border p-2 rounded" placeholder="0 = Không yêu cầu">
                </div>

                {{-- Giảm tối đa --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Giảm tối đa (VNĐ)</label>
                    <input type="number" name="giam_toi_da" value="{{ old('giam_toi_da') }}" 
                           class="w-full border p-2 rounded" placeholder="Chỉ dùng cho loại %">
                    <small class="text-gray-400">Ví dụ: Giảm 10% nhưng tối đa chỉ 50k</small>
                </div>

                {{-- Ngày bắt đầu --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Ngày bắt đầu <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="ngay_bat_dau" value="{{ old('ngay_bat_dau') }}" 
                           class="w-full border p-2 rounded">
                    @error('ngay_bat_dau') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                {{-- Ngày kết thúc --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Ngày kết thúc <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="ngay_ket_thuc" value="{{ old('ngay_ket_thuc') }}" 
                           class="w-full border p-2 rounded">
                    @error('ngay_ket_thuc') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            
        </div>

        {{-- TRẠNG THÁI (Switch Button) --}}
        <div class="mt-6 pt-4 border-t border-gray-100">
            <div class="flex items-center gap-4">
                <label class="font-medium">Trạng thái kích hoạt:</label>
                <label class="iphone-switch">
                    <input type="hidden" name="trang_thai" value="0">
                    <input type="checkbox" name="trang_thai" value="1" {{ old('trang_thai', 1) == 1 ? 'checked' : '' }}>
                    <span class="switch-slider"></span>
                </label>
                <span class="text-sm text-gray-500">(Bật để mã có thể sử dụng ngay)</span>
            </div>
        </div>

        {{-- BUTTONS --}}
        <div class="mt-10 flex justify-end gap-4">
            <a href="/admin/coupons" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8" aria-label="Lưu mã giảm giá mới">
                <i class="fas fa-save"></i> Lưu mã giảm giá
            </button>
        </div>
    </form>
</div>
@endsection