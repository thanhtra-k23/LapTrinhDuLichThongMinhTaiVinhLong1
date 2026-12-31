@extends('layouts.mobile')

@section('content')
    <div class="flex flex-col w-full">
        <!-- 1. HERO GREETING & FLAGSHIP SMART PLANNER CARD -->
        <section class="relative px-gutter-sm pt-space-md pb-space-lg">
            <!-- Ambient River Gradient Backdrop (Soft Decorative) -->
            <div
                class="absolute inset-0 bg-gradient-to-b from-primary/10 via-primary-fixed/15 to-transparent pointer-events-none -z-10">
            </div>
            <!-- Editorial Greeting -->
            <div class="flex flex-col gap-space-xs mb-space-md">
                <div class="inline-flex items-center gap-space-xs self-start px-space-sm py-1 bg-primary/10 rounded-full">
                    <span class="material-symbols-outlined text-primary text-[16px]">route</span>
                    <span class="font-label-caps text-label-caps text-primary uppercase">Lập lịch trình du lịch Vĩnh Long thông minh</span>
                </div>
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface font-extrabold tracking-tight">
                    Lập lịch trình khám phá <br />
                    <span class="text-primary">Vĩnh Long thông minh</span>
                </h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Gợi ý lộ trình tự túc chia cụm Cù lao An Bình, Làng gạch gốm Mang Thít, Trung tâm Vĩnh Long kèm bản đồ và bảng dự trù chi phí thực tế.
                </p>
            </div>

            <!-- Flagship Smart Trip Builder Card -->
            <form id="home-mobile-smart-planner-form" action="{{ route('plannerMobile') }}" method="GET"
                class="bg-surface-container-lowest rounded-2xl p-space-md shadow-md border border-outline-variant/40 flex flex-col gap-space-sm">
                <input type="hidden" name="origin_lat" id="home-mobile-origin-lat" value="">
                <input type="hidden" name="origin_lng" id="home-mobile-origin-lng" value="">
                <input type="hidden" name="origin_name" id="home-mobile-origin-name" value="">
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(function (pos) {
                                var latEl = document.getElementById('home-mobile-origin-lat');
                                var lngEl = document.getElementById('home-mobile-origin-lng');
                                var nameEl = document.getElementById('home-mobile-origin-name');
                                if (latEl) latEl.value = pos.coords.latitude.toFixed(7);
                                if (lngEl) lngEl.value = pos.coords.longitude.toFixed(7);
                                if (nameEl) nameEl.value = 'Vị trí hiện tại của bạn';
                            }, function () {}, { enableHighAccuracy: true, timeout: 5000, maximumAge: 300000 });
                        }
                    });
                </script>
                <div class="flex items-center justify-between pb-1 border-b border-surface-variant/60">
                    <span class="font-label-caps text-label-caps text-primary uppercase flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-primary">auto_awesome</span>
                        Lập lịch trình tự túc
                    </span>
                    <a href="#ket-qua-tim-kiem" class="font-label-md text-label-md text-primary font-semibold">
                        Tour trọn gói &darr;
                    </a>
                </div>

                <!-- Form Grid -->
                <div class="grid grid-cols-2 gap-2.5">
                    <!-- Start Date -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col">
                        <label for="mobile-planner-start-date" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Ngày khởi hành
                        </label>
                        <input type="date" id="mobile-planner-start-date" name="start_date"
                            min="{{ now()->toDateString() }}"
                            value="{{ now()->addDays(3)->toDateString() }}"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                    </div>

                    <!-- Days -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col">
                        <label for="mobile-planner-days" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Thời lượng
                        </label>
                        <select id="mobile-planner-days" name="days"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                            <option value="1">1 ngày</option>
                            <option value="2">2 ngày 1 đêm</option>
                            <option value="3" selected>3 ngày 2 đêm</option>
                            <option value="4">4 ngày 3 đêm</option>
                        </select>
                    </div>

                    <!-- Pax -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col">
                        <label for="planner-pax" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Số lượng người
                        </label>
                        <input type="number" id="planner-pax" name="pax" min="1" max="50" value="2" step="1"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                    </div>

                    <!-- Vehicle -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col">
                        <label for="mobile-planner-vehicle" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Phương tiện
                        </label>
                        <select id="mobile-planner-vehicle" name="vehicle"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                            <option value="xe_may" selected>Xe máy</option>
                            <option value="o_to">Ô tô</option>
                        </select>
                    </div>

                    <!-- Style -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col col-span-2">
                        <label for="mobile-planner-style" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Phong cách trải nghiệm
                        </label>
                        <select id="mobile-planner-style" name="style"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                            <option value="miet_vuon_lang_gom" selected>Miệt vườn – Làng gốm – Check-in</option>
                            <option value="bien_duyen_hai">Biển – Điện gió – Duyên hải</option>
                            <option value="van_hoa_tam_linh">Văn hóa – Tâm linh – Di tích</option>
                            <option value="kham_pha_da_dang">Khám phá đa dạng toàn vùng</option>
                            <option value="thu_gian">Nghỉ dưỡng thư giãn nhẹ nhàng</option>
                        </select>
                    </div>

                    <!-- Budget -->
                    <div class="bg-surface-container-low rounded-xl p-2.5 flex flex-col col-span-2">
                        <label for="mobile-planner-budget" class="font-label-caps text-label-caps text-on-surface-variant mb-1">
                            Ngân sách dự kiến
                        </label>
                        <select id="mobile-planner-budget" name="budget"
                            class="w-full bg-transparent text-on-surface font-label-lg text-sm font-semibold focus:outline-none">
                            <option value="Tiết kiệm">Tiết kiệm</option>
                            <option value="Tiêu chuẩn" selected>Tiêu chuẩn</option>
                            <option value="Thoải mái">Thoải mái</option>
                        </select>
                    </div>
                </div>

                <!-- Prompt + Quick-fill Suggestion Chips -->
                <div class="flex flex-col gap-2">
                    <label for="mobile-planner-prompt" class="font-label-caps text-label-caps text-on-surface-variant">
                        Mong muốn riêng (tùy chọn)
                    </label>
                    <input type="text" id="mobile-planner-prompt" name="prompt"
                        placeholder="Nhập mong muốn của bạn (VD: đi 3 ngày 2 đêm ưu tiên miệt vườn cù lao An Bình, chụp ảnh lò gạch Mang Thít, lịch thoáng...)"
                        class="w-full rounded-xl bg-surface-container-low px-3 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant/70 border border-outline-variant/50 focus:outline-none focus:border-primary">

                    <div class="flex items-center gap-1.5 overflow-x-auto py-0.5">
                        <button type="button"
                            data-chip-days="3"
                            data-chip-style="miet_vuon_lang_gom"
                            data-chip-prompt="Đi 3 ngày 2 đêm ưu tiên miệt vườn cù lao An Bình, chụp ảnh lò gạch cổ Mang Thít và khám phá trung tâm Vĩnh Long, lịch thoáng"
                            class="mobile-planner-chip shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                            3N2Đ Cù lao An Bình – Làng gốm Mang Thít
                        </button>
                        <button type="button"
                            data-chip-days="2"
                            data-chip-style="bien_duyen_hai"
                            data-chip-prompt="Đi biển 2 ngày 1 đêm tắm biển Ba Động, check-in điện gió và thưởng thức hải sản"
                            class="mobile-planner-chip shrink-0 px-3 py-1.5 rounded-full text-xs font-medium bg-surface-container text-on-surface-variant">
                            2N1Đ Đi biển Ba Động &amp; Điện gió Đông Hải
                        </button>
                        <button type="button"
                            data-chip-days="2"
                            data-chip-style="thu_gian"
                            data-chip-prompt="Đi 2 ngày 1 đêm trải nghiệm miệt vườn sông nước, ăn đặc sản miền Tây và nghỉ homestay thư giãn nhẹ nhàng"
                            class="mobile-planner-chip shrink-0 px-3 py-1.5 rounded-full text-xs font-medium bg-surface-container text-on-surface-variant">
                            2N1Đ Miệt vườn &amp; Homestay thư giãn
                        </button>
                        <button type="button"
                            data-chip-days="1"
                            data-chip-style="miet_vuon_lang_gom"
                            data-chip-prompt="Đi 1 ngày khám phá góc đẹp Vĩnh Long, check-in làng gốm đỏ Mang Thít và mua đặc sản chợ Vĩnh Long"
                            class="mobile-planner-chip shrink-0 px-3 py-1.5 rounded-full text-xs font-medium bg-surface-container text-on-surface-variant">
                            1 Ngày khám phá góc đẹp Vĩnh Long
                        </button>
                    </div>
                </div>

                <!-- Primary CTA Button -->
                <button type="submit" data-loading-text="Đang lên lịch trình..."
                    class="mt-1 w-full py-3.5 px-space-md bg-green-700 hover:bg-green-800 text-white rounded-xl font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-xs shadow-md active:scale-[0.98] transition">
                    <span class="material-symbols-outlined text-[20px]">route</span>
                    <span>Lên lịch trình ngay</span>
                </button>
            </form>
        </section>

        <!-- 2. SMART PLANNER VALUE HIGHLIGHTS -->
        <section class="px-gutter-sm mb-space-lg">
            <div class="bg-surface-container rounded-2xl p-space-md shadow-xs flex flex-col gap-2.5">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified</span>
                    <span class="font-label-caps text-label-caps text-primary uppercase font-bold">Điểm khác biệt của Lịch trình thông minh</span>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="bg-surface-container-lowest rounded-xl p-3 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">hub</span>
                        <div>
                            <p class="font-label-md text-on-surface font-bold">Chia cụm khu vực hợp lý: Cù lao An Bình – Mang Thít – Trung tâm</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Sắp xếp các điểm gần nhau theo từng ngày để tiết kiệm thời gian di chuyển.</p>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest rounded-xl p-3 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">schedule</span>
                        <div>
                            <p class="font-label-md text-on-surface font-bold">Nhịp sinh hoạt tự nhiên &amp; Điểm nhấn từng ngày</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Cân đối ăn sáng, qua phà, miệt vườn, nghỉ trưa và ngắm hoàng hôn sông Cổ Chiên.</p>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest rounded-xl p-3 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-tertiary text-[20px] shrink-0 mt-0.5">map</span>
                        <div>
                            <p class="font-label-md text-on-surface font-bold">Bản đồ trực quan &amp; Dự trù kinh phí tự túc ~1,45tr/người</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Hiển thị điểm dừng từng ngày cùng bảng chi phí 5 khoản rõ ràng, minh bạch.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SECONDARY SECTION: PACKAGED TOURS (TOUR TRỌN GÓI CÓ SẴN) -->
        <section id="ket-qua-tim-kiem" class="px-gutter-sm mb-space-lg">
            <div class="flex items-end justify-between mb-space-sm gap-2">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps text-primary uppercase font-bold">Lựa chọn trọn gói tiện lợi</span>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Tour trọn gói có sẵn (Xe đưa đón &amp; Hướng dẫn viên)</h2>
                </div>
                <a href="{{ route('toursMobile') }}"
                    class="font-label-md text-label-md text-primary font-bold flex items-center gap-0.5 shrink-0">
                    Tất cả <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </a>
            </div>
            <!-- Duration Filter Tabs -->
            <div class="flex bg-surface-container-low p-1 rounded-xl mb-space-md" id="itineraryTabs">
                <button
                    class="itin-tab flex-1 py-2 text-center rounded-lg font-label-md text-label-md font-bold bg-surface-container-lowest text-primary shadow-xs transition-all"
                    data-days="all" type="button">
                    Tất cả
                </button>
                <button
                    class="itin-tab flex-1 py-2 text-center rounded-lg font-label-md text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-all"
                    data-days="1" type="button">
                    1 Ngày
                </button>
                <button
                    class="itin-tab flex-1 py-2 text-center rounded-lg font-label-md text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-all"
                    data-days="2" type="button">
                    2N1Đ
                </button>
                <button
                    class="itin-tab flex-1 py-2 text-center rounded-lg font-label-md text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-all"
                    data-days="3" type="button">
                    3N2Đ
                </button>
            </div>
            <!-- Tour Card Container -->
            <div class="flex flex-col gap-space-sm" id="itineraryContent">
                @foreach ($tours as $tour)
                    <div data-tour-days="{{ (int) $tour->so_ngay }}"
                        class="mobile-tour-card bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex flex-col">
                                <span
                                    class="font-label-caps text-label-caps text-primary uppercase">{{ $tour->muc_ngan_sach ?: 'Tiêu chuẩn' }}</span>
                                <h3 class="font-title-md text-title-md font-bold text-on-surface">{{ $tour->ten }}</h3>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-label-caps text-label-caps text-on-surface-variant">Giá từ</span>
                                <div class="font-headline-sm text-headline-sm font-extrabold text-secondary">
                                    {{ number_format($tour->gia_tong, 0, ',', '.') }}đ</div>
                            </div>
                        </div>

                        <div class="bg-surface-container-low/60 rounded-xl p-space-sm flex flex-col gap-space-xs">
                            <div class="flex items-center gap-space-sm">
                                <div
                                    class="w-6 h-6 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-label-caps text-label-caps font-bold shrink-0">
                                    <span class="material-symbols-outlined text-[14px]">directions_bus</span>
                                </div>
                                <span
                                    class="font-body-sm text-body-sm text-on-surface line-clamp-2">{{ strip_tags(html_entity_decode((string) $tour->mo_ta_chi_tiet)) }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-space-xs">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span
                                    class="px-2 py-0.5 rounded-md bg-surface-container font-label-md text-label-md text-on-surface-variant">{{ $tour->thoi_gian_text }}</span>
                                @foreach ($tour->departures->take(2) as $dep)
                                    <span
                                        class="px-1.5 py-0.5 rounded-md border border-red-500/40 text-red-500 text-[11px] font-medium">{{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format('d/m') }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('tourMobile', $tour->duong_dan) }}"
                                class="px-space-md py-2 bg-primary/10 text-primary hover:bg-primary hover:text-on-primary rounded-xl font-label-md text-label-md font-bold transition-colors flex items-center gap-1 shrink-0">
                                <span>Xem tour</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 4. TOP DESTINATIONS (ĐIỂM ĐẾN NỔI BẬT TẠI VĨNH LONG) -->
        <section class="mb-space-lg">
            <div class="px-gutter-sm flex items-center justify-between mb-space-sm">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps text-secondary uppercase font-bold">Tâm điểm khám phá</span>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Điểm đến nổi bật tại Vĩnh Long</h2>
                </div>
                <a href="{{ route('destinationsMobile') }}"
                    class="font-label-md text-label-md text-primary font-bold flex items-center gap-0.5 hover:underline">
                    Tất cả <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </a>
            </div>
            <!-- Horizontal Swipe Carousel -->
            <div class="flex gap-space-sm overflow-x-auto no-scrollbar px-gutter-sm snap-x snap-mandatory">
                @foreach ($destinations as $dest)
                    @php
                        $images = is_array($dest->hinh_anh)
                            ? $dest->hinh_anh
                            : (is_string($dest->hinh_anh)
                                ? json_decode($dest->hinh_anh, true)
                                : []);
                        $bgImage = $images && count($images) > 0 ? $images[0] : '';
                    @endphp
                    <a href="{{ route('destination', $dest->duong_dan) }}"
                        class="snap-start shrink-0 w-[270px] bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm flex flex-col group block">
                        <div class="relative h-44 w-full overflow-hidden">
                            <img src="{{ $bgImage }}" alt="{{ $dest->ten }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div
                                class="absolute top-space-xs left-space-xs px-2.5 py-1 bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-caps text-label-caps font-bold shadow-xs">
                                {{ $dest->category ? $dest->category->ten : 'ĐIỂM ĐẾN' }}
                            </div>
                            <div
                                class="absolute top-space-xs right-space-xs px-2 py-0.5 bg-on-background/70 backdrop-blur-md rounded-full text-surface font-label-md text-label-md flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-secondary-fixed text-[14px]"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span>{{ $dest->danh_gia }}</span>
                            </div>
                        </div>
                        <div class="p-space-md flex flex-col justify-between grow gap-space-xs">
                            <div>
                                <h3 class="font-title-md text-title-md font-bold text-on-surface line-clamp-1">
                                    {{ $dest->ten }}</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                    {{ $dest->mo_ta_ngan }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-space-xs">
                                <span class="font-label-md text-label-md text-primary font-semibold">Khám phá ngay</span>
                                <div
                                    class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 5. ẨM THỰC MIỆT VƯỜN VĨNH LONG KHÓ QUÊN -->
        <section class="px-gutter-sm mb-space-lg">
            <div class="flex flex-col mb-space-sm">
                <span class="font-label-caps text-label-caps text-secondary uppercase font-bold">Hương vị phù sa</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Ẩm thực miệt vườn khó quên</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Vị ngọt tự nhiên của rau đồng, cá sông và cây
                    trái trĩu cành.</p>
            </div>
            <!-- Food Cards Mosaic -->
            <div class="flex flex-col gap-space-sm">
                <!-- Dish 1: Elephant Ear Fish -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-sm flex gap-space-sm items-center shadow-sm">
                    <div class="w-24 h-24 rounded-xl overflow-hidden shrink-0">
                        <img class="w-full h-full object-cover" alt="Cá tai tượng chiên xù"
                            src="https://images.unsplash.com/photo-1559847844-5315695dadae" />
                    </div>
                    <div class="flex flex-col justify-between grow min-w-0">
                        <div>
                            <div class="flex items-center justify-between">
                                <h4 class="font-title-md text-title-md font-bold text-on-surface truncate">Cá tai tượng
                                    chiên xù</h4>
                                <span class="font-label-md text-label-md text-secondary font-bold">Món nhất phẩm</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                Vảy giòn rụm, cuốn bánh tráng rau rừng sông Tiền chấm mắm nêm chua ngọt đậm đà.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="font-label-caps text-label-caps text-primary bg-primary/10 px-2 py-0.5 rounded-full">An
                                Bình &amp; Mang Thít</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">180k - 260k</span>
                        </div>
                    </div>
                </div>
                <!-- Dish 2: Binh Tan Sweet Potatoes & Fermented Fish -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-sm flex gap-space-sm items-center shadow-sm">
                    <div class="w-24 h-24 rounded-xl overflow-hidden shrink-0">
                        <img class="w-full h-full object-cover" alt="Khoai lang mắm sống Bình Tân"
                            src="https://images.unsplash.com/photo-1596649299486-4cdea56fd59d" />
                    </div>
                    <div class="flex flex-col justify-between grow min-w-0">
                        <div>
                            <div class="flex items-center justify-between">
                                <h4 class="font-title-md text-title-md font-bold text-on-surface truncate">Khoai lang mắm
                                    sống Bình Tân</h4>
                                <span class="font-label-md text-label-md text-tertiary font-bold">Đặc sản chỉ dẫn</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                Khoai bùi ngọt ăn kèm mắm cá sặc trộn ớt tỏi gừng và dừa nạo giòn béo bùi.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="font-label-caps text-label-caps text-tertiary bg-tertiary/10 px-2 py-0.5 rounded-full">Bình
                                Tân</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">65k - 95k/phần</span>
                        </div>
                    </div>
                </div>
                <!-- Dish 3: Field Crab Hotpot -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-sm flex gap-space-sm items-center shadow-sm">
                    <div class="w-24 h-24 rounded-xl overflow-hidden shrink-0">
                        <img class="w-full h-full object-cover" alt="Lẩu cua đồng rau rừng"
                            src="https://images.unsplash.com/photo-1555126634-323283e090fa" />
                    </div>
                    <div class="flex flex-col justify-between grow min-w-0">
                        <div>
                            <div class="flex items-center justify-between">
                                <h4 class="font-title-md text-title-md font-bold text-on-surface truncate">Lẩu cua đồng rau
                                    rừng</h4>
                                <span class="font-label-md text-label-md text-secondary font-bold">Thanh mát</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                Nước dùng ngọt thanh riêu cua đồng tươi giã tay, nhúng bông so đũa và đọt choại.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="font-label-caps text-label-caps text-primary bg-primary/10 px-2 py-0.5 rounded-full">Bờ
                                kè sông Tiền</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">220k - 350k</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. TRAVELER VOICES & GREEN ECO TOURISM PLEDGE -->
        <section class="px-gutter-sm mb-space-md">
            <!-- Traveler Micro Testimonial Carousel -->
            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm mb-space-md">
                <div class="flex items-center gap-space-xs mb-space-sm">
                    <span class="material-symbols-outlined text-secondary text-[20px]"
                        style="font-variation-settings: 'FILL' 1;">format_quote</span>
                    <span class="font-label-caps text-label-caps text-on-surface-variant uppercase font-bold">Cảm xúc lữ
                        khách Vĩnh Long Tour</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface italic">
                    “Lịch trình gợi ý chia cụm Cù lao An Bình ngày đầu và làng gốm Mang Thít ngày hai rất hợp lý, đi xe máy thong thả, cảnh đẹp và chi phí sát thực tế!”
                </p>
                <div class="flex items-center gap-space-xs mt-space-sm">
                    <div
                        class="w-7 h-7 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary text-[12px]">
                        H</div>
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-bold text-on-surface">Hoàng Minh &amp; Thảo
                            Chi</span>
                        <span class="font-label-caps text-label-caps text-on-surface-variant">Du khách từ Hà Nội • Chuyến
                            đi 3N2Đ</span>
                    </div>
                </div>
            </div>
            <!-- Green Commitment Banner -->
            <div
                class="bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-2xl p-space-md relative overflow-hidden shadow-md">
                <!-- Decorative Organic Vector Leaves -->
                <div class="absolute -right-4 -bottom-4 opacity-15 pointer-events-none">
                    <svg fill="currentColor" height="120" viewbox="0 0 100 100" width="120">
                        <path d="M50 0 C70 30 90 40 100 80 C80 90 40 85 20 60 C10 40 30 10 50 0 Z"></path>
                    </svg>
                </div>
                <div class="flex items-start gap-space-sm">
                    <div class="w-10 h-10 rounded-full bg-on-primary/10 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px] text-tertiary-fixed">eco</span>
                    </div>
                    <div class="flex flex-col gap-space-xs">
                        <h4 class="font-title-md text-title-md font-bold text-on-primary">Cam Kết Du Lịch Xanh Vĩnh Long
                        </h4>
                        <p class="font-body-sm text-body-sm text-on-primary-container">
                            100% chuyến đi phối hợp cùng cư dân bản địa: không rác thải nhựa trên sông, hỗ trợ bảo tồn di
                            sản lò gốm và tôn vinh vườn cây ăn trái sinh thái.
                        </p>
                        <div class="flex items-center gap-space-xs mt-1">
                            <span
                                class="font-label-caps text-label-caps bg-on-primary/15 text-white px-2 py-0.5 rounded-full font-bold">Net
                                Zero Mekong</span>
                            <span
                                class="font-label-caps text-label-caps bg-on-primary/15 text-white px-2 py-0.5 rounded-full font-bold">Ủng
                                hộ nông dân</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const daysSelect = document.getElementById('mobile-planner-days');
            const styleSelect = document.getElementById('mobile-planner-style');
            const promptInput = document.getElementById('mobile-planner-prompt');
            const chips = document.querySelectorAll('.mobile-planner-chip');

            chips.forEach((chip) => {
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

                    chips.forEach((item) => {
                        item.classList.remove('bg-primary', 'text-on-primary', 'font-semibold', 'bg-primary/10', 'text-primary', 'border', 'border-primary/20');
                        item.classList.add('bg-surface-container', 'text-on-surface-variant', 'font-medium');
                    });
                    chip.classList.remove('bg-surface-container', 'text-on-surface-variant', 'font-medium');
                    chip.classList.add('bg-primary', 'text-on-primary', 'font-semibold');
                });
            });

            // Duration filter tabs for packaged tours
            const tourCards = document.querySelectorAll('.mobile-tour-card');
            document.querySelectorAll('.itin-tab').forEach((tab) => {
                tab.addEventListener('click', () => {
                    const selectedDays = tab.getAttribute('data-days') || 'all';
                    document.querySelectorAll('.itin-tab').forEach((t) => {
                        t.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');
                        t.classList.add('text-on-surface-variant', 'font-medium');
                    });
                    tab.classList.remove('text-on-surface-variant', 'font-medium');
                    tab.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs', 'font-bold');

                    tourCards.forEach((card) => {
                        const cardDays = card.getAttribute('data-tour-days');
                        if (selectedDays === 'all' || cardDays === selectedDays) {
                            card.classList.remove('hidden');
                        } else {
                            card.classList.add('hidden');
                        }
                    });
                });
            });
        });
    </script>
@endsection
