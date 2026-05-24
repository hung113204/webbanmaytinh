@extends('admin.layouts.main')
@section('title', 'Cấu hình ' . $campaign->name)

@section('content')
    <style>
        .flashsale-show-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            background: #f8fafc;
        }

        .flashsale-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .header-left {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .campaign-icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fbbf24;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .header-info {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .campaign-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin: 0;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .campaign-time {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .time-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .time-badge.start {
            color: #d1fae5;
        }

        .time-badge.end {
            color: #fecaca;
        }

        .btn-back-custom {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-back-custom:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .alert-custom {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            animation: slideIn 0.4s ease;
        }

        .alert-custom.success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-custom.error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .flashsale-content-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 2rem;
        }

        /* ===== SECTION CARD ===== */
        .section-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .card-header-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-bottom: 2px solid #cbd5e1;
        }

        .card-header-custom.with-count {
            justify-content: space-between;
        }

        .card-header-custom i {
            font-size: 1.25rem;
            color: #3b82f6;
        }

        .card-header-custom h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .product-count {
            padding: 0.375rem 0.875rem;
            background: #3b82f6;
            color: white;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        /* ===== FORM ===== */
        .add-product-form {
            padding: 1.5rem;
        }

        .form-group-custom {
            margin-bottom: 1.5rem;
        }

        .form-group-custom label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-group-custom label i {
            color: #64748b;
            font-size: 0.875rem;
        }

        .required {
            color: #ef4444;
        }

        .form-control-custom {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-with-suffix {
            position: relative;
        }

        .input-with-suffix .suffix {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-weight: 600;
            pointer-events: none;
        }

        .input-with-suffix input {
            padding-right: 2.5rem;
        }

        .help-text {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            margin-top: 0.375rem;
            font-size: 0.8rem;
            color: #64748b;
        }

        .help-text.error {
            color: #ef4444;
        }

        .discount-preview {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0.75rem;
            padding: 0.75rem 1rem;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #065f46;
            border: 1px solid #bbf7d0;
        }

        .discount-amount {
            color: #10b981;
            font-weight: 800;
        }

        .discount-percent {
            color: #059669;
            font-weight: 800;
        }

        /* Checkbox custom */
        .checkbox-group {
            margin-bottom: 1.25rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.75rem 1rem;
            background: #f8fafc;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .checkbox-label:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .checkbox-label input[type="checkbox"] {
            display: none;
        }

        .checkbox-custom {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 4px;
            position: relative;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .checkbox-label input:checked+.checkbox-custom {
            background: #3b82f6;
            border-color: #3b82f6;
        }

        .checkbox-label input:checked+.checkbox-custom::after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.75rem;
        }

        .checkbox-text {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
        }

        /* Submit button */
        .btn-submit-custom {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-submit-custom:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-submit-custom:active {
            transform: translateY(0);
        }

        /* ===== QUICK STATS ===== */
        .quick-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-radius: 12px;
            border: 1px solid #bfdbfe;
        }

        .stat-item i {
            font-size: 1.75rem;
            color: #3b82f6;
        }

        .stat-content {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e40af;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .products-table-wrapper {
            overflow-x: auto;
        }

        .products-table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .products-table-custom thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
        }

        .products-table-custom th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .products-table-custom tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .products-table-custom tbody tr:hover {
            background: #f8fafc;
        }

        .products-table-custom td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
        }

        .row-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .product-info-cell {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .product-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            flex-shrink: 0;
        }

        .product-thumb-placeholder {
            width: 56px;
            height: 56px;
            background: #f1f5f9;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
    </style>

    <div class="flashsale-show-container">
        <div class="flashsale-header">
            <div class="header-left">
                <div class="campaign-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="header-info">
                    {{-- SỬA: Dùng $campaign->name thay vì ten_khuyen_mai --}}
                    <h1 class="campaign-title">{{ $campaign->name }}</h1>
                    <div class="campaign-time">
                        <span class="time-badge start">
                            <i class="far fa-calendar-check"></i>
                            {{-- SỬA: Dùng start_time --}}
                            Bắt đầu: {{ date('H:i d/m/Y', strtotime($campaign->start_time)) }}
                        </span>
                        <span class="time-badge end">
                            <i class="far fa-calendar-times"></i>
                            {{-- SỬA: Dùng end_time --}}
                            Kết thúc: {{ date('H:i d/m/Y', strtotime($campaign->end_time)) }}
                        </span>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.flashsale.index') }}" class="btn-back-custom">
                <i class="fas fa-arrow-left"></i>
                <span>Quay lại</span>
            </a>
        </div>
        @if (session('success'))
            <div class="alert alert-success mb-4" style="border-radius: 8px;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-4" style="border-radius: 8px;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
        <div class="flashsale-content-grid">

            {{-- ===== BÊN TRÁI: FORM THÊM SẢN PHẨM ===== --}}
            <div class="add-product-section">
                <div class="section-card">
                    <div class="card-header-custom">
                        <i class="fas fa-plus-circle"></i>
                        <h3>Thêm sản phẩm mới</h3>
                    </div>

                    <form action="{{ route('admin.flashsale.add_product', $campaign->id) }}" method="POST"
                        class="add-product-form" novalidate>
                        @csrf

                        {{-- Chọn sản phẩm --}}
                        <div class="form-group-custom">
                            <label>
                                <i class="fas fa-box"></i> Chọn sản phẩm <span class="text-red-500">*</span>
                            </label>
                            {{-- SỬA: name="product_id" để khớp với Controller --}}
                            <select name="product_id" class="form-control-custom select2" required>
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}" data-original="{{ $prod->gia_ban }}"
                                        data-promotion="{{ $prod->gia_khuyen_mai }}">
                                        {{ $prod->ten_san_pham }} - Giá gốc: {{ number_format($prod->gia_ban) }}đ
                                    </option>
                                @endforeach
                            </select>
                            @if ($products->isEmpty())
                                <small class="help-text error">
                                    <i class="fas fa-info-circle"></i> Không còn sản phẩm để thêm
                                </small>
                            @endif
                        </div>

                        {{-- Giá Flash Sale --}}
                        <div class="form-group-custom">
                            <label>
                                <i class="fas fa-tags"></i> Giá Flash Sale (Tự động) <span class="text-red-500">*</span>
                            </label>
                            <div class="input-with-suffix">
                                <input type="number" name="flash_sale_price" class="form-control-custom"
                                    placeholder="Tự động lấy giá KM..." id="flashSaleInput" readonly
                                    style="background-color: #e2e8f0; cursor: not-allowed;">
                                <span class="suffix">đ</span>
                            </div>
                            {{-- Thông báo trạng thái giá --}}
                            <div id="priceStatus" class="help-text" style="margin-top: 5px;">
                                <i class="fas fa-info-circle"></i> Vui lòng chọn sản phẩm.
                            </div>
                        </div>

                        {{-- Số lượng giới hạn --}}
                        <div class="form-group-custom">
                            <label>
                                <i class="fas fa-warehouse"></i> Số lượng bán <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity_limit" class="form-control-custom" value="10" required
                                min="1">
                        </div>
                        {{-- Vị trí hiển thị --}}
                        <div class="form-group-custom">
                            <label><i class="fas fa-sort-numeric-down"></i> Vị trí hiển thị</label>
                            {{-- SỬA: name="position" --}}
                            <input type="number" name="position" class="form-control-custom" placeholder="1, 2, 3..."
                                min="1">
                        </div>

                        <button type="submit" class="btn-submit-custom">
                            <i class="fas fa-save"></i> <span>Thêm sản phẩm</span>
                        </button>
                    </form>
                </div>

                {{-- Thống kê nhanh --}}
                <div class="quick-stats">
                    <div class="stat-item">
                        <i class="fas fa-boxes"></i>
                        <div class="stat-content">
                            <span class="stat-value">{{ $campaign->items->count() }}</span>
                            <span class="stat-label">Sản phẩm</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-shopping-cart"></i>
                        <div class="stat-content">
                            <span class="stat-value">{{ $campaign->items->sum('sold_count') }}</span>
                            <span class="stat-label">Đã bán</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== BÊN PHẢI: DANH SÁCH SẢN PHẨM ===== --}}
            <div class="products-list-section">
                <div class="section-card">
                    <div class="card-header-custom with-count">
                        <div class="header-title flex items-center gap-2">
                            <i class="fas fa-list-ul"></i>
                            <h3>Sản phẩm trong Flash Sale</h3>
                        </div>
                        <span class="product-count">{{ $campaign->items->count() }} sản phẩm</span>
                    </div>

                    <div class="products-table-wrapper">
                        @if ($campaign->items->count() > 0)
                            <table class="products-table-custom">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="40%">Sản phẩm</th>
                                        <th width="15%">Giá gốc</th>
                                        <th width="15%">Giá sale</th>
                                        <th width="15%">Tiến độ</th>
                                        <th width="10%" class="text-center">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- SỬA: Loop qua items --}}
                                    @foreach ($campaign->items as $index => $item)
                                        <tr class="product-row">
                                            <td class="text-center">
                                                <span class="row-number">{{ $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <div class="product-info-cell">
                                                    @php
                                                        $imgFileName =
                                                            $item->product->anh_dai_dien ?? $item->product->image;

                                                        // Kiểm tra xem file có tồn tại trong storage không (Optional)
                                                        // Hoặc đơn giản là nối chuỗi đường dẫn
                                                        if ($imgFileName && str_contains($imgFileName, 'http')) {
                                                            $imgUrl = $imgFileName; // Nếu là link ảnh online
                                                        } elseif ($imgFileName) {
                                                            $imgUrl = asset('storage/' . $imgFileName); // Nếu là ảnh upload trong host
                                                        } else {
                                                            $imgUrl = 'https://placehold.co/100x100?text=No+Image'; // Ảnh mặc định khi không có hình
                                                        }
                                                    @endphp

                                                    <img src="{{ $imgUrl }}" alt="Product" class="product-thumb"
                                                        style="object-fit: cover;"> {{-- Thêm object-fit để ảnh ko bị méo --}}

                                                    <div class="product-details">
                                                        <span class="product-name">
                                                            {{ $item->product->ten_san_pham ?? ($item->product->name ?? 'Sản phẩm đã xóa') }}
                                                        </span>
                                                        <div class="mt-2">
                                                            <form
                                                                action="{{ route('admin.flashsale.update_order', $item->id) }}"
                                                                method="POST" class="flex items-center gap-2">
                                                                @csrf
                                                                <label
                                                                    style="font-size: 12px; font-weight: 600; color: #64748b;">Vị
                                                                    trí:</label>
                                                                <div style="display: flex; gap: 5px;">
                                                                    <input type="number" name="position"
                                                                        value="{{ $item->position }}"
                                                                        style="width: 60px; padding: 4px; border: 1px solid #cbd5e1; border-radius: 6px; text-align: center;"
                                                                        min="0">
                                                                    <button type="submit"
                                                                        style="background: #3b82f6; color: white; border: none; padding: 4px 8px; border-radius: 6px; cursor: pointer;"
                                                                        title="Lưu vị trí">
                                                                        <i class="fas fa-save"></i>
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="price-original">

                                                    {{ number_format($item->original_price) }}đ
                                                </span>
                                            </td>
                                            <td>
                                                <div class="price-sale-cell">

                                                    <span class="price-sale">
                                                        {{ number_format($item->flash_sale_price) }}đ
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="progress-cell">
                                                    <div class="progress-numbers">
                                                        @php
                                                            $stockRemaining = $item->quantity_limit - $item->sold_count;
                                                            $percentSold =
                                                                $item->quantity_limit > 0
                                                                    ? ($item->sold_count / $item->quantity_limit) * 100
                                                                    : 0;
                                                        @endphp

                                                        {{-- Hiển thị số còn lại / Tổng số --}}
                                                        <span class="sold" style="color: #ef4444; font-weight: 800;">
                                                            {{ max($stockRemaining, 0) }}
                                                        </span>
                                                        <span class="separator">/</span>
                                                        <span class="total">{{ $item->quantity_limit }}</span>
                                                    </div>

                                                    <div class="progress-bar-wrapper">
                                                        <div class="progress-bar-bg">
                                                            {{-- Thanh này sẽ chạy từ 0% đến 100% dựa trên số lượng ĐÃ BÁN --}}
                                                            <div class="progress-bar-fill {{ $percentSold >= 100 ? 'full' : ($percentSold >= 80 ? 'nearly-full' : '') }}"
                                                                style="width: {{ min($percentSold, 100) }}%">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small style="font-size: 10px; color: #64748b;">(Đã bán:
                                                        {{ $item->sold_count }})</small>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('admin.flashsale.delete_item', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Xóa sản phẩm này khỏi Flash Sale?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-delete-custom" title="Xóa">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="empty-state" style="padding: 40px; text-align: center; color: #9ca3af;">
                                <div class="empty-icon" style="font-size: 40px; margin-bottom: 15px;">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h3 style="font-weight: 600;">Chưa có sản phẩm nào</h3>
                                <p>Hãy thêm sản phẩm vào Flash Sale bằng form bên trái</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- JavaScript --}}
    {{-- PHẦN FORM NHẬP (Cập nhật lại ô input giá) 
    <div class="form-group-custom">
        <label>
            <i class="fas fa-tags"></i> Giá Flash Sale <span class="text-red-500">*</span>
        </label>
        <div class="input-with-suffix">
            <input type="number" name="flash_sale_price" class="form-control-custom"
                placeholder="Nhập giá bán trong đợt sale..." id="flashSaleInput" required>
            <span class="suffix">đ</span>
        </div>
        <div id="priceStatus" class="help-text" style="margin-top: 5px;">
            <i class="fas fa-info-circle"></i> Vui lòng chọn sản phẩm.
        </div>
    </div> --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectProduct = document.querySelector('select[name="product_id"]');
                const priceInput = document.getElementById('flashSaleInput');
                const statusDiv = document.getElementById('priceStatus');
                const submitBtn = document.querySelector('.btn-submit-custom');

                // Biến lưu giá gốc để hiển thị
                let currentOriginalPrice = 0;

                // KHI CHỌN SẢN PHẨM
                if (selectProduct) {
                    selectProduct.addEventListener('change', function() {
                        const option = selectProduct.options[selectProduct.selectedIndex];
                        if (!selectProduct.value) {
                            currentOriginalPrice = 0;
                            priceInput.value = '';
                            updateStatus('default', 'Vui lòng chọn sản phẩm.');
                            submitBtn.disabled = true;
                            return;
                        }

                        // Lấy dữ liệu từ thẻ option
                        currentOriginalPrice = parseFloat(option.getAttribute('data-original')) || 0;
                        const promotionPrice = parseFloat(option.getAttribute('data-promotion')) || 0;
                        if (promotionPrice > 0 && promotionPrice < currentOriginalPrice) {
                            // CÓ GIÁ KM -> Dùng giá KM
                            priceInput.value = promotionPrice;
                            const percent = Math.round(((currentOriginalPrice - promotionPrice) /
                                currentOriginalPrice) * 100);
                            updateStatus('success',
                                `Đã lấy giá khuyến mãi: ${formatCurrency(promotionPrice)} (-${percent}%)`);
                            submitBtn.disabled = false; // MỞ nút Submit
                        } else {
                            // KHÔNG CÓ GIÁ KM -> Dùng giá gốc
                            priceInput.value = currentOriginalPrice;
                            updateStatus('info',
                                `Sản phẩm chưa có giá KM, sử dụng giá gốc: ${formatCurrency(currentOriginalPrice)}`
                            );
                            submitBtn.disabled = false; // Vẫn MỞ nút Submit
                        }
                    });
                }

                // Hàm hiển thị thông báo đẹp
                function updateStatus(type, msg) {
                    statusDiv.innerHTML = msg;
                    statusDiv.className = 'help-text';

                    if (type === 'error') {
                        statusDiv.style.color = '#ef4444';
                        statusDiv.innerHTML = `<i class="fas fa-times-circle"></i> ${msg}`;
                    } else if (type === 'success') {
                        statusDiv.style.color = '#059669'; // Xanh lá
                        statusDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${msg}`;
                    } else if (type === 'info') {
                        statusDiv.style.color = '#3b82f6'; // Xanh dương
                        statusDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${msg}`;
                    } else {
                        statusDiv.style.color = '#64748b'; // Xám
                        statusDiv.innerHTML = `<i class="fas fa-info-circle"></i> ${msg}`;
                    }
                }

                // Format tiền tệ VNĐ
                function formatCurrency(number) {
                    return new Intl.NumberFormat('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).format(number);
                }
            });
        </script>
    @endpush
@endsection
