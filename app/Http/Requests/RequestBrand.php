<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestBrand extends FormRequest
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
    public function rules(): array
    {
       $brandId = $this->route('id');
        
        return [
            'name' => 'required|string|max:255|unique:brands,name,' . $brandId,
        ];
        
    }
    public function messages()
    {
        return [
            'name.required' => 'Tên thương hiệu là bắt buộc!',
            'name.unique' => 'Tên thương hiệu đã tồn tại!',
            'name.max' => 'Tên thương hiệu không được quá 255 ký tự!',
        ];
    }
}