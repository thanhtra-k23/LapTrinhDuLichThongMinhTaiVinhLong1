<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoatDongTua extends Model
{
    protected $table = 'hoat_dong_tua';

    protected $fillable = [
        'id_lich_trinh',
        'id_diem_den',
        'gio_bat_dau',
        'gio_ket_thuc',
        'thoi_gian_di_chuyen_phut',
        'tieu_de',
        'mo_ta',
    ];

    protected $casts = [
        'gio_bat_dau' => 'datetime:H:i',
        'gio_ket_thuc' => 'datetime:H:i',
        'thoi_gian_di_chuyen_phut' => 'integer',
    ];

    public function itinerary()
    {
        return $this->belongsTo(LichTrinhTua::class, 'id_lich_trinh');
    }

    public function destination()
    {
        return $this->belongsTo(DiemDen::class, 'id_diem_den');
    }
}
