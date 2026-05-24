<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('ten_san_pham')->unique();
            $table->string('slug')->nullable()->unique();
            $table->string('ma_sku')->nullable()->index(); 
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->integer('gia_ban')->index();
            $table->integer('gia_khuyen_mai')->default(0); // cứ ko nhập mặc định là 0
            $table->integer('so_luong')->default(0);
            $table->integer('luot_xem')->default(0);
            $table->string('anh_dai_dien')->nullable();
            $table->string('bao_hanh')->nullable();
            $table->text('qua_tang')->nullable();
            $table->text('tinh_nang')->nullable();
            $table->text('mo_ta')->nullable();
            $table->boolean('san_pham_moi')->default(0); 
            $table->boolean('trang_thai')->default(1); 

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};