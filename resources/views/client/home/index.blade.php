@extends('client.layouts.master')
@section('contents')
    <section class="banner-section">
        <div class="conmymenu">
            <div class="banner-grid">
                <div class="banner-left">
                    <div class="main-slider" style="overflow: hidden;">
                        <div class="slides-inner">
                            @foreach ($sliderMain as $key => $slider)
                                @if ($slider->link)
                                    <a href="{{ $slider->link }}" class="slide">
                                        <img src="{{ asset('uploads/slider/' . $slider->image) }}" alt="{{ $slider->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </a>
                                @else
                                    <div class="slide">
                                        <img src="{{ asset('uploads/slider/' . $slider->image) }}" alt="{{ $slider->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="slider-dots">
                            @foreach ($sliderMain as $key => $slider)
                                <span class="dot {{ $key == 0 ? 'active' : '' }}"></span>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="banner-right">
                    @if ($bannerTop)
                        <a href="{{ $bannerTop->link ?? '#' }}" class="sub-banner">
                            <img src="{{ asset('uploads/slider/' . $bannerTop->image) }}" alt="{{ $bannerTop->name }}">
                        </a>
                    @endif
                    @if ($bannerBottom)
                        <a href="{{ $bannerBottom->link ?? '#' }}" class="sub-banner">
                            <img src="{{ asset('uploads/slider/' . $bannerBottom->image) }}"
                                alt="{{ $bannerBottom->name }}">
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section id="brand-filter-section">
        <h3>Máy tính laptop</h3>
        <div class="brand-list">
            @if (isset($brands) && $brands->count() > 0)
                @foreach ($brands as $brand)
                    <a href="{{ route('client.brand.show', $brand->slug) }}" class="brand-item"
                        title="{{ $brand->name }}">
                        <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}">
                    </a>
                @endforeach
            @else
                <p style="text-align:center; width:100%; color:#999;">Đang cập nhật hãng...</p>
            @endif
        </div>
    </section>

    {{--  <section id="needs-section">
        <h3>Chọn theo nhu cầu</h3>
        <div class="needs-list">
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/macbook.jpeg') }}"
                        alt="MacBook"></div>
                <span class="label">MacBook</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_van_phong.webp') }}"
                        alt="Văn phòng"></div>
                <span class="label">Văn phòng</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_gaming.webp') }}"
                        alt="Gaming"></div>
                <span class="label">Gaming</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_mong_nhe.webp') }}"
                        alt="Mỏng nhẹ"></div>
                <span class="label">Mỏng nhẹ</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_dohoa_kithuat.webp') }}"
                        alt="Đồ họa-kĩ thuật"></div>
                <span class="label">Đồ họa - kỹ thuật</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_99.png') }}"
                        alt="Laptop 99%"></div>
                <span class="label">Laptop 99%</span>
            </a>
            <a href="#" class="needs-item">
                <div class="img-box"><img src="{{ asset('frontend/asset/images/img_nhu_cau/lap_AI.webp') }}"
                        alt="Laptop AI"></div>
                <span class="label">Laptop AI</span>
            </a>
        </div>
    </section> --}}

    @if (isset($flashSale) && $flashSale->items->count() > 0)
        <section id="laptop-promo-section">
            <div class="promo-container">
                <div class="promo-header">
                    <h2>
                        <i class="fa-solid fa-bolt" style="color: yellow; margin-right: 10px; font-size: 30px;"></i>
                        {{ $flashSale->name }}
                    </h2>
                    <div class="promo-header-custom">
                        <div class="promo-timer" id="flash-sale-timer"
                            data-endtime="{{ date('Y-m-d H:i:s', strtotime($flashSale->end_time)) }}">
                            <span class="timer-label">Còn lại</span>
                            <span class="timer-box" id="timer-d">00</span><span class="timer-unit">ngày</span>
                            <span class="timer-box" id="timer-h">00</span><span class="timer-unit">giờ</span>
                            <span class="timer-box" id="timer-m">00</span><span class="timer-unit">phút</span>
                            <span class="timer-box" id="timer-s">00</span><span class="timer-unit">giây</span>
                        </div>
                    </div>
                </div>
                <button class="nav-btn prev" id="btn-prev-laptop"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="nav-btn next" id="btn-next-laptop"><i class="fa-solid fa-chevron-right"></i></button>
                <div class="product-list" id="flash-sale-list">
                    @foreach ($flashSale->items as $item)
                        @php
                            $product = $item->product;
                            $priceCompare = $product->gia_ban;

                            // Nếu bạn muốn so sánh với giá khuyến mãi thường (nếu có) thì mở comment dòng dưới:
                            // if($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban) { $priceCompare = $product->gia_khuyen_mai; }
                            $percent = 0;
                            if ($priceCompare > 0 && $item->flash_sale_price < $priceCompare) {
                                $percent = round((($priceCompare - $item->flash_sale_price) / $priceCompare) * 100);
                            }

                            // Tính thanh tiến độ (giữ nguyên)
                            $progressPercent =
                                $item->quantity_limit > 0 ? ($item->sold_count / $item->quantity_limit) * 100 : 0;
                            if ($progressPercent > 100) {
                                $progressPercent = 100;
                            }
                        @endphp
                        <div class="product-card">
                            @if ($percent > 0)
                                <span class="badge-sale">-{{ $percent }}%</span>
                            @endif
                            <span class="badge-installment">Trả góp 0%</span>
                            <div class="card-image">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    <img src="{{ $product->anh_dai_dien ? asset('storage/' . $product->anh_dai_dien) : 'https://placehold.co/300x300' }}"
                                        alt="{{ $product->ten_san_pham }}"
                                        style="width: 100%; height: 180px; object-fit: contain;">
                                </a>
                            </div>
                            <div class="product-name">
                                <a
                                    href="{{ route('client.product.detail', $product->slug) }}">{{ $product->ten_san_pham }}</a>
                            </div>
                            <div class="price-box">
                                <span
                                    class="current-price">{{ number_format($item->flash_sale_price, 0, ',', '.') }}đ</span>
                                <span class="old-price">{{ number_format($item->original_price, 0, ',', '.') }}đ</span>
                            </div>
                            <div class="flash-sale-status">
                                @php
                                    $stockRemaining = $item->quantity_limit - $item->sold_count;
                                    $percentRemaining =
                                        $item->quantity_limit > 0 ? ($stockRemaining / $item->quantity_limit) * 100 : 0;
                                    $displayPercent = max(0, min($percentRemaining, 100));
                                @endphp
                                <div class="deal-progress">
                                    <div class="progress-bar" style="width: {{ $displayPercent }}%;"></div>
                                    <div class="stock-text">
                                        {{ $stockRemaining <= 0 ? 'HẾT HÀNG' : 'Còn lại ' . $stockRemaining }}</div>
                                    @if ($displayPercent > 0)
                                        <div class="icon-fire-deal" style="left: {{ $displayPercent }}%;"></div>
                                    @endif
                                </div>
                                <div class="deal-timer">
                                    {{-- Dùng CÙNG thời gian end_time với đồng hồ lớn --}}
                                    Còn lại: <span class="time-countdown"
                                        data-expire="{{ date('Y-m-d H:i:s', strtotime($flashSale->end_time)) }}">
                                        00 : 00 : 00
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="product-full">
        <div class="conmymenu">
            <div class="sort-header">
                <h3>Gợi ý hôm nay</h3>
                <div class="sort-buttons">
                    <button class="sort-btn"><i class="ri-fire-fill"></i> Phổ biến</button>
                    <button class="sort-btn"><i class="ri-discount-percent-fill"></i> Khuyến mãi HOT</button>
                    <button class="sort-btn"><i class="ri-arrow-down-s-fill"></i> Giá Thấp - Cao</button>
                    <button class="sort-btn"><i class="ri-arrow-up-s-fill"></i> Giá Cao - Thấp</button>
                </div>
            </div>

            <div class="full-product-grid-new">
                @if (isset($featureProducts) && $featureProducts->count() > 0)
                    @foreach ($featureProducts as $product)
                        @php
                            $percent = 0;
                            if (
                                $product->gia_ban > 0 &&
                                $product->gia_khuyen_mai > 0 &&
                                $product->gia_khuyen_mai < $product->gia_ban
                            ) {
                                $percent = round(
                                    (($product->gia_ban - $product->gia_khuyen_mai) / $product->gia_ban) * 100,
                                );
                            }
                        @endphp
                        <div class="product-card full-list-card">
                            @php
                                $currentPrice = $product->gia_hien_tai;
                                $oldPrice = $product->gia_ban;

                                $percent = 0;
                                if ($oldPrice > $currentPrice) {
                                    $percent = round((($oldPrice - $currentPrice) / $oldPrice) * 100);
                                }
                            @endphp

                            @if ($percent > 0)
                                <span class="badge-sale">Giảm {{ $percent }}%</span>
                            @endif
                            <span class="badge-installment">Trả góp 0%</span>

                            <div class="card-image">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    <img src="{{ asset('storage/' . $product->anh_dai_dien) }}"
                                        alt="{{ $product->ten_san_pham }}">
                                </a>
                            </div>

                            <div class="product-name">
                                <a
                                    href="{{ route('client.product.detail', $product->slug) }}">{{ $product->ten_san_pham }}</a>
                            </div>
                            <div class="price-section">
                                <span class="current-price">{{ number_format($currentPrice, 0, ',', '.') }}đ</span>
                                @if ($oldPrice > $currentPrice)
                                    <span class="old-price">{{ number_format($oldPrice, 0, ',', '.') }}đ</span>
                                @endif
                            </div>

                            <div class="info-text">
                                <p class="student-discount">Giảm S-Student {{ number_format(500000, 0, ',', '.') }}đ</p>
                                <p class="coupon-price">Giảm thêm 10% cho Phụ kiện...</p>
                            </div>

                            <div class="card-footer">
                                <div class="rating"><i class="fa-solid fa-star"></i> 5</div>
                                <div class="product-status">
                                    @if ($product->san_pham_moi)
                                        {{-- Nếu có tích chọn là Mới --}}
                                        <span class="status-label label-new">New 100%</span>
                                    @else
                                        <span class="status-label label-used">Like New</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="width:100%; text-align:center;">Đang cập nhật sản phẩm...</p>
                @endif
            </div>
        </div>
    </section>
    {{-- CÁC KHỐI DANH MỤC --}}
    @if (isset($homepageCategories) && $homepageCategories->count() > 0)
        @foreach ($homepageCategories as $cat)
            <section class="home-cat-section" style="margin-top: 30px;">
                <div class="conmymenu">
                    {{-- Header Xanh --}}
                    <div class="cat-header-bar">
                        <h2 class="cat-title">
                            <a href="{{ route('client.category', $cat->slug) }}">{{ $cat->name }}</a>
                        </h2>
                        {{-- Bộ lọc giá nhanh --}}
                        <div class="cat-price-filter">
                            <span class="price-label">Mức giá:</span>
                            <a href="{{ route('client.category', $cat->slug) }}?price=5-10-trieu">5 - 10 triệu</a>
                            <a href="{{ route('client.category', $cat->slug) }}?price=10-20-trieu">10 - 20 triệu</a>
                            <a href="{{ route('client.category', $cat->slug) }}?price=20-30-trieu">20 - 30 triệu</a>
                            <a href="{{ route('client.category', $cat->slug) }}?price=tren-30-trieu">Trên 30 triệu</a>
                        </div>
                    </div>

                    {{-- Danh sách sản phẩm --}}
                    <div class="full-product-grid-new" style="margin-top: 15px;">
                        @if ($cat->products && $cat->products->count() > 0)
                            @foreach ($cat->products as $product)
                                @php
                                    $percent = 0;
                                    if (
                                        $product->gia_ban > 0 &&
                                        $product->gia_khuyen_mai > 0 &&
                                        $product->gia_khuyen_mai < $product->gia_ban
                                    ) {
                                        $percent = round(
                                            (($product->gia_ban - $product->gia_khuyen_mai) / $product->gia_ban) * 100,
                                        );
                                    }
                                @endphp
                                <div class="product-card full-list-card">
                                    @php
                                        // LOGIC GIÁ CHUẨN
                                        $currentPrice = $product->gia_hien_tai;
                                        $oldPrice = $product->gia_ban;

                                        $percent = 0;
                                        if ($oldPrice > $currentPrice) {
                                            $percent = round((($oldPrice - $currentPrice) / $oldPrice) * 100);
                                        }
                                    @endphp

                                    @if ($percent > 0)
                                        <span class="badge-sale">Giảm {{ $percent }}%</span>
                                    @endif
                                    <span class="badge-installment">Trả góp 0%</span>

                                    <div class="card-image">
                                        <a href="{{ route('client.product.detail', $product->slug) }}">
                                            <img src="{{ asset('storage/' . $product->anh_dai_dien) }}"
                                                alt="{{ $product->ten_san_pham }}">
                                        </a>
                                    </div>

                                    <div class="product-name">
                                        <a
                                            href="{{ route('client.product.detail', $product->slug) }}">{{ $product->ten_san_pham }}</a>
                                    </div>

                                    {{-- PHẦN GIÁ ĐÃ SỬA --}}
                                    <div class="price-section">
                                        <span
                                            class="current-price">{{ number_format($currentPrice, 0, ',', '.') }}đ</span>
                                        @if ($oldPrice > $currentPrice)
                                            <span class="old-price">{{ number_format($oldPrice, 0, ',', '.') }}đ</span>
                                        @endif
                                    </div>

                                    <div class="info-text">
                                        <p class="student-discount">Giảm S-Student
                                            {{ number_format(500000, 0, ',', '.') }}đ</p>
                                        <p class="coupon-price">Giảm thêm 10% cho Phụ kiện...</p>
                                    </div>

                                    <div class="card-footer">
                                        <div class="rating"><i class="fa-solid fa-star"></i> 5</div>
                                        <div class="product-status">
                                            @if ($product->san_pham_moi)
                                                <span class="status-label label-new">New 100%</span>
                                            @else
                                                <span class="status-label label-used">Like New</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p style="padding: 20px; width: 100%; text-align: center; color: #999;">Chưa có sản phẩm nào
                                trong danh mục này.</p>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    @endif
    <style>
        .promo-header-custom {
            background: linear-gradient(135deg, #FF6B6B 0%, #EE5A6F 50%, #C44569 100%);
            padding: 25px 35px;
            border-radius: 20px;
            box-shadow:
                0 15px 35px rgba(238, 90, 111, 0.4),
                0 5px 15px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        /* Hiệu ứng gradient chạy */
        .promo-header-custom::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg,
                    transparent,
                    rgba(255, 255, 255, 0.1),
                    transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
            }

            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
            }
        }

        .promo-timer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .timer-label {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 12px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .timer-box {
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
            color: #FF1744;
            font-size: 28px;
            font-weight: 900;
            padding: 12px 16px;
            border-radius: 12px;
            min-width: 60px;
            text-align: center;
            box-shadow:
                0 8px 16px rgba(0, 0, 0, 0.2),
                inset 0 -2px 4px rgba(0, 0, 0, 0.1),
                inset 0 2px 4px rgba(255, 255, 255, 0.9);
            position: relative;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .timer-box.flip {
            animation: flipAnimation 0.6s ease;
        }

        @keyframes flipAnimation {
            0% {
                transform: rotateX(0deg);
            }

            50% {
                transform: rotateX(-90deg);
            }

            100% {
                transform: rotateX(0deg);
            }
        }

        .timer-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.3) 0%, transparent 50%);
            border-radius: 12px;
            pointer-events: none;
        }

        .timer-box:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow:
                0 12px 24px rgba(0, 0, 0, 0.3),
                inset 0 -2px 4px rgba(0, 0, 0, 0.1),
                inset 0 2px 4px rgba(255, 255, 255, 0.9);
        }

        .timer-unit {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin-right: 6px;
            text-transform: lowercase;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            opacity: 0.95;
        }

        /* Dấu hai chấm giữa các số */
        .timer-box+.timer-unit::after {
            content: ':';
            margin-left: 8px;
            font-size: 24px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.8);
        }
        .timer-unit:last-child::after {
            display: none;
        }

        /* Responsive cho tablet */
        @media (max-width: 1024px) {
            .promo-header-custom {
                padding: 20px 25px;
            }

            .timer-box {
                font-size: 24px;
                padding: 10px 14px;
                min-width: 50px;
            }

            .timer-label {
                font-size: 14px;
            }

            .timer-unit {
                font-size: 13px;
            }
        }

        /* Responsive cho mobile */
        @media (max-width: 768px) {
            .promo-header-custom {
                padding: 18px 20px;
                border-radius: 15px;
            }

            .promo-timer {
                gap: 5px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .timer-label {
                width: 100%;
                text-align: center;
                margin-bottom: 10px;
                margin-right: 0;
                font-size: 13px;
            }

            .timer-box {
                font-size: 20px;
                padding: 8px 12px;
                min-width: 45px;
                border-radius: 10px;
            }

            .timer-unit {
                font-size: 11px;
                margin-right: 4px;
            }

            .timer-box+.timer-unit::after {
                font-size: 18px;
                margin-left: 5px;
            }
        }

        /* Responsive cho mobile nhỏ */
        @media (max-width: 480px) {
            .promo-header-custom {
                padding: 15px;
                border-radius: 12px;
            }

            .timer-box {
                font-size: 18px;
                padding: 6px 10px;
                min-width: 38px;
                letter-spacing: 1px;
            }

            .timer-label {
                font-size: 12px;
                margin-bottom: 8px;
            }

            .timer-unit {
                font-size: 10px;
            }

            .timer-box+.timer-unit::after {
                font-size: 16px;
            }
        }

        /* Animation cho số khi gần hết hạn (dưới 10 giây) */
        .timer-box.urgent {
            animation: urgentBlink 0.5s ease-in-out infinite;
            color: #FF0000;
        }

        @keyframes urgentBlink {

            0%,
            100% {
                transform: scale(1);
                background: linear-gradient(145deg, #ffffff, #f0f0f0);
            }

            50% {
                transform: scale(1.1);
                background: linear-gradient(145deg, #ffebee, #ffcdd2);
            }
        }

        /* Demo container */
        .demo-container {
            text-align: center;
        }

        .demo-title {
            color: white;
            font-size: 24px;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .cat-header-bar {
            background-color: #d70018;
            /* Màu đỏ */
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(215, 0, 24, 0.2);
        }
        .cat-title {
            background: transparent;
            margin: 0;
            padding: 12px 25px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            position: relative;
        }

        .cat-title a {
            color: #fff;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .cat-title a:hover {
            opacity: 0.9;
        }
        .cat-price-filter {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            height: 100%;
            margin-left: auto;
            padding: 12px 20px;
            gap: 5px;
        }

        .cat-price-filter .price-label {
            font-weight: 600;
            color: #fff;
            margin-right: 8px;
            font-size: 14px;
        }

        .cat-price-filter a {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            padding: 6px 15px;
            border-radius: 4px;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .cat-price-filter a:hover {
            background: #fff;
            color: #d70018;
            border-color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        @media (max-width: 1024px) {
            .cat-price-filter a {
                padding: 5px 10px;
                font-size: 12px;
            }

            .cat-price-filter .price-label {
                font-size: 13px;
            }
        }

        @media (max-width: 768px) {
            .cat-header-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .cat-title {
                width: 100%;
                text-align: center;
                padding: 10px 15px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            }

            .cat-price-filter {
                width: 100%;
                padding: 10px 15px;
                justify-content: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .cat-price-filter .price-label {
                width: 100%;
                text-align: center;
                margin-bottom: 5px;
            }

            .cat-price-filter a {
                flex: 0 0 calc(50% - 4px);
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .cat-price-filter a {
                flex: 0 0 calc(50% - 4px);
                font-size: 11px;
                padding: 5px 8px;
            }
        }
        .product-card,
        .product-card.full-list-card {
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            /* Bắt buộc thẻ phải cao hết khung */
            justify-content: flex-start !important;
        }
        .product-name {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
            margin-bottom: auto !important;
        }
        .card-image {
            flex-shrink: 0;
        }
        .price-box,
        .price-section,
        .flash-sale-status,
        .card-footer {
            flex-shrink: 0;
            margin-top: 0 !important;
            /* Reset margin nếu có */
        }
        .product-name {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
            -webkit-line-clamp: unset !important;
            min-height: 105px !important;
            margin-bottom: 10px !important;
        }
        .card-image {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image img {
            max-height: 100%;
            width: auto;
        }
        .product-card,
        .product-card.full-list-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-footer {
            margin-top: auto;
        }
    </style>
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Hàm định dạng số 0 ở đầu (VD: 5 -> 05)
        function formatNumber(num) {
            return num < 10 ? "0" + num : num;
        }

        // Lấy phần tử Đồng hồ lớn (Header)
        const bigTimerContainer = document.getElementById('flash-sale-timer');
        let bigTimerDest = null;
        if (bigTimerContainer) {
            const endTimeStr = bigTimerContainer.getAttribute('data-endtime');
            if (endTimeStr) {
                bigTimerDest = new Date(endTimeStr.replace(' ', 'T')).getTime();
            }
        }

        // Lấy danh sách các Đồng hồ nhỏ (Sản phẩm)
        const smallTimers = document.querySelectorAll('.time-countdown');
        // Chuẩn bị mảng chứa thời gian đích của từng đồng hồ nhỏ để không phải parse lại mỗi giây
        const smallTimerDestinations = [];
        smallTimers.forEach(timer => {
            const expireStr = timer.getAttribute('data-expire');
            if (expireStr) {
                smallTimerDestinations.push({
                    element: timer,
                    dest: new Date(expireStr.replace(' ', 'T')).getTime()
                });
            }
        });

        // --- KHỞI TẠO 1 VÒNG LẶP DUY NHẤT CHO TẤT CẢ ---
        const commonInterval = setInterval(function() {
            const now = new Date().getTime();
            if (bigTimerDest) {
                const distance = bigTimerDest - now;
                if (distance < 0) {
                } else {
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    const elDays = document.getElementById("timer-d");
                    const elHours = document.getElementById("timer-h");
                    const elMins = document.getElementById("timer-m");
                    const elSecs = document.getElementById("timer-s");

                    if (elDays) elDays.innerHTML = formatNumber(days);
                    if (elHours) elHours.innerHTML = formatNumber(hours);
                    if (elMins) elMins.innerHTML = formatNumber(minutes);
                    if (elSecs) elSecs.innerHTML = formatNumber(seconds);
                }
            }
            // 2. XỬ LÝ ĐỒNG HỒ NHỎ 
            if (smallTimerDestinations.length > 0) {
                smallTimerDestinations.forEach(item => {
                    const diff = item.dest - now;

                    if (diff < 0) {
                        item.element.innerHTML = "00 : 00 : 00";
                    } else {
                        // Tách giống đồng hồ lớn, nhưng CHỈ LẤY GIỜ:PHÚT:GIÂY
                        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 *
                            60));
                        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                        item.element.innerHTML =
                            `${formatNumber(hours)} : ${formatNumber(minutes)} : ${formatNumber(seconds)}`;
                    }
                });
            }
        }, 1000); // Chạy mỗi 1 giây
    });
</script>
