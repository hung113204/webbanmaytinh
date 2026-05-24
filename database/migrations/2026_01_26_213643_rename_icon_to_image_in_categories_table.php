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
    Schema::table('categories', function (Blueprint $table) {
        // Thêm cột image kiểu string, cho phép null, đặt sau cột slug
        $table->string('image')->nullable()->after('slug');
    });
}

public function down(): void
{
    Schema::table('categories', function (Blueprint $table) {
        // Xóa cột image nếu rollback
        $table->dropColumn('image');
    });
}
};