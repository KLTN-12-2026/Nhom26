<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietHoaDonSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chi_tiet_hoa_dons')->insert([
            // Hóa đơn 1 (Đơn 1 - Tour Bà Nà Hills, 2 người lớn + voucher -200k)
            [
                'ma_chi_tiet'    => 1,
                'ma_hoa_don'     => 1,
                'ten_khoan_muc'  => 'Vé Tour Bà Nà Hills - Cầu Vàng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 1250000.00,
                'thanh_tien'     => 2500000.00,
            ],
            [
                'ma_chi_tiet'    => 2,
                'ma_hoa_don'     => 1,
                'ten_khoan_muc'  => 'Khuyến mãi Voucher HELLOVN10',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -200000.00,
                'thanh_tien'     => -200000.00,
            ],

            // Hóa đơn 2 (Đơn 2 - Tour Bán Đảo Sơn Trà, 2 vé người lớn, voucher -60k)
            [
                'ma_chi_tiet'    => 3,
                'ma_hoa_don'     => 2,
                'ten_khoan_muc'  => 'Vé Tour Khám Phá Sơn Trà - Chùa Linh Ứng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 550000.00,
                'thanh_tien'     => 1100000.00,
            ],
            [
                'ma_chi_tiet'    => 4,
                'ma_hoa_don'     => 2,
                'ten_khoan_muc'  => 'Mã giảm giá DADWEEKEND',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -60000.00,
                'thanh_tien'     => -60000.00,
            ],

            // Hóa đơn 3 (Đơn 3 - Tour Cù Lao Chàm, 2 người lớn + 1 trẻ em)
            [
                'ma_chi_tiet'    => 5,
                'ma_hoa_don'     => 3,
                'ten_khoan_muc'  => 'Vé Tour Cù Lao Chàm Lặn Biển (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 750000.00,
                'thanh_tien'     => 1500000.00,
            ],
            [
                'ma_chi_tiet'    => 6,
                'ma_hoa_don'     => 3,
                'ten_khoan_muc'  => 'Vé Tour Cù Lao Chàm Lặn Biển (Trẻ em)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'tre_em',
                'so_luong'       => 1,
                'don_gia'        => 300000.00,
                'thanh_tien'     => 300000.00,
            ],

            // Hóa đơn 4 (Đơn 4 - Tour Phố Cổ Hội An)
            [
                'ma_chi_tiet'    => 7,
                'ma_hoa_don'     => 4,
                'ten_khoan_muc'  => 'Vé Tour Phố Cổ Hội An & Thuyền Hoa Đăng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 1,
                'don_gia'        => 650000.00,
                'thanh_tien'     => 650000.00,
            ],
            [
                'ma_chi_tiet'    => 8,
                'ma_hoa_don'     => 4,
                'ten_khoan_muc'  => 'Phụ phí vé thuyền hoa đăng sông Hoài',
                'loai_khoan_muc' => 'phu_phi',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => 100000.00,
                'thanh_tien'     => 100000.00,
            ],

            // Hóa đơn 5 (Đơn 5 - Tour Ngũ Hành Sơn - Non Nước)
            [
                'ma_chi_tiet'    => 9,
                'ma_hoa_don'     => 5,
                'ten_khoan_muc'  => 'Vé Tour Khám Phá Ngũ Hành Sơn & Làng Đá (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 3,
                'don_gia'        => 500000.00,
                'thanh_tien'     => 1500000.00,
            ],
            [
                'ma_chi_tiet'    => 10,
                'ma_hoa_don'     => 5,
                'ten_khoan_muc'  => 'Ưu đãi nhóm bạn',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -50000.00,
                'thanh_tien'     => -50000.00,
            ],

            // Hóa đơn 6 (Đơn 6 - Tour Rừng Dừa Bảy Mẫu)
            [
                'ma_chi_tiet'    => 11,
                'ma_hoa_don'     => 6,
                'ten_khoan_muc'  => 'Vé Tour Thuyền Thúng Rừng Dừa Bảy Mẫu (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 3,
                'don_gia'        => 450000.00,
                'thanh_tien'     => 1350000.00,
            ],

            // Hóa đơn 7 (Đơn 7 - Tour Suối Khoáng Núi Thần Tài)
            [
                'ma_chi_tiet'    => 12,
                'ma_hoa_don'     => 7,
                'ten_khoan_muc'  => 'Vé Tour Nghỉ Dưỡng Núi Thần Tài & Tắm Khoáng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 850000.00,
                'thanh_tien'     => 1700000.00,
            ],
            [
                'ma_chi_tiet'    => 13,
                'ma_hoa_don'     => 7,
                'ten_khoan_muc'  => 'Mã giảm giá TRIAN2026',
                'loai_khoan_muc' => 'giam_gia',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => -50000.00,
                'thanh_tien'     => -50000.00,
            ],

            // Hóa đơn 8 (Đơn 8 - Tour Food Tour Ẩm Thực Đà Nẵng)
            [
                'ma_chi_tiet'    => 14,
                'ma_hoa_don'     => 8,
                'ten_khoan_muc'  => 'Vé Food Tour Ẩm Thực Đêm Đà Nẵng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 2,
                'don_gia'        => 350000.00,
                'thanh_tien'     => 700000.00,
            ],

            // Hóa đơn 9 (Đơn 9 - Tour Cố Đô Huế 1 Ngày)
            [
                'ma_chi_tiet'    => 15,
                'ma_hoa_don'     => 9,
                'ten_khoan_muc'  => 'Vé Tour Cố Đô Huế Từ Đà Nẵng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 1,
                'don_gia'        => 1150000.00,
                'thanh_tien'     => 1150000.00,
            ],
            [
                'ma_chi_tiet'    => 16,
                'ma_hoa_don'     => 9,
                'ten_khoan_muc'  => 'Phụ thu xe limousine cao cấp',
                'loai_khoan_muc' => 'phu_phi',
                'loai_khach'     => null,
                'so_luong'       => 1,
                'don_gia'        => 150000.00,
                'thanh_tien'     => 150000.00,
            ],

            // Hóa đơn 10 (Đơn 10 - Tour Du Thuyền Sông Hàn Cầu Rồng Phun Lửa)
            [
                'ma_chi_tiet'    => 17,
                'ma_hoa_don'     => 10,
                'ten_khoan_muc'  => 'Vé Du Thuyền Sông Hàn Ngắm Cầu Rồng (Người lớn)',
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => 4,
                'don_gia'        => 550000.00,
                'thanh_tien'     => 2200000.00,
            ],
        ]);
    }
}
