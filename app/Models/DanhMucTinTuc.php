<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanhMucTinTuc extends Model
{
    use HasFactory;
    protected $table = 'danh_muc_tin_tuc';
    protected $fillable = [
        'ten_danh_muc',
        'slug',
        'icon',
        'parent_id',   
        'thu_tu',       
        'mo_ta',        
        'hinh_anh',     
        'trang_thai',   
    ];
    public function parent()
    {
        return $this->belongsTo(DanhMucTinTuc::class, 'parent_id', 'id');
    }
    public function children()
    {
        return $this->hasMany(DanhMucTinTuc::class, 'parent_id', 'id')
                    ->orderBy('thu_tu', 'asc');
    }

    public function tinTuc()
    {
        return $this->hasMany(News::class, 'id_danh_muc_tin_tuc', 'id');
    }

  
    public function scopeActive($query)
    {
        return $query->where('trang_thai', 1);
    }
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}