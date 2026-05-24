<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Models\FlashSaleItem;
use App\Models\MaGiamGia;

class OrderControllers extends FrontendController
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('client.login');
        }

        // chỗ này dùng cho thông tin trạng thái đơn hàng
        $statusMap = [
            'all' => 'all',
            'pending' => 1,
            'confirmed' => 2,
            'shipping' => 3,
            'delivered' => 4,
            'cancelled' => 5,
        ];

        // Phần Query giữ nguyên...
        $query = Order::where('id_nguoi_dung', $userId)
            ->with(['details.product'])
            ->latest();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                // Tìm theo ID đơn hàng
                $q->where('id', 'like', '%' . $search . '%');
                $q->orWhere('ma_don_hang', 'like', '%' . $search . '%');
                // Mở rộng: Tìm theo tên sản phẩm trong đơn hàng (nếu muốn)
                $q->orWhereHas('details.product', function ($subQ) use ($search) {
                    $subQ->where('ten_san_pham', 'like', '%' . $search . '%');
                });
            });
        }

        // Phần Xử lý lọc  ...
        if ($request->has('status') && $request->status != 'all') {
            $realStatus = $statusMap[$request->status] ?? $request->status;
            $query->where('trang_thai', $realStatus);
        }

        $orders = $query->paginate(5);
        $orders->appends($request->all());
        //Tính số lượng đơn hàng theo từng tab
        $tabCounts = [
            'all' => Order::where('id_nguoi_dung', $userId)->count(),
            'pending' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 1)->count(),
            'confirmed' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 2)->count(),
            'shipping' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 3)->count(),
            'delivered' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 4)->count(),
            'cancelled' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 5)->count(),
        ];
        $stats = [
            'total_orders' => $tabCounts['all'],
            'processing' => Order::where('id_nguoi_dung', $userId)
                ->whereIn('trang_thai', [1, 2, 3])
                ->count(),
            'completed' => $tabCounts['delivered'],
            'total_spent' => Order::where('id_nguoi_dung', $userId)->where('trang_thai', 4)->sum('tong_tien'),
        ];

        if ($request->ajax()) {
            return view('client.order.index', compact('orders', 'stats', 'tabCounts'))->render();
        }

        return view('client.order.index', compact('orders', 'stats', 'tabCounts'));
    }
    public function show($id)
    {
        $userId = Auth::id();
        // Tìm đơn hàng, phải đảm bảo đơn đó thuộc về user đang đăng nhập
        $order = Order::with(['details.product'])
            ->where('id_nguoi_dung', $userId)
            ->where('id', $id)
            ->firstOrFail();

        return view('client.order.show', compact('order'));
    }
    // --- HÀM HỦY ĐƠN HÀNG ---
    public function cancel(Request $request, $id)
    {
        $userId = Auth::id();

        // 1. Tìm đơn hàng
        $order = Order::where('id', $id)
            ->where('id_nguoi_dung', $userId)
            ->with('details') // Load chi tiết để hoàn kho
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Đơn hàng không tồn tại!');
        }

        // 2. Kiểm tra trạng thái: Chỉ cho hủy khi đang "Chờ xác nhận" (Status = 1)
        if ($order->trang_thai != 1) {
            return redirect()->back()->with('error', 'Đơn hàng đang được xử lý hoặc đã hoàn thành, không thể hủy!');
        }

        DB::beginTransaction();
        try {
            // 3. HOÀN KHO & SUẤT FLASH SALE
            foreach ($order->details as $detail) {
                // A. Hoàn lại kho hàng (Product)
                $product = Product::find($detail->id_san_pham);
                if ($product) {
                    // Trừ đi lượng đang giữ (vì hủy đơn rồi ko giữ nữa)
                    $product->decrement('reserved', $detail->so_luong);
                }

                // B. Hoàn lại suất Flash Sale (Nếu item này mua lúc Sale)
                if ($detail->is_flash_sale == 1) {
                    // Tìm đúng chương trình Sale đang chạy cho sản phẩm này
                    $flashSaleItem = FlashSaleItem::where('product_id', $detail->id_san_pham)
                        ->whereHas('campaign', function ($q) {
                            $q->where('status', 'active')->where('start_time', '<=', now())->where('end_time', '>=', now());
                        })
                        ->first();

                    if ($flashSaleItem) {
                        // Hoàn lại số lượng đã bán
                        $flashSaleItem->decrement('sold_count', $detail->so_luong);
                    }
                }
            }

            // 4. HOÀN LẠI MÃ GIẢM GIÁ (Nếu có dùng)
            if ($order->coupon_code) {
                $coupon = MaGiamGia::where('ma_code', $order->coupon_code)->first();
                if ($coupon) {
                    $coupon->decrement('da_su_dung');
                }
            }

            // 5. CẬP NHẬT TRẠNG THÁI => 5 (Cancelled)

            $order->trang_thai = 5;
            //   $order->ly_do_huy = "Khách hàng tự hủy";
            $order->save();

            DB::commit();
            return redirect()->back()->with('success', 'Đã hủy đơn hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi hủy đơn: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }
}