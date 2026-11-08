<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaTranKhoangCachSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ma_tran_khoang_cachs')->insert([
            [
                'ma_khoang_cach'        => 1,
                'dia_diem_xuat_phat_id' => 1, // Bà Nà Hills
                'dia_diem_dich_den_id'  => 2, // Sơn Trà
                'khoang_cach_met'       => 42000,
                'thoi_gian_giay'        => 4200,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 2,
                'dia_diem_xuat_phat_id' => 2, // Sơn Trà
                'dia_diem_dich_den_id'  => 4, // Cầu Rồng
                'khoang_cach_met'       => 11500,
                'thoi_gian_giay'        => 1200,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 3,
                'dia_diem_xuat_phat_id' => 4, // Cầu Rồng
                'dia_diem_dich_den_id'  => 5, // Bãi Biển Mỹ Khê
                'khoang_cach_met'       => 2800,
                'thoi_gian_giay'        => 360,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 4,
                'dia_diem_xuat_phat_id' => 4, // Cầu Rồng
                'dia_diem_dich_den_id'  => 6, // Chợ Hàn
                'khoang_cach_met'       => 1200,
                'thoi_gian_giay'        => 180,
                'loai_phuong_tien'      => 'di_bo',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 5,
                'dia_diem_xuat_phat_id' => 6, // Chợ Hàn
                'dia_diem_dich_den_id'  => 7, // Bảo Tàng Chăm
                'khoang_cach_met'       => 1100,
                'thoi_gian_giay'        => 150,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 6,
                'dia_diem_xuat_phat_id' => 5, // Bãi biển Mỹ Khê
                'dia_diem_dich_den_id'  => 3, // Ngũ Hành Sơn
                'khoang_cach_met'       => 7500,
                'thoi_gian_giay'        => 720,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 7,
                'dia_diem_xuat_phat_id' => 3, // Ngũ Hành Sơn
                'dia_diem_dich_den_id'  => 9, // Phố Cổ Hội An
                'khoang_cach_met'       => 18500,
                'thoi_gian_giay'        => 1800,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 8,
                'dia_diem_xuat_phat_id' => 9, // Phố Cổ Hội An
                'dia_diem_dich_den_id'  => 10, // Rừng Dừa Bảy Mẫu
                'khoang_cach_met'       => 4500,
                'thoi_gian_giay'        => 480,
                'loai_phuong_tien'      => 'xe_may',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 9,
                'dia_diem_xuat_phat_id' => 1, // Bà Nà Hills
                'dia_diem_dich_den_id'  => 8, // Núi Thần Tài
                'khoang_cach_met'       => 16000,
                'thoi_gian_giay'        => 1500,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'ma_khoang_cach'        => 10,
                'dia_diem_xuat_phat_id' => 7, // Bảo Tàng Chăm
                'dia_diem_dich_den_id'  => 3, // Ngũ Hành Sơn
                'khoang_cach_met'       => 8200,
                'thoi_gian_giay'        => 840,
                'loai_phuong_tien'      => 'o_to',
                'nguon_du_lieu'         => 'OSRM',
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);
    }
}
