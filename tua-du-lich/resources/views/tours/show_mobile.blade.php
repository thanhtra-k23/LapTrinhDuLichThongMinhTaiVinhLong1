@extends('layouts.app')

@section('content')
    <div class="flex flex-col w-full">
        <!-- Top Breadcrumb -->
        <section class="w-full bg-surface-container-low/70 backdrop-blur-md">
            <div
                class="max-w-[1360px] mx-auto px-margin-sm md:px-margin-md lg:px-margin-lg py-space-sm flex flex-wrap items-center justify-between gap-space-sm">
                <nav aria-label="Breadcrumb"
                    class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant flex-wrap">
                    <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('homeMobile') }}">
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
                    $bgImage =
                        $images && count($images) > 0
                            ? $images[0]
                            : 'https://images.unsplash.com/photo-1616782298715-db14e7a83dcc';
                @endphp
                <div class="w-full relative rounded-3xl overflow-hidden shadow-md h-[400px] md:h-[500px]">
                    <div class="bg-cover bg-center w-full h-full transform hover:scale-105 transition-transform duration-700 ease-out"
                        style="background-image: url('{{ $bgImage }}')"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-on-surface/85 via-on-surface/20 to-transparent">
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
                            <div class="prose prose-lg text-on-surface-variant font-body-lg text-body-lg">
                                {!! $tour->mo_ta_chi_tiet !!}</div>
                        </div>

                        <!-- Lịch trình chi tiết (Timeline) -->
                        <div>
                            <div class="mb-5">
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Lịch trình chi tiết</h2>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">Các chặng tham quan và điểm dừng chân theo từng ngày</p>
                            </div>

                            <div id="itinerary-container" class="flex flex-col gap-5">
                                <!-- JS Rendered Content -->
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải: Sticky Sidebar (Booking Flow) -->
                    <div class="lg:col-span-4">
                        <div
                            class="bg-surface-container-low rounded-3xl p-6 shadow-sm sticky top-24 border border-outline-variant/50">

                            <div class="flex flex-col gap-1 pb-4 border-b border-outline-variant/30 mb-6">
                                <span id="mobile-price-caption"
                                    class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Giá
                                    trọn gói từ (chia xe {{ $tour->so_cho_xe_chuan }} chỗ)</span>
                                <div class="flex items-end gap-1 flex-wrap">
                                    <span id="mobile-tour-price-display"
                                        class="font-headline-lg text-headline-lg font-extrabold text-primary">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</span>
                                    <span id="mobile-price-unit" class="font-body-md text-on-surface-variant mb-1">/
                                        khách</span>
                                </div>
                                <p id="mobile-bao-breakdown"
                                    class="hidden font-body-sm text-xs text-on-surface-variant mt-1 leading-snug"></p>
                            </div>

                            <!-- Booking Form -->
                            <form action="{{ route('checkout', ['tour_id' => $tour->id]) }}" method="POST"
                                class="flex flex-col gap-4" onsubmit="return prepareMobileBookingSubmit()">
                                @csrf
                                <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                                <input type="hidden" name="hinh_thuc_dat" id="mobile-form-booking-mode" value="ghep_doan">
                                <input type="hidden" name="is_custom_date" id="mobile-form-is-custom-date" value="0">
                                <input type="hidden" name="departure_id" id="mobile-form-departure-id" value="">
                                <input type="hidden" name="ngay_khoi_hanh" id="mobile-form-ngay-khoi-hanh" value="">
                                <input type="hidden" name="seat_count" id="mobile-form-seat-count"
                                    value="{{ $tour->so_cho_xe_chuan }}">
                                <input type="hidden" name="ai_price" id="mobile-form-ai-price"
                                    value="{{ $tour->gia_tong }}">
                                <input type="hidden" name="travel_fee" id="mobile-form-travel-fee" value="0">
                                <input type="hidden" name="pax_count" id="mobile-form-pax" value="1">
                                <input type="hidden" name="itineraries_json" id="mobile-form-itineraries" value="">

                                <div class="flex flex-col gap-2">
                                    <label class="font-label-md text-on-surface font-bold">Hình thức đặt tour</label>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <button type="button" id="mobile-btn-mode-ghep"
                                            onclick="setMobileBookingMode('ghep_doan')"
                                            class="flex flex-col items-start gap-0.5 px-3 py-2.5 rounded-xl border-2 border-primary bg-emerald-50/70 text-primary shadow-sm transition-all cursor-pointer text-left">
                                            <span class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
                                                <span class="material-symbols-outlined text-[16px]">groups</span>
                                                <span>Chung đoàn</span>
                                            </span>
                                            <span class="text-[11px] opacity-80 font-medium whitespace-nowrap">Đặt vé lẻ
                                                theo chỗ</span>
                                        </button>
                                        <button type="button" id="mobile-btn-mode-bao"
                                            onclick="setMobileBookingMode('bao_tour')"
                                            class="flex flex-col items-start gap-0.5 px-3 py-2.5 rounded-xl border border-outline-variant bg-surface text-on-surface-variant transition-all cursor-pointer text-left">
                                            <span class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
                                                <span class="material-symbols-outlined text-[16px]">directions_bus</span>
                                                <span>Bao tour</span>
                                            </span>
                                            <span class="text-[11px] opacity-80 font-medium whitespace-nowrap">Xe riêng cả
                                                đoàn</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="font-label-md text-on-surface font-bold">Ngày khởi hành</label>
                                    {{-- Tạm thời ẩn chức năng Tự chọn ngày riêng khi Bao tour (do chưa quản lý lịch xe)
                <div id="mobile-bao-date-mode" class="hidden grid grid-cols-2 gap-2">
                  <button type="button" id="mobile-btn-bao-scheduled" onclick="setMobileBaoDateType('scheduled')" class="py-1.5 px-2 rounded-lg text-[11px] font-bold border border-primary bg-primary/10 text-primary cursor-pointer">
                    Lịch trống sẵn
                  </button>
                  <button type="button" id="mobile-btn-bao-custom" onclick="setMobileBaoDateType('custom')" class="py-1.5 px-2 rounded-lg text-[11px] font-bold border border-outline-variant bg-surface text-on-surface-variant cursor-pointer">
                    + Tự chọn ngày riêng
                  </button>
                </div>
                --}}

                                    <div id="mobile-scheduled-wrap" class="relative">
                                        <select id="mobile_ngay_khoi_hanh" onchange="onMobileDepartureChange(this)"
                                            class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 appearance-none font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 cursor-pointer">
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
                                                    $groupLabel = "{$depDisplayDate} - Xe {$dep->tong_so_cho} chỗ (Còn {$dep->so_cho_trong} chỗ)";
                                                    $privateLabel = $isFullyEmpty
                                                        ? "{$depDisplayDate} - Bao trọn xe {$dep->tong_so_cho} chỗ (Trống 100%)"
                                                        : "{$depDisplayDate} - Đã có khách ghép (Không thể bao)";
                                                @endphp
                                                <option value="{{ $depDateStr }}" data-dep-id="{{ $dep->id }}"
                                                    data-seats="{{ max(1, (int) $dep->tong_so_cho) }}"
                                                    data-remaining="{{ (int) $dep->so_cho_trong }}"
                                                    data-fully-empty="{{ $isFullyEmpty ? '1' : '0' }}"
                                                    data-group-label="{{ $groupLabel }}"
                                                    data-private-label="{{ $privateLabel }}">{{ $groupLabel }}</option>
                                            @endforeach
                                        </select>
                                        <span
                                            class="material-symbols-outlined absolute right-4 top-3.5 text-on-surface-variant pointer-events-none">calendar_month</span>
                                    </div>

                                    {{-- Tạm thời ẩn form tự chọn ngày riêng & cỡ xe trên mobile
                <div id="mobile-custom-date-wrap" class="hidden flex-col gap-2">
                  <input type="date" id="mobile_custom_date" min="{{ date('Y-m-d') }}" value="{{ now()->addDays(3)->format('Y-m-d') }}"
                    class="w-full bg-surface border border-outline-variant rounded-xl px-3.5 py-2.5 font-body-md text-on-surface">
                  <select id="mobile_custom_seats" onchange="recalcMobilePrice()" class="w-full bg-surface border border-outline-variant rounded-xl px-3.5 py-2.5 font-body-md text-on-surface">
                    @foreach ([7, 16, 29, 45] as $seatOpt)
                      <option value="{{ $seatOpt }}" {{ $seatOpt === 16 ? 'selected' : '' }}>Xe riêng {{ $seatOpt }} chỗ</option>
                    @endforeach
                  </select>
                </div>
                --}}
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="font-label-md text-on-surface font-bold">Số lượng khách</label>
                                    <div
                                        class="flex items-center justify-between bg-surface border border-outline-variant rounded-xl px-4 py-2">
                                        <span class="font-body-md text-on-surface">Người lớn</span>
                                        <div class="flex items-center gap-3">
                                            <button type="button" onclick="adjustMobilePax(-1)"
                                                class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-primary/10 hover:text-primary transition-colors">-</button>
                                            <span id="mobile-pax-val"
                                                class="font-title-md font-bold text-on-surface w-4 text-center">1</span>
                                            <button type="button" onclick="adjustMobilePax(1)"
                                                class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-primary/10 hover:text-primary transition-colors">+</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" data-loading-text="Đang chuyển sang thanh toán..."
                                    class="mt-4 w-full py-3.5 bg-primary hover:bg-primary/90 text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                                    Đặt Tour Ngay
                                </button>
                            </form>

                            <!-- Tùy biến Lịch trình thông minh (chỉ khả dụng khi chọn Bao tour) -->
                            <div id="mobile-smart-customize-ghep-note"
                                class="mt-6 pt-5 border-t border-outline-variant/30 flex items-start gap-2 text-xs text-on-surface-variant leading-relaxed">
                                <span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-0.5">route</span>
                                <span>Tùy biến lịch trình thông minh chỉ áp dụng khi bạn chọn <strong>Bao tour (Xe riêng)</strong>.</span>
                            </div>
                            <div id="mobile-smart-customize-section" class="hidden mt-6 pt-6 border-t border-outline-variant/30">
                                <h4 class="font-label-md font-bold text-on-surface mb-2">Không thích lịch trình này?</h4>
                                <p class="font-body-sm text-on-surface-variant mb-4">Thêm/bớt địa điểm, hệ thống thuật toán
                                    sẽ đo quãng đường thực tế và tự xếp lại lịch trình cho khớp!</p>
                                <button type="button" id="toggle-edit-mode"
                                    class="w-full py-3 bg-secondary/10 hover:bg-secondary/20 text-secondary font-label-md font-bold rounded-xl transition-all flex items-center justify-center gap-2 border border-secondary/20 cursor-pointer">
                                    <span class="material-symbols-outlined text-[18px]">tune</span> <span
                                        id="edit-mode-text">Tùy biến lịch trình thông minh</span>
                                </button>
                            </div>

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
                <h3 class="text-lg text-slate-900 font-extrabold">Thêm địa điểm vào lịch trình</h3>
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
        const allDestinations = @json($allDestinations);
        const MOBILE_INITIAL_ITINERARIES = @json($tour->itineraries);
        let itineraries = JSON.parse(JSON.stringify(MOBILE_INITIAL_ITINERARIES));
        let editMode = false;
        let activeItineraryIdForAdd = null;

        const STARTING_POINT = {
            ten: "Điểm xuất phát (9.922, 106.347)",
            vi_do: 9.922,
            kinh_do: 106.347
        };

        function getDestLat(dest) {
            return dest ? parseFloat(dest.vi_do ?? dest.latitude ?? 0) : 0;
        }

        function getDestLng(dest) {
            return dest ? parseFloat(dest.kinh_do ?? dest.longitude ?? 0) : 0;
        }

        const FALLBACK_IMAGE_URL = @json(asset('images/vinh_long_sunset.jpg'));
        const ASSET_BASE_URL = @json(rtrim(asset(''), '/'));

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
            root.querySelectorAll('img[data-fallback-img="1"]').forEach(img => {
                if (img.dataset.fallbackBound === '1') return;
                img.dataset.fallbackBound = '1';
                const src = img.getAttribute('src') || '';
                if (!src || src === FALLBACK_IMAGE_URL) return;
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
                    if (img.src !== FALLBACK_IMAGE_URL) img.src = FALLBACK_IMAGE_URL;
                }, {
                    once: true
                });
            });
        }

        function getDayStartPoint(itineraryIndex) {
            for (let d = itineraryIndex - 1; d >= 0; d--) {
                const prevActs = itineraries[d]?.activities || [];
                for (let a = prevActs.length - 1; a >= 0; a--) {
                    const dest = prevActs[a]?.destination;
                    const lat = getDestLat(dest);
                    const lng = getDestLng(dest);
                    if (lat && lng) {
                        return {
                            ten: dest.ten || dest.name,
                            vi_do: lat,
                            kinh_do: lng
                        };
                    }
                }
            }
            return STARTING_POINT;
        }

        // Hàm tính khoảng cách Haversine (km * 1.25, đồng bộ với backend)
        function calcDistance(lat1, lon1, lat2, lon2) {
            if (lat1 == null || lon1 == null || lat2 == null || lon2 == null) return 0;
            const R = 6371; // Radius of earth in km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const rawKm = R * c;
            if (rawKm < 0.01) return 0;
            return Math.max(0.8, Math.round(rawKm * 1.25 * 10) / 10);
        }

        // Sắp xếp danh sách hoạt động theo điểm đến gần nhất (Nearest-Neighbor + 2-Opt)
        function sortActivitiesByShortestRoute(activities, startPoint = STARTING_POINT) {
            if (!activities || activities.length <= 1) return activities || [];

            const withCoords = [];
            const withoutCoords = [];

            activities.forEach(act => {
                if (getDestLat(act.destination) && getDestLng(act.destination)) {
                    withCoords.push(act);
                } else {
                    withoutCoords.push(act);
                }
            });

            if (withCoords.length <= 1) return [...withCoords, ...withoutCoords];

            const ordered = [];
            const remaining = [...withCoords];
            let curLat = startPoint.vi_do;
            let curLng = startPoint.kinh_do;

            while (remaining.length > 0) {
                let nearestIdx = 0;
                let minDist = Infinity;
                for (let i = 0; i < remaining.length; i++) {
                    const dist = calcDistance(curLat, curLng, getDestLat(remaining[i].destination), getDestLng(remaining[i]
                        .destination));
                    if (dist < minDist) {
                        minDist = dist;
                        nearestIdx = i;
                    }
                }
                const picked = remaining.splice(nearestIdx, 1)[0];
                ordered.push(picked);
                curLat = getDestLat(picked.destination);
                curLng = getDestLng(picked.destination);
            }

            const n = ordered.length;
            if (n >= 3) {
                let improved = true;
                let iter = 0;
                while (improved && iter < 40) {
                    improved = false;
                    iter++;
                    for (let i = 0; i < n - 1; i++) {
                        for (let k = i + 1; k < n; k++) {
                            const prevLat = i === 0 ? startPoint.vi_do : getDestLat(ordered[i - 1].destination);
                            const prevLng = i === 0 ? startPoint.kinh_do : getDestLng(ordered[i - 1].destination);
                            const iLat = getDestLat(ordered[i].destination);
                            const iLng = getDestLng(ordered[i].destination);
                            const kLat = getDestLat(ordered[k].destination);
                            const kLng = getDestLng(ordered[k].destination);

                            let curEdge = calcDistance(prevLat, prevLng, iLat, iLng);
                            let newEdge = calcDistance(prevLat, prevLng, kLat, kLng);

                            if (k + 1 < n) {
                                const nextLat = getDestLat(ordered[k + 1].destination);
                                const nextLng = getDestLng(ordered[k + 1].destination);
                                curEdge += calcDistance(kLat, kLng, nextLat, nextLng);
                                newEdge += calcDistance(iLat, iLng, nextLat, nextLng);
                            }

                            if (newEdge + 0.05 < curEdge) {
                                const reversed = ordered.slice(i, k + 1).reverse();
                                ordered.splice(i, k - i + 1, ...reversed);
                                improved = true;
                            }
                        }
                    }
                }
            }

            return [...ordered, ...withoutCoords];
        }

        // Cập nhật lại toàn bộ thứ tự điểm đến gần nhất & thời gian của một ngày (AI Smart Routing)
        function recalculateRouting(itineraryIndex) {
            let activities = itineraries[itineraryIndex].activities;
            if (!activities || activities.length === 0) return;

            const dayStartPoint = getDayStartPoint(itineraryIndex);
            activities = sortActivitiesByShortestRoute(activities, dayStartPoint);
            itineraries[itineraryIndex].activities = activities;

            const SPEED_KMH = 35;
            let currentClockMins = 8 * 60;

            for (let i = 0; i < activities.length; i++) {
                let currentAct = activities[i];
                let prevLat = i === 0 ? dayStartPoint.vi_do : (getDestLat(activities[i - 1].destination) || dayStartPoint
                    .vi_do);
                let prevLng = i === 0 ? dayStartPoint.kinh_do : (getDestLng(activities[i - 1].destination) || dayStartPoint
                    .kinh_do);
                let curLat = getDestLat(currentAct.destination);
                let curLng = getDestLng(currentAct.destination);

                let dist = (curLat && curLng) ? calcDistance(prevLat, prevLng, curLat, curLng) : 2.0;
                let travelMins = dist <= 0 ? 0 : Math.max(10, Math.round((dist / SPEED_KMH) * 60));

                currentAct.khoang_cach_km = dist.toFixed(1);
                currentAct.thoi_gian_di_chuyen_phut = travelMins;
                currentAct.travel_time_minutes = travelMins;

                if (i > 0) {
                    currentClockMins += travelMins;
                }

                let durationMins = 120;
                let existingStart = currentAct.gio_bat_dau ?? currentAct.time_start;
                let existingEnd = currentAct.gio_ket_thuc ?? currentAct.time_end;
                if (existingStart && existingEnd) {
                    let [sh, sm] = String(existingStart).split(':').map(n => parseInt(n, 10) || 0);
                    let [eh, em] = String(existingEnd).split(':').map(n => parseInt(n, 10) || 0);
                    let diff = (eh * 60 + em) - (sh * 60 + sm);
                    if (diff > 0) durationMins = diff;
                }

                let clampedStart = Math.min(23 * 60 + 50, currentClockMins);
                let startH = String(Math.floor(clampedStart / 60)).padStart(2, '0');
                let startM = String(clampedStart % 60).padStart(2, '0');
                let endClockMins = Math.min(23 * 60 + 59, clampedStart + durationMins);
                let endH = String(Math.floor(endClockMins / 60)).padStart(2, '0');
                let endM = String(endClockMins % 60).padStart(2, '0');

                currentAct.gio_bat_dau = `${startH}:${startM}:00`;
                currentAct.time_start = currentAct.gio_bat_dau;
                currentAct.gio_ket_thuc = `${endH}:${endM}:00`;
                currentAct.time_end = currentAct.gio_ket_thuc;

                currentClockMins = endClockMins;
            }
        }

        // Render Lịch trình
        function escapeMobileHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        window.toggleMobileDayDesc = function(dayIndex) {
            const descEl = document.getElementById(`mobile-day-desc-${dayIndex}`);
            const btnEl = document.getElementById(`mobile-day-desc-btn-${dayIndex}`);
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
                const dayNum = itinerary.ngay_thu ?? itinerary.day_number ?? (iIndex + 1);
                const dayTitle = escapeMobileHtml(itinerary.tieu_de ?? itinerary.title ?? `Ngày ${dayNum}`);
                const dayDescRaw = String(itinerary.mo_ta ?? itinerary.description ?? '').trim();
                const dayDesc = escapeMobileHtml(dayDescRaw);
                const isLongDesc = dayDescRaw.length > 140 || dayDescRaw.includes('\n');

                let dayHtml = `
            <div class="bg-white rounded-3xl shadow-sm border ${editMode ? 'border-emerald-500 ring-2 ring-emerald-500/15' : 'border-slate-200/80'} overflow-hidden">
              <div class="bg-gradient-to-r from-emerald-50/80 via-teal-50/40 to-white px-4 py-4 border-b border-slate-100">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full ${editMode ? 'bg-emerald-700' : 'bg-emerald-600'} text-white text-[11px] font-extrabold">
                    <i class="far fa-calendar-alt text-[10px]"></i>
                    <span>Ngày ${dayNum}</span>
                  </span>
                  <span class="text-[11px] font-semibold text-slate-500">${activities.length} điểm dừng</span>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 leading-snug">${dayTitle}</h3>
                ${dayDescRaw ? `
                <div class="mt-2.5 rounded-xl bg-white/80 border border-slate-200/70 px-3 py-2.5">
                  <p id="mobile-day-desc-${iIndex}" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line ${isLongDesc ? 'line-clamp-3' : ''}">${dayDesc}</p>
                  ${isLongDesc ? `
                  <button type="button" id="mobile-day-desc-btn-${iIndex}" onclick="toggleMobileDayDesc(${iIndex})" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 cursor-pointer">
                    <span>Xem thêm mô tả</span>
                    <i class="fas fa-chevron-down text-[9px]"></i>
                  </button>` : ''}
                </div>` : ''}
              </div>
              <div class="p-4">
                <div class="relative pl-8 flex flex-col gap-3.5">
                  <div class="absolute left-3 top-2 bottom-2 w-0.5 bg-gradient-to-b from-emerald-400 via-emerald-200 to-slate-200 rounded-full"></div>
          `;

                activities.forEach((act, aIndex) => {
                    globalOrder++;
                    const rawStart = act.gio_bat_dau ?? act.time_start ?? '';
                    const tStart = rawStart ? String(rawStart).substring(0, 5) : '';
                    const rawEnd = act.gio_ket_thuc ?? act.time_end ?? '';
                    const tEnd = rawEnd ? String(rawEnd).substring(0, 5) : '';
                    const timeRangeText = (tStart && tEnd) ? `${tStart} – ${tEnd}` : tStart;

                    const travelMins = parseInt(act.thoi_gian_di_chuyen_phut ?? act.travel_time_minutes ?? 0, 10) || 0;
                    const legKmVal = parseFloat(act.khoang_cach_km || 0);
                    const hasKm = Number.isFinite(legKmVal) && legKmVal > 0;
                    const actTitleRaw = String(act.tieu_de ?? act.title ?? '').trim();
                    const actDescRaw = String(act.mo_ta ?? act.description ?? '').trim();
                    const destNameRaw = act.destination ? String(act.destination.ten ?? act.destination.name ?? '').trim() : '';
                    const destLocRaw = act.destination ? String(act.destination.vi_tri ?? act.destination.location ?? '').trim() : '';
                    const primaryHeading = escapeMobileHtml(destNameRaw || actTitleRaw || `Điểm dừng #${globalOrder}`);
                    const showActivityTagline = Boolean(
                        actTitleRaw &&
                        destNameRaw &&
                        actTitleRaw.toLowerCase() !== destNameRaw.toLowerCase()
                    );

                    let rawDestImg = '';
                    if (act.destination && act.destination.hinh_anh) {
                        const imgs = typeof act.destination.hinh_anh === 'string'
                            ? JSON.parse(act.destination.hinh_anh)
                            : act.destination.hinh_anh;
                        if (imgs && imgs.length > 0) rawDestImg = imgs[0];
                    }
                    const destImg = resolveMediaUrl(rawDestImg, FALLBACK_IMAGE_URL);

                    if (travelMins > 0 || hasKm) {
                        const transitLead = (iIndex === 0 && aIndex === 0) ? 'Khởi hành đến điểm đầu tiên' : 'Di chuyển tiếp';
                        const transitSpecs = [hasKm ? `${legKmVal.toFixed(1)} km` : '', travelMins > 0 ? `~${travelMins} phút` : ''].filter(Boolean).join(' • ');
                        dayHtml += `
                  <div class="relative flex items-center -ml-8 pl-8">
                    <span class="absolute left-[9px] w-2.5 h-2.5 rounded-full bg-white border-2 border-emerald-400"></span>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 font-medium">
                      <i class="fas fa-car-side text-emerald-600 text-[10px]"></i>
                      <span>${transitLead}${transitSpecs ? ` • <strong class="text-slate-800">${transitSpecs}</strong>` : ''}</span>
                    </div>
                  </div>`;
                    }

                    dayHtml += `
                  <div class="relative group -ml-8 pl-8">
                    <span class="absolute left-0 top-3.5 w-6 h-6 rounded-full bg-emerald-700 text-white text-[11px] font-extrabold flex items-center justify-center ring-4 ring-white shadow-xs">${globalOrder}</span>
                    <div class="bg-white rounded-2xl p-3.5 border ${editMode ? 'border-emerald-300 ring-1 ring-emerald-200' : 'border-slate-200/80'} shadow-xs relative">
                      ${editMode ? `
                        <button type="button" onclick="removeActivity(${iIndex}, ${aIndex})" class="absolute top-3 right-3 w-7 h-7 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors cursor-pointer">
                          <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                      ` : ''}
                      ${timeRangeText ? `
                      <div class="mb-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/70 text-[11px] font-extrabold">
                          <i class="far fa-clock text-emerald-600 text-[10px]"></i>
                          <span>${timeRangeText}</span>
                        </span>
                      </div>` : ''}
                      ${act.destination ? `
                      <div class="w-full h-36 rounded-xl overflow-hidden mb-3 bg-slate-100 border border-slate-100" style="background-image: url('${FALLBACK_IMAGE_URL}'); background-size: cover; background-position: center;">
                        <img src="${destImg}" alt="${primaryHeading}" data-fallback-img="1" onerror="this.onerror=null;this.src='${FALLBACK_IMAGE_URL}';" class="w-full h-full object-cover" />
                      </div>` : ''}
                      <h4 class="text-sm font-extrabold text-slate-900 leading-snug pr-8">${primaryHeading}</h4>
                      ${showActivityTagline ? `
                      <p class="text-[11px] font-semibold text-emerald-700 mt-1 flex items-center gap-1">
                        <i class="fas fa-compass text-[10px]"></i>
                        <span>${escapeMobileHtml(actTitleRaw)}</span>
                      </p>` : ''}
                      ${actDescRaw ? `<p class="text-xs text-slate-600 leading-relaxed line-clamp-2 mt-1.5">${escapeMobileHtml(actDescRaw)}</p>` : ''}
                      ${(destLocRaw || destNameRaw) ? `
                      <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-start gap-1.5 text-[11px] text-slate-500">
                        <i class="fas fa-map-marker-alt text-rose-500 mt-0.5 shrink-0"></i>
                        <span class="leading-snug">${escapeMobileHtml(destLocRaw || destNameRaw)}</span>
                      </div>` : ''}
                    </div>
                  </div>
              `;
                });

                if (editMode) {
                    dayHtml += `
                  <div class="relative pt-1">
                    <button type="button" onclick="openAddModal(${iIndex})" class="w-full py-3 border-2 border-dashed border-emerald-400/60 text-emerald-700 text-xs font-bold rounded-2xl hover:bg-emerald-50 transition-all flex items-center justify-center gap-2 cursor-pointer">
                      <i class="fas fa-plus"></i>
                      <span>Thêm địa điểm vào Ngày ${dayNum}</span>
                    </button>
                  </div>
              `;
                }

                dayHtml += `</div></div></div>`;
                container.innerHTML += dayHtml;
            });
            attachImageTimeouts(container);
        }

        // Toggle Edit Mode (chỉ cho phép khi đặt Bao tour)
        document.getElementById('toggle-edit-mode')?.addEventListener('click', function() {
            if (mobileBookingMode !== 'bao_tour') {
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
                    window.showNotification('Đã mở chỉnh sửa lịch trình! Bạn có thể thêm hoặc xóa điểm đến bên dưới.', 'info');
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

        // Remove Activity
        window.removeActivity = function(iIndex, aIndex) {
            itineraries[iIndex].activities.splice(aIndex, 1);
            for (let d = iIndex; d < itineraries.length; d++) {
                recalculateRouting(d);
            }
            renderItinerary();
        };

        // Open Modal
        window.openAddModal = function(iIndex) {
            activeItineraryIdForAdd = iIndex;
            const modal = document.getElementById('add-destination-modal');
            const list = document.getElementById('destinations-list');
            list.innerHTML = '';

            const dayActs = itineraries[iIndex]?.activities || [];
            let refPoint = getDayStartPoint(iIndex);
            for (let a = dayActs.length - 1; a >= 0; a--) {
                if (getDestLat(dayActs[a]?.destination) && getDestLng(dayActs[a]?.destination)) {
                    refPoint = {
                        vi_do: getDestLat(dayActs[a].destination),
                        kinh_do: getDestLng(dayActs[a].destination)
                    };
                    break;
                }
            }

            const sortedDests = [...allDestinations].map(dest => {
                const lat = getDestLat(dest);
                const lng = getDestLng(dest);
                const distKm = (lat && lng) ? calcDistance(refPoint.vi_do, refPoint.kinh_do, lat, lng) : 999;
                return {
                    ...dest,
                    _distKm: distKm
                };
            }).sort((a, b) => a._distKm - b._distKm);

            sortedDests.forEach(dest => {
                const destName = dest.ten ?? dest.name ?? '';
                const destLoc = dest.vi_tri ?? dest.location ?? '';
                const distLabel = dest._distKm < 900 ?
                    `<span class="text-xs text-primary font-bold">• Cách ~${dest._distKm.toFixed(1)} km</span>` :
                    '';
                list.innerHTML += `
            <div class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition-colors gap-3 bg-white">
              <div class="min-w-0">
                <h4 class="text-sm font-bold text-slate-900">${escapeMobileHtml(destName)} ${distLabel}</h4>
                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">${escapeMobileHtml(destLoc)}</p>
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
        window.addDestination = function(destId) {
            const dest = allDestinations.find(d => d.id === destId);
            if (!dest) return;
            const destName = dest.ten ?? dest.name ?? '';
            const destDesc = dest.mo_ta_ngan ?? dest.short_desc ?? '';

            const act = {
                tieu_de: "Tham quan " + destName,
                title: "Tham quan " + destName,
                mo_ta: destDesc,
                description: destDesc,
                destination: dest,
                gio_bat_dau: null,
                time_start: null,
                gio_ket_thuc: null,
                time_end: null,
                thoi_gian_di_chuyen_phut: 0,
                travel_time_minutes: 0
            };

            itineraries[activeItineraryIdForAdd].activities.push(act);
            for (let d = activeItineraryIdForAdd; d < itineraries.length; d++) {
                recalculateRouting(d);
            }
            renderItinerary();

            document.getElementById('add-destination-modal')?.classList.replace('flex', 'hidden');
            if (window.showNotification) {
                window.showNotification('Đã thêm "' + destName + '" vào lịch trình!', 'success');
            }
        };

        // Initial render
        renderItinerary();

        let mobileBookingMode = 'ghep_doan';
        let mobileBaoDateType = 'scheduled';
        let mobileEffectiveSeats = {{ (int) $tour->so_cho_xe_chuan }};

        window.recalcMobilePrice = function() {
            const basePlusTickets = {{ (int) $tour->gia_co_ban + (int) $tour->tong_gia_ve }};
            const groupTravel = {{ (int) $tour->phi_di_chuyen }};
            const privateGuideFee = {{ (int) $tour->phiHdvDoanRieng() }};
            const emptySeatUnitFee = {{ (int) $tour->phiBuMotGheTrong() }};
            const minFillRatio = {{ \App\Models\TuaDuLich::PRIVATE_MIN_FILL_RATIO }};
            const pax = parseInt(document.getElementById('mobile-pax-val')?.innerText || '1', 10) || 1;
            const isBao = mobileBookingMode === 'bao_tour';
            if (isBao && mobileBaoDateType === 'custom') {
                mobileEffectiveSeats = parseInt(document.getElementById('mobile_custom_seats')?.value || '16', 10) ||
                16;
            }

            const minSeatsFloor = Math.max(1, Math.ceil(Math.max(1, mobileEffectiveSeats) * minFillRatio));
            const missingSeats = isBao ? Math.max(0, minSeatsFloor - pax) : 0;
            const emptySeatFee = missingSeats * emptySeatUnitFee;

            const displayPrice = isBao ?
                (basePlusTickets * pax + groupTravel + emptySeatFee) :
                (basePlusTickets + Math.round(groupTravel / Math.max(1, mobileEffectiveSeats)));
            const aiPrice = isBao ? basePlusTickets : displayPrice;

            const fmt = n => new Intl.NumberFormat('vi-VN').format(n) + 'đ';
            const caption = document.getElementById('mobile-price-caption');
            const disp = document.getElementById('mobile-tour-price-display');
            const unit = document.getElementById('mobile-price-unit');
            const bd = document.getElementById('mobile-bao-breakdown');
            if (caption) caption.innerText = isBao ? 'Giá bao trọn đoàn (Xe riêng)' :
                `Giá trọn gói từ (chia xe ${mobileEffectiveSeats} chỗ)`;
            if (disp) disp.innerText = fmt(displayPrice);
            if (unit) unit.innerText = isBao ? `/ trọn đoàn (${pax} khách)` : '/ khách';
            if (bd) {
                if (isBao) {
                    bd.classList.remove('hidden');
                    bd.innerText = `Gồm xe riêng ${fmt(groupTravel)}` +
                        (missingSeats > 0 ? ` + bù ${missingSeats}/${minSeatsFloor} ghế trống (${fmt(emptySeatFee)})` :
                            ` (đạt sàn ${minSeatsFloor} chỗ, miễn bù ghế)`);
                } else {
                    bd.classList.add('hidden');
                }
            }

            document.getElementById('mobile-form-ai-price').value = aiPrice;
            document.getElementById('mobile-form-travel-fee').value = isBao ? groupTravel : 0;
            document.getElementById('mobile-form-seat-count').value = mobileEffectiveSeats;
        };

        window.adjustMobilePax = function(delta) {
            const el = document.getElementById('mobile-pax-val');
            if (!el) return;
            const next = Math.min(mobileEffectiveSeats, Math.max(1, (parseInt(el.innerText, 10) || 1) + delta));
            el.innerText = next;
            document.getElementById('mobile-form-pax').value = next;
            recalcMobilePrice();
        };

        window.setMobileBookingMode = function(mode) {
            mobileBookingMode = mode === 'bao_tour' ? 'bao_tour' : 'ghep_doan';
            document.getElementById('mobile-form-booking-mode').value = mobileBookingMode;
            const btnGhep = document.getElementById('mobile-btn-mode-ghep');
            const btnBao = document.getElementById('mobile-btn-mode-bao');
            const baoDateMode = document.getElementById('mobile-bao-date-mode');
            const selectEl = document.getElementById('mobile_ngay_khoi_hanh');

            Array.from(selectEl?.options || []).forEach(opt => {
                if (!opt.value) return;
                if (mobileBookingMode === 'bao_tour') {
                    opt.textContent = opt.dataset.privateLabel || opt.textContent;
                    opt.disabled = opt.dataset.fullyEmpty !== '1';
                } else {
                    opt.textContent = opt.dataset.groupLabel || opt.textContent;
                    opt.disabled = parseInt(opt.dataset.remaining || '0', 10) <= 0;
                }
            });

            const mobileActiveCls =
                'flex flex-col items-start gap-0.5 px-3 py-2.5 rounded-xl border-2 border-primary bg-emerald-50/70 text-primary shadow-sm transition-all cursor-pointer text-left';
            const mobileInactiveCls =
                'flex flex-col items-start gap-0.5 px-3 py-2.5 rounded-xl border border-outline-variant bg-surface text-on-surface-variant transition-all cursor-pointer text-left';

            const smartSection = document.getElementById('mobile-smart-customize-section');
            const smartGhepNote = document.getElementById('mobile-smart-customize-ghep-note');

            if (mobileBookingMode === 'bao_tour') {
                btnGhep.className = mobileInactiveCls;
                btnBao.className = mobileActiveCls;
                smartSection?.classList.remove('hidden');
                smartGhepNote?.classList.add('hidden');
                // Tạm thời chỉ cho chọn lịch có sẵn trống 100% khi Bao tour (chưa quản lý lịch xe riêng)
                setMobileBaoDateType('scheduled');
            } else {
                btnGhep.className = mobileActiveCls;
                btnBao.className = mobileInactiveCls;
                smartSection?.classList.add('hidden');
                smartGhepNote?.classList.remove('hidden');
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
                itineraries = JSON.parse(JSON.stringify(MOBILE_INITIAL_ITINERARIES));
                if (typeof renderItinerary === 'function') {
                    renderItinerary();
                }
                setMobileBaoDateType('scheduled');
            }
        };

        window.setMobileBaoDateType = function(type) {
            mobileBaoDateType = 'scheduled';
            document.getElementById('mobile-form-is-custom-date').value = '0';
            recalcMobilePrice();
        };

        window.onMobileDepartureChange = function(selectEl) {
            const opt = selectEl && selectEl.options ? selectEl.options[selectEl.selectedIndex] : null;
            const seats = opt ? parseInt(opt.dataset.seats || '0', 10) : 0;
            mobileEffectiveSeats = seats > 0 ? seats : {{ (int) $tour->so_cho_xe_chuan }};
            document.getElementById('mobile-form-ngay-khoi-hanh').value = opt?.value || '';
            document.getElementById('mobile-form-departure-id').value = opt?.dataset.depId || '';
            recalcMobilePrice();
        };

        window.prepareMobileBookingSubmit = function() {
            if (mobileBookingMode === 'bao_tour' && mobileBaoDateType === 'custom') {
                const val = document.getElementById('mobile_custom_date')?.value;
                if (!val) {
                    showNotification('Vui lòng chọn ngày khởi hành riêng cho đoàn!', 'error');
                    return false;
                }
                document.getElementById('mobile-form-ngay-khoi-hanh').value = val;
                document.getElementById('mobile-form-departure-id').value = '';
            } else {
                const selectEl = document.getElementById('mobile_ngay_khoi_hanh');
                if (!selectEl || !selectEl.value) {
                    showNotification('Vui lòng chọn ngày khởi hành!', 'error');
                    return false;
                }
                document.getElementById('mobile-form-ngay-khoi-hanh').value = selectEl.value;
                document.getElementById('mobile-form-departure-id').value = selectEl.options[selectEl.selectedIndex]
                    ?.dataset.depId || '';
            }
            const mobileItinInput = document.getElementById('mobile-form-itineraries');
            if (mobileItinInput) {
                mobileItinInput.value = mobileBookingMode === 'bao_tour'
                    ? JSON.stringify(itineraries)
                    : '';
            }
            recalcMobilePrice();
            return true;
        };
    </script>
@endsection
