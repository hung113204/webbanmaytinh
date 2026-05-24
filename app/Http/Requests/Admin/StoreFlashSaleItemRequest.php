<?php

namespace App\Http\Requests\Admin; // <--- Đã thêm Admin

use Illuminate\Foundation\Http\FormRequest;

class StoreFlashSaleItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'flash_sale_price' => 'nullable|numeric|min:0',
            'quantity_limit' => 'required|integer|min:1',
        ];
    }
    public function messages()
    {
        return [
            'product_id.required' => 'Vui lòng chọn sản phẩm.',
            'product_id.exists' => 'Sản phẩm được chọn không tồn tại trong hệ thống.',
            'quantity_limit.required' => 'Vui lòng nhập số lượng giới hạn.',
            'quantity_limit.integer' => 'Số lượng phải là số nguyên.',
            'quantity_limit.min' => 'Số lượng giới hạn tối thiểu là 1.',
        ];
    }
}