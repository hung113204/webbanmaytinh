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
        Schema::create('token_dang_nhap', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_nguoi_dung'); // Liên kết với users.id
        $table->string('token');
        $table->dateTime('ngay_het_han');
        $table->timestamps();

        // Khóa ngoại: Xóa user thì xóa luôn token
        $table->foreign('id_nguoi_dung')->references('id')->on('users')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('token_dang_nhap');
    }
};