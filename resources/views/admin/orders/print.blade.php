<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #{{ $order->ma_don_hang }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; margin: 0; padding: 20px; font-size: 14px; }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .company-info h1 { margin: 0; color: #333; }
        .invoice-details { text-align: right; }
        .customer-info { margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .total-section { float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .final-total { font-weight: bold; font-size: 1.2em; border-top: 2px solid #333; margin-top: 5px; padding-top: 5px; }
        .footer { margin-top: 50px; text-align: center; font-style: italic; color: #666; }
        
        /* Cấu hình khi in */
        @media print {
            @page { margin: 0; size: A4; }
            body { padding: 2cm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    {{-- Nút in (chỉ hiện trên màn hình, ẩn khi in giấy) --}}
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #007bff; color: #fff; border: none; border-radius: 4px;">
            In Hóa Đơn Ngay
        </button>
    </div>

    {{-- Header --}}
    <div class="invoice-header">
        <div class="company-info">
            <h1>CỬA HÀNG LAPTOP</h1> {{-- Thay tên shop bạn vào đây --}}
            <p>Địa chỉ: 123 Đường ABC, Hà Nội</p>
            <p>Hotline: 0912.345.678</p>
        </div>
        <div class="invoice-details">
            <h3>HÓA ĐƠN BÁN HÀNG</h3>
            <p>Mã đơn: <strong>{{ $order->ma_don_hang }}</strong></p>
            <p>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    {{-- Thông tin khách hàng --}}
    <div class="customer-info">
        <strong>Khách hàng:</strong> {{ $order->ten_nguoi_nhan }}<br>
        <strong>Điện thoại:</strong> {{ $order->so_dien_thoai_nguoi_nhan }}<br>
        <strong>Địa chỉ:</strong> {{ $order->dia_chi_giao_hang }}<br>
        <strong>Email:</strong> {{ $order->email_nguoi_nhan }}
    </div>

    {{-- Bảng sản phẩm --}}
    <table class="table">
        <thead>
            <tr>
                <th width="50" class="text-center">STT</th>
                <th>Sản phẩm</th>
                <th class="text-center">SL</th>
                <th class="text-right">Đơn giá</th>
                <th class="text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $index => $detail)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    {{ $detail->product->ten_san_pham }}
                    @if($detail->product->ma_sku)
                        <br><small style="color: #666;">SKU: {{ $detail->product->ma_sku }}</small>
                    @endif
                </td>
                <td class="text-center">{{ $detail->so_luong }}</td>
                <td class="text-right">{{ number_format($detail->don_gia, 0, ',', '.') }}₫</td>
                <td class="text-right">{{ number_format($detail->thanh_tien, 0, ',', '.') }}₫</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tổng tiền --}}
    <div class="total-section">
        <div class="total-row">
            <span>Tạm tính:</span>
            <span>{{ number_format($order->details->sum('thanh_tien'), 0, ',', '.') }}₫</span>
        </div>
        @if($order->phi_van_chuyen > 0)
        <div class="total-row">
            <span>Phí vận chuyển:</span>
            <span>{{ number_format($order->phi_van_chuyen, 0, ',', '.') }}₫</span>
        </div>
        @endif
        @if($order->so_tien_giam > 0)
        <div class="total-row">
            <span>Giảm giá:</span>
            <span>-{{ number_format($order->so_tien_giam, 0, ',', '.') }}₫</span>
        </div>
        @endif
        <div class="total-row final-total">
            <span>TỔNG CỘNG:</span>
            <span>{{ number_format($order->tong_tien, 0, ',', '.') }}₫</span>
        </div>
        <div style="margin-top: 10px; font-style: italic; font-size: 0.9em;">
            (Phương thức thanh toán: {{ strtoupper($order->phuong_thuc_thanh_toan) }})
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <p>Cảm ơn quý khách đã mua hàng!</p>
        <p>Hẹn gặp lại quý khách.</p>
    </div>
</body>
</html>