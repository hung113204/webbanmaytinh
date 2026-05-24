@extends('client.layouts.member')

@section('title', 'Đơn hàng của tôi')
@section('breadcrumb-name', 'Đơn hàng của tôi')

@section('member-content')
    {{-- Header riêng của trang Order --}}
    <div class="content-header">
        <div class="header-icon"><i class="ri-shopping-bag-3-line"></i></div>
        <div>
            <h2>Đơn hàng của tôi</h2>
            <p>Quản lý và theo dõi đơn hàng</p>
        </div>
    </div>

    {{-- Thống kê --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_orders'] ?? 0 }}</div>
            <div class="stat-label">Tổng đơn</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['processing'] ?? 0 }}</div>
            <div class="stat-label">Đang xử lý</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['completed'] ?? 0 }}</div>
            <div class="stat-label">Hoàn thành</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ number_format($stats['total_spent'] ?? 0) }}</div>
            <div class="stat-label">Tổng giá trị (VNĐ)</div>
        </div>
    </div>

    <form action="{{ route('client.orders.index') }}" method="GET" class="search-box">
    
    {{-- Mẹo: Thêm input ẩn để giữ lại trạng thái tab hiện tại khi tìm kiếm --}}
    @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif

    <i class="ri-search-line"></i>
    <input type="text" 
           name="search" 
           placeholder="Tìm theo mã đơn hàng hoặc tên sản phẩm..." 
           value="{{ request('search') }}">
</form>

    {{-- Bộ lọc Tabs --}}
    <div class="filter-tabs">
        <a href="{{ route('client.orders.index', ['status' => 'all']) }}"
            class="filter-tab {{ request('status', 'all') == 'all' ? 'active' : '' }}">
            <i class="ri-list-check"></i> Tất cả
            <span class="badge">{{ $tabCounts['all'] ?? 0 }}</span>
        </a>
        <a href="{{ route('client.orders.index', ['status' => 'pending']) }}"
            class="filter-tab {{ request('status') == 'pending' ? 'active' : '' }}">
            <i class="ri-time-line"></i> Chờ xác nhận
            <span class="badge">{{ $tabCounts['pending'] ?? 0 }}</span>
        </a>
        {{-- ... (Các tabs khác giữ nguyên) ... --}}
        <a href="{{ route('client.orders.index', ['status' => 'confirmed']) }}"
            class="filter-tab {{ request('status') == 'confirmed' ? 'active' : '' }}"><i class="ri-inbox-line"></i> Chờ lấy
            hàng <span class="badge">{{ $tabCounts['confirmed'] ?? 0 }}</span></a>
        <a href="{{ route('client.orders.index', ['status' => 'shipping']) }}"
            class="filter-tab {{ request('status') == 'shipping' ? 'active' : '' }}"><i class="ri-truck-line"></i> Đang
            giao <span class="badge">{{ $tabCounts['shipping'] ?? 0 }}</span></a>
        <a href="{{ route('client.orders.index', ['status' => 'delivered']) }}"
            class="filter-tab {{ request('status') == 'delivered' ? 'active' : '' }}"><i
                class="ri-checkbox-circle-line"></i> Hoàn thành <span
                class="badge">{{ $tabCounts['delivered'] ?? 0 }}</span></a>
        <a href="{{ route('client.orders.index', ['status' => 'cancelled']) }}"
            class="filter-tab {{ request('status') == 'cancelled' ? 'active' : '' }}"><i class="ri-close-circle-line"></i>
            Đã hủy <span class="badge">{{ $tabCounts['cancelled'] ?? 0 }}</span></a>
    </div>

    {{-- Danh sách đơn hàng (ID để Ajax hoạt động) --}}
    <div id="order-content">
        @if (isset($orders) && count($orders) > 0)
            <div class="order-list">
                @foreach ($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id">#DH{{ $order->id }}</span>
                            <div class="order-status">
                                {{-- So sánh với SỐ thay vì chữ --}}
                                @if ($order->trang_thai == 1)
                                    <span class="status-pending">Chờ xác nhận</span>
                                @elseif($order->trang_thai == 2)
                                    <span class="status-confirmed">Đã xác nhận</span>
                                @elseif($order->trang_thai == 3)
                                    <span class="status-shipping">Đang giao</span>
                                @elseif($order->trang_thai == 4)
                                    <span class="status-delivered">Hoàn thành</span>
                                @elseif($order->trang_thai == 5)
                                    <span class="status-cancelled">Đã hủy</span>
                                @endif
                            </div>
                        </div>
                        <div class="order-body">
                            <p class="mb-1 text-muted small">Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p class="mb-2"><strong>Tổng tiền:</strong> <span
                                    class="text-danger fw-bold">{{ number_format($order->tong_tien) }} đ</span></p>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('client.orders.show', $order->id) }}"
                                    class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pagination-wrapper">{{ $orders->links() }}</div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="ri-shopping-bag-line"></i></div>
                <h3>Không tìm thấy đơn hàng</h3>
                <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                <a href="{{ route('client.home') }}" class="btn-primary-custom">
                    <i class="ri-shopping-cart-line"></i> Bắt đầu mua sắm
                </a>
            </div>
        @endif
    </div>
@endsection

{{-- Script JS riêng cho trang Order (Giữ nguyên) --}}
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function fetchOrderData(url) {
                const contentDiv = document.getElementById('order-content');
                if (!contentDiv) return;
                contentDiv.style.opacity = '0.5';
                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContentElement = doc.getElementById('order-content');
                        if (newContentElement) contentDiv.innerHTML = newContentElement.innerHTML;
                        contentDiv.style.opacity = '1';
                        window.history.pushState(null, '', url);
                    })
                    .catch(error => {
                        console.error('Lỗi tải trang:', error);
                        window.location.href = url;
                    });
            }
            document.addEventListener('click', function(e) {
                const paginationLink = e.target.closest('.pagination-wrapper a') || e.target.closest(
                    '.pagination a');
                if (paginationLink) {
                    e.preventDefault();
                    const url = paginationLink.getAttribute('href');
                    if (url) {
                        fetchOrderData(url);
                        document.querySelector('.dashboard-layout').scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
            const filterTabs = document.querySelectorAll('.filter-tab');
            filterTabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    filterTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const url = this.getAttribute('href');
                    if (url) fetchOrderData(url);
                });
            });
            window.addEventListener('popstate', function() {
                fetchOrderData(window.location.href);
            });
        });
    </script>
@endpush
