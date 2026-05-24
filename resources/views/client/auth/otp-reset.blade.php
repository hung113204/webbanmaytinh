@extends('client.layouts.master')
@section('title', 'Xác thực tài khoản')

@section('contents')
<div class="container" style="padding: 50px 0;">
    <div class="login-box" style="max-width: 500px; margin: auto; padding: 30px; border: 1px solid #ddd; border-radius: 10px;">
        <h3 style="text-align: center; color: #d70018;">NHẬP MÃ XÁC THỰC</h3>
        <p style="text-align: center;">Mã OTP đã được gửi đến email: <b>{{ session('verify_email') }}</b></p>

        @if(session('error'))
            <div class="alert alert-danger" style="color: red; text-align: center; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('client.verify.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="otp" class="form-control" placeholder="Nhập mã 6 số" 
                       style="width: 100%; padding: 10px; font-size: 20px; text-align: center; letter-spacing: 5px; margin-bottom: 20px;" required>
            </div>
            
            <button type="submit" class="btn-login" style="width: 100%; padding: 10px; background: #d70018; color: white; border: none; border-radius: 5px;">
                XÁC NHẬN
            </button>
        </form>
    </div>
</div>
@endsection