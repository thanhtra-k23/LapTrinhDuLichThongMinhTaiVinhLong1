<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichTrinhTua extends Model
{
    protected $table = 'lich_trinh_tua';

    protected $fillable = [
        'id_tua',
        'ngay_thu',
        'tieu_de',
        'mo_ta',
    ];

    protected $casts = [
        'ngay_thu' => 'integer',
    ];

    public function tour()
    {
        return $this->belongsTo(TuaDuLich::class, 'id_tua');
    }

    public function activities()
    {
        return $this->hasMany(HoatDongTua::class, 'id_lich_trinh')->orderBy('gio_bat_dau');
    }
}
