<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\DanhMuc;
use App\Models\DiemDen;
use App\Models\DonDatTua;
use App\Models\HuongDanVien;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Hiển thị trang tổng quan Quản trị Lữ hành & Báo cáo KPI.
     */
    public function index(Request $request): View
    {
        // 1. Tính toán các chỉ số KPI tổng quan
        $totalTours = TuaDuLich::count();
        $totalDestinations = DiemDen::count();
        $totalCategories = DanhMuc::count();
        $totalUsers = User::count();
        $totalGuides = HuongDanVien::count();
        $totalDepartures = LichKhoiHanh::count();

        $bookings = DonDatTua::with(['departure.tour', 'user'])->latest()->get();
        $totalBookings = $bookings->count();

        // Doanh thu thực thu: đơn 'paid' tính 100% tong_tien, đơn 'deposited' tính so_tien_coc (hoặc 20% tong_tien)
        $actualRevenue = $bookings->sum(function (DonDatTua $booking): int {
            if ($booking->trang_thai === 'paid') {
                return (int) $booking->tong_tien;
            }
            if ($booking->trang_thai === 'deposited') {
                return (int) ($booking->so_tien_coc > 0 ? $booking->so_tien_coc : round($booking->tong_tien * 0.2));
            }

            return 0;
        });

        // Tổng giá trị hợp đồng (GMV - không tính đơn hủy)
        $totalGmv = (int) $bookings->where('trang_thai', '!=', 'cancelled')->sum('tong_tien');

        // Công nợ còn phải thu từ các đơn đặt cọc
        $receivableAmount = (int) $bookings->where('trang_thai', 'deposited')->sum(function (DonDatTua $booking): int {
            return (int) ($booking->so_tien_con_lai > 0 ? $booking->so_tien_con_lai : round($booking->tong_tien * 0.8));
        });

        // Thống kê số lượng đơn theo trạng thái
        $statusCounts = [
            'paid' => $bookings->where('trang_thai', 'paid')->count(),
            'deposited' => $bookings->where('trang_thai', 'deposited')->count(),
            'pending_payment' => $bookings->where('trang_thai', 'pending_payment')->count(),
            'cancelled' => $bookings->where('trang_thai', 'cancelled')->count(),
        ];

        // Điểm đánh giá trung bình
        $avgRating = round((float) (DanhGia::avg('diem_danh_gia') ?: 4.8), 1);
        $totalReviews = DanhGia::count();

        // 2. Dữ liệu biểu đồ: Top Tour có doanh thu / lượng đặt cao nhất
        $toursWithStats = TuaDuLich::withCount('departures')
            ->with(['departures.bookings'])
            ->take(8)
            ->get()
            ->map(function (TuaDuLich $tour): array {
                $tourBookings = $tour->departures->flatMap->bookings->where('trang_thai', '!=', 'cancelled');
                $revenue = $tourBookings->sum(function ($b): int {
                    if ($b->trang_thai === 'paid') {
                        return (int) $b->tong_tien;
                    }
                    if ($b->trang_thai === 'deposited') {
                        return (int) ($b->so_tien_coc > 0 ? $b->so_tien_coc : round($b->tong_tien * 0.2));
                    }

                    return (int) $b->tong_tien;
                });

                return [
                    'ten' => Str::limit($tour->ten, 24),
                    'so_don' => $tourBookings->count(),
                    'so_khach' => (int) $tourBookings->sum(fn ($b) => $b->so_nguoi_lon + $b->so_tre_em),
                    'doanh_thu_trieu' => round($revenue / 1000000, 2),
                    'gia_co_ban_trieu' => round($tour->gia_co_ban / 1000000, 2),
                ];
            });

        // 3. Đơn đặt tour mới nhất (8 đơn)
        $recentBookings = $bookings->take(8);

        // 4. Lịch khởi hành sắp tới
        $upcomingDepartures = LichKhoiHanh::with(['tour', 'guide'])
            ->withCount('bookings')
            ->orderBy('ngay_khoi_hanh', 'asc')
            ->take(6)
            ->get();

        // 5. Đánh giá mới nhất
        $recentReviews = DanhGia::with(['tour', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTours',
            'totalDestinations',
            'totalCategories',
            'totalUsers',
            'totalGuides',
            'totalDepartures',
            'totalBookings',
            'actualRevenue',
            'totalGmv',
            'receivableAmount',
            'statusCounts',
            'avgRating',
            'totalReviews',
            'toursWithStats',
            'recentBookings',
            'upcomingDepartures',
            'recentReviews'
        ));
    }
}
