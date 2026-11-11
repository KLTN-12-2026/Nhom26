<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chuc_vus')->insert([
            [
                'ma_chuc_vu'  => 1,
                'ten_chuc_vu' => 'quan_tri_vien',
                'mo_ta'       => 'Quản trị viên toàn hệ thống, toàn quyền quản trị và phân quyền',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 2,
                'ten_chuc_vu' => 'doi_tac',
                'mo_ta'       => 'Đối tác doanh nghiệp du lịch lữ hành, tạo và vận hành tour',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 3,
                'ten_chuc_vu' => 'du_khach',
                'mo_ta'       => 'Người dùng du khách sử dụng hệ thống lên lịch trình và đặt tour',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 4,
                'ten_chuc_vu' => 'kiem_duyet_vien',
                'mo_ta'       => 'Chuyên viên kiểm duyệt hồ sơ đối tác, điểm đến POI và đánh giá du khách',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 5,
                'ten_chuc_vu' => 'dieu_hanh_tour',
                'mo_ta'       => 'Nhân viên điều phối lịch trình, xe đón trả và danh sách khách tham gia',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 6,
                'ten_chuc_vu' => 'cham_soc_khach_hang',
                'mo_ta'       => 'Nhân viên trực tổng đài hỗ trợ du khách và xử lý khiếu nại dịch vụ',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 7,
                'ten_chuc_vu' => 'ke_toan_tai_chinh',
                'mo_ta'       => 'Kế toán viên đối soát hoa hồng sàn, hóa đơn và cổng thanh toán',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 8,
                'ten_chuc_vu' => 'huong_dan_vien',
                'mo_ta'       => 'Hướng dẫn viên du lịch phụ trách đoàn và điểm dừng thực địa',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 9,
                'ten_chuc_vu' => 'quan_ly_doi_tac',
                'mo_ta'       => 'Trưởng phòng phát triển mạng lưới đối tác lữ hành và dịch vụ',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'ma_chuc_vu'  => 10,
                'ten_chuc_vu' => 'chuyen_vien_marketing',
                'mo_ta'       => 'Chuyên viên quản lý chiến dịch khuyến mại, voucher và truyền thông',
                'trang_thai'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
