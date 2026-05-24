<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = 'don_hangs';
    protected $fillable = ['id_nguoi_dung', 'ma_don_hang', 'ten_nguoi_nhan', 'email_nguoi_nhan', 'so_dien_thoai_nguoi_nhan', 'dia_chi_giao_hang', 'ghi_chu', 'coupon_code', 'so_tien_giam', 'tong_tien', 'phuong_thuc_thanh_toan', 'trang_thai_thanh_toan', 'trang_thai'];
    public function user()
    {
       
        return $this->belongsTo(User::class, 'id_nguoi_dung', 'id');
    }
    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'id_don_hang', 'id');
    }
}