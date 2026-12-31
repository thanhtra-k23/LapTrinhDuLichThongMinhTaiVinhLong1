<?php

namespace Tests\Feature;

use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OfflineGuideTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Khách chưa đăng nhập truy cập /trips/offline-guide không bị lộ đơn đặt tour của người khác.
     */
    public function test_guest_does_not_see_other_users_booked_tour(): void
    {
        $response = $this->get(route('trip'));

        $response->assertOk();
        $response->assertSee('Đăng nhập để xem chuyến đi của bạn');
        $response->assertDontSee('MÃ HÀNH TRÌNH:');
    }

    /**
     * Người dùng đã đăng nhập thấy đúng tour đã đặt (bao gồm trạng thái paid) và đúng điểm đến thực tế, không bị cứng chữ giả.
     */
    public function test_logged_in_user_sees_exact_booked_tour_destinations_and_custom_itinerary(): void
    {
        $tour = TuaDuLich::with(['itineraries.activities.destination'])->find(19) ?? TuaDuLich::with(['itineraries.activities.destination'])->firstOrFail();

        $user = User::create([
            'ten' => 'Khách Kiểm Tra Chuyến Đi',
            'email' => 'tripcheck.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'so_dien_thoai' => '0909888777',
            'vai_tro' => 'khach_hang',
        ]);

        $departure = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(12)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(13)->toDateString(),
            'gia' => $tour->giaChoSoCho(16),
            'tong_so_cho' => 16,
            'so_cho_trong' => 0,
            'trang_thai' => 'full',
            'loai_lich' => 'bao_tour',
        ]);

        $booking = DonDatTua::create([
            'id_nguoi_dung' => $user->id,
            'id_lich_khoi_hanh' => $departure->id,
            'hinh_thuc_dat' => 'bao_tour',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
            'so_nguoi_lon' => 4,
            'so_tre_em' => 1,
            'tong_tien' => 8449500,
            'phi_xe_rieng' => $tour->phi_di_chuyen,
            'trang_thai' => 'paid',
            'phuong_thuc_thanh_toan' => 'vnpay',
        ]);

        $session = [
            'is_logged_in' => true,
            'user_id' => $user->id,
            'user' => $user,
            'user_name' => $user->ten,
            'user_role' => 'khach_hang',
        ];

        $response = $this->withSession($session)->get(route('trip'));

        $response->assertOk();
        $response->assertSee($tour->ten);
        $response->assertSee('Đã thanh toán 100%');
        $response->assertSee('Bao tour • Xe riêng');
        $response->assertDontSee('Bác Ba Chèo Đò');

        if ($tour->id === 19) {
            $response->assertDontSee('TP. Vĩnh Long & Mang Thít');
            $response->assertDontSee('chụp lò gạch');
        }

        // Nếu đơn đặt có lịch trình tùy chỉnh, phải ưu tiên hiển thị lịch trình tùy chỉnh thay vì lịch gốc
        $departure->lich_trinh_tuy_chinh = [
            [
                'ngay_thu' => 1,
                'tieu_de' => 'Ngày 1: Lịch trình riêng theo yêu cầu',
                'activities' => [
                    [
                        'tieu_de' => 'Tham quan điểm tùy chỉnh đặc biệt',
                        'gio_bat_dau' => '08:30',
                        'gio_ket_thuc' => '10:30',
                        'thoi_gian_di_chuyen_phut' => 15,
                        'destination' => [
                            'ten' => 'Điểm Tùy Chỉnh Test',
                            'vi_tri' => 'Vĩnh Long',
                        ],
                    ],
                ],
            ],
        ];
        $departure->save();

        $customResponse = $this->withSession($session)->get(route('trip', ['booking_id' => $booking->id]));
        $customResponse->assertOk();
        $customResponse->assertSee('Ngày 1: Lịch trình riêng theo yêu cầu');
        $customResponse->assertSee('Tham quan điểm tùy chỉnh đặc biệt');
        $customResponse->assertSee('Điểm Tùy Chỉnh Test');
    }
}
