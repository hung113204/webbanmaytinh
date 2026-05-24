<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MaGiamGia extends Model
{
    use HasFactory;
    protected $table = 'ma_giam_gia';
    protected $fillable = [
        'ma_code',
        'loai_giam_gia',
        'gia_tri_giam',
        'don_hang_toi_thieu',
        'giam_toi_da',
        'so_luong',
        'da_su_dung',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'trang_thai',
    ];

    protected $casts = [
        'ngay_bat_dau' => 'datetime',
        'ngay_ket_thuc' => 'datetime',
    ];

    public function lichSuSuDung()
    {
        return $this->hasMany(LichSuDungMa::class, 'id_ma_giam_gia');
    }

    public function conHieuLuc(): bool
    {
        $now = Carbon::now();

        return $this->trang_thai == 1
            && $this->ngay_bat_dau <= $now
            && $this->ngay_ket_thuc >= $now
            && $this->da_su_dung < $this->so_luong;
    }
}