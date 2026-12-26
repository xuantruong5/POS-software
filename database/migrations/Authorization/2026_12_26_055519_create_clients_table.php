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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150)->comment('Họ và tên khách hàng');
            $table->string('email', 150)->unique()->comment('Địa chỉ email');
            $table->string('phone_number', 20)->nullable()->unique()->comment('Số điện thoại');
            $table->string('password')->comment('Mật khẩu đã mã hóa');
            $table->string('avatar')->nullable()->comment('Ảnh đại diện');
            $table->integer('gender')->default(0)->comment('0: Nam, 1: Nữ, 2: Khác');
            $table->string('address', 255)->nullable()->comment('Địa chỉ khách hàng');

            $table->string('hash_reset')->nullable()->comment('Mã xác thực đặt lại mật khẩu');
            $table->string('hash_active')->nullable()->comment('Mã xác thực kích hoạt tài khoản');
            $table->integer('is_active')->default(1);

            $table->boolean('is_block')->default(0)->comment('0: Không bị khóa, 1: Bị khóa');
            $table->tinyInteger('status')->default(1)->comment('1: Hoạt động, 0: Ngừng hoạt động');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
