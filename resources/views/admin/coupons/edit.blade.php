@extends('admin.layouts.main')
@section('title', 'Cập nhật Mã giảm giá')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Cập nhật mã: <span class="text-blue-600">{{ $coupon->ma_code }}</span></h2>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST" >
        @csrf
        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
           
                <div class="input-group">
                    <label class="font-semibold block mb-1">Mã Code <span class="text-red-500">*</span></label>
                    <input type="text" name="ma_code" value="{{ old('ma_code', $coupon->ma_code) }}" 
                           class="w-full border p-2 rounded focus:ring-blue-500 uppercase font-bold bg-gray-100" readonly>
                    <small class="text-gray-500">Mã code không thể thay đổi</small>
                </div>

                <div class="input-group">
                    <label class="font-semibold block mb-1">Loại giảm giá <span class="text-red-500">*</span></label>
                    <select name="loai_giam_gia" class="w-full border p-2 rounded">
                        <option value="percent" {{ old('loai_giam_gia', $coupon->loai_giam_gia) == 'percent' ? 'selected' : '' }}>Giảm theo Phần trăm (%)</option>
                        <option value="fixed" {{ old('loai_giam_gia', $coupon->loai_giam_gia) == 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (VNĐ)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label class="font-semibold block mb-1">Giá trị giảm <span class="text-red-500">*</span></label>
                    <input type="number" name="gia_tri_giam" value="{{ old('gia_tri_giam', $coupon->gia_tri_giam) }}" 
                           class="w-full border p-2 rounded">
                    @error('gia_tri_giam') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label class="font-semibold block mb-1">Số lượng mã <span class="text-red-500">*</span></label>
                    <input type="number" name="so_luong" value="{{ old('so_luong', $coupon->so_luong) }}" 
                           class="w-full border p-2 rounded">
                </div>
            

            {{-- CỘT PHẢI --}}
           
                <div class="input-group">
                    <label class="font-semibold block mb-1">Đơn hàng tối thiểu (VNĐ)</label>
                    <input type="number" name="don_hang_toi_thieu" value="{{ old('don_hang_toi_thieu', $coupon->don_hang_toi_thieu) }}" 
                           class="w-full border p-2 rounded">
                </div>

                <div class="input-group">
                    <label class="font-semibold block mb-1">Giảm tối đa (VNĐ)</label>
                    <input type="number" name="giam_toi_da" value="{{ old('giam_toi_da', $coupon->giam_toi_da) }}" 
                           class="w-full border p-2 rounded">
                </div>

                {{-- Ngày bắt đầu & Kết thúc (Format chuẩn cho input datetime-local: Y-m-d\TH:i) --}}
                <div class="input-group">
                    <label class="font-semibold block mb-1">Ngày bắt đầu <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="ngay_bat_dau" 
                           value="{{ old('ngay_bat_dau', $coupon->ngay_bat_dau->format('Y-m-d\TH:i')) }}" 
                           class="w-full border p-2 rounded">
                    @error('ngay_bat_dau') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label class="font-semibold block mb-1">Ngày kết thúc <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="ngay_ket_thuc" 
                           value="{{ old('ngay_ket_thuc', $coupon->ngay_ket_thuc->format('Y-m-d\TH:i')) }}" 
                           class="w-full border p-2 rounded">
                    @error('ngay_ket_thuc') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
           
        </div>

        {{-- TRẠNG THÁI --}}
        <div class="mt-6 pt-4 border-t border-gray-100">
            <div class="flex items-center gap-4">
                <label class="font-medium">Trạng thái kích hoạt:</label>
                <label class="iphone-switch">
                    <input type="hidden" name="trang_thai" value="0">
                    <input type="checkbox" name="trang_thai" value="1" {{ old('trang_thai', $coupon->trang_thai) == 1 ? 'checked' : '' }}>
                    <span class="switch-slider"></span>
                </label>
            </div>
        </div>

        {{-- BUTTONS --}}
         <div class="mt-10 flex justify-end gap-4">
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-warning">
                <i class="fas fa-times"></i> Hủy bỏ
            </a>
            <button type="submit" class="btn btn-success px-8">
                <i class="fas fa-check"></i> Cập nhật mã giảm giá
            </button>
        </div>
    </form>
</div>
@endsection