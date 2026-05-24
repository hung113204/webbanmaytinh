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
        Schema::create('specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained('products')->onDelete('cascade');
            $table->string('cpu')->nullable(); 
            $table->string('ram')->nullable(); 
            $table->string('o_cung')->nullable(); 
            $table->string('card_do_hoa')->nullable(); 
            $table->string('man_hinh')->nullable(); 
            $table->string('pin')->nullable(); 
            $table->string('trong_luong')->nullable(); 
            $table->string('camera')->nullable(); 
            $table->text('cong_ket_noi')->nullable(); 
            $table->string('he_dieu_hanh')->nullable(); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specifications');
    }
};