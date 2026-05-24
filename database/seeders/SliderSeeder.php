<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Slider; // Nhớ dòng này để gọi Model

class SliderSeeder extends Seeder
{
    public function run()
    {
        Slider::create([
            'name' => 'Banner Laptop Gaming',
            'image' => 'slider_main.jpg', 
            'link' => '#',
            'position' => 'main',
            'category_id' => null,
            'sort_order' => 1,
            'status' => 1
        ]);

        Slider::create([
            'name' => 'Hướng dẫn mua hàng',
            'image' => 'banner_right_top.jpg',
            'link' => '#',
            'position' => 'right_top',
            'category_id' => null,
            'sort_order' => 1,
            'status' => 1
        ]);
        Slider::create([
            'name' => 'Cảm nhận khách hàng',
            'image' => 'banner_right_bottom.jpg',
            'link' => '#',
            'position' => 'right_bottom',
            'category_id' => null,
            'sort_order' => 1,
            'status' => 1
        ]);
    }
}