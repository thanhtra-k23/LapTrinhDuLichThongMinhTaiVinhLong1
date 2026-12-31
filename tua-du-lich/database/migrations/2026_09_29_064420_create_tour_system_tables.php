<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Danh Mục
        Schema::create('danh_muc', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('duong_dan')->unique();
            $table->timestamps();
        });

        // 2. Điểm Tham Quan
        Schema::create('diem_den', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_danh_muc')->nullable()->constrained('danh_muc')->nullOnDelete();
            $table->string('ten');
            $table->string('duong_dan')->unique();
            $table->text('mo_ta_ngan')->nullable();
            $table->longText('mo_ta_chi_tiet')->nullable();
            $table->string('vi_tri')->nullable();
            $table->decimal('vi_do', 10, 8)->nullable();
            $table->decimal('kinh_do', 11, 8)->nullable();
            $table->json('hinh_anh')->nullable();
            $table->string('thoi_gian_dep_nhat')->nullable();
            $table->integer('gia_ve')->default(0);
            $table->decimal('danh_gia', 3, 2)->default(5.0);
            $table->timestamps();
        });

        // 3. Tua Du Lịch
        Schema::create('tua_du_lich', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('duong_dan')->unique();
            $table->text('tom_tat')->nullable();
            $table->longText('mo_ta_chi_tiet')->nullable();
            $table->integer('so_ngay')->default(1);
            $table->integer('so_dem')->default(0);
            $table->integer('gia_co_ban')->default(0);
            $table->json('hinh_anh')->nullable();
            $table->string('muc_ngan_sach')->nullable();
            $table->timestamps();
        });

        // 4. Ngày Lịch Trình
        Schema::create('lich_trinh_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tua')->constrained('tua_du_lich')->cascadeOnDelete();
            $table->integer('ngay_thu');
            $table->string('tieu_de');
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        // 5. Hoạt Động Khung Giờ
        Schema::create('hoat_dong_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lich_trinh')->constrained('lich_trinh_tua')->cascadeOnDelete();
            $table->foreignId('id_diem_den')->nullable()->constrained('diem_den')->nullOnDelete();
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc')->nullable();
            $table->integer('thoi_gian_di_chuyen_phut')->default(0);
            $table->string('tieu_de');
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });

        // 6. Hướng Dẫn Viên
        Schema::create('huong_dan_vien', function (Blueprint $table) {
            $table->id();
            $table->string('ten');
            $table->string('so_dien_thoai')->nullable();
            $table->text('tieu_su')->nullable();
            $table->string('hinh_anh')->nullable();
            $table->timestamps();
        });

        // 7. Lịch Khởi Hành
        Schema::create('lich_khoi_hanh', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tua')->constrained('tua_du_lich')->cascadeOnDelete();
            $table->foreignId('id_huong_dan_vien')->nullable()->constrained('huong_dan_vien')->nullOnDelete();
            $table->date('ngay_khoi_hanh');
            $table->date('ngay_ket_thuc');
            $table->integer('gia');
            $table->integer('tong_so_cho')->default(20);
            $table->integer('so_cho_trong')->default(20);
            $table->string('trang_thai')->default('available');
            $table->timestamps();
        });

        // 8. Đơn Đặt Tour
        Schema::create('don_dat_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lich_khoi_hanh')->constrained('lich_khoi_hanh')->cascadeOnDelete();
            $table->string('ten_khach_hang');
            $table->string('email_khach_hang');
            $table->string('sdt_khach_hang');
            $table->integer('so_nguoi_lon')->default(1);
            $table->integer('so_tre_em')->default(0);
            $table->integer('tong_tien');
            $table->string('trang_thai')->default('pending');
            $table->string('phuong_thuc_thanh_toan')->nullable();
            $table->timestamps();
        });

        // 9. Đánh Giá
        Schema::create('danh_gia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_don_dat')->nullable()->constrained('don_dat_tua')->nullOnDelete();
            $table->foreignId('id_tua')->constrained('tua_du_lich')->cascadeOnDelete();
            $table->decimal('diem_danh_gia', 3, 2);
            $table->text('binh_luan');
            $table->json('hinh_anh')->nullable();
            $table->string('ten_nguoi_danh_gia')->nullable();
            $table->string('anh_dai_dien')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('danh_gia');
        Schema::dropIfExists('don_dat_tua');
        Schema::dropIfExists('lich_khoi_hanh');
        Schema::dropIfExists('huong_dan_vien');
        Schema::dropIfExists('hoat_dong_tua');
        Schema::dropIfExists('lich_trinh_tua');
        Schema::dropIfExists('tua_du_lich');
        Schema::dropIfExists('diem_den');
        Schema::dropIfExists('danh_muc');
    }
};
