<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChinhSachHuyTourSeeder extends Seeder
{
    public function run(): void
    {
        $m2 = now()->subMonths(2);
        $m1 = now()->subMonths(1);
        $d20 = now()->subDays(20);
        $d15 = now()->subDays(15);

        DB::table('chinh_sach_huy_tours')->insert([
            // Tour 1
            ['ma_chinh_sach' => 1,  'ma_tour' => 1,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 72,  'ti_le_hoan_tien' => 100.00, 'created_at' => $m2, 'updated_at' => $m2],
            ['ma_chinh_sach' => 2,  'ma_tour' => 1,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 48,  'ti_le_hoan_tien' => 70.00,  'created_at' => $m2, 'updated_at' => $m2],
            ['ma_chinh_sach' => 3,  'ma_tour' => 1,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 24,  'ti_le_hoan_tien' => 50.00,  'created_at' => $m2, 'updated_at' => $m2],
            // Tour 2
            ['ma_chinh_sach' => 4,  'ma_tour' => 2,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 72,  'ti_le_hoan_tien' => 100.00, 'created_at' => $m2, 'updated_at' => $m2],
            ['ma_chinh_sach' => 5,  'ma_tour' => 2,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 48,  'ti_le_hoan_tien' => 60.00,  'created_at' => $m2, 'updated_at' => $m2],
            // Tour 3
            ['ma_chinh_sach' => 6,  'ma_tour' => 3,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 48,  'ti_le_hoan_tien' => 100.00, 'created_at' => $m2, 'updated_at' => $m2],
            ['ma_chinh_sach' => 7,  'ma_tour' => 3,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 24,  'ti_le_hoan_tien' => 50.00,  'created_at' => $m2, 'updated_at' => $m2],
            // Tour 4
            ['ma_chinh_sach' => 8,  'ma_tour' => 4,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 24,  'ti_le_hoan_tien' => 100.00, 'created_at' => $m1, 'updated_at' => $m1],
            // Tour 5
            ['ma_chinh_sach' => 9,  'ma_tour' => 5,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 72,  'ti_le_hoan_tien' => 100.00, 'created_at' => $m1, 'updated_at' => $m1],
            // Tour 6
            ['ma_chinh_sach' => 10, 'ma_tour' => 6,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 48,  'ti_le_hoan_tien' => 80.00,  'created_at' => $m1, 'updated_at' => $m1],
            // Tour 7
            ['ma_chinh_sach' => 11, 'ma_tour' => 7,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 48,  'ti_le_hoan_tien' => 90.00,  'created_at' => $d20, 'updated_at' => $d20],
            // Tour 8
            ['ma_chinh_sach' => 12, 'ma_tour' => 8,  'phien_ban' => 1, 'so_gio_truoc_khoi_hanh' => 24,  'ti_le_hoan_tien' => 100.00, 'created_at' => $d15, 'updated_at' => $d15],
        ]);
    }
}
