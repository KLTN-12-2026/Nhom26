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
        Schema::table('chuc_nangs', function (Blueprint $table) {
            if (!Schema::hasColumn('chuc_nangs', 'duong_dan')) {
                $table->string('duong_dan', 255)->nullable()->after('mo_ta');
            }
            if (!Schema::hasColumn('chuc_nangs', 'trang_thai')) {
                $table->tinyInteger('trang_thai')->default(1)->comment('1: hoạt động, 0: tạm tắt')->after('duong_dan');
            }
            if (!Schema::hasColumn('chuc_nangs', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('chuc_nangs', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chuc_nangs', function (Blueprint $table) {
            if (Schema::hasColumn('chuc_nangs', 'duong_dan')) {
                $table->dropColumn('duong_dan');
            }
            if (Schema::hasColumn('chuc_nangs', 'trang_thai')) {
                $table->dropColumn('trang_thai');
            }
            if (Schema::hasColumn('chuc_nangs', 'created_at')) {
                $table->dropTimestamps();
            }
            if (Schema::hasColumn('chuc_nangs', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
