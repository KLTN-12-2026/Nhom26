<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoThichDuKhachSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('so_thich_du_khachs')->insert([
            // User 4 (Nam)
            ['ma_nguoi_dung' => 4,  'ma_the' => 1,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 4,  'ma_the' => 4,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 4,  'ma_the' => 5,  'muc_do_uu_tien' => 4],
            // User 5 (Bình)
            ['ma_nguoi_dung' => 5,  'ma_the' => 2,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 5,  'ma_the' => 3,  'muc_do_uu_tien' => 4],
            ['ma_nguoi_dung' => 5,  'ma_the' => 6,  'muc_do_uu_tien' => 5],
            // User 8 (Hà)
            ['ma_nguoi_dung' => 8,  'ma_the' => 3,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 8,  'ma_the' => 5,  'muc_do_uu_tien' => 5],
            // User 9 (Huy)
            ['ma_nguoi_dung' => 9,  'ma_the' => 7,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 9,  'ma_the' => 1,  'muc_do_uu_tien' => 4],
            // User 10 (Phương)
            ['ma_nguoi_dung' => 10, 'ma_the' => 4,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 10, 'ma_the' => 6,  'muc_do_uu_tien' => 4],
            // User 12 (Linh)
            ['ma_nguoi_dung' => 12, 'ma_the' => 6,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 12, 'ma_the' => 9,  'muc_do_uu_tien' => 5],
            // User 16 (Bảo)
            ['ma_nguoi_dung' => 16, 'ma_the' => 10, 'muc_do_uu_tien' => 5],
            // User 17 (Mai)
            ['ma_nguoi_dung' => 17, 'ma_the' => 8,  'muc_do_uu_tien' => 5],
            // User 18 (Thắng)
            ['ma_nguoi_dung' => 18, 'ma_the' => 9,  'muc_do_uu_tien' => 4],
        ]);
    }
}
