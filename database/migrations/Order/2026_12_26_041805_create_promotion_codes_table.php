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
        Schema::create('promotion_codes', function (Blueprint $table) {
            $table->id();
            // Store and branch information
            $table->integer('id_store')->nullable()->comment('ID cửa hàng áp dụng khuyến mãi');
            $table->integer('id_branch')->nullable()->comment('ID chi nhánh áp dụng khuyến mãi');
            $table->integer('is_store')->default(0)->comment('Phạm vi áp dụng: 0 chi nhánh, 1 toàn cửa hàng');
            $table->integer('id_user')->nullable()->comment('ID người tạo mã khuyến mãi');

            // Promotion information
            $table->string('code')->unique()->comment('Mã khuyến mãi');
            $table->text('description')->nullable()->comment('Mô tả chương trình khuyến mãi');

            // Discount information
            $table->integer('discount_type')->default(0)->comment('Loại giảm giá: 0 giảm theo phần trăm, 1 giảm theo số tiền');
            $table->integer('discount_value')->default(0)->comment('Giá trị giảm giá');
            $table->integer('max_discount')->nullable()->comment('Số tiền giảm tối đa');

            // Usage information
            $table->integer('quantity')->default(0)->comment('Tổng số lượng mã khuyến mãi');
            $table->integer('used_quantity')->default(0)->comment('Số lượng mã đã được sử dụng');

            // Promotion validity period
            $table->timestamp('start_at')->nullable()->comment('Thời gian bắt đầu khuyến mãi');
            $table->timestamp('end_at')->nullable()->comment('Thời gian kết thúc khuyến mãi');

            // Status
            $table->integer('status')->default(1)->comment('Trạng thái: 1 hoạt động, 0 không hoạt động');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_codes');
    }
};
