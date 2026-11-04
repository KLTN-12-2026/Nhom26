<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->insert([
            [
                'ma_admin'      => 1,
                'ma_nguoi_dung' => 1,
                'ho_ten'        => 'Trần Hoàng Long',
                'email'         => 'long.th@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0905123888',
                'ma_chuc_vu'    => 1, // quan_tri_vien
                'tinh_trang'    => 1, // Hoạt động
                'created_at'    => now()->subMonths(6),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 2,
                'ma_nguoi_dung' => 22,
                'ho_ten'        => 'Lê Thị Kim Ngân',
                'email'         => 'ngan.ltk@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0935441902',
                'ma_chuc_vu'    => 4, // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(5),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 3,
                'ma_nguoi_dung' => 23,
                'ho_ten'        => 'Nguyễn Văn Huy',
                'email'         => 'huy.nvg@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0914778231',
                'ma_chuc_vu'    => 9, // quan_tri_dia_diem
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(4),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 4,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Đặng Thảo Vy',
                'email'         => 'vy.dt@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0982553110',
                'ma_chuc_vu'    => 7, // ke_toan_tai_chinh
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(4),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 5,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Vũ Tuấn Đăng',
                'email'         => 'dang.vt@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0977112334',
                'ma_chuc_vu'    => 6, // cham_soc_khach_hang
                'tinh_trang'    => 0, // Tạm khóa
                'created_at'    => now()->subMonths(3),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 6,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Phạm Quang Minh',
                'email'         => 'minh.pq@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0903112233',
                'ma_chuc_vu'    => 5, // dieu_hanh_tour
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(3),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 7,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Bùi Bích Trâm',
                'email'         => 'tram.bb@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0918445566',
                'ma_chuc_vu'    => 4, // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 8,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Ngô Gia Khánh',
                'email'         => 'khanh.ng@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0938779900',
                'ma_chuc_vu'    => 4, // kiem_duyet_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(2),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 9,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Đỗ Thành Đạt',
                'email'         => 'dat.dt@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0945667788',
                'ma_chuc_vu'    => 1, // quan_tri_vien
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonths(1),
                'updated_at'    => now(),
            ],
            [
                'ma_admin'      => 10,
                'ma_nguoi_dung' => null,
                'ho_ten'        => 'Hoàng Ánh Tuyết',
                'email'         => 'tuyet.ha@smarttrip.danang.gov.vn',
                'mat_khau'      => Hash::make('123456@Admin'),
                'so_dien_thoai' => '0966889900',
                'ma_chuc_vu'    => 6, // cham_soc_khach_hang
                'tinh_trang'    => 1,
                'created_at'    => now()->subMonth(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
