@extends('client.layouts.master')

@section('title', $product->ten_san_pham)

@section('contents')
    {{-- 1. BREADCRUMB --}}
    <div class="breadcrumb-section">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a></li>

                @if ($product->category)
                    {{-- 1. Kiểm tra Danh mục Ông --}}
                    @if ($product->category->parent && $product->category->parent->parent)
                        <li>
                            <a href="{{ route('client.category', $product->category->parent->parent->slug) }}">
                                {{ $product->category->parent->parent->name }}
                            </a>
                        </li>
                    @endif
                    @if ($product->category->parent)
                        <li>
                            <a href="{{ route('client.category', $product->category->parent->slug) }}">
                                {{ $product->category->parent->name }}
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('client.category', $product->category->slug) }}">
                            {{ $product->category->name }}
                        </a>
                    </li>
                @endif
                <li>
                    <span title="{{ $product->ten_san_pham }}" style="color: #666;">
                        {{ Str::limit($product->ten_san_pham, 50, '...') }}
                    </span>
                </li>
            </ul>
        </div>
    </div>
    <div class="container">
        <div class="product-detail-wrapper">
            <div class="pd-info-container">
                <div class="pd-col-left">
                    <div class="pd-big-image" id="bigImageBox">
                        <div class="zoom-badge">
                            <i class="fas fa-search-plus"></i> Zoom
                        </div>
                        <a href="javascript:void(0)">
                            <img src="{{ asset('storage/' . $product->anh_dai_dien) }}" alt="{{ $product->ten_san_pham }}"
                                id="mainImage">
                        </a>
                        <div id="zoomLens" class="zoom-lens"></div>
                        <div class="zoom-window" id="zoomWindow">
                            <img src="{{ asset('storage/' . $product->anh_dai_dien) }}" id="zoomWindowImage">
                        </div>
                    </div>
                    <div class="thumbnail-wrapper">
                        {{-- Kiểm tra: Nếu có ảnh phụ thì mới hiện nút TRÁI --}}
                        @if ($product->productImages && $product->productImages->count() > 0)
                            <button id="thumb-scroll-left" class="thumb-nav-btn">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        @endif

                        <div class="thumbnail-list" id="thumbnail-container">
                            {{-- Ảnh đại diện chính (Luôn hiện) --}}
                            @if ($product->productImages)
                                @foreach ($product->productImages as $img)
                                    <div class="thumbnail">
                                        <img src="{{ asset('storage/' . $img->duong_dan_anh) }}" alt="Gallery Image">
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        {{-- Kiểm tra: Nếu có ảnh phụ thì mới hiện nút PHẢI --}}
                        @if ($product->productImages && $product->productImages->count() > 0)
                            <button id="thumb-scroll-right" class="thumb-nav-btn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="pd-col-right">
                    <h1 class="pd-title">{{ $product->ten_san_pham }}</h1>
                    <div class="pd-meta">
                        <span><strong>SKU:</strong> {{ $product->ma_sku }}</span>
                        <span><i class="fas fa-eye"></i> Lượt xem: {{ $product->luot_xem ?? rand(100, 5000) }}</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-start">
                        <div class="pd-info-left">
                            <div class="pd-condition-section">
                                <div class="pd-condition-title">Tình trạng</div>
                                <div class="pd-condition-badges">
                                    @if ($product->san_pham_moi == 1)
                                        <span class="condition-badge new">New 100%</span>
                                    @else
                                        <span class="condition-badge likenew"
                                            style="background: #fff3cd; color: #856404; border: 1px solid #ffeeba;">
                                            Like New
                                        </span>
                                    @endif
                                    @if ($product->so_luong > 0)
                                        <span class="condition-badge stock"><i class="fas fa-check-circle"></i> Sẵn
                                            hàng</span>
                                    @else
                                        <span class="condition-badge stock" style="background: #ffebee; color: #d32f2f;">
                                            <i class="fas fa-times-circle"></i> Tạm hết hàng
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="pd-price-deal-container">
                                <div class="pd-price-info">
                                    {{-- BƯỚC 1: Kiểm tra xem có Flash Sale đang chạy cho SP này không --}}
                                    @php
                                        $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $product->id)
                                            ->whereHas('campaign', function ($query) {
                                                $query
                                                    ->where('status', 'active')
                                                    ->where('start_time', '<=', \Carbon\Carbon::now())
                                                    ->where('end_time', '>=', \Carbon\Carbon::now());
                                            })
                                            ->first();
                                    @endphp
                                    {{-- TRƯỜNG HỢP 1: CÓ FLASH SALE VÀ PHẢI CÒN SUẤT --}}
                                    @if ($flashSaleItem && $flashSaleItem->sold_count < $flashSaleItem->quantity_limit)
                                        <div class="pd-current-price"
                                            style="color: #ff0000; display:flex; align-items:center; gap:10px;">
                                            {{-- Lấy giá KM của sản phẩm --}}
                                            {{ number_format($product->gia_khuyen_mai > 0 ? $product->gia_khuyen_mai : $product->gia_ban, 0, ',', '.') }}đ

                                            <span
                                                style="font-size: 14px; background: yellow; color: red; padding: 2px 8px; border-radius: 4px; border: 1px solid red;">
                                                <i class="fas fa-bolt"></i> Flash Sale
                                            </span>
                                        </div>
                                        <div class="pd-original-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ
                                        </div>

                                        @php
                                            $currentPrice =
                                                $product->gia_khuyen_mai > 0
                                                    ? $product->gia_khuyen_mai
                                                    : $product->gia_ban;
                                            $percent = 0;
                                            if ($product->gia_ban > $currentPrice) {
                                                $percent = round(
                                                    (($product->gia_ban - $currentPrice) / $product->gia_ban) * 100,
                                                );
                                            }
                                        @endphp
                                        <div class="pd-savings">
                                            Giảm sốc: <strong>{{ $percent }}%</strong>
                                        </div>

                                        {{-- TRƯỜNG HỢP 2: KHÔNG CÓ FLASH SALE HOẶC ĐÃ HẾT SUẤT -> CHẠY KHUYẾN MÃI THƯỜNG --}}
                                    @elseif ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban)
                                        <div class="pd-current-price">
                                            {{ number_format($product->gia_khuyen_mai, 0, ',', '.') }}đ
                                        </div>
                                        <div class="pd-original-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ
                                        </div>
                                        <div class="pd-savings">Tiết kiệm:
                                            <strong>{{ number_format($product->gia_ban - $product->gia_khuyen_mai, 0, ',', '.') }}đ
                                                ({{ round((($product->gia_ban - $product->gia_khuyen_mai) / $product->gia_ban) * 100) }}%)</strong>
                                        </div>
                                    @else
                                        <div class="pd-current-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ
                                        </div>
                                    @endif

                                    <div class="pd-warranty-info">
                                        <i class="fas fa-shield-alt"></i> Bảo hành:
                                        {{ $product->bao_hanh ?? '12 tháng chính hãng' }}
                                    </div>
                                </div>
                            </div>

                            @if ($product->specification)
                                <div class="pd-config-section">
                                    <div class="pd-config-title">Cấu hình đang xem</div>
                                    <div class="config-option active">
                                        <div class="config-spec">
                                            {{ Str::limit($product->specification->cpu, 25) }},
                                            {{ Str::limit($product->specification->ram, 10) }},
                                            {{ Str::limit($product->specification->o_cung, 10) }}
                                        </div>
                                        <div class="config-price">
                                            {{ number_format($product->gia_khuyen_mai > 0 ? $product->gia_khuyen_mai : $product->gia_ban, 0, ',', '.') }}đ
                                        </div>
                                    </div>
                                    @if (isset($relatedProducts) && $relatedProducts->count() > 0)
                                        @foreach ($relatedProducts->take(3) as $rel)
                                            <a href="{{ route('client.product.detail', $rel->slug) }}"
                                                class="config-option"
                                                style="text-decoration: none; color: inherit; display: flex;">
                                                <div class="config-spec">
                                                    {{ Str::limit($rel->ten_san_pham, 30) }}
                                                </div>
                                                <div class="config-price" style="font-size: 14px; font-weight: normal;">
                                                    {{ number_format($rel->gia_khuyen_mai > 0 ? $rel->gia_khuyen_mai : $rel->gia_ban, 0, ',', '.') }}đ
                                                </div>
                                            </a>
                                        @endforeach
                                    @endif

                                    {{-- <span class="view-more">Xem thêm ↓</span> --}}
                                </div>
                            @endif

                            <div class="pd-action-buttons">
                                @if ($product->so_luong > 0)
                                    @if (Auth::check())
                                        <form action="{{ route('client.cart.add', $product->id) }}" method="POST"
                                            style="width: 100%;">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            @if (isset($flashSaleItem) && $flashSaleItem && $flashSaleItem->sold_count < $flashSaleItem->quantity_limit)
                                                <input type="hidden" name="is_flash_sale" value="1">
                                                <div
                                                    style="color: #d70018; font-weight: bold; margin-bottom: 5px; font-size: 13px;">
                                                    <i class="fas fa-bolt"></i> Đang áp dụng giá Flash Sale
                                                </div>
                                            @else
                                                {{-- Nếu hết suất Sale thì hiện thông báo nhỏ cho khách biết --}}
                                                @if (isset($flashSaleItem) && $flashSaleItem)
                                                    <div
                                                        style="color: #666; font-style: italic; margin-bottom: 5px; font-size: 13px;">
                                                        (Đã hết suất khuyến mãi, bán giá niêm yết)
                                                    </div>
                                                @endif
                                            @endif

                                            <button type="submit" class="btn btn-buy" style="width: 100%;">
                                                MUA NGAY
                                                <span class="btn-buy-sub">Giao tận nơi hoặc nhận ở cửa hàng</span>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-buy" onclick="requireLogin()">
                                            MUA NGAY
                                            <span class="btn-buy-sub">Giao tận nơi hoặc nhận ở cửa hàng</span>
                                        </button>
                                    @endif
                                @else
                                    {{-- CHỈ ĐÓNG BĂNG KHI HẾT SẠCH HÀNG TRONG KHO --}}
                                    <button class="btn btn-buy" disabled
                                        style="background: #ccc; cursor: not-allowed; border-color: #ccc;">
                                        TẠM HẾT HÀNG
                                        <span class="btn-buy-sub">Vui lòng quay lại sau</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="pd-info-right">
                            <div class="pd-store-section">
                                <div class="pd-store-title">
                                    <i class="fas fa-store"></i> Hệ thống cửa hàng
                                </div>
                                <div class="pd-store-list">
                                    <div class="pd-store-item">
                                        <div class="pd-store-name">
                                            <i class="fas fa-map-marker-alt"></i> Cơ sở Thái Hà
                                        </div>
                                        <div class="pd-store-address">Số 18, ngõ 121, Thái Hà, Đống Đa, Hà Nội</div>
                                        <button class="pd-store-btn">Xem bản đồ</button>
                                    </div>
                                    <div class="pd-store-item">
                                        <div class="pd-store-name">
                                            <i class="fas fa-map-marker-alt"></i> Cơ sở Hà Đông
                                        </div>
                                        <div class="pd-store-address">Số 56 Trần Phú, Hà Đông, Hà Nội</div>
                                        <button class="pd-store-btn">Xem bản đồ</button>
                                    </div>
                                </div>
                            </div>

                            @if ($product->qua_tang)
                                <div class="pd-gifts-section">
                                    <div class="pd-gifts-title">
                                        <i class="fas fa-gift"></i> QUÀ TẶNG/KHUYẾN MÃI
                                    </div>
                                    @php
                                        // Tách chuỗi quà tặng thành mảng dựa trên dấu xuống dòng
                                        $gifts = explode("\n", $product->qua_tang);
                                    @endphp
                                    @foreach ($gifts as $gift)
                                        @if (trim($gift) != '')
                                            <div class="gift-item">
                                                <span>{!! trim($gift) !!}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            <div class="pd-key-points">
                                <div class="pd-key-points-title">
                                    <i class="fas fa-star"></i> YÊN TÂM MUA SẮM TẠI LAPTOP AZ
                                </div>
                                <div class="key-point">
                                    <i class="fas fa-star"></i>
                                    <span>Chất lượng sản phẩm là hàng đầu</span>
                                </div>
                                <div class="key-point">
                                    <i class="fas fa-star"></i>
                                    <span>Dùng test máy 15 ngày đầu lỗi 1 đổi 1</span>
                                </div>
                                <div class="key-point">
                                    <i class="fas fa-star"></i>
                                    <span>Hỗ trợ và hậu mãi sau bán hàng tốt nhất</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="product-description-section">
                <div class="tab-container">
                    <input type="radio" name="product-tab" id="tab1" checked>
                    <input type="radio" name="product-tab" id="tab2">
                    <div class="tab-labels">
                        <label for="tab1">Đặc điểm nổi bật</label>
                        <label for="tab2">Thông số kỹ thuật</label>
                    </div>
                    <div class="contents">
                        <div class="tab-contents" id="contents1">
                            <div class="content-desc">
                                {!! $product->tinh_nang ?? $product->mo_ta !!}
                            </div>
                        </div>
                        <div class="tab-contents" id="contents2">
                            @if ($product->specification)
                                <div class="specs-header-title">
                                    Thông số kỹ thuật {{ $product->ten_san_pham }}
                                </div>

                                <table class="specs-table">
                                    <tbody>
                                        {{-- CPU --}}
                                        @if (!empty($product->specification->cpu))
                                            <tr>
                                                <td>CPU</td>
                                                <td>{{ $product->specification->cpu }}</td>
                                            </tr>
                                        @endif

                                        {{-- RAM --}}
                                        @if (!empty($product->specification->ram))
                                            <tr>
                                                <td>RAM</td>
                                                <td>{{ $product->specification->ram }}</td>
                                            </tr>
                                        @endif

                                        {{-- Ổ CỨNG --}}
                                        @if (!empty($product->specification->o_cung))
                                            <tr>
                                                <td>Ổ cứng</td>
                                                <td>{{ $product->specification->o_cung }}</td>
                                            </tr>
                                        @endif

                                        {{-- CARD ĐỒ HỌA --}}
                                        @if (!empty($product->specification->card_do_hoa))
                                            <tr>
                                                <td>Card VGA</td>
                                                <td>{{ $product->specification->card_do_hoa }}</td>
                                            </tr>
                                        @endif

                                        {{-- MÀN HÌNH --}}
                                        @if (!empty($product->specification->man_hinh))
                                            <tr>
                                                <td>Màn hình</td>
                                                <td>{{ $product->specification->man_hinh }}</td>
                                            </tr>
                                        @endif

                                        {{-- WEBCAM (Chỉ hiện nếu DB có cột 'webcam' và có dữ liệu) --}}
                                        @if (!empty($product->specification->webcam))
                                            <tr>
                                                <td>Webcam</td>
                                                <td>{{ $product->specification->webcam }}</td>
                                            </tr>
                                        @endif

                                        {{-- CỔNG KẾT NỐI --}}
                                        @if (!empty($product->specification->cong_ket_noi))
                                            <tr>
                                                <td>Cổng kết nối</td>
                                                <td>{!! nl2br(e($product->specification->cong_ket_noi)) !!}</td>
                                            </tr>
                                        @endif

                                        {{-- TRỌNG LƯỢNG --}}
                                        @if (!empty($product->specification->trong_luong))
                                            <tr>
                                                <td>Trọng lượng</td>
                                                <td>{{ $product->specification->trong_luong }}</td>
                                            </tr>
                                        @endif

                                        {{-- PIN --}}
                                        @if (!empty($product->specification->pin))
                                            <tr>
                                                <td>Pin</td>
                                                <td>{{ $product->specification->pin }}</td>
                                            </tr>
                                        @endif

                                        {{-- HỆ ĐIỀU HÀNH --}}
                                        @if (!empty($product->specification->he_dieu_hanh))
                                            <tr>
                                                <td>Hệ điều hành</td>
                                                <td>{{ $product->specification->he_dieu_hanh }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            @else
                                <p>Đang cập nhật thông số kỹ thuật...</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @if (isset($relatedProducts) && $relatedProducts->count() > 0)
                <div class="product-compatible carousel-section">
                    <div class="group-title">
                        <i class="fas fa-thumbs-up"></i> Có thể bạn sẽ thích
                    </div>

                    <div class="carousel-wrapper" id="relatedCarousel">
                        <button class="carousel-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
                        <div class="carousel-viewport">
                            <div class="carousel-track">
                                @foreach ($relatedProducts as $item)
                                    @php
                                        $currentPrice =
                                            $item->gia_khuyen_mai > 0 ? $item->gia_khuyen_mai : $item->gia_ban;
                                        $percent =
                                            $item->gia_ban > $currentPrice
                                                ? round((($item->gia_ban - $currentPrice) / $item->gia_ban) * 100)
                                                : 0;
                                    @endphp
                                    <div class="carousel-item">
                                        <div class="product-card full-list-card">
                                            @if ($percent > 0)
                                                <span class="badge-sale">Giảm {{ $percent }}%</span>
                                            @endif
                                            <span class="badge-installment">Trả góp 0%</span>
                                            <div class="card-image">
                                                <a href="{{ route('client.product.detail', $item->slug) }}">
                                                    <img src="{{ asset('storage/' . $item->anh_dai_dien) }}"
                                                        alt="{{ $item->ten_san_pham }}">
                                                </a>
                                            </div>
                                            <div class="product-name">
                                                <a href="{{ route('client.product.detail', $item->slug) }}"
                                                    title="{{ $item->ten_san_pham }}">
                                                    {{ $item->ten_san_pham }}
                                                </a>
                                            </div>

                                            <div class="price-section">
                                                <span
                                                    class="current-price">{{ number_format($currentPrice, 0, ',', '.') }}đ</span>
                                                @if ($item->gia_ban > $currentPrice)
                                                    <span
                                                        class="old-price">{{ number_format($item->gia_ban, 0, ',', '.') }}đ</span>
                                                @endif
                                            </div>

                                            <div class="info-text">
                                                <p class="student-discount">Giảm thêm cho HSSV</p>
                                            </div>

                                            <div class="card-footer">
                                                <div class="rating"><i class="fa-solid fa-star"></i> 5</div>
                                                <div class="product-status">
                                                    @if ($item->san_pham_moi)
                                                        <span class="status-label label-new">New 100%</span>
                                                    @else
                                                        <span class="status-label label-used">Like New</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button class="carousel-btn next-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            @endif
            @if (isset($recentProducts) && $recentProducts->count() > 0)
                <div class="product-compatible carousel-section" style="margin-top: 20px;">
                    <div class="group-title">
                        <i class="fas fa-history"></i> Sản phẩm bạn vừa xem
                    </div>
                    <div class="carousel-wrapper" id="recentCarousel">
                        <button class="carousel-btn prev-btn"><i class="fas fa-chevron-left"></i></button>

                        <div class="carousel-viewport">
                            <div class="carousel-track">
                                @foreach ($recentProducts as $recent)
                                    @php
                                        $currentPrice =
                                            $recent->gia_khuyen_mai > 0 && $recent->gia_khuyen_mai < $recent->gia_ban
                                                ? $recent->gia_khuyen_mai
                                                : $recent->gia_ban;
                                        $percent =
                                            $recent->gia_ban > $currentPrice
                                                ? round((($recent->gia_ban - $currentPrice) / $recent->gia_ban) * 100)
                                                : 0;
                                    @endphp
                                    <div class="carousel-item">
                                        <div class="product-card full-list-card">
                                            @if ($percent > 0)
                                                <span class="badge-sale">Giảm {{ $percent }}%</span>
                                            @endif
                                            <span class="badge-installment" style="background:#666; color:#fff;">Đã
                                                xem</span>

                                            <div class="card-image">
                                                <a href="{{ route('client.product.detail', $recent->slug) }}">
                                                    <img src="{{ asset('storage/' . $recent->anh_dai_dien) }}"
                                                        alt="{{ $recent->ten_san_pham }}">
                                                </a>
                                            </div>

                                            <div class="product-name">
                                                <a href="{{ route('client.product.detail', $recent->slug) }}"
                                                    title="{{ $recent->ten_san_pham }}">
                                                    {{ $recent->ten_san_pham }}
                                                </a>
                                            </div>

                                            <div class="price-section">
                                                <span
                                                    class="current-price">{{ number_format($currentPrice, 0, ',', '.') }}đ</span>
                                                @if ($recent->gia_ban > $currentPrice)
                                                    <span
                                                        class="old-price">{{ number_format($recent->gia_ban, 0, ',', '.') }}đ</span>
                                                @endif
                                            </div>

                                            <div class="card-footer">
                                                <div class="rating"><i class="fa-solid fa-star"></i> 5</div>
                                                <div class="product-status">
                                                    @if ($recent->san_pham_moi)
                                                        <span class="status-label label-new">New 100%</span>
                                                    @else
                                                        <span class="status-label label-used">Like New</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button class="carousel-btn next-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div id="lightboxOverlay" class="lightbox-overlay">
        <button id="lightboxClose" class="lightbox-close-btn">×</button>
        <div id="lightboxCounter" class="lightbox-counter">1 / 5</div>
        <button id="lightboxPrev" class="lightbox-prev-btn"><i class="fas fa-chevron-left"></i></button>
        <img src="" alt="Hình ảnh sản phẩm" id="lightboxImage">
        <button id="lightboxNext" class="lightbox-next-btn"><i class="fas fa-chevron-right"></i></button>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{ asset('frontend/asset/js/timkiemajax.js') }}"></script>
        @include('client.product.scriptsclien.cliendetail')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Hàm khởi tạo cho từng carousel
                function initCarousel(wrapperId) {
                    const wrapper = document.getElementById(wrapperId);
                    if (!wrapper) return;
                    const track = wrapper.querySelector('.carousel-track');
                    const prevBtn = wrapper.querySelector('.prev-btn');
                    const nextBtn = wrapper.querySelector('.next-btn');
                    if (!track || !prevBtn || !nextBtn) return;
                    nextBtn.addEventListener('click', function() {
                        const item = track.querySelector('.carousel-item');
                        if (item) {
                            const scrollAmount = item.offsetWidth + 15;
                            track.scrollBy({
                                left: scrollAmount,
                                behavior: 'smooth'
                            });
                        }
                    });
                    prevBtn.addEventListener('click', function() {
                        const item = track.querySelector('.carousel-item');
                        if (item) {
                            const scrollAmount = item.offsetWidth + 15;
                            track.scrollBy({
                                left: -scrollAmount,
                                behavior: 'smooth'
                            });
                        }
                    });
                }

                // Kích hoạt cho cả 2 vùng
                initCarousel('relatedCarousel');
                initCarousel('recentCarousel');
            });
        </script>
    @endpush
    <style>
        .product-compatible {
            margin-top: 40px;
            background: #fff;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
        }

        .product-compatible .group-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f5f5f5;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
        }

        .product-compatible .group-title i {
            color: #d70018;
            font-size: 22px;
        }

        .product-holder {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 10px 5px 25px 5px;
            scroll-behavior: smooth;
            width: 100%;
            max-width: 1230px;
            overflow: hidden;
        }

        .product-holder::-webkit-scrollbar {
            height: 8px;
        }

        .product-holder::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .product-holder::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        .product-holder::-webkit-scrollbar-thumb:hover {
            background: #999;
        }

        .p-list {
            min-width: 230px;
            max-width: 230px;
        }

        .p-item {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .p-img {
            position: relative;
            padding: 15px;
            text-align: center;
            background: #fff;
            border-bottom: 1px solid #f9f9f9;
        }

        .p-img img {
            width: 100%;
            height: 160px;
            object-fit: contain;
            transition: transform 0.4s ease;
        }

        .p-item:hover .p-img img {
            transform: scale(1.08);
        }

        .p-discount {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #d70018;
            color: #fff;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 2px 5px rgba(215, 0, 24, 0.3);
        }

        .p-emtry {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .p-name {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            text-decoration: none;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;

            transition: color 0.2s;
        }

        .p-name:hover {
            color: #d70018;
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }

        .show-him {
            color: #d70018;
            font-weight: 700;
            font-size: 16px;
        }

        .main-tag {
            background: #f1f3f5 !important;
            color: #636e72 !important;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            font-weight: 700;
            border: 1px solid #e9ecef;
            letter-spacing: 0.5px;
        }

        .compatible-nav-btn {
            display: none;
        }

        .pd-big-image {
            position: relative !important;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #eee;
            z-index: 20;
            overflow: visible !important;
            cursor: crosshair;
        }

        .zoom-lens {
            position: absolute;
            border: 1px solid #d4d4d4;
            background-color: rgba(255, 255, 255, 0.4);
            width: 150px;
            height: 150px;
            display: none;
            pointer-events: none;
            z-index: 10;
        }

        /* 3. CÁI BẢNG ZOOM TO BÊN PHẢI */
        .zoom-window {
            position: absolute;
            left: 105%;
            top: 0;

            width: 500px;
            height: 450px;
            border: 1px solid #ccc;
            background: #fff;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);

            z-index: 999;
            overflow: hidden;
            display: none;
            border-radius: 8px;
        }

        .zoom-window img {
            position: absolute;
            max-width: none !important;
            border-radius: 0;
            left: 0;
            top: 0;
        }

        @media (max-width: 992px) {

            .zoom-window,
            .zoom-lens {
                display: none !important;
            }
        }

        #bigImageBox,
        .pd-big-image {
            position: relative !important;
            overflow: visible !important;
            /* Quan trọng: cho phép zoom window hiện ra ngoài */
            cursor: crosshair;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #eee;
            z-index: 1;
        }

        /* Ảnh chính */
        #mainImage,
        .pd-big-image img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            transition: opacity 0.2s ease;
        }

        /* THẤU KÍNH (Lens) - Ô vuông trong suốt theo chuột */
        #zoomLens {
            position: absolute;
            border: 2px solid rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.2);
            cursor: none;
            /* Ẩn con trỏ để không bị che */
            display: none;
            pointer-events: none;
            z-index: 5;
            backdrop-filter: blur(1px);
            /* Hiệu ứng mờ nhẹ */
        }

        /* CỬA SỔ ZOOM - Hiện bên phải ảnh */
        #zoomWindow {
            position: absolute;
            top: 0;
            left: calc(100% + 20px);
            /* Cách ảnh chính 20px */
            width: 450px;
            height: 450px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: none;
            z-index: 1000;
        }

        /* Ảnh phóng to bên trong cửa sổ */
        #zoomWindowImage {
            position: absolute;
            max-width: none !important;
            pointer-events: none;
            transform-origin: top left;
        }

        /* Badge "Di chuột để phóng to" */
        .zoom-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            z-index: 10;
            pointer-events: none;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: fadeInOut 2s ease-in-out infinite;
        }

        @keyframes fadeInOut {

            0%,
            100% {
                opacity: 0.7;
            }

            50% {
                opacity: 1;
            }
        }

        /* ========================================================= */
        /* RESPONSIVE - Điều chỉnh cho các màn hình khác nhau */
        /* ========================================================= */

        /* Màn hình nhỏ hơn 1400px: Thu nhỏ zoom window */
        @media (max-width: 1400px) {
            #zoomWindow {
                width: 350px;
                height: 350px;
                left: calc(100% + 15px);
            }
        }

        /* Màn hình nhỏ hơn 1200px: Zoom window xuống dưới */
        @media (max-width: 1200px) {
            #zoomWindow {
                top: calc(100% + 15px);
                left: 0;
                width: 100%;
                max-width: 500px;
                height: 400px;
            }
        }

        /* Tablet và Mobile: TẮT zoom */
        @media (max-width: 992px) {

            #zoomLens,
            #zoomWindow,
            .zoom-badge {
                display: none !important;
            }

            #bigImageBox,
            .pd-big-image {
                cursor: default !important;
            }
        }

        .product-holder .full-product-grid-new {
            display: flex;
            flex-wrap: nowrap;
            gap: 20px;
            width: max-content;
        }

        .carousel-section {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
            position: relative;
        }

        .carousel-wrapper {
            position: relative;
            padding: 0 5px;
        }

        .carousel-viewport {
            overflow: hidden;
            width: 100%;
        }

        .carousel-track {
            display: flex;
            gap: 15px;
            /* Khoảng cách giữa các thẻ */
            overflow-x: auto;
            scroll-behavior: smooth;
            -ms-overflow-style: none;
            scrollbar-width: none;
            padding: 5px 0 10px 0;
            /* Padding bottom để bóng đổ không bị cắt */
        }

        .carousel-track::-webkit-scrollbar {
            display: none;
        }

        /* CỐ ĐỊNH 4 SẢN PHẨM / HÀNG */
        .carousel-item {
            flex: 0 0 calc(25% - 12px);
            max-width: calc(25% - 12px);
            box-sizing: border-box;
        }

        .carousel-item .product-card {
            width: 100% !important;
            height: 100%;
            margin: 0 !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 340px;
        }

        /* NÚT ĐIỀU HƯỚNG TRÒN */
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            z-index: 5;
            /* Thấp hơn zoom (thường là 999) */
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .carousel-btn:hover {
            background: #d70018;
            color: white;
            border-color: #d70018;
        }

        .prev-btn {
            left: -20px;
        }

        .next-btn {
            right: -20px;
        }

        /* RESPONSIVE MOBILE: Hiển thị 2 sản phẩm */
        @media (max-width: 768px) {
            .carousel-btn {
                display: none;
            }

            /* Ẩn nút trên mobile */
            .carousel-item {
                flex: 0 0 calc(50% - 8px);
                /* 2 sản phẩm */
                max-width: calc(50% - 8px);
            }
        }
    </style>
@endsection
