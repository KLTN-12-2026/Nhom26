<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chuc_vus', function (Blueprint $table) {
            if (!Schema::hasColumn('chuc_vus', 'trang_thai')) {
                $table->tinyInteger('trang_thai')->default(1)->after('mo_ta')->comment('1: Hoat dong, 0: Tam ngung');
            }
            if (!Schema::hasColumn('chuc_vus', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('chuc_vus', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('chuc_vus', function (Blueprint $table) {
            $table->dropColumn(['trang_thai', 'created_at', 'updated_at', 'deleted_at']);
        });
    }
};
