<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class XacThucNguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('xac_thuc_nguoi_dungs')->insert([
            [
                'ma_xac_thuc'   => 1,
                'ma_nguoi_dung' => 4,
                'loai_ma'       => 'kich_hoat_email',
                'ma_hash'       => Hash::make('123456'),
                'het_han_luc'   => now()->addMinutes(15),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(10),
            ],
            [
                'ma_xac_thuc'   => 2,
                'ma_nguoi_dung' => 5,
                'loai_ma'       => 'dat_lai_mat_khau',
                'ma_hash'       => Hash::make('654321'),
                'het_han_luc'   => now()->addMinutes(30),
                'da_su_dung'    => false,
                'so_lan_thu'    => 0,
                'ngay_tao'      => now()->subDays(8),
            ],
            [
                'ma_xac_thuc'   => 3,
                'ma_nguoi_dung' => 8,
                'loai_ma'       => 'kich_hoat_email',
                'ma_hash'       => Hash::make('112233'),
                'het_han_luc'   => now()->addMinutes(15),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(7),
            ],
            [
                'ma_xac_thuc'   => 4,
                'ma_nguoi_dung' => 9,
                'loai_ma'       => 'xac_thuc_2fa',
                'ma_hash'       => Hash::make('445566'),
                'het_han_luc'   => now()->addMinutes(5),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(6),
            ],
            [
                'ma_xac_thuc'   => 5,
                'ma_nguoi_dung' => 10,
                'loai_ma'       => 'kich_hoat_email',
                'ma_hash'       => Hash::make('778899'),
                'het_han_luc'   => now()->addMinutes(15),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(5),
            ],
            [
                'ma_xac_thuc'   => 6,
                'ma_nguoi_dung' => 12,
                'loai_ma'       => 'dat_lai_mat_khau',
                'ma_hash'       => Hash::make('998877'),
                'het_han_luc'   => now()->addMinutes(30),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(4),
            ],
            [
                'ma_xac_thuc'   => 7,
                'ma_nguoi_dung' => 16,
                'loai_ma'       => 'kich_hoat_email',
                'ma_hash'       => Hash::make('334455'),
                'het_han_luc'   => now()->addMinutes(15),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDays(3),
            ],
            [
                'ma_xac_thuc'   => 8,
                'ma_nguoi_dung' => 17,
                'loai_ma'       => 'xac_thuc_2fa',
                'ma_hash'       => Hash::make('556677'),
                'het_han_luc'   => now()->addMinutes(5),
                'da_su_dung'    => false,
                'so_lan_thu'    => 0,
                'ngay_tao'      => now()->subDays(2),
            ],
            [
                'ma_xac_thuc'   => 9,
                'ma_nguoi_dung' => 18,
                'loai_ma'       => 'kich_hoat_email',
                'ma_hash'       => Hash::make('889900'),
                'het_han_luc'   => now()->addMinutes(15),
                'da_su_dung'    => true,
                'so_lan_thu'    => 1,
                'ngay_tao'      => now()->subDay(),
            ],
            [
                'ma_xac_thuc'   => 10,
                'ma_nguoi_dung' => 19,
                'loai_ma'       => 'dat_lai_mat_khau',
                'ma_hash'       => Hash::make('123987'),
                'het_han_luc'   => now()->addMinutes(30),
                'da_su_dung'    => false,
                'so_lan_thu'    => 0,
                'ngay_tao'      => now(),
            ],
        ]);
    }
}
