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
        Schema::create('detail_room_clients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_room_client');
            $table->unsignedBigInteger('id_user'); // ID tài khoản tham gia phòng chat
            $table->integer('user_type'); // Loại tài khoản: 1 - Khách hàng, 2 - Nhân viên, 3 - Admin, 4 - Chatbot
            $table->timestamp('joined_at')->nullable();// Thời gian tham gia phòng chat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_room_clients');
    }
};
