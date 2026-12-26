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
        Schema::create('room_clients', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); // Mã định danh duy nhất của phòng chat
            $table->integer('type')->default(1);  // Loại phòng: 1 - Cá nhân, 2 - Nhóm
            $table->integer('chat_type')->default(1);  // Loại chat: 1 - Nhân viên, 2 - Admin, 3 - Chatbot
            // Trạng thái: 1 - Đang hoạt động, 0 - Đã đóng
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_clients');
    }
};
