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
        Schema::create('room_chat_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_room_history_chat');
            $table->string('file_name'); // Tên file gốc
            $table->string('file_path'); // Đường dẫn lưu file trong Storage
            $table->string('file_type');  // Loại file: image/jpeg, image/png, application/pdf...
            $table->unsignedBigInteger('file_size')->default(0); // Dung lượng file tính bằng byte
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_chat_attachments');
    }
};
