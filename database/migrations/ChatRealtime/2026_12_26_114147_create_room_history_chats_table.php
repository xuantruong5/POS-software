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
        Schema::create('room_history_chats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_room_client'); // Phòng chat            
            $table->unsignedBigInteger('id_sender');  // ID người gửi tin nhắn
            $table->integer('sender_type'); // Loại người gửi: 1 - Khách hàng, 2 - Nhân viên, 3 - Admin, 4 - Chatbot
            $table->text('message')->nullable(); // Nội dung tin nhắn
            $table->integer('message_type')->default(1); // Loại tin nhắn: 1 - Văn bản, 2 - Hình ảnh, 3 - File, 4 - Sản phẩm
            $table->unsignedBigInteger('id_product')->nullable(); // ID sản phẩm được chia sẻ trong đoạn chat
            // Lưu thông tin sản phẩm tại thời điểm chia sẻ
            $table->json('product_snapshot')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_history_chats');
    }
};
