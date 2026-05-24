<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['ten_san_pham', 'slug', 'ma_sku', 'category_id', 'brand_id', 'gia_ban', 'gia_khuyen_mai', 'so_luong', 'luot_xem', 'anh_dai_dien', 'bao_hanh', 'qua_tang', 'tinh_nang', 'mo_ta', 'san_pham_moi', 'trang_thai'];

    protected $casts = [
        'san_pham_moi' => 'boolean',
        'trang_thai' => 'boolean',
    ];
    public function getRouteKeyName()
    {
        return 'slug';
    }
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            if ($product->ten_san_pham) {
                $product->slug = Str::slug($product->ten_san_pham);
            }
        });
    }
    // Quan hệ với Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // 1. Quan hệ với bảng Ảnh (product_images)
    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    // 2. Quan hệ với bảng Thông số (specifications)
    public function specification()
    {
        return $this->hasOne(Specification::class, 'product_id');
    }
    // Quan hệ với Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function getStockAvailableAttribute()
    {
        return $this->so_luong - $this->reserved;
    }
    // 1. Định nghĩa quan hệ với bảng Flash Sale Item
    public function flashSaleItem()
    {
        return $this->hasOne(FlashSaleItem::class, 'product_id');
    }

    // 2. HÀM TÍNH GIÁ THÔNG MINH (Smart Price)
    public function getGiaHienTaiAttribute()
    {
        // A. Check xem có Flash Sale nào đang chạy không
        $flashSale = $this->flashSaleItem()
            ->whereHas('campaign', function ($q) {
                $q->where('status', 'active')->where('start_time', '<=', now())->where('end_time', '>=', now());
            })
            ->first();
        if ($flashSale && $flashSale->sold_count < $flashSale->quantity_limit) {
            return $this->gia_khuyen_mai > 0 ? $this->gia_khuyen_mai : $this->gia_ban;
        }

        // B. Nếu không có Flash Sale -> Check giá khuyến mãi thường
        if ($this->gia_khuyen_mai > 0 && $this->gia_khuyen_mai < $this->gia_ban) {
            return $this->gia_khuyen_mai;
        }

        // C. Nếu không có gì hết -> Trả về giá gốc
        return $this->gia_ban;
    }
    public function getFlashSalePriceAttribute()
    {
        Log::info('Getting flash sale price for product', ['product_id' => $this->id]);

        $flashSaleItem = \App\Models\FlashSaleItem::where('product_id', $this->id)
            ->whereHas('campaign', function ($query) {
                $query->where('status', 'active')
                      ->where('start_time', '<=', now())
                      ->where('end_time', '>=', now());
            })
            ->first();

        if ($flashSaleItem) {
            Log::info('Flash sale found', [
                'product_id' => $this->id,
                'sale_price' => $flashSaleItem->sale_price,
                'sold_count' => $flashSaleItem->sold_count,
                'quantity_limit' => $flashSaleItem->quantity_limit
            ]);
            return $flashSaleItem->sale_price;
        }

        Log::warning('No active flash sale found', ['product_id' => $this->id]);
        return null;
    }

    /**
     * Kiểm tra xem có Flash Sale đang hoạt động không
     */
    public function hasActiveFlashSale()
    {
        $hasFlashSale = $this->flash_sale_price !== null;
        Log::info('Check has active flash sale', [
            'product_id' => $this->id,
            'has_flash_sale' => $hasFlashSale
        ]);
        return $hasFlashSale;
    }

    /**
     * Lấy thông tin Flash Sale Item
     */
    public function getActiveFlashSaleItem()
    {
        return \App\Models\FlashSaleItem::where('product_id', $this->id)
            ->whereHas('campaign', function ($query) {
                $query->where('status', 'active')
                      ->where('start_time', '<=', now())
                      ->where('end_time', '>=', now());
            })
            ->first();
    }

}