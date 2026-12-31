@php
    $isResetMode = !empty($token) && !empty($email);
@endphp

@extends('layouts.auth')

@section('title',
    $isResetMode
    ? 'Đặt lại mật khẩu mới | Vĩnh Long Tour'
    : 'Quên mật khẩu & Khôi phục tài khoản |
    Vĩnh Long Tour')

@section('content')
    <div class="login-card" id="loginCard">
        <div class="card-sheen" id="cardSheen"></div>

        <div class="card-inner">
            <!-- Header -->
            <div class="card-header">
                <span class="travel-tag-pill">
                    <i class="fas fa-key"></i> {{ $isResetMode ? 'Khôi phục tài khoản' : 'Hỗ trợ đăng nhập' }}
                </span>
                <h1 class="card-title" id="cardTitle">
                    {{ $isResetMode ? 'Đặt lại mật khẩu mới' : 'Quên mật khẩu' }}
                </h1>
                <p class="card-subtitle" id="cardSubtitle">
                    {{ $isResetMode ? 'Thiết lập mật khẩu mới an toàn cho tài khoản của bạn' : 'Nhập địa chỉ Email để nhận mật khẩu tạm thời và liên kết đổi mật khẩu an toàn' }}
                </p>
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

            @if ($isResetMode)
                <!-- FORM ĐẶT LẠI MẬT KHẨU MỚI (TỪ LINK XÁC NHẬN EMAIL) -->
                <form action="{{ route('password.update.token') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">

                    <!-- Email hiển thị -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="far fa-envelope"></i> Email tài khoản xác nhận
                        </label>
                        <div class="input-box">
                            <i class="fas fa-at input-icon-lead"></i>
                            <input type="email" value="{{ $email }}" disabled class="form-input"
                                style="opacity: 0.85; background: rgba(255,255,255,0.06);">
                        </div>
                    </div>

                    <!-- Mật khẩu mới -->
                    <div class="form-group">
                        <label for="new_password" class="form-label">
                            <i class="fas fa-lock"></i> Mật khẩu mới <span style="color: #ff5b79;">*</span>
                        </label>
                        <div class="input-box">
                            <i class="fas fa-key input-icon-lead"></i>
                            <input type="password" id="new_password" name="matKhauMoi" required minlength="6"
                                placeholder="Tối thiểu 6 ký tự" class="form-input has-password-toggle"
                                autocomplete="new-password">

                            <button type="button" class="toggle-password-btn" data-target="new_password"
                                title="Hiển thị hoặc ẩn mật khẩu">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('matKhauMoi')
                            <small class="form-error-msg">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Xác nhận mật khẩu mới -->
                    <div class="form-group">
                        <label for="new_password_confirmation" class="form-label">
                            <i class="fas fa-shield-alt"></i> Xác nhận mật khẩu mới <span style="color: #ff5b79;">*</span>
                        </label>
                        <div class="input-box">
                            <i class="fas fa-check-double input-icon-lead"></i>
                            <input type="password" id="new_password_confirmation" name="matKhauMoi_confirmation" required
                                minlength="6" placeholder="Nhập lại mật khẩu mới" class="form-input has-password-toggle"
                                autocomplete="new-password">

                            <button type="button" class="toggle-password-btn" data-target="new_password_confirmation"
                                title="Hiển thị hoặc ẩn mật khẩu">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('matKhauMoi_confirmation')
                            <small class="form-error-msg">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Nút xác nhận -->
                    <button type="submit" class="btn-submit" style="margin-top: 24px;" data-loading-text="Đang cập nhật...">
                        <span>Cập nhật mật khẩu mới</span>
                        <i class="fas fa-arrow-right btn-submit-icon"></i>
                    </button>
                </form>
            @else
                <!-- FORM YÊU CẦU CẤP LẠI MẬT KHẨU QUA EMAIL -->
                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="forgot_email" class="form-label">
                            <i class="far fa-envelope"></i> Địa chỉ Email của bạn <span style="color: #ff5b79;">*</span>
                        </label>
                        <div class="input-box">
                            <i class="fas fa-at input-icon-lead"></i>
                            <input type="email" id="forgot_email" name="email" required value="{{ old('email') }}"
                                placeholder="nhapemail@example.com" class="form-input" autocomplete="email">
                        </div>
                        @error('email')
                            <small class="form-error-msg">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" style="margin-top: 24px;" data-loading-text="Đang gửi yêu cầu...">
                        <span>Gửi mật khẩu tạm & Liên kết</span>
                        <i class="fas fa-paper-plane btn-submit-icon"></i>
                    </button>
                </form>
            @endif

            <!-- Footer Quay lại Đăng nhập -->
            <div class="card-footer" style="justify-content: center;">
                <a href="{{ route('login') }}" class="switch-auth-link"
                    style="display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-arrow-left"></i>
                    <span>Quay lại đăng nhập</span>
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
