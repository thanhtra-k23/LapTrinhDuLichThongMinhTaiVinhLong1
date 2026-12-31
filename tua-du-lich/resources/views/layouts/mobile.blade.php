<!DOCTYPE html>

<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
        name="viewport" />
    <meta content="mobile_tab" name="shell-type" />
    <title>@yield('title', 'Vĩnh Long Tour | Du lịch thông minh Miền Tây')</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <style>
        @layer base {

            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                min-height: 100vh;
            }

            body {
                overscroll-behavior-y: none;
                -webkit-tap-highlight-color: transparent;
            }

            .pb-safe {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }

            .pt-safe {
                padding-top: env(safe-area-inset-top, 0px);
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary-fixed-dim": "#ffb59c",
                        "outline-variant": "#bdc9c4",
                        "on-surface-variant": "#3e4945",
                        "primary-fixed-dim": "#7bd7bd",
                        "primary-container": "#0d7c66",
                        "surface-container-high": "#dee8ff",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#bbfff1",
                        "inverse-on-surface": "#ecf1ff",
                        "tertiary-fixed-dim": "#6bd9c7",
                        "tertiary": "#006156",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-container": "#007c6e",
                        "secondary": "#a23e18",
                        "on-secondary-fixed": "#390c00",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f0f3ff",
                        "surface-container": "#e7eeff",
                        "on-primary-container": "#bbffe9",
                        "on-secondary-container": "#6f2000",
                        "on-primary-fixed-variant": "#005141",
                        "on-tertiary-fixed": "#00201c",
                        "on-error": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-variant": "#d8e3fb",
                        "inverse-primary": "#7bd7bd",
                        "on-tertiary": "#ffffff",
                        "surface-container-highest": "#d8e3fb",
                        "background": "#f9f9ff",
                        "surface": "#f9f9ff",
                        "secondary-fixed": "#ffdbcf",
                        "surface-bright": "#f9f9ff",
                        "on-error-container": "#93000a",
                        "on-background": "#111c2d",
                        "secondary-container": "#fe8357",
                        "primary-fixed": "#97f4d9",
                        "surface-dim": "#cfdaf2",
                        "on-tertiary-fixed-variant": "#005047",
                        "on-primary-fixed": "#002019",
                        "tertiary-fixed": "#88f5e2",
                        "outline": "#6e7a75",
                        "primary": "#00614f",
                        "on-surface": "#111c2d",
                        "error": "#ba1a1a",
                        "surface-tint": "#006b57",
                        "inverse-surface": "#263143",
                        "on-secondary-fixed-variant": "#822801"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "gutter-sm": "1rem",
                        "gutter-lg": "2rem",
                        "space-xs": "0.25rem",
                        "margin-sm": "1rem",
                        "margin-md": "2rem",
                        "space-md": "1rem",
                        "space-sm": "0.5rem",
                        "margin-lg": "4rem",
                        "space-lg": "1.5rem",
                        "gutter": "1.5rem",
                        "margin": "1.5rem",
                        "space-xl": "2.5rem"
                    },
                    fontFamily: {
                        "label-caps": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "title-md": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "display-hero-mobile": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "display-hero": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "label-caps": ["11px", {
                            lineHeight: "14px",
                            letterSpacing: "0.08em",
                            fontWeight: "700"
                        }],
                        "headline-md": ["24px", {
                            lineHeight: "32px",
                            letterSpacing: "-0.01em",
                            fontWeight: "700"
                        }],
                        "body-sm": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],
                        "body-lg": ["18px", {
                            lineHeight: "28px",
                            fontWeight: "400"
                        }],
                        "headline-sm": ["20px", {
                            lineHeight: "28px",
                            fontWeight: "600"
                        }],
                        "title-md": ["18px", {
                            lineHeight: "26px",
                            fontWeight: "600"
                        }],
                        "headline-lg": ["40px", {
                            lineHeight: "48px",
                            letterSpacing: "-0.02em",
                            fontWeight: "700"
                        }],
                        "display-hero-mobile": ["36px", {
                            lineHeight: "44px",
                            letterSpacing: "-0.02em",
                            fontWeight: "800"
                        }],
                        "label-lg": ["14px", {
                            lineHeight: "20px",
                            letterSpacing: "0.01em",
                            fontWeight: "600"
                        }],
                        "headline-lg-mobile": ["28px", {
                            lineHeight: "36px",
                            letterSpacing: "-0.01em",
                            fontWeight: "700"
                        }],
                        "label-md": ["12px", {
                            lineHeight: "16px",
                            letterSpacing: "0.03em",
                            fontWeight: "600"
                        }],
                        "display-hero": ["56px", {
                            lineHeight: "64px",
                            letterSpacing: "-0.03em",
                            fontWeight: "800"
                        }],
                        "body-md": ["16px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }]
                    }
                }
            }
        };
    </script>
    <style>
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>

