<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. BẢNG ĐƠN HÀNG (Lưu thông tin chung)
        Schema::create('don_hangs', function (Blueprint $table) {
            $table->id(); // Tự động tạo khóa chính
            $table->unsignedBigInteger('id_nguoi_dung');
            $table->string('ma_don_hang', 50)->unique(); 
            $table->string('ten_nguoi_nhan');
            $table->string('email_nguoi_nhan'); 
            $table->string('so_dien_thoai_nguoi_nhan', 20);
            $table->string('dia_chi_giao_hang'); 
            $table->text('ghi_chu')->nullable(); 
            $table->decimal('tong_tien', 15, 0); 
            $table->string('phuong_thuc_thanh_toan')->default('cod'); 
            $table->integer('trang_thai_thanh_toan')->default(0); 
            $table->tinyInteger('trang_thai')->default(1); 
            
            $table->timestamps(); 
            $table->foreign('id_nguoi_dung')->references('id')->on('users')->onDelete('cascade');
        });
        Schema::create('chi_tiet_don_hangs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_don_hang');
            $table->unsignedBigInteger('id_san_pham');
            $table->integer('so_luong');
            $table->decimal('don_gia', 15, 0); 
            $table->decimal('thanh_tien', 15, 0); 
            $table->timestamps();
            $table->foreign('id_don_hang')->references('id')->on('don_hangs')->onDelete('cascade');
            $table->foreign('id_san_pham')->references('id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_don_hangs');
        Schema::dropIfExists('don_hangs');
    }
};