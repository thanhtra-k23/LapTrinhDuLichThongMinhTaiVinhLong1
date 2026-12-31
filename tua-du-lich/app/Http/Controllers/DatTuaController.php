<?php

namespace App\Http\Controllers;

use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DatTuaController extends Controller
{
    /**
     * Hiển thị trang xác nhận đặt tour và biểu phí (hỗ trợ cả ghép đoàn và bao trọn tour).
     */
    public function checkout(Request $request)
    {
        $pending = $request->session()->pull('pending_booking', []);

        $tour_id = $request->input('tour_id', $pending['tour_id'] ?? null);
        $tour = $tour_id
            ? TuaDuLich::with(['itineraries.activities.destination', 'departures'])->find($tour_id)
            : TuaDuLich::with(['itineraries.activities.destination', 'departures'])->first();
        if (! $tour) {
            abort(404);
        }

        $hinhThucDat = $request->input('hinh_thuc_dat', $pending['hinh_thuc_dat'] ?? 'ghep_doan') === 'bao_tour'
            ? 'bao_tour'
            : 'ghep_doan';
        $isCustomDate = filter_var(
            $request->input('is_custom_date', $pending['is_custom_date'] ?? false),
            FILTER_VALIDATE_BOOLEAN
        );
        $requestedDepartureId = $request->input('departure_id', $pending['departure_id'] ?? null);
        $ngayKhoiHanh = $request->input('ngay_khoi_hanh', $pending['ngay_khoi_hanh'] ?? null)
            ?: now()->addDays(7)->format('Y-m-d');
        $paxCount = max(1, (int) $request->input('pax_count', $pending['pax_count'] ?? 1));
        $aiPrice = max(0, (int) $request->input('ai_price', $pending['ai_price'] ?? 0));
        $requestedSeatCount = max(0, (int) $request->input('seat_count', $pending['seat_count'] ?? 0));
        $itinerariesJson = $hinhThucDat === 'bao_tour'
            ? $request->input('itineraries_json', $pending['itineraries_json'] ?? null)
            : null;

        $user = $this->resolveCurrentUser($request);
        $addToBookingId = $request->input('add_to_booking_id', $pending['add_to_booking_id'] ?? null);
        $addToBooking = null;

        // Các đơn hiện có của người dùng trên tour này (dùng để cảnh báo đặt trùng hoặc cho đặt thêm vé)
        $existingTourBookings = collect();
        if ($user) {
            $existingTourBookings = DonDatTua::with(['departure'])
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

        if ($addToBookingId && $user) {
            $candidate = $existingTourBookings->firstWhere('id', (int) $addToBookingId);
            if ($candidate && ! $candidate->isBaoTour() && (int) ($candidate->departure?->so_cho_trong ?? 0) > 0) {
                $addToBooking = $candidate;
                $hinhThucDat = 'ghep_doan';
                $isCustomDate = false;
                $requestedDepartureId = $addToBooking->id_lich_khoi_hanh;
            }
        }

        // Chỉ hiển thị các lịch công khai dạng ghép đoàn để khách chọn hoặc bao trọn khi còn trống 100%
        $allDepartures = LichKhoiHanh::publicGroup()
            ->where('id_tua', $tour->id)
            ->where('ngay_khoi_hanh', '>=', now()->toDateString())
            ->orderBy('ngay_khoi_hanh', 'asc')
            ->get();

        $departure = null;
        if (! $isCustomDate) {
            if ($requestedDepartureId) {
                $departure = LichKhoiHanh::publicGroup()
                    ->where('id_tua', $tour->id)
                    ->find($requestedDepartureId);
            }
            if (! $departure) {
                $departure = LichKhoiHanh::publicGroup()
                    ->where('id_tua', $tour->id)
                    ->whereDate('ngay_khoi_hanh', $ngayKhoiHanh)
                    ->first();
            }
        }

        $hasExplicitTravelFee = $request->has('travel_fee') || array_key_exists('travel_fee', $pending);

        if ($hinhThucDat === 'bao_tour') {
            if ($isCustomDate || ! $departure) {
                /*
                 * Tạm thời khóa chức năng tự chọn ngày riêng khi Bao tour (chưa có module quản lý lịch xe).
                 * Khi bật lại có thể khôi phục khởi tạo lịch khởi hành ảo/riêng theo ngày khách chọn.
                 */
                return redirect()->route('tour', $tour->duong_dan)
                    ->with('error', 'Bao trọn tour hiện chỉ áp dụng cho các lịch khởi hành có sẵn còn trống 100% chỗ.');
            }

            if (! $departure->isFullyEmpty()) {
                return redirect()->route('tour', $tour->duong_dan)
                    ->with('error', 'Lịch khởi hành này đã có khách đặt ghép trước đó nên không thể bao trọn tour. Vui lòng chọn lịch còn trống 100%.');
            }

            $seatCount = max(1, (int) $departure->tong_so_cho);

            $paxCount = min($paxCount, $seatCount);
            $baoTourSummary = $tour->tinhChiPhiBaoTour(
                seatCount: $seatCount,
                adultCount: $paxCount,
                childCount: 0,
                customUnitPerPax: $aiPrice > 0 ? $aiPrice : null,
                customVehicleFee: $hasExplicitTravelFee ? max(0, (int) $request->input('travel_fee', $pending['travel_fee'] ?? 0)) : null
            );
            $travelFee = $baoTourSummary['vehicle_fee'];
            $unitPrice = $baoTourSummary['unit_price'];
            $guideFee = $baoTourSummary['guide_fee'];
            $emptySeatFee = $baoTourSummary['empty_seat_fee'];
            $emptySeatUnitFee = $baoTourSummary['empty_seat_unit_fee'];
            $minSeatFloor = $baoTourSummary['min_seats'];
        } else {
            $seatCount = $departure && (int) $departure->tong_so_cho > 0
                ? (int) $departure->tong_so_cho
                : $tour->so_cho_xe_chuan;

            $fullSinglePaxPrice = $aiPrice > 0 ? $aiPrice : ($tour->giaChoSoCho($seatCount) ?: $tour->gia_co_ban);
            $travelFee = $hasExplicitTravelFee
                ? min(max(0, (int) $request->input('travel_fee', $pending['travel_fee'] ?? 0)), $fullSinglePaxPrice)
                : 0;
            // Tiền xe đã chia đều theo số chỗ của xe (tong_so_cho) vào đơn giá 1 khách
            $unitPrice = max(0, $fullSinglePaxPrice - $travelFee);
            $guideFee = 0;
            $emptySeatFee = 0;
            $emptySeatUnitFee = 0;
            $minSeatFloor = 0;

            if (! $departure) {
                $departure = LichKhoiHanh::create([
                    'id_tua' => $tour->id,
                    'ngay_khoi_hanh' => $ngayKhoiHanh,
                    'ngay_ket_thuc' => Carbon::parse($ngayKhoiHanh)->addDays(max(0, ($tour->so_ngay_thuc_te ?: $tour->so_ngay) - 1))->format('Y-m-d'),
                    'gia' => $fullSinglePaxPrice,
                    'tong_so_cho' => $seatCount,
                    'so_cho_trong' => $seatCount,
                    'trang_thai' => 'available',
                    'loai_lich' => 'ghep_doan',
                ]);
            } elseif ($departure->gia != $fullSinglePaxPrice) {
                $departure->gia = $fullSinglePaxPrice;
                $departure->save();
            }
        }

        $customItineraries = ($hinhThucDat === 'bao_tour' && is_string($itinerariesJson) && $itinerariesJson !== '')
            ? json_decode($itinerariesJson, true)
            : null;
        if (! is_array($customItineraries)) {
            $customItineraries = null;
            $itinerariesJson = null;
        }
        $existingBooking = $addToBooking ? null : $existingTourBookings->first(
            fn (DonDatTua $b): bool => $departure?->id && (int) $b->id_lich_khoi_hanh === (int) $departure->id
        );

        if ($addToBooking) {
            $paxCount = min($paxCount, max(1, (int) $departure->so_cho_trong));
        }

        return view('bookings.checkout', compact(
            'tour',
            'departure',
            'allDepartures',
            'paxCount',
            'unitPrice',
            'travelFee',
            'seatCount',
            'customItineraries',
            'user',
            'hinhThucDat',
            'isCustomDate',
            'itinerariesJson',
            'guideFee',
            'emptySeatFee',
            'emptySeatUnitFee',
            'minSeatFloor',
            'addToBooking',
            'existingBooking',
            'existingTourBookings'
        ));
    }

    /**
     * Hiển thị vé điện tử & danh sách tour đã đặt (GET) hoặc tạo đơn đặt vé mới từ trang checkout (POST).
     */
    public function ticket(Request $request)
    {
        $user = $this->resolveCurrentUser($request);

        // Trường hợp 1: Khách gửi form đặt vé mới hoặc đặt thêm vé từ trang checkout (POST)
        if ($request->isMethod('post')) {
            if ($request->filled('add_to_booking_id')) {
                return $this->handleAddMoreSeats($request, $user, (int) $request->input('add_to_booking_id'));
            }

            $hinhThucDat = $request->input('hinh_thuc_dat', 'ghep_doan') === 'bao_tour'
                ? 'bao_tour'
                : 'ghep_doan';
            $isCustomDate = $request->boolean('is_custom_date');
            $departureId = $request->input('departure_id');
            $tourId = $request->input('tour_id');
            $adultCount = max(1, (int) $request->input('adult_count', 1));
            $childCount = max(0, (int) $request->input('child_count', 0));
            $paxCount = $adultCount + $childCount;

            $tour = $tourId
                ? TuaDuLich::with('itineraries.activities.destination')->find($tourId)
                : null;
            if (! $tour && $departureId) {
                $existingDep = LichKhoiHanh::with('tour.itineraries.activities.destination')->find($departureId);
                $tour = $existingDep?->tour;
            }

            if ($hinhThucDat === 'bao_tour' && $isCustomDate) {
                $customDate = (string) ($request->input('ngay_khoi_hanh') ?: now()->addDays(7)->format('Y-m-d'));
                if (Carbon::parse($customDate)->lt(today())) {
                    return back()->with('error', 'Ngày khởi hành riêng phải từ hôm nay trở đi.');
                }
            }

            try {
                $result = DB::transaction(function () use ($request, $user, $hinhThucDat, $isCustomDate, $departureId, $tour, $adultCount, $childCount, $paxCount): array {
                    $departure = null;

                    if ($hinhThucDat === 'bao_tour') {
                        if ($isCustomDate || ! $departureId) {
                            /*
                             * Tạm thời khóa chức năng tạo lịch khởi hành riêng khi Bao tour (chưa có module quản lý lịch xe).
                             */
                            throw new \RuntimeException('Bao trọn tour hiện chỉ áp dụng cho lịch khởi hành có sẵn còn trống 100% chỗ.');
                        }

                        $departure = LichKhoiHanh::with('tour')->where('id', $departureId)->lockForUpdate()->first();
                        if (! $departure || ! $departure->isFullyEmpty()) {
                            throw new \RuntimeException('Lịch khởi hành này đã có khách đặt trước đó nên không thể bao trọn tour. Vui lòng chọn lịch còn trống 100%.');
                        }
                        if ($paxCount > (int) $departure->tong_so_cho) {
                            throw new \RuntimeException('Số lượng khách vượt quá sức chứa tối đa của xe ('.$departure->tong_so_cho.' chỗ).');
                        }

                        // Chỉ lưu lịch trình tùy biến khi khách đặt hình thức Bao tour
                        $customItinsRaw = $request->input('custom_itineraries_json');
                        $decodedCustomItins = is_string($customItinsRaw) && $customItinsRaw !== ''
                            ? json_decode($customItinsRaw, true)
                            : null;
                        if (is_array($decodedCustomItins) && $decodedCustomItins !== []) {
                            $departure->lich_trinh_tuy_chinh = $decodedCustomItins;
                            $departure->save();
                        }

                        // Tạm thời comment block tạo lịch riêng tự chọn ngày khi chưa có quản lý xe:
                        // $departure = LichKhoiHanh::create([
                        //     'id_tua' => $tour->id,
                        //     'ngay_khoi_hanh' => $ngayKhoiHanh,
                        //     'ngay_ket_thuc' => Carbon::parse($ngayKhoiHanh)->addDays(max(0, ($tour->so_ngay_thuc_te ?: $tour->so_ngay) - 1))->format('Y-m-d'),
                        //     'gia' => $unitPriceSnapshot,
                        //     'tong_so_cho' => $seatCount,
                        //     'so_cho_trong' => $seatCount,
                        //     'trang_thai' => 'available',
                        //     'loai_lich' => 'bao_tour',
                        //     'lich_trinh_tuy_chinh' => is_array($customItins) ? $customItins : null,
                        // ]);

                        $tourModel = $tour ?: $departure->tour;
                        $phiXeRieng = max(0, (int) $request->input('phi_xe_rieng', $tourModel?->phi_di_chuyen ?? 0));
                        $phiHdvRieng = $tourModel ? $tourModel->phiHdvDoanRieng() : 0;
                        $phiBuGheTrong = $tourModel
                            ? $tourModel->phiBuGheTrong((int) $departure->tong_so_cho, $paxCount)
                            : 0;
                    } else {
                        $departure = $departureId
                            ? LichKhoiHanh::with('tour')->find($departureId)
                            : LichKhoiHanh::with('tour')->first();
                        if (! $departure) {
                            abort(404);
                        }
                        $phiXeRieng = 0;
                        $phiHdvRieng = 0;
                        $phiBuGheTrong = 0;
                    }

                    $fallbackAmount = ($departure->gia * $adultCount) + ($childCount * 195000) + $phiXeRieng + $phiHdvRieng + $phiBuGheTrong;
                    $minimumAllowedTotal = $hinhThucDat === 'bao_tour'
                        ? max(0, $phiXeRieng + $phiHdvRieng + $phiBuGheTrong)
                        : 0;
                    $totalAmount = max($minimumAllowedTotal, (int) $request->input('total_amount', $fallbackAmount));
                    $paymentMethod = $request->input('payment_method', 'vnpay');
                    $ghiChu = $request->input('ghi_chu');

                    // Toàn bộ các đơn khi chọn thanh toán qua VNPay (hoặc cổng trực tuyến):
                    // Tự động áp dụng mức thanh toán đặt cọc 20% trước để giữ chỗ
                    $isOnlinePayment = in_array($paymentMethod, ['vnpay', 'atm', 'visa']);
                    if ($isOnlinePayment) {
                        $loaiThanhToan = 'dat_coc_20';
                        $soTienCoc = (int) round($totalAmount * 0.20);
                        $soTienConLai = $totalAmount - $soTienCoc;
                        $trangThai = 'pending_payment';
                    } else {
                        $loaiThanhToan = 'toan_bo';
                        $soTienCoc = 0;
                        $soTienConLai = $totalAmount;
                        $trangThai = 'confirmed';
                    }

                    $tenKhachHang = $request->input('ten_khach_hang') ?: ($user?->ten ?: 'Khách hàng');
                    $emailKhachHang = $request->input('email_khach_hang') ?: ($user?->email ?: 'khachhang@example.com');
                    $sdtKhachHang = $request->input('sdt_khach_hang') ?: ($user?->so_dien_thoai ?: '0901234567');

                    $booking = DonDatTua::create([
                        'id_nguoi_dung' => $user ? $user->id : null,
                        'id_lich_khoi_hanh' => $departure->id,
                        'hinh_thuc_dat' => $hinhThucDat,
                        'ten_khach_hang' => $tenKhachHang,
                        'email_khach_hang' => $emailKhachHang,
                        'sdt_khach_hang' => $sdtKhachHang,
                        'so_nguoi_lon' => $adultCount,
                        'so_tre_em' => $childCount,
                        'tong_tien' => $totalAmount,
                        'phi_xe_rieng' => $phiXeRieng,
                        'phi_hdv_rieng' => $phiHdvRieng,
                        'phi_bu_ghe_trong' => $phiBuGheTrong,
                        'so_tien_coc' => $soTienCoc,
                        'so_tien_con_lai' => $soTienConLai,
                        'loai_thanh_toan' => $loaiThanhToan,
                        'trang_thai' => $trangThai,
                        'phuong_thuc_thanh_toan' => $paymentMethod,
                        'ghi_chu' => $ghiChu,
                    ]);

                    if (! $isOnlinePayment) {
                        $booking->reserveSeatsOnDeparture();
                    }

                    return [
                        'booking' => $booking,
                        'isOnlinePayment' => $isOnlinePayment,
                    ];
                });
            } catch (\RuntimeException $e) {
                if ($tour) {
                    return redirect()->route('tour', $tour->duong_dan)->with('error', $e->getMessage());
                }

                return back()->with('error', $e->getMessage());
            }

            /** @var DonDatTua $booking */
            $booking = $result['booking'];
            if ($result['isOnlinePayment']) {
                return redirect()->route('payment.process', ['booking_id' => $booking->id]);
            }

            $successMessage = $booking->isBaoTour()
                ? 'Đặt Bao Trọn Tour thành công! Xe riêng & lịch trình của đoàn bạn đã được khóa độc quyền.'
                : 'Đặt vé thành công! Mã vé điện tử của bạn đã sẵn sàng.';

            return redirect()->route('ticket', ['booking_id' => $booking->id])
                ->with('success', $successMessage);
        }

        // Trường hợp 2: Truy cập trang "Vé & Tour đã đặt" (GET) hoặc xem chi tiết vé theo booking_id
        $userBookings = collect();
        if ($user) {
            $userBookings = DonDatTua::with(['departure.tour', 'user'])
                ->where(function ($query) use ($user) {
                    $query->where('id_nguoi_dung', $user->id);
                    if (! empty($user->email)) {
                        $query->orWhere('email_khach_hang', $user->email);
                    }
                })
                ->whereIn('trang_thai', ['paid', 'deposited', 'confirmed'])
                ->orderByDesc('id')
                ->get();
        }

        $booking = null;
        if ($request->filled('booking_id')) {
            $requestedBooking = DonDatTua::with(['departure.tour', 'user'])->find($request->input('booking_id'));
            if ($requestedBooking && in_array($requestedBooking->trang_thai, ['paid', 'deposited', 'confirmed'])) {
                $booking = $requestedBooking;
            }
        }

        if (! $booking) {
            $booking = $userBookings->first();
        }

        if (! $booking) {
            return view('bookings.ticket', [
                'booking' => null,
                'userBookings' => $userBookings,
                'departure' => null,
                'tour' => null,
                'adultCount' => 0,
                'childCount' => 0,
                'paxCount' => 0,
                'totalAmount' => 0,
                'user' => $user,
            ]);
        }

        $departure = $booking->departure;
        $tour = $departure ? $departure->tour : null;
        $adultCount = $booking->so_nguoi_lon;
        $childCount = $booking->so_tre_em;
        $paxCount = $adultCount + $childCount;
        $totalAmount = $booking->tong_tien;

        return view('bookings.ticket', compact('booking', 'userBookings', 'departure', 'tour', 'adultCount', 'childCount', 'paxCount', 'totalAmount', 'user'));
    }

    /**
     * Xử lý đặt thêm vé vào một đơn ghép đoàn đã tồn tại.
     */
    private function handleAddMoreSeats(Request $request, ?User $user, int $bookingId)
    {
        $addAdults = max(0, (int) $request->input('adult_count', 0));
        $addChildren = max(0, (int) $request->input('child_count', 0));
        $addPax = $addAdults + $addChildren;

        if ($addPax <= 0) {
            return back()->with('error', 'Vui lòng chọn ít nhất 1 vé cần đặt thêm.');
        }

        try {
            $outcome = DB::transaction(function () use ($request, $user, $bookingId, $addAdults, $addChildren, $addPax): array {
                $booking = DonDatTua::with('departure.tour')->where('id', $bookingId)->lockForUpdate()->first();
                if (! $booking) {
                    throw new \RuntimeException('Không tìm thấy đơn đặt vé để bổ sung.');
                }

                $isOwner = $user && (
                    ((int) $booking->id_nguoi_dung === (int) $user->id)
                    || (! empty($user->email) && $booking->email_khach_hang === $user->email)
                );
                if (! $isOwner) {
                    throw new \RuntimeException('Bạn không có quyền chỉnh sửa đơn đặt vé này.');
                }

                if ($booking->isBaoTour()) {
                    throw new \RuntimeException('Đơn Bao trọn tour đã giữ toàn bộ xe, không áp dụng đặt thêm vé lẻ.');
                }

                $departure = LichKhoiHanh::where('id', $booking->id_lich_khoi_hanh)->lockForUpdate()->first();
                if (! $departure || (int) $departure->so_cho_trong < $addPax) {
                    $left = (int) ($departure->so_cho_trong ?? 0);
                    throw new \RuntimeException('Lịch khởi hành này chỉ còn '.$left.' chỗ trống, không đủ để đặt thêm '.$addPax.' vé.');
                }

                $fallbackAddedAmount = ((int) $departure->gia * $addAdults) + ($addChildren * 195000);
                $addedAmount = max(0, (int) $request->input('total_amount', $fallbackAddedAmount));
                $paymentMethod = (string) $request->input('payment_method', 'vnpay');
                $isOnlinePayment = in_array($paymentMethod, ['vnpay', 'atm', 'visa'], true);

                if ($isOnlinePayment) {
                    $depositAdd = (int) round($addedAmount * 0.20);
                    Cache::put("booking_addon_{$booking->id}", [
                        'adult_count' => $addAdults,
                        'child_count' => $addChildren,
                        'pax_count' => $addPax,
                        'total_amount' => $addedAmount,
                        'pay_now' => $depositAdd,
                    ], now()->addHours(2));

                    return ['booking' => $booking, 'online' => true];
                }

                $booking->applySeatAddition($addAdults, $addChildren, $addedAmount, 0);

                return ['booking' => $booking, 'online' => false];
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        /** @var DonDatTua $booking */
        $booking = $outcome['booking'];
        if ($outcome['online']) {
            return redirect()->route('payment.process', ['booking_id' => $booking->id]);
        }

        return redirect()->route('ticket', ['booking_id' => $booking->id])
            ->with('success', 'Đã đặt thêm '.$addPax.' vé vào đơn #PASS-'.str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT).' thành công!');
    }

    /**
     * Lấy thông tin người dùng đang đăng nhập từ auth hoặc session.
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
}
