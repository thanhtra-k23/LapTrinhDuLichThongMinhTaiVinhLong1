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
        Schema::table('don_dat_tua', function (Blueprint $table) {
            $table->integer('phi_hdv_rieng')->default(0)->after('phi_xe_rieng');
            $table->integer('phi_bu_ghe_trong')->default(0)->after('phi_hdv_rieng');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_dat_tua', function (Blueprint $table) {
            $table->dropColumn(['phi_hdv_rieng', 'phi_bu_ghe_trong']);
        });
    }
};
