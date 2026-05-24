<?php

namespace App\Http\Controllers\Client;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Client\LoginRequest;
use App\Http\Requests\Client\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AccountVerification;

class AuthController extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    // --- 1. ĐĂNG NHẬP ---
    public function showLogin()
    {
        return view('client.auth.dangnhap');
    }

    public function login(LoginRequest $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'status' => 1,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('client.home')->with('success', 'Đăng nhập thành công!');
        }

        return back()->withErrors([
            'email' => 'Email/Mật khẩu sai hoặc tài khoản bị khóa.',
        ]);
    }

    // --- 2. ĐĂNG KÝ ---
    public function showRegister()
    {
        return view('client.auth.dangky');
    }

    public function register(RegisterRequest $request)
    {
        $otp = rand(100000, 999999);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi' => $request->dia_chi,
            'ngay_sinh' => $request->ngay_sinh ? Carbon::createFromFormat('d/m/Y', $request->ngay_sinh)->format('Y-m-d') : null,
            'gioi_tinh' => $request->gioi_tinh ?? 1,
            'id_vai_tro' => 2,
            'status' => 0,
            'token_kich_hoat' => $otp,
        ]);

        // ✅ LƯU EMAIL VÀO SESSION TRƯỚC KHI GỬI MAIL
        session()->put('verify_email', $user->email);
        session()->put('verify_user_id', $user->id); // Thêm ID để bảo mật hơn

        // ✅ SAVE SESSION RA DISK NGAY
        session()->save();

        // Gửi Mail
        try {
            Mail::to($user->email)->send(new AccountVerification($otp));
        } catch (\Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
        }

        // ✅ REDIRECT VỚI SESSION ĐÃ LƯU
        return redirect()->route('client.verify.form');
    }

    // --- 3. HIỂN THỊ TRANG NHẬP OTP ---
    public function showVerifyForm()
    {
        // ✅ KIỂM TRA KỸ HƠN
        $email = session('verify_email');
        $userId = session('verify_user_id');

        if (!$email || !$userId) {
            Log::error('Session verify_email hoặc verify_user_id bị mất');
            Log::error('Session hiện tại:', session()->all());

            return redirect()->route('client.register')->with('error', 'Phiên giao dịch hết hạn, vui lòng đăng ký lại.');
        }

        // ✅ KIỂM TRA USER CÓ TỒN TẠI
        $user = User::find($userId);
        if (!$user || $user->email !== $email) {
            session()->forget(['verify_email', 'verify_user_id']);
            return redirect()->route('client.register')->with('error', 'Tài khoản không hợp lệ, vui lòng đăng ký lại.');
        }

        return view('client.auth.verify_otp', compact('email'));
    }

    // --- 4. XỬ LÝ VERIFY OTP ---
    public function verifyOtp(Request $request)
    {
        $request->validate(
            ['otp' => 'required|numeric|digits:6'],
            [
                'otp.required' => 'Vui lòng nhập mã OTP.',
                'otp.numeric' => 'Mã OTP phải là số.',
                'otp.digits' => 'Mã OTP phải là 6 chữ số.',
            ],
        );

        // ✅ KIỂM TRA SESSION
        $email = session('verify_email');
        $userId = session('verify_user_id');

        if (!$email || !$userId) {
            Log::error('Session bị mất khi verify OTP');
            return redirect()->route('client.register')->with('error', 'Phiên giao dịch hết hạn, vui lòng đăng ký lại.');
        }

        // ✅ TÌM USER THEO ID VÀ EMAIL
        $user = User::where('id', $userId)->where('email', $email)->first();

        if (!$user) {
            session()->forget(['verify_email', 'verify_user_id']);
            return back()->withErrors(['otp' => 'Không tìm thấy tài khoản']);
        }

        // ✅ KIỂM TRA OTP
        if ((string) $request->otp !== (string) $user->token_kich_hoat) {
            Log::error('OTP không khớp. Input: ' . $request->otp . ', DB: ' . $user->token_kich_hoat);
            return back()->withErrors(['otp' => 'Mã OTP không đúng']);
        }

        // ✅ KÍCH HOẠT TÀI KHOẢN
        $user->status = 1;
        $user->token_kich_hoat = null;
        $user->save();

        // ✅ XÓA SESSION
        session()->forget(['verify_email', 'verify_user_id']);

        return redirect()->route('client.login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    // --- 5. GỬI LẠI OTP ---
    public function resendOtp()
    {
        $email = session('verify_email');
        $userId = session('verify_user_id');

        if (!$email || !$userId) {
            return redirect()->route('client.register')->with('error', 'Phiên giao dịch hết hạn, vui lòng đăng ký lại.');
        }

        $user = User::where('id', $userId)->where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'Không tìm thấy tài khoản.');
        }

        // Tạo mã mới
        $newOtp = rand(100000, 999999);
        $user->token_kich_hoat = $newOtp;
        $user->save();

        // Gửi lại mail
        try {
            Mail::to($user->email)->send(new AccountVerification($newOtp));
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi gửi mail: ' . $e->getMessage());
        }

        return back()->with('success', 'Mã xác thực mới đã được gửi!');
    }

    // --- 6. QUÊN MẬT KHẨU ---
    public function showForgotPassword()
    {
        return view('client.auth.quenmatkhau');
    }

    public function sendOtpReset(Request $request)
    {
        $request->validate(
            ['email' => 'required|email|exists:users,email'],
            [
                'email.required' => 'Vui lòng nhập email.',
                'email.email' => 'Email không đúng định dạng.',
                'email.exists' => 'Email này chưa được đăng ký trong hệ thống.',
            ],
        );

        $user = User::where('email', $request->email)->first();
        $otp = rand(100000, 999999);
        $user->token_kich_hoat = $otp;
        $user->save();

        // ✅ LƯU SESSION VÀ SAVE
        session()->put('reset_email', $user->email);
        session()->put('reset_user_id', $user->id);
        session()->save();

        try {
            Mail::to($user->email)->send(new AccountVerification($otp));
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi gửi mail: ' . $e->getMessage());
        }

        return redirect()->route('client.reset_password')->with('success', 'Mã xác thực đã được gửi đến email của bạn!');
    }

    public function showResetPasswordForm()
    {
        if (!session('reset_email') || !session('reset_user_id')) {
            return redirect()->route('client.forgot_password')->with('error', 'Vui lòng nhập email trước.');
        }
        return view('client.auth.reset_password');
    }

    public function updateNewPassword(Request $request)
    {
        $request->validate(
            [
                'otp' => 'required|numeric',
                'password' => 'required|min:6|confirmed',
            ],
            [
                'otp.required' => 'Vui lòng nhập mã OTP.',
                'password.required' => 'Vui lòng nhập mật khẩu mới.',
                'password.min' => 'Mật khẩu phải từ 6 ký tự.',
                'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
            ],
        );

        $email = session('reset_email');
        $userId = session('reset_user_id');

        $user = User::where('id', $userId)->where('email', $email)->where('token_kich_hoat', $request->otp)->first();

        if (!$user) {
            return back()->with('error', 'Mã OTP không chính xác!');
        }

        $user->password = Hash::make($request->password);
        $user->token_kich_hoat = null;
        $user->save();

        session()->forget(['reset_email', 'reset_user_id']);

        return redirect()->route('client.login')->with('success', 'Đổi mật khẩu thành công! Hãy đăng nhập ngay.');
    }

    // --- 7. ĐĂNG XUẤT ---
    public function logout(Request $request)
    {
        Auth::guard('web')->logout(); // ✅ CHỈ RÕ GUARD

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.home');
    }
}