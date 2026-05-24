<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            
            // 1. Kiểm tra: Nếu đường dẫn người dùng đang vào có chữ 'admin'
            // Ví dụ: /admin/dashboard, /admin/products...
            if ($request->is('admin') || $request->is('admin/*')) {
                // -> Chuyển hướng về trang Đăng nhập Admin
                return route('admin.login'); 
            }

            // 2. Các trường hợp còn lại (Khách hàng đang mua sắm)
            // Ví dụ: /gio-hang, /thanh-toan...
            // -> Chuyển hướng về trang Đăng nhập Khách hàng
            return route('client.login'); 
        }
        
        return null;
    }
}