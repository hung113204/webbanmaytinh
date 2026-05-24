@extends('client.layouts.master')

@section('title', 'Laptop ' . $brand->name . ' chính hãng')

@section('contents')
    {{-- 2. BREADCRUMB --}}
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a>
                <span class="sep">/</span>
                <span class="current">Thương hiệu {{ $brand->name }}</span>
            </div>
        </div>
    </div>
    <div class="container my-3">
        <h1 class="mb-4" style="font-size: 24px; font-weight: 700; color: #333;">
            Laptop {{ $brand->name }}
            <span style="font-size: 16px; font-weight: 400; color: #777;">({{ $products->total() }} sản phẩm)</span>
        </h1>

        {{-- THANH BỘ LỌC (FILTER) --}}
        <div class="filter-toolbar">
            <div class="filter-item dropdown">
                <span class="filter-toggle" data-bs-toggle="dropdown">
                    Giá <i class="ri-arrow-down-s-fill"></i>
                </span>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['price' => 'duoi-10-trieu']) }}">Dưới
                            10 triệu</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['price' => '10-15-trieu']) }}">10 -
                            15 triệu</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['price' => '15-20-trieu']) }}">15 -
                            20 triệu</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['price' => 'tren-20-trieu']) }}">Trên
                            20 triệu</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['price' => null]) }}">Bỏ
                            lọc giá</a></li>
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
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['ram' => '16gb']) }}">16 GB</a></li>
                    <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['ram' => '32gb']) }}">32 GB</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="{{ request()->fullUrlWithQuery(['ram' => null]) }}">Bỏ
                            lọc RAM</a></li>
                </ul>
            </div>
            @if (request()->hasAny(['price', 'cpu', 'ram', 'ssd']))
                <div class="filter-item">
                    <a href="{{ route('client.brand.show', $brand->slug) }}" class="btn btn-sm btn-danger text-white">
                        <i class="ri-close-line"></i> Xóa bộ lọc
                    </a>
                </div>
            @endif
        </div>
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
                @if ($products->count() > 0)
                    @foreach ($products as $product)
                        @php
                            $flashSale = $product->flash_sale_active;
                            $label = null;

                            if ($flashSale) {
                                $priceDisplay = $flashSale->flash_sale_price;
                                $priceOriginal = $product->gia_ban;
                                $label = 'Flash Sale';
                            } elseif ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban) {
                                $priceDisplay = $product->gia_khuyen_mai;
                                $priceOriginal = $product->gia_ban;
                                $label = 'Sale';
                            } else {
                                $priceDisplay = $product->gia_ban;
                                $priceOriginal = null;
                            }
                            $percentDiscount = 0;
                            if ($priceOriginal && $priceOriginal > $priceDisplay) {
                                $percentDiscount = round((($priceOriginal - $priceDisplay) / $priceOriginal) * 100);
                            }
                        @endphp

                        <div class="product-card full-list-card" style="position: relative;">
                            @if ($label == 'Flash Sale')
                                <div
                                    style="position: absolute; top: 10px; left: 10px; background: linear-gradient(45deg, #ff0000, #ff5e00); color: white; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; z-index: 2; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                                    <i class="fas fa-bolt"></i> FLASH SALE
                                </div>
                            @elseif ($percentDiscount > 0)
                                <span class="badge-sale">Giảm {{ $percentDiscount }}%</span>
                            @endif
                            <span class="badge-installment">Trả góp 0%</span>

                            <div class="card-image">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    <img src="{{ asset('storage/' . $product->anh_dai_dien) }}"
                                        alt="{{ $product->ten_san_pham }}">
                                </a>
                            </div>

                            <div class="product-name">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    {{ $product->ten_san_pham }}
                                </a>
                            </div>

                            <div class="price-section">
                                <span class="current-price" style="color: #d70018; font-weight: bold;">
                                    {{ number_format($priceDisplay, 0, ',', '.') }}đ
                                </span>
                                @if ($priceOriginal)
                                    <span class="old-price" style="text-decoration: line-through; color: #707070;">
                                        {{ number_format($priceOriginal, 0, ',', '.') }}đ
                                    </span>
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
                @else
                    <div class="col-12 text-center py-5">
                        <div style="font-size: 50px; color: #ddd; margin-bottom: 20px;">
                            <i class="ri-inbox-archive-line"></i>
                        </div>
                        <p class="text-muted">Chưa có sản phẩm nào thuộc tiêu chí lọc này.</p>
                        <a href="{{ route('client.brand.show', $brand->slug) }}" class="btn btn-primary mt-2">Xem tất cả
                            sản phẩm {{ $brand->name }}</a>
                    </div>
                @endif
            </div>

            {{-- Phân trang --}}
            @if ($products->count() > 0)
                <div class="d-flex justify-content-center mt-5">
                    @if ($products->hasPages())
                        {{ $products->appends(request()->except('page'))->links() }}
                    @else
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
