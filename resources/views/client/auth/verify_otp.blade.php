@extends('client.layouts.master')
@section('title', 'Xác thực tài khoản')

@section('styles')
<style>
    /* CSS RIÊNG CHO TRANG OTP */
    body { background: #f4f6f8; }
    .auth-wrapper { display: flex; align-items: flex-start; justify-content: center; padding: 50px 0; }
    .otp-container { 
        background: #fff; padding: 40px; border-radius: 16px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        width: 100%; max-width: 500px; text-align: center; 
    }
    .otp-icon { width: 120px; margin-bottom: 20px; } /* Chỉnh lại size ảnh cho gọn */
    .otp-title { font-size: 24px; font-weight: 700; color: #333; margin-bottom: 10px; }
    .otp-desc { color: #666; font-size: 14px; line-height: 1.5; margin-bottom: 30px; }
    .otp-desc b { color: #d70018; }
    
    /* INPUTS 6 Ô */
    .otp-inputs { display: flex; justify-content: center; gap: 8px; margin-bottom: 30px; }
    .otp-box { 
        width: 45px; height: 55px; /* Size nhỏ lại xíu để vừa 6 ô */
        border: 2px solid #eee; border-radius: 8px; 
        text-align: center; font-size: 22px; font-weight: 700; color: #d70018; 
        outline: none; transition: all 0.3s; background: #fff; 
    }
    .otp-box:focus { border-color: #d70018; box-shadow: 0 0 0 4px rgba(215, 0, 24, 0.1); }

    /* BUTTON */
    .btn-otp-confirm { 
        width: 100%; padding: 14px; border: none; border-radius: 10px; 
        background: #d70018; color: #fff; font-weight: 600; font-size: 16px; 
        cursor: pointer; opacity: 0.6; pointer-events: none; transition: 0.3s; 
    }
    .btn-otp-confirm.active { opacity: 1; pointer-events: auto; }

    /* RESEND */
    .resend-section { margin-top: 25px; padding-top: 20px; border-top: 1px dashed #eee; }
    .btn-timer { 
        background: transparent; color: #888; border: 1px solid #ddd; 
        padding: 8px 20px; border-radius: 30px; font-size: 13px; cursor: not-allowed; 
    }
    .btn-timer.ready { 
        background: #fff; color: #d70018; border-color: #d70018; cursor: pointer; 
    }
</style>
@endsection

@section('contents')
<div class="auth-wrapper">
    <div class="otp-container">
        {{-- Ảnh linh vật (Check lại đường dẫn ảnh của bạn nhé) --}}
        <img class="otp-icon" src="{{ asset('frontend/asset/images/img/rong_tf_like.png') }}" alt="Icon">
        
        <h2 class="otp-title">Nhập mã xác thực</h2>
        <p class="otp-desc">
            Mã 6 số đã được gửi về email <b>{{ session('verify_email') }}</b>.<br>
            Mã có hiệu lực trong <b><span id="textTimer">60</span> giây</b>.
        </p>

        {{-- FORM CHÍNH THỨC --}}
        <form action="{{ route('client.verify.post') }}" method="POST" id="formOTP">
            @csrf
            {{-- Input ẩn để chứa chuỗi OTP gộp từ 6 ô --}}
            <input type="hidden" name="otp" id="combined_otp">

            <div class="otp-inputs">
                {{-- 6 ô nhập liệu --}}
                <input type="text" class="otp-box" maxlength="1">
                <input type="text" class="otp-box" maxlength="1">
                <input type="text" class="otp-box" maxlength="1">
                <input type="text" class="otp-box" maxlength="1">
                <input type="text" class="otp-box" maxlength="1">
                <input type="text" class="otp-box" maxlength="1">
            </div>

            <button type="button" class="btn-otp-confirm" id="btnConfirm">Xác nhận</button>
        </form>

        <div class="resend-section">
            <p style="font-size: 13px; color: #888; margin-bottom: 10px;">Bạn chưa nhận được mã?</p>
            {{-- Link gửi lại mã --}}
            <a href="{{ route('client.resend.otp') }}" class="btn-timer" id="btnTimer" style="text-decoration: none;">
                Gửi lại sau 60s
            </a>
        </div>
    </div>
</div>

{{-- SCRIPT XỬ LÝ GIAO DIỆN --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.otp-box');
    const btnConfirm = document.getElementById('btnConfirm');
    const combinedInput = document.getElementById('combined_otp');
    const form = document.getElementById('formOTP');
    
    // 1. Tự động focus ô đầu tiên
    inputs[0].focus();

    // 2. Xử lý nhập liệu từng ô
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            const val = e.target.value.replace(/[^0-9]/g, ''); // Chỉ cho nhập số
            e.target.value = val;

            if (val) {
                // Nhập xong tự nhảy sang ô kế tiếp
                if (index < inputs.length - 1) inputs[index + 1].focus();
            } else {
                // Xóa thì lùi lại (xử lý ở keydown mượt hơn)
            }
            checkBtnState();
        });

        input.addEventListener('keydown', (e) => {
            // Xử lý nút Backspace để lùi ô
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    // 3. Kiểm tra nút Xác nhận
    function checkBtnState() {
        let otp = '';
        inputs.forEach(i => otp += i.value);
        if (otp.length === 6) {
            btnConfirm.classList.add('active');
            btnConfirm.style.pointerEvents = 'auto'; // Cho phép bấm
        } else {
            btnConfirm.classList.remove('active');
            btnConfirm.style.pointerEvents = 'none'; // Khóa nút
        }
    }

    // 4. Khi bấm nút Xác nhận
    btnConfirm.addEventListener('click', () => {
        let otp = '';
        inputs.forEach(i => otp += i.value);
        combinedInput.value = otp; // Gán 6 số vào input ẩn
        form.submit(); // Gửi form đi
    });

    // 5. Đếm ngược 60s (Đơn giản hóa)
    let timeLeft = 60;
    const timerText = document.getElementById('textTimer');
    const btnTimer = document.getElementById('btnTimer');
    
    // Khóa nút gửi lại ban đầu
    btnTimer.style.pointerEvents = 'none';

    const countdown = setInterval(() => {
        timeLeft--;
        timerText.innerText = timeLeft;
        btnTimer.innerText = `Gửi lại sau ${timeLeft}s`;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            timerText.innerText = "0";
            btnTimer.innerText = "Gửi lại mã ngay";
            btnTimer.classList.add('ready');
            btnTimer.style.pointerEvents = 'auto'; // Mở khóa nút
        }
    }, 1000);

    // 6. Hiển thị thông báo lỗi/thành công từ Server (Session)
    @if(session('error'))
        alert("{{ session('error') }}"); // Hoặc dùng toast nếu bạn muốn
    @endif
    @if(session('success'))
        alert("{{ session('success') }}");
    @endif
});
</script>
@endsection