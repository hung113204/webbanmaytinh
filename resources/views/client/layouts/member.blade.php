@extends('client.layouts.master')

@section('title', $title ?? 'Tài khoản thành viên')

@section('contents')

    <style>
        /* Copy toàn bộ CSS từ file cũ sang đây */
        .user-dashboard-container {
            max-width: 1280px;
            margin: 20px auto;
            padding: 0 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
        }

        .breadcrumb a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s;
        }

        .breadcrumb a:hover {
            color: #d70018;
        }

        .breadcrumb .sep {
            color: #ccc;
        }

        .breadcrumb .current {
            color: #333;
            font-weight: 500;
        }

        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 25px;
        }

        /* Sidebar CSS */
        .sidebar-menus {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            height: fit-content;
        }

        .user-info-header {
            padding: 25px 20px;
            background: linear-gradient(135deg, #d70018 0%, #a00012 100%);
            color: white;
            text-align: center;
        }

        .user-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: white;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            color: #d70018;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .user-info-header h4 {
            font-size: 18px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .user-info-header p {
            font-size: 13px;
            opacity: 0.9;
        }

        .menus-list {
            list-style: none;
            padding: 10px 0;
        }

        .menus-list li a,
        .menus-list li button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .menus-list li a i,
        .menus-list li button i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .menus-list li a:hover,
        .menus-list li button:hover {
            background: #f8f9fa;
            color: #d70018;
            border-left-color: #d70018;
        }

        .menus-list li a.active {
            background: #fff5f6;
            color: #d70018;
            border-left-color: #d70018;
            font-weight: 600;
        }

        /* Main Content CSS */
        .main-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }

        /* Các CSS phụ trợ khác (Stats, Filter, Search...) giữ nguyên ở đây để các trang con dùng chung */
        .content-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .header-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .content-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .content-header p {
            font-size: 14px;
            color: #64748b;
        }

        /* ... (Dán nốt phần CSS còn lại của bạn vào đây: stats-grid, filter-tabs, order-card...) ... */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e9ecef;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .stat-card:nth-child(1) .stat-number {
            color: #6366f1;
        }

        .stat-card:nth-child(2) .stat-number {
            color: #f59e0b;
        }

        .stat-card:nth-child(3) .stat-number {
            color: #10b981;
        }

        .stat-card:nth-child(4) .stat-number {
            color: #ef4444;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .filter-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            background: white;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .filter-tab:hover {
            border-color: #d70018;
            color: #d70018;
        }

        .filter-tab.active {
            background: #d70018;
            border-color: #d70018;
            color: white;
        }

        .filter-tab .badge {
            background: #e9ecef;
            color: #64748b;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 5px;
        }

        .filter-tab.active .badge {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .search-box {
            position: relative;
            margin-bottom: 25px;
        }

        .search-box input {
            width: 100%;
            padding: 14px 20px 14px 50px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #d70018;
            box-shadow: 0 0 0 4px rgba(215, 0, 24, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: #94a3b8;
        }

        .empty-state h3 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #d70018 0%, #a00012 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(215, 0, 24, 0.3);
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(215, 0, 24, 0.4);
            color: white;
        }

        .order-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 15px;
            padding: 15px;
            transition: all 0.3s;
        }

        .order-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-color: #d70018;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .order-id {
            font-weight: 700;
            color: #3b82f6;
        }

        .order-status span {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff7ed;
            color: #ea580c;
        }

        .status-confirmed {
            background: #eff6ff;
            color: #2563eb;
        }

        .status-shipping {
            background: #fdf4ff;
            color: #c026d3;
        }

        .status-delivered {
            background: #f0fdf4;
            color: #16a34a;
        }

        .status-cancelled {
            background: #fef2f2;
            color: #dc2626;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .dashboard-layout {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-tabs {
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 10px;
            }

            .filter-tab {
                flex-shrink: 0;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 20px 15px;
            }
        }
    </style>

    <div class="user-dashboard-container">
        {{-- Breadcrumb Chung --}}
        <div class="breadcrumb">
            <a href="{{ route('client.home') }}"><i class="ri-home-line"></i> Trang chủ</a>
            <span class="sep">/</span>
            {{-- Tên trang hiện tại sẽ được yield từ view con --}}
            <span class="current">@yield('breadcrumb-name', 'Tổng quan')</span>
        </div>

        <div class="dashboard-layout">
            {{-- 2. SIDEBAR CHUNG --}}
            <aside class="sidebar-menus">
                <div class="user-info-header">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'M', 0, 1)) }}</div>
                    <h4>Xin chào</h4>
                    <p>{{ Auth::user()->name ?? 'Thành viên' }}</p>
                </div>

                <ul class="menus-list">
                    <li>
                        <a href="{{ route('client.orders.index') }}"
                            class="{{ request()->routeIs('client.orders.*') ? 'active' : '' }}">
                            <i class="ri-file-list-3-line"></i>
                            <span>Đơn hàng của tôi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('client.account.index') }}"
                            class="{{ request()->routeIs('client.account.*') ? 'active' : '' }}">
                            <i class="ri-user-line"></i>
                            <span>Thông tin tài khoản</span>
                        </a>
                    </li>
                    
                    {{-- Các menu khác giữ nguyên link hoặc thêm route --}}
                    <li><a href="#"><i class="ri-map-pin-line"></i> <span>Sổ địa chỉ</span></a></li>
                    <li><a href="#"><i class="ri-shopping-cart-2-line"></i> <span>Sản phẩm mua sau</span></a></li>
                    <li><a href="#"><i class="ri-notification-line"></i> <span>Tin khuyến mại</span></a></li>
                    <li><a href="#"><i class="ri-star-line"></i> <span>Đánh giá của tôi</span></a></li>
                    <li><a href="#"><i class="ri-message-3-line"></i> <span>Bình luận của tôi</span></a></li>
                    <li><a href="#"><i class="ri-heart-line"></i> <span>Sản phẩm đã thích</span></a></li>
                    <li>
                        {{-- ĐÃ SỬA: Trỏ đến route mới và thêm class active --}}
                        <a href="{{ route('client.account.password') }}"
                            class="{{ request()->routeIs('client.account.password') ? 'active' : '' }}">
                            <i class="ri-lock-password-line"></i>
                            <span>Thay đổi mật khẩu</span>
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('client.logout') }}" method="POST">
                            @csrf
                            <button type="submit">
                                <i class="ri-logout-box-r-line"></i>
                                <span>Đăng xuất</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </aside>

            {{-- 3. NỘI DUNG CHÍNH (THAY ĐỔI THEO TRANG) --}}
            <main class="main-content">
                @yield('member-content')
            </main>
        </div>
    </div>
@endsection
