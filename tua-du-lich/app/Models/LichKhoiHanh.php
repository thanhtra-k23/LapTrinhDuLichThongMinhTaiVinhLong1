<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichKhoiHanh extends Model
{
    protected $table = 'lich_khoi_hanh';

    protected $fillable = [
        'id_tua',
        'id_huong_dan_vien',
        'ngay_khoi_hanh',
        'ngay_ket_thuc',
        'gia',
        'lich_trinh_tuy_chinh',
        'tong_so_cho',
        'so_cho_trong',
        'trang_thai',
        'loai_lich',
    ];

    protected $attributes = [
        'trang_thai' => 'available',
        'loai_lich' => 'ghep_doan',
    ];

    protected $casts = [
        'ngay_khoi_hanh' => 'date',
        'ngay_ket_thuc' => 'date',
        'gia' => 'integer',
        'lich_trinh_tuy_chinh' => 'array',
        'tong_so_cho' => 'integer',
        'so_cho_trong' => 'integer',
    ];

    /**
     * Lọc chỉ lấy lịch khởi hành công khai dạng ghép đoàn (không lộ lịch đoàn bao riêng).
     */
    public function scopePublicGroup($query)
    {
        return $query->where(function ($sub): void {
            $sub->whereNull('loai_lich')
                ->orWhere('loai_lich', '!=', 'bao_tour');
        });
    }

    /**
     * Kiểm tra lịch có thuộc đoàn bao riêng hay không.
     */
    public function isBaoTour(): bool
    {
        return ($this->loai_lich ?? 'ghep_doan') === 'bao_tour';
    }

    /**
     * Kiểm tra lịch công khai còn trống 100% số chỗ để khách có thể bao trọn tour.
     */
    public function isFullyEmpty(): bool
    {
        return ! $this->isBaoTour()
            && $this->trang_thai === 'available'
            && (int) $this->tong_so_cho > 0
            && (int) $this->so_cho_trong >= (int) $this->tong_so_cho;
    }

    public function tour()
    {
        return $this->belongsTo(TuaDuLich::class, 'id_tua');
    }

    public function guide()
    {
        return $this->belongsTo(HuongDanVien::class, 'id_huong_dan_vien');
    }

    public function bookings()
    {
        return $this->hasMany(DonDatTua::class, 'id_lich_khoi_hanh');
    }
}
