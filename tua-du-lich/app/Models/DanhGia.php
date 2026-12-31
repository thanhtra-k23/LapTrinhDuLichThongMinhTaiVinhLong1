<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    protected $table = 'danh_gia';

    protected $fillable = [
        'id_nguoi_dung',
        'id_don_dat',
        'id_tua',
        'diem_danh_gia',
        'binh_luan',
        'hinh_anh',
        'ten_nguoi_danh_gia',
        'anh_dai_dien',
    ];

    protected $casts = [
        'diem_danh_gia' => 'decimal:2',
        'hinh_anh' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_nguoi_dung');
    }

    public function booking()
    {
        return $this->belongsTo(DonDatTua::class, 'id_don_dat');
    }

    public function tour()
    {
        return $this->belongsTo(TuaDuLich::class, 'id_tua');
    }
}
