<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiemDen extends Model
{
    protected $table = 'diem_den';

    protected $fillable = [
        'id_danh_muc',
        'ten',
        'duong_dan',
        'mo_ta_ngan',
        'mo_ta_chi_tiet',
        'vi_tri',
        'vi_do',
        'kinh_do',
        'hinh_anh',
        'thoi_gian_dep_nhat',
        'gia_ve',
        'danh_gia',
    ];

    protected $casts = [
        'hinh_anh' => 'array',
        'vi_do' => 'decimal:14',
        'kinh_do' => 'decimal:14',
        'gia_ve' => 'integer',
        'danh_gia' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(DanhMuc::class, 'id_danh_muc');
    }
}
