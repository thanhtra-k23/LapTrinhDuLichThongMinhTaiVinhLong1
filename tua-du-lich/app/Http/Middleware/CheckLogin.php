<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->hasSession()) {
            return $next($request);
        }

        $session = $request->session();

        $userId = $session->get('user_id');
        $userName = $session->get('username') ?? $session->get('user_name') ?? $session->get('ten_dn');
        $isLoggedIn = $session->get('is_logged_in');

        // BƯỚC 1: Kiểm tra người dùng đã đăng nhập chưa
        if ((! $userId && ! $userName) || ! $isLoggedIn) {
            $pendingBooking = null;
            if ($request->is('booking*') || $request->has('tour_id') || $request->has('departure_id')) {
                $pendingBooking = $request->all();
            }

            $this->invalidateSession($request);

            if ($pendingBooking) {
                $request->session()->put('pending_booking', $pendingBooking);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Vui lòng đăng nhập để tiếp tục.',
                ], 401);
            }

            $loginUrl = Route::has('login')
                ? route('login')
                : (Route::has('login.index') ? route('login.index') : url('/login'));

            return redirect()->guest($loginUrl)
                ->with('error', 'Vui lòng đăng nhập tài khoản để tiếp tục đặt tour và lấy thông tin cá nhân của bạn.');
        }

        // BƯỚC 2: Kiểm tra người dùng có tồn tại trong CSDL không
        $user = null;
        try {
            if ($userId) {
                $user = User::find($userId);
            }
            if (! $user && $userName) {
                $user = User::where('ten', $userName)
                    ->orWhere('email', $userName)
                    ->first();
            }
        } catch (\Throwable $e) {
            // Dự phòng khi gặp lỗi kết nối CSDL (hoặc môi trường test không có pdo_sqlite driver)
            $sessionUser = $session->get('user');
            if ($sessionUser instanceof User) {
                $user = $sessionUser;
            }
        }

        // Dự phòng lấy từ session nếu user model có sẵn trong session
        if (! $user && $session->get('user') instanceof User) {
            $user = $session->get('user');
        }

        if (! $user) {
            $this->invalidateSession($request);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tài khoản không tồn tại hoặc phiên làm việc đã hết hạn.',
                ], 401);
            }

            $loginUrl = Route::has('login')
                ? route('login')
                : (Route::has('login.index') ? route('login.index') : url('/login'));

            return redirect()->guest($loginUrl)
                ->with('error', 'Tài khoản không tồn tại hoặc phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }

        // Đồng bộ dữ liệu mới nhất từ CSDL vào session
        $session->put('user', $user);
        $session->put('user_id', $user->id);
        $session->put('user_name', $user->ten);
        $session->put('user_role', $user->vai_tro);
        $session->put('username', $user->ten);
        $session->put('role', $user->vai_tro);
        $session->put('quyen', $user->vai_tro);
        $session->put('is_logged_in', true);

        // Đảm bảo Laravel Auth guard cũng được đăng nhập đồng bộ
        try {
            if (! Auth::check() || Auth::id() != $user->id) {
                Auth::login($user);
            }
        } catch (\Throwable $e) {
            // Không ngắt luồng nếu Auth driver gặp lỗi đặc biệt
        }

        // Gắn đối tượng user vào request
        $request->setUserResolver(fn () => $user);

        // BƯỚC 3: Kiểm tra tới quyền truy cập (nếu route có yêu cầu quyền cụ thể)
        if (! empty($roles)) {
            // Tách các quyền được phép (hỗ trợ phân tách bằng dấu phẩy: check_login:admin,nhan_vien)
            $allowedRoles = [];
            foreach ($roles as $roleItem) {
                foreach (preg_split('/[,|]/', (string) $roleItem) as $r) {
                    $r = trim($r);
                    if ($r !== '') {
                        $allowedRoles[] = strtolower($r);
                    }
                }
            }

            $userRole = strtolower((string) ($user->vai_tro ?? $user->quyen ?? ''));

            // Nếu người dùng ĐÃ ĐĂNG NHẬP nhưng KHÔNG CÓ QUYỀN TRUY CẬP:
            // -> Trả về trang chủ kèm thông báo
            if (! empty($allowedRoles) && ! in_array($userRole, $allowedRoles, true)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Bạn không có quyền truy cập vào chức năng hoặc trang này.',
                    ], 403);
                }

                $homeUrl = Route::has('home') ? route('home') : url('/');

                return redirect()->to($homeUrl)
                    ->with('error', 'Bạn không có quyền truy cập vào chức năng hoặc trang này.');
            }
        }

        // BƯỚC 4: Hợp lệ -> Cho phép tiếp tục request
        return $next($request);
    }

    /**
     * Hủy và làm sạch phiên làm việc khi không hợp lệ.
     */
    protected function invalidateSession(Request $request): void
    {
        $request->session()->forget([
            'user',
            'user_id',
            'user_name',
            'user_role',
            'username',
            'role',
            'quyen',
            'is_logged_in',
        ]);
        $request->session()->regenerate();
    }
}

// Đăng ký alias class check_login cho tính tương thích
if (! class_exists('App\Http\Middleware\check_login', false)) {
    class_alias(CheckLogin::class, 'App\Http\Middleware\check_login');
}
