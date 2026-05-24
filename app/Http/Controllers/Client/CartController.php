<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\MaGiamGia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CartController extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    // 1. XEM GIỎ HÀNG
    public function index()
    {
        Log::info('===== VIEW CART - START =====');
        Log::info('User viewing cart', ['user_id' => Auth::id()]);

        $cart = Cart::where('id_nguoi_dung', Auth::id())->first();

        $message = null;

        if ($cart && $cart->items->count() > 0) {
            Log::info('Cart found with items', [
                'cart_id' => $cart->id,
                'items_count' => $cart->items->count()
            ]);

            foreach ($cart->items as $item) {
                Log::info('Checking cart item', [
                    'cart_item_id' => $item->id,
                    'product_id' => $item->id_san_pham,
                    'is_flash_sale' => $item->is_flash_sale,
                    'quantity' => $item->so_luong
                ]);

                if ($item->is_flash_sale == 1) {
                    $product = $item->product;

                    // Lấy thông tin Flash Sale hiện tại của sản phẩm đó
                    $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $product->id)
                        ->whereHas('campaign', function ($query) {
                            $query->where('status', 'active')
                                  ->where('start_time', '<=', now())
                                  ->where('end_time', '>=', now());
                        })
                        ->first();

                    Log::info('Flash sale validation', [
                        'product_id' => $product->id,
                        'flash_sale_found' => $flashSaleItem ? 'yes' : 'no',
                        'sold_count' => $flashSaleItem->sold_count ?? null,
                        'quantity_limit' => $flashSaleItem->quantity_limit ?? null
                    ]);

                    if (!$flashSaleItem || $flashSaleItem->sold_count >= $flashSaleItem->quantity_limit) {
                        // => TỰ ĐỘNG CHUYỂN VỀ HÀNG THƯỜNG
                        Log::warning('Flash sale expired/sold out, converting to regular', [
                            'cart_item_id' => $item->id,
                            'product_name' => $product->ten_san_pham
                        ]);

                        $item->is_flash_sale = 0;
                        $item->save();

                        // Ghi lại thông báo để nhắc khách
                        $message = 'Sản phẩm "' . $product->ten_san_pham . '" đã hết suất Flash Sale và được cập nhật về giá niêm yết.';
                    }
                }
            }
        } else {
            Log::info('Cart is empty or not found');
        }

        // Nếu có thay đổi (có sản phẩm bị đá về giá thường), bắn thông báo ra màn hình
        if ($message) {
            Log::info('Flash sale conversion message', ['message' => $message]);
            session()->flash('warning', $message);
        }

        Log::info('===== VIEW CART - END =====');

        // Trả về view
        return view('client.cart.index', compact('cart'));
    }

    // 2. THÊM VÀO GIỎ
    public function addToCart(Request $request, $id_san_pham)
    {
        Log::info('===== ADD TO CART - START =====');
        Log::info('Add to cart request', [
            'user_id' => Auth::id(),
            'product_id' => $id_san_pham,
            'request_data' => $request->all()
        ]);

        $user = Auth::user();
        $isFlashSale = $request->input('is_flash_sale', 0);
        $notification = 'Đã thêm vào giỏ hàng thành công!';
        $type = 'success';

        Log::info('Initial flash sale flag', ['is_flash_sale' => $isFlashSale]);

        // --- KIỂM TRA LOGIC FLASH SALE ---
        if ($isFlashSale == 1) {
            Log::info('Flash sale requested, validating...');

            $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $id_san_pham)
                ->whereHas('campaign', function ($query) {
                    $query->where('status', 'active')
                          ->where('start_time', '<=', now())
                          ->where('end_time', '>=', now());
                })
                ->first();

            if ($flashSaleItem) {
                Log::info('Flash sale item found', [
                    'flash_sale_item_id' => $flashSaleItem->id,
                    'sale_price' => $flashSaleItem->sale_price,
                    'sold_count' => $flashSaleItem->sold_count,
                    'quantity_limit' => $flashSaleItem->quantity_limit,
                    'campaign_id' => $flashSaleItem->campaign_id
                ]);
            } else {
                Log::warning('No active flash sale found for product', ['product_id' => $id_san_pham]);
            }

            // QUAN TRỌNG: Nếu hết suất -> CHỈ ĐỔI TRẠNG THÁI -> KHÔNG RETURN ERROR
            if (!$flashSaleItem || $flashSaleItem->sold_count >= $flashSaleItem->quantity_limit) {
                Log::warning('Flash sale invalid - converting to regular price', [
                    'reason' => !$flashSaleItem ? 'not_found' : 'sold_out',
                    'sold_count' => $flashSaleItem->sold_count ?? null,
                    'quantity_limit' => $flashSaleItem->quantity_limit ?? null
                ]);

                $isFlashSale = 0; // Tự động đổi về thường
                $notification = 'Sản phẩm đã hết suất Flash Sale và được thêm với giá niêm yết.';
                $type = 'warning'; // Báo vàng nhắc nhở
            } else {
                Log::info('Flash sale is valid, adding as flash sale item');
            }
        }

        // --- TIẾN HÀNH THÊM VÀO GIỎ ---
        $cart = Cart::firstOrCreate(['id_nguoi_dung' => $user->id]);

        Log::info('Cart retrieved/created', ['cart_id' => $cart->id]);

        $existingItem = \App\Models\CartItem::where('id_gio_hang', $cart->id)
            ->where('id_san_pham', $id_san_pham)
            ->where('is_flash_sale', $isFlashSale) // Check theo trạng thái đã chốt (0 hoặc 1)
            ->first();
