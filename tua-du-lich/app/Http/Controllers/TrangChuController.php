<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DiemDen;
use App\Models\TuaDuLich;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TrangChuController extends Controller
{
    /**
     * Hiển thị Trang chủ với công cụ lập lịch trình thông minh và bộ lọc tour trọn gói.
     */
    public function index(Request $request): View
    {
        $diemDen = DiemDen::with('category')->paginate(6);

        $hasSearch = $request->boolean('tour_search')
            || $request->filled('start_date')
            || $request->filled('days')
            || $request->filled('pax')
            || $request->filled('budget');

        $searchStartDate = $request->filled('start_date') ? (string) $request->input('start_date') : null;
        $searchDays = $request->filled('days') ? max(1, min(10, (int) $request->input('days'))) : null;
        $searchPax = $request->filled('pax') ? max(1, (int) $request->input('pax')) : null;
        $searchBudget = $request->filled('budget') ? trim((string) $request->input('budget')) : null;
        $normalizedTourBudget = $searchBudget === 'Thoải mái' ? 'Cao cấp' : $searchBudget;

        $toursQuery = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereNull('loai_lich')->orWhere('loai_lich', '!=', 'bao_tour');
                })
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc')
                    ->orderBy('id', 'asc');
            },
        ]);

        $hasExactDurationMatch = true;
        $hasExactBudgetMatch = true;
        $maxRemainingSeats = 0;

        if ($hasSearch) {
            $allMatchingPool = $toursQuery->get();
            $minSeatsNeeded = $searchPax ?? 1;
            $minDateStr = $searchStartDate ?: now()->toDateString();

            $maxRemainingSeats = (int) $allMatchingPool->flatMap(function (TuaDuLich $t) use ($minDateStr) {
                return $t->departures->filter(function ($d) use ($minDateStr): bool {
                    $depDate = $d->ngay_khoi_hanh ? Carbon::parse($d->ngay_khoi_hanh)->format('Y-m-d') : null;

                    return ($d->trang_thai ?? 'available') === 'available'
                        && ($depDate === null || $depDate >= $minDateStr);
                });
            })->max('so_cho_trong');

            $filteredPool = $allMatchingPool->filter(function (TuaDuLich $t) use ($minSeatsNeeded, $minDateStr): bool {
                $matchingDeps = $t->departures->filter(function ($d) use ($minSeatsNeeded, $minDateStr): bool {
                    $depDate = $d->ngay_khoi_hanh ? Carbon::parse($d->ngay_khoi_hanh)->format('Y-m-d') : null;

                    return ($d->trang_thai ?? 'available') === 'available'
                        && (int) $d->so_cho_trong >= $minSeatsNeeded
                        && ($depDate === null || $depDate >= $minDateStr);
                })->values();

                $t->setRelation('departures', $matchingDeps);

                return $matchingDeps->isNotEmpty();
            })->values();

            if ($searchDays !== null) {
                $hasExactDurationMatch = $filteredPool->contains(
                    fn(TuaDuLich $t): bool => (int) $t->so_ngay === $searchDays
                );
            }
            if (!empty($normalizedTourBudget)) {
                $hasExactBudgetMatch = $filteredPool->contains(
                    fn(TuaDuLich $t): bool => ($t->muc_ngan_sach ?? '') === $normalizedTourBudget
                );
            }

            $tuaDuLich = $filteredPool->sortBy([
                fn(TuaDuLich $t): int => $searchDays !== null ? abs((int) $t->so_ngay - $searchDays) : 0,
                fn(TuaDuLich $t): int => (!empty($normalizedTourBudget) && ($t->muc_ngan_sach ?? '') !== $normalizedTourBudget) ? 1 : 0,
                fn(TuaDuLich $t): int => (int) $t->id,
            ])->values();
        } else {
            $tuaDuLich = $toursQuery->paginate(8);
        }

        $soDiemDen = DiemDen::count();
        $soTua = TuaDuLich::count();
        $danhGia = DanhGia::with('tour')->latest('id')->paginate(4);
        $foods = [
            (object) [
                'ten' => 'Cá tai tượng chiên xù',
                'mo_ta_chi_tiet' => 'Vảy giòn rụm, cuốn bánh tráng rau rừng sông Tiền chấm mắm nêm chua ngọt đậm đà.',
                'tag' => 'Món nhất phẩm',
                'hinh_anh' => ['https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/2024_2_23_638442867717478714_cach-lam-ca-tai-tuong-chien-xu.jpg'],
            ],
            (object) [
                'ten' => 'Khoai lang mắm sống Bình Tân',
                'mo_ta_chi_tiet' => 'Khoai bùi ngọt ăn kèm mắm cá sặc trộn ớt tỏi gừng và dừa nạo giòn béo bùi.',
                'tag' => 'Đặc sản chỉ dẫn',
                'hinh_anh' => ['https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqbDRpnFhCyewy1U-VNyxRc-qyY9MNAkqhATusA-2dBw&s=10'],
            ],
            (object) [
                'ten' => 'Lẩu cua đồng rau rừng',
                'mo_ta_chi_tiet' => 'Nước lẩu ngọt thanh, nhúng bông điên điển và rau nhút giòn sần sật.',
                'tag' => 'Thanh mát',
                'hinh_anh' => ['https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQfPVnqBORTLoGq5kEAU4KXt7-MxQVOQI0hLyx1DjhLpg&s=10'],
            ],

        ];

        return view('home.index', [
            'diemDen' => $diemDen,
            'tuaDuLich' => $tuaDuLich,
            'soDiemDen' => $soDiemDen,
            'soTua' => $soTua,
            'danhGia' => $danhGia,
            'foods' => $foods,
            'hasSearch' => $hasSearch,
            'searchStartDate' => $searchStartDate,
            'searchDays' => $searchDays,
            'searchPax' => $searchPax,
            'searchBudget' => $searchBudget,
            'hasExactDurationMatch' => $hasExactDurationMatch,
            'hasExactBudgetMatch' => $hasExactBudgetMatch,
            'maxRemainingSeats' => $maxRemainingSeats,
            'toast_message' => 'Chào mừng bạn đến với Vĩnh Long Tour',
            'toast_type' => 'success',
        ]);
    }

    /**
     * Hiển thị giao diện Trang chủ trên thiết bị di động.
     */
    public function indexMobile(): View
    {
        $destinations = DiemDen::with('category')->get();
        $tours = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereNull('loai_lich')->orWhere('loai_lich', '!=', 'bao_tour');
                })
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc');
            },
        ])->get();
        $foods = [];
        $reviews = DanhGia::latest('id')->limit(4)->get();

        return view('home.mobile', compact('destinations', 'tours', 'foods', 'reviews'));
    }
}
