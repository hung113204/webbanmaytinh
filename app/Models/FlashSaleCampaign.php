<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSaleCampaign extends Model
{
    use HasFactory;
    protected $table = 'flash_sale_campaigns';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'status',
        'banner_url',
    ];
    public function items()
    {
        return $this->hasMany(FlashSaleItem::class, 'campaign_id');
    }
}