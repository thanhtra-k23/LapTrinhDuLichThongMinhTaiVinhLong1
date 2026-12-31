<?php

namespace Tests\Feature;

use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\User;
use Tests\TestCase;

class BookingCheckoutTest extends TestCase
{
    /**
     * Khách vãng lai chưa đăng nhập truy cập /booking/checkout sẽ bị chuyển hướng sang /login.
     */
    public function test_guest_cannot_access_checkout_and_is_redirected_to_login(): void
    {
        $response = $this->get('/booking/checkout');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    /**
     * Người dùng đã đăng nhập khi vào /booking/checkout sẽ thấy thông tin cá nhân của họ được điền tự động.
     */
    public function test_logged_in_user_has_information_auto_filled_in_checkout(): void
    {
        $user = new User([
            'ten' => 'Trần Minh Quang',
            'email' => 'quang.tran@example.com',
            'so_dien_thoai' => '0988776655',
            'vai_tro' => 'khach_hang',
        ]);
        $user->id = 777;

        $response = $this->withSession([
            'is_logged_in' => true,
            'user_id' => 777,
            'user' => $user,
            'user_role' => 'khach_hang',
        ])->get('/booking/checkout');

        $response->assertOk();
        $response->assertSee('Trần Minh Quang');
        $response->assertSee('quang.tran@example.com');
        $response->assertSee('0988776655');
    }

    /**
     * Người dùng đặt vé và chọn VNPay sẽ tự động áp dụng đặt cọc 20% và chuyển hướng sang cổng thanh toán.
     */
    public function test_vnpay_booking_charges_20_percent_deposit_and_shows_breakdown_on_ticket(): void
    {
        $user = User::first() ?? User::create([
            'ten' => 'Lê Thanh Bình',
            'email' => 'binh.le@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'so_dien_thoai' => '0933112233',
            'vai_tro' => 'khach_hang',
        ]);

        $departure = LichKhoiHanh::first();
        if (! $departure) {
            $this->markTestSkipped('Không có lịch khởi hành mẫu trong database.');
        }

        $sessionData = [
            'is_logged_in' => true,
            'user_id' => $user->id,
            'user' => $user,
            'user_role' => 'khach_hang',
        ];

        $totalAmount = 1000000;

        // Gửi form đặt vé qua VNPay
        $response = $this->withSession($sessionData)->post('/booking/ticket', [
            'departure_id' => $departure->id,
            'adult_count' => 1,
            'child_count' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => 'vnpay',
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => $user->so_dien_thoai,
        ]);

        // Đơn phải được tạo với cọc 20% và chuyển hướng sang payment.process
        $booking = DonDatTua::latest('id')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('dat_coc_20', $booking->loai_thanh_toan);
        $this->assertEquals(200000, $booking->so_tien_coc);
        $this->assertEquals(800000, $booking->so_tien_con_lai);
        $this->assertEquals('pending_payment', $booking->trang_thai);

        $response->assertRedirect(route('payment.process', ['booking_id' => $booking->id]));

        // Chế độ demo confirm thanh toán cọc thành công
        $confirmResponse = $this->withSession($sessionData)->get(route('payment.demo.confirm', ['booking_id' => $booking->id]));
        $confirmResponse->assertRedirect(route('ticket', ['booking_id' => $booking->id]));

        $booking->refresh();
        $this->assertEquals('deposited', $booking->trang_thai);

        // Xem trang vé đã cọc 20%
        $ticketResponse = $this->withSession($sessionData)->get(route('ticket', ['booking_id' => $booking->id]));
        $ticketResponse->assertOk();
        $ticketResponse->assertSee('ĐÃ CỌC 20% QUA VNPAY');
        $ticketResponse->assertSee('200.000');
        $ticketResponse->assertSee('800.000');
    }

    /**
     * Kiểm tra trang thanh toán tham khảo /payment và action vnpay.create.
     */
    public function test_reference_payment_page_and_vnpay_create_route(): void
    {
        $response = $this->get(route('vnpay.index'));
        $response->assertOk();
        $response->assertSee('Thanh Toán Đơn Hàng');
        $response->assertSee('Thanh toán qua VNPay');

        // Gửi form thanh toán test qua route vnpay.create
        $postResponse = $this->post(route('vnpay.create'), [
            'amount' => 10000,
            'order_info' => 'Thanh toan don hang test',
        ]);

        $postResponse->assertOk();
        $postResponse->assertSee('Chọn Ngân Hàng Thanh Toán');
        $postResponse->assertSee('Vietcombank');
        $postResponse->assertSee('Techcombank');
        $postResponse->assertSee('Xác Thực Mã OTP Ngân Hàng');
        $postResponse->assertSee('123456');

        // Mô phỏng nhập OTP 123456 thành công và trả về trang kết quả
        $returnResponse = $this->get(route('vnpay.return', [
            'vnp_ResponseCode' => '00',
            'vnp_Amount' => 1000000,
            'vnp_TxnRef' => 'TEST999',
            'vnp_OrderInfo' => 'Thanh toan don hang test',
        ]));

        $returnResponse->assertOk();
        $returnResponse->assertSee('Giao dịch qua VNPay thành công');
        $returnResponse->assertSee('Xác thực OTP 123456 hợp lệ');
    }
}
