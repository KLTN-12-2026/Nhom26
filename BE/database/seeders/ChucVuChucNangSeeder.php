<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuChucNangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chuc_vu_chuc_nangs')->delete();

        $records = [];

        // 1. Quản trị viên (ma_chuc_vu: 1) - Toàn quyền 48 chức năng
        for ($i = 1; $i <= 48; $i++) {
            $records[] = ['ma_chuc_vu' => 1, 'ma_chuc_nang' => $i];
        }

        // 2. Đối tác (ma_chuc_vu: 2) - Quản lý tour, điểm đến, voucher, đơn đặt tour và thống kê doanh thu
        $doiTacFuncs = [
            15, 16, 17, 18, 21,         // Tour: xem, thêm, sửa, xóa, đóng/mở bán
            22, 23,                     // Địa điểm: xem, thêm địa điểm đề xuất
            27, 28, 29, 31,             // Đặt tour: xem, xác nhận, từ chối, xuất hóa đơn
            32, 33, 34, 35, 36,         // Voucher: xem, thêm, sửa, xóa, kích hoạt
            37,                         // Đánh giá: xem đánh giá
            42, 43, 45,                 // Thống kê: xem doanh thu, đơn hàng, xuất excel
        ];
        foreach ($doiTacFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 2, 'ma_chuc_nang' => $cn];
        }

        // 3. Du khách (ma_chuc_vu: 3)
        foreach ([15, 22, 32] as $cn) {
            $records[] = ['ma_chuc_vu' => 3, 'ma_chuc_nang' => $cn];
        }

        // 4. Kiểm duyệt viên (ma_chuc_vu: 4) - Phê duyệt đối tác, tour, địa điểm, đánh giá & báo cáo
        $kiemDuyetFuncs = [
            11, 12, 13, 14,             // Đối tác: xem, duyệt, từ chối, khóa
            15, 19, 20,                 // Tour: xem, duyệt, từ chối
            22, 26,                     // Địa điểm: xem, duyệt
            37, 38, 39, 40, 41,         // Đánh giá & Báo cáo: xem, duyệt, ẩn đánh giá, xem báo cáo, xử lý vi phạm
        ];
        foreach ($kiemDuyetFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 4, 'ma_chuc_nang' => $cn];
        }

        // 5. Điều hành tour (ma_chuc_vu: 5)
        $dieuHanhFuncs = [
            15, 17, 21,                 // Tour: xem, sửa, đóng mở bán
            22,                         // Địa điểm: xem
            27, 28, 29,                 // Đặt tour: xem, xác nhận, từ chối
        ];
        foreach ($dieuHanhFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 5, 'ma_chuc_nang' => $cn];
        }

        // 6. Chăm sóc khách hàng (ma_chuc_vu: 6)
        $cskhFuncs = [
            1,                          // Người dùng: xem hồ sơ
            15,                         // Tour: xem
            27, 30,                     // Đặt tour: xem, hỗ trợ hủy tour hoàn tiền
            37,                         // Đánh giá: xem
            40, 41,                     // Báo cáo: xem và tiếp nhận xử lý khiếu nại
        ];
        foreach ($cskhFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 6, 'ma_chuc_nang' => $cn];
        }

        // 7. Kế toán tài chính (ma_chuc_vu: 7)
        $keToanFuncs = [
            27, 31,                     // Đặt tour: xem đơn, xuất hóa đơn chứng từ
            42, 43, 44, 45,             // Thống kê: doanh thu, đơn hàng, hoa hồng đối tác, xuất Excel
        ];
        foreach ($keToanFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 7, 'ma_chuc_nang' => $cn];
        }

        // 8. Hướng dẫn viên (ma_chuc_vu: 8)
        foreach ([15, 22, 27] as $cn) {
            $records[] = ['ma_chuc_vu' => 8, 'ma_chuc_nang' => $cn];
        }

        // 9. Quản trị địa điểm / Quản lý đối tác (ma_chuc_vu: 9)
        $quanLyFuncs = [
            11, 12, 13, 14,             // Đối tác: xem, duyệt, từ chối, khóa
            22, 23, 24, 26,             // Địa điểm: xem, thêm, sửa, duyệt
            44,                         // Thống kê đối tác
        ];
        foreach ($quanLyFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 9, 'ma_chuc_nang' => $cn];
        }

        // 10. Chuyên viên Marketing (ma_chuc_vu: 10)
        $marketingFuncs = [
            15,                         // Tour: xem
            32, 33, 34, 35, 36,         // Voucher: xem, thêm, sửa, xóa, kích hoạt
            42, 43, 45,                 // Thống kê: xem doanh thu, đơn hàng, xuất Excel
        ];
        foreach ($marketingFuncs as $cn) {
            $records[] = ['ma_chuc_vu' => 10, 'ma_chuc_nang' => $cn];
        }

        DB::table('chuc_vu_chuc_nangs')->insert($records);
    }
}
