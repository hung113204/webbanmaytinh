<header class="header">
    <div class="header-left">

        <button id="menuBtn"
            style="

              background: none;

              border: none;

              font-size: 1.5em;

              cursor: pointer;

              color: #64748b;

            ">

            <i class="fas fa-bars"></i>

        </button>

    </div>

    <div class="header-right">
        <div class="btn-icon">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">3</span>
        </div>
        <div class="btn-icon">
            <i class="fas fa-envelope"></i>
        </div>

        <div class="user-profile dropdown">
            <div class="user-avatar">
                {{-- Gọi guard('admin') để lấy đúng User đăng nhập Backend --}}
                {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="user-info">
                <span class="name">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
                <span class="role">Quản trị viên</span>
            </div>
            <i class="fas fa-chevron-down arrow-icon"></i>

            <div class="dropdown-content">
                <div class="dropdown-header">
                    Xin chào, {{ Auth::guard('admin')->user()->name ?? 'Admin' }}!
                </div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user-circle"></i> Hồ sơ cá nhân
                </a>
                <div class="dropdown-divider"></div>

                {{-- Nút đăng xuất --}}
                <a href="javascript:void(0)" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </div>
        </div>
    </div>

        {{-- Form đăng xuất nên đặt ID riêng biệt để không trùng với trang chủ --}}
        <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
</header>
