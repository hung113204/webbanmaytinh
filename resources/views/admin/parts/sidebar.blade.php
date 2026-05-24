<div class="sidebar-header">
    <h2><i class="fas fa-laptop"></i> Laptop</h2>
</div>
<nav>
    <a href="/admin" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="/admin/categories" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
        <i class="fas fa-list-ul"></i> Danh mục
    </a>

    <a href="/admin/brands" class="nav-link {{ request()->is('admin/brands*') ? 'active' : '' }}">
        <i class="fas fa-tags"></i> Hãng
    </a>

    <a href="/admin/products" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
        <i class="fas fa-box"></i> Sản phẩm
    </a>

    <a href="/admin/users" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Người dùng
    </a>

    <a href="/admin/orders" class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
        <i class="fas fa-shopping-cart"></i> Đơn hàng
    </a>

    <a href="/admin/coupons" class="nav-link {{ request()->is('admin/coupons*') ? 'active' : '' }}">
        <i class="fas fa-percent"></i> Mã giảm giá
    </a>

    <a href="/admin/sliders" class="nav-link {{ request()->is('admin/sliders*') ? 'active' : '' }}">
        <i class="fas fa-images"></i> Slider / Banner
    </a>
    <li class="nav-item">
    <a href="{{ route('admin.danhmuctintuc.index') }}" 
       class="nav-link {{ request()->is('danh-muc*') || request()->is('admin/danh-muc*') ? 'active' : '' }}">
        {{-- Icon danh sách màu xanh dương nhạt --}}
        <i class="fas fa-list-alt nav-icon" style="color: #17a2b8;"></i>
        <p>
            Danh mục Tin tức
        </p>
    </a>
</li>
    <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->is('admin/news*') ? 'active' : '' }}">
        <i class="fas fa-newspaper"></i> Tin tức
    </a>
    <li class="nav-item">
        <a href="{{ route('admin.flashsale.index') }}"
            class="nav-link {{ request()->is('admin/flashsale*') ? 'active' : '' }}">
            <i class="fas fa-bolt nav-icon" style="color: #f59e0b;"></i>
            <p>
                Flash Sale
                <span class="right badge badge-danger">Hot</span>
            </p>
        </a>
    </li>
</nav>
