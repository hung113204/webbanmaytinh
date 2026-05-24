<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class RequestCategory extends FormRequest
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
         
       $categoryId = $this->route('category') ?: $this->route('id') ?: null;
       return [
        'name' => 'required|string|max:255|unique:categories,name,' . $categoryId,
        'slug' => 'nullable|string|max:255',
        'icon' => 'nullable|string|max:255',
        'sort_order' => 'nullable|integer|min:0',
        'parent_id' => 'nullable|integer|exists:categories,id',
        'is_featured' => 'nullable|boolean',
        'status' => 'nullable|boolean',
        'description' => 'nullable|string',
    ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Tên danh mục là bắt buộc!',
            'name.unique' => 'Tên danh mục đã tồn tại!',
        ];
    }
}