<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HinhAnhSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hinh_anhs')->insert([
            // --- 10 Ảnh đại diện chính cho 10 Địa Điểm ---
            [
                'ma_hinh_anh'   => 1,
                'ma_dia_diem'   => 1, // Bà Nà Hills
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 2,
                'ma_dia_diem'   => 2, // Bán đảo Sơn Trà
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 3,
                'ma_dia_diem'   => 3, // Ngũ Hành Sơn
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 4,
                'ma_dia_diem'   => 4, // Cầu Rồng Đà Nẵng
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1528127269322-539801943592',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 5,
                'ma_dia_diem'   => 5, // Chợ Đêm Sơn Trà
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 6,
                'ma_dia_diem'   => 6, // Biển Mỹ Khê
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 7,
                'ma_dia_diem'   => 7, // Suối Khoáng Nóng Núi Thần Tài
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 8,
                'ma_dia_diem'   => 8, // Chùa Linh Ứng Bãi Bụt
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1548013146-72479768bada',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 9,
                'ma_dia_diem'   => 9, // Bảo Tàng Điêu Khắc Chăm
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1565008447742-97f6f38c985c',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 10,
                'ma_dia_diem'   => 10, // Đèo Hải Vân
                'ma_tour'       => null,
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4',
                'la_anh_chinh'  => true,
            ],

            // --- 10 Ảnh đại diện chính cho 10 Tour Du Lịch ---
            [
                'ma_hinh_anh'   => 11,
                'ma_dia_diem'   => null,
                'ma_tour'       => 1, // Tour Bà Nà Hills
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 12,
                'ma_dia_diem'   => null,
                'ma_tour'       => 2, // Tour Sơn Trà Chùa Linh Ứng
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1570789210967-2cac24afeb00',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 13,
                'ma_dia_diem'   => null,
                'ma_tour'       => 3, // Tour Cù Lao Chàm
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 14,
                'ma_dia_diem'   => null,
                'ma_tour'       => 4, // Tour Phố Cổ Hội An
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1557160854-e1e89fdd3286',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 15,
                'ma_dia_diem'   => null,
                'ma_tour'       => 5, // Tour Ngũ Hành Sơn
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 16,
                'ma_dia_diem'   => null,
                'ma_tour'       => 6, // Tour Rừng Dừa Bảy Mẫu
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 17,
                'ma_dia_diem'   => null,
                'ma_tour'       => 7, // Tour Núi Thần Tài
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 18,
                'ma_dia_diem'   => null,
                'ma_tour'       => 8, // Food Tour Ẩm Thực Đà Nẵng
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 19,
                'ma_dia_diem'   => null,
                'ma_tour'       => 9, // Tour Cố Đô Huế
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1569154941061-e231b4725ef1',
                'la_anh_chinh'  => true,
            ],
            [
                'ma_hinh_anh'   => 20,
                'ma_dia_diem'   => null,
                'ma_tour'       => 10, // Du Thuyền Sông Hàn Ngắm Cầu Rồng
                'ma_danh_gia'   => null,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1528127269322-539801943592',
                'la_anh_chinh'  => true,
            ],

            // --- 5 Ảnh check-in thực tế đính kèm Đánh Giá ---
            [
                'ma_hinh_anh'   => 21,
                'ma_dia_diem'   => null,
                'ma_tour'       => null,
                'ma_danh_gia'   => 1,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b',
                'la_anh_chinh'  => false,
            ],
            [
                'ma_hinh_anh'   => 22,
                'ma_dia_diem'   => null,
                'ma_tour'       => null,
                'ma_danh_gia'   => 2,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
                'la_anh_chinh'  => false,
            ],
            [
                'ma_hinh_anh'   => 23,
                'ma_dia_diem'   => null,
                'ma_tour'       => null,
                'ma_danh_gia'   => 6,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1528127269322-539801943592',
                'la_anh_chinh'  => false,
            ],
            [
                'ma_hinh_anh'   => 24,
                'ma_dia_diem'   => null,
                'ma_tour'       => null,
                'ma_danh_gia'   => 8,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5',
                'la_anh_chinh'  => false,
            ],
            [
                'ma_hinh_anh'   => 25,
                'ma_dia_diem'   => null,
                'ma_tour'       => null,
                'ma_danh_gia'   => 9,
                'thu_tu'        => 1,
                'duong_dan_anh' => 'https://images.unsplash.com/photo-1557160854-e1e89fdd3286',
                'la_anh_chinh'  => false,
            ],
        ]);
    }
}
