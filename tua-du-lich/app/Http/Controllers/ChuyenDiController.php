<?php

namespace App\Http\Controllers;

use App\Models\DiemDen;
use App\Models\DonDatTua;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChuyenDiController extends Controller
{
    /**
     * Hiển thị trang Chuyến đi của tôi & Cẩm nang ngoại tuyến theo đúng tour khách hàng đã đặt.
     */
    public function offlineGuide(Request $request): View
    {
        $user = $this->resolveCurrentUser($request);
        $userBookings = $this->loadUserBookings($user);

        $booking = null;
        if ($user) {
            if ($request->filled('booking_id')) {
                $requestedId = (int) $request->input('booking_id');
                $booking = $userBookings->firstWhere('id', $requestedId);
            }
            if (! $booking) {
                $booking = $userBookings->first();
            }
        }

        $tripData = $this->buildTripViewData($booking);
        $savedDestinations = DiemDen::with('category')->take(4)->get();

        return view('trips.offline_guide', array_merge(
            compact('booking', 'userBookings', 'savedDestinations', 'user'),
            $tripData
        ));
    }

    /**
     * Hiển thị trang Chuyến đi trên Mobile theo đúng tour khách hàng đã đặt.
     */
    public function offlineGuideMobile(Request $request): View
    {
        $user = $this->resolveCurrentUser($request);
        $userBookings = $this->loadUserBookings($user);

        $booking = null;
        if ($user) {
            $booking = $request->filled('booking_id')
                ? $userBookings->firstWhere('id', (int) $request->input('booking_id'))
                : null;
            if (! $booking) {
                $booking = $userBookings->first();
            }
        }

        $tripData = $this->buildTripViewData($booking);

        return view('trips.offline_guide_mobile', array_merge(
            compact('booking', 'userBookings', 'user'),
            $tripData
        ));
    }

    /**
     * Lấy thông tin người dùng hiện tại từ Auth hoặc session.
     */
    private function resolveCurrentUser(Request $request): ?User
    {
        $user = $request->user() ?: auth()->user() ?: session('user');
        if (! $user && session('user_id')) {
            $user = User::find(session('user_id'));
        }
        if (! $user && session('user_name')) {
            $user = User::where('ten', session('user_name'))->first();
        }

        return $user instanceof User ? $user : null;
    }

    /**
     * Tải danh sách đơn đặt tour hợp lệ thuộc về người dùng hiện tại.
     */
    private function loadUserBookings(?User $user)
    {
        if (! $user) {
            return collect();
        }

        return DonDatTua::with(['departure.tour.itineraries.activities.destination', 'departure.guide'])
            ->where(function ($query) use ($user): void {
                $query->where('id_nguoi_dung', $user->id);
                if (! empty($user->email)) {
                    $query->orWhere('email_khach_hang', $user->email);
                }
            })
            ->whereIn('trang_thai', ['paid', 'deposited', 'confirmed'])
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Chuẩn hóa lịch trình (ưu tiên lịch trình tùy chỉnh trên lịch khởi hành nếu có), điểm dừng và checklist hành lý thực tế.
     *
     * @return array{
     *     tripDays: list<array<string, mixed>>,
     *     tripLocations: list<string>,
     *     totalActivities: int,
     *     packingSuggestions: list<array{text: string, checked: bool}>
     * }
     */
    private function buildTripViewData(?DonDatTua $booking): array
    {
        if (! $booking || ! $booking->departure) {
            return [
                'tripDays' => [],
                'tripLocations' => [],
                'totalActivities' => 0,
                'packingSuggestions' => [],
            ];
        }

        $departure = $booking->departure;
        $tour = $departure->tour;
        $customRaw = $departure->lich_trinh_tuy_chinh;
        if (is_string($customRaw) && trim($customRaw) !== '') {
            $decoded = json_decode($customRaw, true);
            $customRaw = is_array($decoded) ? $decoded : null;
        }

        $tripDays = [];
        $locationNames = [];
        $totalActivities = 0;

        if (is_array($customRaw) && count($customRaw) > 0) {
            foreach ($customRaw as $idx => $day) {
                $activities = [];
                foreach ($day['activities'] ?? [] as $act) {
                    $dest = $act['destination'] ?? null;
                    $destName = is_array($dest) ? ($dest['ten'] ?? null) : null;
                    $destLocation = is_array($dest) ? ($dest['vi_tri'] ?? null) : null;
                    if ($destName) {
                        $locationNames[] = $destName;
                    }
                    $activities[] = [
                        'tieu_de' => $act['tieu_de'] ?? ($act['title'] ?? 'Hoạt động tham quan'),
                        'mo_ta' => trim(strip_tags((string) ($act['mo_ta'] ?? ($act['description'] ?? '')))),
                        'gio_bat_dau' => $act['gio_bat_dau'] ?? ($act['time_start'] ?? ''),
                        'gio_ket_thuc' => $act['gio_ket_thuc'] ?? ($act['time_end'] ?? ''),
                        'thoi_gian_di_chuyen_phut' => (int) ($act['thoi_gian_di_chuyen_phut'] ?? ($act['travel_time_minutes'] ?? 0)),
                        'destination_name' => $destName,
                        'destination_address' => $destLocation,
                    ];
                    $totalActivities++;
                }

                $tripDays[] = [
                    'ngay_thu' => (int) ($day['ngay_thu'] ?? ($idx + 1)),
                    'tieu_de' => (string) ($day['tieu_de'] ?? ('Ngày '.($idx + 1))),
                    'mo_ta' => trim(strip_tags((string) ($day['mo_ta'] ?? ''))),
                    'activities' => $activities,
                ];
            }
        } elseif ($tour && $tour->itineraries) {
            foreach ($tour->itineraries->sortBy('ngay_thu') as $itinerary) {
                $activities = [];
                foreach ($itinerary->activities as $act) {
                    $dest = $act->destination;
                    if ($dest?->ten) {
                        $locationNames[] = $dest->ten;
                    }
                    $activities[] = [
                        'tieu_de' => $act->tieu_de,
                        'mo_ta' => trim(strip_tags((string) ($act->mo_ta ?? ''))),
                        'gio_bat_dau' => (string) ($act->gio_bat_dau ?? ''),
                        'gio_ket_thuc' => (string) ($act->gio_ket_thuc ?? ''),
                        'thoi_gian_di_chuyen_phut' => (int) ($act->thoi_gian_di_chuyen_phut ?? 0),
                        'destination_name' => $dest?->ten,
                        'destination_address' => $dest?->vi_tri,
                    ];
                    $totalActivities++;
                }

                $tripDays[] = [
                    'ngay_thu' => (int) $itinerary->ngay_thu,
                    'tieu_de' => (string) $itinerary->tieu_de,
                    'mo_ta' => trim(strip_tags((string) ($itinerary->mo_ta ?? ''))),
                    'activities' => $activities,
                ];
            }
        }

        $tripLocations = array_values(array_unique(array_filter($locationNames)));
        $packingSuggestions = $this->buildPackingSuggestions($tour?->ten ?? '', $tripDays, $tripLocations, (int) ($tour?->so_dem_thuc_te ?? 0));

        return [
            'tripDays' => $tripDays,
            'tripLocations' => $tripLocations,
            'totalActivities' => $totalActivities,
            'packingSuggestions' => $packingSuggestions,
        ];
    }

    /**
     * Gợi ý hành lý bám sát đúng tính chất điểm đến và số đêm của tour đã đặt.
     *
     * @param  list<array<string, mixed>>  $tripDays
     * @param  list<string>  $tripLocations
     * @return list<array{text: string, checked: bool}>
     */
    private function buildPackingSuggestions(string $tourName, array $tripDays, array $tripLocations, int $nights): array
    {
        $haystack = Str::lower($tourName.' '.implode(' ', $tripLocations).' '.collect($tripDays)->pluck('tieu_de')->implode(' '));

        $items = [
            ['text' => 'CCCD / giấy tờ tùy thân và mã vé điện tử e-Pass đã lưu trên thiết bị', 'checked' => true],
        ];

        if ($nights > 0) {
            $items[] = ['text' => 'Quần áo gọn nhẹ cho '.($nights + 1).' ngày '.$nights.' đêm & vật dụng cá nhân', 'checked' => true];
        }

        if (Str::contains($haystack, ['chùa', 'thiền viện', 'đình', 'miếu', 'văn hóa', 'khmer'])) {
            $items[] = ['text' => 'Trang phục lịch sự, kín đáo khi tham quan chùa và di tích văn hóa', 'checked' => false];
        }

        if (Str::contains($haystack, ['biển', 'ba động', 'cồn', 'bãi'])) {
            $items[] = ['text' => 'Nón rộng vành, kính râm, kem chống nắng và dép đi biển', 'checked' => false];
        }

        if (Str::contains($haystack, ['sông', 'đò', 'ghe', 'tàu', 'cù lao', 'lò gạch'])) {
            $items[] = ['text' => 'Túi chống nước điện thoại & xịt chống muỗi khi đi sông rạch/vườn cây', 'checked' => false];
        }

        $items[] = ['text' => 'Sạc dự phòng, nước uống cá nhân và tiền mặt lẻ cho chi tiêu địa phương', 'checked' => false];

        return $items;
    }
}
