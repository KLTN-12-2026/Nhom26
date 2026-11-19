<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoThichDuKhachSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('so_thich_du_khachs')->insert([
            // Du khách 21 (Nguyễn Văn An)
            ['ma_nguoi_dung' => 21, 'ma_the' => 1,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 21, 'ma_the' => 4,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 21, 'ma_the' => 5,  'muc_do_uu_tien' => 4],
            // Du khách 22 (Trần Thị Bình)
            ['ma_nguoi_dung' => 22, 'ma_the' => 2,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 22, 'ma_the' => 3,  'muc_do_uu_tien' => 4],
            ['ma_nguoi_dung' => 22, 'ma_the' => 6,  'muc_do_uu_tien' => 5],
            // Du khách 23 (Hoàng Thu Hà)
            ['ma_nguoi_dung' => 23, 'ma_the' => 3,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 23, 'ma_the' => 5,  'muc_do_uu_tien' => 5],
            // Du khách 24 (Đặng Quang Huy)
            ['ma_nguoi_dung' => 24, 'ma_the' => 7,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 24, 'ma_the' => 1,  'muc_do_uu_tien' => 4],
            // Du khách 25 (Vũ Mai Phương)
            ['ma_nguoi_dung' => 25, 'ma_the' => 4,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 25, 'ma_the' => 6,  'muc_do_uu_tien' => 4],
            // Du khách 26 (Trương Quốc Bảo)
            ['ma_nguoi_dung' => 26, 'ma_the' => 6,  'muc_do_uu_tien' => 5],
            ['ma_nguoi_dung' => 26, 'ma_the' => 9,  'muc_do_uu_tien' => 5],
            // Du khách 27 (Lê Thị Mai)
            ['ma_nguoi_dung' => 27, 'ma_the' => 10, 'muc_do_uu_tien' => 5],
            // Du khách 28 (Nguyễn Đức Thắng)
            ['ma_nguoi_dung' => 28, 'ma_the' => 8,  'muc_do_uu_tien' => 5],
            // Du khách 29 (Phan Nhật Minh)
            ['ma_nguoi_dung' => 29, 'ma_the' => 9,  'muc_do_uu_tien' => 4],
        ]);
    }
}
