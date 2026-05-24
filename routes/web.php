<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\uploadController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Client\FrontendController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\NewController;
use App\Http\Controllers\Client\NewsController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\DanhMucTinTucController;
use App\Http\Controllers\Client\OrderControllers;
use App\Http\Controllers\Client\AccountController;
use App\Http\Controllers\Client\BrandControllers;
use App\Http\Controllers\Client\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth');
// Danh mục
Route::prefix('admin/categories')
    ->name('admin.categories.')
    ->group(function () {
        // 1. Các route cơ bản (Giữ nguyên)
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');

        // 2. Route Xóa
        Route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('destroy');

        // 3. Route Đổi trạng thái
        Route::put('/toggle-status/{id}', [CategoryController::class, 'toggleStatus'])->name('toggle-status');

        // 4. Route lấy danh mục con (cho AJAX)
        Route::get('/get-children/{parentId}', [CategoryController::class, 'getChildren'])->name('get-children');

        // để đẹp
        Route::post('/action/{action}/{id}', [CategoryController::class, 'action'])
            ->name('action')
            ->where('action', 'active|inactive|featured|unfeatured|delete|restore|forceDelete');
    });

Route::prefix('admin/products')
    ->name('admin.products.')
    ->group(function () {
        // Danh sách
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::get('/edit/{slug}', [ProductController::class, 'edit'])->name('edit');
        Route::put('/update/{slug}', [ProductController::class, 'update'])->name('update');
        Route::delete('/destroy/{slug}', [ProductController::class, 'destroy'])->name('destroy');
        Route::get('{slug}/thongso', [ProductController::class, 'getThongSo'])->name('thongso');
        Route::post('{slug}/updatethongso', [ProductController::class, 'updatethongso'])->name('updatethongso');
    });

Route::post('/upload', [uploadController::class, 'uploadImage'])->name('upload.single');
Route::post('/upload-multiple', [uploadController::class, 'uploadMultiple'])->name('upload.multiple');
Route::get('/products/ajax-search', [App\Http\Controllers\Admin\ProductController::class, 'ajaxSearch'])->name('admin.products.ajax_search');
// thương hiệu
Route::prefix('admin/brands')
    ->name('admin.brands.')
    ->group(function () {
        // 1. Danh sách & Thêm mới
        Route::get('/', [BrandController::class, 'index'])->name('index');
        Route::get('/create', [BrandController::class, 'create'])->name('create');
        Route::post('/store', [BrandController::class, 'store'])->name('store');

        // 2. Sửa & Cập nhật
        Route::get('/edit/{id}', [BrandController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BrandController::class, 'update'])->name('update');

        // 3. XÓA
        Route::delete('/destroy/{id}', [BrandController::class, 'destroy'])->name('destroy');

        // 4. ĐỔI TRẠNG THÁI
        Route::put('/toggle-status/{id}', [BrandController::class, 'toggleStatus'])->name('toggle-status');
    });

/*
|--------------------------------------------------------------------------
| PHẦN 2: ROUTE CHO ADMIN (QUẢN TRỊ) - THEO CODE CỦA BẠN
|--------------------------------------------------------------------------
*/

// A. Nhóm Admin CHƯA Đăng Nhập (Login)
Route::group(['prefix' => 'admin'], function () {
    // Hiển thị form login
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');

    // Xử lý login 
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.auth.login');
});

// B. Nhóm Admin ĐÃ Đăng Nhập (Dashboard & Users)
Route::group(['prefix' => 'admin', 'middleware' => ['auth:admin', 'admin.check']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    // Các route bên trong giữ nguyên...
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::prefix('users')
        ->name('admin.users.')
        ->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');
            Route::post('/action/{action}/{id}', [UserController::class, 'action'])
                ->name('action')
                ->where('action', 'delete|active|inactive');

            Route::get('/status/{id}', [UserController::class, 'toggleStatus'])->name('status');
        });
});

Route::prefix('admin/sliders')
    ->name('admin.sliders.')
    ->group(function () {
        // 1. Danh sách & Thêm mới
        Route::get('/', [SliderController::class, 'index'])->name('index');
        Route::get('/create', [SliderController::class, 'create'])->name('create');
        Route::post('/store', [SliderController::class, 'store'])->name('store');

        // 2. Sửa & Cập nhật
        Route::get('/edit/{id}', [SliderController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [SliderController::class, 'update'])->name('update');

        // 3. XÓA
        Route::delete('/destroy/{id}', [SliderController::class, 'destroy'])->name('destroy');
    });

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:admin']], function () {
    // --- QUẢN LÝ ĐƠN HÀNG ---
    // 1. Danh sách đơn hàng
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    // 2. Chi tiết đơn hàng
    Route::get('/orders/detail/{id}', [OrderController::class, 'detail'])->name('orders.detail');
    // 3. Cập nhật trạng thái
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update_status');
    //4.In hóa đơn
    Route::get('orders/{id}/print', [OrderController::class, 'printOrder'])->name('orders.print');
});

