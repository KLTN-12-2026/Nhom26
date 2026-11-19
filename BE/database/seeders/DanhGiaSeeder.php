<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('danh_gias')->insert([
            // 1. Đánh giá địa điểm Bà Nà Hills
            [
                'ma_danh_gia'        => 1,
                'ma_nguoi_dung'      => 21, // Nguyễn Văn An
                'ma_dia_diem'        => 1,
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Cầu Vàng và Làng Pháp rất đẹp, không khí mát mẻ trong lành như trời Âu. Rất đáng trải nghiệm!',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 2, // Lê Thị Kim Ngân (Kiểm duyệt viên)
                'ngay_kiem_duyet'    => $now->copy()->subDays(5),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(6),
                'updated_at'         => $now->copy()->subDays(6),
            ],
            // 2. Đánh giá địa điểm Bán Đảo Sơn Trà
            [
                'ma_danh_gia'        => 2,
                'ma_nguoi_dung'      => 22, // Trần Thị Bình
                'ma_dia_diem'        => 2,
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Chùa Linh Ứng uy nghiêm, tượng Phật Bà Quan Âm hướng ra biển lớn tuyệt đẹp. Khí hậu mát mẻ, gặp được voọc chà vá chân nâu.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 2,
                'ngay_kiem_duyet'    => $now->copy()->subDays(4),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
            // 3. Đánh giá địa điểm Ngũ Hành Sơn
            [
                'ma_danh_gia'        => 3,
                'ma_nguoi_dung'      => 23, // Hoàng Thu Hà
                'ma_dia_diem'        => 3,
                'ma_tour'            => null,
                'so_sao'             => 4,
                'noi_dung'           => 'Động Huyền Không kỳ vĩ, ánh sáng chiếu từ trần động xuống rất huyền ảo. Nên mang giày thể thao để dễ leo bậc đá.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 2,
                'ngay_kiem_duyet'    => $now->copy()->subDays(3),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(4),
                'updated_at'         => $now->copy()->subDays(4),
            ],
            // 4. Đánh giá địa điểm Cầu Rồng
            [
                'ma_danh_gia'        => 4,
                'ma_nguoi_dung'      => 24, // Đặng Quang Huy
                'ma_dia_diem'        => 4,
                'ma_tour'            => null,
                'so_sao'             => 5,
                'noi_dung'           => 'Xem rồng phun lửa và phun nước tối thứ 7 rất sôi động và mãn nhãn. Không khí bên sông Hàn buổi tối cực kỳ nhộn nhịp.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 2,
                'ngay_kiem_duyet'    => $now->copy()->subDays(2),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(3),
                'updated_at'         => $now->copy()->subDays(3),
            ],
            // 5. Đánh giá địa điểm Chợ Đêm Sơn Trà
            [
                'ma_danh_gia'        => 5,
                'ma_nguoi_dung'      => 25, // Vũ Mai Phương
                'ma_dia_diem'        => 5,
                'ma_tour'            => null,
                'so_sao'             => 4,
                'noi_dung'           => 'Thiên đường ăn vặt với hải sản nướng, ốc hút, bánh tráng kẹp. Giá cả phải chăng, người bán thân thiện.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 2,
                'ngay_kiem_duyet'    => $now->copy()->subDay(),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(2),
                'updated_at'         => $now->copy()->subDays(2),
            ],

            // 6. Đánh giá tour 1
            [
                'ma_danh_gia'        => 6,
                'ma_nguoi_dung'      => 21, // Nguyễn Văn An
                'ma_dia_diem'        => null,
                'ma_tour'            => 1,
                'so_sao'             => 5,
                'noi_dung'           => 'Dịch vụ của đối tác Viet Discovery rất tuyệt vời! Xe đón đúng giờ, hướng dẫn viên am hiểu lịch sử, buffet trưa ngon miệng.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 1, // Super Admin
                'ngay_kiem_duyet'    => $now->copy()->subDays(8),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(9),
                'updated_at'         => $now->copy()->subDays(9),
            ],
            // 7. Đánh giá tour 2
            [
                'ma_danh_gia'        => 7,
                'ma_nguoi_dung'      => 22, // Trần Thị Bình
                'ma_dia_diem'        => null,
                'ma_tour'            => 2,
                'so_sao'             => 5,
                'noi_dung'           => 'Tour nửa ngày rất phù hợp cho gia đình. Khung cảnh bán đảo Sơn Trà tuyệt đẹp, ghé Chùa Linh Ứng cầu an rất thanh tịnh.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 1,
                'ngay_kiem_duyet'    => $now->copy()->subDays(7),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(8),
                'updated_at'         => $now->copy()->subDays(8),
            ],
            // 8. Đánh giá tour 3
            [
                'ma_danh_gia'        => 8,
                'ma_nguoi_dung'      => 23, // Hoàng Thu Hà
                'ma_dia_diem'        => null,
                'ma_tour'            => 3,
                'so_sao'             => 5,
                'noi_dung'           => 'Lặn ngắm san hô tại Cù Lao Chàm quá đỉnh! Nước biển trong vắt, cano lướt sóng cảm giác mạnh rất thích.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 1,
                'ngay_kiem_duyet'    => $now->copy()->subDays(6),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(7),
                'updated_at'         => $now->copy()->subDays(7),
            ],
            // 9. Đánh giá tour 4
            [
                'ma_danh_gia'        => 9,
                'ma_nguoi_dung'      => 24, // Đặng Quang Huy
                'ma_dia_diem'        => null,
                'ma_tour'            => 4,
                'so_sao'             => 5,
                'noi_dung'           => 'Thả hoa đăng trên sông Hoài Hội An vào ban đêm rất thơ mộng. Hướng dẫn viên chụp ảnh có tâm!',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 1,
                'ngay_kiem_duyet'    => $now->copy()->subDays(5),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(6),
                'updated_at'         => $now->copy()->subDays(6),
            ],
            // 10. Đánh giá tour 5
            [
                'ma_danh_gia'        => 10,
                'ma_nguoi_dung'      => 25, // Vũ Mai Phương
                'ma_dia_diem'        => null,
                'ma_tour'            => 5,
                'so_sao'             => 4,
                'noi_dung'           => 'Tìm hiểu làng đá mỹ nghệ Non Nước rất thú vị. Đường lên đỉnh Ngũ Hành Sơn bậc thang hơi dốc nhưng lên ngắm cảnh rất bõ công.',
                'trang_thai'         => 'hien_thi',
                'nguoi_kiem_duyet_id'=> 1,
                'ngay_kiem_duyet'    => $now->copy()->subDays(4),
                'ly_do_an'           => null,
                'created_at'         => $now->copy()->subDays(5),
                'updated_at'         => $now->copy()->subDays(5),
            ],
        ]);
    }
}
