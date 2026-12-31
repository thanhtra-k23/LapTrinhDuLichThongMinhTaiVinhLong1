<!DOCTYPE html>
<html lang="vi">

<head>
    <title>@yield('title', 'Quản Trị - Vĩnh Long Tour Du Lịch')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Rich Text Editor CSS (Dùng chung cho toàn bộ Admin) -->
    <link rel="stylesheet" href="{{ asset('css/rich-text-editor.css') }}">

    <style>
        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --bs-body-font-family: var(--bs-font-sans-serif);
            --bs-primary: #15803d;
            --bs-primary-rgb: 21, 128, 61;
            --bs-success: #15803d;
            --bs-success-rgb: 21, 128, 61;
            --bs-body-bg: #f4f7f5;
            --bs-body-color: #0f172a;
            --brand-primary: #15803d;
            --brand-primary-hover: #166534;
            --brand-primary-soft: #dcfce7;
            --brand-primary-subtle: #f0fdf4;
            --sidebar-width: 260px;
            --sidebar-bg: #0b1711;
            --sidebar-color: #94a3b8;
            --card-border: #e5ebe7;
        }

        body {
            font-family: var(--bs-font-sans-serif);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-size: 0.9rem;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .text-green-600 {
            color: #16a34a !important;
        }

        .text-2xl {
            font-size: 1.5rem !important;
            line-height: 2rem !important;
        }

        /* Override Bootstrap Primary to #15803d */
        .text-primary,
        .text-travel-blue,
        .text-travel-emerald {
            color: #15803d !important;
        }

        .bg-primary {
            background-color: #15803d !important;
        }

        .bg-primary-subtle,
        .bg-success-subtle {
            background-color: #dcfce7 !important;
            color: #15803d !important;
        }

        .text-success {
            color: #15803d !important;
        }

        .bg-travel-gradient {
            background: linear-gradient(135deg, #15803d 0%, #0f766e 100%) !important;
        }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0.5rem 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: all 0.15s ease;
        }

        .btn-sm {
            padding: 0.35rem 0.7rem;
            font-size: 0.78rem;
            border-radius: 8px;
        }

        .btn-icon {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-primary,
        .btn-success {
            background-color: #15803d !important;
            border-color: #15803d !important;
            color: #ffffff !important;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-success:hover,
        .btn-success:focus {
            background-color: #166534 !important;
            border-color: #166534 !important;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.25);
        }

        .btn-outline-primary {
            color: #15803d !important;
            border-color: #bbf7d0 !important;
            background-color: #f0fdf4;
        }

        .btn-outline-primary:hover {
            background-color: #15803d !important;
            border-color: #15803d !important;
            color: #ffffff !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #15803d;
            box-shadow: 0 0 0 0.2rem rgba(21, 128, 61, 0.15);
        }

        /* Nav Pills */
        .nav-pills .nav-link {
            color: #475569;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.15s ease;
        }

        .nav-pills .nav-link:hover {
            color: #15803d;
            border-color: #bbf7d0;
            background-color: #f0fdf4;
        }

        .nav-pills .nav-link.active {
            background-color: #15803d !important;
            border-color: #15803d !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(21, 128, 61, 0.22);
        }

        /* Cards */
        .card {
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            background-color: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        .kpi-card {
            padding: 1.25rem;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid var(--card-border);
        }

        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Image thumbnails */
        .tour-card-img,
        .dest-thumb {
            height: 175px;
            object-fit: cover;
            width: 100%;
            border-radius: 15px 15px 0 0;
            transition: transform 0.35s ease;
        }

        .card-hover:hover .tour-card-img,
        .card-hover:hover .dest-thumb {
            transform: scale(1.03);
        }

        .img-overflow-hidden {
            overflow: hidden;
            border-radius: 15px 15px 0 0;
            position: relative;
        }

        /* Sidebar */
        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            transition: transform 0.25s ease-in-out;
        }

        .app-sidebar .nav-link {
            color: #94a3b8;
            padding: 0.6rem 0.9rem;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            transition: all 0.15s ease;
        }

        .app-sidebar .nav-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        .app-sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .app-sidebar .nav-link.active {
            color: #ffffff;
            font-weight: 600;
            background-color: #15803d;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.35);
        }

        .app-sidebar .nav-header {
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 1rem 0.9rem 0.35rem;
        }

        .app-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-main {
                margin-left: 0;
            }
        }

        /* Top Navbar */
        .app-navbar {
            height: 64px;
            border-bottom: 1px solid var(--card-border);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .avatar {
            width: 36px;
            height: 36px;
            object-fit: cover;
            border-radius: 50%;
        }

        .avatar-lg {
            width: 54px;
            height: 54px;
            object-fit: cover;
            border-radius: 50%;
        }

        /* Clean Status Badges */
        .travel-badge {
            font-size: 0.73rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            white-space: nowrap;
        }

        .badge-eco {
            background-color: #dcfce7;
            color: #15803d;
        }

        .badge-ai {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .badge-hot {
            background-color: #fef3c7;
            color: #b45309;
        }

        .audio-player-card {
            background: linear-gradient(135deg, #0b1711 0%, #143323 100%);
            color: #ffffff;
            border-radius: 16px;
        }

        /* Clean Table */
        .table> :not(caption)>*>* {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom-color: #f1f5f9;
        }

        .table thead th {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $authUser = session('user');
        $authName = session('user_name', is_object($authUser) ? $authUser->ten : 'Quản trị viên');
        $authRole = session('user_role', is_object($authUser) ? $authUser->vai_tro : 'admin');
        $authAvatar =
            is_object($authUser) && !empty($authUser->anh_dai_dien)
                ? $authUser->anh_dai_dien
                : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80';
        $navPendingCount = \App\Models\DonDatTua::whereIn('trang_thai', ['pending_payment', 'deposited'])->count();
    @endphp

    <!-- Sidebar -->
    <aside class="app-sidebar" id="appSidebar">
        <div class="px-3 py-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center justify-content-between"
            style="height: 64px;">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <i class="fas fa-leaf text-green-600 text-2xl"></i>
                <span class="fw-bold text-white" style="font-size: 1.18rem; letter-spacing: -0.025em;">Vĩnh Long<span
                        class="text-green-600">Tour</span></span>
            </a>
            <button class="btn btn-sm btn-dark d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="p-3 flex-grow-1 overflow-y-auto">
            <div class="nav-header">Tổng quan</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i> Tổng quan & KPI
                    </a>
                </li>
            </ul>

            <div class="nav-header">Sản phẩm Du lịch</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.tours.*') ? 'active' : '' }}"
                        href="{{ route('admin.tours.index') }}">
                        <i class="bi bi-map-fill"></i> Quản lý Tour
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.departures.*') ? 'active' : '' }}"
                        href="{{ route('admin.departures.index') }}">
                        <i class="bi bi-calendar2-week-fill"></i> Lịch khởi hành
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}"
                        href="{{ route('admin.destinations.index') }}">
                        <i class="bi bi-geo-alt-fill"></i> Điểm đến & Audio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.guides.*') ? 'active' : '' }}"
                        href="{{ route('admin.guides.index') }}">
                        <i class="bi bi-person-badge-fill"></i> Hướng dẫn viên
                    </a>
                </li>
            </ul>

            <div class="nav-header">Khách hàng & Đơn đặt</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                        href="{{ route('admin.bookings.index') }}">
                        <i class="bi bi-ticket-perforated-fill"></i> Đơn đặt & Vé QR
                        @if ($navPendingCount > 0)
                            <span class="badge rounded-pill ms-auto"
                                style="background-color: #15803d; font-size: 0.68rem;">{{ $navPendingCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                        href="{{ route('admin.reviews.index') }}">
                        <i class="bi bi-star-fill"></i> Đánh giá
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people-fill"></i> Tài khoản
                    </a>
                </li>
            </ul>

            <div class="nav-header">Lối tắt</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="bi bi-box-arrow-up-right"></i> Xem Trang Du khách
                    </a>
                </li>
            </ul>
        </div>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2.5 p-2 rounded-3"
                style="background-color: rgba(255,255,255,0.05);">
                <img src="{{ $authAvatar }}" alt="Avatar" class="avatar">
                <div class="overflow-hidden">
                    <div class="text-white text-truncate small fw-semibold">{{ $authName }}</div>
                    <div style="font-size: 0.7rem; color: #4ade80;">
                        {{ $authRole === 'admin' ? 'Quản trị viên' : 'Điều hành viên' }}</div>
                </div>
                <a href="{{ route('logout') }}" class="text-secondary ms-auto p-1" title="Đăng xuất">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="app-main">
        <header class="app-navbar px-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light btn-sm d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="fs-6 fw-bold mb-0 text-dark">@yield('page_title', 'Tổng Quan Hệ Thống')</h1>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}"
                    class="btn btn-sm btn-light border d-none d-sm-inline-flex text-secondary">
                    <i class="bi bi-globe2 text-primary"></i> Trang chủ
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 py-1 px-2"
                        data-bs-toggle="dropdown">
                        <img src="{{ $authAvatar }}" alt="Avatar"
                            style="width: 26px; height: 26px; border-radius: 50%; object-fit: cover;">
                        <span class="small fw-semibold d-none d-md-inline">{{ $authName }}</span>
                        <i class="bi bi-chevron-down text-secondary" style="font-size: 0.7rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-1 p-1.5 small"
                        style="min-width: 190px;">
                        <li><a class="dropdown-item rounded-2 py-1.5" href="{{ route('admin.dashboard') }}"><i
                                    class="bi bi-grid-1x2 me-2 text-primary"></i>Dashboard</a></li>
                        <li><a class="dropdown-item rounded-2 py-1.5" href="{{ route('admin.bookings.index') }}"><i
                                    class="bi bi-ticket-perforated me-2 text-primary"></i>Đơn đặt Tour</a></li>
                        <li><a class="dropdown-item rounded-2 py-1.5" href="{{ route('home') }}"><i
                                    class="bi bi-house me-2 text-primary"></i>Giao diện Du khách</a></li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li><a class="dropdown-item rounded-2 py-1.5 text-danger" href="{{ route('logout') }}"><i
                                    class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @include('partials.notification_toast')
            @include('partials.button_loading')

            @yield('content')
        </main>

        <footer
            class="px-4 py-3 border-top bg-white text-secondary small d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-leaf text-green-600"></i>
                <span class="fw-bold text-dark">Vĩnh Long<span class="text-green-600">Tour</span></span>
                <span class="text-secondary">&copy; 2026</span>
            </div>
            <span class="text-primary fw-semibold">Hệ Thống Quản Trị Du Lịch Thông Minh</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Rich Text Editor JS (Dùng chung cho toàn bộ Admin) -->
    <script src="{{ asset('js/rich-text-editor.js') }}"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            if (sidebar) sidebar.classList.toggle('show');
        }

        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('appSidebar');
            if (!sidebar) return;
            const isClickInside = sidebar.contains(e.target) || e.target.closest(
                'button[onclick="toggleSidebar()"]');
            if (!isClickInside && sidebar.classList.contains('show') && window.innerWidth < 992) {
                sidebar.classList.remove('show');
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
