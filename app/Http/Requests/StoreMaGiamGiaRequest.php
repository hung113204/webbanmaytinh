<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaGiamGiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
           'ma_code' => 'required|string|max:50|unique:ma_giam_gia,ma_code,' . $id,
            'loai_giam_gia' => 'required|in:percent,fixed',
            'gia_tri_giam' => 'required|integer|min:1',
            'don_hang_toi_thieu' => 'nullable|integer|min:0',
            'giam_toi_da' => 'nullable|integer|min:0',
            'so_luong' => 'required|integer|min:1',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
            'trang_thai' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
           'ma_code.required' => 'Vui lòng nhập mã giảm giá.',
            'ma_code.unique' => 'Mã giảm giá này đã tồn tại.',
            'ma_code.max' => 'Mã giảm giá không được quá 50 ký tự.',
            'loai_giam_gia.required' => 'Vui lòng chọn loại giảm giá.',
            'gia_tri_giam.required' => 'Vui lòng nhập giá trị giảm.',
            'gia_tri_giam.integer' => 'Giá trị giảm phải là số.',
            'gia_tri_giam.min' => 'Giá trị giảm phải lớn hơn 0.',
            'so_luong.required' => 'Vui lòng nhập số lượng mã.',
            'so_luong.integer' => 'Số lượng phải là số nguyên.',
            'ngay_bat_dau.required' => 'Vui lòng chọn ngày bắt đầu.',
            'ngay_bat_dau.date' => 'Ngày bắt đầu không hợp lệ.',
            'ngay_ket_thuc.required' => 'Vui lòng chọn ngày kết thúc.',
            'ngay_ket_thuc.date' => 'Ngày kết thúc không hợp lệ.',
            'ngay_ket_thuc.after' => 'Ngày kết thúc phải lớn hơn ngày bắt đầu.',
        ];
    }
}