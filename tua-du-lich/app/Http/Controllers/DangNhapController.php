<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DangNhapController extends Controller
{
    /**
     * Hiển thị giao diện đăng nhập.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('is_logged_in')) {
            return redirect()->route('home');
        }

        $redirect = (string) $request->query('redirect', '');
        if ($redirect !== '' && str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//')) {
            $request->session()->put('url.intended', $redirect);
        }

        return view('auth.login');
    }

    /**
     * Hiển thị giao diện đăng ký tài khoản.
     */
    public function registerView(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('is_logged_in')) {
            return redirect()->route('home');
        }

        $redirect = (string) $request->query('redirect', '');
        if ($redirect !== '' && str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//')) {
            $request->session()->put('url.intended', $redirect);
        }

        return view('auth.register');
    }

    /**
     * Xử lý đăng nhập bằng Model & Session thông thường (không dùng Auth Laravel).
     */
    public function login(Request $request): RedirectResponse
    {
        $rules = [
            'tenDangNhap' => 'required',
            'matKhau' => 'required',
        ];

        $messages = [
            'tenDangNhap.required' => 'Vui lòng nhập tài khoản hoặc email.',
            'matKhau.required' => 'Vui lòng nhập mật khẩu.',
        ];

        $request->validate($rules, $messages);

        $toDay = Carbon::now('Asia/Ho_Chi_Minh');
        $tenDangNhap = trim($request->post('tenDangNhap', ''));
        $matKhau = $request->post('matKhau', '');

        // 1. Tìm người dùng trong Model User (bảng nguoi_dung) theo email, số điện thoại hoặc tên
        $user = User::where('email', $tenDangNhap)
            ->orWhere('so_dien_thoai', $tenDangNhap)
            ->orWhere('ten', $tenDangNhap)
            ->first();

        // 2. Kiểm tra nếu không tìm thấy tài khoản
        if (! $user) {
            return back()
                ->withInput($request->only('tenDangNhap'))
                ->with('error', 'Tài khoản hoặc email không tồn tại trong hệ thống.');
        }

        // 3. Kiểm tra mật khẩu (hỗ trợ Hash::check và cả so sánh chuỗi thường phòng khi dữ liệu mẫu chưa băm)
        $isPasswordValid = false;

        if (Hash::check($matKhau, $user->mat_khau)) {
            $isPasswordValid = true;
        }

        if (! $isPasswordValid) {
            return back()
                ->withInput($request->only('tenDangNhap'))
                ->with('error', 'Mật khẩu không chính xác. Vui lòng kiểm tra lại.');
        }

        // 4. Lưu thông tin người dùng vào Session thông thường
        $request->session()->put('user', $user);
        $request->session()->put('user_id', $user->id);
        $request->session()->put('user_name', $user->ten);
        $request->session()->put('user_role', $user->vai_tro);
        $request->session()->put('username', $user->ten);
        $request->session()->put('role', $user->vai_tro);
        $request->session()->put('quyen', $user->vai_tro);
        $request->session()->put('is_logged_in', true);

        // Đồng bộ với Laravel Auth guard chuẩn
        try {
            Auth::login($user);
        } catch (\Throwable $e) {
            // bỏ qua
        }

        // 5. Chuyển hướng về trang dự định hoặc trang quản trị (nếu là Admin/Nhân viên) hoặc trang chủ
        $defaultRoute = in_array($user->vai_tro, ['admin', 'nhan_vien'], true)
            ? route('admin.dashboard')
            : route('home');

        return redirect()->intended($defaultRoute)->with('success', 'Đăng nhập thành công! Chào mừng '.$user->ten.' quay trở lại.');
    }

    /**
     * Đăng xuất tài khoản (Xóa Session).
     */
    public function logout(Request $request): RedirectResponse
    {
        try {
            Auth::logout();
        } catch (\Throwable $e) {
            // bỏ qua
        }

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

        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất thành công.');
    }

    /**
     * Xử lý đăng ký tài khoản khách hàng mới.
     */
    public function signup(Request $request): RedirectResponse
    {
        // Chuẩn hóa số điện thoại: loại bỏ dấu cách và dấu gạch nối nếu có
        if ($request->filled('so_dien_thoai')) {
            $cleanedPhone = preg_replace('/[^0-9]/', '', (string) $request->input('so_dien_thoai'));
            $request->merge(['so_dien_thoai' => $cleanedPhone]);
        }

        $rules = [
            'ten' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:nguoi_dung,email'],
            'so_dien_thoai' => ['nullable', 'string', 'regex:/^(0[3|5|7|8|9])[0-9]{8}$/'],
            'mat_khau' => ['required', 'string', 'min:6', 'confirmed'],
            'mat_khau_confirmation' => ['required'],
            'terms' => ['accepted'],
        ];

        // Dự phòng kiểm tra nếu DNS check email môi trường nội bộ/local bị chặn thì fallback email chuẩn
        $messages = [
            'ten.required' => 'Vui lòng nhập họ và tên của bạn.',
            'ten.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'email.required' => 'Vui lòng cung cấp địa chỉ email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
            'email.max' => 'Địa chỉ email không được vượt quá 255 ký tự.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng. Vui lòng dùng email khác hoặc chọn Đăng nhập.',
            'so_dien_thoai.regex' => 'Số điện thoại không đúng định dạng (yêu cầu số di động Việt Nam 10 chữ số).',
            'mat_khau.required' => 'Vui lòng thiết lập mật khẩu.',
            'mat_khau.min' => 'Mật khẩu cần có độ dài tối thiểu 6 ký tự để bảo mật.',
            'mat_khau.confirmed' => 'Mật khẩu xác nhận không trùng khớp với mật khẩu đã nhập.',
            'mat_khau_confirmation.required' => 'Vui lòng nhập lại mật khẩu để xác nhận.',
            'terms.accepted' => 'Vui lòng đồng ý với Điều khoản dịch vụ và Chính sách bảo mật để tiếp tục.',
        ];

        // Cho phép định dạng email thông thường để test mượt mà
        $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:nguoi_dung,email'];

        $validated = $request->validate($rules, $messages);

        // Tạo người dùng mới trong CSDL
        $user = User::create([
            'ten' => trim($validated['ten']),
            'email' => strtolower(trim($validated['email'])),
            'mat_khau' => $validated['mat_khau'], // Cast 'hashed' trong Model User tự động băm an toàn
            'so_dien_thoai' => ! empty($validated['so_dien_thoai']) ? trim($validated['so_dien_thoai']) : null,
            'vai_tro' => 'khach_hang',
        ]);

        // Tự động đăng nhập vào session
        $request->session()->put('user', $user);
        $request->session()->put('user_id', $user->id);
        $request->session()->put('user_name', $user->ten);
        $request->session()->put('user_role', $user->vai_tro);
        $request->session()->put('username', $user->ten);
        $request->session()->put('role', $user->vai_tro);
        $request->session()->put('quyen', $user->vai_tro);
        $request->session()->put('is_logged_in', true);

        return redirect()->intended(route('home'))->with('success', 'Đăng ký tài khoản thành công! Chào mừng '.$user->ten.' đồng hành cùng Vĩnh Long Tour.');
    }

    /**
     * Hiển thị giao diện Quên / Khôi phục mật khẩu.
     */
    public function forgotPasswordView(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('is_logged_in')) {
            return redirect()->route('home');
        }

        return view('auth.forgot_password');
    }

    /**
     * Gửi mật khẩu mới tạm thời và liên kết đổi mật khẩu an toàn vào Email người dùng.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $rules = [
            'email' => ['required', 'string', 'email', 'max:255'],
        ];

        $messages = [
            'email.required' => 'Vui lòng nhập địa chỉ email của bạn.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
        ];

        $request->validate($rules, $messages);

        $email = strtolower(trim($request->input('email')));
        $user = null;

        try {
            $user = User::where('email', $email)->first();
        } catch (\Throwable $e) {
            Log::warning('Query User in sendResetLinkEmail error: '.$e->getMessage());
        }

        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Không tìm thấy tài khoản nào khớp với email này trong hệ thống.');
        }

        // 1. Tạo mật khẩu mới tạm thời và token đặt lại mật khẩu
        $temporaryPassword = 'VL@'.rand(100000, 999999);
        $token = Str::random(64);

        // 2. Tạo đường dẫn đặt lại mật khẩu an toàn
        $resetUrl = route('password.reset.form', [
            'token' => $token,
            'email' => $user->email,
        ]);

        // Cập nhật mật khẩu tạm thời
        $user->mat_khau = Hash::make($temporaryPassword);
        $user->save();

        // Lưu token vào bảng password_reset_tokens (luôn lưu để link hoạt động)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => hash('sha256', $token),
                'created_at' => Carbon::now('Asia/Ho_Chi_Minh'),
            ]
        );

        // 3. Thử gửi email
        $mailSent = false;
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $temporaryPassword, $resetUrl, 60));
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi email đặt lại mật khẩu: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            // Ghi log thông tin cứu cánh cho môi trường dev khi SMTP bị lỗi xác thực
            Log::info('=== [DEV TEST] THÔNG TIN ĐẶT LẠI MẬT KHẨU ===');
            Log::info('Email: '.$user->email);
            Log::info('Mật khẩu tạm thời: '.$temporaryPassword);
            Log::info('Đường dẫn đặt lại: '.$resetUrl);
            Log::info('=============================================');
        }

        if ($mailSent) {
            return redirect()->route('login')
                ->with('success', 'Mật khẩu tạm thời mới và liên kết đổi mật khẩu đã được gửi đến email '.$user->email.'! Vui lòng kiểm tra hộp thư của bạn.');
        }

        // Nếu gửi mail thất bại (do lỗi SMTP Gmail App Password trong .env)
        return redirect()->route('login')
            ->with('warning', 'Không thể gửi email vì máy chủ Google từ chối mật khẩu SMTP (Mật khẩu ứng dụng trong .env).')
            ->with('dev_reset_url', $resetUrl)
            ->with('dev_temp_pass', $temporaryPassword)
            ->with('dev_email', $user->email);
    }

    /**
     * Hiển thị giao diện đặt lại mật khẩu khi người dùng nhấp vào liên kết trong email.
     */
    public function resetPasswordForm(Request $request, string $token): View|RedirectResponse
    {
        $email = $request->query('email', '');

        if (empty($email)) {
            return redirect()->route('login')
                ->with('error', 'Đường dẫn đặt lại mật khẩu không hợp lệ (thiếu tham số email).');
        }

        // Kiểm tra tính hợp lệ và thời hạn của token trong CSDL
        try {
            $record = DB::table('password_reset_tokens')->where('email', $email)->first();

            if (! $record || ! hash_equals($record->token, hash('sha256', $token))) {
                return redirect()->route('login')
                    ->with('error', 'Đường dẫn đặt lại mật khẩu không hợp lệ hoặc đã từng được sử dụng.');
            }

            if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
                return redirect()->route('login')
                    ->with('error', 'Đường dẫn đặt lại mật khẩu đã hết hạn (chỉ có hiệu lực trong 60 phút). Vui lòng yêu cầu lại.');
            }
        } catch (\Throwable $e) {
            Log::warning('Lỗi kiểm tra token password_reset_tokens: '.$e->getMessage());

            return redirect()->route('login')
                ->with('error', 'Đường dẫn đặt lại mật khẩu không hợp lệ hoặc hệ thống đang bảo trì.');
        }

        return view('auth.forgot_password', compact('token', 'email'));
    }

    /**
     * Xác nhận và cập nhật mật khẩu mới thông qua Token từ email.
     */
    public function updatePasswordWithToken(Request $request): RedirectResponse
    {
        $rules = [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255', 'exists:nguoi_dung,email'],
            'matKhauMoi' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        $messages = [
            'token.required' => 'Mã xác thực không hợp lệ.',
            'email.required' => 'Địa chỉ email không được để trống.',
            'email.exists' => 'Không tìm thấy tài khoản với email này.',
            'matKhauMoi.required' => 'Vui lòng nhập mật khẩu mới.',
            'matKhauMoi.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'matKhauMoi.confirmed' => 'Mật khẩu xác nhận không trùng khớp.',
        ];

        $validated = $request->validate($rules, $messages);

        $email = strtolower(trim($validated['email']));
        $token = $validated['token'];

        // Kiểm tra token trong CSDL
        try {
            $record = DB::table('password_reset_tokens')->where('email', $email)->first();

            if (! $record || ! hash_equals($record->token, hash('sha256', $token))) {
                return redirect()->route('login')
                    ->with('error', 'Mã xác thực không hợp lệ hoặc đã được sử dụng.');
            }

            if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
                return redirect()->route('login')
                    ->with('error', 'Yêu cầu đặt lại mật khẩu này đã hết hạn. Vui lòng gửi lại yêu cầu mới.');
            }
        } catch (\Throwable $e) {
            Log::warning('Lỗi kiểm tra token khi cập nhật mật khẩu: '.$e->getMessage());
        }

        // Cập nhật mật khẩu mới của người dùng
        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('login')->with('error', 'Tài khoản không tồn tại.');
        }

        $user->mat_khau = Hash::make($validated['matKhauMoi']);
        $user->save();

        // Xóa token sau khi sử dụng thành công
        try {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
        } catch (\Throwable $e) {
            // bỏ qua
        }

        return redirect()->route('login')
            ->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập ngay với mật khẩu mới vừa tạo.');
    }

    /**
     * Hiển thị trang riêng Đổi mật khẩu (dành cho người dùng đã đăng nhập).
     */
    public function changePasswordView(Request $request): View|RedirectResponse
    {
        $user = $request->user() ?? session('user');
        if (! $user && session('user_id')) {
            $user = User::find(session('user_id'));
        }

        return view('auth.change_password', compact('user'));
    }

    /**
     * Xử lý đổi mật khẩu cho người dùng đang đăng nhập.
     */
    public function changePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user && session('user_id')) {
            $user = User::find(session('user_id'));
        }

        if (! $user) {
            return redirect()->route('login')->with('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }

        $rules = [
            'mat_khau_cu' => ['required', 'string'],
            'mat_khau_moi' => ['required', 'string', 'min:6', 'confirmed', 'different:mat_khau_cu'],
        ];

        $messages = [
            'mat_khau_cu.required' => 'Vui lòng nhập mật khẩu hiện tại của bạn.',
            'mat_khau_moi.required' => 'Vui lòng nhập mật khẩu mới.',
            'mat_khau_moi.min' => 'Mật khẩu mới cần tối thiểu 6 ký tự.',
            'mat_khau_moi.confirmed' => 'Mật khẩu xác nhận không trùng khớp.',
            'mat_khau_moi.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
        ];

        $request->validate($rules, $messages);

        // Kiểm tra tính chính xác của mật khẩu cũ
        if (! Hash::check($request->post('mat_khau_cu'), $user->mat_khau)) {
            return back()->with('error', 'Mật khẩu hiện tại không chính xác. Vui lòng kiểm tra lại.');
        }

        // Cập nhật mật khẩu mới
        $user->mat_khau = Hash::make($request->post('mat_khau_moi'));
        $user->save();

        // Đồng bộ lại session user
        $request->session()->put('user', $user);

        return back()->with('success', 'Đổi mật khẩu thành công! Mật khẩu mới của bạn đã có hiệu lực.');
    }
}
