<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vĩnh Long Tour - Du lịch thông minh</title>
    <!-- Tailwind CSS -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary: #15803d;
            --color-on-primary: #ffffff;
            --color-secondary: #6b7280;
            --color-on-surface: #111827;
            --color-on-surface-variant: #4b5563;
            --color-surface-container-low: #f9fafb;
            --color-surface-container-lowest: #ffffff;
            --color-outline-variant: #e5e7eb;
            --color-surface-variant: #e5e7eb;

            --spacing-margin-sm: 1rem;
            --spacing-margin-md: 1.5rem;
            --spacing-margin-lg: 2rem;
            --spacing-space-xs: 0.5rem;
            --spacing-space-sm: 1rem;
            --spacing-space-md: 1.5rem;
            --spacing-space-lg: 2rem;

            --font-size-headline-lg: 2.25rem;
            --font-size-headline-md: 1.875rem;
            --font-size-title-lg: 1.25rem;
            --font-size-title-md: 1.125rem;
            --font-size-body-lg: 1rem;
            --font-size-body-md: 0.875rem;
            --font-size-label-lg: 0.875rem;
            --font-size-label-md: 0.75rem;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-1 md:gap-0">
                    <!-- Mobile menu button (Moved to left) -->
                    <div class="md:hidden flex items-center -ml-2 mr-1">
                        <button id="desktop-mobile-menu-btn"
                            class="text-gray-500 hover:text-gray-900 focus:outline-none p-2">
                            <i class="fas fa-bars" style="font-size: 28px;"></i>
                        </button>
                    </div>
                    <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-2">
                        <i class="fas fa-leaf text-green-600 text-2xl"></i>
                        <span class="font-bold text-xl text-gray-900 tracking-tight">Vĩnh Long<span
                                class="text-green-600">Tour</span></span>
                    </a>
                    <div class="hidden md:ml-10 md:flex md:space-x-8">
                        <a href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') || request()->is('/') ? 'border-green-600 text-green-700 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm transition-colors">
                            Trang chủ
                        </a>
                        <a href="{{ route('planner') }}"
                            class="{{ request()->routeIs('planner*') || request()->is('ai-planner*') ? 'border-green-600 text-green-700 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium' }} inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 text-sm transition-colors">
                            <i class="fas fa-route text-green-600 text-xs"></i>
                            <span>Lập lịch trình</span>
                        </a>
                        <a href="{{ route('destinations') }}"
                            class="{{ request()->routeIs('destinations*') || request()->routeIs('destination*') || request()->is('destinations*') ? 'border-green-600 text-green-700 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm transition-colors">
                            Điểm đến
                        </a>
                        <a href="{{ route('tours') }}"
                            class="{{ request()->routeIs('tours*') || request()->routeIs('tour*') || request()->is('tours*') ? 'border-green-600 text-green-700 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm transition-colors">
                            Tour trọn gói
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php
                        $isAuth = session()->has('user') || session('is_logged_in');
                        $authUser = session('user');
                        $authName = session('user_name', is_object($authUser) ? $authUser->ten : 'Người dùng');
                        $authEmail = is_object($authUser) ? $authUser->email ?? '' : '';
                        $authRole = session('user_role', is_object($authUser) ? $authUser->vai_tro : 'user');
                        $authAvatar = is_object($authUser) ? $authUser->anh_dai_dien ?? null : null;
                        $firstChar = mb_strtoupper(mb_substr($authName ?: 'U', 0, 1, 'UTF-8'), 'UTF-8');
                    @endphp

                    @if ($isAuth)
                        <!-- Desktop User Dropdown -->
                        <div class="hidden md:block relative" id="desktop-user-dropdown-container">
                            <button id="desktop-user-dropdown-btn" type="button"
                                class="flex items-center gap-2.5 px-3 py-1.5 rounded-full border border-gray-200 hover:border-green-500 bg-white hover:bg-gray-50 text-gray-700 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500/20 cursor-pointer">
                                @if (!empty($authAvatar))
                                    <img src="{{ asset($authAvatar) }}" alt="{{ $authName }}"
                                        class="w-8 h-8 rounded-full object-cover border border-green-600">
                                @else
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-semibold flex items-center justify-center text-sm shadow-inner">
                                        {{ $firstChar }}
                                    </div>
                                @endif
                                <div class="flex flex-col text-left">
                                    <span
                                        class="text-xs font-semibold text-gray-800 max-w-[130px] truncate leading-tight">{{ $authName }}</span>
                                    <span class="text-[10px] text-green-700 font-medium">
                                        {{ $authRole === 'admin' ? 'Quản trị viên' : 'Thành viên' }}
                                    </span>
                                </div>
                                <i class="fas fa-chevron-down text-[10px] text-gray-400 ml-1 transition-transform duration-200"
                                    id="desktop-user-chevron"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="desktop-user-dropdown-menu"
                                class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/70 rounded-t-xl -mt-2 mb-1">
                                    <div class="flex items-center gap-3">
                                        @if (!empty($authAvatar))
                                            <img src="{{ asset($authAvatar) }}" alt="{{ $authName }}"
                                                class="w-10 h-10 rounded-full object-cover border border-green-600">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-bold flex items-center justify-center text-base shadow-sm">
                                                {{ $firstChar }}
                                            </div>
                                        @endif
                                        <div class="overflow-hidden">
                                            <p class="text-sm font-bold text-gray-900 truncate">{{ $authName }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $authEmail }}</p>
                                            <span
                                                class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $authRole === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $authRole === 'admin' ? 'Quản trị viên' : 'Thành viên' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="py-1">
                                    @if (in_array($authRole, ['admin', 'nhan_vien']))
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-3 px-4 py-2 text-sm font-semibold text-sky-700 bg-sky-50/70 hover:bg-sky-100 transition">
                                            <i class="fas fa-chart-pie w-4 text-center text-sky-600"></i>
                                            <span>Quản trị hệ thống (Admin)</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('ticket') }}"
                                        class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                                        <i class="fas fa-ticket-alt w-4 text-center text-green-600"></i>
                                        <span>Vé & Tour đã đặt</span>
                                    </a>
                                    <a href="{{ route('trip') }}"
                                        class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                                        <i class="fas fa-compass w-4 text-center text-green-600"></i>
                                        <span>Cẩm nang & Chuyến đi</span>
                                    </a>
                                    <a href="{{ route('review') }}"
                                        class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                                        <i class="fas fa-star w-4 text-center text-green-600"></i>
                                        <span>Đánh giá chuyến đi</span>
                                    </a>
                                    <a href="javascript:void(0)" onclick="openChangePasswordModal()"
                                        class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition cursor-pointer">
                                        <i class="fas fa-key w-4 text-center text-green-600"></i>
                                        <span>Đổi mật khẩu</span>
                                    </a>
                                </div>

                                <div class="border-t border-gray-100 my-1"></div>

                                <div class="px-2 py-1">
                                    <a href="{{ route('logout') }}"
                                        class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                                        <span>Đăng xuất</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile user button -->
                        <div class="md:hidden flex items-center">
                            <button id="mobile-user-menu-btn" type="button"
                                class="flex items-center justify-center p-0.5 rounded-full border border-green-500/40 focus:outline-none cursor-pointer">
                                @if (!empty($authAvatar))
                                    <img src="{{ asset($authAvatar) }}" alt="{{ $authName }}"
                                        class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-semibold flex items-center justify-center text-xs shadow-inner">
                                        {{ $firstChar }}
                                    </div>
                                @endif
                            </button>
                        </div>
                    @else
                        <!-- Guest login & register buttons -->
                        <div class="hidden md:flex items-center gap-2">
                            <a href="{{ route('login') }}"
                                class="text-gray-700 hover:text-green-600 px-3 py-2 rounded-lg text-sm font-medium transition flex items-center gap-1.5">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập
                            </a>
                            <a href="{{ route('register') }}"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition shadow-sm flex items-center gap-1.5">
                                <i class="fas fa-user-plus"></i> Đăng ký
                            </a>
                        </div>
                        <div class="md:hidden flex items-center gap-1">
                            <a href="{{ route('login') }}"
                                class="text-gray-500 hover:text-gray-900 focus:outline-none p-2 bg-gray-100 rounded-full h-9 w-9 flex items-center justify-center"
                                title="Đăng nhập">
                                <i class="fas fa-user"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="desktop-mobile-menu"
            class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full z-50">
            <div class="px-3 pt-3 pb-4 space-y-1 sm:px-3">
                @if ($isAuth)
                    <!-- User profile header card in mobile menu -->
                    <div
                        class="flex items-center gap-3 p-3 mb-2 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border border-green-100">
                        @if (!empty($authAvatar))
                            <img src="{{ asset($authAvatar) }}" alt="{{ $authName }}"
                                class="w-10 h-10 rounded-full object-cover border border-green-600">
                        @else
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-bold flex items-center justify-center text-sm shadow-inner">
                                {{ $firstChar }}
                            </div>
                        @endif
                        <div class="overflow-hidden flex-1">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ $authName }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $authEmail }}</p>
                            <span
                                class="inline-block mt-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $authRole === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                {{ $authRole === 'admin' ? 'Quản trị viên' : 'Thành viên' }}
                            </span>
                        </div>
                    </div>
                @endif

                <a href="{{ route('home') }}"
                    class="block px-3 py-2 rounded-lg text-base {{ request()->routeIs('home') || request()->is('/') ? 'font-semibold text-green-700 bg-green-50 border-l-4 border-green-600' : 'font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600' }} transition-colors">
                    Trang chủ
                </a>
                <a href="{{ route('planner') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-base {{ request()->routeIs('planner*') || request()->is('ai-planner*') ? 'font-semibold text-green-700 bg-green-50 border-l-4 border-green-600' : 'font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600' }} transition-colors">
                    <i class="fas fa-route text-green-600 text-sm"></i>
                    <span>Lập lịch trình</span>
                </a>
                <a href="{{ route('destinations') }}"
                    class="block px-3 py-2 rounded-lg text-base {{ request()->routeIs('destinations*') || request()->routeIs('destination*') || request()->is('destinations*') ? 'font-semibold text-green-700 bg-green-50 border-l-4 border-green-600' : 'font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600' }} transition-colors">
                    Điểm đến
                </a>
                <a href="{{ route('tours') }}"
                    class="block px-3 py-2 rounded-lg text-base {{ request()->routeIs('tours*') || request()->routeIs('tour*') || request()->is('tours*') ? 'font-semibold text-green-700 bg-green-50 border-l-4 border-green-600' : 'font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600' }} transition-colors">
                    Tour trọn gói
                </a>

                @if ($isAuth)
                    <div class="border-t border-gray-100 pt-2 mt-2 space-y-1">
                        @if (in_array($authRole, ['admin', 'nhan_vien']))
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center px-3 py-2 rounded-md text-base font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100">
                                <i class="fas fa-chart-pie w-6 text-sky-600"></i> Quản trị hệ thống (Admin)
                            </a>
                        @endif
                        <a href="{{ route('ticket') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600">
                            <i class="fas fa-ticket-alt w-6 text-green-600"></i> Vé & Tour đã đặt
                        </a>
                        <a href="{{ route('trip') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600">
                            <i class="fas fa-compass w-6 text-green-600"></i> Cẩm nang & Chuyến đi
                        </a>
                        <a href="{{ route('review') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600">
                            <i class="fas fa-star w-6 text-green-600"></i> Đánh giá chuyến đi
                        </a>
                        <a href="javascript:void(0)" onclick="openChangePasswordModal()"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600 cursor-pointer">
                            <i class="fas fa-key w-6 text-green-600"></i> Đổi mật khẩu
                        </a>
                        <a href="{{ route('logout') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 mt-1">
                            <i class="fas fa-sign-out-alt w-6 text-red-500"></i> Đăng xuất
                        </a>
                    </div>
                @else
                    <div class="mt-4 border-t border-gray-100 pt-3 space-y-2">
                        <a href="{{ route('login') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-green-600">
                            <i class="fas fa-sign-in-alt w-6 text-green-600"></i> Đăng nhập
                        </a>
                        <a href="{{ route('register') }}"
                            class="flex items-center px-3 py-2 rounded-md text-base font-medium text-white bg-green-600 hover:bg-green-700 justify-center shadow-sm">
                            <i class="fas fa-user-plus mr-2"></i> Đăng ký tài khoản
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('desktop-mobile-menu-btn');
            const menu = document.getElementById('desktop-mobile-menu');

            btn?.addEventListener('click', () => {
                menu?.classList.toggle('hidden');
                const icon = btn.querySelector('i');
                if (icon) {
                    if (menu?.classList.contains('hidden')) {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    } else {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    }
                }
            });

            // Mobile avatar button toggles mobile menu
            const mobileUserBtn = document.getElementById('mobile-user-menu-btn');
            mobileUserBtn?.addEventListener('click', () => {
                menu?.classList.toggle('hidden');
            });

            // Desktop user dropdown toggle
            const userDropdownBtn = document.getElementById('desktop-user-dropdown-btn');
            const userDropdownMenu = document.getElementById('desktop-user-dropdown-menu');
            const userChevron = document.getElementById('desktop-user-chevron');

            if (userDropdownBtn && userDropdownMenu) {
                userDropdownBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userDropdownMenu.classList.toggle('hidden');
                    userChevron?.classList.toggle('rotate-180');
                });

                document.addEventListener('click', (e) => {
                    if (!userDropdownMenu.contains(e.target) && !userDropdownBtn.contains(e.target)) {
                        userDropdownMenu.classList.add('hidden');
                        userChevron?.classList.remove('rotate-180');
                    }
                });
            }
        });
    </script>

    <!-- Unified Floating Toast Notifications & Double-Click Loading Guard -->
    @include('partials.notification_toast')
    @include('partials.button_loading')

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-leaf text-green-500 text-2xl"></i>
                        <span class="font-bold text-xl tracking-tight">Vĩnh Long<span
                                class="text-green-500">Tour</span></span>
                    </div>
                    <p class="text-gray-400 text-sm">Trải nghiệm du lịch Vĩnh Long thông minh, cá nhân hóa với thuật
                        toán
                        gợi ý lịch trình và tối ưu hóa lộ trình thực tế.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Khám phá</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('planner') }}" class="hover:text-green-500 transition">Lập lịch trình
                                thông minh</a></li>
                        <li><a href="{{ route('destinations') }}" class="hover:text-green-500 transition">Điểm đến
                                nổi bật</a></li>
                        <li><a href="{{ route('tours') }}" class="hover:text-green-500 transition">Tour trọn gói</a>
                        </li>
                        <li><a href="{{ route('home') }}#am-thuc" class="hover:text-green-500 transition">Ẩm thực địa
                                phương</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Hỗ trợ & Tiện ích</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('trip') }}" class="hover:text-green-500 transition">Cẩm nang & Chuyến
                                đi Offline</a></li>
                        <li><a href="{{ route('ticket') }}" class="hover:text-green-500 transition">Tra cứu vé điện
                                tử</a></li>
                        <li><a href="{{ route('review') }}" class="hover:text-green-500 transition">Đánh giá chuyến
                                đi</a></li>
                        <li><a href="tel:19001500" class="hover:text-green-500 transition">Hotline: 1900 1500</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kết nối</h3>
                    <div class="flex space-x-4 mb-4">
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i
                                class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i
                                class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i
                                class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div
                class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; 2026 Vĩnh Long Tour. Tất cả quyền được bảo lưu.</p>
            </div>
        </div>
    </footer>

    <script>
        // --- Quick Change Password Modal ---
        function openChangePasswordModal() {
            const modal = document.getElementById('changePasswordModal');
            const card = document.getElementById('changePasswordModalCard');
            if (!modal || !card) return;
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeChangePasswordModal() {
            const modal = document.getElementById('changePasswordModal');
            const card = document.getElementById('changePasswordModalCard');
            if (!modal || !card) return;
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 180);
        }

        function toggleModalPassField(id, btn) {
            const input = document.getElementById(id);
            if (!input) return;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'far fa-eye-slash text-xs';
            } else {
                input.type = 'password';
                icon.className = 'far fa-eye text-xs';
            }
        }
    </script>

    <!-- Modal Đổi Mật Khẩu Nhanh (Glassmorphism Dialog) -->
    <div id="changePasswordModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm transition-opacity duration-200">
        <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-gray-100 overflow-hidden transform transition-all scale-95 opacity-0 duration-200"
            id="changePasswordModalCard">
            <!-- Header -->
            <div
                class="bg-gradient-to-r from-green-700 to-emerald-600 px-6 py-4 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                        <i class="fas fa-key text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold">Đổi Mật Khẩu</h3>
                        <p class="text-xs text-green-100">Cập nhật mật khẩu bảo mật tài khoản</p>
                    </div>
                </div>
                <button type="button" onclick="closeChangePasswordModal()"
                    class="text-white/80 hover:text-white p-1 rounded-lg transition focus:outline-none cursor-pointer">
                    <i class="fas fa-times text-base"></i>
                </button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.change.submit') }}" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="modal_mat_khau_cu" class="block text-xs font-bold text-gray-700 mb-1">
                        Mật khẩu hiện tại <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="mat_khau_cu" id="modal_mat_khau_cu" required
                            placeholder="Nhập mật khẩu đang dùng"
                            class="w-full px-3 py-2 pr-10 text-sm rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-600/20 focus:outline-none transition">
                        <button type="button" onclick="toggleModalPassField('modal_mat_khau_cu', this)"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none cursor-pointer">
                            <i class="far fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="modal_mat_khau_moi" class="block text-xs font-bold text-gray-700 mb-1">
                        Mật khẩu mới <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="mat_khau_moi" id="modal_mat_khau_moi" required minlength="6"
                            placeholder="Tối thiểu 6 ký tự"
                            class="w-full px-3 py-2 pr-10 text-sm rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-600/20 focus:outline-none transition">
                        <button type="button" onclick="toggleModalPassField('modal_mat_khau_moi', this)"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none cursor-pointer">
                            <i class="far fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="modal_mat_khau_moi_confirmation" class="block text-xs font-bold text-gray-700 mb-1">
                        Nhập lại mật khẩu mới <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="mat_khau_moi_confirmation" id="modal_mat_khau_moi_confirmation"
                            required minlength="6" placeholder="Xác nhận chính xác mật khẩu mới"
                            class="w-full px-3 py-2 pr-10 text-sm rounded-xl border border-gray-300 focus:border-green-600 focus:ring-2 focus:ring-green-600/20 focus:outline-none transition">
                        <button type="button" onclick="toggleModalPassField('modal_mat_khau_moi_confirmation', this)"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none cursor-pointer">
                            <i class="far fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('password.change') }}"
                        class="text-xs text-green-700 hover:underline font-medium flex items-center gap-1">
                        <span>Mở trang chi tiết</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeChangePasswordModal()"
                            class="px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded-xl transition cursor-pointer">
                            Hủy
                        </button>
                        <button type="submit" data-loading-text="Đang cập nhật..."
                            class="px-4 py-2 text-xs font-bold text-white bg-green-600 hover:bg-green-700 rounded-xl shadow-sm hover:shadow transition cursor-pointer">
                            Cập nhật
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
