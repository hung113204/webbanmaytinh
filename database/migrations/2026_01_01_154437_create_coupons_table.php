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
    Schema::create('ma_giam_gia', function (Blueprint $table) {
        $table->id();
        $table->string('ma_code', 50)->unique(); 
        $table->string('loai_giam_gia', 20)->default('money'); 
        $table->decimal('gia_tri_giam', 15, 0); 
        $table->decimal('don_hang_toi_thieu', 15, 0)->default(0); 
        $table->decimal('giam_toi_da', 15, 0)->nullable(); 
        $table->integer('so_luong')->default(0); 
        $table->integer('da_su_dung')->default(0); 
        $table->dateTime('ngay_bat_dau')->nullable();
        $table->dateTime('ngay_ket_thuc')->nullable();
        $table->tinyInteger('trang_thai')->default(1); 
        $table->timestamps();
    });
    Schema::create('lich_su_dung_ma', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_ma_giam_gia');
        $table->unsignedBigInteger('id_nguoi_dung');
        $table->unsignedBigInteger('id_don_hang');
        $table->timestamp('ngay_tao')->useCurrent();
        $table->foreign('id_ma_giam_gia')->references('id')->on('ma_giam_gia');
        $table->foreign('id_nguoi_dung')->references('id')->on('users');
        $table->foreign('id_don_hang')->references('id')->on('don_hangs');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_su_dung_ma');
        Schema::dropIfExists('ma_giam_gia');
    }
};