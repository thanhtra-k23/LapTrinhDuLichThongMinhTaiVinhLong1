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
            $table->longText('lich_trinh_tuy_chinh')->nullable()->after('gia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lich_khoi_hanh', function (Blueprint $table) {
            $table->dropColumn('lich_trinh_tuy_chinh');
        });
    }
};
