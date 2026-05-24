<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
class Brand extends Model
{
    protected $table = 'brands';
    protected $fillable = [
        'name',
        'slug',
        'image',
        'sort_order', 
        'is_featured',
        'status',
        'description',
    ];
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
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
        return $this->hasMany(Product::class, 'brand_id', 'id');
    }
}