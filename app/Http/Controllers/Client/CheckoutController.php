<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\MaGiamGia;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;

class CheckoutController extends Controller
{
    public function processCheckout(Request $request)
    {
        // 1. Kiểm tra giỏ hàng
        $cart = Cart::where('id_nguoi_dung', Auth::id())->first();
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('client.home')->with('error', 'Giỏ hàng trống!');
        }

        DB::beginTransaction();
        try {
            // 2. Tính toán tổng tiền dự kiến
            $estimatedTotal = 0;
            foreach ($cart->items as $item) {
                $price = $item->product->gia_khuyen_mai > 0 ? $item->product->gia_khuyen_mai : $item->product->gia_ban;

                // Check Flash Sale dự kiến
                $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $item->id_san_pham)
                    ->whereHas('campaign', function ($query) {
                        $query->where('status', 'active')->where('start_time', '<=', \Carbon\Carbon::now())->where('end_time', '>=', \Carbon\Carbon::now());
                    })
                    ->first();

                if ($flashSaleItem && $flashSaleItem->sold_count + $item->so_luong <= $flashSaleItem->quantity_limit) {
                    $price = $flashSaleItem->flash_sale_price;
                }
                $estimatedTotal += $price * $item->so_luong;
            }

            // 3. Tính mã giảm giá
            $discountAmount = 0;
            $couponCode = null;

            if ($request->filled('coupon_code')) {
                $coupon = MaGiamGia::where('ma_code', $request->coupon_code)->first();
                if ($coupon && $coupon->trang_thai == 1 && $coupon->so_luong > $coupon->da_su_dung) {
                    $now = Carbon::now();
                    if ($now >= $coupon->ngay_bat_dau && $now <= $coupon->ngay_ket_thuc) {
                        if ($coupon->loai_giam_gia == 'fixed') {
                            $discountAmount = $coupon->gia_tri_giam;
                        } else {
                            $discountAmount = ($estimatedTotal * $coupon->gia_tri_giam) / 100;
                            if ($coupon->giam_toi_da > 0 && $discountAmount > $coupon->giam_toi_da) {
                                $discountAmount = $coupon->giam_toi_da;
                            }
                        }
                        $couponCode = $coupon->ma_code;
                    }
                }
            }
            $tempFinalTotal = max(0, $estimatedTotal - $discountAmount);

            // 4. Tạo đơn hàng (Trạng thái ban đầu)
            $order = Order::create([
                'id_nguoi_dung' => Auth::id(),
                'ma_don_hang' => 'DH' . strtoupper(Str::random(8)),
                'ten_nguoi_nhan' => $request->ten_nguoi_nhan ?? Auth::user()->name,
                'email_nguoi_nhan' => $request->email ?? Auth::user()->email,
                'so_dien_thoai_nguoi_nhan' => $request->so_dien_thoai,
                'dia_chi_giao_hang' => $request->dia_chi_giao_hang,
                'ghi_chu' => $request->ghi_chu,
                'coupon_code' => $couponCode,
                'so_tien_giam' => $discountAmount, // Lưu tạm
                'tong_tien' => $tempFinalTotal, // Lưu tạm
                'phuong_thuc_thanh_toan' => $request->phuong_thuc_thanh_toan ?? 'cod',
                'trang_thai_thanh_toan' => 0,
                'trang_thai' => 1, // Chờ xác nhận
            ]);

            // 5. Duyệt lại từng sản phẩm để trừ kho và chốt giá cuối cùng
            $actualTotalMoney = 0;

            foreach ($cart->items as $item) {
                // Lock sản phẩm để tránh mua trùng khi hết hàng
                $product = Product::where('id', $item->id_san_pham)->lockForUpdate()->first();
                if (!$product) {
                    continue;
                }

                $normalPrice = $product->gia_khuyen_mai > 0 ? $product->gia_khuyen_mai : $product->gia_ban;
                $finalPrice = $normalPrice;
                $isFlashSale = 0;

                // Check tồn kho
                $availableStock = $product->so_luong - $product->reserved;
                if ($availableStock < $item->so_luong) {
                    DB::rollBack();
                    return redirect()
                        ->back()
                        ->with('error', 'Sản phẩm "' . $product->ten_san_pham . '" vừa hết hàng!');
                }

                // Tăng lượng hàng giữ chỗ (Reserved)
                $product->increment('reserved', $item->so_luong);

                // Check Flash Sale (Phút chót)
                $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $item->id_san_pham)
                    ->whereHas('campaign', function ($query) {
                        $query->where('status', 'active')->where('start_time', '<=', Carbon::now())->where('end_time', '>=', Carbon::now());
                    })
                    ->lockForUpdate()
                    ->first();

