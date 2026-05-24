<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSliderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules()
    {
        return [
            'name' => 'required',
            'position' => 'required',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240', 
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Vui lòng nhập tên slider.',
            'position.required' => 'Vui lòng chọn vị trí hiển thị.',
            'images.required' => 'Vui lòng chọn ít nhất một hình ảnh.',
            'images.*.image' => 'Các file tải lên phải là định dạng hình ảnh.',
            'images.*.mimes' => 'Chỉ chấp nhận file ảnh (jpeg, png, jpg, gif).',
            'images.*.max' => 'Dung lượng ảnh không được vượt quá 10MB.', 
        ];
    }
}