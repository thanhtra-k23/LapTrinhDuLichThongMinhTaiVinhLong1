@extends('layouts.app')

@section('tieude', 'Đổi Mật Khẩu - Vĩnh Long Tour')

@section('content')
    <div class="min-h-[80vh] bg-gradient-to-b from-green-50/40 via-white to-gray-50/60 py-10 sm:py-14">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-green-700 transition flex items-center gap-1.5">
                    <i class="fas fa-home text-xs"></i>
                    <span>Trang chủ</span>
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-medium">Tài khoản</span>
                <span class="text-gray-300">/</span>
                <span class="text-green-700 font-semibold">Đổi mật khẩu</span>
            </nav>

            <!-- Main Change Password Card -->
            <div class="bg-white rounded-3xl shadow-xl shadow-green-950/5 border border-green-100/80 overflow-hidden">
                <!-- Header Banner -->
                <div class="bg-gradient-to-r from-green-700 via-emerald-600 to-teal-600 px-6 sm:px-8 py-6 text-white relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 w-36 h-36 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-xl shadow-inner border border-white/30">
                            <i class="fas fa-key"></i>
                        </div>
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold tracking-tight">Thay Đổi Mật Khẩu</h1>
                            <p class="text-green-100 text-xs sm:text-sm mt-0.5">
                                Bảo vệ an toàn tài khoản của bạn tại Vĩnh Long Tour
                            </p>
                        </div>
                    </div>
                </div>

                <!-- User Quick Info Header -->
                @php
                    $userObj = $user ?? session('user');
                    $name = $userObj ? ($userObj->ten ?? 'Người dùng') : 'Người dùng';
                    $email = $userObj ? ($userObj->email ?? '') : '';
                    $role = $userObj ? ($userObj->vai_tro ?? 'khach_hang') : 'khach_hang';
                    $avatar = $userObj ? ($userObj->anh_dai_dien ?? null) : null;
                    $firstLetter = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
                @endphp
                <div class="px-6 sm:px-8 py-4 bg-green-50/50 border-b border-green-100/60 flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                        @if(!empty($avatar))
                            <img src="{{ asset($avatar) }}" alt="{{ $name }}" class="w-10 h-10 rounded-full object-cover border-2 border-green-600">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-bold flex items-center justify-center text-sm shadow-inner">
                                {{ $firstLetter }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-bold text-gray-800 leading-snug">{{ $name }}</p>
                            <p class="text-xs text-gray-500">{{ $email }}</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $role === 'admin' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-green-100 text-green-800 border border-green-200' }}">
                        <i class="fas fa-shield-alt mr-1"></i>{{ $role === 'admin' ? 'Quản trị viên' : 'Thành viên' }}
                    </span>
                </div>

                <!-- Form Content -->
                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm">
                            <div class="flex items-center gap-2 font-bold mb-1.5 text-red-700">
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

                    <form method="POST" action="{{ route('password.change.submit') }}" id="formChangePassword" class="space-y-5">
                        @csrf

                        <!-- Current Password -->
                        <div>
                            <label for="mat_khau_cu" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Mật khẩu hiện tại <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <input type="password" name="mat_khau_cu" id="mat_khau_cu" required
                                    placeholder="Nhập mật khẩu bạn đang sử dụng"
                                    class="block w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 focus:border-green-600 focus:ring focus:ring-green-600/20 text-sm transition">
                                <button type="button" onclick="togglePassField('mat_khau_cu', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition cursor-pointer"
                                    title="Ẩn/Hiện mật khẩu">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="mat_khau_moi" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Mật khẩu mới <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <input type="password" name="mat_khau_moi" id="mat_khau_moi" required minlength="6"
                                    placeholder="Tối thiểu 6 ký tự bảo mật"
                                    oninput="checkPasswordStrength(this.value)"
                                    class="block w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 focus:border-green-600 focus:ring focus:ring-green-600/20 text-sm transition">
                                <button type="button" onclick="togglePassField('mat_khau_moi', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition cursor-pointer"
                                    title="Ẩn/Hiện mật khẩu">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="mt-2" id="strengthContainer" style="display: none;">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="text-gray-500 font-medium">Độ mạnh mật khẩu:</span>
                                    <span id="strengthText" class="font-bold text-gray-700">Yếu</span>
                                </div>
                                <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                    <div id="strengthBar" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="mat_khau_moi_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nhập lại mật khẩu mới <span class="text-red-500">*</span>
                            </label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <input type="password" name="mat_khau_moi_confirmation" id="mat_khau_moi_confirmation" required minlength="6"
                                    placeholder="Xác nhận chính xác mật khẩu mới"
                                    oninput="checkPasswordMatch()"
                                    class="block w-full pl-10 pr-12 py-3 rounded-xl border border-gray-300 focus:border-green-600 focus:ring focus:ring-green-600/20 text-sm transition">
                                <button type="button" onclick="togglePassField('mat_khau_moi_confirmation', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition cursor-pointer"
                                    title="Ẩn/Hiện mật khẩu">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                            <p id="matchText" class="text-xs mt-1.5 hidden"></p>
                        </div>

                        <!-- Security Tips Note -->
                        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/70 text-amber-900 text-xs sm:text-sm space-y-1">
                            <p class="font-bold flex items-center gap-1.5 text-amber-800">
                                <i class="fas fa-shield-virus text-base"></i> Mẹo bảo mật mật khẩu an toàn:
                            </p>
                            <p class="text-amber-800/90 leading-relaxed">
                                • Sử dụng từ 6 ký tự trở lên, kết hợp chữ in hoa, chữ thường và chữ số.<br>
                                • Không chia sẻ mật khẩu của bạn với bất kỳ ai để đảm bảo an toàn chuyến đi và vé đã đặt.
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                            <a href="{{ route('home') }}"
                                class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-semibold transition">
                                Hủy bỏ
                            </a>
                            <button type="submit" data-loading-text="Đang cập nhật..."
                                class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-sm font-bold shadow-md shadow-green-600/20 hover:shadow-lg hover:shadow-green-600/30 transition transform hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2 cursor-pointer">
                                <i class="fas fa-check"></i>
                                <span>Cập nhật mật khẩu</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassField(inputId, btn) {
            const input = document.getElementById(inputId);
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

        function checkPasswordStrength(password) {
            const container = document.getElementById('strengthContainer');
            const bar = document.getElementById('strengthBar');
            const text = document.getElementById('strengthText');

            if (!password) {
                container.style.display = 'none';
                return;
            }
            container.style.display = 'block';

            let score = 0;
            if (password.length >= 6) score += 25;
            if (password.length >= 8) score += 25;
            if (/[0-9]/.test(password)) score += 25;
            if (/[A-Z]/.test(password) || /[^A-Za-z0-9]/.test(password)) score += 25;

            bar.style.width = score + '%';

            if (score <= 25) {
                bar.className = 'h-full bg-red-500 transition-all duration-300';
                text.textContent = 'Rất yếu (tối thiểu 6 ký tự)';
                text.className = 'font-bold text-red-600';
            } else if (score <= 50) {
                bar.className = 'h-full bg-amber-500 transition-all duration-300';
                text.textContent = 'Trung bình';
                text.className = 'font-bold text-amber-600';
            } else if (score <= 75) {
                bar.className = 'h-full bg-blue-500 transition-all duration-300';
                text.textContent = 'Khá mạnh';
                text.className = 'font-bold text-blue-600';
            } else {
                bar.className = 'h-full bg-emerald-500 transition-all duration-300';
                text.textContent = 'Rất an toàn';
                text.className = 'font-bold text-emerald-600';
            }
        }

        function checkPasswordMatch() {
            const pass = document.getElementById('mat_khau_moi')?.value || '';
            const confirm = document.getElementById('mat_khau_moi_confirmation')?.value || '';
            const matchText = document.getElementById('matchText');

            if (!confirm) {
                matchText.classList.add('hidden');
                return;
            }

            matchText.classList.remove('hidden');
            if (pass === confirm) {
                matchText.textContent = '✓ Mật khẩu mới trùng khớp';
                matchText.className = 'text-xs mt-1.5 text-emerald-600 font-semibold';
            } else {
                matchText.textContent = '✕ Mật khẩu xác nhận chưa trùng khớp';
                matchText.className = 'text-xs mt-1.5 text-red-500 font-semibold';
            }
        }
    </script>
@endsection
