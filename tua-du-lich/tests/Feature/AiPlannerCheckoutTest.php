<?php

namespace Tests\Feature;

use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AiPlannerCheckoutTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Trang chủ hiển thị form tìm kiếm tour (có ô nhập Số lượng người) và bỏ trang /ai-planner khỏi hệ thống.
     */
    public function test_home_search_replaces_ai_planner_and_checkout_keeps_only_vnpay(): void
    {
        $tour = TuaDuLich::firstOrFail();
        $user = $this->createCustomerUser();

        // 1. Trang chủ có form tìm kiếm thay thế AI Planner, cột Số lượng người là input số tự nhập
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Tìm kiếm Tour du lịch');
        $homeResponse->assertSee('Số lượng người');
        $homeResponse->assertSee('<input type="number" id="search-pax" name="pax"', false);
        $homeResponse->assertSee('Tìm kiếm');
        $homeResponse->assertDontSee('Lên lịch trình thông minh theo yêu cầu');
        $homeResponse->assertDontSee('Đồng hành');
        $homeResponse->assertDontSee('Tạo lịch trình thông minh');
        $homeResponse->assertDontSee('Khớp 100% lịch nhật triều');

        // 2. Đường dẫn /ai-planner cũ chuyển hướng về Trang chủ kèm bộ lọc
        $redirectResponse = $this->get('/ai-planner?days=3&pax=5');
        $redirectResponse->assertRedirect(route('home', ['days' => 3, 'pax' => 5]));

        // 3. Tìm kiếm trực tiếp trên Trang chủ hiển thị kết quả và thông báo khi chưa có tour đúng số ngày
        $missingDays = 3;
        while (TuaDuLich::where('so_ngay', $missingDays)->exists()) {
            $missingDays++;
        }
        $missingDaysLabel = $missingDays > 1 ? $missingDays.' ngày '.($missingDays - 1).' đêm' : '1 ngày';
        $searchResponse = $this->get(route('home', [
            'start_date' => now()->addDays(1)->toDateString(),
            'days' => $missingDays,
            'pax' => 2,
            'budget' => 'Tiêu chuẩn',
        ]));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Kết quả tìm kiếm tour phù hợp');
        $searchResponse->assertSee('Hiện chưa có tour trọn gói '.$missingDaysLabel);
        $searchResponse->assertSee($tour->ten);

        // 3b. Khi nhập số người vượt quá số chỗ trống của mọi lịch khởi hành (VD 99 người), KHÔNG gợi ý tour thiếu chỗ
        $tooManyPaxResponse = $this->get(route('home', [
            'start_date' => now()->addDays(1)->toDateString(),
            'pax' => 99,
        ]));
        $tooManyPaxResponse->assertOk();
        $tooManyPaxResponse->assertSee('Không tìm thấy lịch khởi hành nào còn đủ 99 chỗ trống');
        $tooManyPaxResponse->assertDontSee('Xem chi tiết');

        // 4. Trang checkout vẫn chỉ giữ VNPay và gói chụp ảnh kỷ niệm chuyến đi
        $normalCheckout = $this->actingAsSessionUser($user)->get(route('checkout', ['tour_id' => $tour->id]));
        $normalCheckout->assertOk();
        $normalCheckout->assertSee('Thanh Toán Qua Cổng VNPay');
        $normalCheckout->assertDontSee('Thẻ ATM Nội Địa / Internet Banking');
        $normalCheckout->assertDontSee('Thẻ Quốc Tế (Visa / Mastercard / JCB)');
        $normalCheckout->assertDontSee('Thanh toán trực tiếp tại Bến Tàu Vĩnh Long');
        $normalCheckout->assertSee('Gói chụp ảnh kỷ niệm chuyến đi');
        $normalCheckout->assertDontSee('Gói chụp ảnh nghệ thuật Lò gạch Mang Thít');
        $normalCheckout->assertDontSee('Set trà sen Cù Lao An Bình');
    }

    private function createCustomerUser(): User
    {
        return User::create([
            'ten' => 'Khách Tìm Kiếm',
            'email' => 'searchcustomer.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'so_dien_thoai' => '0987654321',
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
