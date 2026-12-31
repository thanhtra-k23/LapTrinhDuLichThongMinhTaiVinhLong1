<?php

namespace App\Http\Controllers;

use App\Models\DiemDen;
use App\Models\DonDatTua;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TuaDuLichController extends Controller
{
    /**
     * Hiển thị trang chi tiết tour và nhận diện nếu người dùng hiện tại đã đặt tour này.
     */
    public function show(Request $request, $slug)
    {
        $tour = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q) {
                $q->publicGroup()
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc')
                    ->orderBy('id', 'asc');
            },
            'reviews' => function ($q) {
                $q->latest('id');
            },
        ])->where('duong_dan', $slug)->firstOrFail();
        $allDestinations = DiemDen::all(); // To allow adding new places
        $userTourBookings = $this->resolveUserBookingsForTour($request, $tour);

        return view('tours.show', compact('tour', 'allDestinations', 'userTourBookings'));
    }

    /**
     * Hiển thị trang chi tiết tour bản Mobile.
     */
    public function showMobile(Request $request, $slug)
    {
        $tour = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q) {
                $q->publicGroup()
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc')
                    ->orderBy('id', 'asc');
            },
        ])->where('duong_dan', $slug)->firstOrFail();
        $allDestinations = DiemDen::all();
        $userTourBookings = $this->resolveUserBookingsForTour($request, $tour);

        return view('tours.show_mobile', compact('tour', 'allDestinations', 'userTourBookings'));
    }

    /**
     * Tải danh sách đơn đặt hợp lệ mà người dùng hiện tại đã đặt trên tour đang xem.
     */
    private function resolveUserBookingsForTour(Request $request, TuaDuLich $tour): Collection
    {
        $user = $request->user() ?: auth()->user() ?: session('user');
        if (! $user && session('user_id')) {
            $user = User::find(session('user_id'));
        }
        if (! ($user instanceof User)) {
            return collect();
        }

        return DonDatTua::with(['departure'])
            ->where(function ($query) use ($user): void {
                $query->where('id_nguoi_dung', $user->id);
                if (! empty($user->email)) {
                    $query->orWhere('email_khach_hang', $user->email);
                }
            })
            ->whereIn('trang_thai', ['paid', 'deposited', 'confirmed'])
            ->whereHas('departure', function ($q) use ($tour): void {
                $q->where('id_tua', $tour->id);
            })
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Hiển thị giao diện trang danh sách tour (hỗ trợ tìm kiếm & bộ lọc).
     */
    public function index(Request $request)
    {
        $query = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q) {
                $q->publicGroup()
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc')
                    ->orderBy('id', 'asc');
            },
        ]);

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($keyword) {
                $sub->where('ten', 'like', "%{$keyword}%")
                    ->orWhere('tom_tat', 'like', "%{$keyword}%")
                    ->orWhere('mo_ta_chi_tiet', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('muc_ngan_sach')) {
            $query->where('muc_ngan_sach', $request->input('muc_ngan_sach'));
        }

        if ($request->filled('so_ngay')) {
            $query->where('so_ngay', (int) $request->input('so_ngay'));
        }

        $sort = $request->input('sort');
        if ($sort === 'price_asc') {
            $query->orderBy('gia_co_ban', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('gia_co_ban', 'desc');
        } else {
            $query->orderByDesc('id');
        }

        $tours = $query->paginate(12)->withQueryString();

        return view('tours.index', compact('tours'));
    }

    public function indexMobile(Request $request)
    {
        $tours = TuaDuLich::with([
            'itineraries.activities.destination',
            'departures' => function ($q) {
                $q->publicGroup()
                    ->where('ngay_khoi_hanh', '>=', now()->toDateString())
                    ->orderBy('ngay_khoi_hanh', 'asc')
                    ->orderBy('id', 'asc');
            },
        ])->paginate(12)->withQueryString();

        return view('tours.mobile', compact('tours'));
    }

    /**
     * Tìm kiếm dữ liệu theo điều kiện
     */
    public function find(Request $request)
    {
        return $this->index($request);
    }
}
