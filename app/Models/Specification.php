<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specification extends Model
{
    protected $fillable = [
        'product_id', 'cpu', 'ram', 'o_cung', 'card_do_hoa', 
        'man_hinh', 'pin', 'trong_luong', 'camera','cong_ket_noi','he_dieu_hanh'
    ];
}