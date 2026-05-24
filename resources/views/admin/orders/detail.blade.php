<!-- File: detail.blade.php -->

@extends('admin.layouts.main')
@section('title', 'Chi tiết đơn hàng ' . $order->ma_don_hang)

@section('content')
    <div class="order-detail-wrapper">
        <!-- Header với nút đóng -->
        <div class="detail-header">
            <div>
                <h1 class="detail-title">Chi tiết đơn hàng {{ $order->ma_don_hang }}</h1>
                <p class="detail-subtitle">Thời gian: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn-close-x">
                <i class="fas fa-times"></i>
            </a>
        </div>

        <!-- Thanh tiến trình trạng thái -->
        <div class="status-progress">

            {{-- BƯỚC 1: CHỜ XÁC NHẬN (Số 1) --}}
            {{-- Logic: Nếu là 1 thì Active (sáng), nếu lớn hơn 1 thì Completed (xanh lá) --}}
            <div
                class="progress-step {{ $order->trang_thai == 1 ? 'active' : ($order->trang_thai > 1 ? 'completed' : '') }}">
                <div class="step-circle">
                    <i class="fas fa-clock"></i>
                </div>
                <span class="step-label">Chờ xác nhận</span>
            </div>
            <div class="progress-line {{ $order->trang_thai > 1 ? 'completed' : '' }}"></div>
            <div
                class="progress-step {{ $order->trang_thai == 2 ? 'active' : ($order->trang_thai > 2 ? 'completed' : '') }}">
                <div class="step-circle">
                    <i class="fas fa-check-circle"></i>
                </div>
                <span class="step-label">Đã xác nhận</span>
            </div>
            <div class="progress-line {{ $order->trang_thai > 2 ? 'completed' : '' }}"></div>
            <div
                class="progress-step {{ $order->trang_thai == 3 ? 'active' : ($order->trang_thai > 3 ? 'completed' : '') }}">
                <div class="step-circle">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <span class="step-label">Đang giao hàng</span>
            </div>
            <div class="progress-line {{ $order->trang_thai > 3 ? 'completed' : '' }}"></div>
            <div class="progress-step {{ $order->trang_thai == 4 ? 'active' : '' }}">
                <div class="step-circle">
                    <i class="fas fa-box-check"></i>
                </div>
                <span class="step-label">Đã giao hàng</span>
            </div>
        </div>
        <div class="action-card">
            <h3 class="card-title">Xử lý đơn hàng</h3>

            <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="status-form">
                @csrf

                <div class="action-buttons-group">
                    {{-- TRƯỜNG HỢP 1: Đơn đang CHỜ XÁC NHẬN (1) --}}
                    @if ($order->trang_thai == 1)
                        <div class="alert-box info">
                            <i class="fas fa-info-circle"></i> Đơn hàng mới cần được xác nhận để chuyển sang kho đóng gói.
                        </div>
                        <div class="btn-group">
                            {{-- Nút Xác nhận: Gửi value = 2 --}}
                            <button type="submit" name="trang_thai" value="2" class="btn-action btn-confirm-order">
                                <i class="fas fa-check"></i> XÁC NHẬN ĐƠN HÀNG
                            </button>

                            {{-- Nút Hủy: Gửi value = 5 --}}
                            <button type="submit" name="trang_thai" value="5" class="btn-action btn-cancel-order"
                                onclick="return confirm('Bạn chắc chắn muốn hủy đơn này?')">
                                <i class="fas fa-times"></i> Hủy đơn hàng
                            </button>
                        </div>
                    @elseif($order->trang_thai == 2)
                        <div class="alert-box success">
                            <i class="fas fa-check-circle"></i> Đơn hàng đã được xác nhận. Hãy giao cho đơn vị vận chuyển.
                        </div>
                        <button type="submit" name="trang_thai" value="3" class="btn-action btn-shipping-order">
                            <i class="fas fa-truck"></i> BẮT ĐẦU GIAO HÀNG
                        </button>

                        {{-- TRƯỜNG HỢP 3: Đang GIAO HÀNG (3) -> Chuyển sang THÀNH CÔNG (4) --}}
                    @elseif($order->trang_thai == 3)
                        <div class="alert-box warning">
                            <i class="fas fa-shipping-fast"></i> Đơn hàng đang được giao.
                        </div>
                        <div class="btn-group">
                            <button type="submit" name="trang_thai" value="4" class="btn-action btn-complete-order">
                                <i class="fas fa-box-check"></i> XÁC NHẬN GIAO THÀNH CÔNG
                            </button>
                            <button type="submit" name="trang_thai" value="5" class="btn-action btn-cancel-order"
                                onclick="return confirm('Giao thất bại/Hủy?')">
                                <i class="fas fa-times"></i> Giao thất bại / Hủy
                            </button>
                        </div>

                        {{-- TRƯỜNG HỢP 4, 5: Đã xong hoặc Hủy --}}
                    @else
                        <div class="alert-box {{ $order->trang_thai == 4 ? 'success' : 'danger' }}">
                            <i class="fas {{ $order->trang_thai == 4 ? 'fa-check-double' : 'fa-ban' }}"></i>
                            Đơn hàng đã {{ $order->trang_thai == 4 ? 'hoàn tất' : 'bị hủy' }}. Không thể thay đổi trạng
                            thái.
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <!-- Thông tin chính - 2 cột ngang -->
        <div class="info-grid-2cols">
            <!-- Cột trái: Thông tin khách hàng -->
            <div class="info-card">
                <h3 class="card-title">Thông tin khách hàng</h3>
                <div class="info-list">
                    <div class="info-row">
                        <span class="label">Tên:</span>
                        <span class="value">{{ $order->ten_nguoi_nhan }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email:</span>
                        <span class="value">{{ $order->email_nguoi_nhan }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Điện thoại:</span>
                        <span class="value">{{ $order->so_dien_thoai_nguoi_nhan }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Địa chỉ giao hàng:</span>
                        <span class="value">{{ $order->dia_chi_giao_hang }}</span>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Thông tin đơn hàng -->
            <div class="info-card">
                <h3 class="card-title">Thông tin đơn hàng</h3>
                <div class="info-list">
                    <div class="info-row">
                        <span class="label">Mã đơn hàng:</span>
                        <span class="value order-code">{{ $order->ma_don_hang }}</span>
                    </div>
                    @if ($order->coupon_code) 
                        <div class="info-row">
                            <span class="label">Mã giảm giá:</span>
                            <span class="value" style="color: #d70018; font-weight: bold; border: 1px dashed #d70018; padding: 2px 8px; border-radius: 4px; background: #fff5f5;">
                                {{ $order->coupon_code }}
                            </span>
                        </div>
                    @endif
                    <div class="info-row">
                        <span class="label">Ngày đặt:</span>
                        <span class="value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Phương thức thanh toán:</span>
                        <span class="value">{{ strtoupper($order->phuong_thuc_thanh_toan) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Trạng thái thanh toán:</span>
                        <span class="value">
                            @if ($order->trang_thai_thanh_toan == 1)
                                <span class="payment-badge paid">Đã thanh toán</span>
                            @else
                                <span class="payment-badge unpaid">Chưa thanh toán</span>
                            @endif
                        </span>
                    </div>
                    @if ($order->ghi_chu)
                        <div class="info-row">
                            <span class="label">Ghi chú:</span>
                            <span class="value">{{ $order->ghi_chu }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sản phẩm đã đặt -->
        <div class="products-card">
            <h3 class="card-title">Sản phẩm đã đặt</h3>

            <div class="table-responsive">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th width="80" style="text-align: center;">Ảnh</th>
                            <th style="text-align: left;">Sản phẩm</th>
                            <th style="text-align: right;">Đơn giá</th>
                            <th style="text-align: center;">Số lượng</th>
                            <th style="text-align: right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $subtotal = 0; @endphp
                        @foreach ($order->details as $detail)
                            @php $subtotal += $detail->thanh_tien; @endphp
                            <tr>
                                <td style="text-align: center;">
                                    @php
                                        $imagePath = $detail->product->anh_dai_dien
                                            ? asset('storage/' . $detail->product->anh_dai_dien)
                                            : asset('backend/asset/images/no-image.jpg');
                                    @endphp

                                    <img src="{{ $imagePath }}" alt="{{ $detail->product->ten_san_pham }}"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #e5e7eb; display: inline-block;">
                                </td>
                                <td>
                                    <div class="product-info">
                                        <div class="product-name">{{ $detail->product->ten_san_pham }}</div>
                                    </div>
                                </td>
                                <td style="text-align: right;" class="price-text">₫{{ number_format($detail->don_gia) }}
                                </td>
                                <td style="text-align: center;" class="qty-text">{{ $detail->so_luong }}</td>
                                <td style="text-align: right;" class="total-text">
                                    ₫{{ number_format($detail->thanh_tien) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Tổng kết đơn hàng -->
            <div class="order-summary-box">
                <div class="summary-item">
                    <span class="summary-label">Tạm tính:</span>
                    <span class="summary-value">₫{{ number_format($subtotal) }}</span>
                </div>
                @if ($order->phi_van_chuyen > 0)
                    <div class="summary-item">
                        <span class="summary-label">Phí vận chuyển:</span>
                        <span class="summary-value">₫{{ number_format($order->phi_van_chuyen) }}</span>
                    </div>
                @endif
                @if ($order->so_tien_giam > 0)
                    <div class="summary-item discount" style="color: #d70018;">
                        <span class="summary-label">
                            Giảm giá 
                            @if($order->coupon_code) 
                                <span style="font-size: 0.9em; color: #666;">({{ $order->coupon_code }})</span>
                            @endif
                            :
                        </span>
                        <span class="summary-value">-₫{{ number_format($order->so_tien_giam) }}</span>
                    </div>
                @endif
                
                <div class="summary-item total">
                    <span class="summary-label">Tổng cộng:</span>
                    <span class="summary-total">₫{{ number_format($order->tong_tien) }}</span>
                </div>
            </div>
        </div>

        <!-- Ghi chú -->
        @if ($order->ghi_chu)
            <div class="notes-card">
                <h3 class="card-title">Ghi chú</h3>
                <p class="notes-content">{{ $order->ghi_chu }}</p>
            </div>
        @endif

        <!-- Nút hành động -->
        <div class="action-buttons">
            <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="btn-action btn-primary"
                style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="fas fa-print" style="margin-right: 5px;"></i> In hóa đơn
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn-action btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

@endsection
