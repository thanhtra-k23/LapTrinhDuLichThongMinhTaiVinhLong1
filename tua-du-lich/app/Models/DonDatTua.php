<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonDatTua extends Model
{
    protected $table = 'don_dat_tua';

    protected $fillable = [
        'id_nguoi_dung',
        'id_lich_khoi_hanh',
        'hinh_thuc_dat',
        'ten_khach_hang',
        'email_khach_hang',
        'sdt_khach_hang',
        'so_nguoi_lon',
        'so_tre_em',
        'tong_tien',
        'phi_xe_rieng',
        'phi_hdv_rieng',
        'phi_bu_ghe_trong',
        'so_tien_coc',
        'so_tien_con_lai',
        'loai_thanh_toan',
        'trang_thai',
        'phuong_thuc_thanh_toan',
        'ghi_chu',
    ];

    protected $attributes = [
        'hinh_thuc_dat' => 'ghep_doan',
        'phi_xe_rieng' => 0,
        'phi_hdv_rieng' => 0,
        'phi_bu_ghe_trong' => 0,
    ];

    protected $casts = [
        'so_nguoi_lon' => 'integer',
        'so_tre_em' => 'integer',
        'tong_tien' => 'integer',
        'phi_xe_rieng' => 'integer',
        'phi_hdv_rieng' => 'integer',
        'phi_bu_ghe_trong' => 'integer',
        'so_tien_coc' => 'integer',
        'so_tien_con_lai' => 'integer',
    ];

    /**
     * Kiểm tra đơn đặt này thuộc hình thức bao trọn tour (xe riêng) hay ghép đoàn.
     */
    public function isBaoTour(): bool
    {
        return ($this->hinh_thuc_dat ?? 'ghep_doan') === 'bao_tour';
    }

    /**
     * Giữ chỗ trên lịch khởi hành tương ứng: nếu bao tour thì khóa toàn bộ xe (0 chỗ trống).
     */
    public function reserveSeatsOnDeparture(): void
    {
        $departure = $this->departure;
        if (! $departure) {
            return;
        }

        if ($this->isBaoTour()) {
            $departure->so_cho_trong = 0;
            $departure->trang_thai = 'full';
            $departure->loai_lich = 'bao_tour';
            $departure->save();

            return;
        }

        $paxCount = max(1, (int) $this->so_nguoi_lon + (int) $this->so_tre_em);
        if ($departure->so_cho_trong >= $paxCount) {
            $departure->so_cho_trong = max(0, (int) $departure->so_cho_trong - $paxCount);
            if ($departure->so_cho_trong === 0) {
                $departure->trang_thai = 'full';
            }
            $departure->save();
        }
    }

    /**
     * Hoàn lại chỗ trống trên lịch khởi hành khi hủy đơn đặt tour.
     */
    public function releaseSeatsOnDeparture(): void
    {
        $departure = $this->departure;
        if (! $departure) {
            return;
        }

        if ($this->isBaoTour()) {
            $departure->so_cho_trong = (int) $departure->tong_so_cho;
            $departure->trang_thai = 'available';
            $departure->save();

            return;
        }

        $paxCount = max(1, (int) $this->so_nguoi_lon + (int) $this->so_tre_em);
        $departure->so_cho_trong = min((int) $departure->tong_so_cho, (int) $departure->so_cho_trong + $paxCount);
        if ($departure->so_cho_trong > 0 && $departure->trang_thai === 'full') {
            $departure->trang_thai = 'available';
        }
        $departure->save();
    }

    /**
     * Cộng thêm vé và tiền vào đơn ghép đoàn đã tồn tại, đồng thời trừ chỗ trống tương ứng.
     */
    public function applySeatAddition(int $addAdults, int $addChildren, int $addTotalAmount, int $addPaidDeposit = 0): void
    {
        $addAdults = max(0, $addAdults);
        $addChildren = max(0, $addChildren);
        $addPax = $addAdults + $addChildren;
        if ($addPax <= 0) {
            return;
        }

        $this->so_nguoi_lon = (int) $this->so_nguoi_lon + $addAdults;
        $this->so_tre_em = (int) $this->so_tre_em + $addChildren;
        $this->tong_tien = (int) $this->tong_tien + max(0, $addTotalAmount);
        $this->so_tien_coc = (int) $this->so_tien_coc + max(0, $addPaidDeposit);
        $this->so_tien_con_lai = max(0, (int) $this->tong_tien - (int) $this->so_tien_coc);

        if ($this->trang_thai === 'paid' && $this->so_tien_con_lai > 0) {
            $this->trang_thai = 'deposited';
        }

        $parts = [];
        if ($addAdults > 0) {
            $parts[] = '+'.$addAdults.' NL';
        }
        if ($addChildren > 0) {
            $parts[] = '+'.$addChildren.' TE';
        }
        $additionTag = '[Đặt thêm '.implode(', ', $parts).' (+'.number_format(max(0, $addTotalAmount), 0, ',', '.').'đ)]';
        $this->ghi_chu = trim(implode(' | ', array_filter([(string) $this->ghi_chu, $additionTag])));
        $this->save();

        $departure = $this->departure;
        if ($departure) {
            $departure->so_cho_trong = max(0, (int) $departure->so_cho_trong - $addPax);
            if ($departure->so_cho_trong === 0) {
                $departure->trang_thai = 'full';
            }
            $departure->save();
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_nguoi_dung');
    }

    public function departure()
    {
        return $this->belongsTo(LichKhoiHanh::class, 'id_lich_khoi_hanh');
    }

    public function review()
    {
        return $this->hasOne(DanhGia::class, 'id_don_dat');
    }
}
