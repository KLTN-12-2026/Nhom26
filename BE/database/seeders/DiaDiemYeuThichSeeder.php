<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemYeuThichSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dia_diem_yeu_thichs')->insert([
            ['ma_nguoi_dung' => 4,  'ma_dia_diem' => 1,  'ngay_luu' => now()->subDays(20)],
            ['ma_nguoi_dung' => 4,  'ma_dia_diem' => 2,  'ngay_luu' => now()->subDays(18)],
            ['ma_nguoi_dung' => 5,  'ma_dia_diem' => 3,  'ngay_luu' => now()->subDays(15)],
            ['ma_nguoi_dung' => 5,  'ma_dia_diem' => 9,  'ngay_luu' => now()->subDays(12)],
            ['ma_nguoi_dung' => 8,  'ma_dia_diem' => 4,  'ngay_luu' => now()->subDays(10)],
            ['ma_nguoi_dung' => 8,  'ma_dia_diem' => 6,  'ngay_luu' => now()->subDays(8)],
            ['ma_nguoi_dung' => 9,  'ma_dia_diem' => 5,  'ngay_luu' => now()->subDays(7)],
            ['ma_nguoi_dung' => 10, 'ma_dia_diem' => 1,  'ngay_luu' => now()->subDays(6)],
            ['ma_nguoi_dung' => 10, 'ma_dia_diem' => 8,  'ngay_luu' => now()->subDays(5)],
            ['ma_nguoi_dung' => 12, 'ma_dia_diem' => 9,  'ngay_luu' => now()->subDays(4)],
            ['ma_nguoi_dung' => 16, 'ma_dia_diem' => 10, 'ngay_luu' => now()->subDays(3)],
            ['ma_nguoi_dung' => 17, 'ma_dia_diem' => 2,  'ngay_luu' => now()->subDays(2)],
        ]);
    }
}
