<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Bổ sung regex: Chỉ cho phép chữ cái và khoảng trắng, không cho phép số
           'name' => [
                'required',
                'max:255',
                'regex:/^[\p{L}]+(?:\s+[\p{L}]+)+$/u',
            ],
            'email' => 'required|email|unique:users,email',
            'so_dien_thoai' => ['required', 'regex:/^0\d{9}$/', 'unique:users,so_dien_thoai'], // Bắt đầu bằng 0, đủ 10 số
            'password' => 'required|min:6|confirmed',
            'ngay_sinh' => 'nullable|date_format:d/m/Y', // Khớp với định dạng Flatpickr bạn dùng
            'dia_chi' => 'nullable|max:500',
        ];
    }

    public function messages()
    {
        return [
            // Validate Họ tên
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.max' => 'Tên quá dài, vui lòng nhập dưới 255 ký tự.',

            // Validate Email
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được đăng ký tài khoản khác.',

            // Validate Số điện thoại
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ (Phải bắt đầu bằng số 0 và đủ 10 số).',
            'so_dien_thoai.unique' => 'Số điện thoại này đã tồn tại trên hệ thống.',

            // Validate Mật khẩu
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',

            // Các trường khác
            'ngay_sinh.date_format' => 'Ngày sinh không đúng định dạng dd/mm/yyyy.',
            'dia_chi.max' => 'Địa chỉ quá dài.',
        ];
    }
}