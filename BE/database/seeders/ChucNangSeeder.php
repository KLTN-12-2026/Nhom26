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
                'ma_chuc_nang'   => 1,
                'ten_chuc_nang'  => 'quan_ly_nguoi_dung',
                'nhom_chuc_nang' => 'nguoi_dung',
                'mo_ta'          => 'Xem và quản lý tài khoản người dùng, khóa/mở tài khoản',
            ],
            [
                'ma_chuc_nang'   => 2,
                'ten_chuc_nang'  => 'quan_ly_phan_quyen',
                'nhom_chuc_nang' => 'nguoi_dung',
                'mo_ta'          => 'Phân quyền chức vụ, vai trò và phân bổ quyền hệ thống',
            ],
            [
                'ma_chuc_nang'   => 3,
                'ten_chuc_nang'  => 'duyet_doi_tac',
                'nhom_chuc_nang' => 'nguoi_dung',
                'mo_ta'          => 'Phê duyệt hồ sơ đăng ký và thẩm định giấy phép đối tác',
            ],
            [
                'ma_chuc_nang'   => 4,
                'ten_chuc_nang'  => 'quan_ly_tour',
                'nhom_chuc_nang' => 'tour',
                'mo_ta'          => 'Thêm, sửa, đóng/mở bán và cập nhật thông tin tour',
            ],
            [
                'ma_chuc_nang'   => 5,
                'ten_chuc_nang'  => 'duyet_tour',
                'nhom_chuc_nang' => 'tour',
                'mo_ta'          => 'Kiểm duyệt chương trình tour du lịch và lộ trình di chuyển',
            ],
            [
                'ma_chuc_nang'   => 6,
                'ten_chuc_nang'  => 'quan_ly_dia_diem',
                'nhom_chuc_nang' => 'dia_diem',
                'mo_ta'          => 'Thêm mới và cập nhật kho dữ liệu địa điểm du lịch OSM',
            ],
            [
                'ma_chuc_nang'   => 7,
                'ten_chuc_nang'  => 'duyet_dia_diem',
                'nhom_chuc_nang' => 'dia_diem',
                'mo_ta'          => 'Kiểm duyệt địa điểm đề xuất (POI) từ cộng đồng và đối tác',
            ],
            [
                'ma_chuc_nang'   => 8,
                'ten_chuc_nang'  => 'quan_ly_voucher',
                'nhom_chuc_nang' => 'voucher',
                'mo_ta'          => 'Phát hành mã voucher sàn, chiến dịch giảm giá và ngân sách',
            ],
            [
                'ma_chuc_nang'   => 9,
                'ten_chuc_nang'  => 'quan_ly_dat_tour',
                'nhom_chuc_nang' => 'tour',
                'mo_ta'          => 'Xử lý đặt tour, kiểm tra chỗ trống và xác nhận thanh toán',
            ],
            [
                'ma_chuc_nang'   => 10,
                'ten_chuc_nang'  => 'cau_hinh_he_thong',
                'nhom_chuc_nang' => 'he_thong',
                'mo_ta'          => 'Thiết lập tham số thuật toán AI Planner và cấu hình cổng dịch vụ',
            ],
            [
                'ma_chuc_nang'   => 11,
                'ten_chuc_nang'  => 'kiem_duyet_danh_gia',
                'nhom_chuc_nang' => 'danh_gia',
                'mo_ta'          => 'Kiểm duyệt nhận xét, phát hiện spam và xử lý đánh giá xấu',
            ],
            [
                'ma_chuc_nang'   => 12,
                'ten_chuc_nang'  => 'thong_ke_doanh_thu',
                'nhom_chuc_nang' => 'bao_cao',
                'mo_ta'          => 'Xem dashboard báo cáo tài chính, doanh thu GMV và tăng trưởng',
            ],
        ]);
    }
}
