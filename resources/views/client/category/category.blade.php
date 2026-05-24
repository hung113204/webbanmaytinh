@extends('client.layouts.master')

@section('title', $category->name . ' - Laptop TF')

@section('contents')
    {{-- 1. Breadcrumb --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a>
                <span class="sep">/</span>
                @if ($category->parent && $category->parent->parent)
                    <a href="{{ route('client.category', $category->parent->parent->slug) }}">
                        {{ $category->parent->parent->name }}
                    </a>
                    <span class="sep">/</span>
                @endif
                @if ($category->parent)
                    <a href="{{ route('client.category', $category->parent->slug) }}">
                        {{ $category->parent->name }}
                    </a>
                    <span class="sep">/</span>
                @endif
                <span class="current">{{ $category->name }}</span>
            </div>
        </div>
    </div>
    @if (isset($categorySliders) && $categorySliders->count() > 0)
        <section class="banner-section">
            <div class="conmymenu">
                <div class="banner-grid">
                    <div class="banner-left">
                        <div class="manual-slider-wrapper" id="category-manual-slider"
                            style="overflow: hidden; position: relative; border-radius: 10px;">

                            <div class="slides-inner">
                                @foreach ($categorySliders as $key => $slider)
                                    @php
                                        $imgSrc = asset('uploads/slider/' . $slider->image);
                                        $displayStyle = $key == 0 ? 'block' : 'none';
                                    @endphp

                                    @if ($slider->link)
                                        <a href="{{ $slider->link }}" class="manual-slide"
                                            style="display: {{ $displayStyle }}">
                                            <img src="{{ $imgSrc }}" alt="{{ $slider->name }}"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="manual-slide" style="display: {{ $displayStyle }}">
                                            <img src="{{ $imgSrc }}" alt="{{ $slider->name }}"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            {{-- TÊN CLASS:manual-dots-container --}}
                            <div class="manual-dots-container">
                                @foreach ($categorySliders as $key => $slider)
                                    <span class="manual-dot {{ $key == 0 ? 'active' : '' }}"></span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="banner-right">
                        @if (isset($bannerTop) && $bannerTop)
                            <a href="{{ $bannerTop->link ?? '#' }}" class="sub-banner">
                                <img src="{{ asset('uploads/slider/' . $bannerTop->image) }}"
                                    alt="{{ $bannerTop->name }}">
                            </a>
                        @endif
                        @if (isset($bannerBottom) && $bannerBottom)
                            <a href="{{ $bannerBottom->link ?? '#' }}" class="sub-banner">
                                <img src="{{ asset('uploads/slider/' . $bannerBottom->image) }}"
                                    alt="{{ $bannerBottom->name }}">
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </section>
    @endif
    <div class="container my-3">
        <div class="filter-toolbar">
            <div class="filter-item dropdown">
                <span class="filter-toggle" data-bs-toggle="dropdown">
                    Thương hiệu <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    {{-- Dùng fullUrlWithQuery để giữ các tham số khác khi chọn Brand --}}
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'dell']) }}">Dell</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'asus']) }}">Asus</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'hp']) }}">HP</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'lenovo']) }}">Lenovo</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'acer']) }}">Acer</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['brand' => 'msi']) }}">MSI</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['brand' => null]) }}">Bỏ
                            lọc hãng</a></li>
                </ul>
            </div>

            {{-- 2. Giá --}}
            <div class="filter-item dropdown">
                @php
                    $priceLabel = 'Giá';
                    if (request()->has('price')) {
                        switch (request()->price) {
                            case 'duoi-10-trieu':
                                $priceLabel = 'Dưới 10 triệu';
                                break;
                            case '5-10-trieu':
                                $priceLabel = '5 - 10 triệu';
                                break;
                            case '10-15-trieu':
                                $priceLabel = '10 - 15 triệu';
                                break;
                            case '15-20-trieu':
                                $priceLabel = '15 - 20 triệu';
                                break;
                            case '10-20-trieu':
                                $priceLabel = '10 - 20 triệu';
                                break;
                            case '20-30-trieu':
                                $priceLabel = '20 - 30 triệu';
                                break;
                            case '30-40-trieu':
                                $priceLabel = '30 - 40 triệu';
                                break;
                            case 'tren-20-trieu':
                                $priceLabel = 'Trên 20 triệu';
                                break;
                            case 'tren-30-trieu':
                                $priceLabel = 'Trên 30 triệu';
                                break;
                            case 'tren-40-trieu':
                                $priceLabel = 'Trên 40 triệu';
                                break;
                            case 'tren-50-trieu':
                                $priceLabel = 'Trên 50 triệu';
                                break;
                        }
                    }
                @endphp
                <span class="filter-toggle {{ request()->has('price') ? 'text-danger fw-bold' : '' }}"
                    data-bs-toggle="dropdown">
                    {{ $priceLabel }} <i class="ri-arrow-down-s-fill"></i>
                </span>

                <ul class="dropdown-menu">
                    <li><a class="dropdown-item {{ request()->price == 'duoi-10-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => 'duoi-10-trieu']) }}">Dưới 10 triệu</a></li>
                    <li><a class="dropdown-item {{ request()->price == '10-20-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => '10-20-trieu']) }}">10 - 20 triệu</a></li>
                    <li><a class="dropdown-item {{ request()->price == '20-30-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => '20-30-trieu']) }}">20 - 30 triệu</a></li>
                    <li><a class="dropdown-item {{ request()->price == 'tren-30-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => 'tren-30-trieu']) }}">Trên 30 triệu</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><span class="dropdown-item-text text-muted" style="font-size: 12px;">Chi tiết hơn:</span></li>
                    <li><a class="dropdown-item {{ request()->price == '10-15-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => '10-15-trieu']) }}">10 - 15 triệu</a></li>
                    <li><a class="dropdown-item {{ request()->price == '15-20-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => '15-20-trieu']) }}">15 - 20 triệu</a></li>
                    <li><a class="dropdown-item {{ request()->price == 'tren-20-trieu' ? 'active' : '' }}"
                            href="{{ request()->fullUrlWithQuery(['price' => 'tren-20-trieu']) }}">Trên 20 triệu</a></li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['price' => null]) }}">
                            <i class="ri-close-circle-line"></i> Bỏ lọc giá
                        </a></li>
                </ul>
            </div>
            <div class="filter-item dropdown">
                <span class="filter-toggle" data-bs-toggle="dropdown">
                    CPU <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['cpu' => 'i3']) }}">Core i3</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['cpu' => 'i5']) }}">Core i5</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['cpu' => 'i7']) }}">Core i7</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['cpu' => 'ryzen']) }}">Ryzen</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['cpu' => null]) }}">Bỏ
                            lọc CPU</a></li>
                </ul>
            </div>
            <div class="filter-item dropdown">
                <span class="filter-toggle" data-bs-toggle="dropdown">
                    RAM <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['ram' => '8gb']) }}">8 GB</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['ram' => '16gb']) }}">16 GB</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['ram' => '32gb']) }}">32 GB</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['ram' => null]) }}">Bỏ
                            lọc RAM</a></li>
                </ul>
            </div>
            {{-- Nút Reset toàn bộ lọc --}}
            @if (request()->hasAny(['brand', 'price', 'cpu', 'ram', 'ssd', 'vga', 'screen']))
                <div class="filter-item">
                    <a href="{{ route('client.category', $category->slug) }}" class="btn btn-sm btn-danger text-white">
                        <i class="ri-close-line"></i> Xóa bộ lọc
                    </a>
                </div>
            @endif
        </div>
    </div>
    <div class="container block-top-sliding-banner is-flex">

    </div>
    <section id="product-full">
        <div class="container conmymenu">

            <div class="sort-header">
                <h3>Sắp xếp theo</h3>
                <div class="sort-buttons">
                    <button class="sort-btn active"><i class="ri-fire-fill"></i> Phổ biến</button>
                    <button class="sort-btn"><i class="ri-arrow-down-s-fill"></i> Giá Thấp - Cao</button>
                    <button class="sort-btn"><i class="ri-arrow-up-s-fill"></i> Giá Cao - Thấp</button>
                </div>
            </div>

            <div class="full-product-grid-new">
                @foreach ($products as $product)
                    <div class="product-card full-list-card">
                        @if ($product->gia_khuyen_mai < $product->gia_ban && $product->gia_khuyen_mai > 0)
                            <span class="badge-sale">Giảm
                                {{ round((($product->gia_ban - $product->gia_khuyen_mai) / $product->gia_ban) * 100) }}%</span>
                        @endif
                        <span class="badge-installment">Trả góp 0%</span>

                        <div class="card-image">
                            <a href="{{ route('client.product.detail', $product->slug) }}">
                                <img src="{{ asset('storage/' . $product->anh_dai_dien) }}"
                                    alt="{{ $product->ten_san_pham }}"
                                    style="width: 100%; height: 180px; object-fit: contain;">
                            </a>
                        </div>
                        <div class="product-name">
                            <a
                                href="{{ route('client.product.detail', $product->slug) }}">{{ $product->ten_san_pham }}</a>
                        </div>
                        <div class="price-section">
                            @if ($product->gia_khuyen_mai > 0)
                                <span
                                    class="current-price">{{ number_format($product->gia_khuyen_mai, 0, ',', '.') }}đ</span>
                                <span class="old-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ</span>
                            @else
                                <span class="current-price">{{ number_format($product->gia_ban, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                        <div class="info-text">
                            <p class="student-discount">
                                Giảm S-Student {{ number_format(500000, 0, ',', '.') }}đ
                            </p>
                            <p class="coupon-price">
                                Giảm thêm 10% cho Phụ kiện, Tặng Balo CPS, Trả góp 0%...
                            </p>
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
            </div>

            {{-- Phân trang --}}
            @if ($products->count() > 0)
                <div class="d-flex justify-content-center mt-5">
                    @if ($products->hasPages())
                        {{ $products->appends(request()->except('page'))->links() }}
                    @else
                        {{-- Trường hợp 2: Chỉ có 1 trang -> Tự vẽ HTML giả lập trang số 1 --}}
                        <nav>
                            <ul class="pagination">
                                <li class="page-item disabled" aria-disabled="true" aria-label="Previous">
                                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                </li>
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">1</span>
                                </li>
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
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sliderContainer = document.getElementById('category-manual-slider');
        if (!sliderContainer) return;
        const slides = sliderContainer.querySelectorAll('.manual-slide');
        const dots = sliderContainer.querySelectorAll('.manual-dot');
        function showCategorySlide(index) {
            slides.forEach(slide => slide.style.display = 'none');
            dots.forEach(dot => dot.classList.remove('active'));

            if (slides[index]) slides[index].style.display = 'block';
            if (dots[index]) dots[index].classList.add('active');
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                showCategorySlide(index);
            });
        });
    });
</script>
