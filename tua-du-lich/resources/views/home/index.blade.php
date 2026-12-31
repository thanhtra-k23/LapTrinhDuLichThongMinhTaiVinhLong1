@extends('layouts.app')

@section('content')
    <!-- Hero Section with Background Image -->
    <div class="relative bg-gray-900 min-h-[560px] pb-28 pt-16 flex items-center justify-center">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ $tuaDuLich->first() ? (is_array($tuaDuLich->first()->hinh_anh) ? $tuaDuLich->first()->hinh_anh[0] ?? '' : '') : 'https://images.unsplash.com/photo-1616782298715-db14e7a83dcc' }}"
                alt="Vĩnh Long" class="w-full h-full object-cover opacity-55">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/55 to-gray-900/30"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <span
                class="inline-flex items-center gap-1.5 py-1.5 px-4 rounded-full bg-green-500/20 text-green-300 border border-green-400/30 text-sm font-semibold mb-4 backdrop-blur-sm">
                <i class="fas fa-route"></i> Lập lịch trình du lịch Vĩnh Long thông minh
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-5 leading-tight">
                Lập lịch trình khám phá <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-300">Vĩnh Long thông minh</span>
            </h1>
            <p class="text-base sm:text-lg md:text-xl text-gray-200 max-w-3xl mx-auto leading-relaxed">
                Gợi ý lộ trình tự túc chia cụm khu vực hợp lý từ Cù lao An Bình, Làng gạch gốm Mang Thít đến Trung tâm Vĩnh Long — nhịp đi thoáng, bản đồ trực quan và bảng dự trù kinh phí thực tế.
            </p>
        </div>
    </div>

    <!-- Flagship Smart Planner Card (Overlapping Hero) -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 -mt-28 mb-10">
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 border border-gray-100">
            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-100 pb-4 gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="bg-green-100 text-green-700 p-3 rounded-xl shrink-0">
                        <i class="fas fa-map-marked-alt text-xl"></i>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Lập lịch trình khám phá Vĩnh Long thông minh</h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Tự túc &bull; Tối ưu cụm điểm đến
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-0.5">Chọn ngày đi, thời lượng, phương tiện và sở thích để nhận ngay lịch trình chi tiết từng khung giờ</p>
                    </div>
                </div>
                <a href="#ket-qua-tim-kiem"
                    class="text-xs sm:text-sm font-semibold text-green-700 hover:text-green-800 bg-green-50 hover:bg-green-100 px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shrink-0">
                    <i class="fas fa-bus-alt text-xs"></i>
                    <span>Xem {{ $soTua }} Tour trọn gói có sẵn</span>
                </a>
            </div>

            <form id="home-smart-planner-form" action="{{ route('planner') }}" method="GET">
                <input type="hidden" name="origin_lat" id="home-origin-lat" value="">
                <input type="hidden" name="origin_lng" id="home-origin-lng" value="">
                <input type="hidden" name="origin_name" id="home-origin-name" value="">
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(function (pos) {
                                var latEl = document.getElementById('home-origin-lat');
                                var lngEl = document.getElementById('home-origin-lng');
                                var nameEl = document.getElementById('home-origin-name');
                                if (latEl) latEl.value = pos.coords.latitude.toFixed(7);
                                if (lngEl) lngEl.value = pos.coords.longitude.toFixed(7);
                                if (nameEl) nameEl.value = 'Vị trí hiện tại của bạn';
                            }, function () {}, { enableHighAccuracy: true, timeout: 5000, maximumAge: 300000 });
                        }
                    });
                </script>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 mb-5">
                    <!-- Start Date -->
                    <div class="lg:col-span-1">
                        <label for="planner-start-date" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="far fa-calendar-alt text-green-700 mr-1"></i> Ngày khởi hành
                        </label>
                        <input type="date" id="planner-start-date" name="start_date"
                            min="{{ now()->toDateString() }}"
                            value="{{ now()->addDays(3)->toDateString() }}"
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                    </div>

                    <!-- Days -->
                    <div class="lg:col-span-1">
                        <label for="planner-days" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="far fa-clock text-green-700 mr-1"></i> Thời lượng
                        </label>
                        <select id="planner-days" name="days"
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                            <option value="1">1 ngày</option>
                            <option value="2">2 ngày 1 đêm</option>
                            <option value="3" selected>3 ngày 2 đêm</option>
                            <option value="4">4 ngày 3 đêm</option>
                        </select>
                    </div>

                    <!-- Pax (Manual numeric input) -->
                    <div class="lg:col-span-1">
                        <label for="planner-pax" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="fas fa-user-friends text-green-700 mr-1"></i> Số lượng người
                        </label>
                        <input type="number" id="planner-pax" name="pax" min="1" max="50" value="2" step="1"
                            placeholder="Số người..."
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                    </div>

                    <!-- Vehicle -->
                    <div class="lg:col-span-1">
                        <label for="planner-vehicle" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="fas fa-motorcycle text-green-700 mr-1"></i> Phương tiện
                        </label>
                        <select id="planner-vehicle" name="vehicle"
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                            <option value="xe_may" selected>Xe máy</option>
                            <option value="o_to">Ô tô</option>
                        </select>
                    </div>

                    <!-- Style -->
                    <div class="lg:col-span-1">
                        <label for="planner-style" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="fas fa-compass text-green-700 mr-1"></i> Phong cách
                        </label>
                        <select id="planner-style" name="style"
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                            <option value="miet_vuon_lang_gom" selected>Miệt vườn – Làng gốm – Check-in</option>
                            <option value="bien_duyen_hai">Biển – Điện gió – Duyên hải</option>
                            <option value="van_hoa_tam_linh">Văn hóa – Tâm linh – Di tích</option>
                            <option value="kham_pha_da_dang">Khám phá đa dạng toàn vùng</option>
                            <option value="thu_gian">Nghỉ dưỡng thư giãn nhẹ nhàng</option>
                        </select>
                    </div>

                    <!-- Budget -->
                    <div class="lg:col-span-1">
                        <label for="planner-budget" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            <i class="fas fa-wallet text-green-700 mr-1"></i> Ngân sách
                        </label>
                        <select id="planner-budget" name="budget"
                            class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-3 py-2.5 text-sm border">
                            <option value="Tiết kiệm">Tiết kiệm</option>
                            <option value="Tiêu chuẩn" selected>Tiêu chuẩn</option>
                            <option value="Thoải mái">Thoải mái</option>
                        </select>
                    </div>
                </div>

                <!-- Natural Wish / Prompt Input + Quick-fill Suggestion Chips -->
                <div class="mb-5">
                    <label for="planner-prompt" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                        <i class="fas fa-comment-dots text-green-700 mr-1"></i> Mong muốn riêng cho chuyến đi (tùy chọn)
                    </label>
                    <input type="text" id="planner-prompt" name="prompt"
                        placeholder="Nhập mong muốn của bạn (VD: đi 3 ngày 2 đêm ưu tiên miệt vườn cù lao An Bình, chụp ảnh lò gạch Mang Thít, lịch thoáng...)"
                        class="w-full rounded-xl border-gray-300 shadow-xs focus:border-green-600 focus:ring-green-600 bg-gray-50 px-4 py-3 text-sm border">

                    <div class="flex flex-wrap items-center gap-2 mt-2.5">
                        <span class="text-xs font-medium text-gray-500 mr-1">Gợi ý nhanh:</span>
                        <button type="button"
                            data-chip-days="3"
                            data-chip-style="miet_vuon_lang_gom"
                            data-chip-prompt="Đi 3 ngày 2 đêm ưu tiên miệt vườn cù lao An Bình, chụp ảnh lò gạch cổ Mang Thít và khám phá trung tâm Vĩnh Long, lịch thoáng"
                            class="planner-quick-chip text-xs font-medium px-3 py-1.5 rounded-full border border-green-200 bg-green-50/70 text-green-800 hover:bg-green-100 hover:border-green-300 transition cursor-pointer">
                            3N2Đ Cù lao An Bình – Làng gốm Mang Thít
                        </button>
                        <button type="button"
                            data-chip-days="2"
                            data-chip-style="bien_duyen_hai"
                            data-chip-prompt="Đi biển 2 ngày 1 đêm tắm biển Ba Động, check-in điện gió và thưởng thức hải sản"
                            class="planner-quick-chip text-xs font-medium px-3 py-1.5 rounded-full border border-gray-200 bg-gray-50 text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-green-200 transition cursor-pointer">
                            2N1Đ Đi biển Ba Động &amp; Điện gió Đông Hải
                        </button>
                        <button type="button"
                            data-chip-days="2"
                            data-chip-style="thu_gian"
                            data-chip-prompt="Đi 2 ngày 1 đêm trải nghiệm miệt vườn sông nước, ăn đặc sản miền Tây và nghỉ homestay thư giãn nhẹ nhàng"
                            class="planner-quick-chip text-xs font-medium px-3 py-1.5 rounded-full border border-gray-200 bg-gray-50 text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-green-200 transition cursor-pointer">
                            2N1Đ Miệt vườn &amp; Homestay thư giãn
                        </button>
                        <button type="button"
                            data-chip-days="1"
                            data-chip-style="miet_vuon_lang_gom"
                            data-chip-prompt="Đi 1 ngày khám phá góc đẹp Vĩnh Long, check-in làng gốm đỏ Mang Thít và mua đặc sản chợ Vĩnh Long"
                            class="planner-quick-chip text-xs font-medium px-3 py-1.5 rounded-full border border-gray-200 bg-gray-50 text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-green-200 transition cursor-pointer">
                            1 Ngày khám phá góc đẹp Vĩnh Long
                        </button>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="flex flex-col sm:flex-row justify-between items-center bg-emerald-50/60 border border-emerald-100 p-4 rounded-xl gap-3">
                    <div class="text-sm text-gray-700 flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-600 shrink-0"></i>
                        <span>Kết nối <strong class="text-gray-900">{{ $soDiemDen }}</strong> điểm đến Vĩnh Long chuẩn tọa độ GPS &bull; Tùy chỉnh thêm/bớt địa điểm linh hoạt</span>
                    </div>
                    <button type="submit" data-loading-text="Đang lên lịch trình..."
                        class="bg-green-700 hover:bg-green-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-md transition-colors w-full sm:w-auto flex items-center justify-center gap-2 cursor-pointer shrink-0">
                        <i class="fas fa-magic"></i>
                        <span>Lên lịch trình ngay</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Smart Planner Value Highlights -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-green-100 text-green-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-layer-group text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-1">Chia cụm khu vực hợp lý: Cù lao An Bình – Mang Thít – Trung tâm</h3>
                    <p class="text-xs text-gray-600 leading-relaxed">Gom các điểm gần nhau theo từng ngày để qua phà, đi vườn trái cây và ghé làng gốm thuận đường nhất.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-sun text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-1">Nhịp sinh hoạt tự nhiên &amp; Điểm nhấn từng ngày</h3>
                    <p class="text-xs text-gray-600 leading-relaxed">Sắp xếp hợp lý giờ ăn sáng, tham quan, nghỉ trưa, ngắm hoàng hôn sông nước và khám phá Vĩnh Long về đêm.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-map-location-dot text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 mb-1">Bản đồ trực quan &amp; Dự trù kinh phí tự túc ~1,45tr/người</h3>
                    <p class="text-xs text-gray-600 leading-relaxed">Hiển thị lộ trình trực quan trên bản đồ kèm bảng dự trù 5 khoản chi thực tế (xăng xe, lưu trú, ăn uống, vé, cà phê).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Section: Packaged Tours & Tour Search Filter -->
    <div id="ket-qua-tim-kiem" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4">
            <div>
                <span class="text-green-700 font-semibold text-xs tracking-wider uppercase mb-1 block">Lựa chọn trọn gói tiện lợi</span>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    {{ ! empty($hasSearch) ? 'Kết quả tìm kiếm tour phù hợp' : 'Tour trọn gói có sẵn (Xe đưa đón & Hướng dẫn viên)' }}
                </h2>
                <p class="text-gray-500 mt-1 text-sm sm:text-base">
                    @if(! empty($hasSearch))
                        Hiển thị {{ $tuaDuLich->count() }} tour phù hợp{{ ! empty($searchPax) ? ' cho nhóm '.$searchPax.' người' : '' }}
                    @else
                        Dành cho du khách muốn đặt dịch vụ trọn gói có sẵn lịch khởi hành, xe đưa đón và hướng dẫn viên bản địa
                    @endif
                </p>
            </div>
            <a href="{{ route('tours') }}"
                class="text-green-700 hover:text-green-800 font-medium text-sm flex items-center gap-1 shrink-0">
                Xem tất cả {{ $soTua }} tour <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Compact Inline Tour Filter Form (preserves homepage tour filtering) -->
        <form action="{{ route('home') }}#ket-qua-tim-kiem" method="GET"
            class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 mb-8 shadow-xs">
            <input type="hidden" name="tour_search" value="1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end">
                <div>
                    <label for="search-start-date" class="block text-xs font-semibold text-gray-600 mb-1">
                        Ngày khởi hành tour
                    </label>
                    <input type="date" id="search-start-date" name="start_date"
                        min="{{ now()->toDateString() }}"
                        value="{{ $searchStartDate ?? now()->addDays(3)->toDateString() }}"
                        class="w-full rounded-xl border-gray-300 bg-gray-50 px-3 py-2 text-sm border focus:border-green-600 focus:ring-green-600">
                </div>
                <div>
                    <label for="search-days" class="block text-xs font-semibold text-gray-600 mb-1">
                        Thời lượng tour
                    </label>
                    <select id="search-days" name="days"
                        class="w-full rounded-xl border-gray-300 bg-gray-50 px-3 py-2 text-sm border focus:border-green-600 focus:ring-green-600">
                        <option value="" @selected(empty($searchDays))>Tất cả thời lượng</option>
                        <option value="1" @selected((int) ($searchDays ?? 0) === 1)>1 ngày</option>
                        <option value="2" @selected((int) ($searchDays ?? 0) === 2)>2 ngày 1 đêm</option>
                        <option value="3" @selected((int) ($searchDays ?? 0) === 3)>3 ngày 2 đêm</option>
                    </select>
                </div>
                <div>
                    <label for="search-pax" class="block text-xs font-semibold text-gray-600 mb-1">
                        Số lượng người
                    </label>
                    <input type="number" id="search-pax" name="pax" min="1" step="1"
                        value="{{ $searchPax ?? 2 }}" placeholder="Số người..."
                        class="w-full rounded-xl border-gray-300 bg-gray-50 px-3 py-2 text-sm border focus:border-green-600 focus:ring-green-600">
                </div>
                <div>
                    <label for="search-budget" class="block text-xs font-semibold text-gray-600 mb-1">
                        Mức ngân sách
                    </label>
                    <select id="search-budget" name="budget"
                        class="w-full rounded-xl border-gray-300 bg-gray-50 px-3 py-2 text-sm border focus:border-green-600 focus:ring-green-600">
                        <option value="" @selected(empty($searchBudget))>Tất cả mức ngân sách</option>
                        <option value="Tiết kiệm" @selected(($searchBudget ?? '') === 'Tiết kiệm')>Tiết kiệm</option>
                        <option value="Tiêu chuẩn" @selected(($searchBudget ?? '') === 'Tiêu chuẩn')>Tiêu chuẩn</option>
                        <option value="Cao cấp" @selected(($searchBudget ?? '') === 'Cao cấp')>Cao cấp</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    @if(! empty($hasSearch))
                        <a href="{{ route('home') }}#ket-qua-tim-kiem"
                            class="px-3.5 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-medium text-sm transition shrink-0">
                            Xóa lọc
                        </a>
                    @endif
                    <button type="submit" data-loading-text="Đang tìm kiếm..."
                        class="bg-gray-900 hover:bg-green-700 text-white font-semibold py-2 px-5 rounded-xl shadow-xs transition-colors w-full flex items-center justify-center gap-2 text-sm cursor-pointer">
                        <i class="fas fa-search text-xs"></i>
                        <span>Tìm kiếm</span>
                    </button>
                </div>
            </div>
        </form>

        @if(! empty($hasSearch) && $tuaDuLich->isNotEmpty() && isset($hasExactDurationMatch) && ! $hasExactDurationMatch && $searchDays)
            @php
                $requestedDurationText = $searchDays > 1 ? $searchDays.' ngày '.($searchDays - 1).' đêm' : '1 ngày';
                $closestTour = $tuaDuLich->first();
                $closestDurationText = $closestTour
                    ? ((int) $closestTour->so_ngay > 1
                        ? $closestTour->so_ngay.' ngày '.max(0, (int) $closestTour->so_dem).' đêm'
                        : '1 ngày')
                    : '';
            @endphp
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3 text-sm text-amber-950">
                <i class="fas fa-info-circle text-amber-600 mt-0.5 shrink-0"></i>
                <div>
                    <p class="font-bold text-amber-900">
                        Hiện chưa có tour trọn gói {{ $requestedDurationText }}{{ $closestDurationText !== '' ? ', gợi ý bạn tour '.$closestDurationText.' gần nhất.' : '.' }}
                    </p>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Bạn có thể chọn tour gợi ý bên dưới để đặt vé ghép đoàn hoặc Bao tour (Xe riêng) và tùy biến điểm đến.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($tuaDuLich as $tour)
                <div class="group relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm flex flex-col transform transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(0,100,255,0.25)] z-0 hover:z-10">
                    <!-- Image Area -->
                    <a href="{{ route('tour', $tour->duong_dan) }}" class="block relative h-[230px] w-full overflow-hidden">
                        <div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-700 ease-out" style="background-image: url('{{ is_array($tour->hinh_anh) ? $tour->hinh_anh[0] ?? '' : '' }}')">
                        </div>
                        
                        <!-- Badge Top Left -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-blue-50/95 backdrop-blur-sm text-blue-700 text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                {{ $tour->muc_ngan_sach ?: 'Tiêu chuẩn' }}
                            </span>
                        </div>
                        
                        <!-- Badge Bottom Right (Xem nhanh) -->
                        <div class="absolute bottom-6 right-3">
                            <span class="bg-black/60 backdrop-blur-md text-yellow-400 border border-yellow-400/30 text-[11px] font-medium px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                                <i class="far fa-eye text-[10px]"></i> Xem nhanh
                            </span>
                        </div>
                    </a>
                    
                    <!-- Ô thông tin (Nhỏ lại, Inset box) -->
                    <div class="bg-white rounded-xl mx-2 mb-2 -mt-4 relative z-10 border border-gray-100 flex flex-col p-4 shadow-sm flex-1">
                        <!-- Title -->
                        <a href="{{ route('tour', $tour->duong_dan) }}" class="mb-3">
                            <h3 class="font-bold text-gray-900 text-[14px] leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                <span class="inline-flex items-center justify-center bg-orange-100 border border-orange-200 text-orange-700 text-[9px] w-4 h-4 rounded-full mr-1 align-middle"><i class="fas fa-crown text-[7px]"></i></span>
                                {{ $tour->ten }}
                            </h3>
                        </a>
                        
                        <!-- Location & Duration (Tính toán tự động theo lịch trình chi tiết) -->
                        <div class="flex items-center justify-between text-[12px] text-gray-500 mb-3">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-map-marker-alt text-gray-400"></i> TP. Vĩnh Long
                            </span>
                            <span class="flex items-center gap-1.5 font-medium text-gray-700">
                                <i class="far fa-clock text-gray-400"></i> {{ $tour->thoi_gian_text }}
                            </span>
                        </div>
                        
                        <!-- Dates (Lấy tự động từ CSDL lich_khoi_hanh) -->
                        <div class="flex items-center gap-1.5 mb-5 overflow-hidden flex-wrap">
                            @php
                                $upcomingDeps = $tour->departures->take(3);
                            @endphp
                            @forelse($upcomingDeps as $dep)
                                <span class="border border-red-500 text-red-500 text-[11px] font-medium px-1.5 py-0.5 rounded-md hover:bg-red-50 transition-colors" title="Ngày khởi hành: {{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format('d/m/Y') }} (Còn {{ $dep->so_cho_trong }} chỗ)">
                                    {{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format('d/m') }}{{ ! empty($hasSearch) ? ' ('.$dep->so_cho_trong.' chỗ)' : '' }}
                                </span>
                            @empty
                                <span class="text-gray-400 text-[11px] italic">Liên hệ đặt ngày</span>
                            @endforelse
                            @if($tour->departures->count() > 3)
                                <span class="bg-gray-50 text-gray-500 text-[10px] px-1.5 py-0.5 rounded-md border border-gray-200" title="Còn {{ $tour->departures->count() - 3 }} ngày khởi hành khác">
                                    +{{ $tour->departures->count() - 3 }}
                                </span>
                            @endif
                        </div>
                        
                        <!-- Footer -->
                        <div class="flex justify-between items-end mt-auto pt-2 relative">
                            <div>
                                <p class="text-[11px] text-gray-500 mb-0.5">Giá từ:</p>
                                <p class="text-[17px] font-bold text-primary">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</p>
                            </div>
                            <!-- View Details Button (Attached to bottom right of info box) -->
                            <a href="{{ route('tour', $tour->duong_dan) }}" class="absolute -bottom-4 -right-4 bg-primary text-white text-[12px] font-medium px-4 py-2.5 rounded-tl-xl rounded-br-xl hover:bg-green-800 transition-colors shadow-sm">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if(! empty($hasSearch) && $tuaDuLich->isEmpty())
            <div class="bg-white rounded-3xl border border-gray-200 p-8 sm:p-10 text-center shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fas fa-bus-alt"></i>
                </div>
                <h3 class="text-lg font-extrabold text-gray-900">
                    Không tìm thấy lịch khởi hành nào còn đủ {{ $searchPax ?? 1 }} chỗ trống{{ ! empty($searchStartDate) ? ' từ '. \Carbon\Carbon::parse($searchStartDate)->format('d/m/Y') : '' }}
                </h3>
                <p class="text-sm text-gray-600 max-w-xl mx-auto mt-2 leading-relaxed">
                    @if(($maxRemainingSeats ?? 0) > 0)
                        Số chỗ trống tối đa hiện có cho 1 lượt khởi hành là <strong>{{ $maxRemainingSeats }} chỗ</strong>. Với đoàn {{ $searchPax }} khách, bạn vui lòng giảm số lượng mỗi lượt đặt hoặc liên hệ hotline <strong>1900 1500</strong> để được sắp xếp thêm xe.
                    @else
                        Hiện chưa có lịch khởi hành mở bán phù hợp với điều kiện bạn chọn. Vui lòng đổi ngày khởi hành khác hoặc xóa bộ lọc để xem toàn bộ tour.
                    @endif
                </p>
                <div class="mt-5">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold shadow-xs transition">
                        <i class="fas fa-redo-alt text-xs"></i>
                        <span>Xem tất cả tour hiện có</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Destinations -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-end mb-10 gap-4">
                <div>
                    <span class="text-green-700 font-semibold text-sm tracking-wider uppercase mb-1 block">Tâm điểm khám
                        phá</span>
                    <h2 class="text-3xl font-bold text-gray-900">Điểm đến nổi bật tại Vĩnh Long</h2>
                    <p class="text-gray-600 mt-2 max-w-2xl">Từ di sản trăm năm lò gạch gốm đỏ Mang Thít soi bóng sông nước đến cù lao An Bình trù phú cây lành trái ngọt.</p>
                </div>
                <a href="{{ route('destinations') }}"
                    class="text-green-700 hover:text-green-800 font-medium flex items-center gap-1 shrink-0">
                    Xem tất cả {{ $soDiemDen }} điểm đến <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($diemDen as $dest)
                    @php
                        $images = is_array($dest->hinh_anh) ? $dest->hinh_anh : (is_string($dest->hinh_anh) ? json_decode($dest->hinh_anh, true) : []);
                        $imgUrl = !empty($images[0]) ? $images[0] : 'https://images.unsplash.com/photo-1596489370834-31b6dfa220ee?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <a href="{{ route('destination', $dest->duong_dan) }}"
                        class="group relative rounded-2xl overflow-hidden block h-[380px] md:h-[400px] bg-gray-900 shadow-md hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1.5">
                        
                        <!-- Full-size Background Image -->
                        <img src="{{ $imgUrl }}"
                            alt="{{ $dest->ten }}"
                            loading="lazy"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1596489370834-31b6dfa220ee?auto=format&fit=crop&w=800&q=80';"
                            class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out">

                        <!-- Premium Multi-layer Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-950/95 via-gray-950/40 to-black/20 group-hover:via-gray-950/50 transition-colors duration-300"></div>

                        <!-- Top Floating Badges -->
                        <div class="absolute top-4 left-4 right-4 flex items-center justify-between z-10 pointer-events-none">
                            <span class="bg-black/40 backdrop-blur-md text-white border border-white/20 text-xs font-semibold px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                                <i class="fas fa-star text-amber-400 text-xs"></i> {{ number_format((float)($dest->danh_gia ?? 4.8), 1) }}
                            </span>

                            @if(isset($dest->gia_ve))
                                <span class="bg-white/95 backdrop-blur-md text-gray-900 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fas fa-ticket-alt text-green-700 text-[11px]"></i>
                                    {{ $dest->gia_ve > 0 ? number_format($dest->gia_ve, 0, ',', '.') . 'đ' : 'Miễn phí' }}
                                </span>
                            @endif
                        </div>

                        <!-- Bottom Content -->
                        <div class="absolute bottom-0 inset-x-0 p-6 z-10 flex flex-col justify-end text-white">
                            <span class="text-xs font-bold uppercase tracking-wider text-green-400 mb-1.5 block">
                                {{ $dest->category ? $dest->category->ten : 'Khám phá' }}
                            </span>
                            <h3 class="text-xl font-bold mb-2 leading-snug group-hover:text-green-300 transition-colors line-clamp-1">
                                {{ $dest->ten }}
                            </h3>
                            <p class="text-sm text-gray-300 flex items-center gap-2 mb-4">
                                <i class="fas fa-map-marker-alt text-green-400 text-xs shrink-0"></i>
                                <span class="truncate">{{ $dest->vi_tri }}</span>
                            </p>

                            <!-- Hover Arrow Action Indicator -->
                            <div class="flex items-center justify-between pt-3 border-t border-white/15 text-xs text-white/90 group-hover:text-white font-medium">
                                <span>Khám phá điểm đến</span>
                                <span class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 transform group-hover:translate-x-1 shadow-sm">
                                    <i class="fas fa-arrow-right text-[11px]"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Đặc Sản Ẩm Thực Vĩnh Long -->
    @if(!empty($foods) && count($foods) > 0)
    <div id="am-thuc" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-green-700 font-semibold text-sm tracking-wider uppercase mb-1 block">Hương vị phù sa</span>
                <h2 class="text-3xl font-bold text-gray-900">Đặc sản ẩm thực Vĩnh Long</h2>
                <p class="text-gray-600 mt-2 max-w-2xl">Thưởng thức mỹ vị dân dã miền sông nước được chế biến từ nguyên liệu tươi ngon vừa đánh bắt tại miệt vườn.</p>
            </div>
            <a href="{{ route('tours') }}" class="text-green-700 hover:text-green-800 font-medium text-sm flex items-center gap-1">
                Khám phá các tour ẩm thực <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($foods as $food)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $food->hinh_anh[0] ?? 'https://images.unsplash.com/photo-1559847844-5315695dadae' }}"
                            alt="{{ $food->ten }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-green-700/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full">
                            {{ $food->tag }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-green-700 transition-colors">{{ $food->ten }}</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $food->mo_ta_chi_tiet }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-green-700 font-semibold">
                            <span><i class="fas fa-utensils mr-1"></i> Gợi ý tại các Homestay Cù Lao</span>
                            <a href="{{ route('tours') }}" class="hover:underline">Trải nghiệm ngay &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Đánh Giá Thực Tế Từ Du Khách -->
    @if(isset($danhGia) && $danhGia->count() > 0)
    <div class="bg-emerald-50/50 py-16 border-y border-emerald-100/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-green-700 font-semibold text-sm tracking-wider uppercase mb-1 block">Cộng đồng du lịch xanh</span>
                    <h2 class="text-3xl font-bold text-gray-900">Cảm nhận từ du khách đã trải nghiệm</h2>
                    <p class="text-gray-600 mt-2 max-w-2xl">Những chia sẻ chân thực từ các chuyến đi khám phá lò gạch Mang Thít và cù lao An Bình.</p>
                </div>
                <a href="{{ route('review') }}" class="inline-flex items-center gap-2 bg-white hover:bg-green-50 text-green-700 border border-green-200 font-semibold text-sm px-4 py-2.5 rounded-xl shadow-xs transition">
                    <i class="fas fa-pen-nib"></i> Viết đánh giá chuyến đi
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($danhGia as $review)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-1 text-amber-400 text-xs">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= round($review->diem_danh_gia ?? 5) ? 'fas' : 'far' }} fa-star"></i>
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                    {{ number_format((float) ($review->diem_danh_gia ?? 5), 1) }}/5
                                </span>
                            </div>
                            <p class="text-sm text-gray-700 italic line-clamp-4 leading-relaxed mb-4">
                                "{{ $review->binh_luan }}"
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-green-600 to-emerald-400 text-white font-bold flex items-center justify-center text-xs shrink-0">
                                {{ mb_strtoupper(mb_substr($review->ten_nguoi_danh_gia ?: 'K', 0, 1, 'UTF-8'), 'UTF-8') }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-900 truncate">{{ $review->ten_nguoi_danh_gia ?: 'Du khách Vĩnh Long' }}</p>
                                <p class="text-[11px] text-gray-500 truncate">
                                    {{ $review->tour?->ten ?? 'Hành trình Vĩnh Long Tour' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- CTA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-green-700 rounded-3xl overflow-hidden relative">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>
            <div class="relative z-10 px-6 py-16 text-center text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Sẵn sàng lên lịch trình khám phá Vĩnh Long?</h2>
                <p class="text-green-100 text-lg md:text-xl max-w-3xl mx-auto mb-8">
                    Tạo ngay lịch trình tự túc tối ưu theo từng cụm khu vực kèm dự trù chi phí chi tiết, hoặc đặt tour trọn gói có sẵn xe đưa đón.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('planner') }}"
                        class="inline-flex items-center justify-center gap-2 bg-white text-green-700 hover:bg-gray-50 font-bold text-base sm:text-lg py-4 px-8 rounded-xl shadow-lg transition-transform hover:-translate-y-1 w-full sm:w-auto">
                        <i class="fas fa-route"></i> Lên lịch trình ngay
                    </a>
                    <a href="{{ route('tours') }}"
                        class="inline-flex items-center justify-center gap-2 bg-green-800/70 hover:bg-green-800 text-white border border-white/25 font-semibold text-base sm:text-lg py-4 px-8 rounded-xl transition w-full sm:w-auto">
                        <i class="fas fa-bus-alt"></i> Xem tour trọn gói
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const daysSelect = document.getElementById('planner-days');
            const styleSelect = document.getElementById('planner-style');
            const promptInput = document.getElementById('planner-prompt');
            const quickChips = document.querySelectorAll('.planner-quick-chip');

            quickChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    const chipDays = chip.getAttribute('data-chip-days');
                    const chipStyle = chip.getAttribute('data-chip-style');
                    const chipPrompt = chip.getAttribute('data-chip-prompt');

                    if (daysSelect && chipDays) {
                        daysSelect.value = chipDays;
                    }
                    if (styleSelect && chipStyle) {
                        styleSelect.value = chipStyle;
                    }
                    if (promptInput && chipPrompt) {
                        promptInput.value = chipPrompt;
                        promptInput.focus();
                    }

                    quickChips.forEach((item) => {
                        item.classList.remove('border-green-600', 'bg-green-600', 'text-white');
                        item.classList.add('border-gray-200', 'bg-gray-50', 'text-gray-700');
                    });
                    chip.classList.remove('border-gray-200', 'bg-gray-50', 'text-gray-700', 'border-green-200', 'bg-green-50/70', 'text-green-800');
                    chip.classList.add('border-green-600', 'bg-green-600', 'text-white');
                });
            });
        });
    </script>
@endsection
