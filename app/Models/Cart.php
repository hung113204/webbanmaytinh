<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'gio_hangs'; // Khai báo tên bảng cho nó biết
    
    // Chỉ cho phép điền id_nguoi_dung (bảo mật)
    protected $fillable = ['id_nguoi_dung'];

    // --- LIÊN KẾT: 1 Giỏ hàng thì có nhiều Sản phẩm bên trong ---
    public function items()
    {
        return $this->hasMany(CartItem::class, 'id_gio_hang');
    }
}