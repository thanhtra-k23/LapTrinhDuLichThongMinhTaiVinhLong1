<?php

namespace Tests\Feature;

use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class NotificationToastTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Hệ thống thông báo chuẩn showNotification (floating pill) được nạp đồng bộ trên giao diện công khai, mobile, auth và admin.
     */
    public function test_unified_notification_toast_is_present_across_all_layouts(): void
    {
        $publicHome = $this->withSession(['success' => 'Thao tác thành công trên trang chủ'])
            ->get(route('home'));
        $publicHome->assertOk();
        $publicHome->assertSee('vl-toast-container', false);
        $publicHome->assertSee('window.showNotification', false);
        $publicHome->assertSee('Thao tác thành công trên trang chủ');
        $publicHome->assertDontSee('flash-success-alert', false);

        $loginPage = $this->withSession(['error' => 'Sai mật khẩu đăng nhập'])
            ->get(route('login'));
        $loginPage->assertOk();
        $loginPage->assertSee('vl-toast-container', false);
        $loginPage->assertSee('Sai mật khẩu đăng nhập');
        $loginPage->assertDontSee('auth-alert-error', false);

        $admin = User::create([
            'ten' => 'Admin Toast Check',
            'email' => 'admitoast.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'vai_tro' => 'admin',
        ]);
        $adminDashboard = $this->withSession([
            'is_logged_in' => true,
            'user_id' => $admin->id,
            'user' => $admin,
            'user_name' => $admin->ten,
            'user_role' => 'admin',
            'success' => 'Cập nhật quản trị thành công',
        ])->get(route('admin.dashboard'));
        $adminDashboard->assertOk();
        $adminDashboard->assertSee('vl-toast-container', false);
        $adminDashboard->assertSee('Cập nhật quản trị thành công');

        $tour = TuaDuLich::first();
        if ($tour) {
            $mobileTour = $this->get(route('tourMobile', $tour->duong_dan));
            $mobileTour->assertOk();
            $mobileTour->assertSee('vl-toast-container', false);
            $mobileTour->assertSee('window.showNotification', false);
        }
    }
}
