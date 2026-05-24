<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;
use Illuminate\Validation\Rule;

class RequestProduct extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Xóa dấu chấm trong giá tiền
        if ($this->has('gia_ban') && $this->gia_ban) {
            $this->merge(['gia_ban' => str_replace('.', '', $this->gia_ban)]);
        }
        if ($this->has('gia_khuyen_mai') && $this->gia_khuyen_mai) {
            $this->merge(['gia_khuyen_mai' => str_replace('.', '', $this->gia_khuyen_mai)]);
        }
        
        // Tự tạo slug nếu chưa có
        if (!$this->has('slug') || empty($this->slug)) {
            $this->merge(['slug' => \Illuminate\Support\Str::slug($this->ten_san_pham)]);
        }
    }

    public function rules(): array
    {
        // 1. Lấy tham số slug từ URL (Route của bạn đặt tên là {slug})
        $slug = $this->route('slug'); 
        
        $id = null;

        if ($slug) {
            if ($slug instanceof Product) {
                $id = $slug->id;
            } 
            // Nếu slug là chuỗi text (Trường hợp bạn đang bị)
            else {
                $product = Product::where('slug', $slug)->first();
                $id = $product ? $product->id : null;
            }
        }

        return [
            // Validate Unique trừ cái ID vừa tìm được ra
            'ten_san_pham' => [
                'required', 'max:255',
                Rule::unique('products', 'ten_san_pham')->ignore($id),
            ],
            'ma_sku' => [
                'nullable', 'max:100',
                Rule::unique('products', 'ma_sku')->ignore($id),
            ],
            
            // Các rules khác
            'gia_ban'        => 'required|numeric|min:0',
            'gia_khuyen_mai' => 'nullable|numeric|lt:gia_ban|min:0',
            'so_luong'       => 'integer|min:0',
            'category_id'    => 'required|exists:categories,id',
            'brand_id'       => 'required|exists:brands,id',
            'anh_dai_dien'   => $id ? 'nullable' : 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_san_pham.required' => 'Vui lòng nhập tên sản phẩm.',
            'ten_san_pham.unique'   => 'Tên sản phẩm này đã tồn tại.',
            'ma_sku.unique'         => 'Mã SKU đã bị trùng.',
            'gia_ban.required'      => 'Vui lòng nhập giá bán.',
            'gia_khuyen_mai.lt'     => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'anh_dai_dien.required' => 'Vui lòng chọn ảnh đại diện.',
            'brand_id.required'     => 'Vui lòng chọn thương hiệu.',
            'category_id.required'  => 'Vui lòng chọn danh mục.',
        ];
    }
}