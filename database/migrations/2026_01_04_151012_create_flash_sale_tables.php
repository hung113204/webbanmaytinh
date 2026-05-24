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
        Schema::create('flash_sale_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Tên đợt sale (VD: Tuần lễ Laptop)');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('status', ['draft', 'active', 'inactive', 'finished'])
                  ->default('draft')
                  ->comment('Trạng thái chiến dịch');
            
            $table->string('banner_url')->nullable();
            
            $table->timestamps();
            $table->index(['start_time', 'end_time', 'status'], 'idx_fs_time_status');
        });

       
        Schema::create('flash_sale_items', function (Blueprint $table) {
            $table->id();
            
          
            $table->foreignId('campaign_id')
                  ->constrained('flash_sale_campaigns')
                  ->onDelete('cascade') 
                  ->comment('Thuộc đợt sale nào');
            $table->unsignedBigInteger('product_id')->comment('ID sản phẩm gốc');
            $table->decimal('flash_sale_price', 15, 2)->comment('Giá bán trong đợt sale');
            $table->decimal('original_price', 15, 2)->comment('Giá gốc lúc add vào');
            $table->integer('quantity_limit')->default(0)->comment('Số lượng cho phép bán (Thanh tiến độ)');
            $table->integer('sold_count')->default(0)->comment('Số lượng đã bán thực tế');
            $table->integer('position')->default(0)->comment('Thứ tự hiển thị ưu tiên');
            $table->timestamps();
            $table->index(['campaign_id', 'product_id'], 'idx_fs_camp_prod');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_sale_items');
        Schema::dropIfExists('flash_sale_campaigns');
    }
};