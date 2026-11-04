<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class XaPhuongSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('xa_phuongs')->insert([
            ['ma_xa' => '20198', 'ma_tinh' => '48', 'ten_xa' => 'Phường Hải Châu 1', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20210', 'ma_tinh' => '48', 'ten_xa' => 'Phường An Hải Bắc', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20211', 'ma_tinh' => '48', 'ten_xa' => 'Phường Thọ Quang', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20215', 'ma_tinh' => '48', 'ten_xa' => 'Phường Mỹ An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20220', 'ma_tinh' => '48', 'ten_xa' => 'Phường Hòa Hải', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20245', 'ma_tinh' => '48', 'ten_xa' => 'Xã Hòa Ninh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => true],
            ['ma_xa' => '20530', 'ma_tinh' => '49', 'ten_xa' => 'Phường Minh An', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '20535', 'ma_tinh' => '49', 'ten_xa' => 'Xã Cẩm Thanh', 'loai_don_vi' => 'xa', 'dang_hoat_dong' => true],
            ['ma_xa' => '24784', 'ma_tinh' => '68', 'ten_xa' => 'Phường 1 (Đà Lạt)', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
            ['ma_xa' => '26734', 'ma_tinh' => '79', 'ten_xa' => 'Phường Bến Nghé', 'loai_don_vi' => 'phuong', 'dang_hoat_dong' => true],
        ]);
    }
}
