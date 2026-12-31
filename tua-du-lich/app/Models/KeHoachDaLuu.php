<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeHoachDaLuu extends Model
{
    use HasFactory;

    protected $table = 'ke_hoach_da_luu';

    protected $fillable = [
        'id_nguoi_dung',
        'tieu_de',
        'so_ngay',
        'so_nguoi',
        'ngan_sach',
        'phuong_tien',
        'phong_cach',
        'ngay_bat_dau',
        'prompt',
        'diem_xuat_phat',
        'du_lieu_lich_trinh',
        'tong_quang_duong_km',
        'tong_chi_phi',
        'share_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ngay_bat_dau' => 'date',
            'diem_xuat_phat' => 'array',
            'du_lieu_lich_trinh' => 'array',
            'tong_quang_duong_km' => 'float',
            'tong_chi_phi' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_nguoi_dung');
    }
}
