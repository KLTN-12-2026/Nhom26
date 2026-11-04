<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuanHuyenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('quan_huyens')->insert([
            ['ma_huyen' => '490', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Hải Châu', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '492', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Sơn Trà', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '493', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Ngũ Hành Sơn', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '491', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Thanh Khê', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '494', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Liên Chiểu', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '495', 'ma_tinh' => '48', 'ten_huyen' => 'Quận Cẩm Lệ', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '497', 'ma_tinh' => '48', 'ten_huyen' => 'Huyện Hòa Vang', 'loai_don_vi' => 'huyen', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '503', 'ma_tinh' => '49', 'ten_huyen' => 'Thành phố Hội An', 'loai_don_vi' => 'thanh_pho_thuoc_tinh', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '672', 'ma_tinh' => '68', 'ten_huyen' => 'Thành phố Đà Lạt', 'loai_don_vi' => 'thanh_pho_thuoc_tinh', 'ngay_ngung_hoat_dong' => null],
            ['ma_huyen' => '760', 'ma_tinh' => '79', 'ten_huyen' => 'Quận 1', 'loai_don_vi' => 'quan', 'ngay_ngung_hoat_dong' => null],
        ]);
    }
}
