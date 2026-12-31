<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ke_hoach_da_luu', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_nguoi_dung')->constrained('nguoi_dung')->cascadeOnDelete();
            $table->string('tieu_de');
            $table->unsignedTinyInteger('so_ngay')->default(3);
            $table->unsignedSmallInteger('so_nguoi')->default(2);
            $table->string('ngan_sach', 50)->default('Tiêu chuẩn');
            $table->string('phuong_tien', 30)->default('xe_may');
            $table->string('phong_cach', 60)->default('miet_vuon_lang_gom');
            $table->date('ngay_bat_dau')->nullable();
            $table->text('prompt')->nullable();
            $table->json('diem_xuat_phat')->nullable();
            $table->json('du_lieu_lich_trinh');
            $table->decimal('tong_quang_duong_km', 8, 1)->default(0);
            $table->unsignedBigInteger('tong_chi_phi')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ke_hoach_da_luu');
    }
};
