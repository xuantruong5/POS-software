<?php

namespace Database\Seeders\Order;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromotionCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('promotion_codes')->truncate();
        DB::table('promotion_codes')->insert([
            [
                'id_store' => 1,
                'id_branch' => 1,
                'is_store' => 0,
                'id_user' => 1,
                'code' => 'SALE10',
                'description' => 'Giảm giá 10% cho đơn hàng',
                'discount_type' => 0,
                'discount_value' => 10,
                'max_discount' => 50000,
                'quantity' => 100,
                'used_quantity' => 0,
                'start_at' => now(),
                'end_at' => now()->addMonth(),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_store' => 1,
                'id_branch' => 1,
                'is_store' => 0,
                'id_user' => 1,
                'code' => 'GIAM50000',
                'description' => 'Giảm trực tiếp 50.000 VNĐ',
                'discount_type' => 1,
                'discount_value' => 50000,
                'max_discount' => null,
                'quantity' => 50,
                'used_quantity' => 0,
                'start_at' => now(),
                'end_at' => now()->addMonth(),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // =========================
        // KHUYẾN MÃI TOÀN CỬA HÀNG
        // =========================

        DB::table('promotion_codes')->insert([
            [
                'id_store' => 1,
                'id_branch' => null,
                'is_store' => 1,
                'id_user' => 1,
                'code' => 'SALE20',
                'description' => 'Giảm giá 20% trên toàn cửa hàng',
                'discount_type' => 0,
                'discount_value' => 20,
                'max_discount' => 100000,
                'quantity' => 200,
                'used_quantity' => 0,
                'start_at' => now(),
                'end_at' => now()->addMonth(),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_store' => 1,
                'id_branch' => null,
                'is_store' => 1,
                'id_user' => 1,
                'code' => 'GIAM100000',
                'description' => 'Giảm trực tiếp 100.000 VNĐ toàn cửa hàng',
                'discount_type' => 1,
                'discount_value' => 100000,
                'max_discount' => null,
                'quantity' => 100,
                'used_quantity' => 0,
                'start_at' => now(),
                'end_at' => now()->addMonth(),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
