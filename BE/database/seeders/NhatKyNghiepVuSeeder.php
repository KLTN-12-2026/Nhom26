<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhatKyNghiepVuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nhat_ky_nghiep_vus')->insert([
            // 1. Phê duyệt đối tác Viet Discovery
            [
                'ma_nhat_ky'         => 1,
                'ma_nguoi_thuc_hien' => 1,
                'ma_doi_tac'         => 1,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Hồ sơ pháp lý giấy phép kinh doanh lữ hành quốc tế đầy đủ hợp lệ',
                'ngay_tao'           => now()->subDays(15),
            ],
            // 2. Phê duyệt đối tác Sơn Trà Eco
            [
                'ma_nhat_ky'         => 2,
                'ma_nguoi_thuc_hien' => 1,
                'ma_doi_tac'         => 2,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Doanh nghiệp đạt tiêu chuẩn du lịch sinh thái và bảo vệ môi trường',
                'ngay_tao'           => now()->subDays(14),
            ],
            // 3. Phê duyệt tour 1 (Bà Nà Hills)
            [
                'ma_nhat_ky'         => 3,
                'ma_nguoi_thuc_hien' => 1,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => 1,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Lộ trình và giá tour phù hợp chính sách niêm yết trên sàn',
                'ngay_tao'           => now()->subDays(12),
            ],
            // 4. Phê duyệt tour 2 (Sơn Trà)
            [
                'ma_nhat_ky'         => 4,
                'ma_nguoi_thuc_hien' => 1,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => 2,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'da_duyet',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Thông tin thời gian và phương tiện di chuyển đạt chuẩn an toàn',
                'ngay_tao'           => now()->subDays(11),
            ],
            // 5. Khách đặt tour 1 thành công
            [
                'ma_nhat_ky'         => 5,
                'ma_nguoi_thuc_hien' => 4,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 1,
                'trang_thai_cu'      => null,
                'trang_thai_moi'     => 'cho_xac_nhan',
                'hanh_dong'          => 'tao_don',
                'ly_do'              => 'Khách hàng hoàn tất thanh toán VNPay trực tuyến',
                'ngay_tao'           => now()->subDays(10),
            ],
            // 6. Đối tác xác nhận đơn 1
            [
                'ma_nhat_ky'         => 6,
                'ma_nguoi_thuc_hien' => 2,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 1,
                'trang_thai_cu'      => 'cho_xac_nhan',
                'trang_thai_moi'     => 'da_xac_nhan',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Đã xếp hướng dẫn viên và phương tiện đón khách đúng hẹn',
                'ngay_tao'           => now()->subDays(10),
            ],
            // 7. Khách đặt tour 2
            [
                'ma_nhat_ky'         => 7,
                'ma_nguoi_thuc_hien' => 5,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 2,
                'trang_thai_cu'      => null,
                'trang_thai_moi'     => 'cho_xac_nhan',
                'hanh_dong'          => 'tao_don',
                'ly_do'              => 'Khách hàng thanh toán ví MoMo',
                'ngay_tao'           => now()->subDays(9),
            ],
            // 8. Đối tác xác nhận đơn 2
            [
                'ma_nhat_ky'         => 8,
                'ma_nguoi_thuc_hien' => 3,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 2,
                'trang_thai_cu'      => 'cho_xac_nhan',
                'trang_thai_moi'     => 'da_xac_nhan',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Xác nhận giữ chỗ xe đưa đón tour bán đảo',
                'ngay_tao'           => now()->subDays(9),
            ],
            // 9. Duyệt hiển thị đánh giá
            [
                'ma_nhat_ky'         => 9,
                'ma_nguoi_thuc_hien' => 1,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => 1,
                'ma_dat_tour'        => null,
                'trang_thai_cu'      => 'cho_duyet',
                'trang_thai_moi'     => 'hien_thi',
                'hanh_dong'          => 'phe_duyet',
                'ly_do'              => 'Nội dung nhận xét tích cực, văn minh, phù hợp văn hóa du lịch',
                'ngay_tao'           => now()->subDays(5),
            ],
            // 10. Hoàn thành tour 1
            [
                'ma_nhat_ky'         => 10,
                'ma_nguoi_thuc_hien' => 2,
                'ma_doi_tac'         => null,
                'ma_dia_diem'        => null,
                'ma_tour'            => null,
                'ma_danh_gia'        => null,
                'ma_dat_tour'        => 1,
                'trang_thai_cu'      => 'da_xac_nhan',
                'trang_thai_moi'     => 'hoan_thanh',
                'hanh_dong'          => 'doi_trang_thai',
                'ly_do'              => 'Đoàn khách kết thúc chuyến tham quan an toàn tốt đẹp',
                'ngay_tao'           => now()->subDays(2),
            ],
        ]);
    }
}
