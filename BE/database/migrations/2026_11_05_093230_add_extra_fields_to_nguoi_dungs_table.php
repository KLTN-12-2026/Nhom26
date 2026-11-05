<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('nguoi_dungs', function (Blueprint $table) {
            if (!Schema::hasColumn('nguoi_dungs', 'ho_va_ten')) {
                $table->string('ho_va_ten', 255)->nullable()->after('ho_ten');
            }
            if (!Schema::hasColumn('nguoi_dungs', 'dia_chi')) {
                $table->string('dia_chi', 255)->nullable()->after('so_dien_thoai');
            }
            if (!Schema::hasColumn('nguoi_dungs', 'id_chuc_vu')) {
                $table->integer('id_chuc_vu')->default(1)->after('trang_thai');
            }
            if (!Schema::hasColumn('nguoi_dungs', 'is_xac_thuc')) {
                $table->tinyInteger('is_xac_thuc')->default(1)->after('id_chuc_vu');
            }
            if (!Schema::hasColumn('nguoi_dungs', 'ma_xac_thuc')) {
                $table->string('ma_xac_thuc', 255)->nullable()->after('is_xac_thuc');
            }
        });

        // Đồng bộ ho_va_ten = ho_ten cho các tài khoản hiện có
        DB::statement('UPDATE nguoi_dungs SET ho_va_ten = ho_ten WHERE ho_va_ten IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nguoi_dungs', function (Blueprint $table) {
            if (Schema::hasColumn('nguoi_dungs', 'ho_va_ten')) {
                $table->dropColumn('ho_va_ten');
            }
            if (Schema::hasColumn('nguoi_dungs', 'dia_chi')) {
                $table->dropColumn('dia_chi');
            }
            if (Schema::hasColumn('nguoi_dungs', 'id_chuc_vu')) {
                $table->dropColumn('id_chuc_vu');
            }
            if (Schema::hasColumn('nguoi_dungs', 'is_xac_thuc')) {
                $table->dropColumn('is_xac_thuc');
            }
            if (Schema::hasColumn('nguoi_dungs', 'ma_xac_thuc')) {
                $table->dropColumn('ma_xac_thuc');
            }
        });
    }
};
