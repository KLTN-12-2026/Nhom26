<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhomChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nhom_chuc_nangs')->insert([
            [
                'ma_nhom_chuc_nang'  => 1,
                'ten_nhom_chuc_nang' => 'Quản lý Người Dùng & Phân Quyền',
                'mo_ta'              => 'Quản lý tài khoản, chức vụ và phân quyền hệ thống',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 2,
                'ten_nhom_chuc_nang' => 'Quản lý Tour Du Lịch',
                'mo_ta'              => 'Quản lý danh mục tour, lịch trình, đặt tour và phê duyệt tour',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 3,
                'ten_nhom_chuc_nang' => 'Quản lý Điểm Đến & Địa Danh',
                'mo_ta'              => 'Quản lý kho dữ liệu địa điểm du lịch, POI và duyệt đề xuất',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 4,
                'ten_nhom_chuc_nang' => 'Quản lý Voucher & Khuyến Mãi',
                'mo_ta'              => 'Phát hành mã giảm giá, chương trình khuyến mãi',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 5,
                'ten_nhom_chuc_nang' => 'Cấu Hình Hệ Thống & AI',
                'mo_ta'              => 'Cấu hình tham số thuật toán AI Planner và hệ thống',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 6,
                'ten_nhom_chuc_nang' => 'Kiểm Duyệt Đánh Giá',
                'mo_ta'              => 'Kiểm duyệt nhận xét, phát hiện spam và xử lý đánh giá',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_nhom_chuc_nang'  => 7,
                'ten_nhom_chuc_nang' => 'Thống Kê & Báo Cáo',
                'mo_ta'              => 'Báo cáo doanh thu, tài chính và phân tích nghiệp vụ',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
        ]);
    }
}

