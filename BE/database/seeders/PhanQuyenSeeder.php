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

        // 1. Quản trị viên toàn hệ thống (User 1 & User 9) - Toàn quyền 48 chức năng
        foreach ([1, 9] as $adminUserId) {
            for ($i = 1; $i <= 48; $i++) {
                $records[] = [
                    'ma_phan_quyen' => $id++,
                    'ma_nguoi_dung' => $adminUserId,
                    'ma_chuc_vu'    => 1, // quan_tri_vien
                    'ma_chuc_nang'  => $i,
                ];
            }
        }

        // 2. Chuyên viên kiểm duyệt (Users 2, 7, 8)
        $kiemDuyetFuncs = [11, 12, 13, 14, 15, 19, 20, 22, 26, 37, 38, 39, 40, 41];
        foreach ([2, 7, 8] as $kiemDuyetId) {
            foreach ($kiemDuyetFuncs as $cn) {
                $records[] = [
                    'ma_phan_quyen' => $id++,
                    'ma_nguoi_dung' => $kiemDuyetId,
                    'ma_chuc_vu'    => 4, // kiem_duyet_vien
                    'ma_chuc_nang'  => $cn,
                ];
            }
        }

        // 3. Quản trị địa điểm / Quản lý đối tác (User 3)
        $quanLyFuncs = [11, 12, 13, 14, 22, 23, 24, 26, 44];
        foreach ($quanLyFuncs as $cn) {
            $records[] = [
                'ma_phan_quyen' => $id++,
                'ma_nguoi_dung' => 3,
                'ma_chuc_vu'    => 9, // quan_ly_doi_tac
                'ma_chuc_nang'  => $cn,
            ];
        }

        // 4. Kế toán tài chính (User 4)
        $keToanFuncs = [27, 31, 42, 43, 44, 45];
        foreach ($keToanFuncs as $cn) {
            $records[] = [
                'ma_phan_quyen' => $id++,
                'ma_nguoi_dung' => 4,
                'ma_chuc_vu'    => 7, // ke_toan_tai_chinh
                'ma_chuc_nang'  => $cn,
            ];
        }

        // 5. Chăm sóc khách hàng (User 5, 10)
        $cskhFuncs = [1, 15, 27, 30, 37, 40, 41];
        foreach ([5, 10] as $cskhId) {
            foreach ($cskhFuncs as $cn) {
                $records[] = [
                    'ma_phan_quyen' => $id++,
                    'ma_nguoi_dung' => $cskhId,
                    'ma_chuc_vu'    => 6, // cham_soc_khach_hang
                    'ma_chuc_nang'  => $cn,
                ];
            }
        }

        // 6. Điều hành tour (User 6)
        $dieuHanhFuncs = [15, 17, 21, 22, 27, 28, 29];
        foreach ($dieuHanhFuncs as $cn) {
            $records[] = [
                'ma_phan_quyen' => $id++,
                'ma_nguoi_dung' => 6,
                'ma_chuc_vu'    => 5, // dieu_hanh_tour
                'ma_chuc_nang'  => $cn,
            ];
        }

        // 7. Người đại diện 10 Đối tác lữ hành (Users 11 đến 20)
        $doiTacFuncs = [
            15, 16, 17, 18, 21,
            22, 23,
            27, 28, 29, 31,
            32, 33, 34, 35, 36,
            37,
            42, 43, 45,
        ];
        for ($uId = 11; $uId <= 20; $uId++) {
            foreach ($doiTacFuncs as $cn) {
                $records[] = [
                    'ma_phan_quyen' => $id++,
                    'ma_nguoi_dung' => $uId,
                    'ma_chuc_vu'    => 2, // doi_tac
                    'ma_chuc_nang'  => $cn,
                ];
            }
        }

        DB::table('phan_quyens')->insert($records);
    }
}
