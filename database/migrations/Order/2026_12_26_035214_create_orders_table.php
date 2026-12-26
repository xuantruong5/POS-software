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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Thông tin đơn hàng
            $table->integer('id_store')->nullable()->comment('ID cửa hàng');
            $table->integer('id_branch')->nullable()->comment('ID chi nhánh');
            $table->integer('id_user')->nullable()->comment('ID người dùng đặt hàng , nhân viên bán hàng');
            $table->integer('id_customer')->nullable()->comment('ID khách hàng, khách tự đặt hoặc nhân viên gán cho khách');
            $table->integer('id_promotion')->nullable()->comment('ID chương trình khuyến mãi');
            $table->string('order_code')->unique()->comment('Mã đơn hàng');

            // Thông tin tiền hàng
            $table->integer('total_amount')->default(0)->comment('Tổng tiền hàng trước giảm giá và thuế');
            $table->integer('discount_amount')->default(0)->comment('Tổng tiền được giảm giá');
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('Thuế suất VAT mặc định (%)');
            $table->integer('tax_amount')->default(0)->comment('Tổng tiền thuế VAT');
            $table->integer('shipping_fee')->default(0)->comment('Phí vận chuyển');
            $table->integer('actual_received')->default(0)->comment('Số tiền thực tế cửa hàng nhận được');

            $table->string('payment_method')->default('cash')->comment('Phương thức thanh toán: cash, mb_bank, vnpay');
            $table->integer('is_payment')->default(0)->comment('Trạng thái thanh toán: 0 chưa thanh toán, 1 đã thanh toán, 2 thất bại, 3 đã hoàn tiền, 4 đang chờ');
            $table->string('transaction_code')->nullable()->comment('Mã giao dịch thanh toán');
            $table->timestamp('paid_at')->nullable()->comment('Thời gian thanh toán');


            $table->integer('delivery_type')->default(0)->comment('Hình thức nhận hàng: 0 tại cửa hàng, 1 giao hàng');
            $table->integer('delivery_status')->default(0)->comment('Trạng thái giao hàng: 0 chưa giao, 1 đang giao, 2 đã giao, 3 giao thất bại, 4 đã hoàn hàng');
            $table->string('receiver_name')->nullable()->comment('Tên người nhận hàng');
            $table->string('receiver_phone', 20)->nullable()->comment('Số điện thoại người nhận');
            $table->text('shipping_address')->nullable()->comment('Địa chỉ giao hàng');
            $table->text('shipping_note')->nullable()->comment('Ghi chú giao hàng');
            $table->string('shipping_provider')->nullable()->comment('Đơn vị vận chuyển');
            $table->string('tracking_code')->nullable()->comment('Mã vận đơn');
            $table->timestamp('estimated_delivery_at')->nullable()->comment('Thời gian giao hàng dự kiến');

             $table->integer('status')->default(0)->comment('Trạng thái đơn hàng: 0 đã xác nhận, 1 đang xử lý, 2 hoàn thành, 3 đã hủy');
            // Ghi chú
            $table->longText('note')->nullable()->comment('Ghi chú đơn hàng');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