                // Logic giá Flash Sale
                if ($flashSaleItem) {
                    if ($flashSaleItem->sold_count + $item->so_luong <= $flashSaleItem->quantity_limit) {
                        $flashSaleItem->increment('sold_count', $item->so_luong);
                        $finalPrice = $flashSaleItem->flash_sale_price;
                        $isFlashSale = 1;
                    }
                }

                $actualTotalMoney += $finalPrice * $item->so_luong;

                // Lưu chi tiết đơn hàng
                OrderDetail::create([
                    'id_don_hang' => $order->id,
                    'id_san_pham' => $item->id_san_pham,
                    'so_luong' => $item->so_luong,
                    'don_gia' => $finalPrice,
                    'thanh_tien' => $finalPrice * $item->so_luong,
                    'is_flash_sale' => $isFlashSale,
                ]);
            }

            // 6. Cập nhật lại giá trị đơn hàng chính xác
            $finalDiscountAmount = 0;
            if ($couponCode && isset($coupon)) {
                if ($coupon->loai_giam_gia == 'fixed') {
                    $finalDiscountAmount = $coupon->gia_tri_giam;
                } else {
                    $finalDiscountAmount = ($actualTotalMoney * $coupon->gia_tri_giam) / 100;
                    if ($coupon->giam_toi_da > 0 && $finalDiscountAmount > $coupon->giam_toi_da) {
                        $finalDiscountAmount = $coupon->giam_toi_da;
                    }
                }

                // Trừ lượt sử dụng mã
                $coupon->increment('da_su_dung');
                DB::table('lich_su_dung_ma')->insert([
                    'id_ma_giam_gia' => $coupon->id,
                    'id_nguoi_dung' => Auth::id(),
                    'id_don_hang' => $order->id,
                    'ngay_tao' => Carbon::now(),
                ]);
            }
            $finalTotalPayment = max(0, $actualTotalMoney - $finalDiscountAmount);

            $order->tong_tien = $finalTotalPayment;
            $order->so_tien_giam = $finalDiscountAmount;
            $order->save();

            // -----------------------------------------------------------
            // [QUAN TRỌNG] XỬ LÝ MAIL VÀ GIỎ HÀNG DỰA THEO PHƯƠNG THỨC TT
            // -----------------------------------------------------------

            // Nếu LÀ COD hoặc BANKING (Không phải VNPay)
            // -> Thì chốt đơn luôn: Xóa giỏ hàng & Gửi mail
            if ($order->phuong_thuc_thanh_toan != 'vnpay') {
                CartItem::where('id_gio_hang', $cart->id)->delete();

                try {
                    Mail::to($order->email_nguoi_nhan)->send(new OrderConfirmation($order));
                } catch (\Exception $e) {
                    Log::error('Lỗi gửi mail: ' . $e->getMessage());
                }
            }

            // Nếu là VNPAY -> KHÔNG xóa giỏ, KHÔNG gửi mail (Để PaymentController lo)

            DB::commit();

            // 7. Chuyển hướng
            if ($order->phuong_thuc_thanh_toan == 'vnpay') {
                return redirect()->route('client.payment.vnpay', ['id' => $order->id]);
            }

            if ($order->phuong_thuc_thanh_toan == 'banking') {
                return redirect()->route('client.order.success', ['id' => $order->id]);
            }

            return redirect()
                ->route('client.home')
                ->with('success', 'Đặt hàng thành công! Mã đơn: ' . $order->ma_don_hang);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi checkout: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }
    public function orderSuccess($id)
    {
        // Tìm đơn hàng vừa đặt
        $order = Order::findOrFail($id);

        // Bảo mật: Chỉ chủ đơn hàng mới được xem
        if ($order->id_nguoi_dung != Auth::id()) {
            return redirect()->route('client.home')->with('error', 'Bạn không có quyền xem đơn hàng này');
        }
        return view('client.order.success', compact('order'));
    }
}