<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'nguoi_dung';

    protected $fillable = [
        'ten',
        'email',
        'mat_khau',
        'vai_tro',
        'so_dien_thoai',
        'anh_dai_dien',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mat_khau' => 'hashed',
        ];
    }

    // Override the password field for Laravel Auth
    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    /**
     * Thuộc tính alias cho vai_tro (hỗ trợ quyen / vai_tro).
     */
    public function getQuyenAttribute(): ?string
    {
        return $this->vai_tro;
    }
}
