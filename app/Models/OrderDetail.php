<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = 'chi_tiet_don_hangs';

    protected $fillable = [
        'id_don_hang',
        'id_san_pham',
        'so_luong',
        'don_gia',
        'thanh_tien',
        'is_flash_sale'
    ];
    public function product() {
        return $this->belongsTo(Product::class, 'id_san_pham');
    }
}