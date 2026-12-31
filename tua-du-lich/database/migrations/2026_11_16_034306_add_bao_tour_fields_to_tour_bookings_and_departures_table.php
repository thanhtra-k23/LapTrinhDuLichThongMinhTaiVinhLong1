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
        Schema::table('lich_khoi_hanh', function (Blueprint $table) {
            $table->string('loai_lich', 30)->default('ghep_doan')->after('trang_thai');
        });

        Schema::table('don_dat_tua', function (Blueprint $table) {
            $table->string('hinh_thuc_dat', 30)->default('ghep_doan')->after('id_lich_khoi_hanh');
            $table->integer('phi_xe_rieng')->default(0)->after('tong_tien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_dat_tua', function (Blueprint $table) {
            $table->dropColumn(['hinh_thuc_dat', 'phi_xe_rieng']);
        });

        Schema::table('lich_khoi_hanh', function (Blueprint $table) {
            $table->dropColumn('loai_lich');
        });
    }
};
