<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TuyenDiemTourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tuyen_diem_tours')->insert([
            // Tour 1: Bà Nà Hills
            ['id' => 1,  'ma_tour' => 1,  'ma_dia_diem' => 1,  'thu_tu' => 1],
            // Tour 2: Đà Nẵng - Ngũ Hành Sơn - Hội An
            ['id' => 2,  'ma_tour' => 2,  'ma_dia_diem' => 3,  'thu_tu' => 1],
            ['id' => 3,  'ma_tour' => 2,  'ma_dia_diem' => 9,  'thu_tu' => 2],
            // Tour 3: Combo Bà Nà Hills
            ['id' => 4,  'ma_tour' => 3,  'ma_dia_diem' => 1,  'thu_tu' => 1],
            // Tour 4: Du thuyền Sông Hàn
            ['id' => 5,  'ma_tour' => 4,  'ma_dia_diem' => 4,  'thu_tu' => 1],
            // Tour 5: Mỹ Sơn - Hội An
            ['id' => 6,  'ma_tour' => 5,  'ma_dia_diem' => 7,  'thu_tu' => 1],
            ['id' => 7,  'ma_tour' => 5,  'ma_dia_diem' => 9,  'thu_tu' => 2],
            // Tour 6: Cù Lao Chàm
            ['id' => 8,  'ma_tour' => 6,  'ma_dia_diem' => 5,  'thu_tu' => 1],
            // Tour 7: Sơn Trà Trekking
            ['id' => 9,  'ma_tour' => 7,  'ma_dia_diem' => 2,  'thu_tu' => 1],
            // Tour 8: SUP Mỹ Khê
            ['id' => 10, 'ma_tour' => 8,  'ma_dia_diem' => 5,  'thu_tu' => 1],
            // Tour 9: Rừng Dừa Bảy Mẫu
            ['id' => 11, 'ma_tour' => 9,  'ma_dia_diem' => 10, 'thu_tu' => 1],
            ['id' => 12, 'ma_tour' => 9,  'ma_dia_diem' => 9,  'thu_tu' => 2],
            // Tour 10: Lặn biển
            ['id' => 13, 'ma_tour' => 10, 'ma_dia_diem' => 5,  'thu_tu' => 1],
            // Thêm các điểm kết hợp cho tour
            ['id' => 14, 'ma_tour' => 1,  'ma_dia_diem' => 4,  'thu_tu' => 2],
            ['id' => 15, 'ma_tour' => 2,  'ma_dia_diem' => 6,  'thu_tu' => 3],
        ]);
    }
}
