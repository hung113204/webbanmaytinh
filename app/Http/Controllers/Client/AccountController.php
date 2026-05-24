<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Giữ nguyên kế thừa từ FrontendController như code cũ của bạn
class AccountController extends FrontendController
{
    // 1. Hiển thị trang thông tin tài khoản
    public function index()
    {
        $user = Auth::user();
        return view('client.account.index', compact('user'));
    }

    // 2. Cập nhật thông tin
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'so_dien_thoai' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'dia_chi'       => 'nullable|string|max:255',
            'ngay_sinh'     => 'nullable|date',
            'gioi_tinh'     => 'nullable|in:0,1',
        ], [
            'name.required' => 'Họ tên không được để trống',
            'so_dien_thoai.regex' => 'Số điện thoại không đúng định dạng',
        ]);

        /** @var \App\Models\User $user */
        $user->update([
            'name'          => $request->name,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
            'gioi_tinh'     => $request->gioi_tinh,
        ]);

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // ==========================================
    // PHẦN MỚI THÊM VÀO ĐỂ SỬA LỖI
    // ==========================================

    // 3. Hiển thị form đổi mật khẩu (Hàm này đang bị thiếu gây ra lỗi)
    public function passwordForm()
    {
        $user = Auth::user();
        return view('client.account.password', compact('user'));
    }

    // 4. Xử lý đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed', 
        ], [
            'password.confirmed' => 'Mật khẩu xác nhận không khớp',
            'password.min'       => 'Mật khẩu mới phải có ít nhất 6 ký tự',
            'current_password.required' => 'Vui lòng nhập mật khẩu cũ'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        /** @var \App\Models\User $user */
        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}