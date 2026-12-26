<?php

namespace Database\Seeders\Authorization;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clients')->truncate();

        DB::table('clients')->insert([
            // =========================
            // KHÁCH HÀNG 1
            // =========================
            [
                'full_name' => 'Nguyễn Văn An',
                'email' => 'an@gmail.com',
                'phone_number' => '0905123456',
                'password' => Hash::make('123456'),
                'avatar' => null,
                'gender' => 0,
                'address' => 'Hải Châu, Đà Nẵng',
                'hash_reset' => null,
                'hash_active' => null,
                'is_active' => 1,
                'is_block' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // =========================
            // KHÁCH HÀNG 2
            // =========================
            [
                'full_name' => 'Trần Thị Bình',
                'email' => 'binh@gmail.com',
                'phone_number' => '0905987654',
                'password' => Hash::make('123456'),
                'avatar' => null,
                'gender' => 1,
                'address' => 'Thanh Khê, Đà Nẵng',
                'hash_reset' => null,
                'hash_active' => null,
                'is_active' => 1,
                'is_block' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
