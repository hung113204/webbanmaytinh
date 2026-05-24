<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CartItem extends Model
{
    use HasFactory;

    protected $table = 'chi_tiet_gio_hangs';
    protected $fillable = [
        'id_gio_hang', 
        'id_san_pham', 
        'so_luong','is_flash_sale'
    ];
    public function cart()
    {
        return $this->belongsTo(Cart::class, 'id_gio_hang');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_san_pham');
    }
    /**
     * Lấy giá cuối cùng của item này
     * - Nếu is_flash_sale = 1 => dùng giá Flash Sale
     * - Nếu is_flash_sale = 0 => dùng giá hiện tại
     */
    public function getFinalPriceAttribute()
    {
        Log::info('Getting final price for cart item', [
            'cart_item_id' => $this->id,
            'product_id' => $this->id_san_pham,
            'is_flash_sale' => $this->is_flash_sale,
            'quantity' => $this->so_luong
        ]);

        if ($this->is_flash_sale == 1) {
            $flashSalePrice = $this->product->flash_sale_price;
            $regularPrice = $this->product->gia_hien_tai;

            if ($flashSalePrice) {
                Log::info('Using flash sale price', [
                    'cart_item_id' => $this->id,
                    'flash_sale_price' => $flashSalePrice,
                    'regular_price' => $regularPrice
                ]);
                return $flashSalePrice;
            } else {
                Log::warning('Flash sale flag is ON but no flash sale price found, using regular price', [
                    'cart_item_id' => $this->id,
                    'regular_price' => $regularPrice
                ]);
                return $regularPrice;
            }
        }

        Log::info('Using regular price', [
            'cart_item_id' => $this->id,
            'regular_price' => $this->product->gia_hien_tai
        ]);
        
        return $this->product->gia_hien_tai;
    }

    /**
     * Tổng tiền của item này
     */
    public function getTotalPriceAttribute()
    {
        $total = $this->final_price * $this->so_luong;
        
        Log::info('Calculated total price for cart item', [
            'cart_item_id' => $this->id,
            'final_price' => $this->final_price,
            'quantity' => $this->so_luong,
            'total' => $total
        ]);

        return $total;
    }
}