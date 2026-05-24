<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tin_tuc', function (Blueprint $table) {
            $table->id(); 

         
            $table->string('tieu_de');
            $table->string('slug')->unique(); 
            $table->text('tom_tat')->nullable(); 
            $table->longText('noi_dung')->nullable();
            $table->string('hinh_anh')->nullable();
            $table->unsignedBigInteger('id_danh_muc_tin_tuc')->nullable();
            $table->foreign('id_danh_muc_tin_tuc')->references('id')->on('danh_muc_tin_tuc')->onDelete('set null');
            $table->unsignedBigInteger('id_nguoi_dang')->nullable();
            $table->integer('luot_xem')->default(0);
            $table->tinyInteger('noi_bat')->default(0); 
            $table->tinyInteger('trang_thai')->default(1); 
            $table->dateTime('ngay_dang')->nullable(); 
            $table->timestamps(); 
        });
    }

    public function down()
    {
        Schema::dropIfExists('tin_tuc');
    }
};