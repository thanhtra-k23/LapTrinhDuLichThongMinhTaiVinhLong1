<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
    protected $table = 'danh_muc';

    protected $fillable = [
        'ten',
        'duong_dan',
    ];

    public function destinations()
    {
        return $this->hasMany(DiemDen::class, 'id_danh_muc');
    }
}
