@extends('client.layouts.master')

@section('title', 'Chi tiết đơn hàng ' . $order->ma_don_hang)

@section('contents')
    <div class="order-detail-container">
        {{-- Nút quay lại --}}
        <a href="{{ route('client.orders.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Quay lại danh sách
        </a>

        {{-- Card chính --}}
        <div class="order-detail-card">
            {{-- HEADER --}}
            <div class="order-detail-header">
                <div class="order-info">
                    <h4>
                        Đơn hàng 
                        <span class="order-code">#{{ $order->ma_don_hang }}</span>
                    </h4>
                    <p class="order-date">
                        <i class="fas fa-calendar-alt"></i>
                        Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                {{-- TRẠNG THÁI --}}
                @php
                    $statusLabels = [
                        5 => ['label' => 'Đã hủy', 'class' => 'bg-danger'],
                        1 => ['label' => 'Chờ xác nhận', 'class' => 'bg-warning'],
                        2 => ['label' => 'Đã xác nhận', 'class' => 'bg-info'],
                        3 => ['label' => 'Đang giao hàng', 'class' => 'bg-primary'],
                        4 => ['label' => 'Hoàn thành', 'class' => 'bg-success'],
                    ];
                    $status = $statusLabels[$order->trang_thai] ?? ['label' => 'Không xác định', 'class' => 'bg-secondary'];
                @endphp

                <span class="status-badge {{ $status['class'] }}">
                    <i class="fas fa-circle"></i>
                    {{ $status['label'] }}
                </span>
            </div>

            {{-- BODY --}}
            <div class="order-detail-body">
                {{-- THÔNG TIN NGƯỜI NHẬN & THANH TOÁN --}}
                <div class="info-grid">
                    {{-- Địa chỉ nhận hàng --}}
                    <div class="info-section">
                        <h6>
                            <i class="fas fa-map-marker-alt"></i>
                            Địa chỉ nhận hàng
                        </h6>
                        <div class="info-content">
                            <strong>{{ $order->ten_nguoi_nhan }}</strong>
                            <p>{{ $order->so_dien_thoai_nguoi_nhan }}</p>
                            <p>{{ $order->dia_chi_giao_hang }}</p>
                        </div>
                    </div>

                    {{-- Phương thức thanh toán --}}
                    <div class="info-section">
                        <h6>
                            <i class="fas fa-credit-card"></i>
                            Phương thức thanh toán
                        </h6>
                        <div class="info-content">
                            <p>
                                @if ($order->phuong_thuc_thanh_toan == 'cod')
                                    <i class="fas fa-money-bill-wave"></i> Thanh toán khi nhận hàng (COD)
                                @else
                                    <i class="fas fa-university"></i> Chuyển khoản / VNPAY
                                @endif
                            </p>
                            <div class="payment-status {{ $order->trang_thai_thanh_toan == 1 ? 'text-success' : 'text-warning' }}">
                                @if ($order->trang_thai_thanh_toan == 1)
                                    <i class="fas fa-check-circle"></i> Đã thanh toán
                                @else
                                    <i class="fas fa-clock"></i> Chưa thanh toán
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DANH SÁCH SẢN PHẨM --}}
                <div class="products-section">
                    <h6 class="section-title">
                        <i class="fas fa-box-open"></i>
                        Sản phẩm đã mua
                    </h6>

                    <div class="table-responsive">
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th style="text-align: center;">Số lượng</th>
                                    <th style="text-align: right;">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->details as $item)
                                    <tr>
                                        <td>
                                            <div class="product-info-cell">
                                                {{-- Ảnh sản phẩm --}}
                                                @php
                                                    $imgUrl = $item->product->anh_dai_dien ?? 'https://placehold.co/70x70';
                                                    if (!str_contains($imgUrl, 'http')) {
                                                        $imgUrl = asset('storage/' . $imgUrl);
                                                    }
                                                @endphp
                                                <img src="{{ $imgUrl }}" alt="{{ $item->product->ten_san_pham ?? 'Sản phẩm' }}" 
                                                     class="product-image">

                                                {{-- Thông tin --}}
                                                <div class="product-details">
                                                    <h6>{{ $item->product->ten_san_pham ?? 'Sản phẩm đã xóa' }}</h6>
                                                    
                                                    {{-- Badge Flash Sale --}}
                                                    @if ($item->is_flash_sale)
                                                        <span class="flash-sale-badge">
                                                            <i class="fas fa-bolt"></i> Mua Flash Sale
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="price-cell">{{ number_format($item->don_gia) }}đ</td>
                                        <td class="quantity-cell">{{ $item->so_luong }}</td>
                                        <td class="total-cell">{{ number_format($item->thanh_tien) }}đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TỔNG KẾT TIỀN --}}
                <div class="order-summary">
                    <div class="summary-row">
                        <span class="summary-label">Tổng tiền hàng</span>
                        <span class="summary-value">{{ number_format($order->tong_tien + $order->so_tien_giam) }}đ</span>
                    </div>

                    @if ($order->so_tien_giam > 0)
                        <div class="summary-row discount">
                            <span class="summary-label">
                                Mã giảm giá 
                                <span class="coupon-code">{{ $order->coupon_code }}</span>
                            </span>
                            <span class="summary-value">-{{ number_format($order->so_tien_giam) }}đ</span>
                        </div>
                    @endif

                    <div class="summary-row total">
                        <span class="summary-label">Tổng thanh toán</span>
                        <span class="summary-value">{{ number_format($order->tong_tien) }}đ</span>
                    </div>
                </div>

                {{-- NÚT HÀNH ĐỘNG --}}
                @if ($order->trang_thai == 1)
                    <div class="action-buttons">
                        <form action="{{ route('client.order.cancel', $order->id) }}" method="POST"
                            onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này? Hành động này không thể hoàn tác.');">
                            @csrf
                            <button type="submit" class="btn-cancel-order">
                                <i class="fas fa-times-circle"></i>
                                Hủy đơn hàng
                            </button>
                        </form>
                    </div>
                @endif

                @if ($order->trang_thai == 4)
                    <div class="action-buttons">
                        <a href="#" class="btn-review">
                            <i class="fas fa-star"></i>
                            Đánh giá sản phẩm
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection