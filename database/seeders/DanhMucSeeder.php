<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('danh_muc')->insert([
            ['ten_danh_muc' => 'Điện thoại'],
            ['ten_danh_muc' => 'Laptop'],
            ['ten_danh_muc' => 'Máy tính bảng'],
            ['ten_danh_muc' => 'Tai nghe'],
            ['ten_danh_muc' => 'Loa'],
            ['ten_danh_muc' => 'Chuột máy tính'],
            ['ten_danh_muc' => 'Bàn phím'],
            ['ten_danh_muc' => 'Màn hình'],
            ['ten_danh_muc' => 'Phụ kiện'],
            ['ten_danh_muc' => 'Thiết bị mạng']
        ]);
    }
}
