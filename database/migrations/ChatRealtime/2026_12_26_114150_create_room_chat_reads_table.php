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
        Schema::create('room_chat_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_room_history_chat'); // Tin nhắn được đọc
            $table->unsignedBigInteger('id_user'); // ID tài khoản đọc tin nhắn
            $table->integer('user_type'); // Loại tài khoản: 1 - Khách hàng, 2 - Nhân viên, 3 - Admin, 4 - Chatbot
            $table->timestamp('seen_at')->nullable(); // Thời gian đọc tin nhắn
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_chat_reads');
    }
};
