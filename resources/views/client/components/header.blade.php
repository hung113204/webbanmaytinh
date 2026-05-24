<header>
   
    @php
        $soLuongGioHang = 0;
        if(Auth::check()) {
            $cart = \App\Models\Cart::where('id_nguoi_dung', Auth::id())->first();
            if($cart) {
              $soLuongGioHang = $cart->items->count();
            }
        }
    @endphp
    

    <div class="container">
        <div class="row-flex">
            <div class="header-bar-icon">
                <i class="ri-menu-line"></i>
            </div>
            <div class="header-logo">
                <a href="{{ route('client.home') }}">
                    <img src="{{ asset('frontend/asset/images/img/logolaptoptf.png') }}" alt="Logo-thuong-hieu">
                </a>
            </div>
            <div class="header-logo-mobile">
                <img src="{{ asset('frontend/asset/images/img/logolaptoptf.png') }}" alt="logo-mobile">
            </div>
            <div class="header-search" style="position: relative;">
                <form action="{{ route('client.search') }}" method="GET">
                    <input type="text" name="keyword" id="keywords" class="input-search"
                        placeholder="Tìm kiếm sản phẩm..." autocomplete="off"
                        data-url="{{ route('ajax.search.product') }}">

                    <button type="submit"><i class="ri-search-line"></i></button>
                </form>

                <div id="search-ajax-result" class="search-ajax-result"></div>
            </div>
            <div class="header-nav">
                <nav>
                    <ul>
                        <li><a href="tel:0999999999"><i class="ri-headphone-line"></i>
                                <div class="text-box"><span>Hotline</span><span>0999 999 999</span></div>
                            </a></li>
                        <li><a href="#"><i class="ri-map-pin-line"></i>
                                <div class="text-box"><span>Hệ thống</span><span>Showroom</span></div>
                            </a></li>
                        <li><a href="#"> <i class="ri-file-list-3-line"></i>
                                <div class="text-box"><span>Tra cứu</span><span>đơn hàng</span></div>
                            </a></li>
                    
                        <li class="cart-li">
                            {{-- Đổi href="#" thành route giỏ hàng --}}
                            <a href="{{ route('client.cart.index') }}">
                                <i class="ri-shopping-cart-2-line"></i>
                                <div class="text-box"><span>Giỏ</span><span>hàng</span></div>
                                {{-- Hiển thị biến $soLuongGioHang đã tính ở trên --}}
                                <div class="cart-badge">{{ $soLuongGioHang }}</div>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="header-cart-mobile">
                <a href="{{ route('client.cart.index') }}" style="color: inherit; text-decoration: none;">
                    <i class="ri-shopping-cart-2-line"></i>
                    <span class="cart-badge-mobile">{{ $soLuongGioHang }}</span>
                </a>
            </div>
            
            @guest
    <a href="{{ route('client.login') }}" class="login-btn">
        <i class="ri-user-line"></i>
        <div class="text-box">
            <span>Đăng</span>
            <span>nhập</span>
        </div>
    </a>
@endguest

@auth
    {{-- Khi đã đăng nhập: Click vào tên sẽ chuyển sang trang Đơn hàng --}}
    <a href="{{ route('client.orders.index') }}" class="login-btn" style="text-decoration: none;">
        <i class="ri-user-fill"></i>
        <div class="text-box">
            <span style="font-size: 11px;">Xin chào,</span>
            <span style="font-weight: bold; max-width: 80px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                {{ Auth::user()->name }}
            </span>
        </div>
    </a>
@endauth
        </div>
    </div>
    <div id="toast-container" class="toast-container"></div>
</header>
<style>
/* Container chứa thông báo - Góc phải trên */

</style>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Hàm tạo Toast thông báo
    function createToast(type, title, message) {
        const container = document.getElementById('toast-container');
        
        // Map icon cho từng loại
        const icons = {
            success: 'ri-checkbox-circle-fill',
            error: 'ri-error-warning-fill',
            danger: 'ri-error-warning-fill',
            warning: 'ri-alert-fill',
            info: 'ri-information-fill'
        };

        // Tạo element
        const toast = document.createElement('div');
        toast.className = `custom-alert alert-${type}`;
        toast.innerHTML = `
            <div class="alert-icon">
                <i class="${icons[type] || icons.info}"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">${title}</div>
                ${message ? `<div class="alert-message">${message}</div>` : ''}
            </div>
            <button class="btn-close-toast" onclick="this.parentElement.remove()">
                <i class="ri-close-line"></i>
            </button>
        `;

        container.appendChild(toast);

        // Auto remove sau 4 giây
        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 400);
        }, 4000);
    }

    // Xử lý session flash messages (Laravel)
    @if(session('success'))
        createToast('success', 'Thành công!', '{{ session('success') }}');
    @endif

    @if(session('error'))
        createToast('danger', 'Lỗi!', '{{ session('error') }}');
    @endif

    @if(session('warning'))
        createToast('warning', 'Cảnh báo!', '{{ session('warning') }}');
    @endif

    @if(session('info'))
        createToast('info', 'Thông tin', '{{ session('info') }}');
    @endif

    // Expose global function để gọi từ bất kỳ đâu
    window.showToast = createToast;
});

// Ví dụ cách gọi từ JavaScript:
// showToast('success', 'Thành công!', 'Đã thêm vào giỏ hàng');
// showToast('error', 'Lỗi!', 'Không thể thực hiện');
// showToast('warning', 'Cảnh báo!', 'Vui lòng kiểm tra lại');
// showToast('info', 'Thông tin', 'Đã cập nhật dữ liệu');
</script>