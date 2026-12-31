@extends('layouts.mobile')

@section('content')
@php
    $days = max(1, min(4, (int) ($days ?? 3)));
    $nights = max(0, (int) ($nights ?? ($days - 1)));
    $pax = max(1, min(50, (int) ($pax ?? 2)));

    $rawBudget = trim((string) ($budget ?? 'Tiêu chuẩn'));
    $selectedBudget = $rawBudget === 'Cao cấp'
        ? 'Thoải mái'
        : (in_array($rawBudget, ['Tiết kiệm', 'Tiêu chuẩn', 'Thoải mái'], true) ? $rawBudget : 'Tiêu chuẩn');

    $startDate = (string) ($startDate ?? now()->addDays(3)->toDateString());
    $vehicle = in_array(($vehicle ?? 'xe_may'), ['xe_may', 'o_to'], true) ? (string) $vehicle : 'xe_may';
    $validStyles = ['miet_vuon_lang_gom', 'bien_duyen_hai', 'van_hoa_tam_linh', 'kham_pha_da_dang', 'thu_gian'];
    $style = in_array(($style ?? 'miet_vuon_lang_gom'), $validStyles, true)
        ? (string) $style
        : 'miet_vuon_lang_gom';
    $prompt = trim((string) ($prompt ?? ''));
    $currentVariant = max(0, (int) ($variant ?? request('variant', 0)));
    $nextVariant = $currentVariant + 1;

    $itinerary = is_array($itinerary ?? null) ? $itinerary : [];
    $durationText = $days > 1 ? "{$days} ngày {$nights} đêm" : '1 ngày';

    $itineraryTitle = (string) ($itinerary['title'] ?? ($days > 1
        ? "Lịch trình khám phá Vĩnh Long {$days} ngày {$nights} đêm"
        : 'Lịch trình khám phá Vĩnh Long trong ngày'));

    $introGreeting = (string) ($itinerary['intro_greeting'] ?? "Mình sẽ lên cho bạn lịch trình du lịch Vĩnh Long {$durationText}. Lịch trình ưu tiên tham quan cảnh đẹp miền Tây, trải nghiệm miệt vườn, check-in, thưởng thức đặc sản và nghỉ ngơi thoải mái, không chạy lịch quá dày.");
    $introVehicle = (string) ($itinerary['intro_vehicle'] ?? 'Mình đề xuất đi bằng xe máy hoặc ô tô cá nhân, kết hợp qua phà khám phá các điểm du lịch sinh thái và văn hóa địa phương.');
    $introStrategy = (string) ($itinerary['intro_strategy'] ?? 'Mình chọn lịch trình theo hướng kết hợp miệt vườn – làng gốm – văn hóa – check-in, chia theo từng khu vực để đỡ mất thời gian di chuyển.');

    $totalDuration = (string) ($itinerary['total_duration'] ?? $durationText);
    $originData = is_array($itinerary['origin'] ?? null) ? $itinerary['origin'] : [];
    $originName = (string) ($originData['name'] ?? 'Trường Đại học Trà Vinh (TVU)');
    $originLat = (float) ($originData['lat'] ?? 9.9234);
    $originLng = (float) ($originData['lng'] ?? 106.3465);

    $plannerFormUrl = \Illuminate\Support\Facades\Route::has('plannerMobile') ? route('plannerMobile') : route('planner');
    $toursListUrl = \Illuminate\Support\Facades\Route::has('toursMobile') ? route('toursMobile') : route('tours');

    $dayAccentPalette = [
        1 => ['hex' => '#047857', 'badge_bg' => 'bg-emerald-700', 'soft_bg' => 'bg-emerald-50', 'soft_text' => 'text-emerald-800', 'border' => 'border-emerald-200'],
        2 => ['hex' => '#d97706', 'badge_bg' => 'bg-amber-600', 'soft_bg' => 'bg-amber-50', 'soft_text' => 'text-amber-800', 'border' => 'border-amber-200'],
        3 => ['hex' => '#0369a1', 'badge_bg' => 'bg-sky-700', 'soft_bg' => 'bg-sky-50', 'soft_text' => 'text-sky-800', 'border' => 'border-sky-200'],
        4 => ['hex' => '#7c3aed', 'badge_bg' => 'bg-violet-600', 'soft_bg' => 'bg-violet-50', 'soft_text' => 'text-violet-800', 'border' => 'border-violet-200'],
    ];

    $rawDays = is_array($itinerary['days'] ?? null) ? $itinerary['days'] : [];
    $normalizedDays = [];
    $initialStopCount = 0;

    foreach ($rawDays as $dIdx => $dayItem) {
        $dayNum = (int) ($dayItem['day'] ?? ($dIdx + 1));
        $dayNodes = is_array($dayItem['nodes'] ?? null) ? $dayItem['nodes'] : [];
        $rawSchedule = is_array($dayItem['schedule'] ?? null) ? $dayItem['schedule'] : [];

        if (empty($rawSchedule) && !empty($dayNodes)) {
            foreach ($dayNodes as $nItem) {
                $rawSchedule[] = [
                    'time' => $nItem['start_time'] ?? '08:30',
                    'activity' => $nItem['activity'] ?? ('Tham quan ' . ($nItem['name'] ?? 'điểm đến Vĩnh Long')),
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

            $detailUrl = null;
            if ($slug !== null) {
                if (\Illuminate\Support\Facades\Route::has('destinationMobile')) {
                    $detailUrl = route('destinationMobile', $slug);
                } elseif (\Illuminate\Support\Facades\Route::has('destination')) {
                    $detailUrl = route('destination', $slug);
                }
            }

            $scheduleRows[] = [
                'row_uid' => "d{$dayNum}-r{$rIdx}",
                'time' => (string) ($row['time'] ?? '08:00'),
                'activity' => (string) ($row['activity'] ?? ''),
                'kind' => (string) ($row['kind'] ?? ($isDest ? 'sightseeing' : 'activity')),
                'is_destination' => $isDest,
                'destination_id' => $row['destination_id'] ?? null,
                'slug' => $slug,
                'detail_url' => $detailUrl,
                'name' => (string) ($row['name'] ?? $row['activity'] ?? ''),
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
    $budgetNote = (string) ($budgetEstimate['note'] ?? "Ước tính cho 1 người, đi tự túc {$durationText}, chưa tính quãng đường từ nơi xuất phát.");
    $budgetItems = is_array($budgetEstimate['items'] ?? null) ? $budgetEstimate['items'] : [];

    if (empty($budgetItems)) {
        $legacyBreakdown = is_array($itinerary['budget_breakdown'] ?? null) ? $itinerary['budget_breakdown'] : [];
        $budgetItems = [
            ['key' => 'transport', 'label' => 'Xăng xe, di chuyển', 'amount' => (int) ($legacyBreakdown['transport'] ?? ($days * 70000))],
            ['key' => 'lodging', 'label' => $nights > 0 ? "Homestay/khách sạn {$nights} đêm" : 'Lưu trú (đi về trong ngày)', 'amount' => (int) ($legacyBreakdown['hotel'] ?? ($nights * 200000))],
            ['key' => 'food', 'label' => "Ăn uống {$days} ngày", 'amount' => (int) ($legacyBreakdown['food'] ?? ($days * 150000))],
            ['key' => 'tickets', 'label' => 'Vé tham quan, trải nghiệm', 'amount' => (int) ($legacyBreakdown['tickets'] ?? 200000)],
            ['key' => 'misc', 'label' => 'Cà phê, phát sinh', 'amount' => $days * 50000],
        ];
    }

    $perPaxTotal = (int) ($budgetEstimate['per_pax_total'] ?? $itinerary['total_price_per_pax'] ?? collect($budgetItems)->sum('amount'));
    $groupTotal = (int) ($budgetEstimate['group_total'] ?? $itinerary['grand_total'] ?? ($perPaxTotal * $pax));

    $recommendedTours = collect($recommendedTours ?? []);
    $hasExactDurationMatch = (bool) ($hasExactDurationMatch ?? false);

    $destinationCatalog = collect($allDestinations ?? [])->map(function ($dest) use ($originLat, $originLng) {
        $imgs = is_array($dest->hinh_anh ?? null)
            ? $dest->hinh_anh
            : (is_string($dest->hinh_anh ?? null) ? (json_decode($dest->hinh_anh, true) ?: []) : []);
        $slug = !empty($dest->duong_dan) ? (string) $dest->duong_dan : null;
        $detailUrl = null;
        if ($slug !== null) {
            if (\Illuminate\Support\Facades\Route::has('destinationMobile')) {
                $detailUrl = route('destinationMobile', $slug);
            } elseif (\Illuminate\Support\Facades\Route::has('destination')) {
                $detailUrl = route('destination', $slug);
            }
        }

        return [
            'id' => (int) ($dest->id ?? 0),
            'slug' => $slug,
            'detail_url' => $detailUrl,
            'name' => (string) ($dest->ten ?? 'Điểm tham quan Vĩnh Long'),
            'short_desc' => (string) ($dest->mo_ta_ngan ?? 'Điểm tham quan văn hóa & sinh thái đặc sắc tại Vĩnh Long.'),
            'vi_tri' => (string) ($dest->vi_tri ?? 'Vĩnh Long'),
            'vi_do' => (float) ($dest->vi_do ?: $originLat),
            'kinh_do' => (float) ($dest->kinh_do ?: $originLng),
            'price' => max(0, (int) ($dest->gia_ve ?? 0)),
            'image' => \App\Models\TuaDuLich::resolveImageUrl($imgs[0] ?? null),
        ];
    })->values()->all();

    $catalogNames = collect($destinationCatalog)->pluck('name')->map(fn ($n) => mb_strtolower((string) $n))->all();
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
        ['name' => 'Nhà cổ Cai Cường', 'vi_tri' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long', 'vi_do' => 10.2745, 'kinh_do' => 105.9875, 'price' => 20000, 'short_desc' => 'Ngôi nhà cổ kiến trúc Đông – Tây giao thoa nổi tiếng trên cù lao An Bình.'],
        ['name' => 'Vườn trái cây Sáu Giao', 'vi_tri' => 'An Bình, Long Hồ, Vĩnh Long', 'vi_do' => 10.2680, 'kinh_do' => 105.9780, 'price' => 40000, 'short_desc' => 'Trải nghiệm hái chôm chôm, nhãn xuồng và thưởng thức trái cây miệt vườn tại chỗ.'],
        ['name' => 'Làng gạch gốm Mang Thít', 'vi_tri' => 'Mang Thít, Vĩnh Long', 'vi_do' => 10.1856, 'kinh_do' => 106.0125, 'price' => 0, 'short_desc' => 'Di sản vương quốc lò gạch gốm đỏ trăm năm soi bóng bên dòng kênh Thầy Cai.'],
        ['name' => 'Chợ nổi Trà Ôn', 'vi_tri' => 'Trà Ôn, Vĩnh Long', 'vi_do' => 9.9614, 'kinh_do' => 105.9186, 'price' => 0, 'short_desc' => 'Nét văn hóa giao thương mộc mạc trên sông Hậu mỗi buổi sớm mai.'],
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

    $isPlannerLoggedIn = (bool) (session('is_logged_in') && (session('user_id') || session('user_name') || session('username') || session('user')));

    $mobileBootPayload = [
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
    .mobile-pin-tooltip {
        background: #ffffff;
        border: 1px solid #d1fae5;
        border-radius: 8px;
        color: #111827;
        font-weight: 700;
        font-size: 11px;
        padding: 2px 7px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
        white-space: nowrap;
    }
    .mobile-pin-tooltip::before {
        display: none;
    }
    @media print {
        nav, .no-print, #destination-picker-modal {
            display: none !important;
        }
    }
</style>

<div class="flex flex-col w-full px-4 py-3 space-y-4">
    <!-- Toast Notice Banner for Mobile -->
    <div id="mobile-planner-toast" class="hidden fixed top-16 inset-x-4 z-50 px-4 py-2.5 rounded-xl bg-gray-900 text-white text-xs font-semibold shadow-lg items-center justify-between gap-2">
        <span id="mobile-planner-toast-text"></span>
    </div>

    <!-- 1. TOP CUSTOMIZER FORM -->
    <form id="planner-customizer-form" action="{{ $plannerFormUrl }}" method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-3 no-print">
        <input type="hidden" name="variant" id="planner-variant-input" value="0">
        <input type="hidden" name="origin_lat" id="planner-origin-lat" value="{{ request('origin_lat') }}">
        <input type="hidden" name="origin_lng" id="planner-origin-lng" value="{{ request('origin_lng') }}">
        <input type="hidden" name="origin_name" id="planner-origin-name" value="{{ request('origin_name') }}">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-1.5 text-emerald-800 font-bold text-sm">
                <span class="material-symbols-outlined text-[18px] text-emerald-700">tune</span>
                <span>Tùy chỉnh chuyến đi Vĩnh Long</span>
            </div>
            <div class="relative" id="mobile-tools-menu-wrap">
                <button type="button" onclick="toggleMobileToolsMenu()"
                    class="px-3 py-1.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px] text-emerald-700">list</span>
                    <span>Tùy chọn</span>
                </button>
                <div id="mobile-tools-dropdown"
                    class="hidden absolute right-0 mt-1.5 w-52 rounded-2xl bg-white border border-gray-200 shadow-xl py-1.5 z-40">
                    <button type="button" onclick="toggleMobileToolsMenu(false); togglePickOriginOnMap();"
                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[15px] text-rose-600">push_pin</span>
                        <span id="mobile-pick-origin-text">Chọn trên bản đồ</span>
                    </button>
                    <button type="button" onclick="toggleMobileToolsMenu(false); useCurrentLocationAsOrigin(true);"
                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-gray-700 hover:bg-sky-50 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[15px] text-sky-600">my_location</span>
                        <span>Vị trí hiện tại</span>
                    </button>
                    <button type="button" onclick="toggleMobileToolsMenu(false); savePlannerItinerary(this);"
                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-emerald-800 hover:bg-emerald-50 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[15px] text-emerald-700">bookmark</span>
                        <span>Lưu lịch trình</span>
                    </button>
                    <button type="button" onclick="toggleMobileToolsMenu(false); sharePlannerItinerary();"
                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[15px] text-emerald-600">share</span>
                        <span>Chia sẻ</span>
                    </button>
                    @if($isPlannerLoggedIn)
                        <div class="my-1 border-t border-gray-100"></div>
                        <a href="{{ route('planner.saved.index') }}"
                            class="w-full px-3.5 py-2 text-left text-xs font-semibold text-gray-700 hover:bg-gray-50 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[15px] text-emerald-700">folder_open</span>
                                <span>Đã lưu</span>
                            </span>
                            @if(($savedCount ?? 0) > 0)
                                <span class="px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">{{ $savedCount }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Ngày khởi hành</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Thời lượng</label>
                <select name="days"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
                    <option value="1" @selected($days === 1)>1 ngày</option>
                    <option value="2" @selected($days === 2)>2 ngày 1 đêm</option>
                    <option value="3" @selected($days === 3)>3 ngày 2 đêm</option>
                    <option value="4" @selected($days === 4)>4 ngày 3 đêm</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Số người</label>
                <input type="number" name="pax" min="1" max="50" value="{{ $pax }}"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Phương tiện</label>
                <select name="vehicle"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
                    <option value="xe_may" @selected($vehicle === 'xe_may')>Xe máy</option>
                    <option value="o_to" @selected($vehicle === 'o_to')>Ô tô</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Phong cách</label>
                <select name="style"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
                    <option value="miet_vuon_lang_gom" @selected($style === 'miet_vuon_lang_gom')>Miệt vườn – Làng gốm – Check-in</option>
                    <option value="bien_duyen_hai" @selected($style === 'bien_duyen_hai')>Biển – Điện gió – Duyên hải</option>
                    <option value="van_hoa_tam_linh" @selected($style === 'van_hoa_tam_linh')>Văn hóa – Tâm linh – Di tích</option>
                    <option value="kham_pha_da_dang" @selected($style === 'kham_pha_da_dang')>Khám phá đa dạng toàn vùng</option>
                    <option value="thu_gian" @selected($style === 'thu_gian')>Nghỉ dưỡng thư giãn nhẹ nhàng</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Mức chi tiêu</label>
                <select name="budget"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-2 text-xs font-semibold text-gray-800 focus:border-emerald-600 focus:outline-none">
                    <option value="Tiết kiệm" @selected($selectedBudget === 'Tiết kiệm')>Tiết kiệm</option>
                    <option value="Tiêu chuẩn" @selected($selectedBudget === 'Tiêu chuẩn')>Tiêu chuẩn</option>
                    <option value="Thoải mái" @selected($selectedBudget === 'Thoải mái')>Thoải mái</option>
                </select>
            </div>
        </div>

        <div>
            <input type="text" name="prompt" value="{{ $prompt }}"
                placeholder="Nhập thêm mong muốn (VD: thích chụp ảnh lò gạch cổ Mang Thít, ăn đặc sản miệt vườn, lịch trình thoáng không chạy dày...)"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-800 placeholder:text-gray-400 focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <button type="submit" onclick="resetPlannerVariant()" class="w-full py-2.5 px-4 rounded-xl bg-green-700 hover:bg-green-800 text-white text-xs font-bold shadow-sm flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">explore</span>
                <span>Tạo / Cập nhật lịch trình</span>
            </button>
            <button type="button" id="btn-next-variant" data-next-variant="{{ $nextVariant }}" onclick="submitNextPlannerVariant(this)"
                class="w-full py-2.5 px-4 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold shadow-sm flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-amber-700">autorenew</span>
                <span>Đổi gợi ý điểm đến khác</span>
                @if($currentVariant > 0)
                    <span class="px-1.5 py-0.5 rounded bg-amber-200 text-amber-950 text-[10px] font-extrabold">#{{ $currentVariant + 1 }}</span>
                @endif
            </button>
            <button type="button" id="btn-smart-sort-mobile" onclick="smartSortCurrentItinerary()"
                class="w-full sm:col-span-2 py-2.5 px-4 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-xs font-bold shadow-sm flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-indigo-700">auto_fix_high</span>
                <span>Sắp xếp thông minh</span>
            </button>
        </div>
    </form>

    <!-- 2. CONVERSATIONAL OPENING CARD -->
    <section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50/70 rounded-2xl border border-emerald-100 shadow-sm p-4 space-y-2.5">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                Tư vấn viên bản địa Vĩnh Long
            </span>
            <span class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                {{ $totalDuration }} • {{ $pax }} người
            </span>
        </div>

        <p class="text-xs sm:text-sm text-gray-800 leading-relaxed">{{ $introGreeting }}</p>
        <p class="text-xs text-gray-700 leading-relaxed">{{ $introVehicle }}</p>

        <div class="pt-2.5 border-t border-emerald-100 space-y-1">
            <h1 class="text-base sm:text-lg font-extrabold text-gray-900 leading-snug">{{ $itineraryTitle }}</h1>
            <p class="text-xs text-emerald-900/85 font-medium leading-relaxed">{{ $introStrategy }}</p>
            <div class="flex items-center gap-2 pt-1 text-[11px] font-bold">
                <span class="px-2 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800">
                    <span id="summary-stop-count">{{ $initialStopCount }}</span> điểm tham quan
                </span>
                <span class="px-2 py-0.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900">
                    ~<span id="summary-per-pax-amount">{{ number_format($perPaxTotal, 0, ',', '.') }}đ</span>/người
                </span>
            </div>
        </div>
    </section>

    <!-- 3. INTERACTIVE MAP CARD -->
    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-3.5 border-b border-gray-100 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-emerald-700 text-[20px]">map</span>
                    <h2 class="text-sm font-extrabold text-gray-900">Các điểm khám phá Vĩnh Long</h2>
                </div>
                <div class="flex items-center gap-1.5 no-print">
                    <button type="button" onclick="toggleMapSatellite()" class="px-2.5 py-1 rounded-lg border border-gray-200 bg-gray-50 text-gray-700 text-[11px] font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">layers</span>
                        <span id="satellite-btn-text">Vệ tinh</span>
                    </button>
                    <button type="button" onclick="fitActiveMapBounds()" class="p-1 rounded-lg border border-gray-200 bg-gray-50 text-gray-700" title="Căn chỉnh bản đồ">
                        <span class="material-symbols-outlined text-[16px]">fullscreen</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 no-print">
                <button type="button" onclick="setMapDayFilter('all')" data-map-filter="all"
                    class="map-filter-btn shrink-0 px-3 py-1 rounded-full text-xs font-bold bg-emerald-700 text-white shadow-sm">
                    Tất cả các ngày
                </button>
                @foreach($normalizedDays as $dayData)
                    @php $dNum = (int) $dayData['day']; @endphp
                    <button type="button" onclick="setMapDayFilter({{ $dNum }})" data-map-filter="{{ $dNum }}"
                        class="map-filter-btn shrink-0 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                        Ngày {{ $dNum }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="relative w-full h-64 bg-gray-100">
            <div id="mobile-planner-map" class="w-full h-full z-10"></div>
        </div>

        <div class="px-3.5 py-2.5 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-2 flex-wrap text-[11px] text-gray-700">
            <span class="font-semibold">Điểm mốc: {{ $originName }} ({{ number_format($originLat, 4) }}, {{ number_format($originLng, 4) }})</span>
            <span id="map-visible-stops-label" class="font-bold text-emerald-700">{{ $initialStopCount }} điểm tham quan</span>
        </div>
    </section>

    <!-- 4. QUICK JUMP PILLS & ALL DAYS SEQUENTIALLY -->
    @if(count($normalizedDays) > 0)
        <div class="flex items-center gap-1.5 overflow-x-auto py-1 no-print">
            @foreach($normalizedDays as $dayData)
                @php
                    $dNum = (int) $dayData['day'];
                    $accent = $dayAccentPalette[$dNum] ?? $dayAccentPalette[1];
                @endphp
                <button type="button" onclick="jumpToDayCard({{ $dNum }})"
                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border {{ $accent['border'] }} {{ $accent['soft_bg'] }} {{ $accent['soft_text'] }}">
                    <span class="w-2 h-2 rounded-full {{ $accent['badge_bg'] }}"></span>
                    <span>Ngày {{ $dNum }}{{ !empty($dayData['date_short']) ? ' (' . $dayData['date_short'] . ')' : '' }}</span>
                </button>
            @endforeach
        </div>

        <div class="space-y-4">
            @foreach($normalizedDays as $dayData)
                @php
                    $dNum = (int) $dayData['day'];
                    $accent = $dayAccentPalette[$dNum] ?? $dayAccentPalette[1];
                    $dateBadgeParts = array_filter([$dayData['date_short'] ?? '', $dayData['weekday'] ?? '']);
                @endphp
                <article id="day-card-{{ $dNum }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-20">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/70 flex items-start justify-between gap-2">
                        <div class="space-y-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="px-2 py-0.5 rounded-md text-white text-[11px] font-extrabold {{ $accent['badge_bg'] }}">
                                    Ngày {{ $dNum }}
                                </span>
                                @if(!empty($dateBadgeParts))
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                        {{ implode(' – ', $dateBadgeParts) }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-sm sm:text-base font-extrabold text-gray-900 leading-snug">{{ $dayData['title'] }}</h3>
                        </div>

                        <button type="button" onclick="openDestinationModal({{ $dNum }}, null)"
                            class="no-print shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">
                            <span>+ Thêm điểm tham quan</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 bg-white text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                    <th class="py-2.5 pl-4 pr-2 w-20">Thời gian</th>
                                    <th class="py-2.5 pl-2 pr-4">Hoạt động</th>
                                </tr>
                            </thead>
                            <tbody id="day-schedule-body-{{ $dNum }}" class="divide-y divide-gray-100 text-xs sm:text-sm">
                                @foreach($dayData['schedule'] as $row)
                                    <tr data-row-uid="{{ $row['row_uid'] }}">
                                        <td class="py-3 pl-4 pr-2 align-top whitespace-nowrap">
                                            <span class="inline-block font-mono font-bold text-xs px-2 py-0.5 rounded-md {{ !empty($row['is_destination']) ? $accent['soft_bg'] . ' ' . $accent['soft_text'] : 'bg-gray-100 text-gray-700' }}">
                                                {{ $row['time'] }}
                                            </span>
                                        </td>
                                        <td class="py-3 pl-2 pr-4 align-top">
                                            <div class="font-semibold text-gray-900 leading-snug">{{ $row['activity'] }}</div>

                                            @if(!empty($row['is_destination']))
                                                @if(!empty($row['short_desc']))
                                                    <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">{{ $row['short_desc'] }}</p>
                                                @endif
                                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ ((int) $row['price']) > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                                        {{ ((int) $row['price']) > 0 ? 'Vé: ' . number_format((int) $row['price'], 0, ',', '.') . 'đ' : 'Miễn phí vé' }}
                                                    </span>

                                                    @if(!empty($row['detail_url']))
                                                        <a href="{{ $row['detail_url'] }}" class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-emerald-700 text-[11px] font-bold">
                                                            Chi tiết &rarr;
                                                        </a>
                                                    @endif

                                                    <button type="button" onclick="focusStopOnMap({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                        class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                                        Định vị bản đồ
                                                    </button>

                                                    <button type="button" onclick="openDestinationModal({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                        class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">
                                                        Đổi
                                                    </button>

                                                    <button type="button" onclick="removeDestinationRow({{ $dNum }}, '{{ $row['row_uid'] }}')"
                                                        class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-red-600 text-[11px] font-semibold">
                                                        Xóa
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(!empty($dayData['highlight']))
                        <div class="px-4 py-3 bg-gradient-to-r from-emerald-50 to-amber-50/70 border-t border-emerald-100 text-xs text-gray-800 leading-relaxed">
                            <strong class="font-extrabold text-emerald-900">Điểm nhấn:</strong>
                            <span>{{ $dayData['highlight'] }}</span>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    <!-- 5. REALISTIC BUDGET TABLE -->
    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h2 class="text-sm sm:text-base font-extrabold text-gray-900">Dự trù kinh phí</h2>
            <p class="text-xs text-gray-500 mt-0.5">{{ $budgetNote }}</p>
        </div>

        <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                    <th class="py-2.5 px-4">Khoản chi</th>
                    <th class="py-2.5 px-4 text-right">Dự kiến</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($budgetItems as $bIdx => $bItem)
                    @php
                        $itemKey = (string) ($bItem['key'] ?? ('item_' . $bIdx));
                        $itemLabel = (string) ($bItem['label'] ?? 'Khoản chi');
                        $itemAmount = (int) ($bItem['amount'] ?? 0);
                    @endphp
                    <tr id="budget-row-{{ $itemKey }}">
                        <td class="py-2.5 px-4 text-gray-700 font-medium">{{ $itemLabel }}</td>
                        <td id="budget-amount-{{ $itemKey }}" class="py-2.5 px-4 text-right font-semibold text-gray-900 whitespace-nowrap">
                            {{ number_format($itemAmount, 0, ',', '.') }}đ
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-emerald-100 bg-emerald-50/60">
                    <td class="py-3 px-4 font-extrabold text-gray-900">Tổng cộng</td>
                    <td id="budget-per-pax-total" class="py-3 px-4 text-right font-extrabold text-emerald-700 text-sm whitespace-nowrap">
                        {{ number_format($perPaxTotal, 0, ',', '.') }}đ
                    </td>
                </tr>
            </tfoot>
        </table>

        @if($pax > 1)
            <div class="px-4 py-3 bg-amber-50/80 border-t border-amber-100 flex items-center justify-between gap-2 text-xs">
                <span class="text-amber-950 font-semibold">Tổng dự trù cho nhóm {{ $pax }} người:</span>
                <strong id="budget-group-total" class="text-amber-900 font-extrabold whitespace-nowrap">
                    ~{{ number_format($groupTotal, 0, ',', '.') }}đ
                </strong>
            </div>
        @endif
    </section>

    <!-- 6. BOTTOM SUPPLEMENTAL SECTION: RECOMMENDED TOURS -->
    <section id="recommended-tours-section" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-3 no-print">
        <div class="space-y-1">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                Lựa chọn bổ sung
            </span>
            <h2 class="text-base font-extrabold text-gray-900 leading-snug">
                Gợi ý Tour trọn gói Vĩnh Long (nếu bạn muốn có xe đưa đón &amp; hướng dẫn viên)
            </h2>
            <p class="text-xs text-gray-600 leading-relaxed">
                Lịch trình phía trên dành cho chuyến đi tự túc miễn phí. Nếu bạn muốn có xe đưa đón trọn gói, bữa ăn chuẩn bị sẵn và hướng dẫn viên đồng hành, hãy tham khảo các tour bên dưới.
            </p>
        </div>

        @if(!$hasExactDurationMatch && $recommendedTours->isNotEmpty())
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed font-semibold">
                Hiện chưa có tour trọn gói {{ $days > 1 ? $days.' ngày '.($days - 1).' đêm' : '1 ngày' }}, gợi ý bạn tour gần nhất đang mở lịch khởi hành
            </div>
        @endif

        @if($recommendedTours->isNotEmpty())
            <div class="space-y-3">
                @foreach($recommendedTours as $recTour)
                    @php
                        $recImgs = is_array($recTour->hinh_anh)
                            ? $recTour->hinh_anh
                            : (is_string($recTour->hinh_anh) ? (json_decode($recTour->hinh_anh, true) ?: []) : []);
                        $recThumb = \App\Models\TuaDuLich::resolveImageUrl($recImgs[0] ?? null);
                        $tourDetailUrl = \Illuminate\Support\Facades\Route::has('tourMobile')
                            ? route('tourMobile', $recTour->duong_dan)
                            : route('tour', $recTour->duong_dan);
                        $tourPrice = (int) ($recTour->gia_tong ?? $recTour->gia_co_ban ?? 0);
                    @endphp
                    <div class="rounded-xl border border-gray-200 overflow-hidden bg-gray-50/60 flex flex-col">
                        <img src="{{ $recThumb }}" alt="{{ $recTour->ten }}" class="w-full h-36 object-cover bg-gray-100">
                        <div class="p-3.5 space-y-2">
                            <div class="flex items-center gap-1.5 text-[11px] font-bold">
                                <span class="px-2 py-0.5 rounded-full bg-gray-900 text-white">
                                    {{ (int) $recTour->so_ngay > 1 ? $recTour->so_ngay . ' ngày ' . $recTour->so_dem . ' đêm' : '1 ngày' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white">
                                    {{ $recTour->muc_ngan_sach ?? 'Tiêu chuẩn' }}
                                </span>
                            </div>
                            <h3 class="text-sm font-extrabold text-gray-900 leading-snug">{{ $recTour->ten }}</h3>
                            <div class="pt-2 border-t border-gray-200 flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-emerald-700">{{ number_format($tourPrice, 0, ',', '.') }}đ<span class="text-[11px] font-normal text-gray-500">/khách</span></span>
                                <a href="{{ $tourDetailUrl }}" class="px-3.5 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold">
                                    Xem &amp; Đặt Tour
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <a href="{{ $toursListUrl }}" class="block text-center py-2 text-xs font-bold text-emerald-700">
            Xem tất cả tour trọn gói &rarr;
        </a>
    </section>
</div>

<!-- SOLID-BACKGROUND MODAL: ADD / SWAP DESTINATION -->
<div id="destination-picker-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 bg-gray-900/60 no-print" role="dialog" aria-modal="true">
    <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 max-w-lg w-full max-h-[82vh] flex flex-col overflow-hidden">
        <div class="px-4 py-3.5 bg-emerald-700 text-white flex items-center justify-between gap-2">
            <div>
                <h3 id="dest-modal-title" class="text-sm font-extrabold">Thêm điểm tham quan</h3>
                <p id="dest-modal-subtitle" class="text-[11px] text-emerald-100">Chọn điểm đến Vĩnh Long để cập nhật lịch trình</p>
            </div>
            <button type="button" onclick="closeDestinationModal()" class="w-8 h-8 rounded-lg bg-emerald-800 text-white flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <div class="p-3 bg-gray-50 border-b border-gray-200 space-y-2">
            <div id="dest-modal-time-wrap">
                <label class="block text-[11px] font-bold text-gray-600 mb-1">Khung giờ ghé thăm</label>
                <input id="dest-modal-time" type="time" value="10:15"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-1.5 text-xs font-mono font-bold text-gray-800">
            </div>
            <div>
                <input id="dest-modal-search" type="text" oninput="renderDestinationModalList()"
                    placeholder="Tìm tên điểm đến hoặc khu vực..."
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-xs text-gray-800">
            </div>
        </div>

        <div id="dest-modal-list" class="p-3 bg-white overflow-y-auto space-y-2 flex-1"></div>
    </div>
</div>

<script type="application/json" id="mobile-planner-boot-data">@json($mobileBootPayload)</script>
<script>
    const mobileBootEl = document.getElementById('mobile-planner-boot-data');
    const PLANNER_BOOT = mobileBootEl ? JSON.parse(mobileBootEl.textContent || '{}') : {};

    const PLANNER_PAX = Math.max(1, Number(PLANNER_BOOT.pax || 1));
    const PLANNER_ORIGIN = {
        name: (PLANNER_BOOT.origin && PLANNER_BOOT.origin.name) ? PLANNER_BOOT.origin.name : 'Trường Đại học Trà Vinh (TVU)',
        lat: Number((PLANNER_BOOT.origin && PLANNER_BOOT.origin.lat) || 9.9234),
        lng: Number((PLANNER_BOOT.origin && PLANNER_BOOT.origin.lng) || 106.3465)
    };

    const DAY_COLOR_MAP = {
        1: { hex: '#047857', softBg: 'bg-emerald-50', softText: 'text-emerald-800' },
        2: { hex: '#d97706', softBg: 'bg-amber-50', softText: 'text-amber-800' },
        3: { hex: '#0369a1', softBg: 'bg-sky-50', softText: 'text-sky-800' },
        4: { hex: '#7c3aed', softBg: 'bg-violet-50', softText: 'text-violet-800' }
    };

    const DESTINATION_CATALOG = Array.isArray(PLANNER_BOOT.catalog) ? PLANNER_BOOT.catalog : [];
    const plannerDaysState = Array.isArray(PLANNER_BOOT.days) ? PLANNER_BOOT.days : [];
    const budgetItemsState = (PLANNER_BOOT.budget && Array.isArray(PLANNER_BOOT.budget.items))
        ? PLANNER_BOOT.budget.items
        : [];

    function sumCurrentStopTickets() {
        let sum = 0;
        plannerDaysState.forEach(function (d) {
            (d.schedule || []).forEach(function (row) {
                if (row.is_destination) {
                    sum += Math.max(0, Number(row.price || 0));
                }
            });
        });
        return sum;
    }

    const INITIAL_STOP_TICKETS_SUM = sumCurrentStopTickets();
    const ticketBudgetItem = budgetItemsState.find(function (item) {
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
    let uidSequence = 2000;
    let toastTimer = null;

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

    function notifyUser(message) {
        if (typeof window.showToast === 'function') {
            window.showToast('success', message);
            return;
        }
        const toastEl = document.getElementById('mobile-planner-toast');
        const textEl = document.getElementById('mobile-planner-toast-text');
        if (!toastEl || !textEl) {
            return;
        }
        textEl.textContent = message;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = setTimeout(function () {
            toastEl.classList.add('hidden');
            toastEl.classList.remove('flex');
        }, 2400);
    }

    function getDayPalette(dayNum) {
        return DAY_COLOR_MAP[dayNum] || DAY_COLOR_MAP[1];
    }

    function countAllDestinationStops() {
        let count = 0;
        plannerDaysState.forEach(function (d) {
            (d.schedule || []).forEach(function (r) {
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
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2)
            + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180)
            * Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    const LEG_COLORS = ['#059669', '#2563eb', '#d97706', '#dc2626', '#7c3aed', '#0891b2', '#db2777'];
    let osrmRouteCache = {};
    let osrmDayDistances = {};
    let osrmDayLegDistances = {};
    let isPickingOriginOnMap = false;

    function calculateCurrentTotalDistanceKm() {
        let totalKm = 0;
        let prevLat = PLANNER_ORIGIN.lat;
        let prevLng = PLANNER_ORIGIN.lng;

        plannerDaysState.forEach(function (d) {
            const dNum = Number(d.day || 1);
            let dayHaversineKm = 0;
            (d.schedule || []).forEach(function (row) {
                if (row.is_destination && row.vi_do != null && row.kinh_do != null) {
                    const curLat = Number(row.vi_do);
                    const curLng = Number(row.kinh_do);
                    const raw = calculateHaversineKmJs(prevLat, prevLng, curLat, curLng);
                    const leg = raw < 0.01 ? 0 : Math.max(0.8, Math.round(raw * 1.25 * 10) / 10);
                    dayHaversineKm += leg;
                    prevLat = curLat;
                    prevLng = curLng;
                }
            });

            if (typeof osrmDayDistances[dNum] === 'number' && osrmDayDistances[dNum] > 0) {
                totalKm += osrmDayDistances[dNum];
            } else {
                totalKm += dayHaversineKm;
            }
        });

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

    function recalculateAndRenderBudget() {
        const currentTicketsSum = sumCurrentStopTickets();
        const updatedTicketsBudget = Math.max(0, currentTicketsSum);
        const currentTotalKm = calculateCurrentTotalDistanceKm();
        const updatedTransportBudget = calculateDistanceTransportAmount(currentTotalKm);
        PLANNER_BOOT.total_distance_km = currentTotalKm;

        let updatedPerPaxTotal = 0;
        if (budgetItemsState.length > 0) {
            budgetItemsState.forEach(function (item) {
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

        const stopCountEl = document.getElementById('summary-stop-count');
        if (stopCountEl) {
            stopCountEl.textContent = String(countAllDestinationStops());
        }
    }

    function renderDayScheduleTable(dayNum) {
        const dayObj = plannerDaysState.find(function (d) {
            return Number(d.day) === Number(dayNum);
        });
        const tbody = document.getElementById('day-schedule-body-' + dayNum);
        if (!dayObj || !tbody) {
            return;
        }

        const palette = getDayPalette(dayNum);
        tbody.innerHTML = (dayObj.schedule || []).map(function (row) {
            const isDest = Boolean(row.is_destination);
            const timeClass = isDest ? (palette.softBg + ' ' + palette.softText) : 'bg-gray-100 text-gray-700';

            let extras = '';
            if (isDest) {
                const priceNum = Math.max(0, Number(row.price || 0));
                const priceClass = priceNum > 0
                    ? 'bg-amber-50 text-amber-800 border border-amber-200'
                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                const priceText = priceNum > 0 ? ('Vé: ' + formatVnd(priceNum)) : 'Miễn phí vé';
                const descHtml = row.short_desc
                    ? '<p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">' + escapeHtml(row.short_desc) + '</p>'
                    : '';
                const detailHtml = row.detail_url
                    ? '<a href="' + escapeHtml(row.detail_url) + '" class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-emerald-700 text-[11px] font-bold">Chi tiết &rarr;</a>'
                    : '';

                extras = descHtml +
                    '<div class="mt-2 flex flex-wrap items-center gap-1.5">' +
                        '<span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ' + priceClass + '">' + escapeHtml(priceText) + '</span>' +
                        detailHtml +
                        '<button type="button" onclick="focusStopOnMap(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">Định vị bản đồ</button>' +
                        '<button type="button" onclick="openDestinationModal(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-700 text-[11px] font-semibold">Đổi</button>' +
                        '<button type="button" onclick="removeDestinationRow(' + dayNum + ', \'' + escapeHtml(row.row_uid) + '\')" class="no-print px-2 py-0.5 rounded-full bg-white border border-gray-200 text-red-600 text-[11px] font-semibold">Xóa</button>' +
                    '</div>';
            }

            return '<tr data-row-uid="' + escapeHtml(row.row_uid) + '">' +
                '<td class="py-3 pl-4 pr-2 align-top whitespace-nowrap">' +
                    '<span class="inline-block font-mono font-bold text-xs px-2 py-0.5 rounded-md ' + timeClass + '">' + escapeHtml(row.time) + '</span>' +
                '</td>' +
                '<td class="py-3 pl-2 pr-4 align-top">' +
                    '<div class="font-semibold text-gray-900 leading-snug">' + escapeHtml(row.activity) + '</div>' +
                    extras +
                '</td>' +
            '</tr>';
        }).join('');
    }

    function initMobilePlannerMap() {
        const mapEl = document.getElementById('mobile-planner-map');
        if (!mapEl || typeof L === 'undefined') {
            return;
        }

        plannerMap = L.map('mobile-planner-map', { zoomControl: true }).setView([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng], 12);

        streetTileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(plannerMap);

        satelliteTileLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: '&copy; Esri'
        });

        plannerMap.on('click', function (evt) {
            if (!isPickingOriginOnMap) {
                return;
            }
            togglePickOriginOnMap(false);
            applyCustomOriginToPlanner(evt.latlng.lat, evt.latlng.lng, 'Vị trí bạn đã chọn trên bản đồ', true);
        });

        renderMapForFilter('all');
        setTimeout(function () {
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
        mapMarkerLayers.forEach(function (l) { plannerMap.removeLayer(l); });
        mapPolylineLayers.forEach(function (l) { plannerMap.removeLayer(l); });
        mapMarkerLayers = [];
        mapPolylineLayers = [];
        markersByRowUid = {};
    }

    function setMapDayFilter(filterVal) {
        activeMapFilter = filterVal === 'all' ? 'all' : Number(filterVal);
        document.querySelectorAll('.map-filter-btn').forEach(function (btn) {
            const isMatch = String(btn.getAttribute('data-map-filter')) === String(activeMapFilter);
            btn.className = isMatch
                ? 'map-filter-btn shrink-0 px-3 py-1 rounded-full text-xs font-bold bg-emerald-700 text-white shadow-sm'
                : 'map-filter-btn shrink-0 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700';
        });
        renderMapForFilter(activeMapFilter);
    }

    const osrmInFlightPromises = {};
    let osrmActiveRequests = 0;
    const osrmRequestQueue = [];

    function runWithOsrmQueue(taskFn) {
        return new Promise(function (resolve) {
            const exec = function () {
                osrmActiveRequests++;
                taskFn().then(function (res) {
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
        osrmInFlightPromises[coordQuery] = runWithOsrmQueue(async function () {
            const endpoints = [
                'https://router.project-osrm.org/route/v1/driving/' + coordQuery + '?overview=full&geometries=geojson',
                'https://routing.openstreetmap.de/routed-car/route/v1/driving/' + coordQuery + '?overview=full&geometries=geojson'
            ];
            for (let i = 0; i < endpoints.length; i++) {
                const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                const timer = controller ? setTimeout(function () { controller.abort(); }, 9000) : null;
                try {
                    const res = await fetch(endpoints[i], controller ? { signal: controller.signal } : undefined);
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
        const coordQuery = coords.map(function (c) {
            return Number(c[1]).toFixed(5) + ',' + Number(c[0]).toFixed(5);
        }).join(';');
        const route = await fetchOsrmRoute(coordQuery);
        if (!route || token !== mapRenderToken) {
            return;
        }
        const geoCoords = route.geometry.coordinates.map(function (pt) { return [pt[1], pt[0]]; });
        if (fallbackLine && plannerMap.hasLayer(fallbackLine)) {
            plannerMap.removeLayer(fallbackLine);
        }
        const osrmLine = L.polyline(geoCoords, {
            color: colorHex,
            weight: 3.8,
            opacity: 0.9
        }).addTo(plannerMap);
        mapPolylineLayers.push(osrmLine);

        if (dayNum && Number(route.distance || 0) > 0) {
            const distKm = Math.round((Number(route.distance) / 1000) * 10) / 10;
            if (typeof legIndex === 'number') {
                if (!osrmDayLegDistances[dayNum]) {
                    osrmDayLegDistances[dayNum] = {};
                }
                osrmDayLegDistances[dayNum][legIndex] = distKm;
                let sumLegs = 0;
                Object.keys(osrmDayLegDistances[dayNum]).forEach(function (k) {
                    sumLegs += Number(osrmDayLegDistances[dayNum][k] || 0);
                });
                osrmDayDistances[dayNum] = Math.round(sumLegs * 10) / 10;
            } else {
                osrmDayDistances[dayNum] = distKm;
                if (Array.isArray(route.legs) && route.legs.length > 0) {
                    if (!osrmDayLegDistances[dayNum]) {
                        osrmDayLegDistances[dayNum] = {};
                    }
                    route.legs.forEach(function (leg, lIdx) {
                        osrmDayLegDistances[dayNum][lIdx] = Math.round((Number(leg.distance || 0) / 1000) * 10) / 10;
                    });
                }
            }
            recalculateAndRenderBudget();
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
        const originIcon = L.divIcon({
            className: 'mobile-origin-pin',
            html: '<div style="background:#111827;color:#ffffff;width:30px;height:30px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:9px;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(0,0,0,0.35);">XP</div>',
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        const originMarker = L.marker([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng], { icon: originIcon, draggable: true })
            .addTo(plannerMap)
            .bindPopup('<b>' + escapeHtml(PLANNER_ORIGIN.name) + '</b><br>(' + PLANNER_ORIGIN.lat.toFixed(4) + ', ' + PLANNER_ORIGIN.lng.toFixed(4) + ')<br><small>Kéo ghim XP để đổi vị trí xuất phát</small>');
        originMarker.on('dragend', function (evt) {
            const latlng = evt.target.getLatLng();
            applyCustomOriginToPlanner(latlng.lat, latlng.lng, 'Vị trí xuất phát đã chọn', true);
        });
        mapMarkerLayers.push(originMarker);

        const targetDays = filterVal === 'all'
            ? plannerDaysState
            : plannerDaysState.filter(function (d) { return Number(d.day) === Number(filterVal); });

        let visibleCount = 0;
        let previousChainEnd = [PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng];

        if (filterVal !== 'all') {
            for (let p = 0; p < plannerDaysState.length; p++) {
                const candidateDay = plannerDaysState[p];
                if (Number(candidateDay.day) < Number(filterVal)) {
                    const prevStops = (candidateDay.schedule || []).filter(function (r) { return Boolean(r.is_destination); });
                    if (prevStops.length > 0) {
                        const lastPrev = prevStops[prevStops.length - 1];
                        if (lastPrev.vi_do && lastPrev.kinh_do) {
                            previousChainEnd = [Number(lastPrev.vi_do), Number(lastPrev.kinh_do)];
                        }
                    }
                }
            }
        }

        targetDays.forEach(function (dayObj) {
            const dNum = Number(dayObj.day || 1);
            const palette = getDayPalette(dNum);
            const stops = (dayObj.schedule || []).filter(function (r) { return Boolean(r.is_destination); });
            const dayCoords = [previousChainEnd];

            stops.forEach(function (stop, idx) {
                visibleCount++;
                const lat = Number(stop.vi_do) || PLANNER_ORIGIN.lat;
                const lng = Number(stop.kinh_do) || PLANNER_ORIGIN.lng;
                const pos = [lat, lng];
                dayCoords.push(pos);
                boundsPoints.push(pos);

                const badge = filterVal === 'all' ? ('N' + dNum + '.' + (idx + 1)) : String(idx + 1);
                const stopIcon = L.divIcon({
                    className: 'mobile-stop-pin',
                    html: '<div style="background:' + palette.hex + ';color:#ffffff;min-width:28px;height:28px;padding:0 5px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:10px;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(0,0,0,0.28);">' + badge + '</div>',
                    iconSize: [30, 28],
                    iconAnchor: [15, 14]
                });

                const marker = L.marker(pos, { icon: stopIcon })
                    .addTo(plannerMap)
                    .bindPopup('<b>Ngày ' + dNum + ' • ' + escapeHtml(stop.time) + '</b><br>' + escapeHtml(stop.name || stop.activity));
                mapMarkerLayers.push(marker);
                markersByRowUid[stop.row_uid] = marker;
            });

            if (stops.length > 0) {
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
                        weight: 3.2,
                        dashArray: '6, 5',
                        opacity: 0.85
                    }).addTo(plannerMap);
                    mapPolylineLayers.push(dashedLeg);
                    upgradeDayPolylineWithOsrm(legCoords, legColor, dashedLeg, token, dNum, legIdx);
                }
            }
        });

        const labelEl = document.getElementById('map-visible-stops-label');
        if (labelEl) {
            labelEl.textContent = visibleCount + ' điểm tham quan';
        }

        if (boundsPoints.length === 0) {
            boundsPoints.push([PLANNER_ORIGIN.lat, PLANNER_ORIGIN.lng]);
        }

        plannerMap.invalidateSize();
        activeMapBounds = L.latLngBounds(boundsPoints);
        plannerMap.fitBounds(activeMapBounds, { padding: [32, 32], maxZoom: 14 });
    }

    function fitActiveMapBounds() {
        if (plannerMap && activeMapBounds) {
            plannerMap.invalidateSize();
            plannerMap.fitBounds(activeMapBounds, { padding: [32, 32], maxZoom: 14 });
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
        const nextVal = (btnEl && btnEl.getAttribute('data-next-variant')) ? btnEl.getAttribute('data-next-variant') : '1';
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
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        setMapDayFilter(dayNum);
    }

    function focusStopOnMap(dayNum, rowUid) {
        if (activeMapFilter !== 'all' && Number(activeMapFilter) !== Number(dayNum)) {
            setMapDayFilter(dayNum);
        }
        const marker = markersByRowUid[rowUid];
        const mapEl = document.getElementById('mobile-planner-map');
        if (mapEl) {
            mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        if (plannerMap && marker) {
            plannerMap.setView(marker.getLatLng(), 15, { animate: true });
            marker.openPopup();
        }
    }

    function removeDestinationRow(dayNum, rowUid) {
        const dayObj = plannerDaysState.find(function (d) { return Number(d.day) === Number(dayNum); });
        if (!dayObj || !Array.isArray(dayObj.schedule)) {
            return;
        }
        dayObj.schedule = dayObj.schedule.filter(function (r) { return String(r.row_uid) !== String(rowUid); });
        renderDayScheduleTable(dayNum);
        recalculateAndRenderBudget();
        renderMapForFilter(activeMapFilter);
        notifyUser('Đã xóa điểm tham quan và cập nhật dự trù kinh phí.');
    }

    function openDestinationModal(dayNum, swapRowUid) {
        modalState.dayNum = Number(dayNum || 1);
        modalState.swapRowUid = swapRowUid || null;

        const modal = document.getElementById('destination-picker-modal');
        const titleEl = document.getElementById('dest-modal-title');
        const timeWrap = document.getElementById('dest-modal-time-wrap');
        const searchInput = document.getElementById('dest-modal-search');

        if (titleEl) {
            titleEl.textContent = modalState.swapRowUid
                ? ('Đổi điểm tham quan – Ngày ' + modalState.dayNum)
                : ('Thêm điểm tham quan – Ngày ' + modalState.dayNum);
        }
        if (timeWrap) {
            if (modalState.swapRowUid) {
                timeWrap.classList.add('hidden');
            } else {
                timeWrap.classList.remove('hidden');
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

    function renderDestinationModalList() {
        const listEl = document.getElementById('dest-modal-list');
        const searchInput = document.getElementById('dest-modal-search');
        if (!listEl) {
            return;
        }
        const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const filtered = DESTINATION_CATALOG.filter(function (item) {
            if (!keyword) {
                return true;
            }
            const text = ((item.name || '') + ' ' + (item.vi_tri || '') + ' ' + (item.short_desc || '')).toLowerCase();
            return text.indexOf(keyword) !== -1;
        });

        if (filtered.length === 0) {
            listEl.innerHTML = '<div class="py-6 text-center text-xs text-gray-500">Không tìm thấy địa điểm phù hợp.</div>';
            return;
        }

        const btnLabel = modalState.swapRowUid ? 'Đổi' : '+ Thêm';

        listEl.innerHTML = filtered.map(function (dest) {
            const origIndex = DESTINATION_CATALOG.indexOf(dest);
            const priceNum = Math.max(0, Number(dest.price || 0));
            const priceLabel = priceNum > 0 ? ('Vé: ' + formatVnd(priceNum)) : 'Miễn phí vé';

            return '<div class="p-2.5 rounded-xl border border-gray-200 bg-white flex items-center justify-between gap-2.5">' +
                '<div class="flex items-center gap-2.5 min-w-0">' +
                    '<img src="' + escapeHtml(dest.image) + '" alt="' + escapeHtml(dest.name) + '" class="w-12 h-12 rounded-lg object-cover shrink-0 bg-gray-100">' +
                    '<div class="min-w-0">' +
                        '<div class="font-bold text-gray-900 text-xs truncate">' + escapeHtml(dest.name) + '</div>' +
                        '<div class="text-[11px] text-gray-500 truncate">' + escapeHtml(dest.vi_tri || 'Vĩnh Long') + ' • ' + escapeHtml(priceLabel) + '</div>' +
                    '</div>' +
                '</div>' +
                '<button type="button" onclick="selectDestinationFromModal(' + origIndex + ')" class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-bold shrink-0">' +
                    escapeHtml(btnLabel) +
                '</button>' +
            '</div>';
        }).join('');
    }

    function selectDestinationFromModal(catalogIndex) {
        const dest = DESTINATION_CATALOG[catalogIndex];
        const dayObj = plannerDaysState.find(function (d) { return Number(d.day) === Number(modalState.dayNum); });
        if (!dest || !dayObj) {
            return;
        }

        if (modalState.swapRowUid) {
            const row = (dayObj.schedule || []).find(function (r) { return String(r.row_uid) === String(modalState.swapRowUid); });
            if (row) {
                row.activity = 'Tham quan ' + dest.name;
                row.is_destination = true;
                row.destination_id = dest.id || null;
                row.slug = dest.slug || null;
                row.detail_url = dest.detail_url || null;
                row.name = dest.name;
                row.short_desc = dest.short_desc || '';
                row.image = dest.image || '';
                row.price = Math.max(0, Number(dest.price || 0));
                row.vi_do = Number(dest.vi_do) || PLANNER_ORIGIN.lat;
                row.kinh_do = Number(dest.kinh_do) || PLANNER_ORIGIN.lng;
                row.vi_tri = dest.vi_tri || 'Vĩnh Long';
            }
            notifyUser('Đã đổi sang điểm "' + dest.name + '".');
        } else {
            const timeInput = document.getElementById('dest-modal-time');
            const chosenTime = (timeInput && timeInput.value) ? timeInput.value : '10:15';
            uidSequence += 1;
            if (!Array.isArray(dayObj.schedule)) {
                dayObj.schedule = [];
            }
            dayObj.schedule.push({
                row_uid: 'd' + modalState.dayNum + '-mcustom-' + uidSequence,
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
            });
            dayObj.schedule.sort(function (a, b) {
                return String(a.time || '').localeCompare(String(b.time || ''));
            });
            notifyUser('Đã thêm "' + dest.name + '" vào Ngày ' + modalState.dayNum + '.');
        }

        closeDestinationModal();
        renderDayScheduleTable(modalState.dayNum);
        recalculateAndRenderBudget();
        renderMapForFilter(activeMapFilter);
    }

    function buildCurrentPlannerPayload() {
        const totalKm = calculateCurrentTotalDistanceKm();
        let perPaxTotal = 0;
        budgetItemsState.forEach(function (item) {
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
                    note: (PLANNER_BOOT.budget && PLANNER_BOOT.budget.note) || '',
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
            notifyUser('Đang chuyển đến trang đăng nhập (lịch trình của bạn sẽ được tự động giữ lại)...');
            setTimeout(function () {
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
        .then(function (res) {
            if (res.status === 401) {
                stashPendingItineraryAndRedirectToLogin(payload);
                throw new Error('Unauthorized');
            }
            return res.json().then(function (data) {
                if (!res.ok) {
                    throw new Error(data.message || 'Không thể lưu lịch trình.');
                }
                return data;
            });
        })
        .then(function (data) {
            if (data && data.share_token) {
                PLANNER_BOOT.loaded_share_token = data.share_token;
            }
            notifyUser(data.message || 'Đã lưu lịch trình thành công!');
        })
        .catch(function (err) {
            if (err && err.message !== 'Unauthorized') {
                notifyUser(err.message || 'Có lỗi xảy ra khi lưu lịch trình.');
            }
        })
        .finally(function () {
            if (btnEl) {
                btnEl.disabled = false;
            }
        });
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

        const latInput = document.getElementById('planner-origin-lat');
        const lngInput = document.getElementById('planner-origin-lng');
        const nameInput = document.getElementById('planner-origin-name');
        if (latInput) latInput.value = cleanLat.toFixed(7);
        if (lngInput) lngInput.value = cleanLng.toFixed(7);
        if (nameInput) nameInput.value = originLabel;

        recalculateAndRenderBudget();
        renderMapForFilter(activeMapFilter);
        fitActiveMapBounds();

        if (showToastMessage) {
            notifyUser('Đã cập nhật điểm xuất phát theo vị trí hiện tại (' + cleanLat.toFixed(4) + ', ' + cleanLng.toFixed(4) + ').');
        }
    }

    function useCurrentLocationAsOrigin(manualTrigger) {
        if (!navigator.geolocation) {
            if (manualTrigger) {
                notifyUser('Trình duyệt không hỗ trợ định vị GPS.');
            }
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                const accuracyMeters = Math.round(Number(pos.coords.accuracy || 0));
                if (!manualTrigger && accuracyMeters > 1500) {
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
                        notifyUser('Đã lấy vị trí trình duyệt (sai số ~' + (accuracyMeters / 1000).toFixed(1) + ' km). Kéo ghim "XP" trên bản đồ về đúng vị trí của bạn.');
                    } else {
                        notifyUser('Đã cập nhật điểm xuất phát theo vị trí hiện tại (sai số ~' + accuracyMeters + ' m).');
                    }
                }
            },
            function () {
                if (manualTrigger) {
                    notifyUser('Không thể lấy vị trí hiện tại. Bạn có thể kéo ghim "XP" trên bản đồ.');
                }
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
    }

    function toggleMobileToolsMenu(forceState) {
        const dropdown = document.getElementById('mobile-tools-dropdown');
        if (!dropdown) {
            return;
        }
        const shouldShow = typeof forceState === 'boolean' ? forceState : dropdown.classList.contains('hidden');
        dropdown.classList.toggle('hidden', !shouldShow);
    }

    function togglePickOriginOnMap(forceState) {
        isPickingOriginOnMap = typeof forceState === 'boolean' ? forceState : !isPickingOriginOnMap;
        const txt = document.getElementById('mobile-pick-origin-text');
        if (txt) {
            txt.textContent = isPickingOriginOnMap ? 'Đang chọn... (chạm bản đồ)' : 'Chọn trên bản đồ';
        }
        if (isPickingOriginOnMap) {
            notifyUser('Hãy chạm vào vị trí bất kỳ trên bản đồ để đặt làm điểm xuất phát.');
        }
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

    function smartSortCurrentItinerary() {
        let curLat = PLANNER_ORIGIN.lat;
        let curLng = PLANNER_ORIGIN.lng;
        let sortedStopsTotal = 0;

        plannerDaysState.forEach(function (dayObj, dayIdx) {
            const schedule = Array.isArray(dayObj.schedule) ? dayObj.schedule : [];
            const destRows = schedule.filter(function (r) { return Boolean(r.is_destination); });
            const nonDestRows = schedule.filter(function (r) { return !r.is_destination; });

            if (destRows.length >= 2) {
                const isFinalDay = dayIdx === plannerDaysState.length - 1;
                const floatingMarkets = [];
                const closingMarkets = [];
                const middle = [];

                destRows.forEach(function (st) {
                    const nameLower = String(st.name || st.activity || '').toLowerCase();
                    if (nameLower.includes('chợ nổi') || nameLower.includes('cho noi')) {
                        floatingMarkets.push(st);
                    } else if (isFinalDay && (nameLower.startsWith('chợ ') || nameLower.startsWith('cho '))) {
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
                        const d = calculateHaversineKmJs(walkLat, walkLng, Number(cand.vi_do) || walkLat, Number(cand.kinh_do) || walkLng);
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
                const sortedTimes = destRows
                    .map(function (r) { return String(r.time || '08:30'); })
                    .sort(function (a, b) { return a.localeCompare(b); });

                for (let t = 1; t < sortedTimes.length; t++) {
                    if (sortedTimes[t] <= sortedTimes[t - 1]) {
                        sortedTimes[t] = addMinutesToHm(sortedTimes[t - 1], 75);
                    }
                }

                orderedDests.forEach(function (st, idx) {
                    st.time = sortedTimes[idx] || addMinutesToHm(sortedTimes[idx - 1] || '08:30', 75);
                });

                dayObj.schedule = nonDestRows.concat(orderedDests).sort(function (a, b) {
                    return String(a.time || '').localeCompare(String(b.time || ''));
                });
                sortedStopsTotal += orderedDests.length;
            }

            const finalDests = (dayObj.schedule || []).filter(function (r) { return Boolean(r.is_destination); });
            if (finalDests.length > 0) {
                const lastStop = finalDests[finalDests.length - 1];
                curLat = Number(lastStop.vi_do) || curLat;
                curLng = Number(lastStop.kinh_do) || curLng;
            }
            renderDayScheduleTable(dayObj.day);
        });

        osrmDayDistances = {};
        osrmDayLegDistances = {};
        recalculateAndRenderBudget();
        renderMapForFilter(activeMapFilter);
        fitActiveMapBounds();

        notifyUser(sortedStopsTotal > 0
            ? 'Đã sắp xếp thông minh lại ' + sortedStopsTotal + ' điểm đến theo tuyến đường thuận tiện nhất!'
            : 'Lịch trình hiện tại đã tối ưu.');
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
        notifyUser(PLANNER_BOOT.loaded_share_token
            ? 'Đã sao chép liên kết chia sẻ lịch trình đã lưu!'
            : 'Đã sao chép liên kết lịch trình!');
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
        }

        plannerDaysState.forEach(function (d) {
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
        .then(function (res) {
            return res.ok ? res.json() : null;
        })
        .then(function (data) {
            if (!data) return;
            if (data.share_token) {
                PLANNER_BOOT.loaded_share_token = data.share_token;
            }
            notifyUser('Đã khôi phục và tự động lưu lịch trình bạn vừa thiết kế trước khi đăng nhập!');
        })
        .catch(function () {});

        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const restoredPending = restorePendingItineraryIfAny();
        initMobilePlannerMap();

        if (!restoredPending && !PLANNER_BOOT.has_custom_origin && !PLANNER_BOOT.loaded_saved_id) {
            useCurrentLocationAsOrigin(false);
        }

        const modal = document.getElementById('destination-picker-modal');
        if (modal) {
            modal.addEventListener('click', function (evt) {
                if (evt.target === modal) {
                    closeDestinationModal();
                }
            });
        }
    });
</script>
@endsection
