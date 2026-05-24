<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';

    protected $fillable = ['name', 'slug', 'parent_id','image', 'description', 'status'];
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id')->orderBy('sort_order', 'ASC');
    }

    // 2. Hàm cho Client: Chỉ lấy con đang BẬT
    public function childrenActive()
    {
        return $this->children()->where('status', 1);
    }

    // 3. Hàm Cha: Chuẩn rồi
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    // 4. Đệ quy: Tùy mục đích mà gọi hàm trên
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }
    public static function getStatusList()
    {
        return [
            self::STATUS_ACTIVE => [
                'name' => 'Hoạt động',
                'class' => 'status-active',
                'icon' => 'fa-check-circle',
            ],
            self::STATUS_INACTIVE => [
                'name' => 'Tạm dừng',
                'class' => 'status-inactive',
                'icon' => 'fa-times-circle',
            ],
        ];
    }

    public function statusInfo()
    {
        $statusList = self::getStatusList();
        return $statusList[$this->status] ?? [
            'name' => 'N/A',
            'class' => 'status-unknown',
            'icon' => 'fa-question-circle',
        ];
    }
    public function products()
    {
        // Khai báo: Một Hãng có nhiều Sản phẩm
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
    protected static function boot()
    {
        parent::boot();

        // Sự kiện xảy ra trước khi một bản ghi bị xóa
        static::deleting(function ($category) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
        });
    }
}