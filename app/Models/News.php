<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'tin_tuc';

    protected $fillable = [
        'tieu_de',
        'slug',
        'tom_tat',
        'noi_dung',
        'hinh_anh',
        'id_danh_muc_tin_tuc', 
        'id_nguoi_dang',
        'luot_xem',
        'noi_bat',
        'trang_thai',
        'ngay_dang',
        'meta_title', 
        'meta_description' 
    ];
    public function category()
    {
        return $this->belongsTo(DanhMucTinTuc::class, 'id_danh_muc_tin_tuc', 'id');
    }
    public function author()
    {
        return $this->belongsTo(User::class, 'id_nguoi_dang');
    }
}