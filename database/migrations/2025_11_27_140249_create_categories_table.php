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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();                    
            $table->unsignedInteger('sort_order')->default(999);   
            $table->boolean('is_featured')->default(false);       
            $table->tinyInteger('status')->default(1);              
            $table->text('description')->nullable();               
            $table->timestamps();
            $table->index('sort_order');
            $table->index('is_featured'); // tăng tốc độ query
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};