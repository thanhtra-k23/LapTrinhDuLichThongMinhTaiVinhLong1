<?php

namespace Tests\Feature;

use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ButtonLoadingTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Cơ chế loading và chống double-click nút bấm được nạp đồng bộ trên toàn bộ giao diện hệ thống.
     */
    public function test_global_button_loading_and_double_click_guard_is_present_across_layouts(): void
    {
        $publicHome = $this->get(route('home'));
        $publicHome->assertOk();
        $publicHome->assertSee('window.setButtonLoading', false);
        $publicHome->assertSee('window.resetAllLoadingButtons', false);
        $publicHome->assertSee('_vlWrappedSubmit', false);
        $publicHome->assertSee('data-loading-text="Đang tìm kiếm..."', false);

        $loginPage = $this->get(route('login'));
        $loginPage->assertOk();
        $loginPage->assertSee('window.setButtonLoading', false);
        $loginPage->assertSee('data-loading-text="Đang đăng nhập..."', false);

        $admin = User::create([
            'ten' => 'Admin Loading Check',
            'email' => 'adminloading.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'vai_tro' => 'admin',
        ]);
        $adminDashboard = $this->withSession([
            'is_logged_in' => true,
            'user_id' => $admin->id,
            'user' => $admin,
            'user_name' => $admin->ten,
            'user_role' => 'admin',
        ])->get(route('admin.dashboard'));
        $adminDashboard->assertOk();
        $adminDashboard->assertSee('window.setButtonLoading', false);
        $adminDashboard->assertSee('_vlWrappedSubmit', false);

        $tour = TuaDuLich::first();
        if ($tour) {
            $mobileTour = $this->get(route('tourMobile', $tour->duong_dan));
            $mobileTour->assertOk();
            $mobileTour->assertSee('window.setButtonLoading', false);
            $mobileTour->assertSee('data-loading-text="Đang chuyển sang thanh toán..."', false);
        }

        $paymentIndex = $this->get(route('vnpay.index'));
        $paymentIndex->assertOk();
        $paymentIndex->assertSee('window.setButtonLoading', false);
        $paymentIndex->assertSee('data-loading-text="Đang kết nối VNPay..."', false);

        $gatewayHtml = view('payment.vnpay_gateway', [
            'amount' => 100000,
            'txnRef' => 'TEST001',
            'orderInfo' => 'Test payment',
            'isDeposit' => false,
            'booking' => null,
            'secureHash' => 'test_hash',
            'cancelUrl' => route('home'),
            'bankTranNo' => 'VNP123',
            'payDate' => '20261202140000',
            'transactionNo' => '123456',
        ])->render();
        $this->assertStringContainsString('window.setButtonLoading', $gatewayHtml);
        $this->assertStringContainsString('Đang xác thực OTP...', $gatewayHtml);
    }
}
