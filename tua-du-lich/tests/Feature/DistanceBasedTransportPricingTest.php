<?php

namespace Tests\Feature;

use App\Models\DiemDen;
use App\Models\HoatDongTua;
use App\Models\LichKhoiHanh;
use App\Models\LichTrinhTua;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Collection;
use Tests\TestCase;

class DistanceBasedTransportPricingTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Kiểm tra tiền xe nâng theo gói ngân sách (15.000 / 18.000 / 22.000đ/km),
     * chia đều theo tổng số chỗ của xe trên lịch khởi hành (tong_so_cho),
     * tuyệt đối không chia theo số khách đặt thực tế (tong_so_cho - so_cho_trong).
     */
    public function test_tour_calculates_raised_transport_fee_and_splits_by_departure_vehicle_seats(): void
    {
        $dest1 = new DiemDen([
            'ten' => 'Cù lao An Bình',
            'vi_do' => 10.2580,
            'kinh_do' => 105.9720,
            'gia_ve' => 45000,
        ]);

        $dest2 = new DiemDen([
            'ten' => 'Chùa Tiên Châu',
            'vi_do' => 10.2700,
            'kinh_do' => 105.9850,
            'gia_ve' => 0,
        ]);

        $act1 = new HoatDongTua(['thoi_gian_di_chuyen_phut' => 999]);
        $act1->setRelation('destination', $dest1);

        $act2 = new HoatDongTua(['thoi_gian_di_chuyen_phut' => 5]);
        $act2->setRelation('destination', $dest2);

        // Điểm thứ 3 trùng tọa độ với Điểm 2 => quãng đường nhánh = 0 km
        $act3 = new HoatDongTua(['thoi_gian_di_chuyen_phut' => 60]);
        $act3->setRelation('destination', $dest2);

        $leg1 = TuaDuLich::calculateLegDistanceKmBetween(
            TuaDuLich::DEFAULT_START_LAT,
            TuaDuLich::DEFAULT_START_LNG,
            10.2580,
            105.9720
        );
        $leg2 = TuaDuLich::calculateLegDistanceKmBetween(10.2580, 105.9720, 10.2700, 105.9850);
        $leg3 = TuaDuLich::calculateLegDistanceKmBetween(10.2700, 105.9850, 10.2700, 105.9850);

        $expectedKm = round($leg1 + $leg2 + $leg3, 1);
        $this->assertSame(0.0, $leg3);

        $tiers = [
            'Tiết kiệm' => 15000,
            'Tiêu chuẩn' => 18000,
            'Cao cấp' => 22000,
        ];

        $dep20 = new LichKhoiHanh([
            'ngay_khoi_hanh' => now()->addDays(5)->toDateString(),
            'tong_so_cho' => 20,
            'so_cho_trong' => 19, // Thực tế mới có 1 khách đặt
            'trang_thai' => 'available',
        ]);

        foreach ($tiers as $budget => $expectedPerKm) {
            $itinerary = new LichTrinhTua(['ngay_thu' => 1]);
            $itinerary->setRelation('activities', new Collection([$act1, $act2, $act3]));

            $tour = new TuaDuLich([
                'gia_co_ban' => 500000,
                'muc_ngan_sach' => $budget,
            ]);
            $tour->setRelation('itineraries', new Collection([$itinerary]));
            $tour->setRelation('departures', new Collection([]));

            // Khi chưa có lịch khởi hành -> chia mặc định theo xe 16 chỗ
            $this->assertSame(TuaDuLich::DEFAULT_VEHICLE_SEATS, $tour->so_cho_xe_chuan);

            // Khi có lịch khởi hành xe 20 chỗ -> luôn chia cho 20 chỗ (không chia theo 1 khách đặt thực tế)
            $tour->setRelation('departures', new Collection([$dep20]));

            $expectedGroupTransport = (int) round($expectedKm * $expectedPerKm);
            $expectedPerPaxTransport = (int) round($expectedGroupTransport / 20);
            $expectedTotal = 500000 + 45000 + $expectedPerPaxTransport;

            $this->assertSame($expectedPerKm, $tour->don_gia_di_chuyen_km);
            $this->assertSame($expectedKm, $tour->quang_duong_tong_km);
            $this->assertSame(45000, $tour->tong_gia_ve);
            $this->assertSame(20, $tour->so_cho_xe_chuan);
            $this->assertSame($expectedGroupTransport, $tour->phi_di_chuyen);
            $this->assertSame($expectedPerPaxTransport, $tour->phi_di_chuyen_moi_khach);
            $this->assertSame($expectedTotal, $tour->gia_tong);
            $this->assertLessThan($tour->giaChoSoCho(16), $tour->giaChoSoCho(29));
        }
    }

    /**
     * Kiểm tra trang chủ (/), chi tiết tour (/tours/{slug}, mobile) và quản trị (/admin/tours)
     * hiển thị khớp cùng một giá 1 khách (gia_tong) đã chia theo số chỗ xe.
     */
    public function test_home_admin_and_tour_detail_pages_display_matching_gia_tong(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination', 'departures'])->first();
        $this->assertNotNull($tour, 'Database cần có ít nhất 1 tour mẫu để kiểm tra hiển thị.');

        $formattedTotal = number_format($tour->gia_tong, 0, ',', '.').'đ';
        $formattedAdminTotal = number_format($tour->gia_tong, 0, ',', '.').'₫';

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee($formattedTotal);

        $detailResponse = $this->get(route('tour', $tour->duong_dan));
        $detailResponse->assertOk();
        $detailResponse->assertSee($formattedTotal);
        $detailResponse->assertSee('÷ '.$tour->so_cho_xe_chuan);
        $detailResponse->assertSee('const DEFAULT_SEAT_COUNT = '.(int) $tour->so_cho_xe_chuan.';', false);
        $detailResponse->assertSee('id="tour-map"', false);
        $detailResponse->assertSee('let currentTicketTotal = '.(int) $tour->tong_gia_ve.';', false);

        $mobileResponse = $this->get(route('tourMobile', $tour->duong_dan));
        $mobileResponse->assertOk();
        $mobileResponse->assertSee($formattedTotal);

        $admin = User::where('vai_tro', 'admin')->first() ?? new User([
            'id' => 999,
            'ten' => 'Admin Test',
            'email' => 'admin@test.local',
            'vai_tro' => 'admin',
        ]);

        $session = [
            'is_logged_in' => true,
            'user' => $admin,
            'user_id' => $admin->id,
            'user_name' => $admin->ten,
            'user_role' => 'admin',
        ];

        $adminIndexResponse = $this->withSession($session)->get(route('admin.tours.index'));
        $adminIndexResponse->assertOk();
        $adminIndexResponse->assertSee($formattedAdminTotal);

        $adminShowResponse = $this->withSession($session)->get(route('admin.tours.show', $tour));
        $adminShowResponse->assertOk();
        $adminShowResponse->assertSee($formattedAdminTotal);
        $adminShowResponse->assertDontSee('&lt;p dir=&quot;ltr&quot;', false);
    }

    /**
     * Kiểm tra đơn giá tiền xe theo 3 hạng mức ngân sách và tiền xe chung 1 chuyến cho mỗi khách theo số chỗ.
     */
    public function test_ai_planner_uses_raised_budget_tiers_and_charges_transport_once_per_trip(): void
    {
        $tiers = [
            'Tiết kiệm' => 15000,
            'Tiêu chuẩn' => 18000,
            'Cao cấp' => 22000,
        ];

        foreach ($tiers as $budget => $expectedPerKm) {
            $this->assertSame($expectedPerKm, TuaDuLich::transportPricePerKmForBudget($budget));
        }

        $tour = TuaDuLich::with(['itineraries.activities.destination', 'departures'])->firstOrFail();
        $expectedPerSeat = (int) round($tour->phi_di_chuyen / max(1, $tour->so_cho_xe_chuan));
        $this->assertSame($expectedPerSeat, $tour->phiDiChuyenTheoCho($tour->so_cho_xe_chuan));
    }

    /**
     * Kiểm tra Checkout dùng đúng đơn giá 1 khách đã chia tiền xe theo tong_so_cho của lịch khởi hành.
     */
    public function test_checkout_calculates_per_pax_price_using_departure_vehicle_seat_capacity(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination', 'departures'])->first();
        $this->assertNotNull($tour);

        $departure = $tour->departures->sortBy('ngay_khoi_hanh')->first();
        $expectedSeats = $departure && (int) $departure->tong_so_cho > 0
            ? (int) $departure->tong_so_cho
            : $tour->so_cho_xe_chuan;

        $user = User::first() ?? new User([
            'id' => 777,
            'ten' => 'Khách Đi Chung',
            'email' => 'group@example.com',
            'vai_tro' => 'khach_hang',
        ]);

        $session = [
            'is_logged_in' => true,
            'user' => $user,
            'user_id' => $user->id ?? 777,
            'user_name' => $user->ten,
            'user_role' => 'khach_hang',
        ];

        $query = '/booking/checkout?tour_id='.$tour->id.'&pax_count=3';
        if ($departure?->ngay_khoi_hanh) {
            $query .= '&ngay_khoi_hanh='.$departure->ngay_khoi_hanh->format('Y-m-d');
        }

        $response = $this->withSession($session)->get($query);
        $response->assertOk();

        $expectedUnitPrice = $tour->giaChoSoCho($expectedSeats);

        $this->assertSame(0, $response->viewData('travelFee'));
        $this->assertSame($expectedSeats, $response->viewData('seatCount'));
        $this->assertSame($expectedUnitPrice, $response->viewData('unitPrice'));
        $response->assertSee('195.000đ');
        $response->assertSee('÷ '.$expectedSeats.' chỗ xe');
        $response->assertSee('const travelFee = 0;', false);
    }

    /**
     * Admin tạo và sửa lịch khởi hành không còn ô nhập tay gia, hệ thống tự tính theo Tour và số chỗ xe.
     */
    public function test_admin_departure_auto_calculates_price_without_manual_gia_input(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination'])->firstOrFail();
        $admin = User::create([
            'ten' => 'Admin Auto Price',
            'email' => 'adminautoprice.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'vai_tro' => 'admin',
        ]);
        $session = [
            'is_logged_in' => true,
            'user_id' => $admin->id,
            'user' => $admin,
            'user_name' => $admin->ten,
            'user_role' => 'admin',
        ];

        $depIndex = $this->withSession($session)->get(route('admin.departures.index'));
        $depIndex->assertOk();
        $depIndex->assertDontSee('name="gia"', false);
        $depIndex->assertSee('id="create_dep_end"', false);
        $depIndex->assertSee('id="edit_dep_end"', false);
        $depIndex->assertSee('syncDepartureEndDate', false);

        $tourShow = $this->withSession($session)->get(route('admin.tours.show', $tour));
        $tourShow->assertOk();
        $tourShow->assertDontSee('name="gia"', false);
        $tourShow->assertSee('id="newDepartureEndInput"', false);
        $tourShow->assertSee('syncNewTourDepartureEndDate', false);

        $startDate = now()->addDays(22)->format('Y-m-d');
        $wrongEndDate = now()->addDays(34)->format('Y-m-d');
        $expectedEndDate = $tour->tinhNgayKetThuc($startDate);

        $storeRes = $this->withSession($session)->post(route('admin.departures.store'), [
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => $startDate,
            'ngay_ket_thuc' => $wrongEndDate,
            'tong_so_cho' => 29,
            'trang_thai' => 'available',
        ]);
        $storeRes->assertRedirect();

        $created = LichKhoiHanh::latest('id')->firstOrFail();
        $this->assertSame(29, $created->tong_so_cho);
        $this->assertSame($tour->giaChoSoCho(29), $created->gia);
        $this->assertSame($expectedEndDate, $created->ngay_ket_thuc->format('Y-m-d'));

        $updatedStartDate = now()->addDays(25)->format('Y-m-d');
        $expectedUpdatedEndDate = $tour->tinhNgayKetThuc($updatedStartDate);

        $updateRes = $this->withSession($session)->put(route('admin.departures.update', $created), [
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => $updatedStartDate,
            'ngay_ket_thuc' => $wrongEndDate,
            'tong_so_cho' => 16,
            'so_cho_trong' => 12,
            'trang_thai' => 'available',
        ]);
        $updateRes->assertRedirect();

        $fresh = $created->fresh();
        $this->assertSame($tour->giaChoSoCho(16), $fresh->gia);
        $this->assertSame($expectedUpdatedEndDate, $fresh->ngay_ket_thuc->format('Y-m-d'));
    }
}
