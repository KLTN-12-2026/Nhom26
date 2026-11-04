<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chuc_nangs', function (Blueprint $table) {
            $table->increments('ma_chuc_nang');
            $table->string('ten_chuc_nang', 100)->unique();
            $table->string('nhom_chuc_nang', 50)->comment('nguoi_dung, tour, dia_diem, voucher, he_thong');
            $table->string('mo_ta', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuc_nangs');
    }
};
