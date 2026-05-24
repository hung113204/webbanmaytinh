<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Tổng sản phẩm
        $totalProducts = Product::count();

        // 2. Đơn hàng hôm nay
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();

        // 3. Doanh thu tháng này 
        $monthRevenue = Order::where('trang_thai', 4)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('tong_tien');

        // 4. Khách hàng mới (trong tháng này)
        $newCustomers = User::whereMonth('created_at', Carbon::now()->month)
            ->count();

        // 5. Danh sách 5 đơn hàng mới nhất
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalProducts', 
            'todayOrders', 
            'monthRevenue', 
            'newCustomers', 
            'recentOrders'
        ));
    }
}