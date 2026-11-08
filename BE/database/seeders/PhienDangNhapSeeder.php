<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhienDangNhapSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('phien_dang_nhaps')->insert([
            // Phiên đăng nhập của 10 Admin
            [
                'ma_phien'           => 1,
                'ma_nguoi_dung'      => 1,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_1'),
                'thiet_bi'           => 'Chrome 122 on macOS Sonoma',
                'ip_address'         => '118.69.182.45',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            [
                'ma_phien'           => 2,
                'ma_nguoi_dung'      => 2,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_2'),
                'thiet_bi'           => 'Chrome 120 on Windows 11',
                'ip_address'         => '14.162.145.22',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            [
                'ma_phien'           => 3,
                'ma_nguoi_dung'      => 3,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_3'),
                'thiet_bi'           => 'Edge 121 on Windows 10',
                'ip_address'         => '113.161.72.10',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            [
                'ma_phien'           => 4,
                'ma_nguoi_dung'      => 4,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_4'),
                'thiet_bi'           => 'Safari on iPhone 15 Pro Max',
                'ip_address'         => '171.244.38.190',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            [
                'ma_phien'           => 5,
                'ma_nguoi_dung'      => 5,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_5'),
                'thiet_bi'           => 'Chrome 122 on Samsung Galaxy S24',
                'ip_address'         => '125.235.239.88',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            [
                'ma_phien'           => 6,
                'ma_nguoi_dung'      => 6,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_6'),
                'thiet_bi'           => 'Firefox 123 on Ubuntu 22.04',
                'ip_address'         => '42.113.18.99',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 7,
                'ma_nguoi_dung'      => 7,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_7'),
                'thiet_bi'           => 'Chrome 120 on Windows 11',
                'ip_address'         => '115.79.138.50',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 8,
                'ma_nguoi_dung'      => 8,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_8'),
                'thiet_bi'           => 'Safari on iPad Air 5',
                'ip_address'         => '123.30.51.102',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],
            [
                'ma_phien'           => 9,
                'ma_nguoi_dung'      => 9,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_9'),
                'thiet_bi'           => 'Chrome 122 on Android 14',
                'ip_address'         => '171.225.185.34',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],
            [
                'ma_phien'           => 10,
                'ma_nguoi_dung'      => 10,
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_10'),
                'thiet_bi'           => 'Edge 121 on Windows 11',
                'ip_address'         => '1.53.210.8',
                'het_han_luc'        => $now->copy()->addDays(7),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy(),
                'updated_at'         => $now->copy(),
            ],

            // Phiên đăng nhập của Đối tác
            [
                'ma_phien'           => 11,
                'ma_nguoi_dung'      => 11, // Đối tác 1 (Việt Discovery)
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_11'),
                'thiet_bi'           => 'Chrome 122 on Windows 11',
                'ip_address'         => '14.238.12.80',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],
            [
                'ma_phien'           => 12,
                'ma_nguoi_dung'      => 12, // Đối tác 2 (Sài Gòn Tourist)
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_12'),
                'thiet_bi'           => 'Firefox 123 on macOS',
                'ip_address'         => '118.69.100.22',
                'het_han_luc'        => $now->copy()->addDays(14),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subDay(),
                'updated_at'         => $now->copy()->subDay(),
            ],

            // Phiên đăng nhập của Du khách
            [
                'ma_phien'           => 13,
                'ma_nguoi_dung'      => 21, // Du khách Nguyễn Văn An
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_21'),
                'thiet_bi'           => 'Safari on iPhone 14',
                'ip_address'         => '42.118.23.44',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subHours(10),
                'updated_at'         => $now->copy()->subHours(10),
            ],
            [
                'ma_phien'           => 14,
                'ma_nguoi_dung'      => 22, // Du khách Trần Thị Bình
                'refresh_token_hash' => hash('sha256', 'sample_refresh_token_user_22'),
                'thiet_bi'           => 'Chrome 122 on Android',
                'ip_address'         => '115.75.12.9',
                'het_han_luc'        => $now->copy()->addDays(30),
                'ngay_thu_hoi'       => null,
                'created_at'         => $now->copy()->subHours(5),
                'updated_at'         => $now->copy()->subHours(5),
            ],
        ]);
    }
}
