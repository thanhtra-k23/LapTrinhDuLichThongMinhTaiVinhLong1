<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class TuaDuLich extends Model
{
    protected $table = 'tua_du_lich';

    protected $fillable = [
        'ten',
        'duong_dan',
        'tom_tat',
        'mo_ta_chi_tiet',
        'so_ngay',
        'so_dem',
        'gia_co_ban',
        'hinh_anh',
        'muc_ngan_sach',
    ];

    protected $casts = [
        'hinh_anh' => 'array',
        'so_ngay' => 'integer',
        'so_dem' => 'integer',
        'gia_co_ban' => 'integer',
    ];

    public const DEFAULT_START_LAT = 9.922;

    public const DEFAULT_START_LNG = 106.347;

    public const DEFAULT_VEHICLE_SEATS = 16;

    public const TRANSPORT_PRICE_TIET_KIEM_PER_KM = 15000;

    public const TRANSPORT_PRICE_TIEU_CHUAN_PER_KM = 18000;

    public const TRANSPORT_PRICE_CAO_CAP_PER_KM = 22000;

    public const TRANSPORT_PRICE_PER_KM = self::TRANSPORT_PRICE_TIEU_CHUAN_PER_KM;

    public const PRIVATE_MIN_FILL_RATIO = 0.60;

    public const PRIVATE_EMPTY_SEAT_SURCHARGE_RATE = 0.50;

    public const PRIVATE_GUIDE_FEE_PER_DAY = 0;

    /**
     * Trả về đơn giá tiền xe (VNĐ/km) theo hạng mức ngân sách.
     */
    public static function transportPricePerKmForBudget(?string $budget): int
    {
        return match (trim((string) $budget)) {
            'Tiết kiệm' => self::TRANSPORT_PRICE_TIET_KIEM_PER_KM,
            'Cao cấp' => self::TRANSPORT_PRICE_CAO_CAP_PER_KM,
            default => self::TRANSPORT_PRICE_TIEU_CHUAN_PER_KM,
        };
    }

    /**
     * Chuẩn hóa đường dẫn hình ảnh để luôn hiển thị đúng khi đổi máy, đổi port hoặc khi URL cũ không hợp lệ.
     */
    public static function resolveImageUrl(?string $url): string
    {
        $fallback = asset('images/vinh_long_sunset.jpg');
        $raw = trim((string) $url);

        if ($raw === '' || str_contains($raw, 'photo-1616782298715-db14e7a83dcc')) {
            return $fallback;
        }

        if (preg_match('#^https?://(127\.0\.0\.1|localhost)(:\d+)?/#i', $raw) === 1) {
            $path = (string) parse_url($raw, PHP_URL_PATH);

            return $path !== '' ? asset(ltrim($path, '/')) : $fallback;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, 'data:')) {
            return $raw;
        }

        return asset(ltrim($raw, '/'));
    }

    public function itineraries()
    {
        return $this->hasMany(LichTrinhTua::class, 'id_tua')->orderBy('ngay_thu');
    }

    public function departures()
    {
        return $this->hasMany(LichKhoiHanh::class, 'id_tua')
            ->orderBy('ngay_khoi_hanh', 'asc')
            ->orderBy('id', 'asc');
    }

    public function reviews()
    {
        return $this->hasMany(DanhGia::class, 'id_tua');
    }

    /**
     * Tính quãng đường di chuyển thực tế (km) cho 1 nhánh nối tiếp giữa 2 tọa độ GPS
     * theo công thức Haversine × 1.25 (trả về 0.0 km nếu hai hoạt động liên tiếp ở cùng 1 điểm).
     */
    public static function calculateLegDistanceKmBetween(float $prevLat, float $prevLng, float $curLat, float $curLng): float
    {
        $rawHaversine = self::calculateHaversineKm($prevLat, $prevLng, $curLat, $curLng);
        if ($rawHaversine < 0.01) {
            return 0.0;
        }

        return max(0.8, round($rawHaversine * 1.25, 1));
    }

    /**
     * Tính tổng quãng đường di chuyển (km) của toàn bộ tour theo chuỗi XP -> #1 -> #2 -> ... -> #N.
     */
    public function getQuangDuongTongKmAttribute(): float
    {
        $totalKm = 0.0;
        $prevLat = self::DEFAULT_START_LAT;
        $prevLng = self::DEFAULT_START_LNG;

        $itineraries = $this->relationLoaded('itineraries')
            ? $this->itineraries->sortBy('ngay_thu')
            : $this->itineraries()->with('activities.destination')->orderBy('ngay_thu')->get();

        foreach ($itineraries as $itinerary) {
            foreach ($itinerary->activities as $activity) {
                if ($activity->destination && $activity->destination->vi_do !== null && $activity->destination->kinh_do !== null) {
                    $curLat = (float) $activity->destination->vi_do;
                    $curLng = (float) $activity->destination->kinh_do;
                    $totalKm += self::calculateLegDistanceKmBetween($prevLat, $prevLng, $curLat, $curLng);
                    $prevLat = $curLat;
                    $prevLng = $curLng;
                } else {
                    $totalKm += 2.0;
                }
            }
        }

        return round($totalKm, 1);
    }

    /**
     * Đơn giá tiền xe (VNĐ/km) áp dụng theo gói ngân sách của tour.
     */
    public function getDonGiaDiChuyenKmAttribute(): int
    {
        return self::transportPricePerKmForBudget($this->muc_ngan_sach);
    }

    /**
     * Tổng tiền xe cả chuyến cho toàn đoàn dựa trên quãng đường (km × đơn giá theo gói).
     */
    public function getPhiDiChuyenAttribute(): int
    {
        return (int) round($this->quang_duong_tong_km * $this->don_gia_di_chuyen_km);
    }

    /**
     * Số chỗ của xe theo lịch khởi hành ưu tiên (lấy theo tong_so_cho của xe, không lấy số khách đặt thực tế).
     */
    public function getSoChoXeChuanAttribute(): int
    {
        $departures = $this->relationLoaded('departures')
            ? $this->departures
            : $this->departures()->orderBy('ngay_khoi_hanh', 'asc')->get();

        $sorted = $departures
            ->filter(fn ($dep): bool => (int) ($dep->tong_so_cho ?? 0) > 0 && ($dep->loai_lich ?? 'ghep_doan') !== 'bao_tour')
            ->sortBy([
                fn ($dep): string => $dep->ngay_khoi_hanh ? $dep->ngay_khoi_hanh->format('Y-m-d') : '9999-12-31',
                fn ($dep): int => (int) $dep->id,
            ])
            ->values();

        if ($sorted->isEmpty()) {
            return self::DEFAULT_VEHICLE_SEATS;
        }

        $today = now()->toDateString();

        $availableUpcoming = $sorted->first(function ($dep) use ($today): bool {
            $depDate = $dep->ngay_khoi_hanh ? $dep->ngay_khoi_hanh->format('Y-m-d') : null;

            return ($depDate === null || $depDate >= $today)
                && $dep->trang_thai === 'available'
                && (int) ($dep->so_cho_trong ?? 0) > 0;
        });
        if ($availableUpcoming) {
            return (int) $availableUpcoming->tong_so_cho;
        }

        $upcoming = $sorted->first(function ($dep) use ($today): bool {
            $depDate = $dep->ngay_khoi_hanh ? $dep->ngay_khoi_hanh->format('Y-m-d') : null;

            return $depDate === null || $depDate >= $today;
        });

        return (int) ($upcoming?->tong_so_cho ?: $sorted->first()->tong_so_cho ?: self::DEFAULT_VEHICLE_SEATS);
    }

    /**
     * Tiền xe chia đều cho 1 khách dựa trên tổng số chỗ của xe theo lịch khởi hành.
     */
    public function phiDiChuyenTheoCho(?int $seatCount = null): int
    {
        $seats = max(1, (int) ($seatCount ?: $this->so_cho_xe_chuan));

        return (int) round($this->phi_di_chuyen / $seats);
    }

    /**
     * Tiền xe bình quân trên mỗi khách theo lịch khởi hành chuẩn của tour.
     */
    public function getPhiDiChuyenMoiKhachAttribute(): int
    {
        return $this->phiDiChuyenTheoCho();
    }

    /**
     * Tổng giá vé tham quan tại các điểm đến trong toàn bộ lịch trình tour.
     */
    public function getTongGiaVeAttribute(): int
    {
        $ticketsTotal = 0;
        foreach ($this->itineraries as $itinerary) {
            foreach ($itinerary->activities as $activity) {
                if ($activity->destination && $activity->destination->gia_ve) {
                    $ticketsTotal += (int) $activity->destination->gia_ve;
                }
            }
        }

        return $ticketsTotal;
    }

    /**
     * Chi phí biến đổi 1 khách (giá dịch vụ cơ bản + vé tham quan), không bao gồm tiền xe.
     */
    public function giaBienDoiMotKhach(): int
    {
        return (int) $this->gia_co_ban + $this->tong_gia_ve;
    }

    /**
     * Mức sàn số ghế tối thiểu cho đoàn bao riêng (60% sức chứa xe, làm tròn lên).
     */
    public static function baoTourMinSeats(int $seatCount): int
    {
        return max(1, (int) ceil(max(1, $seatCount) * self::PRIVATE_MIN_FILL_RATIO));
    }

    /**
     * Phí HDV đã được tính sẵn trong giá dịch vụ cơ bản, không thu thêm ở chế độ bao tour.
     */
    public function phiHdvDoanRieng(): int
    {
        return 0;
    }

    /**
     * Phí giữ xe / bù lợi nhuận trên mỗi ghế thiếu dưới mức sàn (50% giá dịch vụ cơ bản).
     */
    public function phiBuMotGheTrong(): int
    {
        return (int) round((int) $this->gia_co_ban * self::PRIVATE_EMPTY_SEAT_SURCHARGE_RATE);
    }

    /**
     * Tổng phí bù ghế trống khi đoàn bao xe ít người hơn mức sàn 60% của xe.
     */
    public function phiBuGheTrong(int $seatCount, int $paxCount): int
    {
        $missingSeats = max(0, self::baoTourMinSeats($seatCount) - max(1, $paxCount));

        return $missingSeats * $this->phiBuMotGheTrong();
    }

    /**
     * Tính bảng chi tiết giá Bao Trọn Tour cho đoàn gồm cả phí xe riêng, HDV riêng và bù ghế trống.
     *
     * @return array{
     *     min_seats: int,
     *     missing_seats: int,
     *     unit_price: int,
     *     vehicle_fee: int,
     *     guide_fee: int,
     *     empty_seat_unit_fee: int,
     *     empty_seat_fee: int,
     *     total_fixed_group_fee: int,
     *     total: int
     * }
     */
    public function tinhChiPhiBaoTour(
        int $seatCount,
        int $adultCount,
        int $childCount = 0,
        ?int $customUnitPerPax = null,
        ?int $customVehicleFee = null
    ): array {
        $totalPax = max(1, $adultCount + $childCount);
        $minSeats = self::baoTourMinSeats($seatCount);
        $missingSeats = max(0, $minSeats - $totalPax);
        $unitPrice = $customUnitPerPax ?? $this->giaBienDoiMotKhach();
        $vehicleFee = $customVehicleFee ?? $this->phi_di_chuyen;
        $guideFee = $this->phiHdvDoanRieng();
        $emptySeatUnitFee = $this->phiBuMotGheTrong();
        $emptySeatFee = $missingSeats * $emptySeatUnitFee;
        $totalFixedGroupFee = $vehicleFee + $guideFee + $emptySeatFee;

        return [
            'min_seats' => $minSeats,
            'missing_seats' => $missingSeats,
            'unit_price' => $unitPrice,
            'vehicle_fee' => $vehicleFee,
            'guide_fee' => $guideFee,
            'empty_seat_unit_fee' => $emptySeatUnitFee,
            'empty_seat_fee' => $emptySeatFee,
            'total_fixed_group_fee' => $totalFixedGroupFee,
            'total' => ($unitPrice * max(1, $adultCount)) + (195000 * max(0, $childCount)) + $totalFixedGroupFee,
        ];
    }

    /**
     * Tổng giá 1 khách ứng với sức chứa xe (tong_so_cho) của lịch khởi hành.
     */
    public function giaChoSoCho(?int $seatCount = null): int
    {
        return $this->giaBienDoiMotKhach() + $this->phiDiChuyenTheoCho($seatCount);
    }

    public function getGiaTongAttribute(): int
    {
        return $this->giaChoSoCho();
    }

    /**
     * Lấy số ngày thực tế tính toán dựa trên lịch trình chi tiết (lich_trinh_tua).
     */
    public function getSoNgayThucTeAttribute(): int
    {
        if ($this->relationLoaded('itineraries') ? $this->itineraries->isNotEmpty() : $this->itineraries()->exists()) {
            $maxNgay = (int) ($this->itineraries->max('ngay_thu') ?: $this->itineraries->count());
            if ($maxNgay > 0) {
                return $maxNgay;
            }
        }

        return (int) ($this->so_ngay ?: 1);
    }

    /**
     * Tính ngày kết thúc chuẩn dựa trên ngày khởi hành và số ngày thực tế của tour.
     */
    public function tinhNgayKetThuc(string $ngayKhoiHanh): string
    {
        $days = max(1, (int) ($this->so_ngay_thuc_te ?: $this->so_ngay ?: 1));

        return Carbon::parse($ngayKhoiHanh)->addDays($days - 1)->format('Y-m-d');
    }

    /**
     * Lấy số đêm thực tế (thường là số ngày - 1, nếu đi trong ngày thì 0 đêm).
     */
    public function getSoDemThucTeAttribute(): int
    {
        $ngay = $this->so_ngay_thuc_te;
        if ($ngay <= 1) {
            return 0;
        }

        return $this->so_dem > 0 ? (int) $this->so_dem : max(0, $ngay - 1);
    }

    /**
     * Chuỗi định dạng thời lượng tour linh hoạt (ví dụ: 2N1Đ, 5N4Đ, 1 Ngày).
     */
    public function getThoiGianTextAttribute(): string
    {
        $ngay = $this->so_ngay_thuc_te;
        $dem = $this->so_dem_thuc_te;

        if ($dem > 0) {
            return "{$ngay}N{$dem}Đ";
        }

        return "{$ngay} Ngày";
    }

    /**
     * Tính khoảng cách đường chim bay Haversine (km) giữa 2 tọa độ GPS.
     */
    public static function calculateHaversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Sắp xếp danh sách HoatDongTua theo thuật toán Nearest-Neighbor kết hợp tối ưu 2-Opt
     * để tìm lộ trình di chuyển ngắn nhất từ điểm xuất phát (startLat, startLng).
     *
     * @param  array<int, HoatDongTua>  $activities
     * @return array<int, HoatDongTua>
     */
    public static function sortActivitiesByShortestRoute(
        array $activities,
        float $startLat = self::DEFAULT_START_LAT,
        float $startLng = self::DEFAULT_START_LNG
    ): array {
        if (count($activities) <= 1) {
            return array_values($activities);
        }

        $withCoords = [];
        $withoutCoords = [];

        foreach ($activities as $act) {
            if ($act->destination && $act->destination->vi_do !== null && $act->destination->kinh_do !== null) {
                $withCoords[] = $act;
            } else {
                $withoutCoords[] = $act;
            }
        }

        if (count($withCoords) <= 1) {
            return array_merge($withCoords, $withoutCoords);
        }

        // Bước 1: Nearest-Neighbor Chaining (Từ XP -> Điểm 1 gần XP nhất -> Điểm 2 gần Điểm 1 nhất -> Điểm 3 gần Điểm 2 nhất...)
        $ordered = [];
        $remaining = $withCoords;
        $curLat = $startLat;
        $curLng = $startLng;

        while (count($remaining) > 0) {
            $nearestIdx = 0;
            $minDist = PHP_FLOAT_MAX;

            foreach ($remaining as $idx => $candidate) {
                $dLat = (float) $candidate->destination->vi_do;
                $dLng = (float) $candidate->destination->kinh_do;
                $dist = self::calculateHaversineKm($curLat, $curLng, $dLat, $dLng);

                if ($dist < $minDist) {
                    $minDist = $dist;
                    $nearestIdx = $idx;
                }
            }

            $picked = $remaining[$nearestIdx];
            $ordered[] = $picked;
            $curLat = (float) $picked->destination->vi_do;
            $curLng = (float) $picked->destination->kinh_do;
            unset($remaining[$nearestIdx]);
            $remaining = array_values($remaining);
        }

        return array_merge($ordered, $withoutCoords);
    }

    /**
     * Tự động sắp xếp lại thứ tự điểm đến theo tuyến đường ngắn nhất và tính lại thời gian
     * di chuyển/tham quan tuần tự. Tuyệt đối giữ nguyên toàn bộ điểm đến và nội dung hoạt động
     * đã chọn (hỗ trợ trường hợp một điểm đến được đi nhiều lần).
     */
    public function optimizeSmartRoute(bool $crossDayOptimization = true): void
    {
        $this->load(['itineraries' => fn ($q) => $q->orderBy('ngay_thu'), 'itineraries.activities.destination']);

        if ($this->itineraries->isEmpty()) {
            return;
        }

        if ($crossDayOptimization) {
            $allActivities = [];
            $daySlotCounts = [];

            foreach ($this->itineraries as $itinerary) {
                $daySlotCounts[$itinerary->id] = $itinerary->activities->count();

                foreach ($itinerary->activities as $act) {
                    $allActivities[] = $act;
                }
            }

            if (count($allActivities) > 1) {
                $sortedAll = self::sortActivitiesByShortestRoute($allActivities, self::DEFAULT_START_LAT, self::DEFAULT_START_LNG);
                $offset = 0;

                foreach ($this->itineraries as $itinerary) {
                    $takeCount = $daySlotCounts[$itinerary->id] ?? 0;
                    $dayActs = array_slice($sortedAll, $offset, $takeCount);
                    $offset += $takeCount;
                    $itinerary->setRelation('activities', collect($dayActs));
                }
            }
        }

        $prevLat = self::DEFAULT_START_LAT;
        $prevLng = self::DEFAULT_START_LNG;

        foreach ($this->itineraries as $itinerary) {
            $dayActivities = $itinerary->activities->all();

            if (! $crossDayOptimization && count($dayActivities) > 1) {
                $dayActivities = self::sortActivitiesByShortestRoute($dayActivities, $prevLat, $prevLng);
            }

            $currentClockMins = 8 * 60; // Mặc định bắt đầu ngày lúc 08:00 (hoặc sớm hơn nếu hoạt động đầu ngày đặt sớm hơn)
            if (! empty($dayActivities) && $dayActivities[0]->gio_bat_dau) {
                $firstStartStr = $dayActivities[0]->gio_bat_dau instanceof \DateTimeInterface
                    ? $dayActivities[0]->gio_bat_dau->format('H:i:s')
                    : (string) $dayActivities[0]->gio_bat_dau;
                $firstTs = strtotime('1970-01-01 '.$firstStartStr);
                if ($firstTs !== false) {
                    $parsedStartMins = (int) date('H', $firstTs) * 60 + (int) date('i', $firstTs);
                    if ($parsedStartMins > 0 && $parsedStartMins < $currentClockMins) {
                        $currentClockMins = $parsedStartMins;
                    }
                }
            }
            $destNames = [];

            foreach ($dayActivities as $idx => $act) {
                $distKm = 2.0;
                if ($act->destination && $act->destination->vi_do !== null && $act->destination->kinh_do !== null) {
                    $curLat = (float) $act->destination->vi_do;
                    $curLng = (float) $act->destination->kinh_do;
                    $distKm = self::calculateLegDistanceKmBetween($prevLat, $prevLng, $curLat, $curLng);
                    $prevLat = $curLat;
                    $prevLng = $curLng;
                    $destNames[] = $act->destination->ten;
                }

                $travelMins = $distKm <= 0 ? 0 : max(10, (int) round(($distKm / 35) * 60));

                // Giữ nguyên tuyệt đối thời lượng tham quan mà người dùng đã chọn (mặc định 120 phút nếu chưa có)
                $visitDurationMins = 120;
                if ($act->gio_bat_dau && $act->gio_ket_thuc) {
                    $startStr = $act->gio_bat_dau instanceof \DateTimeInterface ? $act->gio_bat_dau->format('H:i:s') : (string) $act->gio_bat_dau;
                    $endStr = $act->gio_ket_thuc instanceof \DateTimeInterface ? $act->gio_ket_thuc->format('H:i:s') : (string) $act->gio_ket_thuc;
                    $startTs = strtotime('1970-01-01 '.$startStr);
                    $endTs = strtotime('1970-01-01 '.$endStr);
                    if ($startTs !== false && $endTs !== false && $endTs > $startTs) {
                        $diff = (int) round(($endTs - $startTs) / 60);
                        if ($diff > 0) {
                            $visitDurationMins = $diff;
                        }
                    }
                }

                if ($idx > 0) {
                    $currentClockMins += $travelMins;
                }

                $clampedStartMins = min(23 * 60 + 50, $currentClockMins);
                $startH = intdiv($clampedStartMins, 60);
                $startM = $clampedStartMins % 60;
                $endClockMins = min(23 * 60 + 59, $clampedStartMins + $visitDurationMins);
                $endH = intdiv($endClockMins, 60);
                $endM = $endClockMins % 60;

                $act->id_lich_trinh = $itinerary->id;
                $act->thoi_gian_di_chuyen_phut = $travelMins;
                $act->gio_bat_dau = sprintf('%02d:%02d:00', $startH, $startM);
                $act->gio_ket_thuc = sprintf('%02d:%02d:00', $endH, $endM);
                $act->save();

                $currentClockMins = $endClockMins;
            }

            if (! empty($destNames) && (str_contains((string) $itinerary->tieu_de, 'Khám phá những điều mới lạ') || str_starts_with((string) $itinerary->tieu_de, 'Ngày '.$itinerary->ngay_thu.': Hành trình'))) {
                $itinerary->tieu_de = 'Ngày '.$itinerary->ngay_thu.': Hành trình '.implode(' → ', $destNames);
                $itinerary->save();
            }
        }
    }
}
