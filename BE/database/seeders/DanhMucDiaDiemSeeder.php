<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucDiaDiemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('danh_muc_dia_diems')->insert([
            ['ma_danh_muc' => 1,  'ten_danh_muc' => 'Danh lam thắng cảnh',             'bieu_tuong' => 'fa-mountain-sun',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 2,  'ten_danh_muc' => 'Di tích lịch sử & Văn hóa',        'bieu_tuong' => 'fa-landmark',       'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 3,  'ten_danh_muc' => 'Điểm vui chơi & Check-in',         'bieu_tuong' => 'fa-camera-retro',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 4,  'ten_danh_muc' => 'Ẩm thực & Đặc sản địa phương',    'bieu_tuong' => 'fa-utensils',       'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 5,  'ten_danh_muc' => 'Khu du lịch sinh thái',           'bieu_tuong' => 'fa-tree',           'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 6,  'ten_danh_muc' => 'Bãi biển & Thể thao nước',        'bieu_tuong' => 'fa-umbrella-beach', 'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 7,  'ten_danh_muc' => 'Điểm tâm linh & Chùa chiền',      'bieu_tuong' => 'fa-place-of-worship','created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 8,  'ten_danh_muc' => 'Chợ đêm & Phố đi bộ',            'bieu_tuong' => 'fa-bag-shopping',   'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 9,  'ten_danh_muc' => 'Khách sạn & Resort nghỉ dưỡng',   'bieu_tuong' => 'fa-hotel',          'created_at' => $now, 'updated_at' => $now],
            ['ma_danh_muc' => 10, 'ten_danh_muc' => 'Bảo tàng & Không gian nghệ thuật', 'bieu_tuong' => 'fa-palette',        'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
