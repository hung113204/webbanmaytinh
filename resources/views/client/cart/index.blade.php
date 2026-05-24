@extends('client.layouts.master')
@section('title', 'Giỏ hàng & Thanh toán')

@section('styles')
    <style>
        /* Header Navigation */
        .breadcrumb-nav {
            color: #999;
            font-size: 13px;
            margin-top: 10px;
        }

        /* Tiêu đề */
        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
        }

        .page-title h4 {
            font-weight: bold;
            font-size: 18px;
        }

        /* Main Container */
        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 50px;
        }

        /* CỘT TRÁI: SẢN PHẨM */
        .cart-items {
            background: white;
            padding: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr 200px;
            gap: 20px;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .product-img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border: 1px solid #ddd;
            padding: 5px;
            background: #f9f9f9;
        }

        .product-name {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .stock-status {
            color: #28a745;
            font-size: 12px;
            margin-bottom: 10px;
        }

        /* Khung Khuyến Mãi */
        .promotion-box {
            background: #fff8e1;
            border: 1px solid #ffe082;
            padding: 12px;
            border-radius: 4px;
            font-size: 12px;
            color: #333;
            margin-top: 10px;
        }

        .promotion-box ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .promotion-box li {
            padding: 3px 0;
            display: flex;
            align-items: flex-start;
        }

        .promotion-box li:before {
            content: "- ";
            margin-right: 5px;
        }

        .price-section {
            text-align: right;
        }

        .price-current {
            color: #d70018;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .price-old {
            text-decoration: line-through;
            color: #999;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .qty-controls {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-remove {
            color: #d70018;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
            text-decoration: none;
        }

        .btn-remove:hover {
            color: #a00012;
        }

        /* --- CSS MỚI CHO COUPON & TỔNG TIỀN --- */
        .coupon-box {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 15px 0;
            border-top: 1px solid #eee;
            margin-top: 10px;
        }

        .coupon-input {
            border: 1px solid #ddd;
            padding: 8px 12px;
            border-radius: 4px;
            width: 200px;
            outline: none;
        }

        .btn-apply {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-apply:hover {
            background: #138496;
        }

        .total-section {
            text-align: right;
            padding-top: 15px;
            border-top: 1px solid #eee;
            margin-top: 15px;
        }

        .row-total {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .row-total span:first-child {
            margin-right: 20px;
            color: #555;
        }

        .row-total span:last-child {
            font-weight: 600;
            min-width: 120px;
        }

        .row-total.discount-row {
            color: #28a745;
        }

        .row-total.main-total {
            font-size: 18px;
            margin-top: 10px;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
        }

        .row-total.main-total span:last-child {
            color: #d70018;
            font-weight: bold;
        }

        /* -------------------------------------- */

        /* CỘT PHẢI: THANH TOÁN (KHUNG ĐỎ) */
        .payment-box {
            border: 1px solid #d70018;
            border-radius: 4px;
            overflow: hidden;
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .payment-header {
            background: #d70018;
            color: white;
            padding: 12px 15px;
            font-weight: bold;
            font-size: 15px;
            text-transform: uppercase;
        }

        .payment-body {
            padding: 20px;
        }

        .payment-body p {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            font-weight: 600;
            font-size: 12px;
            margin-bottom: 5px;
            display: block;
        }

        .form-control,
        .form-control-sm {
            border: 1px solid #ddd;
            border-radius: 3px;
            padding: 8px 10px;
            font-size: 13px;
            width: 100%;
        }

        .form-control:focus {
            border-color: #d70018;
            box-shadow: 0 0 0 0.2rem rgba(215, 0, 24, 0.25);
        }

        .payment-method {
            margin-top: 15px;
        }

        .payment-method-item {
            font-size: 12px;
            margin-bottom: 8px;
        }

        .payment-method-item label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .terms-check {
            font-size: 11px;
            margin: 15px 0;
        }

        .btn-submit-order {
            background: #d70018;
            color: white;
            width: 100%;
            padding: 12px;
            font-weight: bold;
            text-transform: uppercase;
            border: none;
            border-radius: 3px;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit-order:hover {
            background: #a00012;
        }

        .btn-primary {
            background: #00483d !important;
            border: none !important;
        }

        .text-danger {
            color: #d70018;
        }

        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 4px;
        }

        /* Responsive & Nút số lượng */
        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .payment-box {
                position: static;
            }

            .cart-item {
                grid-template-columns: 80px 1fr;
            }

            .price-section {
                grid-column: 1 / -1;
                margin-top: 10px;
            }
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .quantity-box {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: fit-content;
            overflow: hidden;
        }

        .btn-qty {
            width: 30px;
            height: 30px;
            background: #f9f9f9;
            border: none;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .btn-qty:hover {
            background: #e0e0e0;
            color: #d70018;
        }

        .qty-input {
            width: 40px;
            height: 30px;
            border: none;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            outline: none;
        }
    </style>
@endsection

@section('contents')
    {{-- 1. BREADCRUMB (Giống trang Brand) --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a>
                <span class="sep">/</span>
                <span class="current">Giỏ hàng</span>
            </div>
        </div>
    </div>
    <div class="container my-3" style="margin-bottom: 50px;">

        {{-- Tiêu đề trang (Có thể giữ hoặc bỏ nếu thấy thừa) --}}
        <div class="page-title">
            <h4>Giỏ hàng của tôi</h4>
            <a href="{{ route('client.home') }}" class="btn btn-primary btn-sm">
                Tiếp tục mua hàng
            </a>
        </div>

        @if (isset($cart) && $cart->items->count() > 0)
            <form action="{{ route('client.cart.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <div class="cart-container">

                    {{-- 👉 CỘT TRÁI: DANH SÁCH SẢN PHẨM --}}
                    <div class="cart-items">
                        @php $total = 0; @endphp
                        @foreach ($cart->items as $item)
                            @php
                                // 1. TÌM FLASH SALE (Check thời gian)
                                $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $item->id_san_pham)
                                    ->whereHas('campaign', function ($query) {
                                        $query
                                            ->where('status', 'active')
                                            ->where('start_time', '<=', \Carbon\Carbon::now())
                                            ->where('end_time', '>=', \Carbon\Carbon::now());
                                    })
                                    ->first();

                                // 2. TÍNH TOÁN GIÁ (SỬA LOGIC Ở ĐÂY)
                                // Thêm điều kiện: && $flashSaleItem->sold_count < $flashSaleItem->quantity_limit
                                if ($flashSaleItem && $flashSaleItem->sold_count < $flashSaleItem->quantity_limit) {
                                    // CÒN SUẤT -> Lấy giá Flash Sale (hoặc giá KM như bạn đã sửa logic)
                                    // Nếu bạn đã sửa logic Product Model thì có thể dùng $item->product->gia_hien_tai
                                    // Nhưng để an toàn ở View này, ta lấy giá KM ưu tiên:
                                    $price =
                                        $item->product->gia_khuyen_mai > 0
                                            ? $item->product->gia_khuyen_mai
                                            : $flashSaleItem->flash_sale_price;
                                    $oldPrice = $item->product->gia_ban;
                                    $isFlashSale = true;
                                } elseif (
                                    $item->product->gia_khuyen_mai > 0 &&
                                    $item->product->gia_khuyen_mai < $item->product->gia_ban
                                ) {
                                    // HẾT SUẤT hoặc KHÔNG CÓ SALE -> Về giá KM thường
                                    $price = $item->product->gia_khuyen_mai;
                                    $oldPrice = $item->product->gia_ban;
                                    $isFlashSale = false;
                                } else {
                                    // GIÁ GỐC
                                    $price = $item->product->gia_ban;
                                    $oldPrice = 0;
                                    $isFlashSale = false;
                                }
                                $subtotal = $price * $item->so_luong;
                                $total += $subtotal;
                            @endphp

                            <div class="cart-item">
                                <img src="{{ asset('storage/' . $item->product->anh_dai_dien) }}" class="product-img">
                                <div>
                                    <div class="product-name">
                                        <a href="{{ route('client.product.detail', $item->product->slug) }}"
                                            style="color: inherit; text-decoration: none;">
                                            {{ $item->product->ten_san_pham }}
                                        </a>

                                        {{-- DEBUG ID (Bạn có thể xóa dòng này nếu ko cần nữa) 
                                        <div style="color: #999; font-size: 11px;">
                                            (ID: {{ $item->id_san_pham }})
                                        </div>--}}
                                    </div>

                                    <div class="stock-status"><i class="ri-check-line"></i> Còn hàng</div>

                                    {{-- Hiển thị Badge Flash Sale --}}
                                    @if ($isFlashSale)
                                        <div
                                            style="display: inline-block; background: #ffe97d; color: #d0021b; font-size: 11px; font-weight: bold; padding: 2px 5px; border-radius: 3px; border: 1px solid #d0021b;">
                                            <i class="fas fa-bolt"></i> Flash Sale
                                        </div>
                                    @endif
                                </div>
                                <div class="price-section">
                                    <div style="font-size: 13px; color: #777; margin-bottom: 5px;">
                                        Đơn giá:
                                        <span
                                            style="color: #d70018; font-weight: 700;">{{ number_format($price, 0, ',', '.') }}đ</span>
                                    </div>

                                    @if ($oldPrice > $price)
                                        <div class="price-old">{{ number_format($oldPrice, 0, ',', '.') }}đ</div>
                                    @endif

                                    <div class="price-current">
                                        Tổng: <span
                                            id="item-total-{{ $item->id }}">{{ number_format($subtotal, 0, ',', '.') }}đ</span>
                                    </div>

                                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
                                        <div class="quantity-box">
                                            <button type="button" class="btn-qty"
                                                onclick="changeQty(this, -1, {{ $item->id }}, {{ $price }})">-</button>
                                            <input type="number" value="{{ $item->so_luong }}" min="1"
                                                class="qty-input"
                                                onchange="changeQty(this, 0, {{ $item->id }}, {{ $price }})">
                                            <button type="button" class="btn-qty"
                                                onclick="changeQty(this, 1, {{ $item->id }}, {{ $price }})">+</button>
                                        </div>
                                        <a href="{{ route('client.cart.remove', $item->id) }}"
                                            onclick="return confirm('Xóa sản phẩm?')" class="btn-remove">
                                            <i class="ri-delete-bin-fill"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="coupon-box">
                            <i class="ri-coupon-3-fill" style="color: #666;"></i>
                            <input type="text" id="coupon_code_input" class="coupon-input"
                                placeholder="Nhập mã giảm giá (VD: SALE50)">
                            <button type="button" class="btn-apply" onclick="applyCoupon()">Áp dụng</button>
                        </div>
                        <div id="coupon-message" style="margin-top: 5px; font-weight: bold; font-size: 13px;"></div>

                        <div class="total-section">
                            <input type="hidden" id="raw-total-cart" value="{{ $total }}">

                            <div class="row-total">
                                <span>Tạm tính:</span>
                                <span id="subtotal-display">{{ number_format($total) }} VNĐ</span>
                            </div>

                            <div class="row-total discount-row" style="display: none;">
                                <span>Giảm giá:</span>
                                <span id="discount-display">-0 VNĐ</span>
                            </div>

                            <div class="row-total main-total">
                                <span>Tổng cộng:</span>
                                <span class="total-amount" id="final-total-display">{{ number_format($total) }} VNĐ</span>
                            </div>
                        </div>
                    </div>

                    {{-- THÔNG TIN THANH TOÁN --}}
                    <div class="payment-box">
                        <div class="payment-header">
                            2. Thông tin thanh toán
                        </div>

                        <div class="payment-body">
                            <p>Để tiếp tục đặt hàng, quý khách xin vui lòng <strong>đăng nhập</strong> hoặc nhập thông tin
                                bên dưới</p>
                            <input type="hidden" name="coupon_code" id="hidden_coupon_code">

                            <div class="form-group">
                                <label>Họ và tên *</label>
                                <input type="text" name="ten_nguoi_nhan" class="form-control form-control-sm"
                                    value="{{ Auth::user()->name ?? '' }}" required placeholder="Nhập họ tên">
                            </div>
                            <div class="form-group">
                                <label>Số điện thoại *</label>
                                <input type="text" name="so_dien_thoai" class="form-control form-control-sm"
                                    value="{{ Auth::user()->so_dien_thoai ?? '' }}" required
                                    placeholder="Nhập số điện thoại">
                            </div>
                            <div class="form-group">
                                <label>Email (Vui lòng điền chính xác)*</label>
                                <input type="email" name="email" class="form-control form-control-sm"
                                    value="{{ Auth::user()->email ?? '' }}" required placeholder="abc@gmail.com">
                            </div>
                            <div class="form-group">
                                <label>Địa chỉ *</label>
                                <input type="text" name="dia_chi_giao_hang" class="form-control form-control-sm"
                                    value="{{ Auth::user()->dia_chi ?? '' }}" required
                                    placeholder="Số nhà, phường, quận...">
                            </div>
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <textarea name="ghi_chu" class="form-control form-control-sm" rows="3" placeholder="Ghi chú khách hàng"></textarea>
                            </div>

                            <div class="payment-method">
                                <label style="font-weight: 600; font-size: 12px; display: block; margin-bottom: 8px;">
                                    Phương thức thanh toán
                                </label>
                                {{-- 1. Tùy chọn COD --}}
                                <div class="payment-method-item">
                                    <label style="cursor: pointer;">
                                        <input type="radio" name="phuong_thuc_thanh_toan" value="cod" checked
                                            onchange="toggleBankInfo(this)">
                                        Thanh toán khi nhận hàng (COD)
                                    </label>
                                </div>
                                <div class="payment-method-item">
                                    <label style="cursor: pointer;">
                                        <input type="radio" name="phuong_thuc_thanh_toan" value="banking"
                                            onchange="toggleBankInfo(this)">
                                        Chuyển khoản ngân hàng (QR/Banking)
                                    </label>
                                </div>
                                <div class="payment-method-item">
                                    <label style="cursor: pointer; display: flex; align-items: center;">
                                        <input type="radio" name="phuong_thuc_thanh_toan" value="vnpay"
                                            onchange="toggleBankInfo(this)">
                                        <span style="font-weight: bold; color: #005ba3; margin-left: 5px;">Thanh toán qua
                                            VNPAY</span>
                                        <img src="https://vinadesign.vn/uploads/images/2023/05/vnpay-logo-vinadesign-25-12-57-55.jpg"
                                            width="40" style="margin-left: 10px;">
                                    </label>
                                </div>
                            </div>
                            <div class="terms-check">
                                <label><input type="checkbox" required checked> Tôi đã đọc và đồng ý với chính sách mua
                                    hàng</label>
                            </div>

                            <button type="submit" class="btn-submit-order">XÁC NHẬN ĐẶT HÀNG</button>
                        </div>
                    </div>
                </div>
            </form>
        @else
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="ri-shopping-cart-line"></i>
                </div>
                <h3>Giỏ hàng của bạn đang trống</h3>
                <p>Hãy khám phá hàng ngàn sản phẩm công nghệ chất lượng và ưu đãi hấp dẫn đang chờ bạn!</p>
                <div class="empty-cart-divider"></div>
                <div class="empty-cart-actions">
                    <a href="{{ route('client.home') }}" class="btn-shop-now">
                        <i class="ri-shopping-bag-3-fill"></i>
                        Bắt đầu mua sắm
                    </a>
                </div>
            </div>
        @endif
    </div>
    @if (session('success'))
        <div
            style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 4px;">
            <i class="ri-check-line"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div
            style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 4px;">
            <i class="ri-error-warning-line"></i> {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div
            style="background-color: #fff3cd; color: #856404; padding: 15px; margin-bottom: 20px; border: 1px solid #ffeeba; border-radius: 4px;">
            <ul style="margin-bottom: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <script>
        // --- 1. HÀM CẬP NHẬT SỐ LƯỢNG (Giữ nguyên logic cũ) ---
        function updateCart(itemId, newQuantity, price) {
            if (newQuantity < 1) {
                alert('Tối thiểu là 1');
                location.reload();
                return;
            }
            fetch("{{ route('client.cart.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: itemId,
                    quantity: newQuantity
                })
            }).then(() => location.reload());
        }

        function changeQty(el, change, itemId, price) {
            let input = (change === 0) ? el : el.parentElement.querySelector('.qty-input');
            let currentQty = parseInt(input.value) || 1;
            let newQty = currentQty + (change === 0 ? 0 : change);
            if (newQty < 1) newQty = 1;
            input.value = newQty;

            // Gọi update server
            updateCart(itemId, newQty, price);
        }

        function applyCoupon() {
            var couponCode = document.getElementById('coupon_code_input').value;
            var totalCart = document.getElementById('raw-total-cart').value;
            var msgBox = document.getElementById('coupon-message');
            var btnApply = document.querySelector('.btn-apply');

            if (couponCode.trim() === '') {
                msgBox.innerHTML = '<span style="color:red">Vui lòng nhập mã!</span>';
                return;
            }
            btnApply.innerText = 'Đang check...';
            btnApply.disabled = true;

            fetch("{{ route('client.cart.apply_coupon') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        coupon_code: couponCode,
                        total_cart: totalCart
                    })
                })
                .then(response => response.json())
                .then(data => {
                    btnApply.innerText = 'Áp dụng';
                    btnApply.disabled = false;

                    if (data.status) {
                        // Thành công
                        msgBox.innerHTML = '<span style="color:green">' + data.message + '</span>';
                        document.querySelector('.discount-row').style.display = 'flex';
                        document.getElementById('discount-display').innerText = '-' + new Intl.NumberFormat('vi-VN')
                            .format(data.discount_amount) + ' VNĐ';
                        var finalTotal = totalCart - data.discount_amount;
                        document.getElementById('final-total-display').innerText = new Intl.NumberFormat('vi-VN')
                            .format(finalTotal) + ' VNĐ';
                        document.getElementById('hidden_coupon_code').value = data.coupon_code;

                    } else {
                        msgBox.innerHTML = '<span style="color:red">' + data.message + '</span>';
                        document.querySelector('.discount-row').style.display = 'none';
                        document.getElementById('final-total-display').innerText = document.getElementById(
                            'subtotal-display').innerText;
                        document.getElementById('hidden_coupon_code').value = '';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    btnApply.innerText = 'Áp dụng';
                    btnApply.disabled = false;
                    msgBox.innerHTML = '<span style="color:red">Có lỗi xảy ra, vui lòng thử lại!</span>';
                });
        }
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Đã sao chép số tài khoản: ' + text);
            }, function(err) {
                console.error('Lỗi sao chép: ', err);
            });
        }

        function toggleBankInfo(radio) {
            var bankBox = document.getElementById('bank-info-box');
            if (radio.value === 'banking') {
                if (bankBox) bankBox.style.display = 'block';
            } else {
                // Chọn COD hoặc VNPay thì ẩn đi
                if (bankBox) bankBox.style.display = 'none';
            }
        }
    </script>
@endsection
