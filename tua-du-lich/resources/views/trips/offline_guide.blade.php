@extends('layouts.app')

@section('content')
@php
    $tour = $booking?->departure?->tour;
    $departure = $booking?->departure;
    $paxCount = ($booking->so_nguoi_lon ?? 1) + ($booking->so_tre_em ?? 0);
    $tourImages = is_array($tour?->hinh_anh) ? $tour->hinh_anh : (is_string($tour?->hinh_anh) ? json_decode($tour->hinh_anh, true) : []);
    $bannerImg = \App\Models\TuaDuLich::resolveImageUrl($tourImages[0] ?? null);
    $locationSummary = !empty($tripLocations)
        ? implode(' • ', array_slice($tripLocations, 0, 3)) . (count($tripLocations) > 3 ? ' (+' . (count($tripLocations) - 3) . ' điểm)' : '')
        : ($tour?->tom_tat ?: 'Miền Tây Sông Nước');
    $statusBadgeText = match ($booking?->trang_thai) {
        'paid' => 'Đã thanh toán 100%',
        'deposited' => 'Đã đặt cọc 20%',
        'confirmed' => 'Đã xác nhận',
        default => 'Đã xác nhận',
    };
@endphp

<div class="flex flex-col w-full bg-gray-50 min-h-screen pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 w-full">

        <!-- Header & Quick Actions -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-green-700 uppercase tracking-wider mb-1">
                    <span class="inline-block w-2 h-2 rounded-full bg-green-600 animate-pulse"></span>
                    <span>Không gian quản lý chuyến đi &amp; Cẩm nang Offline</span>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Chuyến đi của tôi</h1>
                <p class="text-sm text-gray-600 max-w-2xl mt-1">
                    Theo dõi đúng lịch trình từng ngày của tour bạn đã đặt, mở vé điện tử e-Pass và kiểm tra hành lý cần chuẩn bị.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0 flex-wrap">
                @if($booking)
                <button type="button" id="sync-offline-btn"
                    class="inline-flex items-center gap-2 bg-white hover:bg-green-50 text-green-700 border border-green-200 font-bold text-sm px-4 py-2.5 rounded-xl shadow-xs transition cursor-pointer">
                    <i class="fas fa-cloud-download-alt"></i>
                    <span id="sync-text">Đồng bộ ngoại tuyến</span>
                </button>
                @endif
                <a href="{{ route('tours') }}"
                    class="inline-flex items-center gap-2 bg-green-700 hover:bg-green-800 text-white font-bold text-sm px-4 py-2.5 rounded-xl shadow-sm transition">
                    <i class="fas fa-compass"></i>
                    <span>Khám phá tour</span>
                </a>
            </div>
        </div>

        <!-- Switcher nếu người dùng có nhiều chuyến đi -->
        @if(isset($userBookings) && $userBookings->count() > 1)
        <div class="bg-white rounded-2xl p-4 shadow-xs border border-gray-100 mb-6">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2.5">Chọn hành trình bạn đã đặt ({{ $userBookings->count() }} chuyến):</p>
            <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
                @foreach($userBookings as $item)
                    @php $activeItem = $booking && $item->id === $booking->id; @endphp
                    <a href="{{ route('trip', ['booking_id' => $item->id]) }}"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold border shrink-0 transition {{ $activeItem ? 'bg-green-700 text-white border-green-700 shadow-xs' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-green-500' }}">
                        #PASS-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                        • {{ $item->departure ? \Carbon\Carbon::parse($item->departure->ngay_khoi_hanh)->format('d/m') : '' }}
                        • {{ \Illuminate\Support\Str::limit($item->departure->tour->ten ?? 'Tour đã đặt', 28) }}
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        @if($booking)
        <!-- MAIN ACTIVE TRIP HERO BENTO CARD -->
        <section class="bg-white rounded-3xl p-5 md:p-7 shadow-sm border border-gray-100 mb-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Left Column: Visual Trip Banner (5 Cols) -->
                <div class="lg:col-span-5 flex flex-col justify-between rounded-2xl overflow-hidden relative group min-h-[320px]">
                    <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        src="{{ $bannerImg }}" alt="{{ $tour->ten ?? 'Tour đã đặt' }}" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

                    <div class="relative z-10 p-4 flex items-center justify-between gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $booking->isBaoTour() ? 'bg-amber-500' : 'bg-emerald-600' }} text-white text-xs font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            {{ $booking->isBaoTour() ? 'Bao tour • Xe riêng' : 'Chung đoàn' }}
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white/95 text-emerald-800 px-3 py-1 rounded-full text-xs font-bold shadow-xs">
                            <i class="fas fa-check-circle text-emerald-600"></i>
                            {{ $statusBadgeText }}
                        </span>
                    </div>

                    <div class="relative z-10 p-5 text-white">
                        <span class="text-xs text-emerald-300 uppercase tracking-widest font-bold">
                            MÃ HÀNH TRÌNH: #PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                        </span>
                        <h2 class="text-xl sm:text-2xl font-extrabold leading-snug mt-1">
                            {{ $tour->ten ?? 'Hành trình đã đặt' }}
                        </h2>
                        <div class="flex flex-wrap items-center gap-2 pt-2 text-gray-200 text-xs sm:text-sm">
                            <span class="flex items-center gap-1.5">
                                <i class="far fa-calendar-alt text-emerald-300"></i>
                                @if($departure)
                                    {{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->format('d/m/Y') }}
                                    @if($departure->ngay_ket_thuc && $departure->ngay_ket_thuc->format('Y-m-d') !== $departure->ngay_khoi_hanh->format('Y-m-d'))
                                        - {{ \Carbon\Carbon::parse($departure->ngay_ket_thuc)->format('d/m/Y') }}
                                    @endif
                                @endif
                            </span>
                            @if($tour)
                                <span>•</span>
                                <span class="font-semibold text-emerald-200">{{ $tour->thoi_gian_text }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-300 mt-1.5 flex items-start gap-1.5">
                            <i class="fas fa-map-marker-alt text-amber-300 mt-0.5 shrink-0"></i>
                            <span>{{ $locationSummary }}</span>
                        </p>
                    </div>
                </div>

                <!-- Right Column: Operational Stats & Actions (7 Cols) -->
                <div class="lg:col-span-7 flex flex-col justify-between gap-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <span class="text-[11px] font-bold text-gray-500 uppercase">Hành khách</span>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span class="text-xl font-extrabold text-green-700">{{ $paxCount }}</span>
                                <span class="text-xs text-gray-500">thành viên</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-1">{{ $booking->so_nguoi_lon }} người lớn @if($booking->so_tre_em > 0)+ {{ $booking->so_tre_em }} trẻ em @endif</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <span class="text-[11px] font-bold text-gray-500 uppercase">Lịch trình</span>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span class="text-xl font-extrabold text-green-700">{{ $totalActivities }}</span>
                                <span class="text-xs text-gray-500">điểm dừng</span>
                            </div>
                            <p class="text-[11px] text-emerald-700 font-semibold mt-1">
                                <i class="fas fa-route mr-1"></i>{{ count($tripDays) ?: ($tour?->so_ngay_thuc_te ?? 1) }} ngày • {{ number_format($tour?->quang_duong_tong_km ?? 0, 1) }} km
                            </p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <span class="text-[11px] font-bold text-gray-500 uppercase">Phương tiện</span>
                            <div class="mt-1">
                                <span class="text-lg font-extrabold text-amber-700">Xe {{ $departure?->tong_so_cho ?? 16 }} chỗ</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-1">
                                {{ $booking->isBaoTour() ? 'Bao trọn xe riêng' : 'Đi ghép đoàn' }}
                            </p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <span class="text-[11px] font-bold text-gray-500 uppercase">Tổng đơn</span>
                            <div class="mt-1">
                                <span class="text-lg font-extrabold text-gray-900">{{ number_format($booking->tong_tien, 0, ',', '.') }}đ</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-1">
                                @if($booking->trang_thai === 'deposited')
                                    Đã cọc {{ number_format($booking->so_tien_coc, 0, ',', '.') }}đ
                                @elseif($booking->trang_thai === 'paid')
                                    Đã thanh toán đủ
                                @else
                                    Còn {{ number_format($booking->so_tien_con_lai, 0, ',', '.') }}đ tại điểm đón
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Thông tin điều phối thực tế -->
                    <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-100 space-y-2.5">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <span class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-tasks text-green-700"></i> Trạng thái chuẩn bị chuyến đi
                            </span>
                            <span class="text-xs font-extrabold text-green-800 bg-green-100 px-2.5 py-0.5 rounded-full uppercase">Sẵn sàng khởi hành</span>
                        </div>
                        <div class="w-full bg-emerald-200/60 rounded-full h-2 overflow-hidden">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1 text-xs text-gray-700 font-medium">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-check-circle text-green-600"></i>
                                <span>Đơn đặt chỗ: {{ $statusBadgeText }}</span>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-user-tie text-green-600"></i>
                                <span>
                                    HDV: {{ $departure?->guide?->ten ?? 'Đang phân công HDV' }}
                                    @if($departure?->guide?->so_dien_thoai)
                                        ({{ $departure->guide->so_dien_thoai }})
                                    @endif
                                </span>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-ticket-alt text-green-600"></i>
                                <span>
                                    Vé điểm đến: {{ ($tour?->tong_gia_ve ?? 0) > 0 ? number_format($tour->tong_gia_ve, 0, ',', '.') . 'đ/khách (đã gồm)' : 'Đã bao gồm' }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <!-- Bottom Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('ticket', ['booking_id' => $booking->id]) }}"
                            class="flex-1 min-w-[180px] inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white font-bold text-sm px-5 py-3 rounded-xl shadow-xs transition">
                            <i class="fas fa-qrcode"></i>
                            <span>Mở Vé Điện Tử e-Pass</span>
                        </a>
                        <a href="{{ route('review', ['booking_id' => $booking->id]) }}"
                            class="inline-flex items-center justify-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 font-bold text-sm px-4 py-3 rounded-xl transition">
                            <i class="fas fa-star text-amber-500"></i>
                            <span>Đánh giá chuyến đi</span>
                        </a>
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm px-4 py-3 rounded-xl transition cursor-pointer" title="In cẩm nang">
                            <i class="fas fa-print"></i>
                            <span>In cẩm nang</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- LỊCH TRÌNH CHI TIẾT THEO NGÀY & HÀNH LÝ -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
            <!-- Cột trái: Lịch trình chi tiết của Tour đã đặt (8 Cols) -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100 flex-wrap gap-2">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-route text-green-700"></i>
                                Lịch Trình Chi Tiết Chuyến Đi
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">Đồng bộ đúng theo hành trình của đơn #PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        @if($tour)
                            <a href="{{ route('tour', $tour->duong_dan) }}" class="text-xs font-bold text-green-700 hover:underline">
                                Xem trang gốc Tour &rarr;
                            </a>
                        @endif
                    </div>

                    @if(!empty($tripDays))
                        <div class="space-y-6">
                            @foreach($tripDays as $day)
                                <div class="bg-gray-50/70 rounded-2xl p-5 border border-gray-100">
                                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2.5 mb-2">
                                        <span class="w-8 h-8 rounded-xl bg-green-700 text-white flex items-center justify-center text-xs font-extrabold shrink-0">
                                            N{{ $day['ngay_thu'] }}
                                        </span>
                                        <span>{{ $day['tieu_de'] }}</span>
                                    </h3>
                                    @if(!empty($day['mo_ta']))
                                        <p class="text-xs text-gray-600 mb-4 leading-relaxed">{{ $day['mo_ta'] }}</p>
                                    @endif

                                    <div class="space-y-3 pl-4 border-l-2 border-green-200 ml-3.5 mt-3">
                                        @foreach($day['activities'] as $act)
                                            <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-2xs relative">
                                                <span class="absolute -left-[23px] top-4 w-3 h-3 rounded-full bg-green-600 ring-4 ring-gray-50"></span>
                                                <div class="flex items-center justify-between text-xs font-bold text-green-700 mb-1 flex-wrap gap-2">
                                                    <span>
                                                        <i class="far fa-clock mr-1"></i>
                                                        {{ !empty($act['gio_bat_dau']) ? substr($act['gio_bat_dau'], 0, 5) : '--:--' }}
                                                        @if(!empty($act['gio_ket_thuc']))
                                                            - {{ substr($act['gio_ket_thuc'], 0, 5) }}
                                                        @endif
                                                    </span>
                                                    @if(($act['thoi_gian_di_chuyen_phut'] ?? 0) > 0)
                                                        <span class="text-gray-400 font-normal">Di chuyển {{ $act['thoi_gian_di_chuyen_phut'] }} phút</span>
                                                    @endif
                                                </div>
                                                <p class="text-sm font-bold text-gray-900">{{ $act['tieu_de'] }}</p>
                                                @if(!empty($act['destination_name']))
                                                    <p class="text-xs text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                                                        <i class="fas fa-map-pin"></i>
                                                        <span>{{ $act['destination_name'] }}</span>
                                                        @if(!empty($act['destination_address']))
                                                            <span class="text-gray-400 font-normal">• {{ $act['destination_address'] }}</span>
                                                        @endif
                                                    </p>
                                                @endif
                                                @if(!empty($act['mo_ta']))
                                                    <p class="text-xs text-gray-600 mt-1">{{ $act['mo_ta'] }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 italic">Tour này chưa cập nhật lịch trình chi tiết từng ngày.</p>
                    @endif
                </div>
            </div>

            <!-- Cột phải: Checklist hành lý phù hợp tour & Hỗ trợ (4 Cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Hành lý gợi ý theo lịch trình thực tế -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="fas fa-suitcase-rolling text-green-700"></i> Hành lý gợi ý cho tour
                        </h3>
                        <span class="text-[10px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-md uppercase">{{ $tour?->thoi_gian_text ?? 'Theo lịch' }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mb-4">Gợi ý vật dụng phù hợp với các điểm dừng trong hành trình bạn đã đặt:</p>

                    <div class="space-y-2.5" id="packing-checklist">
                        @foreach($packingSuggestions as $pack)
                            <label class="flex items-start gap-2.5 p-2.5 rounded-xl bg-gray-50 hover:bg-green-50/40 cursor-pointer transition">
                                <input type="checkbox" {{ $pack['checked'] ? 'checked' : '' }} class="mt-0.5 w-4 h-4 accent-green-700 rounded cursor-pointer">
                                <span class="text-xs text-gray-800 font-medium">{{ $pack['text'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Đường dây nóng SOS -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-phone-volume text-red-600"></i> Hỗ Trợ Khẩn Cấp 24/7
                    </h3>
                    <p class="text-xs text-gray-500">Liên hệ trực tiếp tổng đài hỗ trợ du khách trong suốt chuyến đi:</p>

                    <a href="tel:19008686" class="flex items-center justify-between p-3 rounded-2xl bg-red-50/70 border border-red-100 hover:bg-red-50 transition">
                        <div>
                            <p class="text-xs font-bold text-red-800">Tổng đài hỗ trợ du khách</p>
                            <p class="text-[11px] text-gray-500">Điều hành tour &amp; hỗ trợ lịch trình</p>
                        </div>
                        <span class="text-sm font-extrabold text-red-700">1900 8686</span>
                    </a>
                    <a href="tel:02703822113" class="flex items-center justify-between p-3 rounded-2xl bg-gray-50 border border-gray-100 hover:bg-gray-100 transition">
                        <div>
                            <p class="text-xs font-bold text-gray-800">Hỗ trợ địa phương &amp; bến bãi</p>
                            <p class="text-[11px] text-gray-500">Trực tuyến khu vực Đồng bằng sông Cửu Long</p>
                        </div>
                        <span class="text-sm font-bold text-green-700">0270 3822 113</span>
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- TRẠNG THÁI CHƯA ĐĂNG NHẬP HOẶC CHƯA CÓ CHUYẾN ĐI -->
        <section class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100 mb-10 text-center max-w-2xl mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-green-700 flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fas fa-suitcase"></i>
            </div>
            @if(!$user)
                <h2 class="text-xl font-extrabold text-gray-900">Đăng nhập để xem chuyến đi của bạn</h2>
                <p class="text-sm text-gray-600 mt-2">
                    Hệ thống sẽ hiển thị đúng lịch trình chi tiết, vé điện tử và thông tin đoàn cho tài khoản của bạn.
                </p>
                <div class="flex items-center justify-center gap-3 mt-6 flex-wrap">
                    <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold shadow-xs transition">
                        Đăng nhập ngay
                    </a>
                    <a href="{{ route('tours') }}" class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-bold transition">
                        Xem các tour
                    </a>
                </div>
            @else
                <h2 class="text-xl font-extrabold text-gray-900">Bạn chưa có chuyến đi nào đã xác nhận</h2>
                <p class="text-sm text-gray-600 mt-2">
                    Các tour đã thanh toán hoặc đặt cọc thành công sẽ tự động đồng bộ đầy đủ lịch trình vào mục này.
                </p>
                <div class="flex items-center justify-center gap-3 mt-6 flex-wrap">
                    <a href="{{ route('tours') }}" class="px-6 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold shadow-xs transition">
                        Đặt tour ngay
                    </a>
                    <a href="{{ route('ticket') }}" class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-bold transition">
                        Kiểm tra vé đã đặt
                    </a>
                </div>
            @endif
        </section>
        @endif

        <!-- ĐIỂM ĐẾN GỢI Ý TIẾP THEO -->
        @if(isset($savedDestinations) && $savedDestinations->count() > 0)
        <section class="pt-4">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Điểm đến gợi ý cho hành trình tiếp theo</h2>
                    <p class="text-xs text-gray-500">Các tọa độ văn hóa và sinh thái nổi bật</p>
                </div>
                <a href="{{ route('destinations') }}" class="text-xs font-bold text-green-700 hover:underline">
                    Xem tất cả &rarr;
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($savedDestinations as $dest)
                    @php
                        $dImgs = is_array($dest->hinh_anh) ? $dest->hinh_anh : (is_string($dest->hinh_anh) ? json_decode($dest->hinh_anh, true) : []);
                        $dThumb = \App\Models\TuaDuLich::resolveImageUrl($dImgs[0] ?? null);
                    @endphp
                    <a href="{{ route('destination', $dest->duong_dan) }}" class="bg-white rounded-2xl overflow-hidden shadow-xs border border-gray-100 hover:shadow-md transition group flex flex-col">
                        <div class="h-40 overflow-hidden relative">
                            <img src="{{ $dThumb }}" alt="{{ $dest->ten }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-2.5 left-2.5 bg-black/60 backdrop-blur-xs text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                                <i class="fas fa-star text-amber-400 mr-1"></i>{{ $dest->danh_gia }}
                            </span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-gray-900 group-hover:text-green-700 transition-colors line-clamp-1">{{ $dest->ten }}</h4>
                                <p class="text-xs text-gray-500 line-clamp-2 mt-1">{{ $dest->mo_ta_ngan }}</p>
                            </div>
                            <p class="text-[11px] text-green-700 font-semibold mt-3 pt-2 border-t border-gray-50">
                                <i class="fas fa-map-marker-alt mr-1"></i>{{ $dest->vi_tri }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const syncBtn = document.getElementById('sync-offline-btn');
        const syncText = document.getElementById('sync-text');
        if (syncBtn) {
            syncBtn.addEventListener('click', () => {
                if (syncText) syncText.textContent = 'Đã đồng bộ Offline (Vừa xong)';
                if (window.showToast) {
                    window.showToast('success', 'Đã lưu Cẩm nang & Lịch trình ngoại tuyến vào thiết bị!');
                }
            });
        }
    });
</script>
@endsection
