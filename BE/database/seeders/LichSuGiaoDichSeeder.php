<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichSuGiaoDichSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lich_su_giao_dichs')->insert([
            [
                'ma_giao_dich'    => 1,
                'ma_hoa_don'      => 1,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 2300000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(10),
                'updated_at'      => now()->subDays(10),
            ],
            [
                'ma_giao_dich'    => 2,
                'ma_hoa_don'      => 2,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'momo',
                'so_tien'         => 1040000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(9),
                'updated_at'      => now()->subDays(9),
            ],
            [
                'ma_giao_dich'    => 3,
                'ma_hoa_don'      => 3,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 1800000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(8),
                'updated_at'      => now()->subDays(8),
            ],
            [
                'ma_giao_dich'    => 4,
                'ma_hoa_don'      => 4,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'chuyen_khoan',
                'so_tien'         => 750000.00,
                'nguoi_xac_nhan'  => 1,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(7),
                'updated_at'      => now()->subDays(7),
            ],
            [
                'ma_giao_dich'    => 5,
                'ma_hoa_don'      => 5,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 1450000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(6),
                'updated_at'      => now()->subDays(6),
            ],
            [
                'ma_giao_dich'    => 6,
                'ma_hoa_don'      => 6,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'momo',
                'so_tien'         => 1350000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(5),
                'updated_at'      => now()->subDays(5),
            ],
            [
                'ma_giao_dich'    => 7,
                'ma_hoa_don'      => 7,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 1650000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDays(4),
                'updated_at'      => now()->subDays(4),
            ],
            [
                'ma_giao_dich'    => 8,
                'ma_hoa_don'      => 8,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 700000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 0,
                'created_at'      => now()->subDays(2),
                'updated_at'      => now()->subDays(2),
            ],
            [
                'ma_giao_dich'    => 9,
                'ma_hoa_don'      => 9,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'vnpay',
                'so_tien'         => 1300000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 1,
                'created_at'      => now()->subDay(),
                'updated_at'      => now()->subDay(),
            ],
            [
                'ma_giao_dich'    => 10,
                'ma_hoa_don'      => 10,
                'loai_giao_dich'  => 'thanh_toan',
                'phuong_thuc'     => 'tien_mat',
                'so_tien'         => 2200000.00,
                'nguoi_xac_nhan'  => null,
                'trang_thai'      => 0,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);
    }
}
