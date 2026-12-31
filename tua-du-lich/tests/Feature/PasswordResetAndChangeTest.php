<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetAndChangeTest extends TestCase
{
    /**
     * Khách chưa đăng nhập có thể xem trang quên mật khẩu.
     */
    public function test_guest_can_view_forgot_password_page(): void
    {
        $response = $this->get('/quen-mat-khau');

        $response->assertOk();
        $response->assertViewIs('auth.forgot_password');
    }

    /**
     * Khách có thể xem trang đăng nhập (auth.login) và đăng ký (auth.register).
     */
    public function test_guest_can_view_signin_and_signup_pages(): void
    {
        $responseLogin = $this->get('/login');
        $responseLogin->assertOk();
        $responseLogin->assertViewIs('auth.login');
        $responseLogin->assertSee('fireflies-canvas');
        $responseLogin->assertSee('cursorSpotlight');
        $responseLogin->assertSee('Vĩnh Long');

        $responseRegister = $this->get('/register');
        $responseRegister->assertOk();
        $responseRegister->assertViewIs('auth.register');
        $responseRegister->assertSee('fireflies-canvas');
        $responseRegister->assertSee('Tạo tài khoản mới');
    }

    /**
     * Đổi mật khẩu yêu cầu phải đăng nhập (check_login).
     */
    public function test_change_password_requires_login(): void
    {
        $response = $this->get('/doi-mat-khau');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    /**
     * Người dùng đã đăng nhập có thể xem trang đổi mật khẩu.
     */
    public function test_logged_in_user_can_view_change_password_page(): void
    {
        $user = new User([
            'ten' => 'Người Dùng Test',
            'email' => 'user_test@example.com',
            'vai_tro' => 'khach_hang',
            'mat_khau' => Hash::make('oldpassword123'),
        ]);
        $user->id = 101;

        $response = $this->withSession([
            'is_logged_in' => true,
            'user_id' => 101,
            'user' => $user,
            'user_role' => 'khach_hang',
        ])->get('/doi-mat-khau');

        $response->assertOk();
        $response->assertViewIs('auth.change_password');
        $response->assertSee('Thay Đổi Mật Khẩu');
    }

    /**
     * Gửi yêu cầu với email không tồn tại sẽ bị từ chối.
     */
    public function test_forgot_password_with_non_existent_email_is_rejected(): void
    {
        $response = $this->from('/login')->post('/quen-mat-khau', [
            'email' => 'email_khong_ton_tai_123456789@example.com',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
    }

    /**
     * Truy cập link đặt lại mật khẩu với token không hợp lệ bị từ chối.
     */
    public function test_accessing_reset_link_with_invalid_token_is_redirected_to_login(): void
    {
        $response = $this->get('/dat-lai-mat-khau/token_sai_12345?email=test@example.com');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }
}
