<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichSuDungMa extends Model
{
    use HasFactory;

    protected $table = 'lich_su_dung_ma';

    protected $fillable = [
        'id_ma_giam_gia',
        'id_nguoi_dung',
        'id_don_hang',
    ];

    public function maGiamGia()
    {
        return $this->belongsTo(MaGiamGia::class, 'id_ma_giam_gia');
    }
}