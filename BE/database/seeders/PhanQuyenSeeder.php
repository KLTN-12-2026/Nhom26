<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhanQuyenSeeder extends Seeder
{
    public function run(): void
    {
        $records = [];
        $id = 1;

        // User 1 (Admin Super)
        for ($i = 1; $i <= 12; $i++) {
            $records[] = [
                'ma_phan_quyen' => $id++,
                'ma_nguoi_dung' => 1,
                'ma_chuc_vu'    => 1,
                'ma_chuc_nang'  => $i,
            ];
        }

        // User 11 (Kiểm duyệt viên admin)
        foreach ([3, 5, 7, 11] as $cn) {
            $records[] = [
                'ma_phan_quyen' => $id++,
                'ma_nguoi_dung' => 11,
                'ma_chuc_vu'    => 4,
                'ma_chuc_nang'  => $cn,
            ];
        }

        // Đối tác lữ hành (Users 2, 3, 6, 7, 13, 14, 15)
        $partnerUsers = [2, 3, 6, 7, 13, 14, 15];
        foreach ($partnerUsers as $uId) {
            foreach ([4, 6, 8, 9, 12] as $cn) {
                $records[] = [
                    'ma_phan_quyen' => $id++,
                    'ma_nguoi_dung' => $uId,
                    'ma_chuc_vu'    => 2,
                    'ma_chuc_nang'  => $cn,
                ];
            }
        }

        DB::table('phan_quyens')->insert($records);
    }
}
