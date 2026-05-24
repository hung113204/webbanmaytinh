<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAdminLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
{
    // 1. Kiểm tra xem đã đăng nhập chưa?
    if (Auth::check()) {
        
        // 2. Nếu đã đăng nhập, kiểm tra xem có phải Admin (id_vai_tro = 1) không?
        if (Auth::user()->id_vai_tro == 1) {
            return $next($request); // Đúng là Admin -> Cho vào
        }
        
        // 3. Nếu không phải Admin (là Khách hàng...) -> Đuổi về trang chủ
        return redirect()->route('client.home')->with('error', 'Bạn không có quyền truy cập trang quản trị!');
    }

    // 4. Nếu chưa đăng nhập -> Đuổi về trang đăng nhập Admin
    return redirect()->route('admin.login');
}
}