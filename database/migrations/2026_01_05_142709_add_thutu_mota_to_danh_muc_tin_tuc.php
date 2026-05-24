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
            if (!Schema::hasColumn('danh_muc_tin_tuc', 'thu_tu')) {
                $table->integer('thu_tu')->default(0)->after('slug'); 
            }
            if (!Schema::hasColumn('danh_muc_tin_tuc', 'mo_ta')) {
                $table->text('mo_ta')->nullable()->after('thu_tu'); 
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('danh_muc_tin_tuc', function (Blueprint $table) {
            $table->dropColumn(['thu_tu', 'mo_ta']);
        });
    }
};