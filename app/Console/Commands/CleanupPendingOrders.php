<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderDetail;
use App\Models\FlashSaleItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupPendingOrders extends Command
{
    // Tên lệnh để chạy trong terminal
    protected $signature = 'orders:cleanup';

    // Mô tả lệnh
    protected $description = 'Hủy các đơn hàng Online quá hạn thanh toán và hoàn lại kho (reserved) + suất Flash Sale';

    public function handle()
    {
        $this->info('Bắt đầu quét đơn hàng treo...');

        // 1. Cấu hình thời gian hết hạn (ví dụ: 30 phút)
        $expirationTime = Carbon::now()->subMinutes(7);

        // 2. Tìm các đơn hàng:
        // - Phương thức: KHÔNG PHẢI COD (Chỉ quét VNPay, Banking)
        // - Trạng thái: Đang chờ xử lý (1)
        // - Thanh toán: Chưa thanh toán (0)
        // - Thời gian: Tạo trước 30 phút trước
        $expiredOrders = Order::where('created_at', '<', $expirationTime)
            ->where('trang_thai', 1) // Chờ xác nhận
            ->where('trang_thai_thanh_toan', 0) // Chưa thanh toán
            ->whereIn('phuong_thuc_thanh_toan', ['vnpay', 'banking']) // Chỉ đơn Online
            ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info('Không có đơn hàng nào cần xử lý.');
            return;
        }

        foreach ($expiredOrders as $order) {
            DB::beginTransaction();
            try {
                // Lấy chi tiết đơn hàng
                $orderDetails = OrderDetail::where('id_don_hang', $order->id)->get();

                foreach ($orderDetails as $detail) {
                    // A. HOÀN LẠI KHO (Giảm reserved)
                    $product = Product::find($detail->id_san_pham);
                    if ($product) {
                        if ($product->reserved >= $detail->so_luong) {
                            $product->decrement('reserved', $detail->so_luong);
                        } else {
                            // Reset về 0 nếu có sai lệch
                            $product->update(['reserved' => 0]);
                        }
                    }

                    // B. HOÀN LẠI SUẤT FLASH SALE (QUAN TRỌNG)
                    // Kiểm tra xem lúc mua, sản phẩm này có phải là Flash Sale không
                    if ($detail->is_flash_sale == 1) {
                        // Tìm Flash Sale Item mới nhất của sản phẩm này
                        $flashSaleItem = FlashSaleItem::where('product_id', $detail->id_san_pham)
                            ->orderBy('id', 'desc') // Lấy chiến dịch mới nhất (hoặc đang chạy)
                            ->first();

                        // Nếu tìm thấy và số lượng đã bán đủ lớn để trừ
                        if ($flashSaleItem && $flashSaleItem->sold_count >= $detail->so_luong) {
                            $flashSaleItem->decrement('sold_count', $detail->so_luong);
                            Log::info("Order Cleanup: Đã hoàn {$detail->so_luong} suất Flash Sale cho SP ID {$detail->id_san_pham}");
                        }
                    }
                }

                // C. Cập nhật trạng thái đơn hàng -> Đã hủy (5)
                $order->trang_thai = 5; // 5 là trạng thái hủy (cần khớp với hệ thống của bạn)
                $order->ghi_chu = $order->ghi_chu . " | [Hệ thống] Hủy tự động do quá hạn thanh toán 30p.";
                $order->save();

                DB::commit();
                $this->info("Đã hủy đơn hàng: " . $order->ma_don_hang);
                Log::info("Auto Cancel Order Success: " . $order->ma_don_hang);

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Lỗi khi hủy đơn " . $order->ma_don_hang . ": " . $e->getMessage());
                Log::error("Auto Cancel Order Failed: " . $order->ma_don_hang . " - " . $e->getMessage());
            }
        }

        $this->info('Hoàn tất dọn dẹp.');
    }
}