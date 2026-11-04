<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachThamGiaTourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('khach_tham_gia_tours')->insert([
            // Đơn đặt tour 1 (2 khách)
            [
                'ma_khach'      => 1,
                'ma_dat_tour'   => 1,
                'ho_ten'        => 'Nguyễn Văn An',
                'so_dien_thoai' => '0904000004',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng đoàn, liên hệ đón tại khách sạn A La Carte',
            ],
            [
                'ma_khach'      => 2,
                'ma_dat_tour'   => 1,
                'ho_ten'        => 'Lê Thị Thu',
                'so_dien_thoai' => '0904000014',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Khách đi cùng',
            ],

            // Đơn đặt tour 2 (2 khách)
            [
                'ma_khach'      => 3,
                'ma_dat_tour'   => 2,
                'ho_ten'        => 'Trần Thị Bình',
                'so_dien_thoai' => '0905000005',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Cần ghế ngồi gần cửa sổ',
            ],
            [
                'ma_khach'      => 4,
                'ma_dat_tour'   => 2,
                'ho_ten'        => 'Ngô Quốc Bảo',
                'so_dien_thoai' => '0905000015',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],

            // Đơn đặt tour 3 (3 khách - 2 lớn, 1 trẻ em)
            [
                'ma_khach'      => 5,
                'ma_dat_tour'   => 3,
                'ho_ten'        => 'Lê Hoàng Cường',
                'so_dien_thoai' => '0906000006',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Trưởng nhóm lặn biển',
            ],
            [
                'ma_khach'      => 6,
                'ma_dat_tour'   => 3,
                'ho_ten'        => 'Vũ Mai Phương',
                'so_dien_thoai' => '0906000016',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            [
                'ma_khach'      => 7,
                'ma_dat_tour'   => 3,
                'ho_ten'        => 'Lê Gia Hưng',
                'so_dien_thoai' => null,
                'loai_khach'    => 'tre_em',
                'ghi_chu'       => 'Trẻ em 8 tuổi, cần áo phao trẻ em',
            ],

            // Đơn đặt tour 4 (1 khách)
            [
                'ma_khach'      => 8,
                'ma_dat_tour'   => 4,
                'ho_ten'        => 'Phạm Thị Dung',
                'so_dien_thoai' => '0907000007',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Đón tại ngã tư Cẩm Nam, Hội An',
            ],

            // Đơn đặt tour 5 (3 khách)
            [
                'ma_khach'      => 9,
                'ma_dat_tour'   => 5,
                'ho_ten'        => 'Hoàng Văn Em',
                'so_dien_thoai' => '0908000008',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Nhóm leo núi Ngũ Hành Sơn',
            ],
            [
                'ma_khach'      => 10,
                'ma_dat_tour'   => 5,
                'ho_ten'        => 'Đặng Thị Kim Chi',
                'so_dien_thoai' => '0908000018',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],
            [
                'ma_khach'      => 11,
                'ma_dat_tour'   => 5,
                'ho_ten'        => 'Hoàng Minh Tuấn',
                'so_dien_thoai' => '0908000028',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => null,
            ],

            // Đơn đặt tour 6 (1 khách)
            [
                'ma_khach'      => 12,
                'ma_dat_tour'   => 6,
                'ho_ten'        => 'Đỗ Minh Giang',
                'so_dien_thoai' => '0909000009',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Đi thuyền thúng quay tròn',
            ],

            // Đơn đặt tour 7 (1 khách)
            [
                'ma_khach'      => 13,
                'ma_dat_tour'   => 7,
                'ho_ten'        => 'Bùi Thị Hà',
                'so_dien_thoai' => '0910000010',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Tắm bùn khoáng nóng',
            ],

            // Đơn đặt tour 8 (1 khách)
            [
                'ma_khach'      => 14,
                'ma_dat_tour'   => 8,
                'ho_ten'        => 'Võ Quốc Hùng',
                'so_dien_thoai' => '0911000011',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Ăn chay nhẹ vào ngày rằm',
            ],

            // Đơn đặt tour 9 (1 khách)
            [
                'ma_khach'      => 15,
                'ma_dat_tour'   => 9,
                'ho_ten'        => 'Dương Kiều Oanh',
                'so_dien_thoai' => '0912000012',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Yêu thích chụp ảnh áo dài Đại Nội',
            ],

            // Đơn đặt tour 10 (1 khách)
            [
                'ma_khach'      => 16,
                'ma_dat_tour'   => 10,
                'ho_ten'        => 'Lý Kiến Quốc',
                'so_dien_thoai' => '0913000013',
                'loai_khach'    => 'nguoi_lon',
                'ghi_chu'       => 'Ngồi tầng trên du thuyền sông Hàn',
            ],
        ]);
    }
}
