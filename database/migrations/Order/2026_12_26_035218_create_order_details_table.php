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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            // Liên kết đơn hàng và sản phẩm
            $table->integer('id_order')->comment('ID đơn hàng');
            $table->integer('id_product_combo')->nullable()->comment('ID combo sản phẩm');
            $table->integer('id_product')->comment('ID sản phẩm');
            $table->integer('id_customer')->nullable()->comment('ID khách hàng');

            // Thông tin số lượng và giá bán
            $table->integer('quantity')->default(1)->comment('Số lượng sản phẩm');
            $table->integer('unit_price')->default(0)->comment('Đơn giá sản phẩm tại thời điểm đặt hàng');
            $table->integer('discount_amount')->default(0)->comment('Số tiền giảm giá sản phẩm');
            
            // Thông tin thuế
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('Thuế suất VAT sản phẩm (%)');
            $table->integer('tax_amount')->default(0)->comment('Tiền thuế của sản phẩm');

            // Thành tiền
            $table->integer('total_price')->default(0)->comment('Thành tiền sản phẩm sau giảm giá và thuế');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
