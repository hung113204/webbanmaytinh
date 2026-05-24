@extends('admin.layouts.main')

@section('title', 'Dashboard')

@section('content')
    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold">Tổng quan hệ thống</h2>
            <p style="color: #64748b; margin-top: 4px;">Chào mừng trở lại! Đây là tình hình kinh doanh tháng {{ date('m/Y') }}.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="location.reload()" class="btn btn-info btn-sm">
                <i class="fas fa-sync-alt"></i> Làm mới
            </button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-laptop"></i>
            <div class="stat-number">{{ number_format($totalProducts) }}</div>
            <p>Tổng sản phẩm</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-shopping-cart"></i>
            <div class="stat-number">{{ $todayOrders }}</div>
            <p>Đơn hàng hôm nay</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-chart-line"></i>
            <div class="stat-number text-success">{{ number_format($monthRevenue) }} ₫</div>
            <p>Doanh thu tháng {{ date('m') }}</p>
            <small style="color: #64748b; font-size: 11px;">(Chỉ tính đơn thành công)</small>
        </div>

        <div class="stat-card">
            <i class="fas fa-users"></i>
            <div class="stat-number">{{ $newCustomers }}</div>
            <p>Khách mới trong tháng</p>
        </div>
    </div>

    <div class="flex justify-between items-center mb-6 mt-8">
        <div>
            <h2 class="text-2xl font-bold">Đơn hàng mới nhất</h2>
            <p style="color: #64748b; font-size: 14px; margin-top: 4px;">5 đơn hàng vừa được tạo gần đây</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-sm">
            <span>Xem tất cả</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-100">
        <table class="table w-full">
            <thead>
                <tr class="text-left bg-gray-50 border-b border-gray-200">
                    <th class="p-4">Mã đơn</th>
                    <th class="p-4">Khách hàng</th>
                    <th class="p-4">Tổng tiền</th>
                    <th class="p-4">Trạng thái</th>
                    <th class="p-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr class="border-b hover:bg-gray-50 transition">
                        {{-- Mã đơn --}}
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div style="background: #eff6ff; padding: 8px; border-radius: 8px; display: inline-flex;">
                                    <i class="fas fa-receipt text-blue-500"></i>
                                </div>
                                <span class="font-bold text-gray-700">{{ $order->ma_don_hang }}</span>
                            </div>
                        </td>

                        {{-- Khách hàng --}}
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-purple-400 to-pink-500 flex items-center justify-center text-white font-bold text-xs">
                                    {{ strtoupper(substr($order->ten_nguoi_nhan, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-800">{{ $order->ten_nguoi_nhan }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->email_nguoi_nhan }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Tổng tiền --}}
                        <td class="p-4">
                            <span class="font-bold text-green-600">{{ number_format($order->tong_tien) }} ₫</span>
                        </td>

                        {{-- Trạng thái (Logic hiển thị giống trang danh sách) --}}
                        <td class="p-4">
                            @php
                                $statusClass = 'bg-gray-100 text-gray-600';
                                $statusText = 'Không rõ';
                                
                                if ($order->trang_thai == 1) {
                                    $statusClass = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                    $statusText = 'Chờ xác nhận';
                                } elseif ($order->trang_thai == 2) {
                                    $statusClass = 'bg-blue-100 text-blue-700 border-blue-200';
                                    $statusText = 'Đã xác nhận';
                                } elseif ($order->trang_thai == 3) {
                                    $statusClass = 'bg-purple-100 text-purple-700 border-purple-200';
                                    $statusText = 'Đang giao';
                                } elseif ($order->trang_thai == 4) {
                                    $statusClass = 'bg-green-100 text-green-700 border-green-200';
                                    $statusText = 'Thành công';
                                } elseif ($order->trang_thai == 5) {
                                    $statusClass = 'bg-red-100 text-red-700 border-red-200';
                                    $statusText = 'Đã hủy';
                                }
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </td>

                        {{-- Hành động --}}
                        <td class="p-4">
                            <a href="{{ route('admin.orders.detail', $order->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm flex items-center gap-1">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-8 text-gray-400">
                            Chưa có đơn hàng nào!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mt-10">
        {{-- Link tới trang tạo sản phẩm --}}
        <a href="{{ route('admin.products.create') }}" class="card hover:shadow-lg transition duration-300 no-underline">
            <div class="flex items-center gap-4">
                <div class="bg-blue-600 p-4 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-plus text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Thêm sản phẩm</h3>
                    <p class="text-sm text-gray-500 m-0">Tạo sản phẩm mới</p>
                </div>
            </div>
        </a>

        {{-- Link tới trang đơn hàng --}}
        <a href="{{ route('admin.orders.index') }}" class="card hover:shadow-lg transition duration-300 no-underline">
            <div class="flex items-center gap-4">
                <div class="bg-green-600 p-4 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-file-invoice text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Quản lý đơn hàng</h3>
                    <p class="text-sm text-gray-500 m-0">Xử lý đơn hàng mới</p>
                </div>
            </div>
        </a>
    </div>

    <style>
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
        }
        .stat-card i {
            font-size: 24px;
            margin-bottom: 10px;
            display: block;
            color: #3b82f6;
        }
        .stat-number {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .text-success { color: #10b981; }
        
        /* Đảm bảo style cho các class tiện ích nếu chưa có Tailwind */
        .w-8 { width: 32px; }
        .h-8 { height: 32px; }
        .bg-eff6ff { background-color: #eff6ff; }
    </style>
@endsection