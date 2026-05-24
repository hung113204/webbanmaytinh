<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RequestUser extends FormRequest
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
        $id = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => $id ? 'nullable|min:6' : 'required|min:6',
            'so_dien_thoai' => ['nullable', 'regex:/^(0)[0-9]{9}$/'],
            'id_vai_tro' => 'required|in:1,2',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Tên không được để trống',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email này đã tồn tại',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải trên 6 ký tự',
            'so_dien_thoai.required' => 'Số điện thoại không được để trống', // Nếu dùng required
            'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ (phải 10 số và bắt đầu bằng 0)',
            'id_vai_tro.required' => 'Vui lòng chọn vai trò',
        ];
    }
}