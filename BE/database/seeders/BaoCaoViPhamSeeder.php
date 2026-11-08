<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaoCaoViPhamSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('bao_cao_vi_phams')->insert([
            [
                'ma_bao_cao'       => 1,
                'nguoi_bao_cao_id' => 21, // Nguyễn Văn An
                'ma_dia_diem'      => 5, // Chợ Đêm Sơn Trà
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Giá giữ xe và một số sạp ẩm thực niêm yết chênh lệch so với thực tế.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 1, // Super Admin
                'ket_qua_xu_ly'    => 'Đã liên hệ ban quản lý xác minh và bổ sung thông tin lưu ý bảng giá.',
                'ngay_xu_ly'       => $now->copy()->subDays(4),
                'created_at'       => $now->copy()->subDays(6),
                'updated_at'       => $now->copy()->subDays(4),
            ],
            [
                'ma_bao_cao'       => 2,
                'nguoi_bao_cao_id' => 22, // Trần Thị Bình
                'ma_dia_diem'      => null,
                'ma_tour'          => null,
                'ma_danh_gia'      => 5,
                'loai_ly_do'       => 'spam',
                'mo_ta'            => 'Bình luận nghi vấn quảng cáo chéo dịch vụ vận chuyển ngoài luồng.',
                'trang_thai_xu_ly' => 'bac_bo',
                'nguoi_xu_ly_id'   => 2, // Lê Thị Kim Ngân (Kiểm duyệt viên)
                'ket_qua_xu_ly'    => 'Đánh giá mang tính chia sẻ trải nghiệm cá nhân hợp lệ, không vi phạm.',
                'ngay_xu_ly'       => $now->copy()->subDays(2),
                'created_at'       => $now->copy()->subDays(3),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 3,
                'nguoi_bao_cao_id' => 23, // Hoàng Thu Hà
                'ma_dia_diem'      => 1, // Bà Nà Hills
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Giờ vận hành cáp treo chuyến cuối có sự thay đổi vào mùa đông.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 1,
                'ket_qua_xu_ly'    => 'Đã cập nhật khung giờ mở cửa và lịch cáp treo mùa thấp điểm.',
                'ngay_xu_ly'       => $now->copy()->subDays(3),
                'created_at'       => $now->copy()->subDays(5),
                'updated_at'       => $now->copy()->subDays(3),
            ],
            [
                'ma_bao_cao'       => 4,
                'nguoi_bao_cao_id' => 24, // Đặng Quang Huy
                'ma_dia_diem'      => null,
                'ma_tour'          => 3, // Tour Cù Lao Chàm
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Yêu cầu làm rõ các trường hợp du khách say sóng hoặc người có tiền sử tim mạch.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 2,
                'ket_qua_xu_ly'    => 'Đã nhắc nhở đối tác cập nhật điều kiện sức khỏe vào phần lưu ý tour.',
                'ngay_xu_ly'       => $now->copy()->subDays(2),
                'created_at'       => $now->copy()->subDays(4),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 5,
                'nguoi_bao_cao_id' => 25, // Vũ Mai Phương
                'ma_dia_diem'      => 4, // Cầu Rồng
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Lịch phun lửa phun nước vào ngày lễ cần ghi rõ khung giờ cụ thể.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 1,
                'ket_qua_xu_ly'    => 'Đã bổ sung thông báo lịch biểu diễn 21h00 thứ Bảy, Chủ Nhật và các dịp lễ lớn.',
                'ngay_xu_ly'       => $now->copy()->subDays(1),
                'created_at'       => $now->copy()->subDays(3),
                'updated_at'       => $now->copy()->subDays(1),
            ],
            [
                'ma_bao_cao'       => 6,
                'nguoi_bao_cao_id' => 26, // Trương Quốc Bảo
                'ma_dia_diem'      => null,
                'ma_tour'          => 8, // Food Tour
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Quán bánh xèo trong lịch trình tour đã dời địa điểm sang đường mới.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subDays(2),
                'updated_at'       => $now->copy()->subDays(2),
            ],
            [
                'ma_bao_cao'       => 7,
                'nguoi_bao_cao_id' => 27, // Lê Thị Mai
                'ma_dia_diem'      => null,
                'ma_tour'          => null,
                'ma_danh_gia'      => 3,
                'loai_ly_do'       => 'spam',
                'mo_ta'            => 'Bình luận chứa liên kết dẫn ngoài khả nghi.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 2,
                'ket_qua_xu_ly'    => 'Đã kiểm tra nội dung và lọc bỏ các từ khóa quảng cáo.',
                'ngay_xu_ly'       => $now->copy()->subDay(),
                'created_at'       => $now->copy()->subDays(2),
                'updated_at'       => $now->copy()->subDay(),
            ],
            [
                'ma_bao_cao'       => 8,
                'nguoi_bao_cao_id' => 28, // Nguyễn Đức Thắng
                'ma_dia_diem'      => 7, // Núi Thần Tài
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Hình ảnh review có xuất hiện hình ảnh cá nhân chưa xin phép người chụp.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy()->subDay(),
                'updated_at'       => $now->copy()->subDay(),
            ],
            [
                'ma_bao_cao'       => 9,
                'nguoi_bao_cao_id' => 29, // Phan Nhật Minh
                'ma_dia_diem'      => null,
                'ma_tour'          => 10, // Du thuyền sông Hàn
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'sai_thong_tin',
                'mo_ta'            => 'Thông tin bến cảng xuất phát đang ghi bến cũ đối diện bảo tàng Chăm.',
                'trang_thai_xu_ly' => 'cho_xu_ly',
                'nguoi_xu_ly_id'   => null,
                'ket_qua_xu_ly'    => null,
                'ngay_xu_ly'       => null,
                'created_at'       => $now->copy(),
                'updated_at'       => $now->copy(),
            ],
            [
                'ma_bao_cao'       => 10,
                'nguoi_bao_cao_id' => 21, // Nguyễn Văn An
                'ma_dia_diem'      => 10, // Đèo Hải Vân
                'ma_tour'          => null,
                'ma_danh_gia'      => null,
                'loai_ly_do'       => 'khong_phu_hop',
                'mo_ta'            => 'Cảnh báo đoạn sương mù dày đặc và trơn trượt vào buổi sáng sớm.',
                'trang_thai_xu_ly' => 'da_xu_ly',
                'nguoi_xu_ly_id'   => 1,
                'ket_qua_xu_ly'    => 'Đã ghim khuyến cáo an toàn đường đèo trong phần kinh nghiệm du lịch.',
                'ngay_xu_ly'       => $now->copy(),
                'created_at'       => $now->copy()->subHours(6),
                'updated_at'       => $now->copy(),
            ],
        ]);
    }
}
