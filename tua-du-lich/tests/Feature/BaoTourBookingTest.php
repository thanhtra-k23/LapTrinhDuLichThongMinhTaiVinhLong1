<?php

namespace Tests\Feature;

use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BaoTourBookingTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Trang chi tiết tour hiển thị chế độ Bao trọn tour và tạm ẩn phần Tự chọn ngày riêng.
     */
    public function test_tour_detail_page_shows_bao_tour_option_and_hides_custom_date_controls(): void
    {
        $tour = TuaDuLich::firstOrFail();

        $response = $this->get(route('tour', $tour->duong_dan));

        $response->assertOk();
        $response->assertSee('Chung đoàn');
        $response->assertSee('Bao tour');
        $response->assertDontSee('Tự chọn ngày riêng');
        $response->assertSee('id="smart-customize-section" class="hidden', false);
        $response->assertSee('syncSmartCustomizeAvailability', false);
        $response->assertDontSee('badge.classList.replace', false);
        $response->assertSee('badge?.classList.replace', false);
        $response->assertSee('id="add-destination-modal"', false);
    }

    /**
     * Bao trọn lịch khởi hành còn trống 100%: tính đúng tiền xe trọn gói + chi phí theo khách và khóa toàn bộ xe khi thanh toán xong.
     */
    public function test_bao_tour_on_fully_empty_scheduled_departure_locks_all_seats_and_prices_correctly(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination'])->firstOrFail();
        $user = $this->createCustomerUser();

        $emptyDeparture = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(18)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(19)->toDateString(),
            'gia' => $tour->giaChoSoCho(16),
            'tong_so_cho' => 16,
            'so_cho_trong' => 16,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        $variablePerPax = $tour->giaBienDoiMotKhach();
        $groupVehicleFee = $tour->phi_di_chuyen;
        $paxCount = 3; // Nhóm nhỏ 3 người vẫn đặt được xe 16 chỗ nhưng phải trả bù 7 ghế dưới mức sàn 10 chỗ
        $emptySeatFee = $tour->phiBuGheTrong(16, $paxCount);
        $this->assertSame(0, $tour->phiHdvDoanRieng());
        $this->assertSame(7 * $tour->phiBuMotGheTrong(), $emptySeatFee);
        $this->assertSame(0, $tour->phiBuGheTrong(16, 10)); // Đủ >= 60% xe (10/16) -> miễn bù ghế trống

        // Bao trọn đủ 16 khách phải khớp tiền dịch vụ 16 khách + tiền xe cả chuyến (không đội giá hơn mua 16 vé lẻ)
        $fullCharterBreakdown = $tour->tinhChiPhiBaoTour(16, 16);
        $this->assertSame((16 * $variablePerPax) + $groupVehicleFee, $fullCharterBreakdown['total']);

        $checkoutResponse = $this->actingAsSessionUser($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'departure_id' => $emptyDeparture->id,
            'ngay_khoi_hanh' => $emptyDeparture->ngay_khoi_hanh->format('Y-m-d'),
            'pax_count' => $paxCount,
            'seat_count' => 16,
            'ai_price' => $variablePerPax,
            'travel_fee' => $groupVehicleFee,
        ]);

        $checkoutResponse->assertOk();
        $checkoutResponse->assertSee('Bao trọn tour (Xe riêng 16 chỗ)');
        $checkoutResponse->assertSee('Tiền xe riêng cả chuyến');
        $checkoutResponse->assertSee('Phí giữ xe / bù ghế trống');
        $checkoutResponse->assertDontSee('Phí HDV & điều hành đoàn riêng');

        $expectedTotal = ($variablePerPax * $paxCount) + $groupVehicleFee + $emptySeatFee;

        $ticketPost = $this->actingAsSessionUser($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'departure_id' => $emptyDeparture->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'adult_count' => $paxCount,
            'child_count' => 0,
            'phi_xe_rieng' => $groupVehicleFee,
            'total_amount' => $expectedTotal,
            'payment_method' => 'vnpay',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
        ]);

        $booking = DonDatTua::latest('id')->firstOrFail();
        $this->assertSame('bao_tour', $booking->hinh_thuc_dat);
        $this->assertSame($groupVehicleFee, $booking->phi_xe_rieng);
        $this->assertSame(0, $booking->phi_hdv_rieng);
        $this->assertSame($emptySeatFee, $booking->phi_bu_ghe_trong);
        $this->assertSame($expectedTotal, $booking->tong_tien);

        $ticketPost->assertRedirect(route('payment.process', ['booking_id' => $booking->id]));

        // Xác nhận thanh toán cọc VNPay -> khóa lịch khởi hành hoàn toàn
        $this->actingAsSessionUser($user)->get(route('payment.demo.confirm', ['booking_id' => $booking->id]))
            ->assertRedirect(route('ticket', ['booking_id' => $booking->id]));

        $emptyDeparture->refresh();
        $this->assertSame(0, $emptyDeparture->so_cho_trong);
        $this->assertSame('full', $emptyDeparture->trang_thai);
        $this->assertSame('bao_tour', $emptyDeparture->loai_lich);

        $ticketView = $this->actingAsSessionUser($user)->get(route('ticket', ['booking_id' => $booking->id]));
        $ticketView->assertOk();
        $ticketView->assertSee('Bao tour (Xe riêng)');

        // Admin hủy đơn bao tour -> hoàn lại đủ 16 chỗ trống
        $admin = User::where('vai_tro', 'admin')->first() ?? User::create([
            'ten' => 'Admin Test',
            'email' => 'admin.baotour.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'vai_tro' => 'admin',
        ]);

        $this->actingAsSessionUser($admin)->patch(route('admin.bookings.updateStatus', $booking), [
            'trang_thai' => 'cancelled',
        ])->assertRedirect();

        $emptyDeparture->refresh();
        $this->assertSame(16, $emptyDeparture->so_cho_trong);
        $this->assertSame('available', $emptyDeparture->trang_thai);
    }

    /**
     * Lịch khởi hành đã có khách ghép (so_cho_trong < tong_so_cho) không được phép bao trọn tour.
     */
    public function test_bao_tour_rejects_partially_booked_scheduled_departure(): void
    {
        $tour = TuaDuLich::firstOrFail();
        $user = $this->createCustomerUser();

        $sharedDeparture = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(21)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(22)->toDateString(),
            'gia' => $tour->giaChoSoCho(20),
            'tong_so_cho' => 20,
            'so_cho_trong' => 19,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        $checkoutResponse = $this->actingAsSessionUser($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'departure_id' => $sharedDeparture->id,
            'ngay_khoi_hanh' => $sharedDeparture->ngay_khoi_hanh->format('Y-m-d'),
            'pax_count' => 4,
        ]);

        $checkoutResponse->assertRedirect(route('tour', $tour->duong_dan));
        $checkoutResponse->assertSessionHas('error');

        $ticketResponse = $this->actingAsSessionUser($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'departure_id' => $sharedDeparture->id,
            'adult_count' => 4,
            'child_count' => 0,
            'total_amount' => 4000000,
            'payment_method' => 'vnpay',
        ]);

        $ticketResponse->assertRedirect(route('tour', $tour->duong_dan));
        $ticketResponse->assertSessionHas('error');
    }

    /**
     * Tạm thời từ chối yêu cầu tự chọn ngày khởi hành riêng khi Bao tour (khi chưa quản lý lịch xe).
     */
    public function test_bao_tour_custom_private_date_is_temporarily_disabled(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination'])->firstOrFail();
        $user = $this->createCustomerUser();
        $customDate = now()->addDays(27)->format('Y-m-d');

        $checkoutResponse = $this->actingAsSessionUser($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '1',
            'ngay_khoi_hanh' => $customDate,
            'pax_count' => 4,
            'seat_count' => 16,
            'ai_price' => $tour->giaBienDoiMotKhach(),
            'travel_fee' => $tour->phi_di_chuyen,
        ]);

        $checkoutResponse->assertRedirect(route('tour', $tour->duong_dan));
        $checkoutResponse->assertSessionHas('error');

        $ticketResponse = $this->actingAsSessionUser($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '1',
            'ngay_khoi_hanh' => $customDate,
            'seat_count' => 16,
            'adult_count' => 4,
            'child_count' => 0,
            'total_amount' => 8000000,
            'payment_method' => 'vnpay',
        ]);

        $ticketResponse->assertRedirect(route('tour', $tour->duong_dan));
        $ticketResponse->assertSessionHas('error');

        $this->assertDatabaseMissing('lich_khoi_hanh', [
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => $customDate,
        ]);
    }

    /**
     * Tùy biến lịch trình thông minh chỉ được áp dụng khi khách chọn Bao tour (không cho phép ở chế độ Chung đoàn).
     */
    public function test_smart_itinerary_customization_is_restricted_to_bao_tour(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination'])->firstOrFail();
        $user = $this->createCustomerUser();

        $departure = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(24)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(25)->toDateString(),
            'gia' => $tour->giaChoSoCho(16),
            'tong_so_cho' => 16,
            'so_cho_trong' => 16,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        $customPayload = [
            [
                'ngay_thu' => 1,
                'tieu_de' => 'Ngày 1 tùy biến riêng',
                'activities' => [
                    [
                        'tieu_de' => 'Tham quan Cù lao An Bình Tùy Biến',
                        'gio_bat_dau' => '08:00:00',
                        'gio_ket_thuc' => '10:00:00',
                        'destination' => [
                            'ten' => 'Cù lao An Bình Tùy Biến',
                            'dia_chi' => 'Long Hồ, Vĩnh Long',
                        ],
                    ],
                ],
            ],
        ];
        $customJson = json_encode($customPayload, JSON_UNESCAPED_UNICODE);

        // 1. Khi đặt Chung đoàn, mọi itineraries_json gửi lên phải bị bỏ qua
        $ghepCheckout = $this->actingAsSessionUser($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'ghep_doan',
            'departure_id' => $departure->id,
            'ngay_khoi_hanh' => $departure->ngay_khoi_hanh->format('Y-m-d'),
            'pax_count' => 2,
            'seat_count' => 16,
            'ai_price' => $tour->giaChoSoCho(16),
            'travel_fee' => 0,
            'itineraries_json' => $customJson,
        ]);

        $ghepCheckout->assertOk();
        $ghepCheckout->assertDontSee('Cù lao An Bình Tùy Biến');
        $ghepCheckout->assertSee('<input type="hidden" name="custom_itineraries_json" value="">', false);
        $this->assertNull($departure->fresh()->lich_trinh_tuy_chinh);

        // 2. Khi đặt Bao tour, checkout hiển thị preview lịch trình tùy biến nhưng chưa ghi đè lịch chung trước khi xác nhận đơn
        $baoCheckout = $this->actingAsSessionUser($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'departure_id' => $departure->id,
            'ngay_khoi_hanh' => $departure->ngay_khoi_hanh->format('Y-m-d'),
            'pax_count' => 10,
            'seat_count' => 16,
            'ai_price' => $tour->giaBienDoiMotKhach(),
            'travel_fee' => $tour->phi_di_chuyen,
            'itineraries_json' => $customJson,
        ]);

        $baoCheckout->assertOk();
        $baoCheckout->assertSee('Cù lao An Bình Tùy Biến');
        $this->assertNull($departure->fresh()->lich_trinh_tuy_chinh);

        // 3. Khi hoàn tất đặt Bao tour ở ticket(), lịch trình tùy biến mới được lưu vào lịch khởi hành của đoàn
        $ticketResponse = $this->actingAsSessionUser($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'departure_id' => $departure->id,
            'hinh_thuc_dat' => 'bao_tour',
            'is_custom_date' => '0',
            'adult_count' => 10,
            'child_count' => 0,
            'phi_xe_rieng' => $tour->phi_di_chuyen,
            'total_amount' => (10 * $tour->giaBienDoiMotKhach()) + $tour->phi_di_chuyen,
            'payment_method' => 'cash',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
            'custom_itineraries_json' => $customJson,
        ]);

        $ticketResponse->assertRedirect();
        $savedCustom = $departure->fresh()->lich_trinh_tuy_chinh;
        $this->assertIsArray($savedCustom);
        $this->assertSame('Cù lao An Bình Tùy Biến', $savedCustom[0]['activities'][0]['destination']['ten'] ?? null);
    }

    private function createCustomerUser(): User
    {
        return User::create([
            'ten' => 'Nguyễn Văn Bao Tour',
            'email' => 'baotour.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'so_dien_thoai' => '0912345678',
            'vai_tro' => 'khach_hang',
        ]);
    }

    private function actingAsSessionUser(User $user): self
    {
        return $this->withSession([
            'is_logged_in' => true,
            'user_id' => $user->id,
            'user' => $user,
            'user_name' => $user->ten,
            'user_role' => $user->vai_tro,
        ]);
    }
}
