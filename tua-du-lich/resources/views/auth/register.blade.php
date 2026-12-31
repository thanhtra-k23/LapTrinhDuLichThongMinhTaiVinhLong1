@extends('layouts.auth')

@section('title', 'Đăng ký tài khoản & Trải nghiệm | Vĩnh Long Tour')

@section('wrapper_class', 'register-mode-active')

@section('content')
    <div class="login-card register-mode-active" id="loginCard">
        <div class="card-sheen" id="cardSheen"></div>

        <div class="card-inner">
            <!-- Header -->
            <div class="card-header">
                <span class="travel-tag-pill">
                    <i class="fas fa-sparkles"></i> Khám phá sông nước Cửu Long
                </span>
                <h1 class="card-title" id="cardTitle">Tạo tài khoản mới</h1>
                <p class="card-subtitle" id="cardSubtitle">
                    Khởi hành chuyến phiêu lưu sông nước cùng hàng ngàn du khách
                </p>
            </div>

            <!-- Segmented Control: Tab Đăng nhập / Đăng ký -->
            <div class="auth-tabs register-mode" id="authTabs">
                <div class="auth-tab-slider" id="tabSlider"></div>
                <a href="{{ route('login') }}" class="auth-tab-btn" id="tabLoginBtn">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="auth-tab-btn active" id="tabRegisterBtn">
                    Đăng ký
                </a>
            </div>

            <!-- REGISTER FORM -->
            <form action="{{ route('register') }}" method="POST" id="registerForm" onsubmit="handleRegisterSubmit(event)">
                @csrf
                <input type="hidden" name="form_type" value="register">

                <!-- Field: Họ và tên -->
                <div class="form-group">
                    <label for="reg_ten" class="form-label">
                        <i class="far fa-id-badge"></i> Họ và tên <span style="color: #ff5b79;">*</span>
                    </label>
                    <div class="input-box">
                        <i class="fas fa-user-tag input-icon-lead"></i>
                        <input type="text" id="reg_ten" name="ten" required value="{{ old('ten') }}"
                            placeholder="Ví dụ: Nguyễn Văn An" class="form-input" autocomplete="name">
                    </div>
                    @error('ten')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Field: Email -->
                <div class="form-group">
                    <label for="reg_email" class="form-label">
                        <i class="far fa-envelope"></i> Địa chỉ Email <span style="color: #ff5b79;">*</span>
                    </label>
                    <div class="input-box">
                        <i class="fas fa-envelope input-icon-lead"></i>
                        <input type="email" id="reg_email" name="email" required value="{{ old('email') }}"
                            placeholder="tenban@example.com" class="form-input" autocomplete="email">
                    </div>
                    @error('email')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Field: Số điện thoại -->
                <div class="form-group">
                    <label for="reg_phone" class="form-label">
                        <i class="fas fa-phone-alt"></i> Số điện thoại di động
                    </label>
                    <div class="input-box">
                        <i class="fas fa-phone input-icon-lead"></i>
                        <input type="tel" id="reg_phone" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
                            placeholder="0912 345 678 (dùng liên hệ đặt tour)" class="form-input" autocomplete="tel">
                    </div>
                    @error('so_dien_thoai')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Field: Mật khẩu -->
                <div class="form-group">
                    <label for="reg_password" class="form-label">
                        <i class="fas fa-lock"></i> Mật khẩu <span style="color: #ff5b79;">*</span>
                    </label>
                    <div class="input-box">
                        <i class="fas fa-key input-icon-lead"></i>
                        <input type="password" id="reg_password" name="mat_khau" required placeholder="Tối thiểu 6 ký tự"
                            class="form-input has-password-toggle" autocomplete="new-password"
                            oninput="checkPasswordStrength(this.value)">

                        <button type="button" class="toggle-password-btn" data-target="reg_password"
                            title="Hiển thị hoặc ẩn mật khẩu">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                    @error('mat_khau')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror

                    <!-- Live Password Strength Meter -->
                    <div class="password-strength-wrap" style="display: block; margin-top: 8px;">
                        <div class="strength-bar">
                            <div class="strength-fill" id="regStrengthFill"></div>
                        </div>
                        <span class="strength-text" id="regStrengthText">Độ mạnh mật khẩu: Chưa nhập</span>
                    </div>
                </div>

                <!-- Field: Xác nhận mật khẩu -->
                <div class="form-group">
                    <label for="reg_password_confirmation" class="form-label">
                        <i class="fas fa-shield-alt"></i> Xác nhận mật khẩu <span style="color: #ff5b79;">*</span>
                    </label>
                    <div class="input-box">
                        <i class="fas fa-check-double input-icon-lead"></i>
                        <input type="password" id="reg_password_confirmation" name="mat_khau_confirmation" required
                            placeholder="Nhập lại mật khẩu" class="form-input has-password-toggle"
                            autocomplete="new-password">

                        <button type="button" class="toggle-password-btn" data-target="reg_password_confirmation"
                            title="Hiển thị hoặc ẩn mật khẩu">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                    @error('mat_khau_confirmation')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Terms & Agreement Checkbox -->
                <div class="form-group" style="margin-bottom: 22px;">
                    <label class="remember-checkbox-label" for="reg_terms" style="align-items: flex-start;">
                        <input type="checkbox" name="terms" value="1" class="native-checkbox" id="reg_terms"
                            required {{ old('terms') ? 'checked' : '' }}>
                        <span class="custom-checkbox" style="margin-top: 2px;">
                            <i class="fas fa-check"></i>
                        </span>
                        <span style="font-size: 13px; line-height: 1.45; color: #cbd5e1;">
                            Tôi đồng ý với <a href="javascript:void(0)" onclick="openTermsModal()"
                                style="color: #4efbc0; text-decoration: underline; font-weight: 600;">Điều khoản dịch
                                vụ</a> và <a href="javascript:void(0)" onclick="openPrivacyModal()"
                                style="color: #4efbc0; text-decoration: underline; font-weight: 600;">Chính sách bảo
                                mật</a> của Vĩnh Long Tour
                        </span>
                    </label>
                    @error('terms')
                        <small class="form-error-msg">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Primary Submit Button -->
                <button type="submit" class="btn-submit" id="btnRegisterSubmit" data-loading-text="Đang đăng ký...">
                    <span id="btnRegisterSubmitText">Đăng ký tài khoản</span>
                    <i class="fas fa-user-plus btn-submit-icon"></i>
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
                    <span id="ssoButtonText">Đăng ký nhanh bằng Google</span>
                </a>
            </div>

            <!-- Footer Switch -->
            <div class="card-footer">
                <span id="cardFooterPrompt">Đã có tài khoản?</span>
                <a href="{{ route('login') }}" class="switch-auth-link" id="switchAuthLink">
                    Đăng nhập ngay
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
