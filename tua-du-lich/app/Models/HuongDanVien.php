<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HuongDanVien extends Model
{
    protected $table = 'huong_dan_vien';

    protected $fillable = [
        'ten',
        'so_dien_thoai',
        'tieu_su',
        'hinh_anh',
    ];

    public function departures()
    {
        return $this->hasMany(LichKhoiHanh::class, 'id_huong_dan_vien');
    }
}
