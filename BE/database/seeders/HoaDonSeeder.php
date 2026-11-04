<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HoaDonSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hoa_dons')->insert([
            [
                'ma_hoa_don'      => 1,
                'ma_dat_tour'     => 1,
                'tong_tien'       => 2300000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(10),
                'ngay_thanh_toan' => now()->subDays(10),
            ],
            [
                'ma_hoa_don'      => 2,
                'ma_dat_tour'     => 2,
                'tong_tien'       => 1040000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(9),
                'ngay_thanh_toan' => now()->subDays(9),
            ],
            [
                'ma_hoa_don'      => 3,
                'ma_dat_tour'     => 3,
                'tong_tien'       => 1800000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(8),
                'ngay_thanh_toan' => now()->subDays(8),
            ],
            [
                'ma_hoa_don'      => 4,
                'ma_dat_tour'     => 4,
                'tong_tien'       => 750000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(7),
                'ngay_thanh_toan' => now()->subDays(7),
            ],
            [
                'ma_hoa_don'      => 5,
                'ma_dat_tour'     => 5,
                'tong_tien'       => 1450000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(6),
                'ngay_thanh_toan' => now()->subDays(6),
            ],
            [
                'ma_hoa_don'      => 6,
                'ma_dat_tour'     => 6,
                'tong_tien'       => 1350000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(5),
                'ngay_thanh_toan' => now()->subDays(5),
            ],
            [
                'ma_hoa_don'      => 7,
                'ma_dat_tour'     => 7,
                'tong_tien'       => 1650000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDays(4),
                'ngay_thanh_toan' => now()->subDays(4),
            ],
            [
                'ma_hoa_don'      => 8,
                'ma_dat_tour'     => 8,
                'tong_tien'       => 700000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_lap'        => now()->subDays(2),
                'ngay_thanh_toan' => null,
            ],
            [
                'ma_hoa_don'      => 9,
                'ma_dat_tour'     => 9,
                'tong_tien'       => 1300000.00,
                'trang_thai'      => 'da_thanh_toan',
                'ngay_lap'        => now()->subDay(),
                'ngay_thanh_toan' => now()->subDay(),
            ],
            [
                'ma_hoa_don'      => 10,
                'ma_dat_tour'     => 10,
                'tong_tien'       => 2200000.00,
                'trang_thai'      => 'chua_thanh_toan',
                'ngay_lap'        => now(),
                'ngay_thanh_toan' => null,
            ],
        ]);
    }
}
