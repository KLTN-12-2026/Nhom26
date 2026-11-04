<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinhThanhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tinh_thanhs')->insert([
            ['ma_tinh' => '01', 'ten_tinh' => 'Thành phố Hà Nội', 'loai_don_vi' => 'thanh_pho', 'dang_hoat_dong' => true],
            ['ma_tinh' => '48', 'ten_tinh' => 'Thành phố Đà Nẵng', 'loai_don_vi' => 'thanh_pho', 'dang_hoat_dong' => true],
            ['ma_tinh' => '49', 'ten_tinh' => 'Tỉnh Quảng Nam', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
            ['ma_tinh' => '46', 'ten_tinh' => 'Tỉnh Thừa Thiên Huế', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
            ['ma_tinh' => '56', 'ten_tinh' => 'Tỉnh Khánh Hòa', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
            ['ma_tinh' => '68', 'ten_tinh' => 'Tỉnh Lâm Đồng', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
            ['ma_tinh' => '79', 'ten_tinh' => 'Thành phố Hồ Chí Minh', 'loai_don_vi' => 'thanh_pho', 'dang_hoat_dong' => true],
            ['ma_tinh' => '31', 'ten_tinh' => 'Thành phố Hải Phòng', 'loai_don_vi' => 'thanh_pho', 'dang_hoat_dong' => true],
            ['ma_tinh' => '22', 'ten_tinh' => 'Tỉnh Quảng Ninh', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
            ['ma_tinh' => '37', 'ten_tinh' => 'Tỉnh Ninh Bình', 'loai_don_vi' => 'tinh', 'dang_hoat_dong' => true],
        ]);
    }
}
