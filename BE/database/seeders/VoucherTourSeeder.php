<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherTourSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('voucher_tours')->insert([
            ['ma_voucher' => 1,  'ma_tour' => 1],
            ['ma_voucher' => 1,  'ma_tour' => 2],
            ['ma_voucher' => 2,  'ma_tour' => 1],
            ['ma_voucher' => 3,  'ma_tour' => 2],
            ['ma_voucher' => 3,  'ma_tour' => 5],
            ['ma_voucher' => 4,  'ma_tour' => 3],
            ['ma_voucher' => 5,  'ma_tour' => 4],
            ['ma_voucher' => 6,  'ma_tour' => 1],
            ['ma_voucher' => 6,  'ma_tour' => 2],
            ['ma_voucher' => 7,  'ma_tour' => 5],
            ['ma_voucher' => 8,  'ma_tour' => 6],
            ['ma_voucher' => 9,  'ma_tour' => 9],
            ['ma_voucher' => 10, 'ma_tour' => 10],
        ]);
    }
}
