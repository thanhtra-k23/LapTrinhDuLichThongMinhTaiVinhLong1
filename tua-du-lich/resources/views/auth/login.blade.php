@extends('layouts.auth')

@section('title', 'Đăng nhập & Trải nghiệm | Vĩnh Long Tour')

@section('content')
    <div class="login-card" id="loginCard">

        <div class="card-sheen" id="cardSheen"></div>
        <div class="card-inner">
            <!-- Header -->
            <div class="card-header">
                <span class="travel-tag-pill">
                    <i class="fas fa-sparkles"></i> Khám phá sông nước Cửu Long
                </span>
                <h1 class="card-title" id="cardTitle">Chào mừng bạn trở lại</h1>
                <p class="card-subtitle" id="cardSubtitle">
                    Đăng nhập để lưu lịch trình thông minh và nhận ưu đãi tour độc quyền
                </p>
            </div>

            <!-- Segmented Control: Tab Đăng nhập / Đăng ký -->
            <div class="auth-tabs" id="authTabs">
                <div class="auth-tab-slider" id="tabSlider"></div>
                <a href="{{ route('login') }}" class="auth-tab-btn active" id="tabLoginBtn">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="auth-tab-btn" id="tabRegisterBtn">
                    Đăng ký
                </a>
            </div>

            <!-- Thông báo kèm liên kết đặt lại mật khẩu (dev mode) -->
            @if (session('warning') && session('dev_reset_url'))
                <div class="auth-alert auth-alert-warning" style="display: block;">
                    <div
                        style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-weight: 700;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                    <div
                        style="font-size: 12px; margin: 6px 0; color: #f1f5f9; background: rgba(0,0,0,0.25); padding: 6px 10px; border-radius: 8px;">
                        Mật khẩu tạm: <code
                            style="color: #4efbc0; font-weight: 700; font-size: 13px;">{{ session('dev_temp_pass') }}</code>
                    </div>
                    <div style="margin-top: 8px;">
                        <a href="{{ session('dev_reset_url') }}" class="btn-submit"
                            style="padding: 7px 12px; font-size: 12px; text-decoration: none; display: inline-flex; width: auto;">
                            <span>Mở link đặt lại mật khẩu</span>
                            <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form action="{{ route('login') }}" method="POST" id="loginForm" onsubmit="handleLoginSubmit(event)">
                @csrf
                <input type="hidden" name="form_type" value="login">

                <!-- Input: Tên đăng nhập / Email -->
                <div class="form-group">
                    <label for="login_username" class="form-label">
                        <i class="far fa-user"></i> Tài khoản, Email hoặc Số điện thoại
                    </label>
                    <div class="input-box">
                        <i class="fas fa-envelope input-icon-lead"></i>
                        <input type="text" id="login_username" name="tenDangNhap" required
                            value="{{ old('form_type') !== 'register' ? old('tenDangNhap') : '' }}"
                            placeholder="name@example.com / username" class="form-input" autocomplete="username">
                    </div>
                    @if (old('form_type') !== 'register')
                        @error('tenDangNhap')
                            <small class="form-error-msg">{{ $message }}</small>
                        @enderror
                    @endif
                </div>

                <!-- Input: Mật khẩu -->
                <div class="form-group">
                    <label for="login_password" class="form-label">
                        <i class="fas fa-lock"></i> Mật khẩu
                    </label>
                    <div class="input-box">
                        <i class="fas fa-key input-icon-lead"></i>
                        <input type="password" id="login_password" name="matKhau" required placeholder="••••••••••••"
                            class="form-input has-password-toggle" autocomplete="current-password">

                        <button type="button" class="toggle-password-btn" data-target="login_password"
                            title="Hiển thị hoặc ẩn mật khẩu">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                    @if (old('form_type') !== 'register')
                        @error('matKhau')
                            <small class="form-error-msg">{{ $message }}</small>
                        @enderror
                    @endif
                </div>

                <!-- Auxiliary Controls: Remember Me & Forgot Password -->
                <div class="auxiliary-row" id="auxiliaryRow">
                    <label class="remember-checkbox-label" for="rememberMe">
                        <input type="checkbox" name="remember" class="native-checkbox" id="rememberMe">
                        <span class="custom-checkbox">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>Ghi nhớ đăng nhập</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="forgot-password-link"
                        onclick="event.preventDefault(); openForgotPasswordModal();">
                        Quên mật khẩu?
                    </a>
                </div>

                <!-- Primary Submit Button -->
                <button type="submit" class="btn-submit" id="btnLoginSubmit" data-loading-text="Đang đăng nhập...">
                    <span id="btnLoginSubmitText">Đăng nhập ngay</span>
                    <i class="fas fa-arrow-right btn-submit-icon"></i>
                </button>
            </form>

            <!-- SSO Section -->
            <div class="sso-divider-wrap">
                <div class="sso-divider-line"></div>
                <span class="sso-divider-text">Hoặc tiếp tục bằng</span>
                <div class="sso-divider-line"></div>
            </div>

            <div class="sso-grid">
                <!-- Google SSO -->
                <a href="{{ route('google.login') }}" class="sso-btn sso-btn-google" onclick="handleSSO('Google')">
                    <svg class="google-icon-svg" viewBox="0 0 24 24">
                        <path fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05"
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                        <path fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span id="ssoButtonText">Đăng nhập bằng Google</span>
                </a>
            </div>

            <!-- Footer Switch -->
            <div class="card-footer">
                <span id="cardFooterPrompt">Bạn chưa có tài khoản?</span>
                <a href="{{ route('register') }}" class="switch-auth-link" id="switchAuthLink">
                    Đăng ký tài khoản
                </a>
            </div>
        </div>
    </div>

    <!-- Trust & Security Badge -->
    <div class="security-note">
        <i class="fas fa-shield-halved"></i>
        <span>Trải nghiệm du lịch thông minh, lịch trình tối ưu & bảo mật tuyệt đối</span>
    </div>
@endsection

@section('scripts')
    <script>
        @if (!empty($openForgotModal) || ($errors->has('email') && old('matKhauMoi')) || $errors->has('matKhauMoi'))
            document.addEventListener('DOMContentLoaded', () => {
                openForgotPasswordModal();
            });
        @endif
    </script>
@endsection
