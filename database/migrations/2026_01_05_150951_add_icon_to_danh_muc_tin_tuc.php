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
    Schema::table('danh_muc_tin_tuc', function (Blueprint $table) {
        $table->string('icon')->nullable()->after('ten_danh_muc'); 
    });
}

public function down(): void
{
    Schema::table('danh_muc_tin_tuc', function (Blueprint $table) {
        $table->dropColumn('icon');
    });
}
};