<!DOCTYPE html>
<html>
<head>
    <title>Xác nhận đơn hàng</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        .header { background: #007bff; color: #fff; padding: 10px; text-align: center; border-radius: 10px 10px 0 0; }
        .order-details { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .order-details th, .order-details td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .order-details th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; font-size: 18px; color: #d9534f; }
        .footer { margin-top: 30px; font-size: 12px; text-align: center; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>CẢM ƠN BẠN ĐÃ ĐẶT HÀNG!</h2>
        </div>
        
        <p>Xin chào <strong>{{ $order->ten_nguoi_nhan }}</strong>,</p>
        <p>Đơn hàng <strong>#{{ $order->ma_don_hang }}</strong> của bạn đã được đặt thành công.</p>
        <p>Chúng tôi sẽ sớm liên hệ để giao hàng cho bạn.</p>

        <h3>📦 Chi tiết đơn hàng</h3>
        <table class="order-details">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->details as $detail)
                <tr>
                    <td>{{ $detail->product->ten_san_pham ?? 'Sản phẩm đã xóa' }}</td>
                    <td>{{ $detail->so_luong }}</td>
                    <td>{{ number_format($detail->don_gia) }}đ</td>
                    <td>{{ number_format($detail->thanh_tien) }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Tổng cộng: {{ number_format($order->tong_tien) }}đ
        </div>

        <div class="footer">
            <p>Mọi thắc mắc xin liên hệ hotline: 1900 xxxx</p>
            <p>Trân trọng,<br>Đội ngũ Admin</p>
        </div>
    </div>
</body>
</html>