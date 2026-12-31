<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleController extends Controller
{
    /**
     * Chuyển hướng người dùng sang trang xác thực của Google OAuth2.
     */
    public function redirect(): SymfonyRedirectResponse|RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Tiếp nhận callback từ Google sau khi người dùng xác thực thành công.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            // Lấy thông tin người dùng từ Google
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();
            if (empty($email)) {
                return redirect()
                    ->route('login')
                    ->with('error', 'Không thể lấy thông tin email từ tài khoản Google của bạn.');
            }

            // Tìm người dùng trong hệ thống theo email
            $user = User::where('email', strtolower($email))->first();

            if (! $user) {
                // Tạo tài khoản mới nếu chưa tồn tại
                $user = User::create([
                    'ten' => $googleUser->getName() ?: explode('@', $email)[0],
                    'email' => strtolower($email),
                    'mat_khau' => Str::random(32), // Tự động hash qua cast 'hashed' của Model User
                    'anh_dai_dien' => $googleUser->getAvatar(),
                    'vai_tro' => 'khach_hang',
                    'so_dien_thoai' => null,
                ]);
            } else {
                // Nếu người dùng chưa có ảnh đại diện, cập nhật ảnh từ Google
                if (empty($user->anh_dai_dien) && ! empty($googleUser->getAvatar())) {
                    $user->anh_dai_dien = $googleUser->getAvatar();
                    $user->save();
                }
            }

            // Lưu thông tin người dùng vào Session (đồng bộ với DangNhapController)
            $request->session()->put('user', $user);
            $request->session()->put('user_id', $user->id);
            $request->session()->put('user_name', $user->ten);
            $request->session()->put('user_role', $user->vai_tro);
            $request->session()->put('is_logged_in', true);

            // Dự phòng các key bổ sung
            $request->session()->put('username', $user->ten);
            $request->session()->put('role', $user->vai_tro);

            // Đồng bộ Laravel Auth guard
            try {
                Auth::login($user);
            } catch (\Throwable $e) {
                // bỏ qua
            }

            return redirect()
                ->intended(route('home'))
                ->with('success', 'Đăng nhập Google thành công! Chào mừng '.$user->ten.' quay trở lại.');
        } catch (\Throwable $e) {
            Log::error('Google login error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('login')
                ->with('error', 'Đăng nhập bằng Google thất bại: '.$e->getMessage());
        }
    }
}