//Route::get('/admin/users/create', function () {
//return view('admin.users.create');
//});

Route::get('/login', function () {
    return view('admin.auth.login');
})->name('login');

Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::get('/san-pham/{slug}', [HomeController::class, 'productDetail'])->name('client.product.detail');
Route::get('/danh-muc/{slug}', [HomeController::class, 'viewCategory'])->name('client.category');
// 1. Route Tìm kiếm thường (Khi nhấn Enter hoặc nút kính lúp)
Route::get('/tim-kiem', [HomeController::class, 'search'])->name('client.search');
// 2. Route AJAX Search (QUAN TRỌNG: Cho chức năng gõ là hiện)
Route::get('/ajax-search-product', [HomeController::class, 'ajaxSearch'])->name('ajax.search.product');
/*
|--------------------------------------------------------------------------
| PHẦN 1: ROUTE CHO KHÁCH HÀNG (CLIENT)
|--------------------------------------------------------------------------
*/
Route::prefix('/')
    ->name('client.')
    ->group(function () {
        // Đăng nhập (Name là 'login' để khớp với view header của bạn)
        Route::get('/dang-nhap', [ClientAuthController::class, 'showLogin'])->name('login');
        Route::post('/dang-nhap', [ClientAuthController::class, 'login']);

        // Đăng ký
        Route::get('/dang-ky', [ClientAuthController::class, 'showRegister'])->name('register');
        Route::post('/dang-ky', [ClientAuthController::class, 'register']);

        // Đăng xuất
        Route::post('/dang-xuat', [ClientAuthController::class, 'logout'])->name('logout');
        // 1. Hiển thị form nhập OTP
        Route::get('/xac-thuc-tai-khoan', [ClientAuthController::class, 'showVerifyForm'])->name('verify.form');
        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot_password');
        Route::post('/forgot-password', [AuthController::class, 'sendOtpReset'])->name('password.send_otp');

        // --- ĐẶT LẠI MẬT KHẨU ---
        Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset_password');
        Route::post('/reset-password', [AuthController::class, 'updateNewPassword'])->name('password.update');

        // 2. Xử lý khi bấm nút Xác nhận
        Route::post('/xac-thuc-tai-khoan', [ClientAuthController::class, 'verifyOtp'])->name('verify.post');
        Route::get('/gui-lai-ma', [ClientAuthController::class, 'resendOtp'])->name('resend.otp');

        // Trang chủ (Cần có route này để chuyển hướng sau khi login)
        // Bạn sửa lại controller hoặc view cho đúng trang chủ của bạn
        Route::get('/', [HomeController::class, 'index'])->name('home');
    });

Route::middleware(['auth'])->group(function () {
    // Xem giỏ hàng
    Route::get('/gio-hang', [CartController::class, 'index'])->name('client.cart.index');
    Route::match(['get', 'post'], '/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('client.cart.add');
    // Thêm vào giỏ (Link này sẽ gắn vào nút "Mua ngay")
    Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('client.cart.add');
    Route::post('/thanh-toan', [CheckoutController::class, 'processCheckout'])->name('client.cart.checkout');
    // Xóa sản phẩm
    Route::get('/remove-item/{id}', [CartController::class, 'remove'])->name('client.cart.remove');

    // Cập nhật số lượng (Dùng cho Ajax sau này)
    Route::post('/update-cart', [CartController::class, 'update'])->name('client.cart.update');
    //Mã giảm giá
    Route::post('/apply-coupon', [CartController::class, 'checkCoupon'])->name('client.cart.apply_coupon');
});
//Mã giảm giá
Route::prefix('admin/coupons')
    ->name('admin.coupons.')
    ->group(function () {
        // 1️⃣ Danh sách & Thêm mới
        Route::get('/', [CouponController::class, 'index'])->name('index');
        Route::get('/create', [CouponController::class, 'create'])->name('create');
        Route::post('/store', [CouponController::class, 'store'])->name('store');

        // 2️⃣ Sửa & Cập nhật
        Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CouponController::class, 'update'])->name('update');

        // 3️⃣ Xóa
        Route::delete('/destroy/{id}', [CouponController::class, 'destroy'])->name('destroy');

        // 4️⃣ Bật / Tắt mã giảm giá
        Route::post('/toggle/{id}', [CouponController::class, 'toggle'])->name('toggle');
    });

