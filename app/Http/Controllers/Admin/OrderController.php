<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product; 
use App\Models\FlashSaleItem; 
use Illuminate\Support\Facades\DB; 

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['details.product', 'user'])->latest();
        if ($request->has('status') && $request->status != '') {
            $query->where('trang_thai', $request->status);
        }
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            
            $query->where(function ($q) use ($keyword) {
                // a. Tìm theo Mã đơn hàng
                $q->where('ma_don_hang', 'LIKE', "%{$keyword}%")
                
                // b. Tìm theo Tên người dùng (Sửa ở đây)
                  ->orWhereHas('user', function ($subQ) use ($keyword) {
                      $subQ->where('name', 'LIKE', "%{$keyword}%") // <-- Đã đổi thành 'name'
                           ->orWhere('email', 'LIKE', "%{$keyword}%");
                  })
                  
                // c. Tìm theo Tên sản phẩm hoặc SKU
                  ->orWhereHas('details.product', function ($subQ) use ($keyword) {
                      $subQ->where('ten_san_pham', 'LIKE', "%{$keyword}%")
                           ->orWhere('ma_sku', 'LIKE', "%{$keyword}%");
                  });
            });
        }

        $orders = $query->paginate(10); 
        return view('admin.orders.index', compact('orders'));
    }

    public function detail($id)
    {
        $order = Order::with(['details.product', 'user'])->findOrFail($id);
        return view('admin.orders.detail', compact('order'));
    }

    // HÀM QUAN TRỌNG NHẤT: XỬ LÝ KHO KHI ĐỔI TRẠNG THÁI 
    public function updateStatus(Request $request, $id)
    {
        // Load kèm chi tiết đơn
        $order = Order::with('details')->findOrFail($id); 

        $oldStatus = $order->trang_thai; 
        $newStatus = $request->input('trang_thai'); // Trạng thái mới

        // Nếu trạng thái không đổi hoặc chưa chọn thì quay về
        if (!$newStatus || $oldStatus == $newStatus) {
            return redirect()->back()->with('error', 'Vui lòng chọn trạng thái mới!');
        }

        DB::beginTransaction();
        try {
            // 1. TRƯỜNG HỢP GIAO THÀNH CÔNG (Ví dụ: trạng thái 3 là Completed)
            // Hành động: Trừ kho thật (so_luong) & Xóa giữ chỗ (reserved)
            if ($newStatus == 3 && $oldStatus != 4) {
                // <--- SỬA SỐ 3 THÀNH 4
                foreach ($order->details as $detail) {
                    $product = Product::find($detail->id_san_pham);
                    if ($product) {
                        // Trừ kho thật
                        $product->decrement('so_luong', $detail->so_luong);
                        // Xóa lượng hàng đang giữ
                       $product->decrement('reserved', $detail->so_luong);
                        // Tăng đã bán
                        // $product->increment('da_ban', $detail->so_luong);
                    }
                }
            }
            // 2. TRƯỜNG HỢP HỦY ĐƠN / BOM HÀNG 
            // Hành động: Trả lại hàng vào kho (Giảm reserved, kho thật giữ nguyên)
            elseif ($newStatus == 5 && $oldStatus != 5) {
                // Chỉ trả hàng nếu đơn cũ CHƯA hoàn thành (vì nếu hoàn thành rồi là đã trừ kho thật rồi)
                if ($oldStatus != 4) {
                    foreach ($order->details as $detail) {
                        $product = Product::find($detail->id_san_pham);
                        if ($product) {
                            // Trả lại suất giữ hàng cho người khác mua
                            $product->decrement('reserved', $detail->so_luong);
                        }

                        // Nếu là Flash Sale thì trả lại slot
                        if ($detail->is_flash_sale) {
                            $flashSaleItem = FlashSaleItem::where('product_id', $detail->id_san_pham)
                                ->whereHas('campaign', function ($q) {
                                    $q->where('status', 'active');
                                })
                                ->first();

                            if ($flashSaleItem) {
                                // Giảm số lượng đã bán -> Tức là hồi lại suất cho người khác
                                $flashSaleItem->decrement('sold_count', $detail->so_luong);
                            }
                        }
                    }
                }
            }

            // Cập nhật trạng thái
            $order->trang_thai = $newStatus;
            $order->save();

            DB::commit();
            return redirect()->back()->with('success', 'Cập nhật trạng thái & kho hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    public function printOrder($id)
    {
        $order = Order::with('details.product')->findOrFail($id);
        return view('admin.orders.print', compact('order'));
    }
}