<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CheckLoginMiddlewareTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(function () {
            Route::get('/_test/protected-general', function () {
                return 'PROTECTED_CONTENT';
            })->middleware('check_login');

            Route::get('/_test/admin-only', function () {
                return 'ADMIN_CONTENT';
            })->middleware('check_login:admin');
        });
    }

    /**
     * Kiểm tra khi chưa đăng nhập: chuyển hướng về trang đăng nhập kèm thông báo.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/_test/protected-general');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    /**
     * Kiểm tra khi đã đăng nhập nhưng không có quyền truy cập: chuyển hướng về trang chủ kèm thông báo.
     */
    public function test_logged_in_user_without_required_role_is_redirected_to_home(): void
    {
        // Giả lập tài khoản khách hàng thông thường
        $user = new User([
            'ten' => 'Khách Hàng Test',
            'email' => 'khachhang@example.com',
            'vai_tro' => 'khach_hang',
        ]);
        $user->id = 999;

        // Đăng nhập qua session
        $response = $this->withSession([
            'is_logged_in' => true,
            'user_id' => 999,
            'user' => $user,
            'user_role' => 'khach_hang',
        ])->get('/_test/admin-only');

        // Bị từ chối quyền -> chuyển hướng về trang chủ
        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error', 'Bạn không có quyền truy cập vào chức năng hoặc trang này.');
    }

    /**
     * Kiểm tra khi đã đăng nhập và có đúng quyền: được phép truy cập.
     */
    public function test_logged_in_user_with_required_role_can_access(): void
    {
        $user = new User([
            'ten' => 'Admin Test',
            'email' => 'admin@example.com',
            'vai_tro' => 'admin',
        ]);
        $user->id = 1;

        $response = $this->withSession([
            'is_logged_in' => true,
            'user_id' => 1,
            'user' => $user,
            'user_role' => 'admin',
        ])->get('/_test/admin-only');

        $response->assertOk();
        $response->assertSee('ADMIN_CONTENT');
    }

    /**
     * Kiểm tra route yêu cầu đăng nhập thông thường (không cần role đặc biệt) thì mọi người dùng đã đăng nhập đều vào được.
     */
    public function test_any_logged_in_user_can_access_general_protected_route(): void
    {
        $user = new User([
            'ten' => 'Khách Hàng Test',
            'email' => 'khach@example.com',
            'vai_tro' => 'khach_hang',
        ]);
        $user->id = 55;

        $response = $this->withSession([
            'is_logged_in' => true,
            'user_id' => 55,
            'user' => $user,
            'user_role' => 'khach_hang',
        ])->get('/_test/protected-general');

        $response->assertOk();
        $response->assertSee('PROTECTED_CONTENT');
    }
}
