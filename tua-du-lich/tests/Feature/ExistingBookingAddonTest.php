<?php

namespace Tests\Feature;

use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExistingBookingAddonTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Người dùng đã đặt tour khi quay lại trang chi tiết tour và checkout sẽ thấy thông báo đã đặt kèm nút đặt thêm vé.
     */
    public function test_user_with_existing_booking_sees_notice_on_tour_and_checkout(): void
    {
        $tour = TuaDuLich::firstOrFail();
        $user = $this->createCustomerUser();

        $departure = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(15)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(16)->toDateString(),
            'gia' => $tour->giaChoSoCho(16),
            'tong_so_cho' => 16,
            'so_cho_trong' => 14,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        $booking = DonDatTua::create([
            'id_nguoi_dung' => $user->id,
            'id_lich_khoi_hanh' => $departure->id,
            'hinh_thuc_dat' => 'ghep_doan',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
            'so_nguoi_lon' => 2,
            'so_tre_em' => 0,
            'tong_tien' => $departure->gia * 2,
            'so_tien_coc' => (int) round($departure->gia * 2 * 0.2),
            'so_tien_con_lai' => $departure->gia * 2 - (int) round($departure->gia * 2 * 0.2),
            'loai_thanh_toan' => 'dat_coc_20',
            'trang_thai' => 'deposited',
            'phuong_thuc_thanh_toan' => 'vnpay',
        ]);

        $code = '#PASS-'.str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT);

        $tourPage = $this->actingAsSession($user)->get(route('tour', $tour->duong_dan));
        $tourPage->assertOk();
        $tourPage->assertSee('Bạn đã đặt tour này ('.$code.')');
        $tourPage->assertSee('+ Đặt thêm vé');

        $checkoutPage = $this->actingAsSession($user)->post(route('checkout'), [
            'tour_id' => $tour->id,
            'departure_id' => $departure->id,
            'ngay_khoi_hanh' => $departure->ngay_khoi_hanh->format('Y-m-d'),
            'pax_count' => 1,
        ]);
        $checkoutPage->assertOk();
        $checkoutPage->assertSee('Bạn đã đặt ngày khởi hành này ('.$code.')');
        $checkoutPage->assertSee('+ Đặt thêm vé vào đơn này');
    }

    /**
     * Đặt thêm vé vào đơn cũ qua tiền mặt hoặc VNPay cộng dồn vào đơn gốc, không tạo đơn trùng và trừ đúng chỗ trống.
     */
    public function test_adding_more_seats_updates_existing_booking_via_cash_and_vnpay(): void
    {
        $tour = TuaDuLich::firstOrFail();
        $user = $this->createCustomerUser();

        $departure = LichKhoiHanh::create([
            'id_tua' => $tour->id,
            'ngay_khoi_hanh' => now()->addDays(17)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(18)->toDateString(),
            'gia' => 1000000,
            'tong_so_cho' => 16,
            'so_cho_trong' => 14,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        $booking = DonDatTua::create([
            'id_nguoi_dung' => $user->id,
            'id_lich_khoi_hanh' => $departure->id,
            'hinh_thuc_dat' => 'ghep_doan',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
            'so_nguoi_lon' => 2,
            'so_tre_em' => 0,
            'tong_tien' => 2000000,
            'so_tien_coc' => 400000,
            'so_tien_con_lai' => 1600000,
            'loai_thanh_toan' => 'dat_coc_20',
            'trang_thai' => 'deposited',
            'phuong_thuc_thanh_toan' => 'vnpay',
        ]);

        $initialCount = DonDatTua::count();

        // Mở giao diện đặt thêm vé
        $addonCheckout = $this->actingAsSession($user)->get(route('checkout', [
            'tour_id' => $tour->id,
            'add_to_booking_id' => $booking->id,
        ]));
        $addonCheckout->assertOk();
        $addonCheckout->assertSee('Đặt thêm vé vào đơn #PASS-'.str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT));

        // 1) Đặt thêm 1 NL qua tiền mặt -> cộng thẳng vào đơn cũ
        $this->actingAsSession($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'add_to_booking_id' => $booking->id,
            'adult_count' => 1,
            'child_count' => 0,
            'total_amount' => 1000000,
            'payment_method' => 'cash',
        ])->assertRedirect(route('ticket', ['booking_id' => $booking->id]));

        $booking->refresh();
        $departure->refresh();
        $this->assertSame($initialCount, DonDatTua::count());
        $this->assertSame(3, $booking->so_nguoi_lon);
        $this->assertSame(3000000, $booking->tong_tien);
        $this->assertSame(13, $departure->so_cho_trong);

        // 2) Đặt thêm 2 NL qua VNPay -> chuyển thanh toán cọc 20% và chỉ cộng vé sau khi confirm
        $this->actingAsSession($user)->post(route('ticket'), [
            'tour_id' => $tour->id,
            'add_to_booking_id' => $booking->id,
            'adult_count' => 2,
            'child_count' => 0,
            'total_amount' => 2000000,
            'payment_method' => 'vnpay',
        ])->assertRedirect(route('payment.process', ['booking_id' => $booking->id]));

        $booking->refresh();
        $this->assertSame(3, $booking->so_nguoi_lon); // Chưa cộng trước khi trả cọc

        $this->actingAsSession($user)->get(route('payment.demo.confirm', ['booking_id' => $booking->id]))
            ->assertRedirect(route('ticket', ['booking_id' => $booking->id]));

        $booking->refresh();
        $departure->refresh();
        $this->assertSame($initialCount, DonDatTua::count());
        $this->assertSame(5, $booking->so_nguoi_lon);
        $this->assertSame(5000000, $booking->tong_tien);
        $this->assertSame(800000, $booking->so_tien_coc);
        $this->assertSame(11, $departure->so_cho_trong);
    }

    private function createCustomerUser(): User
    {
        return User::create([
            'ten' => 'Khách Đặt Thêm Vé',
            'email' => 'addseats.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'so_dien_thoai' => '0987654321',
            'vai_tro' => 'khach_hang',
        ]);
    }

    private function actingAsSession(User $user): self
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
