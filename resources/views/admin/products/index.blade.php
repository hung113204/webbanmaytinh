@extends('admin.layouts.main')

@section('title', 'Quản lý sản phẩm')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách sản phẩm</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary text-lg">
            <i class="fas fa-plus"></i> Thêm sp
        </a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET">
        <div class="filters">
            {{-- tìm kiếm theo Danh mục --}}
            <select name="category_id" onchange="this.form.submit()">
                <option value="">-- Danh mục --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            {{-- tìm kiếm theo Hãng --}}
            <select name="brand_id" onchange="this.form.submit()">
                <option value="">-- Hãng --</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>

            {{-- Tìm từ khóa  --}}
            <div class="d-flex position-relative" style="flex: 1; min-width: 250px;">
                <input type="text" id="search_product" name="keyword" placeholder="Tên sản phẩm, SKU..."
                    value="{{ request('keyword') }}" autocomplete="off"
                    style="flex: 1; border-radius: 8px 0 0 8px; border-right: none;">

                <!-- Dropdown hiển thị ngay bên dưới input -->
                <div id="search_list"></div>

                <button type="submit" class="btn btn-primary" style="border-radius: 0 8px 8px 0;">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            {{-- Nút Xóa lọc --}}
            @if (request('keyword') || request('category_id') || request('brand_id'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-danger" title="Hủy lọc">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </form>
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th width="100">ẢNH</th>
                    <th>TÊN SẢN PHẨM</th>
                    <th width="130">DANH MỤC</th>
                    <th width="110">HÃNG</th>
                    <th width="150">GIÁ BÁN</th>
                    <th width="100">SỐ LƯỢNG</th>
                    <th width="120">TRẠNG THÁI</th>
                    <th width="100">THÔNG SỐ</th>
                    <th width="160">HÀNH ĐỘNG</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($products) && $products->count() > 0)
                    @foreach ($products as $product)
                        <tr id="row-{{ $product->id }}">
                            {{-- ID --}}
                            <td class="text-center">
                                <strong>{{ $product->id }}</strong>
                            </td>

                            {{-- Ảnh --}}
                            <td>
                                @php
                                    $imagePath = $product->anh_dai_dien
                                        ? asset('storage/' . $product->anh_dai_dien)
                                        : asset('backend/asset/images/no-image.jpg');
                                @endphp
                                <img src="{{ $imagePath }}" alt="{{ $product->ten_san_pham }}" loading="lazy"
                                    class="w-16 h-16 object-cover rounded border" />
                            </td>
                            {{-- Tên sản phẩm --}}
                            <td>
                                <strong class="text-blue-600" title="{{ $product->ten_san_pham }}">
                                    {{ \Illuminate\Support\Str::limit($product->ten_san_pham, 24, '...') }}
                                </strong>
                                <br>
                                <small class="text-gray-500">SKU: {{ $product->ma_sku }}</small>
                            </td>
                            {{-- Danh mục --}}
                            <td>
                                <span class="badge type-fixed">
                                    {{ $product->category->name ?? 'Không có' }}
                                </span>
                            </td>
                            {{-- Hãng --}}
                            <td>
                                <strong>{{ $product->brand->name ?? 'Không có' }}</strong>
                            </td>

                            {{-- GIÁ BÁN --}}
                            <td>
                                {{-- Kiểm tra: Có giá KM và Giá KM < Giá Gốc --}}
                                @if ($product->gia_khuyen_mai > 0 && $product->gia_khuyen_mai < $product->gia_ban)
                                    <span style="color: #dc3545; font-weight: bold; font-size: 1.0em;">
                                        {{ number_format($product->gia_khuyen_mai, 0, ',', '.') }}₫
                                    </span>
                                    <span style="text-decoration: line-through; color: #aaa; font-size: 0.84em;">
                                        {{ number_format($product->gia_ban, 0, ',', '.') }}₫
                                    </span>
                                @else
                                    <span style="color: #0d6efd; font-weight: bold;">
                                        {{ number_format($product->gia_ban, 0, ',', '.') }}₫
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($product->so_luong == 0)
                                    <span
                                        class="badge bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-bold border border-red-200">
                                        Hết hàng
                                    </span>
                                @elseif($product->so_luong < 10)
                                    <span
                                        class="badge bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold border border-yellow-200">
                                        Sắp hết: {{ $product->so_luong }}
                                    </span>
                                @else
                                    <span class="font-bold text-gray-700">
                                        {{ number_format($product->so_luong) }}
                                    </span>
                                @endif
                            </td>

                            {{-- Trạng thái --}}
                            <td class="text-center">
                                @if ($product->trang_thai)
                                    <span
                                        class="status-badge status-active text-green-600 bg-green-100 px-2 py-1 rounded text-xs font-bold">
                                        <i class="fas fa-check-circle"></i> Hiển thị
                                    </span>
                                @else
                                    <span
                                        class="status-badge status-locked text-gray-600 bg-gray-100 px-2 py-1 rounded text-xs font-bold">
                                        <i class="fas fa-eye-slash"></i> Ẩn
                                    </span>
                                @endif
                            </td>

                            {{-- Nút xem thông số --}}
                            <td class="text-center">
                                <button class="btn btn-sm btn-info" onclick="openSpecsModal('{{ $product->slug }}')">
                                    <i class="fas fa-list"></i> Xem
                                </button>
                            </td>

                            {{-- Hành động --}}
                            <td class="text-center space-x-1">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->slug) }}"
                                        class="btn btn-sm btn-info" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger btn-delete-item"
                                        data-url="{{ route('admin.products.destroy', $product->slug) }}"
                                        data-name="{{ $product->ten_san_pham }}" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" class="text-center py-6">
                            <div style="padding: 40px 0;">
                                <i class="fas fa-inbox" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 16px;"></i>
                                <p style="color: #64748b; font-size: 16px; font-weight: 600; margin: 0;">
                                    Không có sản phẩm nào
                                </p>
                                <p style="color: #94a3b8; font-size: 14px; margin-top: 8px;">
                                    Hãy thêm sản phẩm mới để bắt đầu
                                </p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if (isset($products))
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            @if ($products->onFirstPage())
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $products->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif
            @for ($i = 1; $i <= $products->lastPage(); $i++)
                @if ($i == $products->currentPage())
                    <span
                        style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $products->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor
            @if ($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    Sau →
                </a>
            @else
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    Sau →
                </span>
            @endif
        </div>

        {{-- Hiển thị thông tin --}}
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $products->firstItem() }} - {{ $products->lastItem() }} trong tổng số
            {{ $products->total() }}
            sản phẩm
        </div>
    @endif

    <div id="specsModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50 flex">
        {{-- Nội dung sẽ được Ajax đổ vào đây --}}
        <div id="modalContentArea" class="w-full max-w-4xl px-4">
            {{-- Mặc định để Loading --}}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('backend/asset/js/product_ajax.js') }}"></script>
    <script src="{{ asset('backend/asset/js/admin-custom.js') }}"></script>
    @include('admin.products.scripts.product-scripts')
@endpush
