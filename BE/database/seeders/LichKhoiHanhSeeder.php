<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichKhoiHanhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lich_khoi_hanhs')->insert([
            [
                'ma_lich_khoi_hanh'     => 1,
                'ma_tour'               => 1,
                'ngay_khoi_hanh'        => '2026-11-10',
                'ngay_ket_thuc_du_kien' => '2026-11-10',
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 26,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 2,
                'ma_tour'               => 1,
                'ngay_khoi_hanh'        => '2026-11-17',
                'ngay_ket_thuc_du_kien' => '2026-11-17',
                'gio_khoi_hanh'         => '07:30:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 30,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 3,
                'ma_tour'               => 2,
                'ngay_khoi_hanh'        => '2026-11-12',
                'ngay_ket_thuc_du_kien' => '2026-11-12',
                'gio_khoi_hanh'         => '14:30:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 20,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 4,
                'ma_tour'               => 3,
                'ngay_khoi_hanh'        => '2026-11-15',
                'ngay_ket_thuc_du_kien' => '2026-11-15',
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 50,
                'so_cho_con_lai'        => 45,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 5,
                'ma_tour'               => 4,
                'ngay_khoi_hanh'        => '2026-11-10',
                'ngay_ket_thuc_du_kien' => '2026-11-10',
                'gio_khoi_hanh'         => '19:30:00',
                'tong_so_cho'           => 40,
                'so_cho_con_lai'        => 32,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 6,
                'ma_tour'               => 5,
                'ngay_khoi_hanh'        => '2026-11-16',
                'ngay_ket_thuc_du_kien' => '2026-11-16',
                'gio_khoi_hanh'         => '08:00:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 18,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 7,
                'ma_tour'               => 6,
                'ngay_khoi_hanh'        => '2026-11-18',
                'ngay_ket_thuc_du_kien' => '2026-11-18',
                'gio_khoi_hanh'         => '07:45:00',
                'tong_so_cho'           => 25,
                'so_cho_con_lai'        => 22,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 8,
                'ma_tour'               => 7,
                'ngay_khoi_hanh'        => '2026-11-20',
                'ngay_ket_thuc_du_kien' => '2026-11-20',
                'gio_khoi_hanh'         => '06:30:00',
                'tong_so_cho'           => 15,
                'so_cho_con_lai'        => 12,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 9,
                'ma_tour'               => 8,
                'ngay_khoi_hanh'        => '2026-11-21',
                'ngay_ket_thuc_du_kien' => '2026-11-21',
                'gio_khoi_hanh'         => '05:30:00',
                'tong_so_cho'           => 20,
                'so_cho_con_lai'        => 16,
                'trang_thai'            => 'mo_ban',
            ],
            [
                'ma_lich_khoi_hanh'     => 10,
                'ma_tour'               => 9,
                'ngay_khoi_hanh'        => '2026-11-22',
                'ngay_ket_thuc_du_kien' => '2026-11-22',
                'gio_khoi_hanh'         => '09:00:00',
                'tong_so_cho'           => 30,
                'so_cho_con_lai'        => 25,
                'trang_thai'            => 'mo_ban',
            ],
        ]);
    }
}
