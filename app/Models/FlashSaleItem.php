<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSaleItem extends Model
{
    use HasFactory;

    protected $table = 'flash_sale_items';

    protected $fillable = [
        'campaign_id',
        'product_id',
        'flash_sale_price',
        'original_price',
        'quantity_limit',
        'sold_count',
        'position',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function campaign()
    {
        return $this->belongsTo(FlashSaleCampaign::class, 'campaign_id');
    }
}