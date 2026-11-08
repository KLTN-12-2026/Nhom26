<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatTourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dat_tours')->insert([
            [
                'ma_dat_tour'          => 1,
                'ma_don_hang'          => 'ORD20261101001',
                'ma_nguoi_dung'        => 21, // Nguyễn Văn An
                'ma_lich_khoi_hanh'    => 1, // Tour 1
                'ma_voucher'           => 1,
                'ngay_ap_dung_voucher' => now()->subDays(10),
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 200000.00,
                'thanh_tien'           => 2300000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đón tại sảnh khách sạn Novotel Đà Nẵng',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 11, // Đối tác 1 (Việt Discovery)
                'ngay_xu_ly'           => now()->subDays(9),
                'created_at'           => now()->subDays(10),
                'updated_at'           => now()->subDays(9),
            ],
            [
                'ma_dat_tour'          => 2,
                'ma_don_hang'          => 'ORD20261101002',
                'ma_nguoi_dung'        => 22, // Trần Thị Bình
                'ma_lich_khoi_hanh'    => 3, // Tour 2
                'ma_voucher'           => 3,
                'ngay_ap_dung_voucher' => now()->subDays(9),
                'so_nguoi'             => 2,
                'tong_tien'            => 1300000.00,
                'so_tien_giam'         => 260000.00,
                'thanh_tien'           => 1040000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Yêu cầu HDV thuyết minh bằng tiếng Anh',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 12, // Đối tác 2 (Sài Gòn Tourist)
                'ngay_xu_ly'           => now()->subDays(8),
                'created_at'           => now()->subDays(9),
                'updated_at'           => now()->subDays(8),
            ],
            [
                'ma_dat_tour'          => 3,
                'ma_don_hang'          => 'ORD20261101003',
                'ma_nguoi_dung'        => 23, // Hoàng Thu Hà
                'ma_lich_khoi_hanh'    => 4, // Tour 3
                'ma_voucher'           => 4,
                'ngay_ap_dung_voucher' => now()->subDays(8),
                'so_nguoi'             => 2,
                'tong_tien'            => 1900000.00,
                'so_tien_giam'         => 100000.00,
                'thanh_tien'           => 1800000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Gia đình có 1 người lớn tuổi',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 13, // Đối tác 3 (Sun World)
                'ngay_xu_ly'           => now()->subDays(7),
                'created_at'           => now()->subDays(8),
                'updated_at'           => now()->subDays(7),
            ],
            [
                'ma_dat_tour'          => 4,
                'ma_don_hang'          => 'ORD20261101004',
                'ma_nguoi_dung'        => 24, // Đặng Quang Huy
                'ma_lich_khoi_hanh'    => 5, // Tour 4
                'ma_voucher'           => 5,
                'ngay_ap_dung_voucher' => now()->subDays(7),
                'so_nguoi'             => 4,
                'tong_tien'            => 800000.00,
                'so_tien_giam'         => 50000.00,
                'thanh_tien'           => 750000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đặt bàn tầng 2 ngắm Cầu Rồng phun lửa',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 14, // Đối tác 4 (Danang Cruise)
                'ngay_xu_ly'           => now()->subDays(6),
                'created_at'           => now()->subDays(7),
                'updated_at'           => now()->subDays(6),
            ],
            [
                'ma_dat_tour'          => 5,
                'ma_don_hang'          => 'ORD20261101005',
                'ma_nguoi_dung'        => 25, // Vũ Mai Phương
                'ma_lich_khoi_hanh'    => 6, // Tour 5
                'ma_voucher'           => 7,
                'ngay_ap_dung_voucher' => now()->subDays(6),
                'so_nguoi'             => 2,
                'tong_tien'            => 1700000.00,
                'so_tien_giam'         => 250000.00,
                'thanh_tien'           => 1450000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đón tại Vinpearl Resort Đà Nẵng',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 15, // Đối tác 5 (Heritage Routes)
                'ngay_xu_ly'           => now()->subDays(5),
                'created_at'           => now()->subDays(6),
                'updated_at'           => now()->subDays(5),
            ],
            [
                'ma_dat_tour'          => 6,
                'ma_don_hang'          => 'ORD20261101006',
                'ma_nguoi_dung'        => 26, // Trương Quốc Bảo
                'ma_lich_khoi_hanh'    => 7, // Tour 6
                'ma_voucher'           => 8,
                'ngay_ap_dung_voucher' => now()->subDays(5),
                'so_nguoi'             => 2,
                'tong_tien'            => 1500000.00,
                'so_tien_giam'         => 150000.00,
                'thanh_tien'           => 1350000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Yêu cầu áo phao và đồ lặn size L/M',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 16, // Đối tác 6 (Miền Trung Explorer)
                'ngay_xu_ly'           => now()->subDays(4),
                'created_at'           => now()->subDays(5),
                'updated_at'           => now()->subDays(4),
            ],
            [
                'ma_dat_tour'          => 7,
                'ma_don_hang'          => 'ORD20261101007',
                'ma_nguoi_dung'        => 27, // Lê Thị Mai
                'ma_lich_khoi_hanh'    => 8, // Tour 7
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 3,
                'tong_tien'            => 1650000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 1650000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Đoàn có máy ảnh chuyên nghiệp chụp thiên nhiên',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 17, // Đối tác 7 (Green Wildlife)
                'ngay_xu_ly'           => now()->subDays(3),
                'created_at'           => now()->subDays(4),
                'updated_at'           => now()->subDays(3),
            ],
            [
                'ma_dat_tour'          => 8,
                'ma_don_hang'          => 'ORD20261101008',
                'ma_nguoi_dung'        => 28, // Nguyễn Đức Thắng
                'ma_lich_khoi_hanh'    => 9, // Tour 8
                'ma_voucher'           => null,
                'ngay_ap_dung_voucher' => null,
                'so_nguoi'             => 2,
                'tong_tien'            => 700000.00,
                'so_tien_giam'         => 0.00,
                'thanh_tien'           => 700000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Lần đầu trải nghiệm chèo SUP',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => now()->addHours(24),
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => now()->subDays(2),
                'updated_at'           => now()->subDays(2),
            ],
            [
                'ma_dat_tour'          => 9,
                'ma_don_hang'          => 'ORD20261101009',
                'ma_nguoi_dung'        => 29, // Phan Nhật Minh
                'ma_lich_khoi_hanh'    => 10, // Tour 9
                'ma_voucher'           => 9,
                'ngay_ap_dung_voucher' => now()->subDay(),
                'so_nguoi'             => 3,
                'tong_tien'            => 1350000.00,
                'so_tien_giam'         => 50000.00,
                'thanh_tien'           => 1300000.00,
                'trang_thai'           => 'da_xac_nhan',
                'ghi_chu'              => 'Muốn thử xoay thúng nghệ thuật',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => null,
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => 19, // Đối tác 9 (Hoian Eco)
                'ngay_xu_ly'           => now()->subHours(12),
                'created_at'           => now()->subDay(),
                'updated_at'           => now()->subHours(12),
            ],
            [
                'ma_dat_tour'          => 10,
                'ma_don_hang'          => 'ORD20261101010',
                'ma_nguoi_dung'        => 21, // Nguyễn Văn An
                'ma_lich_khoi_hanh'    => 1, // Tour 1
                'ma_voucher'           => 6,
                'ngay_ap_dung_voucher' => now(),
                'so_nguoi'             => 2,
                'tong_tien'            => 2500000.00,
                'so_tien_giam'         => 300000.00,
                'thanh_tien'           => 2200000.00,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => 'Đăng ký vé buffet Làng Pháp',
                'ly_do_tu_choi'        => null,
                'ly_do_huy'            => null,
                'ngay_huy'             => null,
                'het_han_giu_cho'      => now()->addHours(18),
                'phien_ban_chinh_sach' => 1,
                'ti_le_hoan_chot'      => null,
                'so_tien_hoan_lai'     => 0.00,
                'nguoi_xu_ly_id'       => null,
                'ngay_xu_ly'           => null,
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
        ]);
    }
}
