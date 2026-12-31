@extends('layouts.app')

@section('tieude', 'Đặt Lại Mật Khẩu Mới - Vĩnh Long Tour')

@section('content')
    <div class="min-h-[80vh] bg-gradient-to-b from-green-50/40 via-white to-gray-50/60 py-10 sm:py-14">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-green-700 transition flex items-center gap-1.5">
                    <i class="fas fa-home text-xs"></i>
                    <span>Trang chủ</span>
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('login') }}" class="hover:text-green-700 transition">Đăng nhập</a>
                <span class="text-gray-300">/</span>
                <span class="text-green-700 font-semibold">Đặt lại mật khẩu mới</span>
            </nav>

            <!-- Reset Password Card -->
            <div class="bg-white rounded-3xl shadow-xl shadow-green-950/5 border border-green-100/80 overflow-hidden">
                <!-- Header Banner -->
                <div class="bg-gradient-to-r from-green-700 via-emerald-600 to-teal-600 px-6 sm:px-8 py-6 text-white relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 w-36 h-36 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-xl shadow-inner border border-white/30">
                            <i class="fas fa-key"></i>
                        </div>
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Đặt Lại Mật Khẩu</h1>
                            <p class="text-green-100 text-xs sm:text-sm mt-0.5">
                                Tạo mật khẩu mới an toàn cho tài khoản của bạn
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Account Badge -->
                <div class="px-6 sm:px-8 py-3.5 bg-green-50/50 border-b border-green-100/60 flex items-center justify-between">
                    <span class="text-xs text-gray-600 font-medium">Tài khoản xác nhận:</span>
                    <span class="text-xs font-bold text-green-800 bg-green-100/80 px-2.5 py-1 rounded-full border border-green-200">
                        <i class="far fa-envelope mr-1"></i>{{ $email }}
                    </span>
                </div>

                <!-- Form Content -->
                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm">
                            <div class="flex items-center gap-2 font-bold mb-1 text-red-700">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Vui lòng kiểm tra lại thông tin:</span>
                            </div>
                            <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm pl-1">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update.token') }}" class="space-y-5">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <!-- New Password -->
                        <div>
                            <label for="matKhauMoi" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Mật khẩu mới <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <input type="password" name="matKhauMoi" id="matKhauMoi" required minlength="6"
                                    placeholder="Tối thiểu 6 ký tự"
                                    oninput="checkNewPassStrength(this.value)"
                                    class="block w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 focus:border-green-600 focus:ring focus:ring-green-600/20 text-sm transition">
                                <button type="button" onclick="togglePassInput('matKhauMoi', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition cursor-pointer"
                                    title="Ẩn/Hiện mật khẩu">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>

                            <!-- Strength Indicator -->
                            <div class="mt-2" id="strengthBox" style="display: none;">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="text-gray-500 font-medium">Độ mạnh mật khẩu:</span>
                                    <span id="strengthLabel" class="font-bold text-gray-700">Yếu</span>
                                </div>
                                <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                    <div id="strengthProgress" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="matKhauMoi_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nhập lại mật khẩu mới <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <input type="password" name="matKhauMoi_confirmation" id="matKhauMoi_confirmation" required minlength="6"
                                    placeholder="Xác nhận chính xác mật khẩu mới"
                                    oninput="checkNewPassMatch()"
                                    class="block w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 focus:border-green-600 focus:ring focus:ring-green-600/20 text-sm transition">
                                <button type="button" onclick="togglePassInput('matKhauMoi_confirmation', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition cursor-pointer"
                                    title="Ẩn/Hiện mật khẩu">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                            <p id="matchFeedback" class="text-xs mt-1.5 hidden"></p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold transition">
                                Quay lại đăng nhập
                            </a>
                            <button type="submit" data-loading-text="Đang cập nhật..."
                                class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-sm font-bold shadow-md shadow-green-600/20 hover:shadow-lg hover:shadow-green-600/30 transition transform hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2 cursor-pointer">
                                <i class="fas fa-check"></i>
                                <span>Cập nhật mật khẩu mới</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassInput(id, btn) {
            const input = document.getElementById(id);
            if (!input) return;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'far fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'far fa-eye';
            }
        }

        function checkNewPassStrength(password) {
            const box = document.getElementById('strengthBox');
            const bar = document.getElementById('strengthProgress');
            const label = document.getElementById('strengthLabel');

            if (!password) {
                box.style.display = 'none';
                return;
            }
            box.style.display = 'block';

            let score = 0;
            if (password.length >= 6) score += 25;
            if (password.length >= 8) score += 25;
            if (/[0-9]/.test(password)) score += 25;
            if (/[A-Z]/.test(password) || /[^A-Za-z0-9]/.test(password)) score += 25;

            bar.style.width = score + '%';

            if (score <= 25) {
                bar.className = 'h-full bg-red-500 transition-all duration-300';
                label.textContent = 'Rất yếu (tối thiểu 6 ký tự)';
                label.className = 'font-bold text-red-600';
            } else if (score <= 50) {
                bar.className = 'h-full bg-amber-500 transition-all duration-300';
                label.textContent = 'Trung bình';
                label.className = 'font-bold text-amber-600';
            } else if (score <= 75) {
                bar.className = 'h-full bg-blue-500 transition-all duration-300';
                label.textContent = 'Khá mạnh';
                label.className = 'font-bold text-blue-600';
            } else {
                bar.className = 'h-full bg-emerald-500 transition-all duration-300';
                label.textContent = 'Rất an toàn';
                label.className = 'font-bold text-emerald-600';
            }
        }

        function checkNewPassMatch() {
            const pass = document.getElementById('matKhauMoi')?.value || '';
            const confirm = document.getElementById('matKhauMoi_confirmation')?.value || '';
            const feedback = document.getElementById('matchFeedback');

            if (!confirm) {
                feedback.classList.add('hidden');
                return;
            }

            feedback.classList.remove('hidden');
            if (pass === confirm) {
                feedback.textContent = '✓ Mật khẩu mới trùng khớp';
                feedback.className = 'text-xs mt-1.5 text-emerald-600 font-semibold';
            } else {
                feedback.textContent = '✕ Mật khẩu xác nhận chưa trùng khớp';
                feedback.className = 'text-xs mt-1.5 text-red-500 font-semibold';
            }
        }
    </script>
@endsection
