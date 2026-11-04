<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThongBaoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('thong_baos')->insert([
            [
                'ma_thong_bao'       => 1,
                'ma_nguoi_nhan'      => 4,
                'tieu_de'            => 'Xác nhận đặt tour thành công',
                'noi_dung'           => 'Đơn hàng ORD20261024001 của bạn đã được đối tác xác nhận. Chúc bạn có chuyến đi trọn vẹn!',
                'loai_thong_bao'     => 'dat_tour',
                'duong_dan_lien_ket' => '/don-hang/ORD20261024001',
                'da_doc'             => true,
                'ngay_tao'           => now()->subDays(10),
            ],
            [
                'ma_thong_bao'       => 2,
                'ma_nguoi_nhan'      => 2,
                'tieu_de'            => 'Có đơn đặt tour mới',
                'noi_dung'           => 'Khách hàng Nguyễn Văn An vừa đặt Tour VIP Bà Nà Hills. Vui lòng chuẩn bị đón tiếp chu đáo.',
                'loai_thong_bao'     => 'dat_tour',
                'duong_dan_lien_ket' => '/doi-tac/don-hang/1',
                'da_doc'             => true,
                'ngay_tao'           => now()->subDays(10),
            ],
            [
                'ma_thong_bao'       => 3,
                'ma_nguoi_nhan'      => 5,
                'tieu_de'            => 'Thanh toán thành công',
                'noi_dung'           => 'Giao dịch qua ví MoMo cho đơn hàng ORD20261025002 đã hoàn tất.',
                'loai_thong_bao'     => 'dat_tour',
                'duong_dan_lien_ket' => '/don-hang/ORD20261025002',
                'da_doc'             => true,
                'ngay_tao'           => now()->subDays(9),
            ],
            [
                'ma_thong_bao'       => 4,
                'ma_nguoi_nhan'      => 3,
                'tieu_de'            => 'Phê duyệt hồ sơ doanh nghiệp',
                'noi_dung'           => 'Hồ sơ pháp lý của Công Ty CP Lữ Hành Sơn Trà Eco đã được Quản trị viên xét duyệt thành công.',
                'loai_thong_bao'     => 'kiem_duyet',
                'duong_dan_lien_ket' => '/doi-tac/ho-so',
                'da_doc'             => true,
                'ngay_tao'           => now()->subDays(8),
            ],
            [
                'ma_thong_bao'       => 5,
                'ma_nguoi_nhan'      => 6,
                'tieu_de'            => 'Lịch khởi hành sắp diễn ra',
                'noi_dung'           => 'Tour Cù Lao Chàm của bạn sẽ khởi hành lúc 07:30 ngày mai. Vui lòng có mặt đúng giờ tại điểm hẹn cảng Cửa Đại.',
                'loai_thong_bao'     => 'nhac_nho',
                'duong_dan_lien_ket' => '/don-hang/ORD20261026003',
                'da_doc'             => false,
                'ngay_tao'           => now()->subDays(7),
            ],
            [
                'ma_thong_bao'       => 6,
                'ma_nguoi_nhan'      => 7,
                'tieu_de'            => 'Ưu đãi đặc quyền dành riêng cho bạn',
                'noi_dung'           => 'Tặng bạn mã voucher SUMMER50 giảm 50.000đ khi đặt bất kỳ tour du thuyền sông Hàn trong tuần này!',
                'loai_thong_bao'     => 'he_thong',
                'duong_dan_lien_ket' => '/vouchers',
                'da_doc'             => false,
                'ngay_tao'           => now()->subDays(5),
            ],
            [
                'ma_thong_bao'       => 7,
                'ma_nguoi_nhan'      => 1, // Admin
                'tieu_de'            => 'Báo cáo vi phạm mới cần xử lý',
                'noi_dung'           => 'Du khách đã gửi báo cáo sai lệch thông tin địa điểm Chợ Đêm Sơn Trà.',
                'loai_thong_bao'     => 'kiem_duyet',
                'duong_dan_lien_ket' => '/admin/bao-cao-vi-pham',
                'da_doc'             => true,
                'ngay_tao'           => now()->subDays(4),
            ],
            [
                'ma_thong_bao'       => 8,
                'ma_nguoi_nhan'      => 8,
                'tieu_de'            => 'Nhắc nhở hoàn tất thanh toán',
                'noi_dung'           => 'Đơn hàng ORD20261101008 sẽ hết hạn giữ chỗ sau 60 phút. Vui lòng thanh toán để bảo đảm quyền lợi.',
                'loai_thong_bao'     => 'nhac_nho',
                'duong_dan_lien_ket' => '/thanh-toan/hoa-don/8',
                'da_doc'             => false,
                'ngay_tao'           => now()->subDays(2),
            ],
            [
                'ma_thong_bao'       => 9,
                'ma_nguoi_nhan'      => 9,
                'tieu_de'            => 'Đánh giá chuyến đi của bạn',
                'noi_dung'           => 'Bạn vừa hoàn thành Tour Cố Đô Huế! Hãy để lại nhận xét và chia sẻ hình ảnh đẹp nhé.',
                'loai_thong_bao'     => 'he_thong',
                'duong_dan_lien_ket' => '/danh-gia/tour/9',
                'da_doc'             => false,
                'ngay_tao'           => now()->subDay(),
            ],
            [
                'ma_thong_bao'       => 10,
                'ma_nguoi_nhan'      => 10,
                'tieu_de'            => 'Chào mừng bạn đến với Đà Nẵng Smart Tour',
                'noi_dung'           => 'Khám phá các tour trải nghiệm hàng đầu Đà Nẵng với công nghệ AI cá nhân hóa lịch trình thông minh.',
                'loai_thong_bao'     => 'he_thong',
                'duong_dan_lien_ket' => '/kham-pha',
                'da_doc'             => true,
                'ngay_tao'           => now(),
            ],
        ]);
    }
}
