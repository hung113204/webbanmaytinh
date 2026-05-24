@extends('admin.layouts.main')
@section('title', 'Danh sách hóa đơn')
@section('content')

    {{-- PHẦN 1: HEADER & FORM TÌM KIẾM (Giống trang User) --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Danh sách đơn hàng</h2>
        {{-- Nếu muốn có nút thêm đơn hàng thì để ở đây, ko thì để trống --}}
    </div>

    <form action="{{ route('admin.orders.index') }}" method="GET">
        <div class="filters">
            {{-- Lọc theo Trạng thái --}}
            <select name="status" onchange="this.form.submit()">
                <option value="">-- Trạng thái --</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Đang giao</option>
                <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Đã giao thành công</option>
                <option value="5" {{ request('status') == '5' ? 'selected' : '' }}>Đã hủy</option>
            </select>

            {{-- Tìm từ khóa --}}
            <div class="d-flex">
                <input type="text" name="keyword" placeholder="Mã đơn, Tên khách, SP..."
                    value="{{ request('keyword') }}">

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            {{-- Nút Xóa lọc --}}
            @if (request('keyword') || request('status') !== null)
                <a href="{{ route('admin.orders.index') }}" class="btn btn-danger" title="Hủy lọc">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </form>

    @if (request('keyword') || request('status') !== null)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-sm font-medium text-blue-800">Đang lọc:</span>
                    
                    {{-- Hiển thị từ khóa --}}
                    @if (request('keyword'))
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                            Từ khóa: "{{ request('keyword') }}"
                        </span>
                    @endif

                    {{-- Hiển thị trạng thái --}}
                    @if (request('status') !== null)
                        @php
                            $statusLabels = [
                                1 => 'Chờ xác nhận',
                                2 => 'Đã xác nhận',
                                3 => 'Đang giao',
                                4 => 'Đã giao thành công',
                                5 => 'Đã hủy',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                            Trạng thái: {{ $statusLabels[request('status')] ?? 'Không xác định' }}
                        </span>
                    @endif
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                    <i class="fas fa-times"></i> Xóa bộ lọc
                </a>
            </div>
        </div>
    @endif

    {{-- PHẦN 2: BẢNG DỮ LIỆU (Giữ nguyên logic cũ của bạn) --}}
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Số ĐT</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="order-code">{{ $order->ma_don_hang }}</td>
                        <td>
                            <div class="customer-info">
                                <span class="name">{{ $order->user->name ?? $order->ten_nguoi_nhan }}</span> 
                                {{-- Đã sửa lấy name từ user hoặc tên người nhận --}}
                                <span class="user-id">User ID: {{ $order->id_nguoi_dung }}</span>
                            </div>
                        </td>
                        <td>{{ $order->so_dien_thoai_nguoi_nhan }}</td>
                        <td>
                            <div class="product-summary">
                                @if ($order->details->count() > 0)
                                    <span
                                        class="main-product">{{ $order->details->first()->product->ten_san_pham ?? 'Sản phẩm đã xóa' }}</span>
                                    @if ($order->details->count() > 1)
                                        <br><span class="other-products">(và {{ $order->details->count() - 1 }} sản phẩm
                                            khác)</span>
                                    @endif
                                @else
                                    <span class="no-product">Không có sản phẩm</span>
                                @endif
                            </div>
                        </td>
                        <td class="order-total">{{ number_format($order->tong_tien) }} ₫</td>
                        <td class="order-date">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @php
                                $statusClass = 'status-pending';
                                $statusText = 'Chờ xác nhận';
                                if ($order->trang_thai == 2) {
                                    $statusClass = 'status-confirmed';
                                    $statusText = 'Đã xác nhận';
                                } elseif ($order->trang_thai == 3) {
                                    $statusClass = 'status-shipping';
                                    $statusText = 'Đang giao';
                                } elseif ($order->trang_thai == 4) {
                                    $statusClass = 'status-delivered';
                                    $statusText = 'Đã giao';
                                } elseif ($order->trang_thai == 5) {
                                    $statusClass = 'status-cancelled';
                                    $statusText = 'Đã hủy';
                                }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.detail', $order->id) }}" class="btn-detail">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="orders-empty">
                            <i class="fas fa-inbox"></i>
                            <div>Chưa có đơn hàng nào!</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PHẦN 3: PHÂN TRANG (Pagination) --}}
    @if (isset($orders))
        <div class="mt-4" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
            {{-- Nút Trước --}}
            @if ($orders->onFirstPage())
                <span
                    style="padding: 8px 16px; background: #e5e7eb; color: #9ca3af; border-radius: 6px; cursor: not-allowed;">
                    ← Trước
                </span>
            @else
                <a href="{{ $orders->previousPageUrl() }}"
                    style="padding: 8px 16px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; transition: all 0.3s;"
                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                    ← Trước
                </a>
            @endif

            {{-- Các số trang --}}
            @for ($i = 1; $i <= $orders->lastPage(); $i++)
                @if ($i == $orders->currentPage())
                    <span
                        style="padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; font-weight: bold;">
                        {{ $i }}
                    </span>
                @else
                    <a href="{{ $orders->url($i) }}"
                        style="padding: 8px 12px; background: white; color: #333; border: 1px solid #ddd; border-radius: 6px; text-decoration: none;"
                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='white'">
                        {{ $i }}
                    </a>
                @endif
            @endfor

            {{-- Nút Sau --}}
            @if ($orders->hasMorePages())
                <a href="{{ $orders->nextPageUrl() }}"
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

        {{-- Hiển thị thông tin số lượng --}}
        <div style="text-align: center; margin-top: 10px; color: #6b7280; font-size: 14px;">
            Hiển thị {{ $orders->firstItem() }} - {{ $orders->lastItem() }} trong tổng số
            <span class="font-bold">{{ $orders->total() }}</span>
            đơn hàng
        </div>
    @endif
@endsection