<body class="bg-surface font-body-md text-on-surface flex flex-col min-h-screen">
    <header
        class="fixed top-0 inset-x-0 z-50 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)] pt-safe">
        <div class="h-16 px-gutter-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <!-- Hamburger Menu Button -->
                <button id="mobile-menu-btn" aria-label="Menu"
                    class="w-10 h-10 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container transition-colors -ml-2 shrink-0">
                    <span class="material-symbols-outlined text-[24px]">menu</span>
                </button>

                <!-- Logo & Title -->
                <a href="{{ route('homeMobile') }}" class="flex items-center gap-2 min-w-0">
                    <img alt="Logo" class="h-8 w-auto object-contain shrink-0"
                        src="https://lh3.googleusercontent.com/aida/AEtjO1URTxNLDLm85k1H9jJmXPRDCkfDcYNWucnE4HZqAZQcCehzSwqCaYEGzTV2nV2z3T6qthb7ioHt3lh1zouJRr7Vh6ZMNm1GPdhfVWIvty3-yPeDj2602P67rQ1pw_E0He4tXXYIBH9IoquZS8qcf4vkY1wrShnLtg5A5VYVq1fh07hdxK4BADwPNB-1a6QEi6JCCwd8rfoR5TBtdgRmvf6VU7SWE0PYo47sBYt2pq2hGT9Oc3hggfpWa7Gj" />
                    <span class="font-title-md text-[17px] text-primary tracking-tight font-extrabold truncate">Vĩnh
                        Long Tour</span>
                </a>
            </div>
            <div class="flex items-center gap-space-xs"><button aria-label="Thông báo"
                    class="relative w-11 h-11 flex items-center justify-center rounded-full text-on-surface-variant hover:text-primary transition-colors"><span
                        class="material-symbols-outlined text-[24px]">notifications</span><span
                        class="absolute top-2.5 right-2.5 w-2 h-2 bg-secondary rounded-full"></span></button>
                <div class="w-11 h-11 flex items-center justify-center"><img alt="Profile"
                        class="w-8 h-8 rounded-full object-cover ring-2 ring-primary/20"
                        src="https://lh3.googleusercontent.com/aida/AEtjO1WJFW2l3Ylt8kGaR6ZQ-s5jcqQTMXlVM46QI1PxYG7h0uV4CFFB4EpXnI1kQJHsJrtbW9YU1OlnOHuXerKedY2GP89tobNkHCpMp7bhpooQijZTuAFOBnfYMg9Wnxpq2KilfOjxXULox1r6h1q8Q97J_zWR1zp8AK5WpmaATGtPNu0NDDAPcXGXMfiI6FHzBC9S-H_ciVw4nqjmIBHo2mbVqQiKq2pN7FzeKID6h6UrIRKM18jbOENNlSf9" />
                </div>
            </div>
        </div>
    </header>
    @include('partials.notification_toast')
    @include('partials.button_loading')

    <main class="flex-1 flex flex-col relative w-full pt-16 pb-24 bg-surface">
        @yield('content')

    </main>
    <nav class="fixed bottom-0 inset-x-0 z-50 pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-4px_20px_rgba(13,124,102,0.06)]"
        aria-label="Điều hướng nhanh">
        <div class="flex justify-around items-center h-16 px-1">
            <a @class([
                'group flex flex-col items-center justify-center flex-1 h-full text-on-surface-variant transition-colors',
                'text-primary font-bold' => request()->routeIs('homeMobile') || request()->is('mobile'),
            ])
                @if (request()->routeIs('homeMobile') || request()->is('mobile')) aria-current="page" @endif href="{{ route('homeMobile') }}">
                <div
                    class="flex items-center justify-center w-10 h-7 rounded-full group-hover:bg-primary-fixed/20 transition-all">
                    <span class="material-symbols-outlined text-[21px]">home</span>
                </div>
                <span class="font-label-md text-[11px] mt-0.5 tracking-tight">Trang chủ</span>
            </a>
            <a @class([
                'group flex flex-col items-center justify-center flex-1 h-full text-on-surface-variant transition-colors',
                'text-primary font-bold' => request()->routeIs('planner*') || request()->is('ai-planner*'),
            ])
                @if (request()->routeIs('planner*') || request()->is('ai-planner*')) aria-current="page" @endif href="{{ route('plannerMobile') }}">
                <div @class([
                    'flex items-center justify-center w-10 h-7 rounded-full group-hover:bg-primary-fixed/20 transition-all',
                    'bg-primary-fixed/40' => request()->routeIs('planner*') || request()->is('ai-planner*'),
                ])>
                    <span class="material-symbols-outlined text-[21px]">route</span>
                </div>
                <span class="font-label-md text-[11px] mt-0.5 tracking-tight">Lập lịch trình</span>
            </a>
            <a @class([
                'group flex flex-col items-center justify-center flex-1 h-full text-on-surface-variant transition-colors',
                'text-primary font-bold' => request()->routeIs('destinationsMobile', 'destinationMobile'),
            ])
                @if (request()->routeIs('destinationsMobile', 'destinationMobile')) aria-current="page" @endif href="{{ route('destinationsMobile') }}">
                <div
                    class="flex items-center justify-center w-10 h-7 rounded-full group-hover:bg-primary-fixed/20 transition-all">
                    <span class="material-symbols-outlined text-[21px]">location_on</span>
                </div>
                <span class="font-label-md text-[11px] mt-0.5 tracking-tight">Điểm đến</span>
            </a>
            <a @class([
                'group flex flex-col items-center justify-center flex-1 h-full text-on-surface-variant transition-colors',
                'text-primary font-bold' => request()->routeIs('toursMobile', 'tourMobile'),
            ])
                @if (request()->routeIs('toursMobile', 'tourMobile')) aria-current="page" @endif href="{{ route('toursMobile') }}">
                <div
                    class="flex items-center justify-center w-10 h-7 rounded-full group-hover:bg-primary-fixed/20 transition-all">
                    <span class="material-symbols-outlined text-[21px]">tour</span>
                </div>
                <span class="font-label-md text-[11px] mt-0.5 tracking-tight">Tour trọn gói</span>
            </a>
            <a @class([
                'group flex flex-col items-center justify-center flex-1 h-full text-on-surface-variant transition-colors',
                'text-primary font-bold' => request()->routeIs('tripMobile'),
            ])
                @if (request()->routeIs('tripMobile')) aria-current="page" @endif href="{{ route('tripMobile') }}">
                <div
                    class="flex items-center justify-center w-10 h-7 rounded-full group-hover:bg-primary-fixed/20 transition-all">
                    <span class="material-symbols-outlined text-[21px]">confirmation_number</span>
                </div>
                <span class="font-label-md text-[11px] mt-0.5 tracking-tight">Chuyến đi</span>
            </a>
        </div>
    </nav>
    <!-- Mobile Sidebar Menu -->
    <div id="mobile-sidebar-backdrop"
        class="fixed inset-0 bg-black/50 z-[100] opacity-0 pointer-events-none transition-opacity duration-300"></div>
    <div id="mobile-sidebar"
        class="fixed top-0 left-0 bottom-0 w-[280px] bg-surface z-[101] shadow-2xl -translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        <div class="h-16 px-gutter-sm flex items-center justify-between border-b border-surface-variant">
            <span class="font-title-md font-bold text-primary">Danh mục</span>
            <button id="mobile-sidebar-close" aria-label="Đóng menu"
                class="w-10 h-10 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container -mr-2">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto py-4 px-3 flex flex-col gap-2">
            <a href="{{ route('homeMobile') }}"
                class="flex items-center gap-4 p-3 rounded-xl {{ request()->routeIs('homeMobile') || request()->is('mobile') ? 'bg-primary/10 text-primary font-bold' : 'hover:bg-surface-container text-on-surface font-medium' }} transition-colors">
                <span class="material-symbols-outlined {{ request()->routeIs('homeMobile') || request()->is('mobile') ? 'text-primary' : 'text-on-surface-variant' }}">home</span>
                <span class="font-label-md">Trang chủ</span>
            </a>
            <a href="{{ route('plannerMobile') }}"
                class="flex items-center gap-4 p-3 rounded-xl {{ request()->routeIs('planner*') || request()->is('ai-planner*') ? 'bg-primary/10 text-primary font-bold' : 'hover:bg-surface-container text-on-surface font-medium' }} transition-colors">
                <span class="material-symbols-outlined {{ request()->routeIs('planner*') || request()->is('ai-planner*') ? 'text-primary' : 'text-on-surface-variant' }}">route</span>
                <span class="font-label-md">Lập lịch trình</span>
            </a>
            <a href="{{ route('destinationsMobile') }}"
                class="flex items-center gap-4 p-3 rounded-xl {{ request()->routeIs('destinationsMobile', 'destinationMobile') ? 'bg-primary/10 text-primary font-bold' : 'hover:bg-surface-container text-on-surface font-medium' }} transition-colors">
                <span class="material-symbols-outlined {{ request()->routeIs('destinationsMobile', 'destinationMobile') ? 'text-primary' : 'text-on-surface-variant' }}">location_on</span>
                <span class="font-label-md">Điểm đến</span>
            </a>
            <a href="{{ route('toursMobile') }}"
                class="flex items-center gap-4 p-3 rounded-xl {{ request()->routeIs('toursMobile', 'tourMobile') ? 'bg-primary/10 text-primary font-bold' : 'hover:bg-surface-container text-on-surface font-medium' }} transition-colors">
                <span class="material-symbols-outlined {{ request()->routeIs('toursMobile', 'tourMobile') ? 'text-primary' : 'text-on-surface-variant' }}">tour</span>
                <span class="font-label-md">Tour trọn gói</span>
            </a>
            <hr class="my-2 border-surface-variant">
            <a href="#"
                class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant">settings</span>
                <span class="font-label-md text-on-surface font-medium">Cài đặt</span>
            </a>
            <a href="#"
                class="flex items-center gap-4 p-3 rounded-xl hover:bg-surface-container transition-colors text-error">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md font-medium">Đăng xuất</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const closeBtn = document.getElementById('mobile-sidebar-close');
            const sidebar = document.getElementById('mobile-sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');

            function toggleMenu() {
                if (!sidebar) return;
                const isOpen = sidebar.classList.contains('translate-x-0');
                if (isOpen) {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.remove('opacity-100', 'pointer-events-auto');
                    backdrop.classList.add('opacity-0', 'pointer-events-none');
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    backdrop.classList.remove('opacity-0', 'pointer-events-none');
                    backdrop.classList.add('opacity-100', 'pointer-events-auto');
                }
            }

            menuBtn?.addEventListener('click', toggleMenu);
            closeBtn?.addEventListener('click', toggleMenu);
            backdrop?.addEventListener('click', toggleMenu);
        });
    </script>
</body>

</html>
