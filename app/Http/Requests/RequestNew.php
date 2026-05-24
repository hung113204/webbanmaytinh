<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class RequestNew extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('news');
        // nếu chưa dùng route model binding thì đổi cho khớp

        return [
            'tieu_de' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tin_tuc,slug,' . $id,
            'tom_tat' => 'required',
            'noi_dung' => 'required',

            'hinh_anh' => 'nullable|image|max:2048',
            'noi_bat' => 'nullable|boolean',
            'trang_thai' => 'nullable|boolean',
            'ngay_dang' => 'nullable|date',
            'id_danh_muc_tin_tuc' => 'required|integer|exists:danh_muc_tin_tuc,id',
        ];
    }

    protected function prepareForValidation()
    {
        if (!$this->slug && $this->tieu_de) {
            $this->merge([
                'slug' => Str::slug($this->tieu_de),
            ]);
        }
    }
    public function messages(): array
{
    return [
        // Validate Tiêu đề
        'tieu_de.required' => 'Tiêu đề bài viết không được để trống.',
        'tieu_de.string'   => 'Tiêu đề bài viết phải là một chuỗi ký tự.',
        'tieu_de.max'      => 'Tiêu đề bài viết không được vượt quá 255 ký tự.',

       
        // Validate Tóm tắt
        'tom_tat.required' => 'Tóm tắt bài viết không được để trống.',

        // Validate Nội dung
        'noi_dung.required' => 'Nội dung bài viết không được để trống.',
        // Validate Danh mục (Quan trọng)
        'id_danh_muc_tin_tuc.required' => 'Vui lòng chọn danh mục tin tức.',
        'id_danh_muc_tin_tuc.integer'  => 'Mã danh mục không hợp lệ.',
        'id_danh_muc_tin_tuc.exists'   => 'Danh mục tin tức đã chọn không tồn tại trên hệ thống.',
    ];
}
}