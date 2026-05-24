<?php

namespace Database\Seeders;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tạo tài khoản ADMIN xịn
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'), // Mật khẩu là 123456
            
            // Các cột Tiếng Việt mới sửa
            'id_vai_tro' => 1,      // 1: Admin
            'so_dien_thoai' => '0912345678',
            'dia_chi' => 'Hà Nội, Việt Nam',
            'gioi_tinh' => 1,       // 1: Nam
            
            'status' => 1,          
            'activation_token' => null,
        ]);
        User::create([
            'name' => 'Khách Mua Hàng',
            'email' => 'khach@gmail.com',
            'password' => Hash::make('123456'),
            
            'id_vai_tro' => 2,      
            'so_dien_thoai' => '0988888888',
            'status' => 1,
        ]);
        
        echo "Đã tạo xong tài khoản Admin (admin@gmail.com) và Khách (khach@gmail.com)! \n";
    }
}