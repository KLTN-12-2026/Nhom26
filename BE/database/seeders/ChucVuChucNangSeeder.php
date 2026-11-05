<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chuc_vu_chuc_nangs')->delete();

        $records = [];
        // 1. Quản trị viên (full quyền 1..12)
        for ($i = 1; $i <= 12; $i++) {
            $records[] = ['ma_chuc_vu' => 1, 'ma_chuc_nang' => $i];
        }

        // 2. Đối tác (Tour, Địa điểm, Voucher, Đặt tour, Thống kê)
        foreach ([4, 6, 8, 9, 12] as $cn) {
            $records[] = ['ma_chuc_vu' => 2, 'ma_chuc_nang' => $cn];
        }

        // 3. Du khách (Đặt tour)
        $records[] = ['ma_chuc_vu' => 3, 'ma_chuc_nang' => 9];

        // 4. Kiểm duyệt viên (Duyệt đối tác, Duyệt tour, Duyệt địa điểm, Kiểm duyệt đánh giá)
        foreach ([3, 5, 7, 11] as $cn) {
            $records[] = ['ma_chuc_vu' => 4, 'ma_chuc_nang' => $cn];
        }

        // 5. Điều hành tour
        foreach ([4, 9] as $cn) {
            $records[] = ['ma_chuc_vu' => 5, 'ma_chuc_nang' => $cn];
        }

        // 6. Chăm sóc khách hàng
        foreach ([1, 9, 11] as $cn) {
            $records[] = ['ma_chuc_vu' => 6, 'ma_chuc_nang' => $cn];
        }

        // 7. Kế toán tài chính
        foreach ([9, 12] as $cn) {
            $records[] = ['ma_chuc_vu' => 7, 'ma_chuc_nang' => $cn];
        }

        // 8. Chuyên viên Marketing
        foreach ([8, 12] as $cn) {
            $records[] = ['ma_chuc_vu' => 10, 'ma_chuc_nang' => $cn];
        }

        DB::table('chuc_vu_chuc_nangs')->insert($records);
    }
}
