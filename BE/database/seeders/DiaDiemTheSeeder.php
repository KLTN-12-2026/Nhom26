<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiaDiemTheSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dia_diem_thes')->insert([
            // 1. Bà Nà Hills: Núi rừng (2), Check-in (4), Du lịch gia đình (9)
            ['ma_dia_diem' => 1, 'ma_the' => 2],
            ['ma_dia_diem' => 1, 'ma_the' => 4],
            ['ma_dia_diem' => 1, 'ma_the' => 9],
            // 2. Sơn Trà: Biển đảo (1), Di sản (3), Tâm linh (8)
            ['ma_dia_diem' => 2, 'ma_the' => 1],
            ['ma_dia_diem' => 2, 'ma_the' => 3],
            ['ma_dia_diem' => 2, 'ma_the' => 8],
            // 3. Ngũ Hành Sơn: Di sản (3), Check-in (4), Tâm linh (8)
            ['ma_dia_diem' => 3, 'ma_the' => 3],
            ['ma_dia_diem' => 3, 'ma_the' => 4],
            ['ma_dia_diem' => 3, 'ma_the' => 8],
            // 4. Cầu Rồng: Check-in (4), Cuộc sống về đêm (10)
            ['ma_dia_diem' => 4, 'ma_the' => 4],
            ['ma_dia_diem' => 4, 'ma_the' => 10],
            // 5. Bãi biển Mỹ Khê: Biển đảo (1), Thể thao (7), Nghỉ dưỡng (6)
            ['ma_dia_diem' => 5, 'ma_the' => 1],
            ['ma_dia_diem' => 5, 'ma_the' => 6],
            ['ma_dia_diem' => 5, 'ma_the' => 7],
            // 6. Chợ Hàn: Ẩm thực (5), Check-in (4)
            ['ma_dia_diem' => 6, 'ma_the' => 4],
            ['ma_dia_diem' => 6, 'ma_the' => 5],
            // 7. Bảo Tàng Chăm: Di sản (3), Check-in (4)
            ['ma_dia_diem' => 7, 'ma_the' => 3],
            ['ma_dia_diem' => 7, 'ma_the' => 4],
            // 8. Núi Thần Tài: Núi rừng (2), Nghỉ dưỡng (6), Du lịch gia đình (9)
            ['ma_dia_diem' => 8, 'ma_the' => 2],
            ['ma_dia_diem' => 8, 'ma_the' => 6],
            ['ma_dia_diem' => 8, 'ma_the' => 9],
            // 9. Phố Cổ Hội An: Di sản (3), Check-in (4), Ẩm thực (5), Cuộc sống về đêm (10)
            ['ma_dia_diem' => 9, 'ma_the' => 3],
            ['ma_dia_diem' => 9, 'ma_the' => 4],
            ['ma_dia_diem' => 9, 'ma_the' => 5],
            ['ma_dia_diem' => 9, 'ma_the' => 10],
            // 10. Rừng Dừa Bảy Mẫu: Check-in (4), Du lịch gia đình (9)
            ['ma_dia_diem' => 10, 'ma_the' => 4],
            ['ma_dia_diem' => 10, 'ma_the' => 9],
        ]);
    }
}