// cập nhập số lượng sản phẩm
        if ($existingItem) {
            Log::info('Existing cart item found, incrementing quantity', [
                'cart_item_id' => $existingItem->id,
                'old_quantity' => $existingItem->so_luong,
                'new_quantity' => $existingItem->so_luong + 1
            ]);

            $existingItem->increment('so_luong', 1);
            if($type == 'success') $notification = 'Đã cập nhật số lượng trong giỏ hàng!';
        } else {
            Log::info('Creating new cart item', [
                'cart_id' => $cart->id,
                'product_id' => $id_san_pham,
                'quantity' => 1,
                'is_flash_sale' => $isFlashSale
            ]);

            \App\Models\CartItem::create([
                'id_gio_hang' => $cart->id,
                'id_san_pham' => $id_san_pham,
                'so_luong' => 1,
                'is_flash_sale' => $isFlashSale,
            ]);
        }

        Log::info('Add to cart completed', [
            'notification' => $notification,
            'type' => $type
        ]);
        Log::info('===== ADD TO CART - END =====');

        return redirect()->back()->with($type, $notification);
    }

    // 3. CẬP NHẬT SỐ LƯỢNG
    public function update(Request $request)
    {
        Log::info('===== UPDATE CART ITEM - START =====');
        Log::info('Update request', [
            'cart_item_id' => $request->id,
            'new_quantity' => $request->quantity
        ]);

        if ($request->id && $request->quantity) {
            $cartItem = CartItem::find($request->id);
            
            if ($cartItem) {
                Log::info('Cart item found', [
                    'cart_item_id' => $cartItem->id,
                    'product_id' => $cartItem->id_san_pham,
                    'old_quantity' => $cartItem->so_luong,
                    'is_flash_sale' => $cartItem->is_flash_sale
                ]);

                // Cập nhật số lượng
                $cartItem->so_luong = $request->quantity;
                $cartItem->save();

                Log::info('Quantity updated', ['new_quantity' => $cartItem->so_luong]);

                // Tính lại tổng tiền giỏ hàng
                $cart = Cart::with('items.product')->find($cartItem->id_gio_hang);
                $newCartTotal = 0;
                $totalQuantity = $cart->items->count();

                Log::info('Recalculating cart total', [
                    'cart_id' => $cart->id,
                    'total_items' => $totalQuantity
                ]);

                foreach ($cart->items as $item) {
                    $itemPrice = $item->final_price;
                    $itemQuantity = $item->so_luong;
                    $itemTotal = $itemPrice * $itemQuantity;
                    
                    Log::info('Cart item calculation', [
                        'item_id' => $item->id,
                        'product_id' => $item->id_san_pham,
                        'is_flash_sale' => $item->is_flash_sale,
                        'final_price' => $itemPrice,
                        'quantity' => $itemQuantity,
                        'item_total' => $itemTotal
                    ]);

                    $newCartTotal += $itemTotal;
                }

                // Tính tiền riêng item đó
                $itemTotal = $cartItem->final_price * $cartItem->so_luong;

                Log::info('Update completed', [
                    'updated_item_total' => $itemTotal,
                    'new_cart_total' => $newCartTotal,
                    'cart_count' => $totalQuantity
                ]);
                Log::info('===== UPDATE CART ITEM - END =====');

                return response()->json([
                    'success' => true,
                    'item_total' => number_format($itemTotal) . 'đ',
                    'cart_total' => number_format($newCartTotal) . ' VNĐ',
                    'cart_count' => $totalQuantity,
                ]);
            } else {
                Log::error('Cart item not found', ['cart_item_id' => $request->id]);
            }
        } else {
            Log::error('Invalid request data', [
                'id' => $request->id,
                'quantity' => $request->quantity
            ]);
        }

        Log::info('===== UPDATE CART ITEM - FAILED =====');
        return response()->json(['success' => false]);
    }

    // 4. XÓA KHỎI GIỎ
    public function remove($id)
    {
        Log::info('===== REMOVE FROM CART - START =====');
        Log::info('Remove cart item', ['cart_item_id' => $id]);

        CartItem::destroy($id);

        Log::info('Cart item removed successfully');
        Log::info('===== REMOVE FROM CART - END =====');

        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ!');
    }

    // 5. MÃ GIẢM GIÁ
    public function checkCoupon(Request $request)
    {
        Log::info('===== CHECK COUPON - START =====');
        Log::info('Coupon check request', [
            'user_id' => Auth::id(),
            'coupon_code' => $request->input('coupon_code'),
            'total_cart' => $request->input('total_cart')
        ]);

        $code = $request->input('coupon_code');
        $totalCart = $request->input('total_cart');
        
        $coupon = MaGiamGia::where('ma_code', $code)->first();
        
        if (!$coupon) {
            Log::warning('Coupon not found', ['code' => $code]);
            return response()->json(['status' => false, 'message' => 'Mã giảm giá không tồn tại!']);
        }

        Log::info('Coupon found', [
            'coupon_id' => $coupon->id,
            'status' => $coupon->trang_thai,
            'start_date' => $coupon->ngay_bat_dau,
            'end_date' => $coupon->ngay_ket_thuc,
            'quantity' => $coupon->so_luong,
            'used' => $coupon->da_su_dung
        ]);

        if ($coupon->trang_thai == 0) {
            Log::warning('Coupon is locked');
            return response()->json(['status' => false, 'message' => 'Mã giảm giá này đang bị khóa!']);
        }

        $now = Carbon::now();
        if ($now < $coupon->ngay_bat_dau) {
            Log::warning('Coupon not started yet');
            return response()->json(['status' => false, 'message' => 'Mã giảm giá chưa đến đợt áp dụng!']);
        }
        if ($now > $coupon->ngay_ket_thuc) {
            Log::warning('Coupon expired');
            return response()->json(['status' => false, 'message' => 'Mã giảm giá đã hết hạn!']);
        }

        if ($coupon->so_luong <= $coupon->da_su_dung) {
            Log::warning('Coupon out of stock');
            return response()->json(['status' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng!']);
        }

        $daDung = DB::table('lich_su_dung_ma')
            ->where('id_nguoi_dung', Auth::id())
            ->where('id_ma_giam_gia', $coupon->id)
            ->exists();

        if ($daDung) {
            Log::warning('User already used this coupon', [
                'user_id' => Auth::id(),
                'coupon_id' => $coupon->id
            ]);
            return response()->json(['status' => false, 'message' => 'Bạn đã sử dụng mã này rồi, không thể dùng lại!']);
        }

        if ($coupon->don_hang_toi_thieu > 0 && $totalCart < $coupon->don_hang_toi_thieu) {
            $thieu = number_format($coupon->don_hang_toi_thieu - $totalCart);
            Log::warning('Order total too low', [
                'required' => $coupon->don_hang_toi_thieu,
                'current' => $totalCart,
                'short' => $thieu
            ]);
            return response()->json([
                'status' => false,
                'message' => "Đơn hàng cần mua thêm {$thieu}đ để dùng mã này!",
            ]);
        }

        $so_tien_giam = 0;
        if ($coupon->loai_giam_gia == 'fixed') {
            $so_tien_giam = $coupon->gia_tri_giam;
        } elseif ($coupon->loai_giam_gia == 'percent') {
            $so_tien_giam = ($totalCart * $coupon->gia_tri_giam) / 100;
            if ($coupon->giam_toi_da > 0 && $so_tien_giam > $coupon->giam_toi_da) {
                $so_tien_giam = $coupon->giam_toi_da;
            }
        }

        if ($so_tien_giam > $totalCart) {
            $so_tien_giam = $totalCart;
        }

        Log::info('Coupon applied successfully', [
            'coupon_code' => $coupon->ma_code,
            'discount_amount' => $so_tien_giam
        ]);
        Log::info('===== CHECK COUPON - END =====');

        return response()->json([
            'status' => true,
            'message' => 'Áp dụng mã giảm giá thành công!',
            'discount_amount' => $so_tien_giam,
            'coupon_code' => $coupon->ma_code,
            'coupon_id' => $coupon->id,
        ]);
    }
}