@extends('layouts.app')

@section('content')
    <!-- Leaflet CSS & JS cho bản đồ (ưu tiên bản local để chạy ổn định trên mọi máy) -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <div class="flex flex-col w-full">
        <!-- Top Breadcrumb -->
        <section class="w-full bg-surface-container-low/70 backdrop-blur-md">
            <div
                class="max-w-[1360px] mx-auto px-margin-sm md:px-margin-md lg:px-margin-lg py-space-sm flex flex-wrap items-center justify-between gap-space-sm">
                <nav aria-label="Breadcrumb"
                    class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant flex-wrap">
                    <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                        <span class="material-symbols-outlined text-[16px]">home</span>
                        <span>Trang chủ</span>
                    </a>
                    <span class="text-outline-variant font-bold">/</span>
                    <a class="hover:text-primary transition-colors" href="#">Tours</a>
                    <span class="text-outline-variant font-bold">/</span>
                    <span class="text-primary font-semibold truncate max-w-[220px] sm:max-w-none">{{ $tour->ten }}</span>
                </nav>
            </div>
        </section>

        <!-- Title & Visual Showcase -->
        <section class="w-full pt-space-md pb-space-lg">
            <div class="max-w-[1360px] mx-auto px-margin-sm md:px-margin-md lg:px-margin-lg flex flex-col gap-space-md">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
                    <div class="flex flex-col gap-space-xs">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-caps text-label-caps uppercase font-bold tracking-wider">
                                {{ $tour->muc_ngan_sach ?? 'Tiêu chuẩn' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
                                <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                                {{ $tour->so_ngay }} ngày {{ $tour->so_dem }} đêm
                            </span>
                        </div>
                        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
                            {{ $tour->ten }}
                        </h1>
                        <p class="font-title-md text-title-md text-secondary italic">
                            {{ $tour->tom_tat }}
                        </p>
                    </div>
                </div>

                <!-- Main Image -->
                @php
                    $images = is_array($tour->hinh_anh)
                        ? $tour->hinh_anh
                        : (is_string($tour->hinh_anh)
                            ? json_decode($tour->hinh_anh, true)
                            : []);
                    $fallbackBanner = asset('images/vinh_long_sunset.jpg');
                    $bgImage = \App\Models\TuaDuLich::resolveImageUrl($images[0] ?? null);
                @endphp
                <div class="w-full relative rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.12)] h-[400px] md:h-[500px] bg-cover bg-center"
                    style="background-image: url('{{ $fallbackBanner }}')">
                    <img id="tour-hero-image" src="{{ $bgImage }}" alt="{{ $tour->ten }}" data-fallback-img="1"
                        onerror="this.onerror=null;this.src='{{ $fallbackBanner }}';"
                        class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700 ease-out" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-on-surface/85 via-on-surface/20 to-transparent pointer-events-none">
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-space-md md:p-space-lg flex items-end justify-between">
                        <div class="flex flex-col text-on-primary">
                            <h2 class="font-headline-md text-headline-md font-bold drop-shadow">{{ $tour->ten }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Content Section -->
        <section class="w-full bg-surface-container-lowest py-space-lg relative">
            <div class="max-w-[1360px] mx-auto px-margin-sm md:px-margin-md lg:px-margin-lg">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

                    <!-- Cột trái: Chi tiết & Lịch trình -->
                    <div class="lg:col-span-8 flex flex-col gap-space-xl">
                        <!-- Tổng quan -->
                        <div>
                            <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Tổng quan chuyến đi</h2>
                            <div
                                class="prose prose-lg text-on-surface-variant font-body-lg text-body-lg whitespace-pre-wrap">
                                {!! $tour->mo_ta_chi_tiet !!}</div>
                        </div>

                        <!-- Lịch trình chi tiết (Timeline) -->
                        <div>
                            <div class="flex flex-wrap items-end justify-between gap-2 mb-6">
                                <div>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Lịch trình chi tiết</h2>
                                    <p class="text-sm text-slate-500 mt-1">Các chặng tham quan, thời gian dự kiến và điểm dừng chân theo từng ngày</p>
                                </div>
                            </div>

                            <div id="itinerary-container" class="flex flex-col gap-6">
                                <!-- JS Rendered Content -->
                            </div>

                            <!-- Bản đồ Trực quan OSM -->
                            <div
                                class="mt-8 rounded-3xl overflow-hidden border border-slate-200/80 shadow-md relative group bg-white">
                                <div
                                    class="bg-slate-50 px-5 py-3.5 border-b border-slate-200/80 flex flex-wrap justify-between items-center gap-3 z-20 relative">
                                    <div>
                                        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                                <i class="fas fa-map-marked-alt"></i>
                                            </span>
                                            <span>Bản đồ tuyến đường thực tế</span>
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-0.5">Xuất phát từ trung tâm Vĩnh Long • Tự động sắp xếp lộ trình di chuyển tối ưu</p>
                                    </div>
                                    <div
                                        class="flex items-center gap-2.5 bg-white px-3.5 py-2 rounded-xl border border-slate-200 shadow-xs">
                                        <i class="fas fa-route text-emerald-600 text-sm"></i>
                                        <div class="flex flex-col">
                                            <span
                                                class="text-[10px] font-bold text-slate-400 leading-none uppercase tracking-wider">Tổng lộ trình</span>
                                            <span class="text-sm font-extrabold text-slate-900 leading-tight"><span
                                                    id="map-total-distance">0</span> km</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="map-route-branches-bar"
                                    class="bg-white px-4 py-2.5 border-b border-slate-100 flex items-center gap-2 overflow-x-auto text-xs">
                                </div>
                                <div id="tour-map" class="w-full h-[500px] z-10 relative"
                                    style="height: 500px; min-height: 440px; width: 100%; background-color: #eef3f1;"></div>
                            </div>

                            <!-- Đánh giá của du khách về Tour -->
                            <div class="mt-10 pt-8 border-t border-outline-variant/30">
                                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                    <div>
                                        <h3 class="font-headline-md text-headline-md text-on-surface font-bold">
                                            Đánh giá thực tế ({{ $tour->reviews ? $tour->reviews->count() : 0 }})
                                        </h3>
                                        <p class="text-sm text-on-surface-variant">Chia sẻ từ các du khách đã hoàn thành
                                            hành trình này</p>
                                    </div>
                                    <a href="{{ route('review', ['tour_id' => $tour->id]) }}"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold shadow-sm hover:opacity-90 transition">
                                        <span class="material-symbols-outlined text-[18px]">rate_review</span>
                                        <span>Viết đánh giá</span>
                                    </a>
                                </div>

                                @if ($tour->reviews && $tour->reviews->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach ($tour->reviews->take(6) as $rev)
                                            <div
                                                class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex flex-col justify-between">
                                                <div>
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                                                            @for ($s = 1; $s <= 5; $s++)
                                                                <i
                                                                    class="{{ $s <= round($rev->diem_danh_gia ?? 5) ? 'fas' : 'far' }} fa-star"></i>
                                                            @endfor
                                                        </div>
                                                        <span
                                                            class="text-xs font-bold text-green-700 bg-green-50 px-2 py-0.5 rounded-md">
                                                            {{ number_format((float) ($rev->diem_danh_gia ?? 5), 1) }}/5
                                                        </span>
                                                    </div>
                                                    <p class="text-sm text-gray-700 leading-relaxed mb-3">
                                                        "{{ $rev->binh_luan }}"</p>
                                                    @if (is_array($rev->hinh_anh) && count($rev->hinh_anh) > 0)
                                                        <div class="flex flex-wrap gap-2 mb-3">
                                                            @foreach (array_slice($rev->hinh_anh, 0, 4) as $revImg)
                                                                <img src="{{ \App\Models\TuaDuLich::resolveImageUrl($revImg) }}"
                                                                    alt="Ảnh đánh giá"
                                                                    class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                                <div
                                                    class="flex items-center justify-between pt-3 border-t border-gray-100 text-xs text-gray-500">
                                                    <span
                                                        class="font-bold text-gray-900">{{ $rev->ten_nguoi_danh_gia ?: 'Du khách Vĩnh Long' }}</span>
                                                    <span>{{ $rev->created_at ? $rev->created_at->format('d/m/Y') : '' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div
                                        class="bg-gray-50 rounded-2xl p-6 text-center text-sm text-gray-500 border border-gray-100">
                                        Chưa có đánh giá nào cho tour này. Hãy là người đầu tiên chia sẻ trải nghiệm của
                                        bạn!
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                    <!-- Cột phải: Sticky Sidebar (Booking Flow) -->
                    <div class="lg:col-span-4">
                        <div
                            class="rounded-3xl p-6 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] sticky top-28 border border-outline-variant/30 bg-surface/90 backdrop-blur-xl relative overflow-hidden group">

                            <!-- Premium Accent line -->
                            <div
                                class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary bg-[length:200%_auto] animate-[gradient_3s_ease_infinite]">
                            </div>

                            @php
                                $ticketTotal = (int) $tour->tong_gia_ve;
                                $travelTotal = (int) $tour->phi_di_chuyen;
                                $totalDistanceKm = (float) $tour->quang_duong_tong_km;
                                $seatCount = (int) $tour->so_cho_xe_chuan;
                                $travelPerPax = (int) $tour->phi_di_chuyen_moi_khach;
                                $userTourBookings = $userTourBookings ?? collect();
                                $bookedBookingsByDeparture = $userTourBookings->keyBy('id_lich_khoi_hanh');
                                $latestUserBooking = $userTourBookings->first();
                            @endphp

                            @if($latestUserBooking)
                                @php
                                    $latestDep = $latestUserBooking->departure;
                                    $latestPax = (int) $latestUserBooking->so_nguoi_lon + (int) $latestUserBooking->so_tre_em;
                                    $latestCode = '#PASS-' . str_pad((string) $latestUserBooking->id, 5, '0', STR_PAD_LEFT);
                                    $canAddMoreLatest = !$latestUserBooking->isBaoTour() && (int) ($latestDep?->so_cho_trong ?? 0) > 0;
                                @endphp
                                <div class="mb-5 mt-2 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-emerald-800">
                                            <i class="fas fa-check-circle text-emerald-600"></i>
                                            Bạn đã đặt tour này ({{ $latestCode }})
                                        </span>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-white text-emerald-700 border border-emerald-200">
                                            {{ $latestPax }} vé
                                        </span>
                                    </div>
                                    <p class="text-[12px] text-emerald-900 leading-snug">
                                        Ngày đi: <strong>{{ $latestDep?->ngay_khoi_hanh?->format('d/m/Y') ?? '--/--/----' }}</strong>
                                        • {{ $latestUserBooking->isBaoTour() ? 'Bao trọn tour' : 'Chung đoàn' }}
                                        • {{ $latestUserBooking->trang_thai === 'paid' ? 'Đã thanh toán 100%' : ($latestUserBooking->trang_thai === 'deposited' ? 'Đã cọc 20%' : 'Đã xác nhận') }}
                                    </p>
                                    <div class="flex flex-wrap gap-2 pt-0.5">
                                        <a href="{{ route('ticket', ['booking_id' => $latestUserBooking->id]) }}"
                                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition">
                                            Xem vé
                                        </a>
                                        <a href="{{ route('trip', ['booking_id' => $latestUserBooking->id]) }}"
                                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition">
                                            Lịch trình
                                        </a>
                                        @if($canAddMoreLatest)
                                            <a href="{{ route('checkout', ['tour_id' => $tour->id, 'add_to_booking_id' => $latestUserBooking->id]) }}"
                                                class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition">
                                                + Đặt thêm vé
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-col gap-1 pb-5 border-b border-outline-variant/30 mb-6 mt-2">
                                <span id="tour-price-caption"
                                    class="font-label-caps text-[11px] text-on-surface-variant uppercase tracking-[0.2em] font-bold">Giá
                                    khởi điểm từ</span>
                                <div class="flex items-end gap-1.5 flex-wrap">
                                    <span id="tour-price-display"
                                        class="text-4xl font-extrabold text-primary tracking-tight">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</span>
                                    <span id="tour-price-unit-label"
                                        class="text-sm text-on-surface-variant mb-1.5 font-medium">/ khách</span>
                                </div>
                            </div>

                            <!-- Booking Form -->
                            <form action="{{ route('checkout', ['tour_id' => $tour->id]) }}" method="POST"
                                class="flex flex-col gap-5" onsubmit="return prepareBookingSubmit(this)">
                                @csrf
                                <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                                <input type="hidden" name="hinh_thuc_dat" id="form-booking-mode" value="ghep_doan">
                                <input type="hidden" name="is_custom_date" id="form-is-custom-date" value="0">
                                <input type="hidden" name="departure_id" id="form-departure-id" value="">
                                <input type="hidden" name="ngay_khoi_hanh" id="form-ngay-khoi-hanh" value="">
                                <input type="hidden" name="seat_count" id="form-seat-count"
                                    value="{{ $seatCount }}">
                                <input type="hidden" name="pax_count" id="form-pax-count" value="1">
                                <input type="hidden" name="ai_price" id="form-ai-price" value="{{ $tour->gia_tong }}">
                                <input type="hidden" name="travel_fee" id="form-travel-fee" value="0">
                                <input type="hidden" name="itineraries_json" id="form-itineraries" value="">

                                <!-- Hình thức đặt tour -->
                                <div class="flex flex-col gap-2">
                                    <label class="font-label-md text-on-surface font-bold">Hình thức đặt tour</label>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <button type="button" id="btn-mode-ghep" onclick="setBookingMode('ghep_doan')"
                                            class="flex flex-col items-start gap-0.5 px-3.5 py-2.5 rounded-2xl border-2 border-primary bg-emerald-50/70 text-primary shadow-sm ring-2 ring-primary/15 transition-all cursor-pointer text-left">
                                            <span class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
                                                <span class="material-symbols-outlined text-[17px]">groups</span>
                                                <span>Chung đoàn</span>
                                            </span>
                                            <span class="text-[11px] opacity-80 font-medium whitespace-nowrap">Đặt vé lẻ
                                                theo chỗ</span>
                                        </button>
                                        <button type="button" id="btn-mode-bao" onclick="setBookingMode('bao_tour')"
                                            class="flex flex-col items-start gap-0.5 px-3.5 py-2.5 rounded-2xl border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary/40 hover:bg-gray-50 transition-all cursor-pointer text-left">
                                            <span class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
                                                <span class="material-symbols-outlined text-[17px]">directions_bus</span>
                                                <span>Bao tour</span>
                                            </span>
                                            <span class="text-[11px] opacity-80 font-medium whitespace-nowrap">Xe riêng cả
                                                đoàn</span>
                                        </button>
                                    </div>
                                    <div id="bao-tour-note"
                                        class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-[12px] text-amber-950 leading-snug">
                                        <strong class="text-amber-800">Bao xe riêng cho đoàn:</strong> Không ghép khách lạ.
                                        Tiền xe tính trọn gói 1 lần (HDV đã có sẵn trong giá tour); chỉ cộng phí giữ xe/bù
                                        ghế trống nếu đi ít hơn mức sàn 60% số chỗ.
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="font-label-md text-on-surface font-bold">Ngày khởi hành</label>

                                    {{-- Tạm thời ẩn chức năng Tự chọn ngày riêng khi Bao tour (do chưa quản lý lịch xe)
                                    <div id="bao-tour-date-mode" class="hidden grid grid-cols-2 gap-2 mb-1">
                                        <button type="button" id="btn-bao-date-scheduled" onclick="setBaoDateType('scheduled')"
                                            class="py-2 px-2.5 rounded-xl text-[11px] font-bold border border-primary bg-primary/10 text-primary transition-all cursor-pointer">
                                            Lịch trống sẵn
                                        </button>
                                        <button type="button" id="btn-bao-date-custom" onclick="setBaoDateType('custom')"
                                            class="py-2 px-2.5 rounded-xl text-[11px] font-bold border border-outline-variant/50 bg-surface-container-lowest text-on-surface-variant hover:text-on-surface transition-all cursor-pointer">
                                            + Tự chọn ngày riêng
                                        </button>
                                    </div>
                                    --}}

                                    <div id="scheduled-departure-wrapper" class="relative group cursor-pointer">
                                        <select id="ngay_khoi_hanh" onchange="onDepartureDateChange(this)"
                                            class="w-full bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/50 rounded-xl px-4 py-3.5 appearance-none text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 cursor-pointer transition-all">
                                            <option value="">Chọn ngày khởi hành...</option>
                                            @foreach ($tour->departures as $dep)
                                                @php
                                                    $depDateStr = \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format(
                                                        'Y-m-d',
                                                    );
                                                    $depDisplayDate = \Carbon\Carbon::parse(
                                                        $dep->ngay_khoi_hanh,
                                                    )->format('d/m/Y');
                                                    $isFullyEmpty = $dep->isFullyEmpty();
                                                    $bookedForDep = $bookedBookingsByDeparture->get($dep->id);
                                                    $bookedTag = $bookedForDep ? ' • [Đã đặt #PASS-' . str_pad((string) $bookedForDep->id, 5, '0', STR_PAD_LEFT) . ']' : '';
                                                    $groupLabel = "{$depDisplayDate} - Xe {$dep->tong_so_cho} chỗ (Còn {$dep->so_cho_trong} chỗ){$bookedTag}";
                                                    $privateLabel = $isFullyEmpty
                                                        ? "{$depDisplayDate} - Bao trọn xe {$dep->tong_so_cho} chỗ (Trống 100%)"
                                                        : "{$depDisplayDate} - Đã có khách ghép (Không thể bao){$bookedTag}";
                                                @endphp
                                                <option value="{{ $depDateStr }}" data-dep-id="{{ $dep->id }}"
                                                    data-seats="{{ max(1, (int) $dep->tong_so_cho) }}"
                                                    data-remaining="{{ (int) $dep->so_cho_trong }}"
                                                    data-fully-empty="{{ $isFullyEmpty ? '1' : '0' }}"
                                                    data-booked-id="{{ $bookedForDep?->id ?? '' }}"
                                                    data-booked-code="{{ $bookedForDep ? '#PASS-' . str_pad((string) $bookedForDep->id, 5, '0', STR_PAD_LEFT) : '' }}"
                                                    data-booked-pax="{{ $bookedForDep ? ((int) $bookedForDep->so_nguoi_lon + (int) $bookedForDep->so_tre_em) : 0 }}"
                                                    data-booked-bao="{{ $bookedForDep && $bookedForDep->isBaoTour() ? '1' : '0' }}"
                                                    data-add-url="{{ $bookedForDep && !$bookedForDep->isBaoTour() ? route('checkout', ['tour_id' => $tour->id, 'add_to_booking_id' => $bookedForDep->id]) : '' }}"
                                                    data-ticket-url="{{ $bookedForDep ? route('ticket', ['booking_id' => $bookedForDep->id]) : '' }}"
                                                    data-group-label="{{ $groupLabel }}"
                                                    data-private-label="{{ $privateLabel }}">
                                                    {{ $groupLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span
                                            class="material-symbols-outlined absolute right-4 top-3.5 text-on-surface-variant pointer-events-none group-hover:text-primary transition-colors">calendar_month</span>
                                    </div>

                                    <div id="already-booked-date-alert" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 space-y-2">
                                        <p id="already-booked-date-text" class="leading-snug"></p>
                                        <div class="flex flex-wrap gap-2">
                                            <a id="already-booked-add-link" href="#" class="hidden px-2.5 py-1 rounded-lg bg-emerald-700 text-white font-bold text-[11px] hover:bg-emerald-800 transition">+ Đặt thêm vé vào đơn này</a>
                                            <a id="already-booked-ticket-link" href="#" class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-amber-900 font-bold text-[11px] hover:bg-amber-100 transition">Xem vé đã đặt</a>
                                        </div>
                                    </div>

                                    {{-- Tạm thời ẩn form tự chọn ngày riêng & chọn cỡ xe khi Bao tour (do chưa quản lý lịch xe)
                                    <div id="custom-private-date-wrapper" class="hidden flex-col gap-2.5 p-3 rounded-xl bg-surface-container-low border border-outline-variant/40">
                                        <div class="flex flex-col gap-1">
                                            <label for="custom_private_date" class="text-[11px] font-semibold text-on-surface-variant">Chọn ngày khởi hành riêng của đoàn</label>
                                            <input type="date" id="custom_private_date"
                                                min="{{ date('Y-m-d') }}"
                                                value="{{ now()->addDays(3)->format('Y-m-d') }}"
                                                onchange="onCustomPrivateDateChange()"
                                                class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-3.5 py-2.5 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50">
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label for="custom_private_seats" class="text-[11px] font-semibold text-on-surface-variant">Loại xe riêng theo quy mô đoàn</label>
                                            <select id="custom_private_seats" onchange="onCustomPrivateSeatsChange(this)"
                                                class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-3.5 py-2.5 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50">
                                                @foreach ([7, 16, 29, 45] as $seatOpt)
                                                    <option value="{{ $seatOpt }}" {{ $seatOpt === ($seatCount === 7 || $seatCount === 29 || $seatOpt === 45 ? $seatCount : 16) ? 'selected' : '' }}>
                                                        Xe riêng {{ $seatOpt }} chỗ (Tối đa {{ $seatOpt }} khách)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    --}}
                                </div>

                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between">
                                        <label class="font-label-md text-on-surface font-bold">Số lượng khách</label>
                                        <span id="pax-limit-hint" class="text-[11px] text-on-surface-variant"></span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-2.5">
                                        <span class="text-sm text-on-surface font-medium">Người lớn</span>
                                        <div class="flex items-center gap-3">
                                            <button type="button" id="btn-decrease-pax"
                                                class="w-8 h-8 rounded-full bg-surface shadow-sm border border-outline-variant/50 flex items-center justify-center text-on-surface-variant hover:bg-primary hover:text-on-primary hover:border-primary transition-all">-</button>
                                            <span id="pax-count"
                                                class="text-lg font-bold text-on-surface w-6 text-center">1</span>
                                            <button type="button" id="btn-increase-pax"
                                                class="w-8 h-8 rounded-full bg-surface shadow-sm border border-outline-variant/50 flex items-center justify-center text-on-surface-variant hover:bg-primary hover:text-on-primary hover:border-primary transition-all">+</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div
                                    class="mt-2 p-4 rounded-2xl bg-gradient-to-br from-surface-container-lowest to-surface-container-low border border-outline-variant/30 flex flex-col gap-3">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-on-surface-variant font-bold">Giá tour (<span
                                                id="summary-pax">1</span> khách):</span>
                                        <span class="font-bold text-on-surface"
                                            id="summary-base-price">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</span>
                                    </div>

                                    <div class="flex flex-col gap-2 my-1">
                                        <div
                                            class="flex justify-between items-center text-[13px] text-on-surface-variant pl-3 border-l-[3px] border-tertiary/40">
                                            <span id="summary-travel-label">Phí di chuyển
                                                ({{ number_format($totalDistanceKm, 1) }} km ×
                                                {{ number_format($tour->don_gia_di_chuyen_km, 0, ',', '.') }}đ/km =
                                                {{ number_format($travelTotal, 0, ',', '.') }}đ ÷ {{ $seatCount }}
                                                chỗ)</span>
                                            <span id="summary-travel-price"
                                                class="font-medium">{{ number_format($travelPerPax, 0, ',', '.') }}đ</span>
                                        </div>
                                        <div
                                            class="flex justify-between items-center text-[13px] text-on-surface-variant pl-3 border-l-[3px] border-primary/40">
                                            <span>Phí dịch vụ mặc định</span>
                                            <span id="summary-fixed-price"
                                                class="font-medium">{{ number_format($tour->gia_co_ban, 0, ',', '.') }}đ</span>
                                        </div>
                                        <div
                                            class="flex justify-between items-center text-[13px] text-on-surface-variant pl-3 border-l-[3px] border-secondary/40">
                                            <span>Vé tham quan (Tự động tính)</span>
                                            <span id="summary-ticket-price"
                                                class="font-medium">{{ number_format($ticketTotal, 0, ',', '.') }}đ</span>
                                        </div>
                                        <div id="summary-empty-seat-row"
                                            class="hidden justify-between items-center text-[13px] text-on-surface-variant pl-3 border-l-[3px] border-secondary/70">
                                            <span id="summary-empty-seat-label">Phí giữ xe / bù ghế trống</span>
                                            <span id="summary-empty-seat-price" class="font-medium">0đ</span>
                                        </div>
                                    </div>

                                    <div class="h-[1px] w-full bg-outline-variant/30 my-1"></div>

                                    <div class="flex justify-between items-end">
                                        <span class="font-bold text-on-surface">Tổng thanh toán:</span>
                                        <span class="text-2xl font-extrabold text-primary"
                                            id="summary-total">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</span>
                                    </div>
                                </div>

                                <button type="submit" data-loading-text="Đang chuyển sang thanh toán..."
                                    class="w-full py-4 bg-gradient-to-r from-primary to-[#0047b3] hover:from-[#0047b3] hover:to-primary bg-[length:200%_auto] text-on-primary text-base font-bold rounded-xl shadow-[0_10px_20px_-10px_rgba(0,100,255,0.4)] transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    Đặt Tour Ngay
                                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                                </button>

                                <div class="flex items-center justify-center gap-6 mt-1">
                                    <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant font-medium">
                                        <span
                                            class="material-symbols-outlined text-[16px] text-tertiary">verified_user</span>
                                        Bảo mật 100%
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[11px] text-on-surface-variant font-medium">
                                        <span
                                            class="material-symbols-outlined text-[16px] text-secondary">support_agent</span>
                                        Hỗ trợ 24/7
                                    </div>
                                </div>
                            </form>

                            <!-- Tùy biến Lịch trình thông minh (chỉ khả dụng khi chọn Bao tour) -->
                            <div id="smart-customize-ghep-note"
                                class="mt-8 pt-6 border-t border-outline-variant/30 flex items-start gap-2.5 text-xs text-on-surface-variant leading-relaxed">
                                <span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-0.5">route</span>
                                <span>Tùy biến lịch trình thông minh chỉ áp dụng khi bạn chọn hình thức <strong>Bao tour (Xe riêng)</strong>.</span>
                            </div>
                            <div id="smart-customize-section" class="hidden mt-8 pt-6 border-t border-outline-variant/30">
                                <h4 class="text-sm font-bold text-on-surface mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary text-[20px]">route</span>
                                    Tùy Biến Lịch Trình Thông Minh
                                </h4>
                                <p class="text-[13px] text-on-surface-variant mb-4 leading-relaxed">
                                    Bạn có thể thêm bớt điểm đến. Thuật toán định tuyến sẽ tự động thiết kế lại cung đường
                                    và
                                    tính toán lại chi phí khớp 100% với thực tế!
                                </p>
                                <button type="button" id="toggle-edit-mode"
                                    class="w-full py-3 bg-secondary/10 hover:bg-secondary/20 text-secondary text-sm font-bold rounded-xl transition-all flex items-center justify-center gap-2 border border-secondary/20 hover:border-secondary/30 cursor-pointer">
                                    <span class="material-symbols-outlined text-[18px]">tune</span>
                                    <span id="edit-mode-text">Tùy biến lịch trình thông minh</span>
                                </button>
                            </div>
                        </div>

                        <script>
                            function prepareBookingSubmit(form) {
                                const bookingMode = document.getElementById('form-booking-mode')?.value || 'ghep_doan';
                                const isCustomDate = document.getElementById('form-is-custom-date')?.value === '1';

                                if (bookingMode === 'bao_tour' && isCustomDate) {
                                    const customDateVal = document.getElementById('custom_private_date')?.value;
                                    if (!customDateVal) {
                                        showNotification('Vui lòng chọn ngày khởi hành riêng cho đoàn!', 'error');
                                        return false;
                                    }
                                    document.getElementById('form-ngay-khoi-hanh').value = customDateVal;
                                    document.getElementById('form-departure-id').value = '';
                                } else {
                                    const selectEl = document.getElementById('ngay_khoi_hanh');
                                    const selectedOpt = selectEl && selectEl.options ? selectEl.options[selectEl.selectedIndex] : null;
                                    if (!selectEl || !selectEl.value) {
                                        showNotification('Vui lòng chọn ngày khởi hành!', 'error');
                                        return false;
                                    }
                                    if (bookingMode === 'bao_tour' && selectedOpt?.dataset.fullyEmpty !== '1') {
                                        showNotification(
                                            'Lịch này đã có khách đặt ghép. Vui lòng chọn lịch trống 100% hoặc tự chọn ngày khởi hành riêng!',
                                            'error'
                                        );
                                        return false;
                                    }
                                    document.getElementById('form-ngay-khoi-hanh').value = selectEl.value;
                                    document.getElementById('form-departure-id').value = selectedOpt?.dataset.depId || '';
                                }

                                document.getElementById('form-pax-count').value = parseInt(document.getElementById('pax-count').innerText,
                                    10) || 1;
                                document.getElementById('form-seat-count').value = currentSeatCount;
                                document.getElementById('form-ai-price').value = currentAiTotal;
                                document.getElementById('form-travel-fee').value = bookingMode === 'bao_tour' ? currentTravelTotal : 0;
                                document.getElementById('form-itineraries').value = bookingMode === 'bao_tour'
                                    ? JSON.stringify(itineraries)
                                    : '';

                                return true;
                            }
                        </script>

                    </div>
                </div>

            </div>
    </div>
    </section>
    </div>

    <!-- Modal Thêm Địa Điểm -->
    <div id="add-destination-modal"
        class="fixed inset-0 bg-slate-900/50 z-[100] hidden items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg rounded-3xl p-6 shadow-2xl border border-slate-200 max-h-[82vh] flex flex-col">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-lg text-slate-900 font-extrabold">Thêm địa điểm vào lịch trình</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ưu tiên gợi ý các điểm gần nhất với chặng trước đó</p>
                </div>
                <button type="button" id="close-modal"
                    class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition cursor-pointer">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
            <div class="overflow-y-auto flex flex-col gap-2.5 pr-1" id="destinations-list">
                <!-- Mapped via JS -->
            </div>
        </div>
    </div>

    <script>
        // Dữ liệu từ Backend
        const FALLBACK_IMAGE_URL = @json(asset('images/vinh_long_sunset.jpg'));
        const ASSET_BASE_URL = @json(rtrim(asset(''), '/'));
        const LEAFLET_IMAGES_PATH = @json(rtrim(asset('vendor/leaflet/images'), '/') . '/');

        function resolveMediaUrl(rawUrl, fallbackUrl = FALLBACK_IMAGE_URL) {
            if (!rawUrl || typeof rawUrl !== 'string') return fallbackUrl;
            const trimmed = rawUrl.trim();
            if (!trimmed || trimmed.includes('photo-1616782298715-db14e7a83dcc')) {
                return fallbackUrl;
            }
            const localHostMatch = trimmed.match(/^https?:\/\/(127\.0\.0\.1|localhost)(:\d+)?(\/.*)$/i);
            if (localHostMatch && localHostMatch[3]) {
                return ASSET_BASE_URL + localHostMatch[3];
            }
            if (/^(https?:)?\/\//i.test(trimmed) || trimmed.startsWith('data:')) {
                return trimmed;
            }
            return ASSET_BASE_URL + '/' + trimmed.replace(/^\/+/, '');
        }

        function attachImageTimeouts(root = document) {
            const imgs = root.querySelectorAll('img[data-fallback-img="1"]');
            imgs.forEach(img => {
                if (img.dataset.fallbackBound === '1') return;
                img.dataset.fallbackBound = '1';
                const currentSrc = img.getAttribute('src') || '';
                if (!currentSrc || currentSrc === FALLBACK_IMAGE_URL) return;

                const timerId = setTimeout(() => {
                    if (!img.complete || img.naturalWidth === 0) {
                        img.src = FALLBACK_IMAGE_URL;
                    }
                }, 3500);

                img.addEventListener('load', () => clearTimeout(timerId), {
                    once: true
                });
                img.addEventListener('error', () => {
                    clearTimeout(timerId);
                    if (img.src !== FALLBACK_IMAGE_URL) {
                        img.src = FALLBACK_IMAGE_URL;
                    }
                }, {
                    once: true
                });
            });
        }

        const TRANSPORT_PRICE_PER_KM = {{ (int) $tour->don_gia_di_chuyen_km }};
        const DEFAULT_SEAT_COUNT = {{ (int) $seatCount }};
        const PRIVATE_MIN_FILL_RATIO = {{ \App\Models\TuaDuLich::PRIVATE_MIN_FILL_RATIO }};
        const PRIVATE_GUIDE_FEE = {{ (int) $tour->phiHdvDoanRieng() }};
        const PRIVATE_EMPTY_SEAT_UNIT_FEE = {{ (int) $tour->phiBuMotGheTrong() }};
        const allDestinations = @json($allDestinations);
        const INITIAL_ITINERARIES = @json($tour->itineraries);
        let itineraries = JSON.parse(JSON.stringify(INITIAL_ITINERARIES));
        let editMode = false;
        let activeItineraryIdForAdd = null;
        let bookingMode = 'ghep_doan';
        let baoDateType = 'scheduled';
        let currentSeatCount = DEFAULT_SEAT_COUNT;
        let currentMaxPax = DEFAULT_SEAT_COUNT;
        let currentAiTotal = {{ (int) $tour->gia_tong }};
        let currentTicketTotal = {{ (int) $ticketTotal }};
        let currentTravelTotal = {{ (int) $travelTotal }};
        let currentTravelDistanceKm = {{ (float) $totalDistanceKm }};

        function syncDateOptionsForMode() {
            const selectEl = document.getElementById('ngay_khoi_hanh');
            if (!selectEl) return;

            Array.from(selectEl.options).forEach(opt => {
                if (!opt.value) return;
                if (bookingMode === 'bao_tour') {
                    opt.textContent = opt.dataset.privateLabel || opt.textContent;
                    const canCharter = opt.dataset.fullyEmpty === '1';
                    opt.disabled = !canCharter;
                } else {
                    opt.textContent = opt.dataset.groupLabel || opt.textContent;
                    const rem = parseInt(opt.dataset.remaining || '0', 10);
                    opt.disabled = rem <= 0;
                }
            });

            if (bookingMode === 'bao_tour' && selectEl.value) {
                const chosen = selectEl.options[selectEl.selectedIndex];
                if (chosen && chosen.disabled) {
                    selectEl.value = '';
                }
            }
        }

        function syncSmartCustomizeAvailability() {
            const section = document.getElementById('smart-customize-section');
            const ghepNote = document.getElementById('smart-customize-ghep-note');
            const isBao = bookingMode === 'bao_tour';
            if (section) {
                section.classList.toggle('hidden', !isBao);
            }
            if (ghepNote) {
                ghepNote.classList.toggle('hidden', isBao);
            }
            if (!isBao) {
                if (editMode) {
                    editMode = false;
                    const toggleBtn = document.getElementById('toggle-edit-mode');
                    const btnText = document.getElementById('edit-mode-text');
                    const badge = document.getElementById('ai-status-badge');
                    const badgeText = document.getElementById('ai-status-text');
                    if (btnText) btnText.innerText = "Tùy biến lịch trình thông minh";
                    toggleBtn?.classList.replace('bg-primary', 'bg-secondary/10');
                    toggleBtn?.classList.replace('text-on-primary', 'text-secondary');
                    badge?.classList.replace('bg-error/10', 'bg-primary/10');
                    badge?.classList.replace('text-error', 'text-primary');
                    if (badgeText) badgeText.innerText = "Smart Routing Enabled";
                }
                itineraries = JSON.parse(JSON.stringify(INITIAL_ITINERARIES));
                if (typeof recalculateAllTourRouting === 'function') {
                    recalculateAllTourRouting(false, true);
                } else if (typeof renderItinerary === 'function') {
                    renderItinerary();
                }
            }
        }

        function setBookingMode(mode) {
            bookingMode = mode === 'bao_tour' ? 'bao_tour' : 'ghep_doan';
            document.getElementById('form-booking-mode').value = bookingMode;

            const btnGhep = document.getElementById('btn-mode-ghep');
            const btnBao = document.getElementById('btn-mode-bao');
            const baoNote = document.getElementById('bao-tour-note');

            document.getElementById('form-is-custom-date').value = '0';

            const activeModeClass =
                'flex flex-col items-start gap-0.5 px-3.5 py-2.5 rounded-2xl border-2 border-primary bg-emerald-50/70 text-primary shadow-sm ring-2 ring-primary/15 transition-all cursor-pointer text-left';
            const inactiveModeClass =
                'flex flex-col items-start gap-0.5 px-3.5 py-2.5 rounded-2xl border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary/40 hover:bg-gray-50 transition-all cursor-pointer text-left';

            if (bookingMode === 'bao_tour') {
                btnGhep.className = inactiveModeClass;
                btnBao.className = activeModeClass;
                baoNote?.classList.remove('hidden');

                syncDateOptionsForMode();
                // Tạm thời chỉ dùng lịch có sẵn trống 100% khi Bao tour (chưa bật tự chọn ngày riêng):
                // setBaoDateType(hasEmptyScheduled ? 'scheduled' : 'custom');
                setBaoDateType('scheduled');
            } else {
                btnGhep.className = activeModeClass;
                btnBao.className = inactiveModeClass;
                baoNote?.classList.add('hidden');
                syncDateOptionsForMode();
                onDepartureDateChange(document.getElementById('ngay_khoi_hanh'));
            }
            syncSmartCustomizeAvailability();
        }

        function setBaoDateType(type) {
            // Tạm thời khóa chế độ 'custom' (tự chọn ngày riêng) khi chưa quản lý được lịch xe
            baoDateType = 'scheduled';
            document.getElementById('form-is-custom-date').value = '0';
            onDepartureDateChange(document.getElementById('ngay_khoi_hanh'));
        }

        /* Tạm thời comment hàm xử lý ngày riêng tự chọn khi Bao tour:
        function onCustomPrivateDateChange() {
            const dateVal = document.getElementById('custom_private_date')?.value || '';
            document.getElementById('form-ngay-khoi-hanh').value = dateVal;
            document.getElementById('form-departure-id').value = '';
        }

        function onCustomPrivateSeatsChange(selectEl) {
            const seats = parseInt(selectEl?.value || '16', 10) || 16;
            currentSeatCount = seats;
            currentMaxPax = seats;
            if (typeof paxCount !== 'undefined' && paxCount > currentMaxPax) {
                paxCount = currentMaxPax;
                const spanEl = document.getElementById('pax-count');
                if (spanEl) spanEl.innerText = paxCount;
            }
            if (typeof calcOrder === 'function') calcOrder();
        }
        */

        function onDepartureDateChange(selectEl) {
            const opt = selectEl && selectEl.options ? selectEl.options[selectEl.selectedIndex] : null;
            const seats = opt ? parseInt(opt.dataset.seats || '0', 10) : 0;
            const rem = opt ? parseInt(opt.dataset.remaining || '0', 10) : 0;
            currentSeatCount = seats > 0 ? seats : DEFAULT_SEAT_COUNT;
            currentMaxPax = bookingMode === 'bao_tour' ?
                currentSeatCount :
                (rem > 0 ? rem : currentSeatCount);

            document.getElementById('form-ngay-khoi-hanh').value = opt?.value || '';
            document.getElementById('form-departure-id').value = opt?.dataset.depId || '';

            const alertBox = document.getElementById('already-booked-date-alert');
            const alertText = document.getElementById('already-booked-date-text');
            const addLink = document.getElementById('already-booked-add-link');
            const ticketLink = document.getElementById('already-booked-ticket-link');
            if (alertBox && opt && opt.dataset.bookedId) {
                alertBox.classList.remove('hidden');
                const code = opt.dataset.bookedCode || '';
                const bPax = opt.dataset.bookedPax || '1';
                const isBao = opt.dataset.bookedBao === '1';
                if (alertText) {
                    alertText.innerHTML = isBao
                        ? `Bạn đã <strong>bao trọn tour</strong> ngày này (đơn <strong>${code}</strong>).`
                        : `Bạn đã đặt <strong>${bPax} vé</strong> cho ngày này (đơn <strong>${code}</strong>). Bạn có thể đặt thêm vé trực tiếp vào đơn này thay vì tạo đơn trùng.`;
                }
                if (addLink) {
                    if (!isBao && opt.dataset.addUrl && rem > 0) {
                        addLink.href = opt.dataset.addUrl;
                        addLink.classList.remove('hidden');
                    } else {
                        addLink.classList.add('hidden');
                    }
                }
                if (ticketLink && opt.dataset.ticketUrl) {
                    ticketLink.href = opt.dataset.ticketUrl;
                }
            } else if (alertBox) {
                alertBox.classList.add('hidden');
            }

            if (typeof paxCount !== 'undefined' && paxCount > currentMaxPax) {
                paxCount = Math.max(1, currentMaxPax);
                const spanEl = document.getElementById('pax-count');
                if (spanEl) spanEl.innerText = paxCount;
            }
            if (typeof calcOrder === 'function') calcOrder();
        }

        function updateTotalPrice() {
            const baseTourPrice = {{ (int) $tour->gia_co_ban }};
            let ticketCost = 0;
            let travelCost = 0;
            let totalKm = 0;
            let prevLat = STARTING_POINT.vi_do;
            let prevLng = STARTING_POINT.kinh_do;

            itineraries.forEach(it => {
                (it.activities || []).forEach(act => {
                    if (act.destination && act.destination.gia_ve) {
                        ticketCost += parseInt(act.destination.gia_ve);
                    }

                    let legKm = 0;
                    if (act._pricingDistanceKm != null && !Number.isNaN(Number(act._pricingDistanceKm))) {
                        legKm = Number(act._pricingDistanceKm);
                        if (act.destination && act.destination.vi_do != null && act.destination.kinh_do !=
                            null) {
                            prevLat = parseFloat(act.destination.vi_do);
                            prevLng = parseFloat(act.destination.kinh_do);
                        }
                    } else if (act.destination && act.destination.vi_do != null && act.destination
                        .kinh_do != null) {
                        const curLat = parseFloat(act.destination.vi_do);
                        const curLng = parseFloat(act.destination.kinh_do);
                        legKm = calculateHaversineKm(prevLat, prevLng, curLat, curLng);
                        prevLat = curLat;
                        prevLng = curLng;
                    } else {
                        legKm = 2.0;
                    }

                    const legFee = Math.round(legKm * TRANSPORT_PRICE_PER_KM);
                    totalKm += legKm;
                    travelCost += legFee;
                });
            });

            const perPaxTravel = Math.round(travelCost / Math.max(1, currentSeatCount));
            const total = baseTourPrice + ticketCost + perPaxTravel;
            currentAiTotal = total;
            currentTicketTotal = ticketCost;
            currentTravelTotal = travelCost;
            currentTravelDistanceKm = Math.round(totalKm * 10) / 10;

            // Re-calculate the booking order summary & top price banner
            if (typeof calcOrder === 'function') calcOrder();
        }

        // Hàm tính khoảng cách quãng đường giữa 2 điểm (Haversine * 1.25, đồng bộ với backend)
        function calculateHaversineKm(lat1, lon1, lat2, lon2) {
            if (lat1 == null || lon1 == null || lat2 == null || lon2 == null) return 0;
            const R = 6371; // Bán kính trái đất (km)
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const rawKm = R * c;
            if (rawKm < 0.01) return 0;
            return Math.max(0.8, Math.round(rawKm * 1.25 * 10) / 10); // Hệ số uốn lượn đường sông/đường bộ miền Tây 1.25x
        }

        // Cập nhật lại toàn bộ thời gian của một ngày (AI Routing OSM)
        async function getOsrmDuration(lat1, lon1, lat2, lon2) {
            if (!lat1 || !lon1 || !lat2 || !lon2) return 0;
            try {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 3000);
                const url =
                    `https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=false`;
                const response = await fetch(url, {
                    signal: controller.signal
                });
                clearTimeout(timeoutId);
                const data = await response.json();
                if (data.code === "Ok" && data.routes && data.routes.length > 0) {
                    return Math.round(data.routes[0].duration / 60); // minutes
                }
            } catch (error) {
                // Fallback Haversine nếu OSRM lỗi hoặc quá thời gian
            }
            const dist = calculateHaversineKm(lat1, lon1, lat2, lon2);
            return Math.max(15, Math.round((dist / 35) * 60));
        }

        const STARTING_POINT = {
            ten: "Điểm xuất phát (9.922, 106.347)",
            vi_do: 9.922,
            kinh_do: 106.347
        };

        let mapInstance = null;
        let mapLayers = [];

        // Lấy điểm xuất phát của một ngày (Ngày 1 từ Bến tàu Vĩnh Long, các ngày sau nối tiếp điểm cuối của ngày trước)
        function getDayStartPoint(itineraryIndex) {
            for (let d = itineraryIndex - 1; d >= 0; d--) {
                const prevActs = itineraries[d]?.activities || [];
                for (let a = prevActs.length - 1; a >= 0; a--) {
                    const dest = prevActs[a]?.destination;
                    if (dest && dest.vi_do && dest.kinh_do) {
                        return {
                            ten: dest.ten,
                            vi_do: parseFloat(dest.vi_do),
                            kinh_do: parseFloat(dest.kinh_do)
                        };
                    }
                }
            }
            return STARTING_POINT;
        }

        // Thuật toán sắp xếp chuỗi điểm đến liên tục (Từ điểm xuất phát -> Điểm 1 gần nhất -> Điểm 2 gần Điểm 1 nhất -> Điểm 3 gần Điểm 2 nhất...)
        function sortActivitiesByShortestRoute(activities, startPoint = STARTING_POINT) {
            if (!activities || activities.length <= 1) return activities || [];

            const withCoords = [];
            const withoutCoords = [];

            activities.forEach(act => {
                if (act.destination && act.destination.vi_do && act.destination.kinh_do) {
                    withCoords.push(act);
                } else {
                    withoutCoords.push(act);
                }
            });

            if (withCoords.length <= 1) {
                return [...withCoords, ...withoutCoords];
            }

            const ordered = [];
            const remaining = [...withCoords];
            let curLat = parseFloat(startPoint.vi_do);
            let curLng = parseFloat(startPoint.kinh_do);

            while (remaining.length > 0) {
                let nearestIdx = 0;
                let minDist = Infinity;

                for (let i = 0; i < remaining.length; i++) {
                    const dLat = parseFloat(remaining[i].destination.vi_do);
                    const dLng = parseFloat(remaining[i].destination.kinh_do);
                    const dist = calculateHaversineKm(curLat, curLng, dLat, dLng);
                    if (dist < minDist) {
                        minDist = dist;
                        nearestIdx = i;
                    }
                }

                const picked = remaining.splice(nearestIdx, 1)[0];
                ordered.push(picked);
                curLat = parseFloat(picked.destination.vi_do);
                curLng = parseFloat(picked.destination.kinh_do);
            }

            return [...ordered, ...withoutCoords];
        }

        // Gọi OSRM cho từng nhánh nối tiếp: từ Điểm (k-1) -> Điểm (k) (Tuyệt đối không quay lại điểm xuất phát)
        async function fetchLegRoute(fromPoint, toPoint) {
            if (!fromPoint || !toPoint) return null;
            const coordStr =
                `${parseFloat(fromPoint.kinh_do)},${parseFloat(fromPoint.vi_do)};${parseFloat(toPoint.kinh_do)},${parseFloat(toPoint.vi_do)}`;
            try {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 4000);
                const url =
                    `https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson`;
                const response = await fetch(url, {
                    signal: controller.signal
                });
                clearTimeout(timeoutId);
                const data = await response.json();
                if (data.code === "Ok" && data.routes && data.routes.length > 0) {
                    return data.routes[0];
                }
            } catch (error) {
                console.warn("OSRM Leg Route Fallback:", error);
            }
            return null;
        }

        // Tính toán chuỗi nhánh liên hoàn cho toàn bộ Tour: XP -> #1 -> #2 -> #3 -> ... -> #N
        // preserveSavedPricing = true khi tải trang lần đầu để giữ giá đồng nhất với Trang chủ & DB ($tour->gia_tong)
        async function recalculateAllTourRouting(reSortAll = false, preserveSavedPricing = !reSortAll) {
            if (reSortAll) {
                const dayCounts = itineraries.map(it => (it.activities || []).length);
                const allActs = [];
                itineraries.forEach(it => {
                    (it.activities || []).forEach(a => allActs.push(a));
                });
                const sortedAll = sortActivitiesByShortestRoute(allActs, STARTING_POINT);
                let offset = 0;
                itineraries.forEach((it, idx) => {
                    const take = dayCounts[idx] || 0;
                    it.activities = sortedAll.slice(offset, offset + take);
                    offset += take;
                });
            }

            let prevStop = {
                label: 'XP',
                ten: STARTING_POINT.ten,
                vi_do: parseFloat(STARTING_POINT.vi_do),
                kinh_do: parseFloat(STARTING_POINT.kinh_do)
            };
            let globalOrder = 0;

            for (let d = 0; d < itineraries.length; d++) {
                let activities = itineraries[d].activities || [];
                let currentClockMins = 8 * 60;

                for (let i = 0; i < activities.length; i++) {
                    let act = activities[i];
                    globalOrder++;
                    act._globalOrder = globalOrder;
                    act._fromPoint = {
                        ...prevStop
                    };

                    const hasSavedMoveMins = preserveSavedPricing && Number(act.thoi_gian_di_chuyen_phut) > 0;
                    const hasSavedClock = preserveSavedPricing && Boolean(act.gio_bat_dau) && Boolean(act.gio_ket_thuc);

                    if (act.destination && act.destination.vi_do != null && act.destination.kinh_do != null) {
                        const destLat = parseFloat(act.destination.vi_do);
                        const destLng = parseFloat(act.destination.kinh_do);
                        const curPoint = {
                            label: `#${globalOrder}`,
                            ten: act.destination.ten,
                            vi_do: destLat,
                            kinh_do: destLng
                        };
                        act._toPoint = curPoint;

                        const haversineDistKm = calculateHaversineKm(prevStop.vi_do, prevStop.kinh_do, curPoint.vi_do,
                            curPoint.kinh_do);
                        const legRoute = await fetchLegRoute(prevStop, curPoint);
                        if (legRoute && legRoute.geometry) {
                            act.legGeometry = legRoute.geometry;
                            act.khoang_cach_km = (legRoute.distance / 1000).toFixed(1);
                            act._pricingDistanceKm = preserveSavedPricing ? haversineDistKm : parseFloat(act
                                .khoang_cach_km);
                            if (!hasSavedMoveMins) {
                                act.thoi_gian_di_chuyen_phut = haversineDistKm <= 0 ? 0 : Math.max(10, Math.round(
                                    legRoute.duration / 60));
                            }
                        } else {
                            act.legGeometry = null;
                            act.khoang_cach_km = haversineDistKm.toFixed(1);
                            act._pricingDistanceKm = haversineDistKm;
                            if (!hasSavedMoveMins) {
                                act.thoi_gian_di_chuyen_phut = haversineDistKm <= 0 ? 0 : Math.max(10, Math.round((
                                    haversineDistKm / 35) * 60));
                            }
                        }

                        // Điểm kết thúc của Nhánh này trở thành điểm bắt đầu của Nhánh kế tiếp!
                        prevStop = curPoint;
                    } else {
                        act.legGeometry = null;
                        act.khoang_cach_km = "2.0";
                        act._pricingDistanceKm = 2.0;
                        if (!hasSavedMoveMins) {
                            act.thoi_gian_di_chuyen_phut = 15;
                        }
                    }

                    if (!hasSavedClock) {
                        let durationMins = Number(act._customDurationMins) > 0 ? Number(act._customDurationMins) : 120;
                        if (!(Number(act._customDurationMins) > 0) && act.gio_ket_thuc && act.gio_bat_dau) {
                            let [eh, em] = act.gio_ket_thuc.split(':');
                            let [sh, sm] = act.gio_bat_dau.split(':');
                            let diff = (parseInt(eh) * 60 + parseInt(em)) - (parseInt(sh) * 60 + parseInt(sm));
                            if (diff > 0) durationMins = diff;
                        }

                        if (i > 0) {
                            currentClockMins += (parseInt(act.thoi_gian_di_chuyen_phut) || 15);
                        }

                        let clampedStartMins = Math.min(23 * 60 + 50, currentClockMins);
                        let startH = String(Math.floor(clampedStartMins / 60)).padStart(2, '0');
                        let startM = String(clampedStartMins % 60).padStart(2, '0');
                        act.gio_bat_dau = `${startH}:${startM}:00`;

                        let endClockMins = Math.min(23 * 60 + 59, clampedStartMins + durationMins);
                        let endH = String(Math.floor(endClockMins / 60)).padStart(2, '0');
                        let endM = String(endClockMins % 60).padStart(2, '0');
                        act.gio_ket_thuc = `${endH}:${endM}:00`;

                        currentClockMins = endClockMins;
                    }
                }
            }
        }

        async function recalculateRouting(itineraryIndex) {
            await recalculateAllTourRouting(true, false);
        }

        function escapeItineraryHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        window.toggleDayDescription = function(dayIndex) {
            const descEl = document.getElementById(`day-desc-${dayIndex}`);
            const btnEl = document.getElementById(`day-desc-btn-${dayIndex}`);
            if (!descEl || !btnEl) return;
            const isCollapsed = descEl.classList.contains('line-clamp-3');
            if (isCollapsed) {
                descEl.classList.remove('line-clamp-3');
                btnEl.innerHTML = '<span>Thu gọn</span> <i class="fas fa-chevron-up text-[10px]"></i>';
            } else {
                descEl.classList.add('line-clamp-3');
                btnEl.innerHTML = '<span>Xem thêm mô tả</span> <i class="fas fa-chevron-down text-[10px]"></i>';
            }
        };

        // Render Lịch trình
        function renderItinerary() {
            const container = document.getElementById('itinerary-container');
            container.innerHTML = '';

            if (itineraries.length === 0) {
                container.innerHTML = `<p class="text-slate-500 italic">Đang cập nhật lịch trình...</p>`;
                return;
            }

            let globalOrder = 0;

            itineraries.forEach((itinerary, iIndex) => {
                const activities = Array.isArray(itinerary.activities) ? itinerary.activities : [];
                const dayNum = itinerary.ngay_thu ?? (iIndex + 1);
                const dayTitle = escapeItineraryHtml(itinerary.tieu_de || `Ngày ${dayNum}`);
                const dayDescRaw = String(itinerary.mo_ta || '').trim();
                const dayDesc = escapeItineraryHtml(dayDescRaw);
                const isLongDesc = dayDescRaw.length > 180 || dayDescRaw.includes('\n');

                let dayTotalKm = 0;
                activities.forEach(act => {
                    const km = parseFloat(act.khoang_cach_km || 0);
                    if (Number.isFinite(km) && km > 0) dayTotalKm += km;
                });

                let dayHtml = `
            <div class="bg-white rounded-3xl shadow-sm border ${editMode ? 'border-emerald-500 ring-2 ring-emerald-500/15' : 'border-slate-200/80'} overflow-hidden transition-all">
              <div class="bg-gradient-to-r from-emerald-50/80 via-teal-50/40 to-white px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full ${editMode ? 'bg-emerald-700' : 'bg-emerald-600'} text-white text-xs font-extrabold tracking-wide shadow-xs">
                    <i class="far fa-calendar-alt text-[11px]"></i>
                    <span>Ngày ${dayNum}</span>
                  </span>
                  <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-600">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-slate-200/80">
                      <i class="fas fa-map-pin text-emerald-600 text-[11px]"></i>
                      <span>${activities.length} điểm dừng</span>
                    </span>
                    ${dayTotalKm > 0 ? `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-slate-200/80">
                      <i class="fas fa-road text-teal-600 text-[11px]"></i>
                      <span>~${dayTotalKm.toFixed(1)} km</span>
                    </span>` : ''}
                  </div>
                </div>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug">${dayTitle}</h3>
                ${dayDescRaw ? `
                <div class="mt-3 rounded-2xl bg-white/80 border border-slate-200/70 px-4 py-3">
                  <p id="day-desc-${iIndex}" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line ${isLongDesc ? 'line-clamp-3' : ''}">${dayDesc}</p>
                  ${isLongDesc ? `
                  <button type="button" id="day-desc-btn-${iIndex}" onclick="toggleDayDescription(${iIndex})" class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-900 cursor-pointer transition-colors">
                    <span>Xem thêm mô tả</span>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                  </button>` : ''}
                </div>` : ''}
              </div>

              <div class="p-5 sm:p-6">
                <div class="relative flex flex-col gap-4 pl-9 sm:pl-11">
                  <!-- Đường nối timeline dọc -->
                  <div class="absolute left-3.5 sm:left-4 top-3 bottom-3 w-0.5 bg-gradient-to-b from-emerald-400 via-emerald-200 to-slate-200 rounded-full"></div>
          `;

                activities.forEach((act, aIndex) => {
                    globalOrder++;
                    const destNameRaw = act.destination ? String(act.destination.ten || '').trim() : '';
                    const actTitleRaw = String(act.tieu_de || '').trim();
                    const primaryHeading = escapeItineraryHtml(destNameRaw || actTitleRaw || `Điểm dừng #${globalOrder}`);
                    const showActivityTagline = Boolean(
                        actTitleRaw &&
                        destNameRaw &&
                        actTitleRaw.toLowerCase() !== destNameRaw.toLowerCase()
                    );

                    const tStart = act.gio_bat_dau ? String(act.gio_bat_dau).substring(0, 5) : '';
                    const tEnd = act.gio_ket_thuc ? String(act.gio_ket_thuc).substring(0, 5) : '';
                    const timeRangeText = (tStart && tEnd) ? `${tStart} – ${tEnd}` : tStart;

                    let durationText = '';
                    if (tStart && tEnd) {
                        const startD = new Date(`1970-01-01T${act.gio_bat_dau}Z`);
                        const endD = new Date(`1970-01-01T${act.gio_ket_thuc}Z`);
                        const diff = (endD - startD) / 60000;
                        if (diff > 0) {
                            const h = Math.floor(diff / 60);
                            const m = diff % 60;
                            if (h > 0 && m > 0) durationText = `${h} giờ ${m} phút`;
                            else if (h > 0) durationText = `${h} giờ`;
                            else durationText = `${m} phút`;
                        }
                    }

                    const moveMins = parseInt(act.thoi_gian_di_chuyen_phut || 0, 10) || 0;
                    const legKmVal = parseFloat(act.khoang_cach_km || 0);
                    const hasKm = Number.isFinite(legKmVal) && legKmVal > 0;
                    if (moveMins > 0 || hasKm) {
                        const transitLead = (iIndex === 0 && aIndex === 0)
                            ? 'Khởi hành đến điểm đầu tiên'
                            : 'Di chuyển tiếp';
                        const transitSpecs = [
                            hasKm ? `${legKmVal.toFixed(1)} km` : '',
                            moveMins > 0 ? `~${moveMins} phút` : '',
                        ].filter(Boolean).join(' • ');

                        dayHtml += `
                  <div class="relative flex items-center -ml-9 sm:-ml-11 pl-9 sm:pl-11">
                    <span class="absolute left-[11px] sm:left-[13px] w-2.5 h-2.5 rounded-full bg-white border-2 border-emerald-400"></span>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-50 border border-slate-200/80 text-xs text-slate-600 font-medium">
                      <i class="fas fa-car-side text-emerald-600 text-[11px]"></i>
                      <span>${transitLead}${transitSpecs ? ` <span class="text-slate-400 mx-0.5">•</span> <strong class="text-slate-800">${transitSpecs}</strong>` : ''}</span>
                    </div>
                  </div>`;
                    }

                    let rawDestImage = '';
                    if (act.destination && act.destination.hinh_anh) {
                        const imgs = typeof act.destination.hinh_anh === 'string'
                            ? JSON.parse(act.destination.hinh_anh)
                            : act.destination.hinh_anh;
                        if (imgs && imgs.length > 0) rawDestImage = imgs[0];
                    }
                    const destImage = resolveMediaUrl(rawDestImage, FALLBACK_IMAGE_URL);
                    const destLat = act.destination && act.destination.vi_do != null ? parseFloat(act.destination.vi_do) : null;
                    const destLng = act.destination && act.destination.kinh_do != null ? parseFloat(act.destination.kinh_do) : null;
                    const hasValidCoords = Number.isFinite(destLat) && Number.isFinite(destLng);

                    let durationMinsForSelect = 120;
                    if (tStart && tEnd) {
                        const [shc, smc] = tStart.split(':').map(Number);
                        const [ehc, emc] = tEnd.split(':').map(Number);
                        const dCalc = (ehc * 60 + emc) - (shc * 60 + smc);
                        if (dCalc > 0) durationMinsForSelect = dCalc;
                    }

                    const actDescHtml = act.mo_ta
                        ? `<p class="text-sm text-slate-600 leading-relaxed line-clamp-2 mt-1.5">${escapeItineraryHtml(act.mo_ta)}</p>`
                        : '';
                    const locationLabel = escapeItineraryHtml(act.destination?.vi_tri || destNameRaw);

                    dayHtml += `
                  <div class="relative group -ml-9 sm:-ml-11 pl-9 sm:pl-11">
                    <!-- Số thứ tự điểm dừng -->
                    <div class="absolute left-0 top-4 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center shadow-sm ring-4 ring-white font-extrabold text-xs">
                      ${globalOrder}
                    </div>

                    <!-- Card Chặng -->
                    <div class="bg-white hover:bg-emerald-50/15 rounded-2xl p-4 sm:p-5 border ${editMode ? 'border-emerald-300 ring-1 ring-emerald-200' : 'border-slate-200/80 hover:border-emerald-300/80'} shadow-xs hover:shadow-md transition-all">
                      <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2">
                          ${timeRangeText ? `
                          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200/70 text-xs font-extrabold">
                            <i class="far fa-clock text-emerald-600 text-[11px]"></i>
                            <span>${timeRangeText}</span>
                          </span>` : ''}
                          ${durationText ? `
                          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                            <span>Tham quan ${durationText}</span>
                          </span>` : ''}
                        </div>
                        ${editMode ? `
                        <div class="flex items-center gap-2">
                          <select onchange="updateActivityStayDuration(${iIndex}, ${aIndex}, this.value)" class="text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" title="Thời gian ở lại địa điểm">
                            ${[30, 60, 90, 120, 180, 240, 300, 360, 480].map(m => {
                                const lbl = m < 60 ? `${m} phút` : (m % 60 === 0 ? `${m / 60} tiếng` : `${Math.floor(m / 60)}g ${m % 60}p`);
                                return `<option value="${m}" ${durationMinsForSelect === m ? 'selected' : ''}>Ở ${lbl}</option>`;
                            }).join('')}
                            ${![30, 60, 90, 120, 180, 240, 300, 360, 480].includes(durationMinsForSelect) ? `<option value="${durationMinsForSelect}" selected>Ở ${durationMinsForSelect} phút</option>` : ''}
                          </select>
                          <button type="button" onclick="removeActivity(${iIndex}, ${aIndex})" class="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer" title="Xóa điểm dừng này">
                            <i class="fas fa-trash-alt text-xs"></i>
                          </button>
                        </div>` : ''}
                      </div>

                      <div class="flex flex-col sm:flex-row gap-4 mt-3.5">
                        ${act.destination ? `
                        <div class="w-full sm:w-32 h-36 sm:h-24 rounded-xl overflow-hidden shrink-0 bg-slate-100 border border-slate-100 shadow-xs" style="background-image: url('${FALLBACK_IMAGE_URL}'); background-size: cover; background-position: center;">
                          <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="${destImage}" alt="${primaryHeading}" data-fallback-img="1" onerror="this.onerror=null;this.src='${FALLBACK_IMAGE_URL}';" />
                        </div>` : ''}
                        <div class="flex flex-col justify-between flex-1 min-w-0">
                          <div>
                            <h4 class="text-base font-extrabold text-slate-900 leading-snug">${primaryHeading}</h4>
                            ${showActivityTagline ? `
                            <p class="text-xs font-semibold text-emerald-700 mt-1 flex items-center gap-1.5">
                              <i class="fas fa-compass text-[11px]"></i>
                              <span>${escapeItineraryHtml(actTitleRaw)}</span>
                            </p>` : ''}
                            ${actDescHtml}
                          </div>
                          ${act.destination ? `
                          <button type="button" ${hasValidCoords ? `onclick="focusMapPoint(${destLat}, ${destLng}, true)"` : ''} class="mt-3 pt-2.5 border-t border-slate-100 w-full flex items-center justify-between gap-2 text-left text-xs text-slate-500 hover:text-emerald-700 transition-colors cursor-pointer group/loc">
                            <span class="flex items-start gap-1.5 min-w-0">
                              <i class="fas fa-map-marker-alt text-rose-500 mt-0.5 shrink-0"></i>
                              <span class="truncate sm:whitespace-normal leading-snug">${locationLabel}</span>
                            </span>
                            ${hasValidCoords ? `
                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold text-[11px] group-hover/loc:bg-emerald-100 transition-colors">
                              <span>Bản đồ</span>
                              <i class="fas fa-arrow-up-right-from-square text-[9px]"></i>
                            </span>` : ''}
                          </button>` : ''}
                        </div>
                      </div>
                    </div>
                  </div>
              `;
                });

                if (editMode) {
                    dayHtml += `
                  <div class="relative pt-1">
                    <button type="button" onclick="openAddModal(${iIndex})" class="w-full py-3 border-2 border-dashed border-emerald-400/60 text-emerald-700 text-xs font-bold rounded-2xl hover:bg-emerald-50 hover:border-emerald-500 transition-all flex items-center justify-center gap-2 cursor-pointer">
                      <i class="fas fa-plus"></i>
                      <span>Thêm địa điểm vào Ngày ${dayNum}</span>
                    </button>
                  </div>
              `;
                }

                dayHtml += `</div></div></div>`;
                container.innerHTML += dayHtml;
            });

            if (editMode) {
                container.innerHTML += `
                <div class="mt-2">
                    <button type="button" onclick="addDay()" class="w-full py-4 bg-emerald-50 text-emerald-700 font-bold text-sm rounded-2xl border-2 border-dashed border-emerald-300 hover:bg-emerald-600 hover:text-white transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fas fa-plus-circle"></i>
                        <span>Thêm ngày mới (Ngày ${itineraries.length + 1})</span>
                    </button>
                </div>
                `;
            }

            attachImageTimeouts(container);
            updateTotalPrice();
            drawMap();
        }

        window.focusMapPoint = function(lat, lng, shouldScroll = false) {
            if (shouldScroll) {
                const mapEl = document.getElementById('tour-map');
                if (mapEl) mapEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
            if (!mapInstance) return;
            mapInstance.setView([lat, lng], 13, {
                animate: true
            });
        };

        // --- MAP LOGIC ---
        function drawMap() {
            const colors = ['#059669', '#2563EB', '#DC2626', '#D97706', '#7C3AED', '#DB2777'];
            let totalKm = 0;
            let globalStopOrder = 0;
            let prevStop = {
                label: 'XP',
                ten: STARTING_POINT.ten,
                vi_do: parseFloat(STARTING_POINT.vi_do),
                kinh_do: parseFloat(STARTING_POINT.kinh_do)
            };

            let branchesBarHtml = `
                <button type="button" onclick="focusMapPoint(${STARTING_POINT.vi_do}, ${STARTING_POINT.kinh_do})" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900 text-white font-bold shrink-0 cursor-pointer hover:opacity-90">
                    <i class="fas fa-flag-checkered text-emerald-400 text-[10px]"></i>
                    <span>Xuất phát</span>
                </button>
            `;

            const mapStops = [];
            itineraries.forEach((it, idx) => {
                (it.activities || []).forEach((act, actIdx) => {
                    const lat = act.destination && act.destination.vi_do != null ? parseFloat(act
                        .destination.vi_do) : NaN;
                    const lng = act.destination && act.destination.kinh_do != null ? parseFloat(act
                        .destination.kinh_do) : NaN;
                    if (Number.isFinite(lat) && Number.isFinite(lng)) {
                        globalStopOrder++;
                        let color = colors[(globalStopOrder - 1) % colors.length];
                        let fromPoint = {
                            ...prevStop
                        };
                        let legKmNum = act.khoang_cach_km ? parseFloat(act.khoang_cach_km) :
                            calculateHaversineKm(fromPoint.vi_do, fromPoint.kinh_do, lat, lng);
                        let legKm = legKmNum.toFixed(1);
                        totalKm += legKmNum;

                        mapStops.push({
                            act,
                            it,
                            actIdx,
                            order: globalStopOrder,
                            color,
                            lat,
                            lng,
                            fromPoint,
                            legKm
                        });

                        branchesBarHtml += `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-semibold shrink-0" title="${fromPoint.ten} ➔ ${act.destination.ten}">
                                <i class="fas fa-arrow-right text-[9px] text-slate-400"></i>
                                <span>${legKm} km</span>
                            </span>
                            <button type="button" onclick="focusMapPoint(${lat}, ${lng})" style="background:${color};" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-white font-bold shrink-0 cursor-pointer hover:opacity-90">
                                <span class="w-4 h-4 rounded-full bg-white/25 flex items-center justify-center text-[10px]">${globalStopOrder}</span>
                                <span>${act.destination.ten}</span>
                            </button>
                        `;

                        prevStop = {
                            label: `#${globalStopOrder}`,
                            ten: act.destination.ten,
                            vi_do: lat,
                            kinh_do: lng
                        };
                    }
                });
            });

            const branchesBarEl = document.getElementById('map-route-branches-bar');
            if (branchesBarEl) {
                branchesBarEl.innerHTML = branchesBarHtml;
            }

            let distEl = document.getElementById('map-total-distance');
            if (distEl) distEl.innerText = totalKm.toFixed(1);

            const mapContainer = document.getElementById('tour-map');
            if (!mapContainer) return;

            // Fallback trực quan nếu thư viện bản đồ chưa tải được trên máy khác
            if (typeof L === 'undefined') {
                mapContainer.innerHTML = `
                    <div class="p-6 h-full overflow-y-auto bg-white flex flex-col gap-3">
                        <div class="text-sm font-bold text-gray-800 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">pin_drop</span>
                            Sơ đồ tọa độ vị trí các chặng (${mapStops.length} điểm đến)
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="p-3 rounded-xl border border-gray-200 bg-gray-50 text-xs">
                                <span class="inline-block px-2 py-0.5 rounded-full bg-gray-900 text-white font-bold mb-1">XP • Điểm xuất phát</span>
                                <div class="font-bold text-gray-900">${STARTING_POINT.ten}</div>
                                <div class="text-gray-600">GPS: ${STARTING_POINT.vi_do}, ${STARTING_POINT.kinh_do}</div>
                            </div>
                            ${mapStops.map(s => `
                                                                                <div class="p-3 rounded-xl border border-gray-200 bg-white text-xs">
                                                                                    <span class="inline-block px-2 py-0.5 rounded-full text-white font-bold mb-1" style="background:${s.color}">Điểm #${s.order} • Nhánh ${s.order} (${s.legKm} km)</span>
                                                                                    <div class="font-bold text-gray-900">${s.act.destination.ten}</div>
                                                                                    ${s.act.destination.vi_tri ? `<div class="text-gray-600">${s.act.destination.vi_tri}</div>` : ''}
                                                                                    <div class="text-primary font-semibold">GPS: ${s.lat.toFixed(4)}, ${s.lng.toFixed(4)}</div>
                                                                                </div>
                                                                            `).join('')}
                        </div>
                    </div>
                `;
                return;
            }

            try {
                if (L.Icon && L.Icon.Default) {
                    L.Icon.Default.imagePath = LEAFLET_IMAGES_PATH;
                }

                if (!mapInstance) {
                    mapInstance = L.map('tour-map').setView([STARTING_POINT.vi_do, STARTING_POINT.kinh_do], 11);
                    let fallbackTileAdded = false;
                    const primaryTiles = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    });
                    primaryTiles.on('tileerror', () => {
                        if (!fallbackTileAdded && mapInstance) {
                            fallbackTileAdded = true;
                            L.tileLayer(
                                'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                                    attribution: '&copy; CARTO &copy; OpenStreetMap'
                                }).addTo(mapInstance);
                        }
                    });
                    primaryTiles.addTo(mapInstance);
                }

                // Clear old layers
                mapLayers.forEach(layer => mapInstance.removeLayer(layer));
                mapLayers = [];

                let bounds = L.latLngBounds();

                // Add Starting Point Marker (9.922, 106.347) with prominent XP badge
                const startIcon = L.divIcon({
                    className: 'custom-tour-start-pin',
                    html: `<div style="background:#111827;color:#ffffff;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;border:3px solid #ffffff;box-shadow:0 4px 10px rgba(0,0,0,0.35);">XP</div>`,
                    iconSize: [34, 34],
                    iconAnchor: [17, 17],
                    popupAnchor: [0, -17]
                });

                let startMarker = L.marker([STARTING_POINT.vi_do, STARTING_POINT.kinh_do], {
                        icon: startIcon
                    })
                    .bindPopup(
                        `<div style="font-family:inherit;font-size:13px;">
                            <span style="background:#111827;color:#fff;padding:2px 8px;border-radius:9999px;font-size:10px;font-weight:bold;">ĐIỂM BẮT ĐẦU (XP)</span>
                            <div style="font-weight:700;margin-top:6px;font-size:14px;color:#111827;">${STARTING_POINT.ten}</div>
                            <div style="color:#059669;font-weight:600;font-size:11px;margin-top:3px;">Tọa độ GPS: ${STARTING_POINT.vi_do}, ${STARTING_POINT.kinh_do}</div>
                        </div>`
                    )
                    .bindTooltip(`XP: Bắt đầu (${STARTING_POINT.vi_do}, ${STARTING_POINT.kinh_do})`, {
                        permanent: true,
                        direction: 'bottom',
                        offset: [0, 12]
                    });
                startMarker.addTo(mapInstance);
                mapLayers.push(startMarker);
                bounds.extend([STARTING_POINT.vi_do, STARTING_POINT.kinh_do]);

                mapStops.forEach(({
                    act,
                    it,
                    actIdx,
                    order,
                    color,
                    lat,
                    lng,
                    fromPoint,
                    legKm
                }) => {
                    let midLat = (fromPoint.vi_do + lat) / 2;
                    let midLng = (fromPoint.kinh_do + lng) / 2;

                    // 1. Vẽ đường đi riêng cho từng Nhánh k: từ Điểm (k-1) -> Điểm (k)
                    if (act.legGeometry && act.legGeometry.coordinates && act.legGeometry.coordinates.length >= 2) {
                        let routeLayer = L.geoJSON(act.legGeometry, {
                            style: {
                                color: color,
                                weight: 5,
                                opacity: 0.88
                            }
                        }).addTo(mapInstance);
                        mapLayers.push(routeLayer);

                        const midCoord = act.legGeometry.coordinates[Math.floor(act.legGeometry.coordinates.length /
                            2)];
                        if (midCoord && midCoord.length >= 2) {
                            midLng = parseFloat(midCoord[0]);
                            midLat = parseFloat(midCoord[1]);
                        }
                    } else {
                        let routeLayer = L.polyline([
                            [fromPoint.vi_do, fromPoint.kinh_do],
                            [lat, lng]
                        ], {
                            color: color,
                            weight: 4,
                            opacity: 0.88,
                            dashArray: '6, 8',
                            lineJoin: 'round'
                        }).addTo(mapInstance);
                        mapLayers.push(routeLayer);
                    }

                    // 2. Nhãn thứ tự ngay trên nhánh tuyến đường: Nhánh k (#(k-1) ➔ #k)
                    let branchIcon = L.divIcon({
                        className: 'custom-tour-branch-badge',
                        html: `<div style="background:#ffffff;color:${color};border:2px solid ${color};padding:1px 8px;border-radius:9999px;font-weight:800;font-size:10px;white-space:nowrap;box-shadow:0 2px 6px rgba(0,0,0,0.22);display:inline-flex;align-items:center;gap:3px;">
                            <span>Nhánh ${order} (${fromPoint.label}➔#${order})</span>
                            <span>• ${legKm}km</span>
                        </div>`,
                        iconSize: [120, 22],
                        iconAnchor: [60, 11]
                    });
                    let branchMarker = L.marker([midLat, midLng], {
                            icon: branchIcon
                        })
                        .bindPopup(
                            `<div style="font-family:inherit;font-size:12px;">
                                <b style="color:${color};">Nhánh tuyến đường #${order} (${fromPoint.label} ➔ #${order})</b><br>
                                <span>Đi từ: <b>${fromPoint.label}. ${fromPoint.ten}</b></span><br>
                                <span>Đến tiếp: <b>#${order}. ${act.destination.ten}</b></span><br>
                                <span style="color:#059669;font-weight:700;">Quãng đường: ~${legKm} km (${act.thoi_gian_di_chuyen_phut || 20} phút)</span>
                            </div>`
                        )
                        .addTo(mapInstance);
                    mapLayers.push(branchMarker);

                    // 3. Marker Điểm đến đánh số thứ tự rõ ràng (1, 2, 3...)
                    let stopIcon = L.divIcon({
                        className: 'custom-tour-stop-pin',
                        html: `<div style="background:${color};color:#ffffff;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;border:3px solid #ffffff;box-shadow:0 4px 10px rgba(0,0,0,0.35);">${order}</div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15],
                        popupAnchor: [0, -15]
                    });

                    let marker = L.marker([lat, lng], {
                        icon: stopIcon
                    }).addTo(mapInstance);

                    let popupHtml = `<div style="font-family: inherit; font-size: 13px;">
                        <span style="background: ${color}; color: #fff; padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: bold;">
                            Điểm #${order} • Ngày ${it.ngay_thu} (Chặng ${actIdx + 1})
                        </span>
                        <div style="font-weight: 700; margin-top: 6px; font-size: 14px; color: #111827;">${act.destination.ten}</div>
                        <div style="color: #4b5563; font-size: 12px; margin-top: 2px;">${act.tieu_de}</div>
                        <div style="color: #6b7280; font-size: 11px; margin-top: 2px;">Vị trí: ${act.destination.vi_tri || ''} (${lat.toFixed(4)}, ${lng.toFixed(4)})</div>
                        <div style="color: #059669; font-weight: 600; font-size: 11px; margin-top: 4px;">
                            Nhánh #${order} (${fromPoint.label} ➔ #${order}) từ ${fromPoint.ten}: ~${legKm} km (${act.thoi_gian_di_chuyen_phut || 20} phút)
                        </div>
                    </div>`;

                    marker.bindPopup(popupHtml);
                    marker.bindTooltip(`${order}. ${act.destination.ten}`, {
                        permanent: true,
                        direction: 'top',
                        offset: [0, -14]
                    });
                    mapLayers.push(marker);
                    bounds.extend([lat, lng]);
                });

                if (bounds.isValid()) {
                    mapInstance.fitBounds(bounds, {
                        padding: [40, 40]
                    });
                }

                setTimeout(() => {
                    if (mapInstance) mapInstance.invalidateSize();
                }, 300);
            } catch (err) {
                console.warn('Leaflet Map Render Fallback:', err);
            }
        }

        // Toggle Edit Mode (chỉ cho phép khi đặt Bao tour)
        document.getElementById('toggle-edit-mode')?.addEventListener('click', function() {
            if (bookingMode !== 'bao_tour') {
                return;
            }
            editMode = !editMode;
            const btnText = document.getElementById('edit-mode-text');
            const badge = document.getElementById('ai-status-badge');
            const badgeText = document.getElementById('ai-status-text');

            if (editMode) {
                if (btnText) btnText.innerText = "Xong (Lưu tùy biến)";
                this.classList.replace('bg-secondary/10', 'bg-primary');
                this.classList.replace('text-secondary', 'text-on-primary');
                badge?.classList.replace('bg-primary/10', 'bg-error/10');
                badge?.classList.replace('text-primary', 'text-error');
                if (badgeText) badgeText.innerText = "Đang chỉnh sửa lộ trình";
                if (window.showNotification) {
                    window.showNotification('Đã mở chỉnh sửa! Bạn có thể thêm/xóa điểm đến hoặc thêm ngày mới trong phần Lịch trình chi tiết.', 'info');
                }
            } else {
                if (btnText) btnText.innerText = "Tùy biến lịch trình thông minh";
                this.classList.replace('bg-primary', 'bg-secondary/10');
                this.classList.replace('text-on-primary', 'text-secondary');
                badge?.classList.replace('bg-error/10', 'bg-primary/10');
                badge?.classList.replace('text-error', 'text-primary');
                if (badgeText) badgeText.innerText = "Smart Routing Enabled";
            }
            renderItinerary();
        });

        // Cập nhật thời lượng ở lại do người dùng chọn & dời giờ nối tiếp trong ngày đó (không đổi thứ tự/giá)
        window.updateActivityStayDuration = function(iIndex, aIndex, mins) {
            const stayMins = Math.max(5, parseInt(mins, 10) || 120);
            const activities = itineraries[iIndex]?.activities || [];
            if (!activities[aIndex]) return;

            activities[aIndex]._customDurationMins = stayMins;

            let currentClockMins = 8 * 60;
            if (activities[0]?.gio_bat_dau) {
                const [fH, fM] = String(activities[0].gio_bat_dau).split(':').map(n => parseInt(n, 10) || 0);
                const firstMins = fH * 60 + fM;
                if (firstMins > 0 && firstMins < currentClockMins) {
                    currentClockMins = firstMins;
                }
            }

            for (let i = 0; i < activities.length; i++) {
                const act = activities[i];
                let dMins = Number(act._customDurationMins) > 0 ? Number(act._customDurationMins) : 120;
                if (!(Number(act._customDurationMins) > 0) && i !== aIndex && act.gio_bat_dau && act.gio_ket_thuc) {
                    const [sh, sm] = String(act.gio_bat_dau).split(':').map(n => parseInt(n, 10) || 0);
                    const [eh, em] = String(act.gio_ket_thuc).split(':').map(n => parseInt(n, 10) || 0);
                    const diff = (eh * 60 + em) - (sh * 60 + sm);
                    if (diff > 0) dMins = diff;
                }
                if (i === aIndex) {
                    dMins = stayMins;
                }
                if (i > 0) {
                    currentClockMins += (parseInt(act.thoi_gian_di_chuyen_phut, 10) || 15);
                }
                const sMins = Math.min(23 * 60 + 50, currentClockMins);
                const eMins = Math.min(23 * 60 + 59, sMins + dMins);
                act.gio_bat_dau =
                    `${String(Math.floor(sMins / 60)).padStart(2, '0')}:${String(sMins % 60).padStart(2, '0')}:00`;
                act.gio_ket_thuc =
                    `${String(Math.floor(eMins / 60)).padStart(2, '0')}:${String(eMins % 60).padStart(2, '0')}:00`;
                currentClockMins = eMins;
            }

            renderItinerary();
        };

        // Remove Activity
        window.removeActivity = async function(iIndex, aIndex) {
            if (!confirm('Bạn có chắc muốn xóa địa điểm này khỏi lịch trình?')) return;

            let loadingToast = document.createElement('div');
            loadingToast.className =
                'fixed bottom-4 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-4 py-2.5 rounded-2xl shadow-xl text-xs font-bold flex items-center gap-2 z-[110]';
            loadingToast.innerHTML =
                '<i class="fas fa-spinner fa-spin text-emerald-400"></i> <span>Đang cập nhật lại tuyến đường...</span>';
            document.body.appendChild(loadingToast);

            try {
                itineraries[iIndex].activities.splice(aIndex, 1);
                await recalculateAllTourRouting(true, false);
                renderItinerary();
                if (window.showNotification) {
                    window.showNotification('Đã xóa điểm dừng khỏi lịch trình.', 'info');
                }
            } finally {
                loadingToast.remove();
            }
        };

        // Open Modal (Sắp xếp gợi ý điểm đến gần nhất lên đầu)
        window.openAddModal = function(iIndex) {
            activeItineraryIdForAdd = iIndex;
            const modal = document.getElementById('add-destination-modal');
            const list = document.getElementById('destinations-list');
            if (!modal || !list) return;
            list.innerHTML = '';

            // Lấy điểm neo hiện tại của ngày để gợi ý điểm đến gần nhất
            const dayActs = itineraries[iIndex]?.activities || [];
            let refPoint = getDayStartPoint(iIndex);
            for (let a = dayActs.length - 1; a >= 0; a--) {
                if (dayActs[a]?.destination?.vi_do && dayActs[a]?.destination?.kinh_do) {
                    refPoint = {
                        ten: dayActs[a].destination.ten,
                        vi_do: parseFloat(dayActs[a].destination.vi_do),
                        kinh_do: parseFloat(dayActs[a].destination.kinh_do)
                    };
                    break;
                }
            }

            const sortedDests = [...allDestinations].map(dest => {
                const distKm = (dest.vi_do && dest.kinh_do) ?
                    calculateHaversineKm(refPoint.vi_do, refPoint.kinh_do, parseFloat(dest.vi_do), parseFloat(
                        dest.kinh_do)) :
                    999;
                return {
                    ...dest,
                    _distKm: distKm
                };
            }).sort((a, b) => a._distKm - b._distKm);

            sortedDests.forEach((dest, idx) => {
                const distBadge = dest._distKm < 900 ?
                    `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold ${idx < 3 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600'}">
                        ~${dest._distKm.toFixed(1)} km ${idx === 0 ? '• Gần nhất' : ''}
                       </span>` :
                    '';

                list.innerHTML += `
            <div class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-colors gap-3 bg-white">
              <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <h4 class="text-sm font-bold text-slate-900">${escapeItineraryHtml(dest.ten)}</h4>
                  ${distBadge}
                </div>
                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">${escapeItineraryHtml(dest.vi_tri || '')}</p>
              </div>
              <button type="button" onclick="addDestination(${dest.id})" class="px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shrink-0 cursor-pointer transition">
                + Thêm
              </button>
            </div>
          `;
            });

            modal.classList.replace('hidden', 'flex');
        };

        // Close Modal
        document.getElementById('close-modal')?.addEventListener('click', function() {
            document.getElementById('add-destination-modal')?.classList.replace('flex', 'hidden');
        });
        document.getElementById('add-destination-modal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.replace('flex', 'hidden');
            }
        });

        // Add Destination to Itinerary
        window.addDestination = async function(destId) {
            const dest = allDestinations.find(d => d.id === destId);
            if (!dest || !itineraries[activeItineraryIdForAdd]) return;

            const act = {
                tieu_de: "Tham quan " + dest.ten,
                mo_ta: dest.mo_ta_ngan || "",
                description: dest.mo_ta_ngan || "",
                destination: dest,
                gio_bat_dau: null,
                gio_ket_thuc: null,
                thoi_gian_di_chuyen_phut: 0
            };

            itineraries[activeItineraryIdForAdd].activities.push(act);
            document.getElementById('add-destination-modal')?.classList.replace('flex', 'hidden');

            let loadingToast = document.createElement('div');
            loadingToast.className =
                'fixed bottom-4 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-4 py-2.5 rounded-2xl shadow-xl text-xs font-bold flex items-center gap-2 z-[110]';
            loadingToast.innerHTML =
                '<i class="fas fa-spinner fa-spin text-emerald-400"></i> <span>Đang tối ưu lộ trình và cập nhật giá...</span>';
            document.body.appendChild(loadingToast);

            try {
                await recalculateAllTourRouting(true, false);
                renderItinerary();
                if (window.showNotification) {
                    window.showNotification('Đã thêm "' + dest.ten + '" vào lịch trình!', 'success');
                }
            } finally {
                loadingToast.remove();
            }
        };

        // Add Day
        window.addDay = function() {
            const nextDayNumber = itineraries.length > 0 ? (itineraries[itineraries.length - 1].ngay_thu + 1) : 1;
            itineraries.push({
                ngay_thu: nextDayNumber,
                tieu_de: 'Ngày ' + nextDayNumber + ': Lịch trình tự chọn',
                mo_ta: 'Thêm các điểm đến yêu thích của bạn vào ngày này.',
                activities: []
            });
            renderItinerary();
        };

        // ----------------------------------------------------
        // Booking Summary Logic
        // ----------------------------------------------------
        let paxCount = 1;

        const uiOpts = {
            paxSpan: document.getElementById('pax-count'),
            btnInc: document.getElementById('btn-increase-pax'),
            btnDec: document.getElementById('btn-decrease-pax'),
            sumPax: document.getElementById('summary-pax'),
            sumBase: document.getElementById('summary-base-price'),
            sumTotal: document.getElementById('summary-total')
        };

        function formatVND(num) {
            return new Intl.NumberFormat('vi-VN').format(num) + 'đ';
        }

        window.calcOrder = function() {
            const baseTourPrice = {{ (int) $tour->gia_co_ban }};
            const variablePerPax = baseTourPrice + currentTicketTotal;
            const perPaxTravel = Math.round(currentTravelTotal / Math.max(1, currentSeatCount));

            const isBaoTour = bookingMode === 'bao_tour';
            const singlePaxPrice = isBaoTour ? variablePerPax : (variablePerPax + perPaxTravel);
            currentAiTotal = singlePaxPrice;

            const minSeatsFloor = Math.max(1, Math.ceil(Math.max(1, currentSeatCount) * PRIVATE_MIN_FILL_RATIO));
            const missingSeats = isBaoTour ? Math.max(0, minSeatsFloor - paxCount) : 0;
            const emptySeatFee = missingSeats * PRIVATE_EMPTY_SEAT_UNIT_FEE;

            const finalFixed = baseTourPrice * paxCount;
            const finalTicket = currentTicketTotal * paxCount;
            const finalTravel = isBaoTour ? currentTravelTotal : (perPaxTravel * paxCount);
            const finalTotal = finalFixed + finalTicket + finalTravel + emptySeatFee;

            // Update UI
            const captionEl = document.getElementById('tour-price-caption');
            const bannerPriceEl = document.getElementById('tour-price-display');
            const unitLabelEl = document.getElementById('tour-price-unit-label');
            const limitHintEl = document.getElementById('pax-limit-hint');

            if (captionEl) captionEl.innerText = isBaoTour ? 'Giá bao trọn đoàn' : 'Giá khởi điểm từ';
            if (bannerPriceEl) bannerPriceEl.innerText = formatVND(isBaoTour ? finalTotal : singlePaxPrice);
            if (unitLabelEl) unitLabelEl.innerText = isBaoTour ? `/ trọn đoàn (${paxCount} khách)` : '/ khách';
            if (limitHintEl) {
                limitHintEl.innerText = isBaoTour ?
                    `Sàn ${minSeatsFloor} chỗ • Tối đa ${currentMaxPax} chỗ` :
                    (currentMaxPax > 0 ? `Tối đa ${currentMaxPax} chỗ` : '');
            }

            if (uiOpts.sumPax) uiOpts.sumPax.innerText = paxCount;
            if (uiOpts.sumBase) uiOpts.sumBase.innerText = formatVND(finalTotal);

            const fixedEl = document.getElementById('summary-fixed-price');
            const ticketEl = document.getElementById('summary-ticket-price');
            const travelLabelEl = document.getElementById('summary-travel-label');
            const travelEl = document.getElementById('summary-travel-price');
            const emptyRowEl = document.getElementById('summary-empty-seat-row');
            const emptyLabelEl = document.getElementById('summary-empty-seat-label');
            const emptyPriceEl = document.getElementById('summary-empty-seat-price');

            if (fixedEl) fixedEl.innerText = formatVND(finalFixed);
            if (ticketEl) ticketEl.innerText = formatVND(finalTicket);
            if (travelLabelEl) {
                const formattedKm = currentTravelDistanceKm.toFixed(1);
                const formattedRate = new Intl.NumberFormat('vi-VN').format(TRANSPORT_PRICE_PER_KM);
                const formattedGroupTravel = formatVND(currentTravelTotal);
                travelLabelEl.innerText = isBaoTour ?
                    `Tiền xe riêng cả chuyến (${formattedKm} km × ${formattedRate}đ/km)` :
                    `Phí di chuyển (${formattedKm} km × ${formattedRate}đ/km = ${formattedGroupTravel} ÷ ${currentSeatCount} chỗ)`;
            }
            if (travelEl) travelEl.innerText = formatVND(finalTravel);

            if (emptyRowEl) {
                emptyRowEl.classList.toggle('hidden', !isBaoTour);
                emptyRowEl.classList.toggle('flex', isBaoTour);
            }
            if (emptyLabelEl) {
                emptyLabelEl.innerText = missingSeats > 0 ?
                    `Phí giữ xe / bù ghế trống (thiếu ${missingSeats}/${minSeatsFloor} chỗ sàn × ${formatVND(PRIVATE_EMPTY_SEAT_UNIT_FEE)})` :
                    `Phí giữ xe / bù ghế trống (đã đạt ≥ ${minSeatsFloor} chỗ sàn)`;
            }
            if (emptyPriceEl) {
                emptyPriceEl.innerText = missingSeats > 0 ? formatVND(emptySeatFee) : 'Miễn phí (0đ)';
            }

            if (uiOpts.sumTotal) uiOpts.sumTotal.innerText = formatVND(finalTotal);
        };

        // Events
        if (uiOpts.btnInc) {
            uiOpts.btnInc.addEventListener('click', () => {
                if (currentMaxPax > 0 && paxCount >= currentMaxPax) {
                    return;
                }
                paxCount++;
                if (uiOpts.paxSpan) uiOpts.paxSpan.innerText = paxCount;
                calcOrder();
            });
        }

        if (uiOpts.btnDec) {
            uiOpts.btnDec.addEventListener('click', () => {
                if (paxCount > 1) {
                    paxCount--;
                    if (uiOpts.paxSpan) uiOpts.paxSpan.innerText = paxCount;
                    calcOrder();
                }
            });
        }

        // Initial render (without map data first)
        attachImageTimeouts(document);
        renderItinerary();
        calcOrder();

        // Initial Map Loader: tải tuần tự từng nhánh từ Điểm (k-1) -> Điểm (k), giữ nguyên giá tour DB
        async function initialLoadMap() {
            drawMap();
            await recalculateAllTourRouting(false, true);
            renderItinerary();
        }

        // Then fetch map data and redraw map
        initialLoadMap();
    </script>
@endsection
