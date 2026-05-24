<?php

namespace App\Http\Requests\Admin; 
use Illuminate\Foundation\Http\FormRequest;

class StoreFlashSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'start_time' => 'required|date', 
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:active,inactive,draft,finished',
            'banner' => 'nullable|image|max:2048',
        ];
    }
    
    public function messages()
    {
        return [
            'name.required' => 'Tên chương trình Flash Sale không được để trống.',
            'name.max' => 'Tên chương trình không được vượt quá 255 ký tự.',
            
            'start_time.required' => 'Vui lòng chọn thời gian bắt đầu.',
            'start_time.date' => 'Định dạng thời gian bắt đầu không hợp lệ.',
            
            'end_time.required' => 'Vui lòng chọn thời gian kết thúc.',
            'end_time.date' => 'Định dạng thời gian kết thúc không hợp lệ.',
            'end_time.after' => 'Thời gian kết thúc phải diễn ra sau thời gian bắt đầu.',
            
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
            
            'banner.image' => 'File tải lên phải là hình ảnh.',
            'banner.max' => 'Kích thước ảnh banner không được quá 2MB.',
        ];
    }
}