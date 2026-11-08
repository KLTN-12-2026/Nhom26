<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chuc_nangs')->insert([
            [
                'ma_chuc_nang'       => 1,
                'ten_chuc_nang'      => 'quan_ly_nguoi_dung',
                'ma_nhom_chuc_nang'  => 1,
                'mo_ta'              => 'Xem và quản lý tài khoản người dùng, khóa/mở tài khoản',
                'duong_dan'          => '/admin/nguoi-dung',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 2,
                'ten_chuc_nang'      => 'quan_ly_phan_quyen',
                'ma_nhom_chuc_nang'  => 1,
                'mo_ta'              => 'Phân quyền chức vụ, vai trò và phân bổ quyền hệ thống',
                'duong_dan'          => '/admin/phan-quyen',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 3,
                'ten_chuc_nang'      => 'duyet_doi_tac',
                'ma_nhom_chuc_nang'  => 1,
                'mo_ta'              => 'Phê duyệt hồ sơ đăng ký và thẩm định giấy phép đối tác',
                'duong_dan'          => '/admin/doi-tac',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 4,
                'ten_chuc_nang'      => 'quan_ly_tour',
                'ma_nhom_chuc_nang'  => 2,
                'mo_ta'              => 'Thêm, sửa, đóng/mở bán và cập nhật thông tin tour',
                'duong_dan'          => '/admin/tour',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 5,
                'ten_chuc_nang'      => 'duyet_tour',
                'ma_nhom_chuc_nang'  => 2,
                'mo_ta'              => 'Kiểm duyệt chương trình tour du lịch và lộ trình di chuyển',
                'duong_dan'          => '/admin/duyet-tour',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 6,
                'ten_chuc_nang'      => 'quan_ly_dia_diem',
                'ma_nhom_chuc_nang'  => 3,
                'mo_ta'              => 'Thêm mới và cập nhật kho dữ liệu địa điểm du lịch OSM',
                'duong_dan'          => '/admin/kiem-duyet-dia-diem',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 7,
                'ten_chuc_nang'      => 'duyet_dia_diem',
                'ma_nhom_chuc_nang'  => 3,
                'mo_ta'              => 'Kiểm duyệt địa điểm đề xuất (POI) từ cộng đồng và đối tác',
                'duong_dan'          => '/admin/duyet-dia-diem',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 8,
                'ten_chuc_nang'      => 'quan_ly_voucher',
                'ma_nhom_chuc_nang'  => 4,
                'mo_ta'              => 'Phát hành mã voucher sàn, chiến dịch giảm giá và ngân sách',
                'duong_dan'          => '/admin/voucher',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 9,
                'ten_chuc_nang'      => 'quan_ly_dat_tour',
                'ma_nhom_chuc_nang'  => 2,
                'mo_ta'              => 'Xử lý đặt tour, kiểm tra chỗ trống và xác nhận thanh toán',
                'duong_dan'          => '/admin/dat-tour',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 10,
                'ten_chuc_nang'      => 'cau_hinh_he_thong',
                'ma_nhom_chuc_nang'  => 5,
                'mo_ta'              => 'Thiết lập tham số thuật toán AI Planner và cấu hình cổng dịch vụ',
                'duong_dan'          => '/admin/cau-hinh-he-thong',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 11,
                'ten_chuc_nang'      => 'kiem_duyet_danh_gia',
                'ma_nhom_chuc_nang'  => 6,
                'mo_ta'              => 'Kiểm duyệt nhận xét, phát hiện spam và xử lý đánh giá xấu',
                'duong_dan'          => '/admin/danh-gia',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
            [
                'ma_chuc_nang'       => 12,
                'ten_chuc_nang'      => 'thong_ke_doanh_thu',
                'ma_nhom_chuc_nang'  => 7,
                'mo_ta'              => 'Xem dashboard báo cáo tài chính, doanh thu GMV và tăng trưởng',
                'duong_dan'          => '/admin/thong-ke',
                'trang_thai'         => 1,
                'created_at'         => now(),
                'updated_at'         => now(),
            ],
        ]);
    }
}
