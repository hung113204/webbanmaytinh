<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class RequestDanhMuc extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'ten_danh_muc' => 'required|string|max:255',

            'icon' => 'nullable|string|max:100',
            'slug' => 'nullable|string|max:255|unique:danh_muc_tin_tuc,slug,' . $id,
            'parent_id' => 'nullable|integer|exists:danh_muc_tin_tuc,id',

            'thu_tu' => 'nullable|integer|min:0',
            'trang_thai' => 'nullable|boolean',
            'mo_ta' => 'nullable|string|max:500',
        ];
    }

    protected function prepareForValidation()
    {
        if (!$this->slug && $this->ten_danh_muc) {
            $this->merge([
                'slug' => Str::slug($this->ten_danh_muc),
            ]);
        }
    }

    public function messages()
    {
        return [
            'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
            'slug.unique' => 'Đường dẫn (slug) này đã tồn tại.',
            'parent_id.exists' => 'Danh mục cha không hợp lệ.',
        ];
    }
}