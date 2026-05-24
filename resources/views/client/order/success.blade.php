@extends('client.layouts.master')

@section('contents')
<div class="container py-5" style="margin-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                {{-- HEADER: Kiểm tra trạng thái để hiện màu sắc phù hợp --}}
                @if($order->phuong_thuc_thanh_toan == 'vnpay' && $order->trang_thai_thanh_toan == 1)
                    <div class="card-header bg-success text-white text-center py-4">
                        <h3 class="mb-0"><i class="fas fa-check-circle"></i> THANH TOÁN THÀNH CÔNG!</h3>
                        <p class="mb-0 mt-2">Đơn hàng <strong>#{{ $order->ma_don_hang }}</strong> đã được thanh toán qua VNPay.</p>
                    </div>
                @else
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h3 class="mb-0"><i class="fas fa-check-circle"></i> ĐẶT HÀNG THÀNH CÔNG!</h3>
                        <p class="mb-0 mt-2">Mã đơn hàng: <strong>#{{ $order->ma_don_hang }}</strong></p>
                    </div>
                @endif

                <div class="card-body p-5 text-center">
                    
                    {{-- TRƯỜNG HỢP 1: Đã thanh toán qua VNPay --}}
                    @if($order->phuong_thuc_thanh_toan == 'vnpay' && $order->trang_thai_thanh_toan == 1)
                        <div class="mb-4">
                            <i class="fas fa-file-invoice-dollar fa-5x text-success mb-3"></i>
                            <h5 class="text-success font-weight-bold">Giao dịch của bạn đã hoàn tất.</h5>
                            <p>Cảm ơn bạn đã mua sắm. Chúng tôi sẽ sớm liên hệ để giao hàng.</p>
                        </div>

                    {{-- TRƯỜNG HỢP 2: Các phương thức khác (COD hoặc Chuyển khoản thường) --}}
                    @else
                        <h5 class="text-danger font-weight-bold mb-4">VUI LÒNG THANH TOÁN ĐỂ HOÀN TẤT ĐƠN HÀNG</h5>

                        <div class="mb-4">
                            {{-- QR Code chỉ hiện khi chưa thanh toán --}}
                            <img src="https://img.vietqr.io/image/VietinBank-108877335903-compact.png?amount={{ $order->tong_tien }}&addInfo={{ $order->ma_don_hang }}"
                                 style="width: 300px; border: 2px solid #ddd; padding: 10px; border-radius: 10px;">
                        </div>

                        <div class="alert alert-info" style="display: inline-block; text-align: left;">
                            <p class="mb-1">🏦 Ngân hàng: <strong>VietinBank</strong></p>
                            <p class="mb-1">💳 Số tài khoản: <strong>108877335903</strong></p>
                            <p class="mb-1">👤 Chủ tài khoản: <strong>Luong Manh Hung</strong></p>
                            <p class="mb-1">💰 Số tiền: <strong class="text-danger">{{ number_format($order->tong_tien) }} đ</strong></p>
                            <p class="mb-0">📝 Nội dung CK: <strong>{{ $order->ma_don_hang }}</strong></p>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('client.home') }}" class="btn btn-outline-secondary">Về trang chủ</a>
                        <a href="{{ route('client.orders.index') }}" class="btn btn-primary">Xem đơn hàng của tôi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection