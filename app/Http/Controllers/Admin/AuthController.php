<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLoginForm()
    {
       
        return view('admin.auth.login');
    }

    /**
     * 2. Xử lý Đăng nhập (Quan trọng nhất)
     */
    public function login(Request $request)
    {
        // a. Validate dữ liệu đầu vào
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập Email',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);
      
        $thong_tin_dang_nhap = [
            'email' => $request->email,
            'password' => $request->password,
            'id_vai_tro' => 1, 
            'status' => 1,    
        ];
        $ghi_nho = $request->has('remember');
        if (Auth::guard('admin')->attempt($thong_tin_dang_nhap, $ghi_nho)) {
        $request->session()->regenerate(); 
        return redirect()->route('admin.dashboard')->with('success', 'Chào mừng Admin quay trở lại!');
    }

        // ko được thì đẩy ra thông báo lỗi
        return back()->withErrors([
            'email' => 'Email/Password sai hoặc bạn không có quyền Admin!',
        ])->onlyInput('email');
    }

    /**
     * 3. Xử lý Đăng xuất
     */
    public function logout(Request $request)
    {
       Auth::guard('admin')->logout();

       // $request->session()->invalidate();
       // $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}