//Tin tức
Route::prefix('admin/news')
    ->name('admin.news.')
    ->group(function () {
        // 1️⃣ Danh sách & Thêm mới
        Route::get('/', [NewController::class, 'index'])->name('index');
        Route::get('/create', [NewController::class, 'create'])->name('create');
        Route::post('/store', [NewController::class, 'store'])->name('store');

        // 2️⃣ Sửa & Cập nhật
        Route::get('/edit/{news}', [NewController::class, 'edit'])->name('edit');
        Route::put('/update/{news}', [NewController::class, 'update'])->name('update');

        // 3️⃣ Xóa
        Route::delete('/destroy/{news}', [NewController::class, 'destroy'])->name('destroy');

        // 4️⃣ Bật / Tắt trạng thái tin tức
        Route::post('/toggle/{news}', [NewController::class, 'toggle'])->name('toggle');
    });

Route::group(['prefix' => 'tin-tuc', 'as' => 'client.news.'], function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/bai-viet/{slug}', [NewsController::class, 'detail'])->name('detail');
    Route::get('/{slug}', [NewsController::class, 'showByCategory'])->name('category');
});

//Flashsale
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth:admin')
    ->group(function () {
        Route::resource('flashsale', FlashSaleController::class);
        Route::post('flashsale/{id}/add-product', [FlashSaleController::class, 'storeItem'])->name('flashsale.add_product');
        Route::delete('flashsale/item/{itemId}', [FlashSaleController::class, 'destroyItem'])->name('flashsale.delete_item');
        Route::get('flashsale/item/{itemId}/edit', [FlashSaleController::class, 'editItem'])->name('flashsale.item.edit');
        Route::put('flashsale/item/{itemId}', [FlashSaleController::class, 'updateItem'])->name('flashsale.item.update');
    });
Route::post('flashsale/update-order/{itemId}', [FlashSaleController::class, 'updateItemOrder'])
    ->name('admin.flashsale.update_order');
// Danh Mục Tin Tức
Route::prefix('admin/danh-muc-tin-tuc')
    ->name('admin.danhmuctintuc.')
    ->group(function () {
        Route::get('/', [DanhMucTinTucController::class, 'index'])->name('index');
        Route::get('/create', [DanhMucTinTucController::class, 'create'])->name('create');
        Route::post('/store', [DanhMucTinTucController::class, 'store'])->name('store');

        Route::get('/edit/{id}', [DanhMucTinTucController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [DanhMucTinTucController::class, 'update'])->name('update');

        Route::delete('/destroy/{id}', [DanhMucTinTucController::class, 'destroy'])->name('destroy');
    });

Route::group(['prefix' => 'don-hang', 'as' => 'client.orders.', 'middleware' => ['auth']], function () {
    // Gọi đến OrderControllers (có 's')
    Route::get('/', [OrderControllers::class, 'index'])->name('index');

    Route::get('/chi-tiet/{id}', [OrderControllers::class, 'show'])->name('show');

    Route::post('/huy/{id}', [OrderControllers::class, 'cancel'])->name('cancel');
});


Route::middleware(['auth'])->group(function () {
    // === GROUP 1: QUẢN LÝ TÀI KHOẢN (Thông tin, đổi pass) ===
    Route::group(['prefix' => 'tai-khoan', 'as' => 'client.account.'], function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::post('/cap-nhat', [AccountController::class, 'update'])->name('update');
        Route::get('/doi-mat-khau', [AccountController::class, 'passwordForm'])->name('password');
        
        // POST: Xử lý đổi mật khẩu
        Route::post('/doi-mat-khau', [AccountController::class, 'changePassword'])->name('change_password');
    });

    // === GROUP 2: QUẢN LÝ ĐƠN HÀNG (Tách riêng ra cho đẹp) ===
    Route::post('/don-hang/huy/{id}', [OrderControllers::class, 'cancel'])->name('client.order.cancel');

    // Nếu bạn có route xem danh sách đơn hàng thì để ở đây luôn
    // Route::get('/don-hang', [OrderController::class, 'index'])->name('client.orders.index');
    // Route::get('/don-hang/{id}', [OrderController::class, 'show'])->name('client.orders.show');
});

Route::get('/thuong-hieu/{slug}', [BrandControllers::class, 'show'])->name('client.brand.show');
Route::get('/danh-muc/{slug}', [HomeController::class, 'viewCategory'])->name('client.category');
Route::get('/dat-hang-thanh-cong/{id}', [App\Http\Controllers\Client\CheckoutController::class, 'orderSuccess'])
    ->name('client.order.success')
    ->middleware('auth');

// 1. Route để bắt đầu thanh toán (Từ Checkout chuyển sang đây)
Route::get('/thanh-toan/vnpay/{id}', [PaymentController::class, 'vnpayPayment'])->name('client.payment.vnpay');

// 2. Route nhận kết quả trả về từ VNPay
Route::get('/thanh-toan/vnpay-return', [PaymentController::class, 'vnpayReturn'])->name('client.payment.vnpay_return');