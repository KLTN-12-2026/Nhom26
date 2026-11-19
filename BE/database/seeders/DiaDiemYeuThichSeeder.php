<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemYeuThichSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('dia_diem_yeu_thichs')->insert([
            ['ma_nguoi_dung' => 21, 'ma_dia_diem' => 1,  'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(20)],
            ['ma_nguoi_dung' => 21, 'ma_dia_diem' => 2,  'created_at' => $now->copy()->subDays(18), 'updated_at' => $now->copy()->subDays(18)],
            ['ma_nguoi_dung' => 22, 'ma_dia_diem' => 3,  'created_at' => $now->copy()->subDays(15), 'updated_at' => $now->copy()->subDays(15)],
            ['ma_nguoi_dung' => 22, 'ma_dia_diem' => 9,  'created_at' => $now->copy()->subDays(12), 'updated_at' => $now->copy()->subDays(12)],
            ['ma_nguoi_dung' => 23, 'ma_dia_diem' => 4,  'created_at' => $now->copy()->subDays(10), 'updated_at' => $now->copy()->subDays(10)],
            ['ma_nguoi_dung' => 23, 'ma_dia_diem' => 6,  'created_at' => $now->copy()->subDays(8),  'updated_at' => $now->copy()->subDays(8)],
            ['ma_nguoi_dung' => 24, 'ma_dia_diem' => 5,  'created_at' => $now->copy()->subDays(7),  'updated_at' => $now->copy()->subDays(7)],
            ['ma_nguoi_dung' => 25, 'ma_dia_diem' => 1,  'created_at' => $now->copy()->subDays(6),  'updated_at' => $now->copy()->subDays(6)],
            ['ma_nguoi_dung' => 25, 'ma_dia_diem' => 8,  'created_at' => $now->copy()->subDays(5),  'updated_at' => $now->copy()->subDays(5)],
            ['ma_nguoi_dung' => 26, 'ma_dia_diem' => 9,  'created_at' => $now->copy()->subDays(4),  'updated_at' => $now->copy()->subDays(4)],
            ['ma_nguoi_dung' => 27, 'ma_dia_diem' => 10, 'created_at' => $now->copy()->subDays(3),  'updated_at' => $now->copy()->subDays(3)],
            ['ma_nguoi_dung' => 28, 'ma_dia_diem' => 2,  'created_at' => $now->copy()->subDays(2),  'updated_at' => $now->copy()->subDays(2)],
        ]);
    }
}
