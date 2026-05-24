<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\FlashSaleItem;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail; 
use App\Mail\OrderConfirmation;      
class PaymentController extends Controller
{
    // 1. HÀM TẠO URL VÀ CHUYỂN HƯỚNG ĐẾN VNPAY
    public function vnpayPayment($id)
    {
        // Tìm đơn hàng
        $order = Order::findOrFail($id);

        // Bảo mật: Check xem đơn này có phải của user đang login không
        if ($order->id_nguoi_dung != Auth::id()) {
            return redirect()->route('client.home')->with('error', 'Bạn không có quyền thanh toán đơn hàng này');
        }

        // --- CẤU HÌNH VNPAY ---
        $vnp_TmnCode = env('VNP_TMN_CODE');
        $vnp_HashSecret = env('VNP_HASH_SECRET');
        $vnp_Url = env('VNP_URL');
        $vnp_Returnurl = route('client.payment.vnpay_return');

        $vnp_TxnRef = $order->ma_don_hang;
        $vnp_OrderInfo = 'Thanh toan don hang ' . $order->ma_don_hang;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $order->tong_tien * 100;
        $vnp_Locale = 'vn';
        $vnp_IpAddr = request()->ip();

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnp_TmnCode,
            'vnp_Amount' => $vnp_Amount,
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $vnp_IpAddr,
            'vnp_Locale' => $vnp_Locale,
            'vnp_OrderInfo' => $vnp_OrderInfo,
            'vnp_OrderType' => $vnp_OrderType,
            'vnp_ReturnUrl' => $vnp_Returnurl,
            'vnp_TxnRef' => $vnp_TxnRef,
        ];

        ksort($inputData);
        $query = '';
        $i = 0;
        $hashdata = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . '?' . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        // Chuyển hướng khách sang trang VNPay
        return redirect($vnp_Url);
    }

    // 2. HÀM XỬ LÝ KẾT QUẢ TRẢ VỀ (Return)
    public function vnpayReturn(Request $request)
    {
        try {
            // --- ĐOẠN CHECK CHỮ KÝ GIỮ NGUYÊN ---
            $vnp_HashSecret = env('VNP_HASH_SECRET');
            $inputData = [];
            foreach ($request->all() as $key => $value) {
                if (substr($key, 0, 4) == 'vnp_') {
                    $inputData[$key] = $value;
                }
            }
            $vnp_SecureHash = $inputData['vnp_SecureHash'];
            unset($inputData['vnp_SecureHash']);
            ksort($inputData);
            $i = 0;
            $hashdata = '';
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . '=' . urlencode($value);
                    $i = 1;
                }
            }
            $secureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);

            if ($secureHash == $vnp_SecureHash) {
                $maDonHang = $request->vnp_TxnRef;
                $order = Order::where('ma_don_hang', $maDonHang)->first();

                if (!$order) {
                    return redirect()->route('client.home')->with('error', 'Không tìm thấy đơn hàng!');
                }

                // ====================================================
                // TRƯỜNG HỢP 1: THANH TOÁN THÀNH CÔNG
                // ====================================================
                if ($request->vnp_ResponseCode == '00') {
                    if ($order->trang_thai_thanh_toan == 1) {
                        return redirect()->route('client.home')->with('success', 'Đơn hàng đã thanh toán!');
                    }

                    DB::beginTransaction();
                    try {
                        // 1. Cập nhật trạng thái
                        $order->trang_thai_thanh_toan = 1;
                        $order->phuong_thuc_thanh_toan = 'vnpay';
                        $order->save();

                        // 2. Trừ kho thật & Xóa Reserved
                        $orderDetails = OrderDetail::where('id_don_hang', $order->id)->get();
                        foreach ($orderDetails as $detail) {
                            $product = Product::lockForUpdate()->find($detail->id_san_pham);
                            if ($product) {
                                $product->decrement('so_luong', $detail->so_luong);
                                if ($product->reserved >= $detail->so_luong) {
                                    $product->decrement('reserved', $detail->so_luong);
                                }
                            }
                        }

                        // 3. XÓA GIỎ HÀNG (Bây giờ mới xóa vì tiền đã về túi)
                        $cart = Cart::where('id_nguoi_dung', $order->id_nguoi_dung)->first();
                        if ($cart) {
                            CartItem::where('id_gio_hang', $cart->id)->delete();
                        }

                        DB::commit(); // Lưu vào DB trước khi gửi mail

                        // 4. [MỚI] Gửi mail xác nhận
                        try {
                            Mail::to($order->email_nguoi_nhan)->send(new OrderConfirmation($order));
                        } catch (\Exception $e) {
                            Log::error('Lỗi gửi mail sau khi thanh toán VNPay: ' . $e->getMessage());
                            // Không return lỗi ở đây để tránh rollback giao dịch đã thành công
                        }

                        return redirect()
                            ->route('client.order.success', ['id' => $order->id])
                            ->with('success', 'Thanh toán thành công!');
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return redirect()
                            ->route('client.home')
                            ->with('error', 'Lỗi xử lý đơn hàng: ' . $e->getMessage());
                    }
                }
                // ====================================================
                // TRƯỜNG HỢP 2: KHÁCH HỦY HOẶC LỖI GIAO DỊCH
                // ====================================================
                else {
                    DB::beginTransaction();
                    try {
                        // 1. Hủy đơn hàng (Sửa trạng thái thành 5 - Cancelled cho khớp với OrderControllers)
                        $order->trang_thai = 5; 
                        $order->save();

                        // 2. Hoàn lại các chỉ số đã trừ (Reserved & Flash Sale)
                        $orderDetails = OrderDetail::where('id_don_hang', $order->id)->get();
                        foreach ($orderDetails as $detail) {
                            // A. Hoàn lại Reserved (Hàng giữ chỗ)
                            $product = Product::lockForUpdate()->find($detail->id_san_pham);
                            if ($product && $product->reserved >= $detail->so_luong) {
                                $product->decrement('reserved', $detail->so_luong);
                            }

                            // B. Hoàn lại suất Flash Sale (để khách khác mua)
                            if ($detail->is_flash_sale == 1) {
                                $flashSaleItem = FlashSaleItem::where('product_id', $detail->id_san_pham)
                                    ->whereHas('campaign', function ($q) {
                                        $q->where('status', 'active');
                                    }) 
                                    ->orderBy('id', 'desc')
                                    ->first();

                                if ($flashSaleItem && $flashSaleItem->sold_count >= $detail->so_luong) {
                                    $flashSaleItem->decrement('sold_count', $detail->so_luong);
                                }
                            }
                        }

                        DB::commit();

                        // Chuyển hướng về Giỏ hàng để khách mua lại
                        return redirect()->route('client.cart.index')->with('error', 'Giao dịch không thành công. Giỏ hàng của bạn vẫn được giữ nguyên.');
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return redirect()->route('client.home')->with('error', 'Lỗi hoàn tác dữ liệu.');
                    }
                }
            } else {
                return redirect()->route('client.home')->with('error', 'Chữ ký bảo mật VNPAY không hợp lệ!');
            }
        } catch (\Exception $e) {
            Log::error('Lỗi hệ thống VNPAY Return: ' . $e->getMessage());
            return redirect()->route('client.home')->with('error', 'Lỗi hệ thống xử lý thanh toán.');
        }
    }
}