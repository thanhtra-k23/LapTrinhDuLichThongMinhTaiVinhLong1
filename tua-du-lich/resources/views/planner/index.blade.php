@extends('layouts.app')

@section('content')
    @php
        $days = max(1, min(4, (int) ($days ?? 3)));
        $nights = max(0, (int) ($nights ?? $days - 1));
        $pax = max(1, min(50, (int) ($pax ?? 2)));

        $rawBudget = trim((string) ($budget ?? 'Tiêu chuẩn'));
        $selectedBudget =
            $rawBudget === 'Cao cấp'
                ? 'Thoải mái'
                : (in_array($rawBudget, ['Tiết kiệm', 'Tiêu chuẩn', 'Thoải mái'], true)
                    ? $rawBudget
                    : 'Tiêu chuẩn');

        $startDate = (string) ($startDate ?? now()->addDays(3)->toDateString());
        $vehicle = in_array($vehicle ?? 'xe_may', ['xe_may', 'o_to'], true) ? (string) $vehicle : 'xe_may';
        $validStyles = ['miet_vuon_lang_gom', 'bien_duyen_hai', 'van_hoa_tam_linh', 'kham_pha_da_dang', 'thu_gian'];
        $style = in_array($style ?? 'miet_vuon_lang_gom', $validStyles, true) ? (string) $style : 'miet_vuon_lang_gom';
        $prompt = trim((string) ($prompt ?? ''));
        $currentVariant = max(0, (int) ($variant ?? request('variant', 0)));
        $nextVariant = $currentVariant + 1;

        $itinerary = is_array($itinerary ?? null) ? $itinerary : [];
        $durationText = $days > 1 ? "{$days} ngày {$nights} đêm" : '1 ngày';

        $itineraryTitle =
            (string) ($itinerary['title'] ??
                ($days > 1
                    ? "Lịch trình khám phá Vĩnh Long {$days} ngày {$nights} đêm"
                    : 'Lịch trình khám phá Vĩnh Long trong ngày'));

        $introGreeting =
            (string) ($itinerary['intro_greeting'] ??
                "Mình sẽ lên cho bạn lịch trình du lịch Vĩnh Long {$durationText}. Lịch trình ưu tiên tham quan cảnh đẹp miền Tây, trải nghiệm miệt vườn, check-in, thưởng thức đặc sản và nghỉ ngơi thoải mái, không chạy lịch quá dày.");
        $introVehicle =
            (string) ($itinerary['intro_vehicle'] ??
                'Mình đề xuất đi bằng xe máy hoặc ô tô cá nhân, kết hợp qua phà khám phá các điểm du lịch sinh thái và văn hóa địa phương.');
        $introStrategy =
            (string) ($itinerary['intro_strategy'] ??
                'Mình chọn lịch trình theo hướng kết hợp miệt vườn – làng gốm – văn hóa – check-in, chia theo từng khu vực để đỡ mất thời gian di chuyển.');

        $totalDuration = (string) ($itinerary['total_duration'] ?? $durationText);
        $originData = is_array($itinerary['origin'] ?? null) ? $itinerary['origin'] : [];
        $originName = (string) ($originData['name'] ?? 'Trường Đại học Trà Vinh (TVU)');
        $originLat = (float) ($originData['lat'] ?? 9.9234);
        $originLng = (float) ($originData['lng'] ?? 106.3465);

        $dayAccentPalette = [
            1 => [
                'hex' => '#047857',
                'badge_bg' => 'bg-emerald-700',
                'soft_bg' => 'bg-emerald-50',
                'soft_text' => 'text-emerald-800',
                'border' => 'border-emerald-200',
            ],
            2 => [
                'hex' => '#d97706',
                'badge_bg' => 'bg-amber-600',
                'soft_bg' => 'bg-amber-50',
                'soft_text' => 'text-amber-800',
                'border' => 'border-amber-200',
            ],
            3 => [
                'hex' => '#0369a1',
                'badge_bg' => 'bg-sky-700',
                'soft_bg' => 'bg-sky-50',
                'soft_text' => 'text-sky-800',
                'border' => 'border-sky-200',
            ],
            4 => [
                'hex' => '#7c3aed',
                'badge_bg' => 'bg-violet-600',
                'soft_bg' => 'bg-violet-50',
                'soft_text' => 'text-violet-800',
                'border' => 'border-violet-200',
            ],
        ];

        $rawDays = is_array($itinerary['days'] ?? null) ? $itinerary['days'] : [];
        $normalizedDays = [];
        $initialStopCount = 0;

        foreach ($rawDays as $dIdx => $dayItem) {
            $dayNum = (int) ($dayItem['day'] ?? $dIdx + 1);
            $dayNodes = is_array($dayItem['nodes'] ?? null) ? $dayItem['nodes'] : [];
            $rawSchedule = is_array($dayItem['schedule'] ?? null) ? $dayItem['schedule'] : [];

            if (empty($rawSchedule) && !empty($dayNodes)) {
                foreach ($dayNodes as $nItem) {
                    $rawSchedule[] = [
                        'time' => $nItem['start_time'] ?? '08:30',
                        'activity' => $nItem['activity'] ?? 'Tham quan ' . ($nItem['name'] ?? 'điểm đến Vĩnh Long'),
                        'kind' => 'sightseeing',
                        'is_destination' => true,
                        'destination_id' => $nItem['id'] ?? null,
                        'slug' => $nItem['slug'] ?? null,
                        'name' => $nItem['name'] ?? null,
                        'short_desc' => $nItem['short_desc'] ?? null,
                        'image' => $nItem['image'] ?? null,
                        'price' => (int) ($nItem['price'] ?? 0),
                        'vi_do' => $nItem['vi_do'] ?? $originLat,
                        'kinh_do' => $nItem['kinh_do'] ?? $originLng,
                        'vi_tri' => $nItem['vi_tri'] ?? 'Vĩnh Long',
                    ];
                }
            }

            $scheduleRows = [];
            foreach ($rawSchedule as $rIdx => $row) {
                $isDest = !empty($row['is_destination']);
                $slug = !empty($row['slug']) ? (string) $row['slug'] : null;
                $lat = isset($row['vi_do']) && $row['vi_do'] !== null ? (float) $row['vi_do'] : null;
                $lng = isset($row['kinh_do']) && $row['kinh_do'] !== null ? (float) $row['kinh_do'] : null;

                if ($isDest && ($lat === null || $lng === null)) {
                    foreach ($dayNodes as $nLookup) {
                        $sameSlug = $slug !== null && ($nLookup['slug'] ?? null) === $slug;
                        $sameName = !empty($row['name']) && ($nLookup['name'] ?? null) === $row['name'];
                        if ($sameSlug || $sameName) {
                            $lat = isset($nLookup['vi_do']) ? (float) $nLookup['vi_do'] : $lat;
                            $lng = isset($nLookup['kinh_do']) ? (float) $nLookup['kinh_do'] : $lng;
                            break;
                        }
                    }
                }

                if ($isDest) {
                    $initialStopCount++;
                }

                $detailUrl =
                    $slug !== null && \Illuminate\Support\Facades\Route::has('destination')
                        ? route('destination', $slug)
                        : null;

                $scheduleRows[] = [
                    'row_uid' => "d{$dayNum}-r{$rIdx}",
                    'time' => (string) ($row['time'] ?? '08:00'),
                    'activity' => (string) ($row['activity'] ?? ''),
                    'kind' => (string) ($row['kind'] ?? ($isDest ? 'sightseeing' : 'activity')),
                    'is_destination' => $isDest,
                    'destination_id' => $row['destination_id'] ?? null,
                    'slug' => $slug,
                    'detail_url' => $detailUrl,
                    'name' => (string) ($row['name'] ?? ($row['activity'] ?? '')),
                    'short_desc' => (string) ($row['short_desc'] ?? ''),
                    'image' => \App\Models\TuaDuLich::resolveImageUrl($row['image'] ?? null),
                    'price' => max(0, (int) ($row['price'] ?? 0)),
                    'vi_do' => $lat ?? $originLat,
                    'kinh_do' => $lng ?? $originLng,
                    'vi_tri' => (string) ($row['vi_tri'] ?? 'Vĩnh Long'),
                ];
            }

            $normalizedDays[] = [
                'day' => $dayNum,
                'title' => (string) ($dayItem['title'] ?? "Ngày {$dayNum} – Khám phá Vĩnh Long"),
                'date' => (string) ($dayItem['date'] ?? ''),
                'date_short' => (string) ($dayItem['date_short'] ?? ($dayItem['date'] ?? '')),
                'weekday' => (string) ($dayItem['weekday'] ?? ''),
                'highlight' => (string) ($dayItem['highlight'] ?? ''),
                'total_distance_km' => (float) ($dayItem['total_distance_km'] ?? 0),
                'travel_duration_text' => (string) ($dayItem['travel_duration_text'] ?? ''),
                'schedule' => $scheduleRows,
            ];
        }

        if ($initialStopCount === 0) {
            $initialStopCount = (int) ($itinerary['total_nodes'] ?? 0);
        }

        $budgetEstimate = is_array($itinerary['budget_estimate'] ?? null) ? $itinerary['budget_estimate'] : [];
        $budgetNote =
            (string) ($budgetEstimate['note'] ??
                "Ước tính cho 1 người, đi tự túc {$durationText}, chưa tính quãng đường từ nơi xuất phát.");
        $budgetItems = is_array($budgetEstimate['items'] ?? null) ? $budgetEstimate['items'] : [];

        if (empty($budgetItems)) {
            $legacyBreakdown = is_array($itinerary['budget_breakdown'] ?? null) ? $itinerary['budget_breakdown'] : [];
            $budgetItems = [
                [
                    'key' => 'transport',
                    'label' => 'Xăng xe, di chuyển',
                    'amount' => (int) ($legacyBreakdown['transport'] ?? $days * 70000),
                ],
                [
                    'key' => 'lodging',
                    'label' => $nights > 0 ? "Homestay/khách sạn {$nights} đêm" : 'Lưu trú (đi về trong ngày)',
                    'amount' => (int) ($legacyBreakdown['hotel'] ?? $nights * 200000),
                ],
                [
                    'key' => 'food',
                    'label' => "Ăn uống {$days} ngày",
                    'amount' => (int) ($legacyBreakdown['food'] ?? $days * 150000),
                ],
                [
                    'key' => 'tickets',
                    'label' => 'Vé tham quan, trải nghiệm',
                    'amount' => (int) ($legacyBreakdown['tickets'] ?? 200000),
                ],
                ['key' => 'misc', 'label' => 'Cà phê, phát sinh', 'amount' => $days * 50000],
            ];
        }

        $perPaxTotal =
            (int) ($budgetEstimate['per_pax_total'] ??
                ($itinerary['total_price_per_pax'] ?? collect($budgetItems)->sum('amount')));
        $groupTotal = (int) ($budgetEstimate['group_total'] ?? ($itinerary['grand_total'] ?? $perPaxTotal * $pax));

        $recommendedTours = collect($recommendedTours ?? []);
        $hasExactDurationMatch = (bool) ($hasExactDurationMatch ?? false);

        $destinationCatalog = collect($allDestinations ?? [])
            ->map(function ($dest) use ($originLat, $originLng) {
                $imgs = is_array($dest->hinh_anh ?? null)
                    ? $dest->hinh_anh
                    : (is_string($dest->hinh_anh ?? null)
                        ? (json_decode($dest->hinh_anh, true) ?:
                        [])
                        : []);
                $slug = !empty($dest->duong_dan) ? (string) $dest->duong_dan : null;

                return [
                    'id' => (int) ($dest->id ?? 0),
                    'slug' => $slug,
                    'detail_url' =>
                        $slug !== null && \Illuminate\Support\Facades\Route::has('destination')
                            ? route('destination', $slug)
                            : null,
                    'name' => (string) ($dest->ten ?? 'Điểm tham quan Vĩnh Long'),
                    'short_desc' =>
                        (string) ($dest->mo_ta_ngan ?? 'Điểm tham quan văn hóa & sinh thái đặc sắc tại Vĩnh Long.'),
                    'vi_tri' => (string) ($dest->vi_tri ?? 'Vĩnh Long'),
                    'vi_do' => (float) ($dest->vi_do ?: $originLat),
                    'kinh_do' => (float) ($dest->kinh_do ?: $originLng),
                    'price' => max(0, (int) ($dest->gia_ve ?? 0)),
                    'image' => \App\Models\TuaDuLich::resolveImageUrl($imgs[0] ?? null),
                ];
            })
            ->values()
            ->all();

        $catalogNames = collect($destinationCatalog)->pluck('name')->map(fn($n) => mb_strtolower((string) $n))->all();
        foreach ($normalizedDays as $dItem) {
            foreach ($dItem['schedule'] as $sRow) {
                if (!empty($sRow['is_destination']) && !empty($sRow['name'])) {
                    $lowerName = mb_strtolower($sRow['name']);
                    if (!in_array($lowerName, $catalogNames, true)) {
                        $catalogNames[] = $lowerName;
                        $destinationCatalog[] = [
                            'id' => (int) ($sRow['destination_id'] ?? 0),
                            'slug' => $sRow['slug'],
                            'detail_url' => $sRow['detail_url'],
                            'name' => $sRow['name'],
                            'short_desc' => $sRow['short_desc'] ?: 'Điểm tham quan nổi bật tại Vĩnh Long.',
                            'vi_tri' => $sRow['vi_tri'] ?: 'Vĩnh Long',
                            'vi_do' => (float) $sRow['vi_do'],
                            'kinh_do' => (float) $sRow['kinh_do'],
                            'price' => (int) $sRow['price'],
                            'image' => $sRow['image'],
                        ];
                    }
                }
            }
        }

        $fallbackLandmarks = [
            [
                'name' => 'Nhà cổ Cai Cường',
                'vi_tri' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2745,
                'kinh_do' => 105.9875,
                'price' => 20000,
                'short_desc' => 'Ngôi nhà cổ kiến trúc Đông – Tây giao thoa nổi tiếng trên cù lao An Bình.',
            ],
            [
                'name' => 'Vườn trái cây Sáu Giao',
                'vi_tri' => 'An Bình, Long Hồ, Vĩnh Long',
                'vi_do' => 10.268,
                'kinh_do' => 105.978,
                'price' => 40000,
                'short_desc' => 'Trải nghiệm hái chôm chôm, nhãn xuồng và thưởng thức trái cây miệt vườn tại chỗ.',
            ],
            [
                'name' => 'Làng gạch gốm Mang Thít',
                'vi_tri' => 'Mang Thít, Vĩnh Long',
                'vi_do' => 10.1856,
                'kinh_do' => 106.0125,
                'price' => 0,
                'short_desc' => 'Di sản vương quốc lò gạch gốm đỏ trăm năm soi bóng bên dòng kênh Thầy Cai.',
            ],
            [
                'name' => 'Chợ nổi Trà Ôn',
                'vi_tri' => 'Trà Ôn, Vĩnh Long',
                'vi_do' => 9.9614,
                'kinh_do' => 105.9186,
                'price' => 0,
                'short_desc' => 'Nét văn hóa giao thương mộc mạc trên sông Hậu mỗi buổi sớm mai.',
            ],
        ];
        foreach ($fallbackLandmarks as $fb) {
            $lowerName = mb_strtolower($fb['name']);
            if (!in_array($lowerName, $catalogNames, true)) {
                $catalogNames[] = $lowerName;
                $destinationCatalog[] = [
                    'id' => 0,
                    'slug' => null,
                    'detail_url' => null,
                    'name' => $fb['name'],
                    'short_desc' => $fb['short_desc'],
                    'vi_tri' => $fb['vi_tri'],
                    'vi_do' => $fb['vi_do'],
                    'kinh_do' => $fb['kinh_do'],
                    'price' => $fb['price'],
                    'image' => \App\Models\TuaDuLich::resolveImageUrl(null),
                ];
            }
        }

        $isPlannerLoggedIn =
            (bool) (session('is_logged_in') &&
                (session('user_id') || session('user_name') || session('username') || session('user')));

        $plannerBootPayload = [
            'pax' => $pax,
            'days_count' => $days,
            'budget_tier' => $selectedBudget,
            'vehicle' => $vehicle,
            'style' => $style,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'prompt' => $prompt,
            'variant' => $currentVariant,
            'title' => $itineraryTitle,
            'intro_greeting' => $introGreeting,
            'intro_vehicle' => $introVehicle,
            'intro_strategy' => $introStrategy,
            'total_duration' => $totalDuration,
            'total_distance_km' => (float) ($itinerary['total_distance_km'] ?? 0),
            'is_logged_in' => $isPlannerLoggedIn,
            'has_custom_origin' => request()->filled('origin_lat') && request()->filled('origin_lng'),
            'loaded_saved_id' => $loadedSavedId ?? null,
            'loaded_share_token' => $loadedShareToken ?? null,
            'csrf_token' => csrf_token(),
            'save_url' => route('planner.saved.store'),
            'saved_list_url' => route('planner.saved.index'),
            'login_url' => route('login'),
            'origin' => [
                'name' => $originName,
                'lat' => $originLat,
                'lng' => $originLng,
            ],
            'days' => $normalizedDays,
            'budget' => [
                'note' => $budgetNote,
                'per_pax_total' => $perPaxTotal,
                'group_total' => $groupTotal,
                'items' => $budgetItems,
            ],
            'catalog' => $destinationCatalog,
        ];
    @endphp

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .planner-pin-tooltip {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 8px;
            color: #111827;
            font-weight: 700;
            font-size: 11px;
            padding: 3px 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
            white-space: nowrap;
        }

        .planner-pin-tooltip::before {
            display: none;
        }

        @media print {

            nav,
            footer,
            .no-print,
            #destination-picker-modal {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            .print-break-inside-avoid {
                break-inside: avoid;
            }
        }
    </style>

    <div class="bg-gray-50/70 min-h-screen pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
            <!-- Breadcrumb -->
            <div class="flex items-center justify-between flex-wrap gap-2 text-xs text-gray-500 no-print">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}"
                        class="hover:text-green-700 font-medium flex items-center gap-1.5 transition">
                        <i class="fas fa-home text-[11px] text-green-600"></i>
                        <span>Trang chủ</span>
                    </a>
                    <i class="fas fa-chevron-right text-[9px] text-gray-400"></i>
                    <span class="text-green-700 font-semibold">Lập lịch trình khám phá Vĩnh Long thông minh</span>
                </div>
                <a href="#recommended-tours-section"
                    class="text-emerald-700 hover:text-emerald-800 font-semibold flex items-center gap-1">
                    <span>Muốn đi tour trọn gói có xe &amp; HDV?</span>
                    <i class="fas fa-arrow-down text-[10px]"></i>
                </a>
            </div>

            <!-- 1. TOP CUSTOMIZER FORM -->
            <form id="planner-customizer-form" action="{{ route('planner') }}" method="GET"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 no-print">
                <input type="hidden" name="variant" id="planner-variant-input" value="0">
                <input type="hidden" name="origin_lat" id="planner-origin-lat" value="{{ request('origin_lat') }}">
                <input type="hidden" name="origin_lng" id="planner-origin-lng" value="{{ request('origin_lng') }}">
                <input type="hidden" name="origin_name" id="planner-origin-name" value="{{ request('origin_name') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <div>
                        <label for="planner-start-date"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Ngày
                            khởi hành</label>
                        <input id="planner-start-date" type="date" name="start_date" value="{{ $startDate }}"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="planner-days"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Thời
                            lượng</label>
                        <select id="planner-days" name="days"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                            <option value="1" @selected($days === 1)>1 ngày</option>
                            <option value="2" @selected($days === 2)>2 ngày 1 đêm</option>
                            <option value="3" @selected($days === 3)>3 ngày 2 đêm</option>
                            <option value="4" @selected($days === 4)>4 ngày 3 đêm</option>
                        </select>
                    </div>

                    <div>
                        <label for="planner-pax"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Số
                            người</label>
                        <input id="planner-pax" type="number" name="pax" min="1" max="50"
                            value="{{ $pax }}"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="planner-vehicle"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Phương
                            tiện</label>
                        <select id="planner-vehicle" name="vehicle"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                            <option value="xe_may" @selected($vehicle === 'xe_may')>Xe máy</option>
                            <option value="o_to" @selected($vehicle === 'o_to')>Ô tô</option>
                        </select>
                    </div>

                    <div>
                        <label for="planner-style"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Phong
                            cách</label>
                        <select id="planner-style" name="style"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                            <option value="miet_vuon_lang_gom" @selected($style === 'miet_vuon_lang_gom')>Miệt vườn – Làng gốm</option>
                            <option value="bien_duyen_hai" @selected($style === 'bien_duyen_hai')>Biển – Điện gió – Duyên hải</option>
                            <option value="van_hoa_tam_linh" @selected($style === 'van_hoa_tam_linh')>Văn hóa – Tâm linh</option>
                            <option value="kham_pha_da_dang" @selected($style === 'kham_pha_da_dang')>Khám phá đa dạng</option>
                            <option value="thu_gian" @selected($style === 'thu_gian')>Nghỉ dưỡng thư giãn</option>
                        </select>
                    </div>

                    <div>
                        <label for="planner-budget"
                            class="block text-[11px] font-bold uppercase tracking-wide text-gray-500 mb-1.5 whitespace-nowrap">Mức
                            chi tiêu</label>
                        <select id="planner-budget" name="budget"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3 py-2 text-sm font-semibold text-gray-800 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                            <option value="Tiết kiệm" @selected($selectedBudget === 'Tiết kiệm')>Tiết kiệm</option>
                            <option value="Tiêu chuẩn" @selected($selectedBudget === 'Tiêu chuẩn')>Tiêu chuẩn</option>
                            <option value="Thoải mái" @selected($selectedBudget === 'Thoải mái')>Thoải mái</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3.5 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
                    <div class="relative flex-1">
                        <span
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-emerald-600 pointer-events-none">
                            <i class="fas fa-comment-dots text-sm"></i>
                        </span>
                        <input type="text" name="prompt" value="{{ $prompt }}"
                            placeholder="Nhập thêm mong muốn (VD: thích chụp ảnh lò gạch cổ Mang Thít, ăn đặc sản miệt vườn, lịch trình thoáng không chạy dày...)"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50/70 pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:border-green-600 focus:ring-2 focus:ring-green-600/15 focus:outline-none transition">
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="submit" onclick="resetPlannerVariant()" data-loading-text="Đang tạo lịch trình..."
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-green-700 hover:bg-green-800 text-white text-xs sm:text-[13px] font-bold shadow-sm transition cursor-pointer whitespace-nowrap">
                            <i class="fas fa-compass text-xs"></i>
                            <span>Tạo lịch trình</span>
                        </button>

                        <button type="button" id="btn-next-variant" data-next-variant="{{ $nextVariant }}"
                            onclick="submitNextPlannerVariant(this)"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs sm:text-[13px] font-bold shadow-xs transition cursor-pointer whitespace-nowrap"
                            title="Xoay vòng gợi ý sang các điểm tham quan khác trong cơ sở dữ liệu">
                            <i class="fas fa-sync-alt text-xs text-amber-700"></i>
                            <span>Đổi gợi ý</span>
                            @if ($currentVariant > 0)
                                <span
                                    class="px-1.5 py-0.5 rounded-md bg-amber-200/80 text-amber-950 text-[10px] font-extrabold">#{{ $currentVariant + 1 }}</span>
                            @endif
                        </button>

                        <button type="button" id="btn-smart-sort" onclick="smartSortCurrentItinerary()"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-xs sm:text-[13px] font-bold shadow-xs transition cursor-pointer whitespace-nowrap"
                            title="Tự động sắp xếp lại thứ tự và khung giờ các điểm bạn đã chọn theo tuyến đường ngắn nhất">
                            <i class="fas fa-wand-magic-sparkles text-xs text-indigo-700"></i>
                            <span>Sắp xếp thông minh</span>
                        </button>

                        <div class="relative" id="planner-tools-menu-wrap">
                            <button type="button" id="btn-planner-tools-menu" onclick="togglePlannerToolsMenu()"
                                class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold transition cursor-pointer">
                                <i class="fas fa-list-ul text-xs text-emerald-700"></i>
                                <span>Tùy chọn</span>
                                <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                            </button>

                            <div id="planner-tools-dropdown"
                                class="hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-gray-200 shadow-xl py-2 z-40">
                                <button type="button" id="btn-pick-origin-map"
                                    onclick="togglePlannerToolsMenu(false); togglePickOriginOnMap();"
                                    class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-gray-50 flex items-center gap-2.5 transition cursor-pointer">
                                    <i class="fas fa-map-pin w-4 text-center text-rose-600"></i>
                                    <span id="btn-pick-origin-text">Chọn trên bản đồ</span>
                                </button>

                                <button type="button" id="btn-use-current-location"
                                    onclick="togglePlannerToolsMenu(false); useCurrentLocationAsOrigin(true);"
                                    class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-sky-50 flex items-center gap-2.5 transition cursor-pointer">
                                    <i class="fas fa-location-crosshairs w-4 text-center text-sky-600"></i>
                                    <span>Vị trí hiện tại</span>
                                </button>

                                <button type="button" id="btn-save-planner"
                                    onclick="togglePlannerToolsMenu(false); savePlannerItinerary(this);"
                                    class="w-full px-4 py-2.5 text-left text-sm font-semibold text-emerald-800 hover:bg-emerald-50 flex items-center gap-2.5 transition cursor-pointer">
                                    <i class="fas fa-bookmark w-4 text-center text-emerald-700"></i>
                                    <span>Lưu lịch trình</span>
                                </button>

                                <button type="button" onclick="togglePlannerToolsMenu(false); sharePlannerItinerary();"
                                    class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-gray-50 flex items-center gap-2.5 transition cursor-pointer">
                                    <i class="fas fa-share-alt w-4 text-center text-emerald-600"></i>
                                    <span>Chia sẻ</span>
                                </button>

                                @if ($isPlannerLoggedIn)
                                    <div class="my-1 border-t border-gray-100"></div>
                                    <a href="{{ route('planner.saved.index') }}"
                                        class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-gray-50 flex items-center justify-between gap-2 transition">
                                        <span class="flex items-center gap-2.5">
                                            <i class="fas fa-folder-open w-4 text-center text-emerald-700"></i>
                                            <span>Đã lưu</span>
                                        </span>
                                        @if (($savedCount ?? 0) > 0)
                                            <span id="saved-planner-count-badge"
                                                class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold">{{ $savedCount }}</span>
                                        @endif
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- 2. COMPACT SUMMARY HEADER CARD -->
            <section
                class="bg-gradient-to-r from-emerald-50 via-white to-amber-50/50 rounded-2xl border border-emerald-100 shadow-sm p-5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                <i class="fas fa-leaf text-[10px]"></i>
                                Gợi ý thông minh
                            </span>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                <i class="far fa-clock text-[10px] text-emerald-700"></i>
                                {{ $totalDuration }}
                            </span>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                <i class="fas fa-users text-[10px] text-emerald-700"></i>
                                {{ $pax }} người • {{ $selectedBudget }}
                            </span>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                <i
                                    class="fas {{ $vehicle === 'o_to' ? 'fa-car' : 'fa-motorcycle' }} text-[10px] text-emerald-700"></i>
                                {{ $vehicle === 'o_to' ? 'Ô tô cá nhân' : 'Xe máy' }}
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">
                            {{ $itineraryTitle }}
                        </h1>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $introGreeting }} {{ $introStrategy }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <div
                            class="px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200/80 shadow-xs text-center min-w-[110px]">
                            <div class="text-[11px] font-semibold text-gray-500">Điểm dừng</div>
                            <div class="text-base font-extrabold text-emerald-700 mt-0.5">
                                <span id="summary-stop-count">{{ $initialStopCount }}</span> điểm
                            </div>
                        </div>
                        <div
                            class="px-3.5 py-2.5 rounded-xl bg-white border border-amber-200/80 shadow-xs text-center min-w-[135px]">
                            <div class="text-[11px] font-semibold text-gray-500">Dự kiến / người</div>
                            <div class="text-base font-extrabold text-amber-800 mt-0.5">
                                ~<span id="summary-per-pax-amount">{{ number_format($perPaxTotal, 0, ',', '.') }}đ</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. MAIN 2-COLUMN WORKSPACE -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- LEFT COLUMN: Sequential Multi-Day Schedule Tables (6 Cols - 50%) -->
                <div class="lg:col-span-6 space-y-6">
                    @if (count($normalizedDays) > 0)
                        <!-- Quick Jump Pills -->
                        <div
                            class="bg-white rounded-2xl shadow-sm border border-gray-100 px-3.5 py-2.5 flex items-center gap-2 overflow-x-auto no-print">
                            <span
                                class="text-[11px] font-bold text-gray-400 uppercase tracking-wider shrink-0 mr-1">Xem:</span>
                            <div class="flex items-center gap-1.5 flex-nowrap">
                                @foreach ($normalizedDays as $dayData)
                                    @php
                                        $dNum = (int) $dayData['day'];
                                        $accent = $dayAccentPalette[$dNum] ?? $dayAccentPalette[1];
                                    @endphp
                                    <button type="button" onclick="jumpToDayCard({{ $dNum }})"
                                        class="day-jump-pill inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold border {{ $accent['border'] }} {{ $accent['soft_bg'] }} {{ $accent['soft_text'] }} hover:shadow-sm transition cursor-pointer whitespace-nowrap shrink-0"
                                        data-jump-day="{{ $dNum }}">
                                        <span class="w-2 h-2 rounded-full {{ $accent['badge_bg'] }} shrink-0"></span>
                                        <span>Ngày {{ $dNum }}</span>
                                        @if (!empty($dayData['date_short']))
                                            <span
                                                class="opacity-70 font-medium text-[11px]">{{ $dayData['date_short'] }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- All Day Cards Rendered Sequentially Top-to-Bottom -->
                        @foreach ($normalizedDays as $dayData)
                            @php
                                $dNum = (int) $dayData['day'];
                                $accent = $dayAccentPalette[$dNum] ?? $dayAccentPalette[1];
                                $dateBadgeParts = array_filter([
                                    $dayData['date_short'] ?? '',
                                    $dayData['weekday'] ?? '',
                                ]);
                            @endphp
                            <article id="day-card-{{ $dNum }}"
                                class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-24 print-break-inside-avoid">
                                <!-- Day Card Header -->
                                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/70 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span
                                                class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-lg text-white text-xs font-extrabold {{ $accent['badge_bg'] }}">
                                                Ngày {{ $dNum }}
                                            </span>
                                            @if (!empty($dateBadgeParts))
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white border border-gray-200 text-gray-700 text-xs font-semibold">
                                                    <i class="far fa-calendar-alt text-[11px] text-emerald-700"></i>
                                                    <span>{{ implode(' – ', $dateBadgeParts) }}</span>
                                                </span>
                                            @endif
                                                <span id="day-distance-label-{{ $dNum }}" class="text-xs text-gray-500 font-medium whitespace-nowrap">
                                                    @if (($dayData['total_distance_km'] ?? 0) > 0)
                                                        • ~{{ number_format((float) $dayData['total_distance_km'], 1) }} km
                                                    @endif
                                                </span>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-1.5 shrink-0 no-print">
                                            <button type="button" onclick="openCustomActivityModal({{ $dNum }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-white hover:bg-gray-100 text-gray-700 border border-gray-200 text-xs font-bold transition cursor-pointer whitespace-nowrap">
                                                <span>+ Hoạt động tự do</span>
                                            </button>
                                            <button type="button"
                                                onclick="openDestinationModal({{ $dNum }}, null)"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer whitespace-nowrap">
                                                <span>+ Thêm điểm đến</span>
                                            </button>
                                        </div>
                                    </div>
                                    <h2
                                        class="text-base sm:text-lg font-extrabold text-gray-900 tracking-tight leading-snug">
                                        {{ $dayData['title'] }}
                                    </h2>
                                </div>
                                <div id="day-overload-warning-{{ $dNum }}"
                                    class="hidden px-5 py-2.5 bg-amber-50 border-b border-amber-200 text-xs font-semibold text-amber-900 flex items-center gap-2">
                                    <i class="fas fa-exclamation-triangle text-amber-600"></i>
                                    <span id="day-overload-warning-text-{{ $dNum }}"></span>
                                </div>

                                <!-- Clean Thời gian | Hoạt động Table -->
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-gray-100 bg-white text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                                <th class="py-3 pl-5 pr-3 w-24 sm:w-28">Thời gian</th>
                                                <th class="py-3 pl-3 pr-5">Hoạt động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="day-schedule-body-{{ $dNum }}"
                                            class="divide-y divide-gray-100 text-sm">
                                            @foreach ($dayData['schedule'] as $row)
                                                <tr class="hover:bg-gray-50/70 transition-colors group"
                                                    data-row-uid="{{ $row['row_uid'] }}">
                                                    <td class="py-3.5 pl-5 pr-3 align-top whitespace-nowrap">
                                                        <span
                                                            class="inline-block font-mono font-bold text-sm px-2 py-0.5 rounded-md {{ !empty($row['is_destination']) ? $accent['soft_bg'] . ' ' . $accent['soft_text'] : 'bg-gray-100 text-gray-700' }}">
                                                            {{ $row['time'] }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3.5 pl-3 pr-5 align-top">
                                                        <div class="font-semibold text-gray-900 leading-snug">
                                                            {{ $row['activity'] }}
                                                        </div>

                                                        @if (!empty($row['is_destination']))
                                                            @if (!empty($row['short_desc']))
                                                                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                                                    {{ $row['short_desc'] }}
                                                                </p>
                                                            @endif
                                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                                <span
                                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ ((int) $row['price']) > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                                                    <i class="fas fa-ticket-alt text-[10px]"></i>
                                                                    <span>{{ ((int) $row['price']) > 0 ? 'Vé: ' . number_format((int) $row['price'], 0, ',', '.') . 'đ' : 'Miễn phí vé' }}</span>
                                                                </span>

                                                                @if (!empty($row['detail_url']))
                                                                    <a href="{{ $row['detail_url'] }}"
                                                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 hover:border-emerald-500 text-emerald-700 text-[11px] font-bold transition">
                                                                        <span>Chi tiết &rarr;</span>
                                                                    </a>
                                                                @endif

                                                                <button type="button"
                                                                    onclick="focusStopOnMap({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                                    class="no-print inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 hover:border-emerald-500 hover:text-emerald-700 text-gray-600 text-[11px] font-semibold transition cursor-pointer">
                                                                    <i
                                                                        class="fas fa-map-marker-alt text-[10px] text-emerald-600"></i>
                                                                    <span>Định vị bản đồ</span>
                                                                </button>

                                                                <button type="button"
                                                                    onclick="openDestinationModal({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                                    class="no-print inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 hover:border-amber-500 hover:text-amber-700 text-gray-600 text-[11px] font-semibold transition cursor-pointer">
                                                                    <i class="fas fa-exchange-alt text-[10px]"></i>
                                                                    <span>Đổi</span>
                                                                </button>

                                                                <button type="button"
                                                                    onclick="removeDestinationRow({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                                    class="no-print inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white border border-gray-200 hover:border-red-400 hover:text-red-600 text-gray-500 text-[11px] font-semibold transition cursor-pointer">
                                                                    <i class="fas fa-trash-alt text-[10px]"></i>
                                                                    <span>Xóa</span>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Day Highlight Callout -->
                                @if (!empty($dayData['highlight']))
                                    <div
                                        class="px-5 py-3.5 bg-gradient-to-r from-emerald-50/90 via-emerald-50/40 to-amber-50/80 border-t border-emerald-100 flex items-start gap-2.5 text-sm text-gray-800">
                                        <span
                                            class="w-6 h-6 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                            <i class="fas fa-star text-xs"></i>
                                        </span>
                                        <p class="leading-relaxed">
                                            <strong class="font-extrabold text-emerald-900">Điểm nhấn:</strong>
                                            <span>{{ $dayData['highlight'] }}</span>
                                        </p>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    @endif
                </div>

                <!-- RIGHT COLUMN: Interactive Map & Realistic Budget Table (6 Cols - 50%, Sticky) -->
                <div class="lg:col-span-6 lg:sticky lg:top-20 space-y-6">
                    <!-- Interactive Map Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-4 border-b border-gray-100 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                        <i class="fas fa-map-marked-alt text-sm"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-base font-extrabold text-gray-900 leading-tight">Các điểm khám phá
                                            Vĩnh Long</h3>
                                        <p class="text-[11px] text-gray-500">Bản đồ cụm điểm tham quan &amp; lộ trình gợi ý
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 no-print">
                                    <button type="button" onclick="openGoogleMapsForActiveDay()"
                                        title="Mở dẫn đường Google Maps"
                                        class="px-2.5 py-1.5 rounded-lg border border-sky-200 bg-sky-50 hover:bg-sky-600 hover:text-white text-sky-800 text-xs font-semibold flex items-center gap-1 transition cursor-pointer">
                                        <i class="fas fa-directions text-[11px]"></i>
                                        <span>Google Maps</span>
                                    </button>
                                    <button type="button" id="btn-toggle-satellite" onclick="toggleMapSatellite()"
                                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-emerald-700 hover:text-white hover:border-emerald-700 text-gray-700 text-xs font-semibold flex items-center gap-1 transition cursor-pointer">
                                        <i class="fas fa-layer-group text-[11px]"></i>
                                        <span id="satellite-btn-text">Vệ tinh</span>
                                    </button>
                                    <button type="button" onclick="fitActiveMapBounds()"
                                        title="Căn chỉnh toàn bộ điểm trên bản đồ"
                                        class="p-1.5 rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs transition cursor-pointer">
                                        <i class="fas fa-expand text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Origin Address Search -->
                            <div class="flex items-center gap-2 no-print">
                                <div class="relative flex-1">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-gray-400 pointer-events-none">
                                        <i class="fas fa-search-location text-xs"></i>
                                    </span>
                                    <input id="origin-search-input" type="text"
                                        onkeydown="if(event.key==='Enter'){event.preventDefault();searchOriginAddress();}"
                                        placeholder="Tìm địa chỉ xuất phát (VD: Đại học Trà Vinh, Bến xe Vĩnh Long...)"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-8 pr-3 py-1.5 text-xs text-gray-800 placeholder:text-gray-400 focus:bg-white focus:border-emerald-600 focus:outline-none">
                                </div>
                                <button type="button" onclick="searchOriginAddress()"
                                    class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition cursor-pointer shrink-0">
                                    Tìm vị trí
                                </button>
                            </div>

                            <!-- Map Day Filter Pills -->
                            <div class="flex items-center gap-1.5 flex-wrap no-print" id="map-filter-pills">
                                <button type="button" onclick="setMapDayFilter('all')" data-map-filter="all"
                                    class="map-filter-btn px-3 py-1 rounded-full text-xs font-bold bg-emerald-700 text-white shadow-sm transition cursor-pointer">
                                    Tất cả các ngày
                                </button>
                                @foreach ($normalizedDays as $dayData)
                                    @php $dNum = (int) $dayData['day']; @endphp
                                    <button type="button" onclick="setMapDayFilter({{ $dNum }})"
                                        data-map-filter="{{ $dNum }}"
                                        class="map-filter-btn px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition cursor-pointer">
                                        Ngày {{ $dNum }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="relative w-full h-96 sm:h-[440px] bg-gray-100">
                            <div id="planner-map" class="w-full h-full z-10"></div>
                        </div>

                        <!-- Origin & Color Legend Footer -->
                        <div class="px-4 py-3 bg-gray-50/80 border-t border-gray-100 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-gray-800">
                                    <span
                                        class="w-3 h-3 rounded-full bg-gray-900 border-2 border-white shadow-sm inline-block"></span>
                                    <span id="origin-legend-text">Điểm mốc: {{ $originName }}
                                        ({{ number_format($originLat, 4) }}, {{ number_format($originLng, 4) }})</span>
                                </span>
                                <span id="map-visible-stops-label" class="text-emerald-700 font-bold">
                                    {{ $initialStopCount }} điểm dừng
                                </span>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap text-[11px] text-gray-600">
                                @foreach ($normalizedDays as $dayData)
                                    @php
                                        $dNum = (int) $dayData['day'];
                                        $accent = $dayAccentPalette[$dNum] ?? $dayAccentPalette[1];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 font-medium">
                                        <span
                                            class="w-2.5 h-2.5 rounded-full {{ $accent['badge_bg'] }} inline-block"></span>
                                        <span>Ngày {{ $dNum }}</span>
                                    </span>
                                @endforeach
                            </div>
                            <div id="leg-breakdown-box"
                                class="hidden pt-2 border-t border-gray-200/80 space-y-1 text-[11px] text-gray-600"></div>
                        </div>
                    </div>

                    <!-- Realistic Budget Table Card -->
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden print-break-inside-avoid">
                        <div class="p-5 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <span
                                    class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                                    <i class="fas fa-wallet text-base"></i>
                                </span>
                                <div>
                                    <h3 class="text-base font-extrabold text-gray-900">Dự trù kinh phí</h3>
                                    <p id="budget-note-text" class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                                        {{ $budgetNote }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr
                                        class="bg-gray-50/80 border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                        <th class="py-3 px-5">Khoản chi</th>
                                        <th class="py-3 px-5 text-right">Dự kiến</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($budgetItems as $bIdx => $bItem)
                                        @php
                                            $itemKey = (string) ($bItem['key'] ?? 'item_' . $bIdx);
                                            $itemLabel = (string) ($bItem['label'] ?? 'Khoản chi');
                                            $itemAmount = (int) ($bItem['amount'] ?? 0);
                                            $isEditableItem = in_array($itemKey, ['lodging', 'food', 'misc'], true);
                                        @endphp
                                        <tr id="budget-row-{{ $itemKey }}" class="hover:bg-gray-50/50">
                                            <td class="py-3 px-5 text-gray-700 font-medium">{{ $itemLabel }}</td>
                                            <td id="budget-amount-{{ $itemKey }}"
                                                class="py-3 px-5 text-right font-semibold text-gray-900 whitespace-nowrap">
                                                @if ($isEditableItem)
                                                    <input type="number" min="0" step="10000"
                                                        value="{{ $itemAmount }}"
                                                        oninput="onManualBudgetInput('{{ $itemKey }}', this.value)"
                                                        class="w-28 text-right rounded-lg border border-gray-200 bg-gray-50 px-2 py-1 text-xs font-bold text-gray-900 focus:bg-white focus:border-emerald-600 focus:outline-none">
                                                    <span class="text-xs text-gray-500">đ</span>
                                                @else
                                                    {{ number_format($itemAmount, 0, ',', '.') }}đ
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="border-t-2 border-emerald-100 bg-emerald-50/50">
                                        <td class="py-3.5 px-5 font-extrabold text-gray-900">Tổng cộng</td>
                                        <td id="budget-per-pax-total"
                                            class="py-3.5 px-5 text-right font-extrabold text-emerald-700 text-base whitespace-nowrap">
                                            {{ number_format($perPaxTotal, 0, ',', '.') }}đ
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if ($pax > 1)
                            <div
                                class="px-5 py-3.5 bg-amber-50/70 border-t border-amber-100 flex items-center justify-between gap-2 text-xs sm:text-sm">
                                <span class="text-amber-950 font-semibold">
                                    Tổng dự trù cho nhóm {{ $pax }} người:
                                </span>
                                <strong id="budget-group-total"
                                    class="text-amber-900 font-extrabold text-sm sm:text-base whitespace-nowrap">
                                    ~{{ number_format($groupTotal, 0, ',', '.') }}đ
                                </strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. BOTTOM SUPPLEMENTAL SECTION: RECOMMENDED PACKAGED TOURS -->
    <section id="recommended-tours-section" class="w-full py-12 bg-white border-t border-gray-200/80 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div class="max-w-3xl">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200 mb-2.5">
                        <i class="fas fa-bus text-[11px]"></i>
                        Lựa chọn bổ sung tiện lợi
                    </span>
                    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                        Gợi ý Tour trọn gói Vĩnh Long (nếu bạn muốn có xe đưa đón &amp; hướng dẫn viên)
                    </h2>
                    <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">
                        Lịch trình phía trên được thiết kế miễn phí cho chuyến đi <strong>tự túc</strong> linh hoạt theo
                        nhịp riêng của bạn. Nếu bạn muốn thảnh thơi không cần tự lái xe hay lo đặt bữa ăn, các <strong>tour
                            trọn gói</strong> dưới đây đã bao gồm sẵn xe đưa đón, ăn uống theo chương trình và hướng dẫn
                        viên bản địa đồng hành.
                    </p>
                </div>
                <a href="{{ route('tours') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800 shrink-0">
                    <span>Xem tất cả tour trọn gói</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            @if (!$hasExactDurationMatch && $recommendedTours->isNotEmpty())
                <div
                    class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-sm text-amber-950">
                    <span
                        class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    <div>
                        <p class="font-bold text-amber-900">
                            Hiện chưa có tour trọn gói
                            {{ $days > 1 ? $days . ' ngày ' . ($days - 1) . ' đêm' : '1 ngày' }}, gợi
                            ý bạn tour gần nhất đang mở lịch khởi hành
                        </p>
                        <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                            Bạn vẫn có thể đi tự túc trọn vẹn
                            {{ $days > 1 ? $days . ' ngày ' . ($days - 1) . ' đêm' : '1 ngày' }} theo bảng lịch trình phía
                            trên,
                            hoặc chọn một tour trọn gói có lịch khởi hành gần nhất bên dưới.
                        </p>
                    </div>
                </div>
            @endif

            @if ($recommendedTours->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($recommendedTours as $recTour)
                        @php
                            $recImgs = is_array($recTour->hinh_anh)
                                ? $recTour->hinh_anh
                                : (is_string($recTour->hinh_anh)
                                    ? (json_decode($recTour->hinh_anh, true) ?:
                                    [])
                                    : []);
                            $recThumb = \App\Models\TuaDuLich::resolveImageUrl($recImgs[0] ?? null);
                            $nextDep = $recTour->relationLoaded('departures')
                                ? $recTour->departures
                                    ->filter(
                                        fn($d) => ($d->loai_lich ?? 'ghep_doan') !== 'bao_tour' &&
                                            $d->trang_thai === 'available' &&
                                            (int) $d->so_cho_trong > 0 &&
                                            \Carbon\Carbon::parse($d->ngay_khoi_hanh)->gte(today()),
                                    )
                                    ->sortBy('ngay_khoi_hanh')
                                    ->first()
                                : null;
                            $tourPrice = (int) ($recTour->gia_tong ?? ($recTour->gia_co_ban ?? 0));
                        @endphp
                        <div
                            class="bg-gray-50/70 rounded-2xl border border-gray-200/80 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                <img src="{{ $recThumb }}" alt="{{ $recTour->ten }}"
                                    class="w-full h-full object-cover">
                                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 rounded-full bg-gray-900/80 text-white text-[11px] font-bold">
                                        {{ (int) $recTour->so_ngay > 1 ? $recTour->so_ngay . ' ngày ' . $recTour->so_dem . ' đêm' : '1 ngày' }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold">
                                        {{ $recTour->muc_ngan_sach ?? 'Tiêu chuẩn' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-base font-extrabold text-gray-900 line-clamp-2 leading-snug">
                                        {{ $recTour->ten }}</h3>
                                    <p class="text-xs text-gray-600 mt-1.5 line-clamp-2">{{ $recTour->tom_tat }}</p>
                                    @if ($nextDep)
                                        <p class="text-xs text-emerald-700 font-semibold mt-3 flex items-center gap-1.5">
                                            <i class="far fa-calendar-check"></i>
                                            <span>Khởi hành gần nhất:
                                                {{ \Carbon\Carbon::parse($nextDep->ngay_khoi_hanh)->format('d/m/Y') }} (còn
                                                {{ $nextDep->so_cho_trong }} chỗ)</span>
                                        </p>
                                    @endif
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-200/80 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] text-gray-500">Giá trọn gói từ</p>
                                        <p class="text-lg font-extrabold text-emerald-700">
                                            {{ number_format($tourPrice, 0, ',', '.') }}đ<span
                                                class="text-xs font-medium text-gray-500">/khách</span>
                                        </p>
                                    </div>
                                    <a href="{{ route('tour', $recTour->duong_dan) }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition shrink-0">
                                        <span>Xem &amp; Đặt Tour</span>
                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="p-6 rounded-2xl bg-gray-50 border border-gray-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-gray-800">Tham khảo danh sách Tour trọn gói Vĩnh Long đang mở bán
                        </p>
                        <p class="text-xs text-gray-600 mt-0.5">Xem đầy đủ lịch khởi hành ghép đoàn và tùy chọn bao xe
                            riêng cho nhóm gia đình, bạn bè.</p>
                    </div>
                    <a href="{{ route('tours') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition shrink-0">
                        <span>Khám phá Tour trọn gói</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- SOLID-BACKGROUND MODAL: ADD / SWAP DESTINATION -->
    <div id="destination-picker-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/60 no-print" role="dialog"
        aria-modal="true" aria-labelledby="dest-modal-title">
        <div
            class="bg-white rounded-2xl shadow-2xl border border-gray-200 max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden">
            <!-- Solid Header -->
            <div class="px-5 py-4 bg-emerald-700 text-white flex items-center justify-between gap-3">
                <div>
                    <h3 id="dest-modal-title" class="text-base font-extrabold">Thêm điểm tham quan</h3>
                    <p id="dest-modal-subtitle" class="text-xs text-emerald-100 mt-0.5">Chọn địa điểm tại Vĩnh Long để cập
                        nhật lịch trình &amp; bản đồ</p>
                </div>
                <button type="button" onclick="closeDestinationModal()"
                    class="w-8 h-8 rounded-lg bg-emerald-800 hover:bg-emerald-900 text-white flex items-center justify-center transition cursor-pointer"
                    aria-label="Đóng">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>

            <!-- Solid Search & Time Controls -->
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row gap-3">
                <div id="dest-modal-time-wrap" class="sm:w-40 shrink-0">
                    <label for="dest-modal-time" class="block text-[11px] font-bold text-gray-600 mb-1">Khung giờ ghé
                        thăm</label>
                    <input id="dest-modal-time" type="time" value="10:15"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm font-mono font-bold text-gray-800 focus:border-emerald-600 focus:outline-none">
                </div>
                <div class="flex-1">
                    <label for="dest-modal-search" class="block text-[11px] font-bold text-gray-600 mb-1">Tìm kiếm địa
                        điểm</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 pointer-events-none">
                            <i class="fas fa-search text-xs"></i>
                        </span>
                        <input id="dest-modal-search" type="text" oninput="renderDestinationModalList()"
                            placeholder="Nhập tên điểm đến hoặc khu vực (VD: An Bình, Mang Thít, Chùa...)"
                            class="w-full rounded-xl border border-gray-300 bg-white pl-9 pr-3 py-2 text-sm text-gray-800 focus:border-emerald-600 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Solid Scrollable Destination List -->
            <div id="dest-modal-list" class="p-4 bg-white overflow-y-auto space-y-2.5 flex-1"></div>

            <!-- Solid Footer -->
            <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-end">
                <button type="button" onclick="closeDestinationModal()"
                    class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-xs font-bold text-gray-700 transition cursor-pointer">
                    Đóng cửa sổ
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: ADD CUSTOM ACTIVITY -->
    <div id="custom-activity-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-gray-900/60 no-print" role="dialog"
        aria-modal="true">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 max-w-md w-full overflow-hidden">
            <div class="px-5 py-4 bg-gray-900 text-white flex items-center justify-between">
                <h3 id="custom-activity-title" class="text-sm font-extrabold">Thêm hoạt động tự do</h3>
                <button type="button" onclick="closeCustomActivityModal()"
                    class="text-gray-300 hover:text-white cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5 space-y-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Khung giờ</label>
                    <input id="custom-activity-time" type="time" value="12:00"
                        class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tên hoạt động / Quán ăn / Ghi chú</label>
                    <input id="custom-activity-name" type="text"
                        placeholder="VD: Ăn hủ tiếu Mỹ Tho, Uống cà phê bờ sông..."
                        class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex justify-end gap-2">
                <button type="button" onclick="closeCustomActivityModal()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-700 cursor-pointer">Hủy</button>
                <button type="button" onclick="saveCustomActivityRow()"
                    class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer">Thêm
                    vào ngày</button>
            </div>
        </div>
    </div>

    <script type="application/json" id="planner-boot-data">@json($plannerBootPayload)</script>
    <script>
        const plannerBootEl = document.getElementById('planner-boot-data');
        const PLANNER_BOOT = plannerBootEl ? JSON.parse(plannerBootEl.textContent || '{}') : {};

        const PLANNER_PAX = Math.max(1, Number(PLANNER_BOOT.pax || 1));
        const PLANNER_ORIGIN = {
            name: (PLANNER_BOOT.origin && PLANNER_BOOT.origin.name) ? PLANNER_BOOT.origin.name :
                'Trường Đại học Trà Vinh (TVU)',
            lat: Number((PLANNER_BOOT.origin && PLANNER_BOOT.origin.lat) || 9.9234),
            lng: Number((PLANNER_BOOT.origin && PLANNER_BOOT.origin.lng) || 106.3465)
        };

        const DAY_COLOR_MAP = {
            1: {
                hex: '#047857',
                softBg: 'bg-emerald-50',
                softText: 'text-emerald-800'
            },
            2: {
                hex: '#d97706',
                softBg: 'bg-amber-50',
                softText: 'text-amber-800'
            },
            3: {
                hex: '#0369a1',
                softBg: 'bg-sky-50',
                softText: 'text-sky-800'
            },
            4: {
                hex: '#7c3aed',
                softBg: 'bg-violet-50',
                softText: 'text-violet-800'
            }
        };

        const DESTINATION_CATALOG = Array.isArray(PLANNER_BOOT.catalog) ? PLANNER_BOOT.catalog : [];
        const plannerDaysState = Array.isArray(PLANNER_BOOT.days) ? PLANNER_BOOT.days : [];
        const budgetItemsState = (PLANNER_BOOT.budget && Array.isArray(PLANNER_BOOT.budget.items)) ?
            PLANNER_BOOT.budget.items : [];

        function sumCurrentStopTickets() {
            let sum = 0;
            plannerDaysState.forEach(function(d) {
                (d.schedule || []).forEach(function(row) {
                    if (row.is_destination) {
                        sum += Math.max(0, Number(row.price || 0));
                    }
                });
            });
            return sum;
        }

        const INITIAL_STOP_TICKETS_SUM = sumCurrentStopTickets();
        const ticketBudgetItem = budgetItemsState.find(function(item) {
            return item.key === 'tickets';
        });
        const INITIAL_TICKETS_BUDGET = ticketBudgetItem ? Number(ticketBudgetItem.amount || 0) : INITIAL_STOP_TICKETS_SUM;
        const INITIAL_PER_PAX_TOTAL = Number((PLANNER_BOOT.budget && PLANNER_BOOT.budget.per_pax_total) || 0);

        let plannerMap = null;
        let streetTileLayer = null;
        let satelliteTileLayer = null;
        let isSatelliteMode = false;
        let activeMapFilter = 'all';
        let mapMarkerLayers = [];
        let mapPolylineLayers = [];
        let markersByRowUid = {};
        let activeMapBounds = null;
        let mapRenderToken = 0;
        let uidSequence = 1000;

        let modalState = {
            dayNum: 1,
            swapRowUid: null
        };

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatVnd(amount) {
            return Math.max(0, Math.round(Number(amount || 0))).toLocaleString('vi-VN') + 'đ';
        }

        function notifyUser(type, message) {
            if (typeof window.showToast === 'function') {
                window.showToast(type, message);
            }
        }

        function getDayPalette(dayNum) {
            return DAY_COLOR_MAP[dayNum] || DAY_COLOR_MAP[1];
        }

        function countAllDestinationStops() {
            let count = 0;
            plannerDaysState.forEach(function(d) {
                (d.schedule || []).forEach(function(r) {
                    if (r.is_destination) {
                        count++;
                    }
                });
            });
            return count;
        }

        function calculateHaversineKmJs(lat1, lon1, lat2, lon2) {
            const R = 6371.0;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        const LEG_COLORS = ['#059669', '#2563eb', '#d97706', '#dc2626', '#7c3aed', '#0891b2', '#db2777'];
        let osrmRouteCache = {};
        let osrmDayDistances = {};
        let osrmDayLegDistances = {};
        let osrmDayLegMinutes = {};
        let isPickingOriginOnMap = false;
        let customActivityDayNum = 1;
        let draggedRowInfo = null;

        function calculateCurrentTotalDistanceKm() {
            let totalKm = 0;
            let prevLat = PLANNER_ORIGIN.lat;
            let prevLng = PLANNER_ORIGIN.lng;
            let lastStopLat = PLANNER_ORIGIN.lat;
            let lastStopLng = PLANNER_ORIGIN.lng;
            let hasAnyStop = false;

            plannerDaysState.forEach(function(d) {
                const dNum = Number(d.day || 1);
                let dayHaversineKm = 0;
                (d.schedule || []).forEach(function(row) {
                    if (row.is_destination && row.vi_do != null && row.kinh_do != null) {
                        const curLat = Number(row.vi_do);
                        const curLng = Number(row.kinh_do);
                        const raw = calculateHaversineKmJs(prevLat, prevLng, curLat, curLng);
                        const leg = raw < 0.01 ? 0 : Math.max(0.8, Math.round(raw * 1.25 * 10) / 10);
                        dayHaversineKm += leg;
                        prevLat = curLat;
                        prevLng = curLng;
                        lastStopLat = curLat;
                        lastStopLng = curLng;
                        hasAnyStop = true;
                    }
                });

                if (typeof osrmDayDistances[dNum] === 'number' && osrmDayDistances[dNum] > 0) {
                    totalKm += osrmDayDistances[dNum];
                } else {
                    totalKm += dayHaversineKm;
                }
            });

            const includeReturnEl = document.getElementById('include-return-trip-checkbox');
            if (includeReturnEl && includeReturnEl.checked && hasAnyStop) {
                const rawRet = calculateHaversineKmJs(lastStopLat, lastStopLng, PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng);
                const retKm = rawRet < 0.01 ? 0 : Math.max(0.8, Math.round(rawRet * 1.25 * 10) / 10);
                totalKm += retKm;
            }

            return Math.round(totalKm * 10) / 10;
        }

        function roundToThousandJs(amount) {
            return Math.round(amount / 1000) * 1000;
        }

        function calculateDistanceTransportAmount(totalKm) {
            if (totalKm <= 0) {
                return 0;
            }
            const vehicle = String(PLANNER_BOOT.vehicle || 'xe_may');

            if (vehicle === 'o_to') {
                const carCount = Math.max(1, Math.ceil(PLANNER_PAX / 4));
                const rawPerPax = (carCount * totalKm * 2500) / PLANNER_PAX;
                return Math.max(15000, roundToThousandJs(rawPerPax));
            }

            const bikeCount = Math.max(1, Math.ceil(PLANNER_PAX / 2));
            const rawPerPax = (bikeCount * totalKm * 800) / PLANNER_PAX;
            return Math.max(10000, roundToThousandJs(rawPerPax));
        }

        function onManualBudgetInput(itemKey, rawValue) {
            const cleanVal = Math.max(0, Math.round(Number(rawValue || 0)));
            budgetItemsState.forEach(function(item) {
                if (item.key === itemKey) {
                    item.amount = cleanVal;
                }
            });
            recalculateAndRenderBudget();
        }

        function onPlannerOptionChanged() {
            recalculateAndRenderBudget();
            updateLegBreakdownBox();
        }

        function recalculateAndRenderBudget() {
            const currentTicketsSum = sumCurrentStopTickets();
            const updatedTicketsBudget = Math.max(0, currentTicketsSum);
            const currentTotalKm = calculateCurrentTotalDistanceKm();
            const updatedTransportBudget = calculateDistanceTransportAmount(currentTotalKm);
            PLANNER_BOOT.total_distance_km = currentTotalKm;

            let updatedPerPaxTotal = 0;
            if (budgetItemsState.length > 0) {
                budgetItemsState.forEach(function(item) {
                    if (item.key === 'tickets') {
                        item.amount = updatedTicketsBudget;
                    } else if (item.key === 'transport') {
                        item.amount = updatedTransportBudget;
                    }
                    updatedPerPaxTotal += Math.max(0, Number(item.amount || 0));
                });
            } else {
                updatedPerPaxTotal = Math.max(0, INITIAL_PER_PAX_TOTAL + (currentTicketsSum - INITIAL_STOP_TICKETS_SUM));
            }

            const updatedGroupTotal = updatedPerPaxTotal * PLANNER_PAX;

            const transportCell = document.getElementById('budget-amount-transport');
            if (transportCell) {
                transportCell.textContent = formatVnd(updatedTransportBudget);
            }

            const noteEl = document.getElementById('budget-note-text');
            if (noteEl) {
                noteEl.textContent = 'Ước tính cho 1 người, đi tự túc; tiền xăng xe tính theo tổng quãng đường (~' +
                    currentTotalKm.toFixed(1) + ' km) xuất phát từ ' + PLANNER_ORIGIN.name + '.';
            }

            const ticketCell = document.getElementById('budget-amount-tickets');
            if (ticketCell) {
                ticketCell.textContent = formatVnd(updatedTicketsBudget);
            }

            const perPaxCell = document.getElementById('budget-per-pax-total');
            if (perPaxCell) {
                perPaxCell.textContent = formatVnd(updatedPerPaxTotal);
            }

            const summaryPerPax = document.getElementById('summary-per-pax-amount');
            if (summaryPerPax) {
                summaryPerPax.textContent = formatVnd(updatedPerPaxTotal);
            }

            const groupTotalEl = document.getElementById('budget-group-total');
            if (groupTotalEl) {
                groupTotalEl.textContent = '~' + formatVnd(updatedGroupTotal);
            }

            const legendEl = document.getElementById('origin-legend-text');
            if (legendEl) {
                legendEl.textContent = 'Điểm mốc: ' + PLANNER_ORIGIN.name + ' (' + PLANNER_ORIGIN.lat.toFixed(4) + ', ' +
                    PLANNER_ORIGIN.lng.toFixed(4) + ')';
            }

            const stopCountEl = document.getElementById('summary-stop-count');
            if (stopCountEl) {
                stopCountEl.textContent = String(countAllDestinationStops());
            }
            updateDayOverloadWarnings();
        }

        function hmToMinutes(hm) {
            const parts = String(hm || '07:00').split(':');
            return (Number(parts[0] || 7) * 60) + Number(parts[1] || 0);
        }

        function minutesToHm(totalMins) {
            const clamped = Math.max(0, Math.min(23 * 60 + 55, Math.round(totalMins)));
            return String(Math.floor(clamped / 60)).padStart(2, '0') + ':' + String(clamped % 60).padStart(2, '0');
        }

        function updateDayOverloadWarnings() {
            plannerDaysState.forEach(function(dayObj) {
                const dNum = Number(dayObj.day || 1);
                const warnBox = document.getElementById('day-overload-warning-' + dNum);
                const warnText = document.getElementById('day-overload-warning-text-' + dNum);
                if (!warnBox || !warnText) return;

                const dests = (dayObj.schedule || []).filter(function(r) {
                    return Boolean(r.is_destination);
                });
                const lastRow = (dayObj.schedule || [])[dayObj.schedule.length - 1];
                const lastMins = lastRow ? hmToMinutes(lastRow.time) : 0;

                if (dests.length > 5) {
                    warnText.textContent = 'Ngày ' + dNum + ' đang có ' + dests.length +
                        ' điểm tham quan (khá dày). Bạn nên cân nhắc bớt điểm hoặc dời sang ngày khác.';
                    warnBox.classList.remove('hidden');
                } else if (lastMins > 19 * 60) {
                    warnText.textContent = 'Ngày ' + dNum +
                        ' kết thúc khá muộn (sau 19:00). Bạn có thể chọn giờ xuất phát sớm hơn hoặc giảm bớt điểm dừng.';
                    warnBox.classList.remove('hidden');
                } else {
                    warnBox.classList.add('hidden');
                }
            });
        }

        let hasUserModifiedTimeline = false;

        function syncLegMetricsWithoutChangingTimes() {
            const avgSpeed = String(PLANNER_BOOT.vehicle || 'xe_may') === 'o_to' ? 40 : 33;
            let chainLat = PLANNER_ORIGIN.lat;
            let chainLng = PLANNER_ORIGIN.lng;

            plannerDaysState.forEach(function(dayObj) {
                const dNum = Number(dayObj.day || 1);
                const destRows = (dayObj.schedule || []).filter(function(r) {
                    return Boolean(r.is_destination);
                });
                let dayKmSum = 0;

                destRows.forEach(function(row, idx) {
                    const lat = Number(row.vi_do) || chainLat;
                    const lng = Number(row.kinh_do) || chainLng;
                    const osrmKm = osrmDayLegDistances[dNum] && typeof osrmDayLegDistances[dNum][idx] === 'number'
                        ? osrmDayLegDistances[dNum][idx]
                        : null;
                    const osrmMin = osrmDayLegMinutes[dNum] && typeof osrmDayLegMinutes[dNum][idx] === 'number'
                        ? osrmDayLegMinutes[dNum][idx]
                        : null;

                    const rawKm = calculateHaversineKmJs(chainLat, chainLng, lat, lng);
                    const legKm = osrmKm !== null ? osrmKm : (rawKm < 0.01 ? 0 : Math.max(0.8, Math.round(rawKm * 1.25 * 10) / 10));
                    const legMins = osrmMin !== null ? osrmMin : (legKm <= 0 ? 0 : Math.max(8, Math.round((legKm / avgSpeed) * 60)));

                    row.leg_km = legKm;
                    row.leg_mins = legMins;
                    dayKmSum += legKm;

                    chainLat = lat;
                    chainLng = lng;
                });

                const dayDistEl = document.getElementById('day-distance-label-' + dNum);
                if (dayDistEl) {
                    dayDistEl.textContent = dayKmSum > 0 ? ('• ~' + dayKmSum.toFixed(1) + ' km') : '';
                }

                renderDayScheduleTable(dNum);
            });

            updateLegBreakdownBox();
        }

        function getRowTimeBounds(row) {
            const act = String((row && row.activity) || '').toLowerCase();
            if (act.includes('ăn sáng') || act.includes('điểm tâm') || (row && row.kind === 'meal' && act.includes('sáng'))) {
                return { min: '00:00', max: '09:30', label: 'Giờ khởi hành / ăn sáng', mealType: 'breakfast' };
            }
            if (act.includes('trưa') || (act.includes('nghỉ') && !act.includes('homestay') && !act.includes('tối'))) {
                return { min: '10:30', max: '14:00', label: 'Giờ ăn / nghỉ trưa', mealType: 'lunch' };
            }
            if (act.includes('ăn tối') || act.includes('homestay') || act.includes('nghỉ ngơi')) {
                return { min: '17:00', max: '22:30', label: 'Giờ ăn tối / nghỉ ngơi', mealType: 'dinner' };
            }
            if (row && row.kind === 'transit' && act.includes('về')) {
                return { min: '10:00', max: '23:30', label: 'Giờ khởi hành về', mealType: null };
            }
            return { min: '00:00', max: '23:30', label: 'Khung giờ hoạt động', mealType: null };
        }

        function onDayDepartureTimeChanged(dayNum, newTime) {
            let cleanTime = String(newTime || '07:00').trim() || '07:00';
            if (cleanTime < '05:00' || cleanTime > '11:00') {
                cleanTime = cleanTime < '05:00' ? '05:00' : '11:00';
                const depInput = document.getElementById('day-departure-time-' + dayNum);
                if (depInput) depInput.value = cleanTime;
                notifyUser('error', 'Giờ xuất phát hợp lý chỉ từ 05:00 đến 11:00.');
            }
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(dayNum);
            });
            if (dayObj) {
                dayObj.departure_time = cleanTime;
            }
            recalculateDynamicTimeline();
        }

        function updateScheduleRowTime(dayNum, rowUid, newTime) {
            const cleanTime = String(newTime || '').trim();
            if (!cleanTime) return;
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(dayNum);
            });
            if (!dayObj || !Array.isArray(dayObj.schedule)) return;
            const target = dayObj.schedule.find(function(r) {
                return String(r.row_uid) === String(rowUid);
            });
            if (!target) return;

            const bounds = getRowTimeBounds(target);
            if (cleanTime < bounds.min || cleanTime > bounds.max) {
                notifyUser('error', bounds.label + ' hợp lý chỉ từ ' + bounds.min + ' đến ' + bounds.max + '!');
                renderDayScheduleTable(dayNum);
                return;
            }

            // Kiểm tra thứ tự logic giữa các bữa trong cùng một ngày
            const findMeal = function(type) {
                return dayObj.schedule.find(function(r) {
                    return !r.is_destination && String(r.row_uid) !== String(rowUid) && getRowTimeBounds(r).mealType === type;
                });
            };
            const breakfastRow = findMeal('breakfast');
            const lunchRow = findMeal('lunch');
            const dinnerRow = findMeal('dinner');

            if (bounds.mealType === 'breakfast' && lunchRow && cleanTime >= lunchRow.time) {
                notifyUser('error', 'Giờ ăn sáng (' + cleanTime + ') không thể trễ hơn hoặc bằng giờ ăn trưa (' + lunchRow.time + ')!');
                renderDayScheduleTable(dayNum);
                return;
            }
            if (bounds.mealType === 'lunch' && breakfastRow && cleanTime <= breakfastRow.time) {
                notifyUser('error', 'Giờ ăn trưa (' + cleanTime + ') phải sau giờ ăn sáng (' + breakfastRow.time + ')!');
                renderDayScheduleTable(dayNum);
                return;
            }
            if (bounds.mealType === 'lunch' && dinnerRow && cleanTime >= dinnerRow.time) {
                notifyUser('error', 'Giờ ăn trưa (' + cleanTime + ') phải trước giờ ăn tối (' + dinnerRow.time + ')!');
                renderDayScheduleTable(dayNum);
                return;
            }
            if (bounds.mealType === 'dinner' && lunchRow && cleanTime <= lunchRow.time) {
                notifyUser('error', 'Giờ ăn tối (' + cleanTime + ') phải sau giờ ăn trưa (' + lunchRow.time + ')!');
                renderDayScheduleTable(dayNum);
                return;
            }

            target.time = cleanTime;
            recalculateDynamicTimeline();
        }

        function recalculateDynamicTimeline() {
            hasUserModifiedTimeline = true;
            const avgSpeed = String(PLANNER_BOOT.vehicle || 'xe_may') === 'o_to' ? 40 : 33;
            let chainLat = PLANNER_ORIGIN.lat;
            let chainLng = PLANNER_ORIGIN.lng;

            plannerDaysState.forEach(function(dayObj) {
                const dNum = Number(dayObj.day || 1);
                const breakfastRow = (dayObj.schedule || []).find(function(r) {
                    return !r.is_destination && getRowTimeBounds(r).mealType === 'breakfast';
                });
                const startHm = breakfastRow
                    ? breakfastRow.time
                    : ((dayObj.schedule && dayObj.schedule[0] && !dayObj.schedule[0].is_destination) ? dayObj.schedule[0].time : '07:00');
                // Xuất phát và ăn sáng chung 30 phút, sau đó bắt đầu tính thời gian di chuyển theo tuyến đường
                let curMins = hmToMinutes(startHm) + 30;
                let tookLunch = false;

                const lunchRow = (dayObj.schedule || []).find(function(r) {
                    if (r.is_destination) return false;
                    const act = String(r.activity || '').toLowerCase();
                    const tMin = hmToMinutes(r.time);
                    return act.includes('trưa') || act.includes('nghỉ') || (r.kind === 'meal' && tMin >= 10 * 60 + 30 && tMin <= 14 * 60 + 30);
                });
                const lunchStartMins = lunchRow ? hmToMinutes(lunchRow.time) : (11 * 60 + 30);
                const lunchResumeMins = lunchStartMins + 75;

                const destRows = (dayObj.schedule || []).filter(function(r) {
                    return Boolean(r.is_destination);
                });
                let dayKmSum = 0;

                destRows.forEach(function(row, idx) {
                    const lat = Number(row.vi_do) || chainLat;
                    const lng = Number(row.kinh_do) || chainLng;
                    const osrmKm = osrmDayLegDistances[dNum] && typeof osrmDayLegDistances[dNum][idx] ===
                        'number' ?
                        osrmDayLegDistances[dNum][idx] :
                        null;
                    const osrmMin = osrmDayLegMinutes[dNum] && typeof osrmDayLegMinutes[dNum][idx] ===
                        'number' ?
                        osrmDayLegMinutes[dNum][idx] :
                        null;

                    const rawKm = calculateHaversineKmJs(chainLat, chainLng, lat, lng);
                    const legKm = osrmKm !== null ? osrmKm : (rawKm < 0.01 ? 0 : Math.max(0.8, Math.round(
                        rawKm * 1.25 * 10) / 10));
                    const legMins = osrmMin !== null ? osrmMin : (legKm <= 0 ? 0 : Math.max(8, Math.round((
                        legKm / avgSpeed) * 60)));

                    curMins += legMins;
                    if (!tookLunch && curMins >= lunchStartMins - 10 && curMins < lunchResumeMins) {
                        curMins = lunchResumeMins;
                        tookLunch = true;
                    }
                    row.time = minutesToHm(curMins);
                    row.leg_km = legKm;
                    row.leg_mins = legMins;
                    dayKmSum += legKm;

                    curMins += Number(row.visit_minutes || 75);
                    chainLat = lat;
                    chainLng = lng;
                });

                // Tự động cập nhật giờ các mốc kết thúc (Check-in chiều / Khởi hành về nhà) theo điểm dừng cuối
                let closingMins = destRows.length > 0 ? curMins : hmToMinutes(startHm) + 90;
                (dayObj.schedule || []).forEach(function(r) {
                    if (r.is_destination || r.is_custom) return;
                    const act = String(r.activity || '').toLowerCase();
                    if (r.kind === 'checkin') {
                        r.time = minutesToHm(Math.max(closingMins, 16 * 60));
                        closingMins = hmToMinutes(r.time) + 45;
                    } else if (r.kind === 'transit' && act.includes('về')) {
                        r.time = minutesToHm(closingMins);
                    }
                });

                const dayDistEl = document.getElementById('day-distance-label-' + dNum);
                if (dayDistEl) {
                    dayDistEl.textContent = dayKmSum > 0 ? ('• ~' + dayKmSum.toFixed(1) + ' km') : '';
                }

                if (Array.isArray(dayObj.schedule)) {
                    dayObj.schedule.sort(function(a, b) {
                        return String(a.time || '').localeCompare(String(b.time || ''));
                    });
                }
                renderDayScheduleTable(dNum);
            });

            updateDayOverloadWarnings();
            updateLegBreakdownBox();
        }

        function updateLegBreakdownBox() {
            const box = document.getElementById('leg-breakdown-box');
            if (!box) return;

            if (activeMapFilter === 'all') {
                box.classList.add('hidden');
                box.innerHTML = '';
                return;
            }

            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(activeMapFilter);
            });
            if (!dayObj) {
                box.classList.add('hidden');
                return;
            }
            const dests = (dayObj.schedule || []).filter(function(r) {
                return Boolean(r.is_destination);
            });
            if (dests.length === 0) {
                box.classList.add('hidden');
                return;
            }

            const dNum = Number(dayObj.day);
            const lines = dests.map(function(st, idx) {
                const color = LEG_COLORS[idx % LEG_COLORS.length];
                const km = st.leg_km != null ? st.leg_km : (osrmDayLegDistances[dNum] && osrmDayLegDistances[dNum][
                    idx
                ]);
                const mins = st.leg_mins != null ? st.leg_mins : (osrmDayLegMinutes[dNum] && osrmDayLegMinutes[dNum]
                    [idx]);
                const infoText = km != null ? ('~' + Number(km).toFixed(1) + ' km' + (mins ? ' (' + mins +
                    ' phút)' : '')) : 'Đang tính...';
                return '<div class="flex items-center justify-between gap-2">' +
                    '<span class="inline-flex items-center gap-1.5 truncate"><span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:' +
                    color + '"></span><span class="truncate">Chặng ' + (idx + 1) + ': ' + escapeHtml(st.name || st
                        .activity) + '</span></span>' +
                    '<span class="font-mono font-bold text-gray-800 shrink-0">' + infoText + '</span>' +
                    '</div>';
            });
            box.innerHTML = lines.join('');
            box.classList.remove('hidden');
        }

        function renderDayScheduleTable(dayNum) {
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(dayNum);
            });
            const tbody = document.getElementById('day-schedule-body-' + dayNum);
            if (!dayObj || !tbody) {
                return;
            }

            const palette = getDayPalette(dayNum);
            const rowsHtml = (dayObj.schedule || []).map(function(row) {
                const isDest = Boolean(row.is_destination);
                const timeBadgeClass = isDest ?
                    (palette.softBg + ' ' + palette.softText) :
                    'bg-gray-100 text-gray-700';

                let destExtrasHtml = '';
                let rowActionsHtml = '';
                if (isDest) {
                    const priceNum = Math.max(0, Number(row.price || 0));
                    const priceColor = priceNum > 0 ? 'text-amber-700 bg-amber-50' : 'text-emerald-700 bg-emerald-50';
                    const priceLabel = priceNum > 0 ? ('Vé ' + formatVnd(priceNum)) : 'Miễn phí';
                    const descHtml = row.short_desc ?
                        '<p class="text-xs text-gray-500 mt-1 line-clamp-2 leading-relaxed">' + escapeHtml(row.short_desc) +
                        '</p>' :
                        '';
                    const detailLinkHtml = row.detail_url ?
                        '<a href="' + escapeHtml(row.detail_url) +
                        '" class="text-emerald-700 hover:underline font-semibold ml-auto">Chi tiết &rarr;</a>' :
                        '';

                    const legMetaHtml = (row.leg_km != null && Number(row.leg_km) > 0) ?
                        '<span class="inline-flex items-center gap-1 text-sky-700 font-medium"><i class="fas fa-route text-[10px]"></i><span>~' +
                        Number(row.leg_km).toFixed(1) + ' km' + (row.leg_mins ? ' • ' + row.leg_mins + 'p' : '') +
                        '</span></span>' :
                        '';

                    destExtrasHtml = descHtml +
                        '<div class="mt-2 flex flex-wrap items-center gap-2.5 text-[11px]">' +
                        '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-semibold ' + priceColor + '">' +
                        escapeHtml(priceLabel) + '</span>' +
                        legMetaHtml +
                        detailLinkHtml +
                        '</div>';

                    rowActionsHtml =
                        '<div class="no-print flex items-center gap-1 shrink-0 opacity-75 group-hover:opacity-100 transition-opacity">' +
                        '<button type="button" onclick="moveDestinationRow(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\', -1)" title="Đưa lên trước" class="w-7 h-7 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-700 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-arrow-up"></i></button>' +
                        '<button type="button" onclick="moveDestinationRow(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\', 1)" title="Đưa xuống sau" class="w-7 h-7 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-700 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-arrow-down"></i></button>' +
                        '<button type="button" onclick="focusStopOnMap(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" title="Định vị trên bản đồ" class="w-7 h-7 rounded-lg hover:bg-emerald-50 text-gray-400 hover:text-emerald-700 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-map-marker-alt"></i></button>' +
                        '<button type="button" onclick="openDestinationModal(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" title="Đổi điểm khác" class="w-7 h-7 rounded-lg hover:bg-amber-50 text-gray-400 hover:text-amber-700 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-exchange-alt"></i></button>' +
                        '<button type="button" onclick="removeDestinationRow(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" title="Xóa điểm này" class="w-7 h-7 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-trash-alt"></i></button>' +
                        '</div>';
                } else if (row.is_custom) {
                    rowActionsHtml =
                        '<div class="no-print flex items-center shrink-0"><button type="button" onclick="removeDestinationRow(' +
                        dayNum + ', \'' + escapeHtml(row.row_uid) +
                        '\')" title="Xóa hoạt động" class="w-7 h-7 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 flex items-center justify-center text-[11px] transition cursor-pointer"><i class="fas fa-trash-alt"></i></button></div>';
                }

                const dragAttrs = isDest ?
                    ' draggable="true" ondragstart="onRowDragStart(event, ' + dayNum + ', \'' + escapeHtml(row
                        .row_uid) + '\')" ondragover="event.preventDefault()" ondrop="onRowDrop(event, ' + dayNum +
                    ', \'' + escapeHtml(row.row_uid) + '\')"' :
                    '';

                const bounds = !isDest ? getRowTimeBounds(row) : null;
                if (!isDest && bounds && bounds.mealType === 'breakfast') {
                    destExtrasHtml = '<div class="mt-1 text-[11px] text-gray-500 font-medium"><i class="far fa-clock mr-1 text-emerald-600"></i>Thời gian ăn sáng: 30 phút</div>';
                }
                const timeCellHtml = isDest ?
                    '<span class="inline-block font-mono font-bold text-xs px-2 py-1 rounded-lg ' + timeBadgeClass + '">' +
                    escapeHtml(row.time) + '</span>' :
                    '<input type="time" value="' + escapeHtml(row.time) +
                    '" min="' + bounds.min + '" max="' + bounds.max +
                    '" onchange="updateScheduleRowTime(' + dayNum + ', \'' + escapeHtml(row.row_uid) +
                    '\', this.value)" title="' + bounds.label + ' (' + bounds.min + ' – ' + bounds.max + ')" class="font-mono font-bold text-xs px-1.5 py-1 rounded-lg border border-gray-200 bg-gray-50 hover:bg-white focus:bg-white focus:border-emerald-600 focus:outline-none text-gray-800 w-[86px]">';

                return '<tr class="hover:bg-gray-50/70 transition-colors group' + (isDest ? ' cursor-grab' : '') +
                    '" data-row-uid="' + escapeHtml(row.row_uid) + '"' + dragAttrs + '>' +
                    '<td class="py-3.5 pl-5 pr-3 align-top whitespace-nowrap">' +
                    timeCellHtml +
                    '</td>' +
                    '<td class="py-3.5 pl-2 pr-4 align-top">' +
                    '<div class="flex items-start justify-between gap-2">' +
                    '<div class="font-semibold text-gray-900 leading-snug">' + escapeHtml(row.activity) + '</div>' +
                    rowActionsHtml +
                    '</div>' +
                    destExtrasHtml +
                    '</td>' +
                    '</tr>';
            }).join('');

            tbody.innerHTML = rowsHtml;
        }

        function initPlannerMap() {
            const mapEl = document.getElementById('planner-map');
            if (!mapEl || typeof L === 'undefined') {
                return;
            }

            plannerMap = L.map('planner-map', {
                zoomControl: true
            }).setView([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng], 12);

            streetTileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(plannerMap);

            satelliteTileLayer = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri'
                });

            plannerMap.on('click', function(evt) {
                if (!isPickingOriginOnMap) {
                    return;
                }
                togglePickOriginOnMap(false);
                applyCustomOriginToPlanner(evt.latlng.lat, evt.latlng.lng, 'Vị trí bạn đã chọn trên bản đồ', true);
            });

            renderMapForFilter('all');
            setTimeout(function() {
                if (plannerMap) {
                    plannerMap.invalidateSize();
                    fitActiveMapBounds();
                }
            }, 150);
        }

        function clearMapLayers() {
            if (!plannerMap) {
                return;
            }
            mapMarkerLayers.forEach(function(layer) {
                plannerMap.removeLayer(layer);
            });
            mapPolylineLayers.forEach(function(layer) {
                plannerMap.removeLayer(layer);
            });
            mapMarkerLayers = [];
            mapPolylineLayers = [];
            markersByRowUid = {};
        }

        function updateFilterPillsUI(filterVal) {
            const buttons = document.querySelectorAll('.map-filter-btn');
            buttons.forEach(function(btn) {
                const raw = btn.getAttribute('data-map-filter');
                const isMatch = String(raw) === String(filterVal);
                if (isMatch) {
                    btn.className =
                        'map-filter-btn px-3 py-1 rounded-full text-xs font-bold bg-emerald-700 text-white shadow-sm transition cursor-pointer';
                } else {
                    btn.className =
                        'map-filter-btn px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition cursor-pointer';
                }
            });
        }

        function setMapDayFilter(filterVal) {
            activeMapFilter = filterVal === 'all' ? 'all' : Number(filterVal);
            updateFilterPillsUI(activeMapFilter);
            renderMapForFilter(activeMapFilter);
        }

        const osrmInFlightPromises = {};
        let osrmActiveRequests = 0;
        const osrmRequestQueue = [];

        function runWithOsrmQueue(taskFn) {
            return new Promise(function(resolve) {
                const exec = function() {
                    osrmActiveRequests++;
                    taskFn().then(function(res) {
                        osrmActiveRequests--;
                        if (osrmRequestQueue.length > 0) {
                            const next = osrmRequestQueue.shift();
                            next();
                        }
                        resolve(res);
                    });
                };
                if (osrmActiveRequests < 2) {
                    exec();
                } else {
                    osrmRequestQueue.push(exec);
                }
            });
        }

        async function fetchOsrmRoute(coordQuery) {
            if (osrmRouteCache[coordQuery]) {
                return osrmRouteCache[coordQuery];
            }
            if (osrmInFlightPromises[coordQuery]) {
                return osrmInFlightPromises[coordQuery];
            }

            osrmInFlightPromises[coordQuery] = runWithOsrmQueue(async function() {
                const endpoints = [
                    'https://router.project-osrm.org/route/v1/driving/' + coordQuery +
                    '?overview=full&geometries=geojson',
                    'https://routing.openstreetmap.de/routed-car/route/v1/driving/' + coordQuery +
                    '?overview=full&geometries=geojson'
                ];

                for (let i = 0; i < endpoints.length; i++) {
                    const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                    const timer = controller ? setTimeout(function() {
                        controller.abort();
                    }, 9000) : null;
                    try {
                        const res = await fetch(endpoints[i], controller ? {
                            signal: controller.signal
                        } : undefined);
                        if (timer) {
                            clearTimeout(timer);
                        }
                        if (!res.ok) {
                            continue;
                        }
                        const data = await res.json();
                        if (data && data.code === 'Ok' && Array.isArray(data.routes) && data.routes.length > 0) {
                            osrmRouteCache[coordQuery] = data.routes[0];
                            delete osrmInFlightPromises[coordQuery];
                            return data.routes[0];
                        }
                    } catch (e) {
                        if (timer) {
                            clearTimeout(timer);
                        }
                    }
                }

                delete osrmInFlightPromises[coordQuery];
                return null;
            });

            return osrmInFlightPromises[coordQuery];
        }

        async function upgradeDayPolylineWithOsrm(coords, colorHex, fallbackLine, token, dayNum, legIndex) {
            if (!plannerMap || coords.length < 2) {
                return;
            }
            const coordQuery = coords.map(function(c) {
                return Number(c[1]).toFixed(5) + ',' + Number(c[0]).toFixed(5);
            }).join(';');

            const route = await fetchOsrmRoute(coordQuery);
            if (!route || token !== mapRenderToken) {
                return;
            }

            const geoCoords = route.geometry.coordinates.map(function(pt) {
                return [pt[1], pt[0]];
            });
            if (fallbackLine && plannerMap.hasLayer(fallbackLine)) {
                plannerMap.removeLayer(fallbackLine);
            }
            const osrmLine = L.polyline(geoCoords, {
                color: colorHex,
                weight: 4.2,
                opacity: 0.9,
                lineCap: 'round',
                lineJoin: 'round'
            }).addTo(plannerMap);
            mapPolylineLayers.push(osrmLine);

            if (dayNum && Number(route.distance || 0) > 0) {
                const distKm = Math.round((Number(route.distance) / 1000) * 10) / 10;
                const durMin = Math.max(1, Math.round(Number(route.duration || 0) / 60));
                if (typeof legIndex === 'number') {
                    if (!osrmDayLegDistances[dayNum]) {
                        osrmDayLegDistances[dayNum] = {};
                    }
                    if (!osrmDayLegMinutes[dayNum]) {
                        osrmDayLegMinutes[dayNum] = {};
                    }
                    osrmDayLegDistances[dayNum][legIndex] = distKm;
                    osrmDayLegMinutes[dayNum][legIndex] = durMin;
                    let sumLegs = 0;
                    Object.keys(osrmDayLegDistances[dayNum]).forEach(function(k) {
                        sumLegs += Number(osrmDayLegDistances[dayNum][k] || 0);
                    });
                    osrmDayDistances[dayNum] = Math.round(sumLegs * 10) / 10;
                } else {
                    osrmDayDistances[dayNum] = distKm;
                    if (Array.isArray(route.legs) && route.legs.length > 0) {
                        if (!osrmDayLegDistances[dayNum]) {
                            osrmDayLegDistances[dayNum] = {};
                        }
                        if (!osrmDayLegMinutes[dayNum]) {
                            osrmDayLegMinutes[dayNum] = {};
                        }
                        route.legs.forEach(function(leg, lIdx) {
                            const lKm = Math.round((Number(leg.distance || 0) / 1000) * 10) / 10;
                            const lMin = Math.max(1, Math.round(Number(leg.duration || 0) / 60));
                            osrmDayLegDistances[dayNum][lIdx] = lKm;
                            osrmDayLegMinutes[dayNum][lIdx] = lMin;
                        });
                    }
                }
                recalculateAndRenderBudget();
                if (hasUserModifiedTimeline) {
                    recalculateDynamicTimeline();
                } else {
                    syncLegMetricsWithoutChangingTimes();
                }
            }
        }

        function renderMapForFilter(filterVal) {
            if (!plannerMap) {
                return;
            }
            const token = ++mapRenderToken;
            clearMapLayers();

            const boundsPoints = [];
            if (filterVal === 'all') {
                boundsPoints.push([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng]);
            }
            const originLabel = PLANNER_ORIGIN.name + ' (' + PLANNER_ORIGIN.lat.toFixed(4) + ', ' + PLANNER_ORIGIN.lng
                .toFixed(4) + ')';

            const originIcon = L.divIcon({
                className: 'planner-origin-pin',
                html: '<div style="background:#111827;color:#ffffff;width:34px;height:34px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:10px;border:3px solid #ffffff;box-shadow:0 3px 10px rgba(0,0,0,0.35);cursor:grab;">XP</div>',
                iconSize: [34, 34],
                iconAnchor: [17, 17],
                popupAnchor: [0, -17]
            });

            const originMarker = L.marker([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng], {
                    icon: originIcon,
                    draggable: true
                })
                .addTo(plannerMap)
                .bindPopup(
                    '<div style="min-width:210px;font-family:Inter,sans-serif;">' +
                    '<div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;">Điểm xuất phát (Kéo để dời vị trí)</div>' +
                    '<div style="font-size:14px;font-weight:800;color:#111827;margin-top:2px;">' + escapeHtml(PLANNER_ORIGIN
                        .name) + '</div>' +
                    '<div style="font-size:11px;color:#4b5563;margin-top:4px;">Tọa độ: ' + PLANNER_ORIGIN.lat.toFixed(4) +
                    ', ' + PLANNER_ORIGIN.lng.toFixed(4) + '</div>' +
                    '</div>'
                )
                .bindTooltip(originLabel + ' (Kéo ghim XP để chỉnh)', {
                    permanent: false,
                    direction: 'bottom',
                    offset: [0, 10],
                    className: 'planner-pin-tooltip'
                });

            originMarker.on('dragend', function(evt) {
                const latlng = evt.target.getLatLng();
                applyCustomOriginToPlanner(latlng.lat, latlng.lng, 'Vị trí xuất phát đã chọn', true);
            });

            mapMarkerLayers.push(originMarker);

            const targetDays = filterVal === 'all' ?
                plannerDaysState :
                plannerDaysState.filter(function(d) {
                    return Number(d.day) === Number(filterVal);
                });

            let visibleStopCount = 0;
            const showPermanentLabels = filterVal !== 'all';
            let previousChainEnd = [PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng];

            if (filterVal !== 'all') {
                for (let p = 0; p < plannerDaysState.length; p++) {
                    const candidateDay = plannerDaysState[p];
                    if (Number(candidateDay.day) < Number(filterVal)) {
                        const prevStops = (candidateDay.schedule || []).filter(function(r) {
                            return Boolean(r.is_destination);
                        });
                        if (prevStops.length > 0) {
                            const lastPrev = prevStops[prevStops.length - 1];
                            if (lastPrev.vi_do && lastPrev.kinh_do) {
                                previousChainEnd = [Number(lastPrev.vi_do), Number(lastPrev.kinh_do)];
                            }
                        }
                    }
                }
            }

            targetDays.forEach(function(dayObj) {
                const dNum = Number(dayObj.day || 1);
                const palette = getDayPalette(dNum);
                const dayStops = (dayObj.schedule || []).filter(function(r) {
                    return Boolean(r.is_destination);
                });

                const dayCoords = [previousChainEnd];

                dayStops.forEach(function(stop, idx) {
                    visibleStopCount++;
                    const lat = Number(stop.vi_do) || PLANNER_ORIGIN.lat;
                    const lng = Number(stop.kinh_do) || PLANNER_ORIGIN.lng;
                    const pos = [lat, lng];
                    dayCoords.push(pos);
                    boundsPoints.push(pos);

                    const badgeText = filterVal === 'all' ? ('N' + dNum + '.' + (idx + 1)) : String(idx +
                        1);
                    const pinWidth = filterVal === 'all' ? 34 : 30;

                    const stopIcon = L.divIcon({
                        className: 'planner-stop-pin',
                        html: '<div style="background:' + palette.hex +
                            ';color:#ffffff;min-width:' + pinWidth +
                            'px;height:30px;padding:0 6px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;border:2.5px solid #ffffff;box-shadow:0 3px 10px rgba(0,0,0,0.28);">' +
                            badgeText + '</div>',
                        iconSize: [pinWidth, 30],
                        iconAnchor: [pinWidth / 2, 15],
                        popupAnchor: [0, -14]
                    });

                    const priceText = Number(stop.price || 0) > 0 ? formatVnd(stop.price) : 'Miễn phí';
                    const detailAnchor = stop.detail_url ?
                        '<div style="margin-top:6px;"><a href="' + escapeHtml(stop.detail_url) +
                        '" style="font-size:12px;font-weight:700;color:#047857;text-decoration:none;">Xem chi tiết điểm đến &rarr;</a></div>' :
                        '';

                    const marker = L.marker(pos, {
                            icon: stopIcon
                        })
                        .addTo(plannerMap)
                        .bindPopup(
                            '<div style="min-width:210px;font-family:Inter,sans-serif;">' +
                            '<div style="font-size:11px;font-weight:700;color:' + palette.hex +
                            ';text-transform:uppercase;">Ngày ' + dNum + ' • ' + escapeHtml(stop.time) +
                            '</div>' +
                            '<div style="font-size:14px;font-weight:800;color:#111827;margin-top:2px;">' +
                            escapeHtml(stop.name || stop.activity) + '</div>' +
                            '<div style="font-size:12px;color:#4b5563;margin-top:2px;">' + escapeHtml(stop
                                .vi_tri || 'Vĩnh Long') + '</div>' +
                            '<div style="font-size:11px;font-weight:700;color:#047857;margin-top:4px;">Vé tham quan: ' +
                            escapeHtml(priceText) + '</div>' +
                            detailAnchor +
                            '</div>'
                        )
                        .bindTooltip((filterVal === 'all' ? ('Ngày ' + dNum + ': ') : ((idx + 1) + '. ')) +
                            (stop.name || stop.activity), {
                                permanent: showPermanentLabels,
                                direction: 'top',
                                offset: [0, -12],
                                className: 'planner-pin-tooltip'
                            });

                    mapMarkerLayers.push(marker);
                    markersByRowUid[stop.row_uid] = marker;
                });

                if (dayStops.length > 0) {
                    previousChainEnd = dayCoords[dayCoords.length - 1];
                }

                if (dayCoords.length > 1) {
                    for (let legIdx = 0; legIdx < dayCoords.length - 1; legIdx++) {
                        const legCoords = [dayCoords[legIdx], dayCoords[legIdx + 1]];
                        const legColor = filterVal !== 'all'
                            ? LEG_COLORS[legIdx % LEG_COLORS.length]
                            : palette.hex;
                        const dashedLeg = L.polyline(legCoords, {
                            color: legColor,
                            weight: 3.5,
                            dashArray: '7, 6',
                            opacity: 0.85
                        }).addTo(plannerMap);
                        mapPolylineLayers.push(dashedLeg);

                        upgradeDayPolylineWithOsrm(legCoords, legColor, dashedLeg, token, dNum, legIdx);
                    }
                }
            });

            const visibleLabel = document.getElementById('map-visible-stops-label');
            if (visibleLabel) {
                visibleLabel.textContent = visibleStopCount + ' điểm tham quan';
            }

            if (boundsPoints.length === 0) {
                boundsPoints.push([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng]);
            }

            plannerMap.invalidateSize();
            activeMapBounds = L.latLngBounds(boundsPoints);
            plannerMap.fitBounds(activeMapBounds, {
                padding: [44, 44],
                maxZoom: 14
            });
            updateLegBreakdownBox();
        }

        function fitActiveMapBounds() {
            if (plannerMap && activeMapBounds) {
                plannerMap.invalidateSize();
                plannerMap.fitBounds(activeMapBounds, {
                    padding: [44, 44],
                    maxZoom: 14
                });
            }
        }

        function resetPlannerVariant() {
            const variantInput = document.getElementById('planner-variant-input');
            if (variantInput) {
                variantInput.value = '0';
            }
        }

        function submitNextPlannerVariant(btnEl) {
            const variantInput = document.getElementById('planner-variant-input');
            const form = document.getElementById('planner-customizer-form');
            if (!variantInput || !form) {
                return;
            }
            const nextVal = (btnEl && btnEl.getAttribute('data-next-variant')) ? btnEl.getAttribute('data-next-variant') :
                '1';
            variantInput.value = nextVal;
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }

        function toggleMapSatellite() {
            if (!plannerMap || !streetTileLayer || !satelliteTileLayer) {
                return;
            }
            isSatelliteMode = !isSatelliteMode;
            const labelEl = document.getElementById('satellite-btn-text');
            if (isSatelliteMode) {
                plannerMap.removeLayer(streetTileLayer);
                satelliteTileLayer.addTo(plannerMap);
                if (labelEl) {
                    labelEl.textContent = 'Bản đồ';
                }
            } else {
                plannerMap.removeLayer(satelliteTileLayer);
                streetTileLayer.addTo(plannerMap);
                if (labelEl) {
                    labelEl.textContent = 'Vệ tinh';
                }
            }
        }

        function jumpToDayCard(dayNum) {
            const card = document.getElementById('day-card-' + dayNum);
            if (card) {
                card.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
            setMapDayFilter(dayNum);
        }

        function focusStopOnMap(dayNum, rowUid) {
            if (activeMapFilter !== 'all' && Number(activeMapFilter) !== Number(dayNum)) {
                setMapDayFilter(dayNum);
            }
            const marker = markersByRowUid[rowUid];
            if (plannerMap && marker) {
                const mapEl = document.getElementById('planner-map');
                if (mapEl && window.innerWidth < 1024) {
                    mapEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
                plannerMap.setView(marker.getLatLng(), 15, {
                    animate: true
                });
                marker.openPopup();
            }
        }

        function removeDestinationRow(dayNum, rowUid) {
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(dayNum);
            });
            if (!dayObj || !Array.isArray(dayObj.schedule)) {
                return;
            }

            dayObj.schedule = dayObj.schedule.filter(function(row) {
                return String(row.row_uid) !== String(rowUid);
            });

            smartSortCurrentItinerary(true);
            notifyUser('info', 'Đã xóa điểm tham quan và tự động sắp xếp lại tuyến đường cùng thời gian.');
        }

        function suggestDefaultVisitTime(dayObj) {
            const usedTimes = (dayObj && Array.isArray(dayObj.schedule)) ?
                dayObj.schedule.map(function(r) {
                    return r.time;
                }) : [];
            const candidates = ['10:15', '14:00', '15:30', '10:30', '16:00'];
            for (let i = 0; i < candidates.length; i++) {
                if (usedTimes.indexOf(candidates[i]) === -1) {
                    return candidates[i];
                }
            }
            return '14:30';
        }

        function openDestinationModal(dayNum, swapRowUid) {
            modalState.dayNum = Number(dayNum || 1);
            modalState.swapRowUid = swapRowUid || null;

            const modal = document.getElementById('destination-picker-modal');
            const titleEl = document.getElementById('dest-modal-title');
            const subtitleEl = document.getElementById('dest-modal-subtitle');
            const timeWrap = document.getElementById('dest-modal-time-wrap');
            const timeInput = document.getElementById('dest-modal-time');
            const searchInput = document.getElementById('dest-modal-search');

            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === modalState.dayNum;
            });

            if (modalState.swapRowUid) {
                if (titleEl) {
                    titleEl.textContent = 'Đổi điểm tham quan – Ngày ' + modalState.dayNum;
                }
                if (subtitleEl) {
                    subtitleEl.textContent = 'Chọn địa điểm thay thế, bản đồ và chi phí vé sẽ tự động cập nhật.';
                }
                if (timeWrap) {
                    timeWrap.classList.add('hidden');
                }
            } else {
                if (titleEl) {
                    titleEl.textContent = 'Thêm điểm tham quan vào Ngày ' + modalState.dayNum;
                }
                if (subtitleEl) {
                    subtitleEl.textContent = 'Chọn khung giờ và địa điểm muốn bổ sung vào lịch trình Ngày ' + modalState
                        .dayNum + '.';
                }
                if (timeWrap) {
                    timeWrap.classList.remove('hidden');
                }
                if (timeInput) {
                    timeInput.value = suggestDefaultVisitTime(dayObj);
                }
            }

            if (searchInput) {
                searchInput.value = '';
            }

            renderDestinationModalList();

            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeDestinationModal() {
            const modal = document.getElementById('destination-picker-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function getUsedDestinationNamesSet() {
            const used = {};
            plannerDaysState.forEach(function(d) {
                (d.schedule || []).forEach(function(r) {
                    if (r.is_destination && r.name) {
                        used[String(r.name).toLowerCase()] = Number(d.day);
                    }
                });
            });
            return used;
        }

        function getModalReferencePoint() {
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(modalState.dayNum);
            });
            if (dayObj && Array.isArray(dayObj.schedule)) {
                const dests = dayObj.schedule.filter(function(r) {
                    return Boolean(r.is_destination);
                });
                if (dests.length > 0) {
                    const last = dests[dests.length - 1];
                    return {
                        lat: Number(last.vi_do) || PLANNER_ORIGIN.lat,
                        lng: Number(last.kinh_do) || PLANNER_ORIGIN.lng
                    };
                }
            }
            return {
                lat: PLANNER_ORIGIN.lat,
                lng: PLANNER_ORIGIN.lng
            };
        }

        function renderDestinationModalList() {
            const listEl = document.getElementById('dest-modal-list');
            const searchInput = document.getElementById('dest-modal-search');
            if (!listEl) {
                return;
            }

            const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const usedMap = getUsedDestinationNamesSet();
            const refPt = getModalReferencePoint();

            const filtered = DESTINATION_CATALOG.filter(function(item) {
                if (!keyword) {
                    return true;
                }
                const haystack = (
                    (item.name || '') + ' ' +
                    (item.vi_tri || '') + ' ' +
                    (item.short_desc || '')
                ).toLowerCase();
                return haystack.indexOf(keyword) !== -1;
            }).map(function(item) {
                const dKm = calculateHaversineKmJs(refPt.lat, refPt.lng, Number(item.vi_do) || refPt.lat, Number(
                    item.kinh_do) || refPt.lng);
                return {
                    item: item,
                    distKm: Math.round(dKm * 1.25 * 10) / 10
                };
            }).sort(function(a, b) {
                return a.distKm - b.distKm;
            });

            if (filtered.length === 0) {
                listEl.innerHTML =
                    '<div class="py-10 text-center text-sm text-gray-500">Không tìm thấy địa điểm phù hợp với từ khóa của bạn.</div>';
                return;
            }

            const actionLabel = modalState.swapRowUid ? 'Đổi sang điểm này' : '+ Thêm vào Ngày ' + modalState.dayNum;

            listEl.innerHTML = filtered.map(function(entry) {
                const dest = entry.item;
                const origIndex = DESTINATION_CATALOG.indexOf(dest);
                const priceNum = Math.max(0, Number(dest.price || 0));
                const priceBadge = priceNum > 0 ?
                    '<span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-semibold">Vé: ' +
                    formatVnd(priceNum) + '</span>' :
                    '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold">Miễn phí vé</span>';
                const distBadge =
                    '<span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-800 border border-sky-200 text-[11px] font-semibold">~' +
                    entry.distKm.toFixed(1) + ' km</span>';

                const usedDay = usedMap[String(dest.name || '').toLowerCase()];
                const usedBadge = usedDay ?
                    '<span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">Đang có ở Ngày ' +
                    usedDay + '</span>' :
                    '';

                return '<div class="p-3 rounded-xl border border-gray-200 bg-white hover:border-emerald-400 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
                    '<div class="flex items-start gap-3 min-w-0">' +
                    '<img src="' + escapeHtml(dest.image) + '" alt="' + escapeHtml(dest.name) +
                    '" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-gray-100 border border-gray-100">' +
                    '<div class="min-w-0">' +
                    '<div class="font-bold text-gray-900 text-sm leading-snug">' + escapeHtml(dest.name) +
                    '</div>' +
                    '<div class="text-xs text-gray-500 mt-0.5">' + escapeHtml(dest.vi_tri || 'Vĩnh Long') +
                    '</div>' +
                    '<p class="text-xs text-gray-600 mt-1 line-clamp-1">' + escapeHtml(dest.short_desc || '') +
                    '</p>' +
                    '<div class="mt-1.5 flex flex-wrap items-center gap-1.5">' + priceBadge + distBadge +
                    usedBadge + '</div>' +
                    '</div>' +
                    '</div>' +
                    '<button type="button" onclick="selectDestinationFromModal(' + origIndex +
                    ')" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shrink-0 transition cursor-pointer">' +
                    escapeHtml(actionLabel) +
                    '</button>' +
                    '</div>';
            }).join('');
        }

        function selectDestinationFromModal(catalogIndex) {
            const dest = DESTINATION_CATALOG[catalogIndex];
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(modalState.dayNum);
            });
            if (!dest || !dayObj) {
                return;
            }

            if (modalState.swapRowUid) {
                const targetRow = (dayObj.schedule || []).find(function(r) {
                    return String(r.row_uid) === String(modalState.swapRowUid);
                });
                if (targetRow) {
                    targetRow.activity = 'Tham quan ' + dest.name;
                    targetRow.is_destination = true;
                    targetRow.destination_id = dest.id || null;
                    targetRow.slug = dest.slug || null;
                    targetRow.detail_url = dest.detail_url || null;
                    targetRow.name = dest.name;
                    targetRow.short_desc = dest.short_desc || '';
                    targetRow.image = dest.image || '';
                    targetRow.price = Math.max(0, Number(dest.price || 0));
                    targetRow.vi_do = Number(dest.vi_do) || PLANNER_ORIGIN.lat;
                    targetRow.kinh_do = Number(dest.kinh_do) || PLANNER_ORIGIN.lng;
                    targetRow.vi_tri = dest.vi_tri || 'Vĩnh Long';
                }
                notifyUser('success', 'Đã đổi sang điểm "' + dest.name + '" trong Ngày ' + modalState.dayNum + '.');
            } else {
                const timeInput = document.getElementById('dest-modal-time');
                const chosenTime = (timeInput && timeInput.value) ? timeInput.value : '10:15';
                uidSequence += 1;
                const newRow = {
                    row_uid: 'd' + modalState.dayNum + '-custom-' + uidSequence,
                    time: chosenTime,
                    activity: 'Tham quan ' + dest.name,
                    kind: 'sightseeing',
                    is_destination: true,
                    destination_id: dest.id || null,
                    slug: dest.slug || null,
                    detail_url: dest.detail_url || null,
                    name: dest.name,
                    short_desc: dest.short_desc || '',
                    image: dest.image || '',
                    price: Math.max(0, Number(dest.price || 0)),
                    vi_do: Number(dest.vi_do) || PLANNER_ORIGIN.lat,
                    kinh_do: Number(dest.kinh_do) || PLANNER_ORIGIN.lng,
                    vi_tri: dest.vi_tri || 'Vĩnh Long'
                };

                if (!Array.isArray(dayObj.schedule)) {
                    dayObj.schedule = [];
                }
                dayObj.schedule.push(newRow);
                dayObj.schedule.sort(function(a, b) {
                    return String(a.time || '').localeCompare(String(b.time || ''));
                });
                notifyUser('success', 'Đã thêm "' + dest.name + '" vào lịch trình Ngày ' + modalState.dayNum + '.');
            }

            closeDestinationModal();
            smartSortCurrentItinerary(true);
        }

        function buildCurrentPlannerPayload() {
            const totalKm = calculateCurrentTotalDistanceKm();
            let perPaxTotal = 0;
            budgetItemsState.forEach(function(item) {
                perPaxTotal += Math.max(0, Number(item.amount || 0));
            });

            return {
                title: PLANNER_BOOT.title || 'Lịch trình du lịch thông minh',
                days: Number(PLANNER_BOOT.days_count || plannerDaysState.length || 3),
                pax: PLANNER_PAX,
                budget: PLANNER_BOOT.budget_tier || 'Tiêu chuẩn',
                vehicle: PLANNER_BOOT.vehicle || 'xe_may',
                style: PLANNER_BOOT.style || 'miet_vuon_lang_gom',
                start_date: PLANNER_BOOT.start_date || null,
                prompt: PLANNER_BOOT.prompt || '',
                total_distance_km: totalKm,
                per_pax_total: Math.round(perPaxTotal),
                origin: PLANNER_ORIGIN,
                itinerary: {
                    title: PLANNER_BOOT.title || 'Lịch trình du lịch thông minh',
                    intro_greeting: PLANNER_BOOT.intro_greeting || '',
                    intro_vehicle: PLANNER_BOOT.intro_vehicle || '',
                    intro_strategy: PLANNER_BOOT.intro_strategy || '',
                    total_duration: PLANNER_BOOT.total_duration || '',
                    total_nodes: countAllDestinationStops(),
                    total_distance_km: totalKm,
                    origin: PLANNER_ORIGIN,
                    days: plannerDaysState,
                    budget_estimate: {
                        note: (document.getElementById('budget-note-text') && document.getElementById(
                                'budget-note-text').textContent) || (PLANNER_BOOT.budget && PLANNER_BOOT.budget.note) ||
                            '',
                        per_pax_total: Math.round(perPaxTotal),
                        group_total: Math.round(perPaxTotal * PLANNER_PAX),
                        pax: PLANNER_PAX,
                        items: budgetItemsState
                    },
                    total_price_per_pax: Math.round(perPaxTotal),
                    grand_total: Math.round(perPaxTotal * PLANNER_PAX),
                    budget_tier: PLANNER_BOOT.budget_tier || 'Tiêu chuẩn',
                    vehicle: PLANNER_BOOT.vehicle || 'xe_may',
                    style: PLANNER_BOOT.style || 'miet_vuon_lang_gom',
                    variant: Number(PLANNER_BOOT.variant || 0),
                    start_date: PLANNER_BOOT.start_date || null,
                    end_date: PLANNER_BOOT.end_date || null,
                    prompt: PLANNER_BOOT.prompt || ''
                }
            };
        }

        function stashPendingItineraryAndRedirectToLogin(payload) {
            try {
                localStorage.setItem('pending_smart_itinerary_save', JSON.stringify({
                    payload: payload,
                    savedAt: Date.now()
                }));
            } catch (e) {}
            const loginBase = PLANNER_BOOT.login_url || '/login';
            const returnPath = window.location.pathname + window.location.search;
            const sep = loginBase.indexOf('?') !== -1 ? '&' : '?';
            window.location.href = loginBase + sep + 'redirect=' + encodeURIComponent(returnPath);
        }

        function savePlannerItinerary(btnEl) {
            const payload = buildCurrentPlannerPayload();

            if (!PLANNER_BOOT.is_logged_in) {
                notifyUser('error', 'Đang chuyển đến trang đăng nhập (dữ liệu lịch trình của bạn sẽ được giữ lại tự động)...');
                setTimeout(function() {
                    stashPendingItineraryAndRedirectToLogin(payload);
                }, 600);
                return;
            }

            if (btnEl) {
                btnEl.disabled = true;
            }

            fetch(PLANNER_BOOT.save_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': PLANNER_BOOT.csrf_token || ''
                    },
                    body: JSON.stringify(payload)
                })
                .then(function(res) {
                    if (res.status === 401) {
                        stashPendingItineraryAndRedirectToLogin(payload);
                        throw new Error('Unauthorized');
                    }
                    return res.json().then(function(data) {
                        if (!res.ok) {
                            throw new Error(data.message || 'Không thể lưu lịch trình.');
                        }
                        return data;
                    });
                })
                .then(function(data) {
                    if (data && data.share_token) {
                        PLANNER_BOOT.loaded_share_token = data.share_token;
                    }
                    notifyUser('success', data.message || 'Đã lưu lịch trình thành công!');
                    const badge = document.getElementById('saved-planner-count-badge');
                    if (badge) {
                        badge.textContent = String((Number(badge.textContent || 0)) + 1);
                    }
                })
                .catch(function(err) {
                    if (err && err.message !== 'Unauthorized') {
                        notifyUser('error', err.message || 'Có lỗi xảy ra khi lưu lịch trình.');
                    }
                })
                .finally(function() {
                    if (btnEl) {
                        btnEl.disabled = false;
                    }
                });
        }

        function togglePlannerToolsMenu(forceState) {
            const dropdown = document.getElementById('planner-tools-dropdown');
            if (!dropdown) {
                return;
            }
            const shouldShow = typeof forceState === 'boolean' ? forceState : dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !shouldShow);
        }

        function addMinutesToHm(hm, addMins) {
            const parts = String(hm || '08:00').split(':');
            const h = Number(parts[0] || 8);
            const m = Number(parts[1] || 0);
            const total = Math.min(22 * 60, (h * 60) + m + addMins);
            const hh = String(Math.floor(total / 60)).padStart(2, '0');
            const mm = String(total % 60).padStart(2, '0');
            return hh + ':' + mm;
        }

        function smartSortCurrentItinerary(silent) {
            let curLat = PLANNER_ORIGIN.lat;
            let curLng = PLANNER_ORIGIN.lng;
            let sortedStopsTotal = 0;

            plannerDaysState.forEach(function(dayObj, dayIdx) {
                const schedule = Array.isArray(dayObj.schedule) ? dayObj.schedule : [];
                const destRows = schedule.filter(function(r) {
                    return Boolean(r.is_destination);
                });
                const nonDestRows = schedule.filter(function(r) {
                    return !r.is_destination;
                });

                if (destRows.length >= 2) {
                    const isFinalDay = dayIdx === plannerDaysState.length - 1;
                    const floatingMarkets = [];
                    const closingMarkets = [];
                    const middle = [];

                    destRows.forEach(function(st) {
                        const nameLower = String(st.name || st.activity || '').toLowerCase();
                        if (nameLower.includes('chợ nổi') || nameLower.includes('cho noi')) {
                            floatingMarkets.push(st);
                        } else if (isFinalDay && (nameLower.startsWith('chợ ') || nameLower.startsWith(
                                'cho '))) {
                            closingMarkets.push(st);
                        } else {
                            middle.push(st);
                        }
                    });

                    let walkLat = curLat;
                    let walkLng = curLng;
                    if (floatingMarkets.length > 0) {
                        const lastFm = floatingMarkets[floatingMarkets.length - 1];
                        walkLat = Number(lastFm.vi_do) || walkLat;
                        walkLng = Number(lastFm.kinh_do) || walkLng;
                    }

                    const orderedMiddle = [];
                    const remaining = middle.slice();
                    while (remaining.length > 0) {
                        let bestIdx = 0;
                        let bestDist = Infinity;
                        for (let i = 0; i < remaining.length; i++) {
                            const cand = remaining[i];
                            const d = calculateHaversineKmJs(walkLat, walkLng, Number(cand.vi_do) || walkLat,
                                Number(cand.kinh_do) || walkLng);
                            if (d < bestDist) {
                                bestDist = d;
                                bestIdx = i;
                            }
                        }
                        const chosen = remaining.splice(bestIdx, 1)[0];
                        orderedMiddle.push(chosen);
                        walkLat = Number(chosen.vi_do) || walkLat;
                        walkLng = Number(chosen.kinh_do) || walkLng;
                    }

                    const orderedDests = floatingMarkets.concat(orderedMiddle, closingMarkets);
                    dayObj.schedule = nonDestRows.concat(orderedDests);
                    sortedStopsTotal += orderedDests.length;
                }

                const finalDests = (dayObj.schedule || []).filter(function(r) {
                    return Boolean(r.is_destination);
                });
                if (finalDests.length > 0) {
                    const lastStop = finalDests[finalDests.length - 1];
                    curLat = Number(lastStop.vi_do) || curLat;
                    curLng = Number(lastStop.kinh_do) || curLng;
                }
            });

            osrmDayDistances = {};
            osrmDayLegDistances = {};
            osrmDayLegMinutes = {};
            recalculateDynamicTimeline();
            recalculateAndRenderBudget();
            renderMapForFilter(activeMapFilter);
            fitActiveMapBounds();

            if (!silent) {
                notifyUser('success', sortedStopsTotal > 0 ?
                    'Đã sắp xếp thông minh lại ' + sortedStopsTotal + ' điểm đến theo tuyến đường thuận tiện nhất!' :
                    'Lịch trình hiện tại đã tối ưu.');
            }
        }

        function togglePickOriginOnMap(forceState) {
            isPickingOriginOnMap = typeof forceState === 'boolean' ? forceState : !isPickingOriginOnMap;
            const btn = document.getElementById('btn-pick-origin-map');
            const txt = document.getElementById('btn-pick-origin-text');
            const mapEl = document.getElementById('planner-map');
            if (btn && txt) {
                if (isPickingOriginOnMap) {
                    txt.textContent = 'Đang chọn... (bấm lên bản đồ)';
                    btn.classList.add('bg-rose-50', 'text-rose-800');
                } else {
                    txt.textContent = 'Chọn trên bản đồ';
                    btn.classList.remove('bg-rose-50', 'text-rose-800');
                }
            }
            if (mapEl) {
                mapEl.style.cursor = isPickingOriginOnMap ? 'crosshair' : '';
            }
            if (isPickingOriginOnMap) {
                notifyUser('success', 'Hãy bấm vào vị trí bất kỳ trên bản đồ để đặt làm điểm xuất phát.');
            }
        }

        function applyCustomOriginToPlanner(lat, lng, label, showToastMessage) {
            const cleanLat = Number(lat);
            const cleanLng = Number(lng);
            if (!Number.isFinite(cleanLat) || !Number.isFinite(cleanLng)) {
                return;
            }
            const originLabel = (label && String(label).trim() !== '') ? String(label).trim() : 'Vị trí hiện tại của bạn';
            PLANNER_ORIGIN.name = originLabel;
            PLANNER_ORIGIN.lat = cleanLat;
            PLANNER_ORIGIN.lng = cleanLng;
            osrmDayDistances = {};
            osrmDayLegDistances = {};
            osrmDayLegMinutes = {};

            const latInput = document.getElementById('planner-origin-lat');
            const lngInput = document.getElementById('planner-origin-lng');
            const nameInput = document.getElementById('planner-origin-name');
            if (latInput) latInput.value = cleanLat.toFixed(7);
            if (lngInput) lngInput.value = cleanLng.toFixed(7);
            if (nameInput) nameInput.value = originLabel;

            smartSortCurrentItinerary(true);

            if (showToastMessage) {
                notifyUser('success', 'Đã cập nhật điểm xuất phát: ' + originLabel + ' (' + cleanLat.toFixed(4) + ', ' +
                    cleanLng.toFixed(4) + ').');
            }
        }

        function useCurrentLocationAsOrigin(manualTrigger) {
            if (!navigator.geolocation) {
                if (manualTrigger) {
                    notifyUser('error', 'Trình duyệt của bạn không hỗ trợ định vị GPS.');
                }
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    const accuracyMeters = Math.round(Number(pos.coords.accuracy || 0));
                    if (!manualTrigger && accuracyMeters > 1500) {
                        // Trình duyệt PC thường định vị qua IP/Wi-Fi bị lệch xa -> không tự động ghi đè điểm xuất phát mặc định
                        return;
                    }
                    applyCustomOriginToPlanner(
                        pos.coords.latitude,
                        pos.coords.longitude,
                        'Vị trí hiện tại của bạn',
                        false
                    );
                    if (manualTrigger) {
                        if (accuracyMeters > 1000) {
                            notifyUser('success', 'Vị trí trình duyệt có sai số ~' + (accuracyMeters / 1000).toFixed(
                                    1) +
                                ' km (do định vị qua Wi-Fi/IP). Hãy bấm "Chọn trên bản đồ" hoặc kéo ghim đen "XP" về đúng chỗ của bạn.'
                            );
                        } else {
                            notifyUser('success', 'Đã cập nhật điểm xuất phát theo vị trí hiện tại (sai số ~' +
                                accuracyMeters + ' m).');
                        }
                    }
                },
                function() {
                    if (manualTrigger) {
                        notifyUser('error',
                            'Không thể lấy vị trí hiện tại. Bạn có thể kéo ghim đen "XP" trên bản đồ để chọn vị trí xuất phát.'
                        );
                    }
                }, {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0
                }
            );
        }

        function moveDestinationRow(dayNum, rowUid, direction) {
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(dayNum);
            });
            if (!dayObj || !Array.isArray(dayObj.schedule)) return;

            const destRows = dayObj.schedule.filter(function(r) {
                return Boolean(r.is_destination);
            });
            const curIdx = destRows.findIndex(function(r) {
                return String(r.row_uid) === String(rowUid);
            });
            if (curIdx === -1) return;
            const targetIdx = curIdx + direction;
            if (targetIdx < 0 || targetIdx >= destRows.length) return;

            const schedIdxA = dayObj.schedule.indexOf(destRows[curIdx]);
            const schedIdxB = dayObj.schedule.indexOf(destRows[targetIdx]);
            if (schedIdxA === -1 || schedIdxB === -1) return;

            const tmpRow = dayObj.schedule[schedIdxA];
            dayObj.schedule[schedIdxA] = dayObj.schedule[schedIdxB];
            dayObj.schedule[schedIdxB] = tmpRow;

            osrmDayDistances = {};
            osrmDayLegDistances = {};
            osrmDayLegMinutes = {};
            recalculateDynamicTimeline();
            recalculateAndRenderBudget();
            renderMapForFilter(activeMapFilter);
        }

        function onRowDragStart(evt, dayNum, rowUid) {
            draggedRowInfo = {
                dayNum: Number(dayNum),
                rowUid: String(rowUid)
            };
            if (evt.dataTransfer) {
                evt.dataTransfer.effectAllowed = 'move';
            }
        }

        function onRowDrop(evt, targetDayNum, targetRowUid) {
            evt.preventDefault();
            if (!draggedRowInfo) return;
            const srcDay = plannerDaysState.find(function(d) {
                return Number(d.day) === draggedRowInfo.dayNum;
            });
            const dstDay = plannerDaysState.find(function(d) {
                return Number(d.day) === Number(targetDayNum);
            });
            if (!srcDay || !dstDay) return;

            const srcIdx = (srcDay.schedule || []).findIndex(function(r) {
                return String(r.row_uid) === draggedRowInfo.rowUid;
            });
            const dstIdx = (dstDay.schedule || []).findIndex(function(r) {
                return String(r.row_uid) === String(targetRowUid);
            });
            if (srcIdx === -1 || dstIdx === -1) return;

            const srcRow = srcDay.schedule[srcIdx];
            const dstRow = dstDay.schedule[dstIdx];

            if (srcDay === dstDay) {
                srcDay.schedule[srcIdx] = dstRow;
                srcDay.schedule[dstIdx] = srcRow;
            } else {
                srcDay.schedule.splice(srcIdx, 1);
                srcRow.time = dstRow.time;
                dstDay.schedule.splice(dstIdx, 0, srcRow);
            }

            draggedRowInfo = null;
            osrmDayDistances = {};
            osrmDayLegDistances = {};
            osrmDayLegMinutes = {};
            recalculateDynamicTimeline();
            recalculateAndRenderBudget();
            renderMapForFilter(activeMapFilter);
        }

        function openCustomActivityModal(dayNum) {
            customActivityDayNum = Number(dayNum || 1);
            const titleEl = document.getElementById('custom-activity-title');
            const nameEl = document.getElementById('custom-activity-name');
            if (titleEl) titleEl.textContent = 'Thêm hoạt động tự do – Ngày ' + customActivityDayNum;
            if (nameEl) nameEl.value = '';
            const modal = document.getElementById('custom-activity-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeCustomActivityModal() {
            const modal = document.getElementById('custom-activity-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function saveCustomActivityRow() {
            const timeEl = document.getElementById('custom-activity-time');
            const nameEl = document.getElementById('custom-activity-name');
            const title = nameEl ? nameEl.value.trim() : '';
            if (!title) {
                notifyUser('error', 'Vui lòng nhập tên hoạt động hoặc ghi chú.');
                return;
            }
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === customActivityDayNum;
            });
            if (!dayObj) return;

            uidSequence += 1;
            dayObj.schedule.push({
                row_uid: 'd' + customActivityDayNum + '-note-' + uidSequence,
                time: (timeEl && timeEl.value) ? timeEl.value : '12:00',
                activity: title,
                kind: 'custom',
                is_destination: false,
                is_custom: true,
                price: 0
            });
            dayObj.schedule.sort(function(a, b) {
                return String(a.time || '').localeCompare(String(b.time || ''));
            });

            closeCustomActivityModal();
            renderDayScheduleTable(customActivityDayNum);
            notifyUser('success', 'Đã thêm "' + title + '" vào Ngày ' + customActivityDayNum + '.');
        }

        async function searchOriginAddress() {
            const input = document.getElementById('origin-search-input');
            const query = input ? input.value.trim() : '';
            if (!query) {
                notifyUser('error', 'Vui lòng nhập địa chỉ hoặc tên địa điểm cần tìm.');
                return;
            }

            try {
                const url = 'https://nominatim.openstreetmap.org/search?format=json&countrycodes=vn&limit=1&q=' +
                    encodeURIComponent(query);
                const res = await fetch(url, {
                    headers: {
                        'Accept-Language': 'vi'
                    }
                });
                const items = await res.json();
                if (!Array.isArray(items) || items.length === 0) {
                    notifyUser('error', 'Không tìm thấy địa điểm "' + query +
                        '". Hãy thử từ khóa rõ hơn (VD: Đại học Trà Vinh).');
                    return;
                }
                const top = items[0];
                const shortName = String(top.display_name || query).split(',').slice(0, 2).join(', ');
                applyCustomOriginToPlanner(Number(top.lat), Number(top.lon), shortName, true);
            } catch (e) {
                notifyUser('error', 'Không thể kết nối dịch vụ tìm kiếm địa chỉ.');
            }
        }

        function openGoogleMapsForActiveDay() {
            const targetDayNum = activeMapFilter === 'all' ? 1 : Number(activeMapFilter);
            const dayObj = plannerDaysState.find(function(d) {
                return Number(d.day) === targetDayNum;
            }) || plannerDaysState[0];
            if (!dayObj) return;

            const stops = (dayObj.schedule || []).filter(function(r) {
                return Boolean(r.is_destination);
            });
            if (stops.length === 0) {
                notifyUser('error', 'Ngày ' + targetDayNum + ' chưa có điểm tham quan nào.');
                return;
            }

            const originStr = PLANNER_ORIGIN.lat.toFixed(6) + ',' + PLANNER_ORIGIN.lng.toFixed(6);
            const lastStop = stops[stops.length - 1];
            const destStr = Number(lastStop.vi_do).toFixed(6) + ',' + Number(lastStop.kinh_do).toFixed(6);
            const waypoints = stops.slice(0, -1).map(function(s) {
                return Number(s.vi_do).toFixed(6) + ',' + Number(s.kinh_do).toFixed(6);
            }).join('|');

            let gmapsUrl = 'https://www.google.com/maps/dir/?api=1&origin=' + encodeURIComponent(originStr) +
                '&destination=' + encodeURIComponent(destStr) +
                '&travelmode=driving';
            if (waypoints) {
                gmapsUrl += '&waypoints=' + encodeURIComponent(waypoints);
            }
            window.open(gmapsUrl, '_blank', 'noopener');
        }

        function sharePlannerItinerary() {
            let shareUrl = window.location.href;
            if (PLANNER_BOOT.loaded_share_token) {
                const urlObj = new URL(window.location.origin + window.location.pathname);
                urlObj.searchParams.set('share', PLANNER_BOOT.loaded_share_token);
                shareUrl = urlObj.toString();
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(shareUrl);
            }
            notifyUser('success', PLANNER_BOOT.loaded_share_token ?
                'Đã sao chép liên kết chia sẻ lịch trình đã lưu!' :
                'Đã sao chép liên kết lịch trình! (Hãy bấm Lưu lịch trình để chia sẻ cả các điểm bạn tự chỉnh sửa)');
        }

        function restorePendingItineraryIfAny() {
            if (!PLANNER_BOOT.is_logged_in) {
                return false;
            }
            let raw = null;
            try {
                raw = localStorage.getItem('pending_smart_itinerary_save');
                if (!raw) return false;
                localStorage.removeItem('pending_smart_itinerary_save');
            } catch (e) {
                return false;
            }

            let parsed = null;
            try {
                parsed = JSON.parse(raw);
            } catch (e) {
                return false;
            }
            if (!parsed || !parsed.payload || !parsed.payload.itinerary) {
                return false;
            }
            if (parsed.savedAt && (Date.now() - Number(parsed.savedAt)) > 30 * 60 * 1000) {
                return false;
            }

            const p = parsed.payload;
            if (p.origin && Number.isFinite(Number(p.origin.lat)) && Number.isFinite(Number(p.origin.lng))) {
                PLANNER_ORIGIN.name = p.origin.name || PLANNER_ORIGIN.name;
                PLANNER_ORIGIN.lat = Number(p.origin.lat);
                PLANNER_ORIGIN.lng = Number(p.origin.lng);
            }
            if (Array.isArray(p.itinerary.days) && p.itinerary.days.length > 0) {
                plannerDaysState.splice(0, plannerDaysState.length, ...p.itinerary.days);
            }
            if (p.itinerary.budget_estimate && Array.isArray(p.itinerary.budget_estimate.items)) {
                budgetItemsState.splice(0, budgetItemsState.length, ...p.itinerary.budget_estimate.items);
                budgetItemsState.forEach(function(item) {
                    const cell = document.getElementById('budget-amount-' + item.key);
                    const input = cell ? cell.querySelector('input') : null;
                    if (input) {
                        input.value = Math.max(0, Number(item.amount || 0));
                    }
                });
            }

            plannerDaysState.forEach(function(d) {
                const depEl = document.getElementById('day-departure-time-' + d.day);
                if (depEl && d.departure_time) {
                    depEl.value = d.departure_time;
                }
                renderDayScheduleTable(d.day);
            });
            recalculateAndRenderBudget();

            fetch(PLANNER_BOOT.save_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': PLANNER_BOOT.csrf_token || ''
                    },
                    body: JSON.stringify(p)
                })
                .then(function(res) {
                    return res.ok ? res.json() : null;
                })
                .then(function(data) {
                    if (!data) return;
                    if (data.share_token) {
                        PLANNER_BOOT.loaded_share_token = data.share_token;
                    }
                    const badge = document.getElementById('saved-planner-count-badge');
                    if (badge) {
                        badge.textContent = String((Number(badge.textContent || 0)) + 1);
                    }
                    notifyUser('success', 'Đã khôi phục và tự động lưu lịch trình bạn vừa thiết kế trước khi đăng nhập!');
                })
                .catch(function() {});

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const restoredPending = restorePendingItineraryIfAny();
            initPlannerMap();

            if (!restoredPending && !PLANNER_BOOT.loaded_saved_id && !PLANNER_BOOT.loaded_share_token) {
                smartSortCurrentItinerary(true);
            } else {
                syncLegMetricsWithoutChangingTimes();
            }

            if (!restoredPending && !PLANNER_BOOT.has_custom_origin && !PLANNER_BOOT.loaded_saved_id) {
                useCurrentLocationAsOrigin(false);
            }

            const modal = document.getElementById('destination-picker-modal');
            if (modal) {
                modal.addEventListener('click', function(evt) {
                    if (evt.target === modal) {
                        closeDestinationModal();
                    }
                });
            }
            document.addEventListener('click', function(evt) {
                const wrap = document.getElementById('planner-tools-menu-wrap');
                if (wrap && !wrap.contains(evt.target)) {
                    togglePlannerToolsMenu(false);
                }
            });
            document.addEventListener('keydown', function(evt) {
                if (evt.key === 'Escape') {
                    closeDestinationModal();
                    togglePlannerToolsMenu(false);
                }
            });
        });
    </script>
@endsection
