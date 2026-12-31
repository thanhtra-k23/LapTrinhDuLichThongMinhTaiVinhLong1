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
            $table->integer('so_tien_coc')->nullable()->after('tong_tien')->comment('Số tiền đặt cọc trước (20% nếu đơn > 3 triệu)');
            $table->integer('so_tien_con_lai')->default(0)->after('so_tien_coc')->comment('Số tiền còn lại cần thanh toán khi khởi hành');
            $table->string('loai_thanh_toan')->default('toan_bo')->after('so_tien_con_lai')->comment('toan_bo hoặc dat_coc_20');
            $table->text('ghi_chu')->nullable()->after('phuong_thuc_thanh_toan')->comment('Yêu cầu đặc biệt của khách hàng');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('don_dat_tua', function (Blueprint $table) {
            $table->dropColumn(['so_tien_coc', 'so_tien_con_lai', 'loai_thanh_toan', 'ghi_chu']);
        });
    }
};
