<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('id_vai_tro')->default(2)->after('password')->comment('1: Admin, 2: User');
            $table->string('so_dien_thoai', 10)->nullable()->after('name'); 
            $table->string('anh_dai_dien')->nullable()->after('so_dien_thoai'); 
            $table->string('dia_chi')->nullable()->after('anh_dai_dien'); 
            $table->tinyInteger('gioi_tinh')->nullable()->comment('1: Nam, 0: Nữ')->after('dia_chi'); 
            $table->date('ngay_sinh')->nullable()->after('gioi_tinh'); 
            $table->string('activation_token')->nullable()->after('remember_token');
            $table->boolean('status')->default(0)->comment('1: Hoạt động, 0: Chưa kích hoạt')->after('activation_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'id_vai_tro', 
                'so_dien_thoai', 
                'anh_dai_dien', 
                'dia_chi', 
                'gioi_tinh', 
                'ngay_sinh', 
                'activation_token', 
                'status', 
            ]);
        });
    }
};