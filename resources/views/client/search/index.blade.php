@extends('client.layouts.master')

@section('title', 'Tìm kiếm: ' . $keyword)

@section('contents')
    {{-- Giữ lại CSS cho bộ lọc (Filter) nếu bạn chưa có global, 
         nhưng ĐÃ XÓA CSS phần Sort và Product Grid theo yêu cầu --}}
    <style>
        /* =========================================
           1. CSS TỪ CATEGORY.BLADE.PHP (CHUẨN)
           ========================================= */
        
        /* KHUNG CHỨA TOÀN BỘ THANH LỌC */
        .filter-toolbar {
            background-color: #ffffff;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: center;
            border: 1px solid #f0f0f0;
            margin-bottom: 20px;
            position: relative;
            z-index: 10;
        }

        /* CÁC MỤC LỌC */
        .filter-item {
            position: relative;
        }

        /* NÚT BẤM TRÊN THANH LỌC */
        .filter-toggle {
            color: #0d6efd;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 15px;
            transition: all 0.2s ease;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .filter-toggle:hover {
            color: #0a58ca;
            background-color: #f0f7ff;
            transform: translateY(-1px);
        }

        /* Khi đang active (đang chọn) - Thêm class này thủ công trong logic */
        .filter-toggle.active-filter {
            color: #dc3545; /* Màu đỏ */
            background-color: #fff5f5;
        }

        .filter-toggle i {
            font-size: 12px;
            transition: transform 0.2s;
        }

        /* MENU XỔ XUỐNG (Dropdown) */
        .filter-item .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            margin-top: 15px !important;
            padding: 10px;
            min-width: 200px;
            z-index: 1000;
            background-color: #fff;

            /* ẨN MENU MẶC ĐỊNH */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;

            /* Đảm bảo hiển thị đúng vị trí */
            position: absolute;
            top: 100%;
            left: 0;
            display: block; /* Bootstrap default is none, we handle visiblity */
        }

        /* HIỂN THỊ MENU KHI HOVER */
        .filter-item:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            display: block !important;
        }

        /* Hiệu ứng xoay mũi tên khi hover */
        .filter-item:hover .filter-toggle i {
            transform: rotate(180deg);
        }

        /* Mũi tên nhỏ trỏ lên (Trang trí) */
        .filter-item .dropdown-menu::before {
            content: "";
            position: absolute;
            top: -6px;
            left: 20px;
            width: 12px;
            height: 12px;
            background: #fff;
            transform: rotate(45deg);
            box-shadow: -2px -2px 5px rgba(0, 0, 0, 0.05);
            z-index: -1;
        }

        /* MỤC CON TRONG MENU */
        .filter-item .dropdown-item {
            font-size: 14px;
            padding: 10px 15px;
            border-radius: 6px;
            color: #333;
            font-weight: 500;
            transition: all 0.2s;
            display: block;
            text-decoration: none;
        }

        .filter-item .dropdown-item:hover,
        .filter-item .dropdown-item.active {
            background-color: #f0f7ff;
            color: #0d6efd;
            transform: translateX(3px);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .filter-toolbar {
                gap: 15px;
                padding: 12px 15px;
                overflow-x: auto; /* Cho phép cuộn ngang trên mobile */
                flex-wrap: nowrap;
            }

            .filter-item .dropdown-menu {
                min-width: 180px;
            }
        }

        /* =========================================
           2. CSS RIÊNG CỦA TRANG TÌM KIẾM (GIỮ LẠI)
           ========================================= */

        /* Highlight Text (Từ khóa tìm kiếm) */
        .highlight-text {
            background-color: #fff3cd;
            color: #856404;
            font-weight: bold;
            padding: 0 2px;
            border-radius: 2px;
        }

        /* Checkbox filter styles */
        .filter-checkbox {
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            font-size: 15px;
        }
        .filter-checkbox:hover {
            background-color: #f0f7ff;
            color: #0d6efd;
        }
        .filter-checkbox.active {
            background-color: #198754; /* Màu xanh success */
            color: #fff;
        }

        /* Pagination Modern Styles (Giữ lại từ file index cũ vì đẹp hơn default) */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 50px;
            margin-bottom: 30px;
            padding: 0;
            list-style: none;
        }
        .pagination .page-item { margin: 0; }
        .pagination .page-link {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 45px;
            height: 45px;
            padding: 0 15px;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            color: #555;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.25s ease-in-out;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }
        .pagination .page-link:hover {
            z-index: 2;
            color: #0d6efd;
            background-color: #ffffff;
            border-color: #0d6efd;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.15);
        }
        .pagination .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
        .pagination .page-item.disabled .page-link {
            color: #ccc;
            pointer-events: none;
            background-color: #f9f9f9;
            border-color: #eee;
        }
    </style>

    {{-- Breadcrumb --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a>
                <span class="sep">/</span>
                <span class="current">Tìm kiếm: "{{ $keyword }}"</span>
            </div>
        </div>
    </div>

    {{-- THANH BỘ LỌC (FILTER) --}}
    <div class="container my-3">
        <div class="filter-toolbar">
            {{-- 1. Danh mục --}}
            <div class="filter-item dropdown">
                <span class="filter-toggle {{ request('category') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    Danh mục <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    @foreach ($filterCategories as $cat)
                        <li>
                            <a class="dropdown-item {{ request('category') == $cat->slug ? 'active' : '' }}"
                                href="{{ request()->fullUrlWithQuery(['category' => $cat->slug, 'page' => null]) }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                    @if (request('category'))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger"
                                href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">Bỏ lọc</a>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- 2. Thương hiệu --}}
            <div class="filter-item dropdown">
                <span class="filter-toggle {{ request('brand') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    Thương hiệu <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    @foreach ($brands as $brand)
                        <li>
                            {{-- THAY ĐỔI Ở ĐÂY: Hiển thị thêm số lượng --}}
                            <a class="dropdown-item {{ request('brand') == $brand->slug ? 'active' : '' }}"
                                href="{{ request()->fullUrlWithQuery(['brand' => $brand->slug, 'page' => null]) }}">
                                {{ $brand->name }} ({{ $brand->products_count }})
                            </a>
                        </li>
                    @endforeach

                    @if (request('brand'))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger"
                                href="{{ request()->fullUrlWithQuery(['brand' => null, 'page' => null]) }}">Bỏ lọc</a></li>
                    @endif
                </ul>
            </div>

            {{-- 3. Giá --}}
            <div class="filter-item dropdown">
                <span class="filter-toggle {{ request('price') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    Giá <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    @php
                        $prices = [
                            'duoi-5-trieu' => 'Dưới 5 triệu',
                            '5-10-trieu' => '5 - 10 triệu',
                            '10-15-trieu' => '10 - 15 triệu',
                            '15-20-trieu' => '15 - 20 triệu',
                            'tren-20-trieu' => 'Trên 20 triệu',
                        ];
                    @endphp
                    @foreach ($prices as $key => $label)
                        <li>
                            <a class="dropdown-item {{ request('price') == $key ? 'active' : '' }}"
                                href="{{ request()->fullUrlWithQuery(['price' => $key, 'page' => null]) }}">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                    @if (request('price'))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger"
                                href="{{ request()->fullUrlWithQuery(['price' => null, 'page' => null]) }}">Bỏ lọc</a></li>
                    @endif
                </ul>
            </div>

            {{-- 4. CPU --}}
            <div class="filter-item dropdown">
                <span class="filter-toggle {{ request('cpu') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    CPU <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    @foreach (['i3', 'i5', 'i7', 'i9', 'ryzen'] as $cpu)
                        <li>
                            <a class="dropdown-item {{ request('cpu') == $cpu ? 'active' : '' }}"
                                href="{{ request()->fullUrlWithQuery(['cpu' => $cpu, 'page' => null]) }}">
                                {{ ucfirst($cpu) }}
                            </a>
                        </li>
                    @endforeach
                    @if (request('cpu'))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger"
                                href="{{ request()->fullUrlWithQuery(['cpu' => null, 'page' => null]) }}">Bỏ lọc</a></li>
                    @endif
                </ul>
            </div>

            {{-- 5. RAM --}}
            <div class="filter-item dropdown">
                <span class="filter-toggle {{ request('ram') ? 'active' : '' }}" data-bs-toggle="dropdown">
                    RAM <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    @foreach (['4gb', '8gb', '16gb', '32gb'] as $ram)
                        <li>
                            <a class="dropdown-item {{ request('ram') == $ram ? 'active' : '' }}"
                                href="{{ request()->fullUrlWithQuery(['ram' => $ram, 'page' => null]) }}">
                                {{ strtoupper($ram) }}
                            </a>
                        </li>
                    @endforeach
                    @if (request('ram'))
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger"
                                href="{{ request()->fullUrlWithQuery(['ram' => null, 'page' => null]) }}">Bỏ lọc</a></li>
                    @endif
                </ul>
            </div>

            {{-- 6. Checkbox Còn hàng --}}
            <div class="filter-item">
                <a href="{{ request()->fullUrlWithQuery(['in_stock' => request('in_stock') == 'true' ? null : 'true', 'page' => null]) }}"
                    class="filter-checkbox {{ request('in_stock') == 'true' ? 'active' : '' }}">
                    <i class="ri-checkbox-circle-line me-1"></i> Còn hàng
                </a>
            </div>

            {{-- Nút Xóa bộ lọc --}}
            @if (request()->hasAny(['category', 'brand', 'price', 'cpu', 'ram', 'in_stock']))
                <div class="filter-item">
                    <a href="?keyword={{ $keyword }}" class="btn btn-sm btn-danger text-white">
                        <i class="ri-close-line"></i> Xóa bộ lọc
                    </a>
                </div>
            @endif
        </div>

        {{-- Tags đang lọc --}}
        @if (request()->hasAny(['brand', 'price', 'cpu', 'ram', 'in_stock', 'category']))
            <div class="filter-badges">
                @if (request('category'))
                    <div class="filter-badge">
                        Danh mục:
                        {{ $filterCategories->firstWhere('slug', request('category'))->name ?? request('category') }}
                        <span class="remove-filter" onclick="removeFilter('category')">×</span>
                    </div>
                @endif
                {{-- ... Các badge khác giữ nguyên như cũ ... --}}
                @if (request('brand'))
                    <div class="filter-badge">Hãng:
                        {{ $brands->firstWhere('slug', request('brand'))->name ?? request('brand') }} <span
                            class="remove-filter" onclick="removeFilter('brand')">×</span></div>
                @endif
                @if (request('price'))
                    <div class="filter-badge">Giá: {{ $prices[request('price')] ?? request('price') }} <span
                            class="remove-filter" onclick="removeFilter('price')">×</span></div>
                @endif
                @if (request('cpu'))
                    <div class="filter-badge">CPU: {{ ucfirst(request('cpu')) }} <span class="remove-filter"
                            onclick="removeFilter('cpu')">×</span></div>
                @endif
                @if (request('ram'))
                    <div class="filter-badge">RAM: {{ strtoupper(request('ram')) }} <span class="remove-filter"
                            onclick="removeFilter('ram')">×</span></div>
                @endif
                @if (request('in_stock'))
                    <div class="filter-badge">Còn hàng <span class="remove-filter"
                            onclick="removeFilter('in_stock')">×</span></div>
                @endif
            </div>
        @endif
    </div>

    {{-- KHU VỰC SẢN PHẨM --}}
    <section id="product-full">
        <div class="conmymenu"> {{-- Container của bạn --}}

            {{-- HEADER SẮP XẾP (Cấu trúc y hệt mẫu bạn đưa, nhưng dùng thẻ a để chạy chức năng) --}}
            <div class="sort-header">
                <h3>Sắp xếp theo</h3>
                <div class="sort-buttons">
                    {{-- 1. Phổ biến (Liên quan) --}}
                    <a href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}"
                        class="sort-btn {{ !request('sort') || request('sort') == 'relevance' ? 'active' : '' }}">
                        <i class="ri-fire-fill"></i> Phổ biến
                    </a>

                    {{-- 2. Mới nhất (Thay thế cho Khuyến mãi HOT nếu muốn, hoặc map tương ứng) --}}
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest', 'page' => null]) }}"
                        class="sort-btn {{ request('sort') == 'newest' ? 'active' : '' }}">
                        <i class="ri-time-line"></i> Mới nhất
                    </a>

                    {{-- 3. Giá Thấp - Cao --}}
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc', 'page' => null]) }}"
                        class="sort-btn {{ request('sort') == 'price_asc' ? 'active' : '' }}">
                        <i class="ri-arrow-down-s-fill"></i> Giá Thấp - Cao
                    </a>

                    {{-- 4. Giá Cao - Thấp --}}
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc', 'page' => null]) }}"
                        class="sort-btn {{ request('sort') == 'price_desc' ? 'active' : '' }}">
                        <i class="ri-arrow-up-s-fill"></i> Giá Cao - Thấp
                    </a>
                </div>
            </div>

            {{-- LƯỚI SẢN PHẨM (Logic mới) --}}
            <div class="full-product-grid-new">
                @if ($products->count() > 0)
                    @foreach ($products as $product)
                        @php
                            // 1. Tính toán % giảm giá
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

                            // 2. Tính giá sinh viên giả lập
                            $priceStudent =
                                ($product->gia_khuyen_mai > 0 ? $product->gia_khuyen_mai : $product->gia_ban) - 500000;

                            // 3. Highlight từ khóa trong tên
                            $highlightedName = $product->ten_san_pham;
                            if (!empty($keyword)) {
                                $highlightedName = preg_replace(
                                    '/(' . preg_quote($keyword, '/') . ')/iu',
                                    '<span class="highlight-text">$1</span>',
                                    $product->ten_san_pham,
                                );
                            }
                        @endphp

                        <div class="product-card full-list-card">

                            {{-- Badge Sale --}}
                            @if ($percent > 0)
                                <span class="badge-sale">Giảm {{ $percent }}%</span>
                            @endif
                            <span class="badge-installment">Trả góp 0%</span>

                            {{-- Ảnh --}}
                            <div class="card-image">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    <img src="{{ $product->anh_dai_dien ? asset('storage/' . $product->anh_dai_dien) : asset('frontend/images/no-image.jpg') }}"
                                        alt="{{ $product->ten_san_pham }}">
                                </a>
                            </div>

                            {{-- Tên (Có Highlight) --}}
                            <div class="product-name">
                                <a href="{{ route('client.product.detail', $product->slug) }}"
                                    title="{{ $product->ten_san_pham }}">
                                    {!! $highlightedName !!}
                                </a>
                            </div>

                            {{-- Giá --}}
                            <div class="price-section">
                                @if ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban)
                                    <span
                                        class="current-price">{{ number_format($product->gia_khuyen_mai, 0, ',', '.') }}đ</span>
                                    <span class="old-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ</span>
                                @else
                                    <span
                                        class="current-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ</span>
                                @endif
                            </div>

                            {{-- Thông tin phụ (Student, Coupon) --}}
                            <div class="info-text">
                                <p class="student-discount">
                                    Giảm S-Student {{ number_format(500000, 0, ',', '.') }}đ
                                </p>
                                <p class="coupon-price">
                                    Giảm thêm 10% cho Phụ kiện, Tặng Balo CPS...
                                </p>
                            </div>

                            {{-- Footer Card --}}
                            <div class="card-footer">
                                <div class="rating"><i class="fa-solid fa-star"></i> 5</div>
                                <div class="like-btn"><i class="ri-heart-line"></i> Yêu thích</div>
                            </div>

                        </div>
                    @endforeach
                @else
                    {{-- Không có kết quả --}}
                    <div class="col-12 text-center py-5" style="grid-column: 1 / -1;">
                        <img src="https://deo.shopeemobile.com/shopee/shopee-pcmall-live-sg/assets/a60759ad1dabe909c46a817ecbf71878.png"
                            width="120" alt="Not found" class="mb-3">
                        <h5 class="text-muted">Không tìm thấy sản phẩm nào cho từ khóa
                            "<strong>{{ $keyword }}</strong>"</h5>
                        <a href="{{ route('client.home') }}" class="btn btn-primary mt-2 px-4">Xem tất cả sản phẩm</a>
                    </div>
                @endif
            </div>

            {{-- Phân trang --}}
            @if ($products->count() > 0)
                <div class="d-flex justify-content-center mt-5">
                    @if ($products->hasPages())
                        {{-- Trường hợp 1: Có nhiều hơn 1 trang -> Dùng link mặc định của Laravel --}}
                        {{ $products->appends(request()->except('page'))->links() }}
                    @else
                        {{-- Trường hợp 2: Chỉ có 1 trang -> Tự vẽ HTML giả lập trang số 1 --}}
                        <nav>
                            <ul class="pagination">
                                {{-- Nút Previous (Vô hiệu hóa) --}}
                                <li class="page-item disabled" aria-disabled="true" aria-label="Previous">
                                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                </li>

                                {{-- Trang 1 (Active) --}}
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">1</span>
                                </li>

                                {{-- Nút Next (Vô hiệu hóa) --}}
                                <li class="page-item disabled" aria-disabled="true" aria-label="Next">
                                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                </li>
                            </ul>
                        </nav>
                    @endif
                </div>
            @endif

        </div>
    </section>

    <script>
        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
@endsection
