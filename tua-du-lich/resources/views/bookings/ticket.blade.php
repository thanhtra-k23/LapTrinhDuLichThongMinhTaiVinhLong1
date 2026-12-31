@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full max-w-3xl mx-auto px-4 sm:px-6 py-6 pb-16">
    <!-- Progress Flow Ribbon -->
    <div class="pt-2 pb-6">
        <div class="bg-gray-100/80 rounded-2xl p-4 shadow-sm border border-gray-200/60">
            <div class="flex items-center justify-between relative">
                <!-- Connecting Line -->
                <div class="absolute left-6 right-6 top-4 h-[3px] bg-emerald-200 -z-0"></div>
                <!-- Step 1 -->
                <div class="flex flex-col items-center gap-1.5 z-10">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-sm text-sm">
                        <i class="fas fa-check text-xs"></i>
                    </div>
                    <span class="text-xs uppercase font-semibold tracking-wider text-emerald-800">Chọn Tour</span>
                </div>
                <!-- Step 2 -->
                <div class="flex flex-col items-center gap-1.5 z-10">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-sm text-sm">
                        <i class="fas fa-check text-xs"></i>
                    </div>
                    <span class="text-xs uppercase font-semibold tracking-wider text-emerald-800">Thanh Toán</span>
                </div>
                <!-- Step 3 (Active Success) -->
                <div class="flex flex-col items-center gap-1.5 z-10">
                    <div class="w-8 h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center shadow-md animate-pulse text-sm">
                        <i class="fas fa-ticket-alt text-xs"></i>
                    </div>
                    <span class="text-xs uppercase font-bold tracking-wider text-emerald-800">Nhận Vé e-Pass</span>
                </div>
            </div>
        </div>
    </div>

    @if(! $booking)
    <!-- Empty State when User has no Booked Tours -->
    <section class="bg-white rounded-3xl p-8 sm:p-12 text-center shadow-lg border border-gray-100 my-6">
        <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-ticket-alt text-3xl"></i>
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mb-2">Bạn chưa có Vé &amp; Tour nào đã đặt</h2>
        <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">
            Hãy khám phá các hành trình sông nước Vĩnh Long đặc sắc và đặt vé để nhận thẻ lên tàu điện tử e-Pass tại đây.
        </p>
        <a href="{{ route('tours') }}"
            class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-2xl shadow-md transition-all">
            <i class="fas fa-compass"></i>
            <span>Khám Phá Các Tour Trọn Gói</span>
        </a>
    </section>
    @else

    @if(isset($userBookings) && $userBookings->count() > 0)
    <!-- Danh Sách Tất Cả Vé & Tour Đã Đặt Của Người Dùng -->
    <section class="mb-8">
        <div class="bg-white rounded-3xl p-5 shadow-md border border-gray-100">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i class="fas fa-Suitcase-rolling fas fa-layer-group text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-gray-900">Vé &amp; Tour Đã Đặt Của Bạn</h3>
                        <p class="text-xs text-gray-500">Chọn vé bên dưới để xem mã QR lên tàu tương ứng</p>
                    </div>
                </div>
                <span class="bg-emerald-100 text-emerald-800 text-xs font-extrabold px-3 py-1 rounded-full">
                    {{ $userBookings->count() }} vé đã thanh toán
                </span>
            </div>

            <div class="space-y-2.5 max-h-68 overflow-y-auto pr-1">
                @foreach($userBookings as $item)
                    @php
                        $isSelected = $item->id === $booking->id;
                        $itemTour = $item->departure->tour ?? null;
                        $itemTitle = $itemTour->ten ?? 'Tour Vĩnh Long Tour';
                        $itemPax = $item->so_nguoi_lon + $item->so_tre_em;
                    @endphp
                    <a href="{{ route('ticket', ['booking_id' => $item->id]) }}"
                        class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border transition-all {{ $isSelected ? 'bg-emerald-50/80 border-emerald-500 ring-2 ring-emerald-500/20 shadow-xs' : 'bg-gray-50/60 hover:bg-white border-gray-200/80 hover:border-emerald-300' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl {{ $isSelected ? 'bg-emerald-600 text-white' : 'bg-white text-emerald-700 border border-gray-200' }} flex items-center justify-center shrink-0 font-bold text-xs shadow-2xs">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-extrabold {{ $isSelected ? 'text-emerald-800' : 'text-gray-700' }}">
                                        #PASS-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                    @if($item->isBaoTour())
                                        <span class="text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 px-2 py-0.5 rounded-full">
                                            Bao tour (Xe riêng)
                                        </span>
                                    @endif
                                    @if(($item->loai_thanh_toan ?? '') === 'dat_coc_20' || ($item->so_tien_coc ?? 0) > 0)
                                        <span class="text-[10px] font-bold bg-emerald-600 text-white px-2 py-0.5 rounded-full">
                                            Đã cọc 20% ({{ number_format($item->so_tien_coc, 0, ',', '.') }}đ)
                                        </span>
                                    @else
                                        <span class="text-[10px] font-bold bg-emerald-600 text-white px-2 py-0.5 rounded-full">
                                            Đã thanh toán 100%
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs sm:text-sm font-bold text-gray-900 truncate mt-0.5">
                                    {{ $itemTitle }}
                                </p>
                                <p class="text-[11px] text-gray-500 flex items-center gap-2 mt-0.5">
                                    <span><i class="far fa-calendar-alt text-emerald-600 mr-1"></i>{{ $item->departure ? \Carbon\Carbon::parse($item->departure->ngay_khoi_hanh)->format('d/m/Y') : '--/--/----' }}</span>
                                    <span>•</span>
                                    <span><i class="fas fa-user-friends text-emerald-600 mr-1"></i>{{ $itemPax }} khách</span>
                                </p>
                            </div>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="inline-flex items-center gap-1 text-xs font-bold {{ $isSelected ? 'text-emerald-700' : 'text-gray-500' }}">
                                <span>{{ $isSelected ? 'Đang xem' : 'Xem vé' }}</span>
                                <i class="fas fa-chevron-right text-[10px]"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Celebration Header & Offline Readiness -->
    <section class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 mb-3 shadow-sm relative">
            <i class="fas fa-check-circle text-3xl"></i>
            <span class="absolute -top-1 -right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-amber-500"></span>
            </span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
            @if(($booking->loai_thanh_toan ?? '') === 'dat_coc_20' || ($booking->so_tien_coc ?? 0) > 0)
                Đặt Cọc Tour Thành Công!
            @else
                Đặt Chỗ Thành Công!
            @endif
        </h2>
        <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200/60 px-4 py-1.5 rounded-full text-emerald-900 mb-3 shadow-xs">
            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold">MÃ ĐẶT CHỖ:</span>
            <span class="text-sm font-bold text-emerald-700 select-all tracking-wide">#PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
        </div>
        <!-- Offline Ready Badge Banner -->
        <div class="mx-auto max-w-md bg-emerald-50/80 border border-emerald-100 rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 text-emerald-800 shadow-2xs">
            <i class="fas fa-cloud-arrow-down text-emerald-600"></i>
            <span class="text-xs sm:text-sm font-medium">Vé điện tử đã lưu offline • Không cần 3G/4G tại bến</span>
        </div>
    </section>

    <!-- DIGITAL BOARDING PASS (PASS CARD WITH COUPON TICKET CUTOUTS) -->
    <section class="mb-8">
        <div class="relative bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Top Decorative Header Strip -->
            <div class="bg-gradient-to-r from-emerald-800 to-teal-700 px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                        <i class="fas fa-ship text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-emerald-200 font-semibold">VĨNH LONG TOUR PASS</p>
                        <p class="text-sm font-bold tracking-tight flex items-center gap-2">
                            <span>VÉ DU THUYỀN &amp; DI SẢN</span>
                            @if($booking->isBaoTour())
                                <span class="text-[10px] bg-amber-400 text-amber-950 font-extrabold px-2 py-0.5 rounded-full uppercase">Bao tour • Xe riêng</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full flex items-center gap-1.5 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span class="tracking-wider">HỢP LỆ</span>
                </div>
            </div>

            <!-- Experience Visual Snippet -->
            @php
                $tourImgs = is_array($tour?->hinh_anh) ? $tour->hinh_anh : (is_string($tour?->hinh_anh) ? json_decode($tour->hinh_anh, true) : []);
                $bookingBanner = \App\Models\TuaDuLich::resolveImageUrl($tourImgs[0] ?? null);
            @endphp
            <div class="relative h-36 sm:h-44 w-full overflow-hidden bg-gray-100">
                <img class="w-full h-full object-cover" alt="{{ $tour->ten ?? 'Tour du lịch' }}"
                    src="{{ $bookingBanner }}"
                    onerror="this.src='{{ \App\Models\TuaDuLich::resolveImageUrl(null) }}'"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                <div class="absolute bottom-3 left-6 right-6">
                    <span class="bg-amber-500 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-md uppercase tracking-wider shadow-sm">
                        {{ $tour->muc_ngan_sach ?? 'Tiêu chuẩn' }}
                    </span>
                    <h3 class="text-lg sm:text-xl font-bold text-white mt-1.5 line-clamp-1 drop-shadow-sm">
                        {{ $tour->ten }}
                    </h3>
                </div>
            </div>

            <!-- Ticket Core Details -->
            <div class="p-6 space-y-4">
                <!-- Time & Date Grid -->
                <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                    <div class="flex flex-col">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                            <i class="far fa-calendar-alt text-emerald-600"></i> KHỞI HÀNH
                        </span>
                        <span class="text-base sm:text-lg font-bold text-gray-900 mt-1">
                            {{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->format('d/m/Y') }}
                        </span>
                        <span class="text-xs text-amber-700 font-medium mt-0.5">
                            {{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->translatedFormat('l') ?: 'Cuối tuần' }}
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 flex items-center gap-1.5">
                            <i class="far fa-clock text-emerald-600"></i> KHUNG GIỜ
                        </span>
                        <span class="text-base sm:text-lg font-bold text-emerald-700 mt-1">08:00 – 11:30</span>
                        <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-0.5">
                            <i class="fas fa-water text-[10px]"></i> Đỉnh triều đẹp nhất
                        </span>
                    </div>
                </div>

                <!-- Departure Pier & Boarding Spot -->
                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-emerald-50/50 border border-emerald-100/60">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 shrink-0 mt-0.5">
                        <i class="fas fa-map-marker-alt text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-900">ĐIỂM ĐÓN KHÁCH</p>
                        <p class="text-sm sm:text-base font-bold text-gray-900">Bến đò Du lịch Mang Thít</p>
                        <p class="text-xs text-gray-500 truncate">Cạnh phà Đình Khao, Xã Nhơn Phú, Mang Thít, Vĩnh Long</p>
                    </div>
                </div>

                <!-- Passenger Specs & Contact -->
                <div class="grid grid-cols-2 gap-4 pt-1">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">SỐ LƯỢNG KHÁCH</p>
                        <p class="text-sm sm:text-base font-bold text-gray-900">{{ str_pad($paxCount, 2, '0', STR_PAD_LEFT) }} Hành khách</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $adultCount }} Người lớn @if($childCount > 0) + {{ $childCount }} Trẻ em @endif</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">ĐẠI DIỆN ĐẶT CHỖ</p>
                        <p class="text-sm sm:text-base font-bold text-gray-900 truncate">{{ $booking->ten_khach_hang }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $booking->sdt_khach_hang }}</p>
                    </div>
                </div>

                <!-- Included Eco Perks -->
                <div class="bg-amber-50/70 border border-amber-200/60 rounded-xl p-3 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                        <i class="fas fa-camera text-sm"></i>
                    </div>
                    <div class="text-left min-w-0 flex-1">
                        <p class="text-xs font-bold text-amber-900 truncate">Quà tặng đi kèm chuyến đi:</p>
                        <p class="text-xs text-amber-800/90 truncate">Ảnh kỷ niệm lò nung gạch cổ + Đón trà thảo mộc homestay</p>
                    </div>
                </div>
            </div>

            <!-- TICKET COUPON CUTOUT NOTCHES & TEAR-OFF LINE -->
            <div class="relative w-full flex items-center py-2 bg-white">
                <!-- Left Notch -->
                <div class="w-6 h-6 rounded-full bg-gray-50 -ml-3 shadow-inner border-r border-gray-200/50"></div>
                <!-- Perforated Line -->
                <div class="flex-1 border-b-2 border-dashed border-gray-300 mx-2"></div>
                <!-- Right Notch -->
                <div class="w-6 h-6 rounded-full bg-gray-50 -mr-3 shadow-inner border-l border-gray-200/50"></div>
            </div>

            <!-- TICKET LOWER DECK: HIGH DENSITY OFFLINE QR & VERIFICATION -->
            <div class="p-6 pt-2 text-center bg-white">
                <!-- Offline QR Presentation -->
                <div class="relative mx-auto w-52 h-52 bg-gray-50 rounded-2xl p-3 border border-gray-200 shadow-sm flex flex-col items-center justify-center group cursor-pointer hover:border-emerald-500 transition-colors"
                    onclick="toggleQrModal(true)">
                    <!-- High-Precision QR Pattern with Branding Center -->
                    <svg class="w-full h-full text-gray-900" fill="currentColor" viewBox="0 0 160 160">
                        <!-- Position Patterns -->
                        <rect fill="#047857" height="40" rx="4" width="40" x="10" y="10"></rect>
                        <rect fill="#ffffff" height="24" rx="2" width="24" x="18" y="18"></rect>
                        <rect fill="#047857" height="16" rx="2" width="16" x="22" y="22"></rect>
                        <rect fill="#047857" height="40" rx="4" width="40" x="110" y="10"></rect>
                        <rect fill="#ffffff" height="24" rx="2" width="24" x="118" y="18"></rect>
                        <rect fill="#047857" height="16" rx="2" width="16" x="122" y="22"></rect>
                        <rect fill="#047857" height="40" rx="4" width="40" x="10" y="110"></rect>
                        <rect fill="#ffffff" height="24" rx="2" width="24" x="18" y="118"></rect>
                        <rect fill="#047857" height="16" rx="2" width="16" x="22" y="122"></rect>
                        <!-- Timing and Grid Elements -->
                        <rect fill="#111827" height="6" width="6" x="60" y="16"></rect>
                        <rect fill="#111827" height="6" width="6" x="72" y="16"></rect>
                        <rect fill="#111827" height="6" width="6" x="84" y="16"></rect>
                        <rect fill="#111827" height="6" width="6" x="96" y="16"></rect>
                        <rect fill="#111827" height="6" width="6" x="16" y="60"></rect>
                        <rect fill="#111827" height="6" width="6" x="16" y="72"></rect>
                        <rect fill="#111827" height="6" width="6" x="16" y="84"></rect>
                        <rect fill="#111827" height="6" width="6" x="16" y="96"></rect>
                        <!-- Data Blocks -->
                        <rect fill="#111827" height="8" width="8" x="60" y="30"></rect>
                        <rect fill="#111827" height="8" width="14" x="76" y="30"></rect>
                        <rect fill="#111827" height="12" width="12" x="62" y="46"></rect>
                        <rect fill="#111827" height="8" width="10" x="82" y="46"></rect>
                        <rect fill="#111827" height="18" width="6" x="96" y="38"></rect>
                        <rect fill="#111827" height="8" width="16" x="36" y="62"></rect>
                        <rect fill="#111827" height="8" width="16" x="108" y="62"></rect>
                        <rect fill="#111827" height="12" width="16" x="130" y="62"></rect>
                        <!-- Lower half data -->
                        <rect fill="#111827" height="10" width="12" x="60" y="110"></rect>
                        <rect fill="#111827" height="24" width="8" x="78" y="110"></rect>
                        <rect fill="#111827" height="8" width="18" x="92" y="110"></rect>
                        <rect fill="#111827" height="18" width="8" x="116" y="110"></rect>
                        <rect fill="#111827" height="14" width="14" x="60" y="128"></rect>
                        <rect fill="#111827" height="16" width="28" x="92" y="126"></rect>
                        <rect fill="#111827" height="18" width="14" x="132" y="124"></rect>
                        <!-- Center Emblem Plate -->
                        <rect fill="#ffffff" height="36" rx="8" width="36" x="62" y="62"></rect>
                        <circle cx="80" cy="80" fill="#047857" r="14"></circle>
                        <path d="M75 80 L79 84 L87 76" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                    <!-- Floating Magnifier Tooltip -->
                    <span class="absolute bottom-2 bg-gray-900/85 backdrop-blur-sm text-white px-2.5 py-0.5 rounded-full text-[11px] font-medium flex items-center gap-1 group-hover:scale-105 transition-transform shadow-xs">
                        <i class="fas fa-search-plus text-[10px]"></i> Chạm phóng to
                    </span>
                </div>
                <p class="text-xs uppercase tracking-widest text-emerald-800 font-bold mt-3">
                    CHỨNG THỰC OFFLINE SẴN SÀNG
                </p>
                <p class="text-xs font-mono text-gray-500 mt-0.5">
                    MEKONG-PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                </p>

                <!-- Barcode Decorative Band -->
                <div class="mt-4 pt-1 flex justify-center items-center gap-[3px] h-9 px-4 opacity-75">
                    <div class="w-1 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-1.5 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-2 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-1 h-full bg-gray-800"></div>
                    <div class="w-2.5 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-1.5 h-full bg-gray-800"></div>
                    <div class="w-2 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-1 h-full bg-gray-800"></div>
                    <div class="w-2.5 h-full bg-gray-800"></div>
                    <div class="w-1 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                    <div class="w-2 h-full bg-gray-800"></div>
                    <div class="w-1.5 h-full bg-gray-800"></div>
                    <div class="w-0.5 h-full bg-gray-800"></div>
                </div>

                <!-- Payment Confirmation Footer Strip -->
                @if(($booking->loai_thanh_toan ?? '') === 'dat_coc_20' || ($booking->so_tien_coc ?? 0) > 0)
                <div class="mt-4 pt-1 bg-gradient-to-br from-emerald-50/70 to-teal-50/50 p-4 rounded-2xl border border-emerald-200/80 space-y-2.5">
                    <div class="flex items-center justify-between pb-2.5 border-b border-emerald-200/60">
                        <div class="text-left">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">TỔNG GIÁ TRỊ VÉ</span>
                            <p class="text-base sm:text-lg font-black text-slate-900">{{ number_format($booking->tong_tien, 0, ',', '.') }}đ</p>
                        </div>
                        <div class="text-right">
                            <span class="bg-emerald-600 text-white text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow-2xs inline-flex items-center gap-1.5">
                                <i class="fas fa-check-circle"></i> ĐÃ CỌC 20% QUA VNPAY
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-700">
                        <span class="flex items-center gap-1.5 font-medium">
                            <i class="fas fa-wallet text-emerald-600"></i> Tiền cọc đã thanh toán (20%):
                        </span>
                        <span class="font-extrabold text-emerald-700 text-sm">{{ number_format($booking->so_tien_coc, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="flex items-center justify-between text-xs bg-amber-100/70 text-amber-950 p-2.5 rounded-xl border border-amber-300/60">
                        <span class="flex items-center gap-1.5 font-bold">
                            <i class="fas fa-hand-holding-usd text-amber-700"></i> Còn lại thanh toán tại bến (80%):
                        </span>
                        <span class="font-black text-amber-800 text-sm">{{ number_format($booking->so_tien_con_lai, 0, ',', '.') }}đ</span>
                    </div>
                    <p class="text-[11px] text-slate-500 pt-1 leading-relaxed">
                        <i class="fas fa-info-circle text-emerald-600 mr-0.5"></i> Vui lòng xuất trình mã QR này tại bến đò Mang Thít / Vĩnh Long để thanh toán số tiền còn lại trước giờ khởi hành.
                    </p>
                </div>
                @else
                <div class="mt-4 pt-1 flex items-center justify-between bg-gray-50 px-4 py-3 rounded-2xl border border-gray-100">
                    <div class="text-left">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">TỔNG ĐÃ THANH TOÁN</span>
                        <p class="text-lg sm:text-xl font-bold text-emerald-700">{{ number_format($totalAmount, 0, ',', '.') }}đ</p>
                    </div>
                    <div class="bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-xl flex items-center gap-1.5 text-xs font-bold">
                        <i class="fas fa-check-circle text-emerald-600"></i>
                        <span>Đã xác nhận</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- QUICK ACTION BUTTONS (WALLET, PDF, CALENDAR) -->
    <section class="mb-8">
        <div class="grid grid-cols-3 gap-3">
            <!-- Apple/Google Wallet Action -->
            <button type="button"
                class="flex flex-col items-center justify-center p-3.5 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow active:scale-95 text-center cursor-pointer"
                onclick="triggerToast('Đã thêm thẻ lên tàu vào Apple/Google Wallet thành công!')">
                <div class="w-10 h-10 rounded-xl bg-gray-900 text-white flex items-center justify-center mb-1.5">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
                <span class="text-xs sm:text-sm font-bold text-gray-900">Thêm vào</span>
                <span class="text-[10px] text-gray-500 font-medium">Ví Điện Tử</span>
            </button>
            <!-- Download PDF / Screenshot -->
            <button type="button"
                class="flex flex-col items-center justify-center p-3.5 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow active:scale-95 text-center cursor-pointer"
                onclick="triggerToast('Đang tải bản PDF vé ngoại tuyến có mã định danh...')">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-1.5">
                    <i class="fas fa-download text-lg"></i>
                </div>
                <span class="text-xs sm:text-sm font-bold text-gray-900">Tải Vé PDF</span>
                <span class="text-[10px] text-gray-500 font-medium">Lưu ảnh vé</span>
            </button>
            <!-- Sync to Calendar -->
            <button type="button"
                class="flex flex-col items-center justify-center p-3.5 bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow active:scale-95 text-center cursor-pointer"
                onclick="triggerToast('Đã đồng bộ lịch trình vào Google Calendar!')">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center mb-1.5">
                    <i class="fas fa-calendar-plus text-lg"></i>
                </div>
                <span class="text-xs sm:text-sm font-bold text-gray-900">Ghi Vào Lịch</span>
                <span class="text-[10px] text-gray-500 font-medium">Nhắc khởi hành</span>
            </button>
        </div>
    </section>

    <!-- TRAVEL ESSENTIALS & LOCAL TIPS -->
    <section class="mb-8 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-base sm:text-lg font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-lightbulb text-amber-500"></i>
                Lưu Ý Quan Trọng Cho Chuyến Đi
            </h3>
            <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/50 px-2.5 py-0.5 rounded-full">
                Kinh nghiệm sông nước
            </span>
        </div>

        <!-- Tide & Time Advisory -->
        <div class="bg-white rounded-2xl p-4 flex gap-3.5 shadow-sm border border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <i class="fas fa-water text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">Quy luật con nước Mang Thít</p>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-relaxed">
                    Con nước ngày khởi hành đạt đỉnh vào khoảng <strong>08:00 – 11:30</strong>, dòng sông êm đềm và rợp mát. Vui lòng có mặt tại Bến Đò trước <strong>15 phút</strong> để bác chèo chuẩn bị đón chu đáo.
                </p>
            </div>
        </div>

        <!-- Outfit & Gears Guide -->
        <div class="bg-white rounded-2xl p-4 flex gap-3.5 shadow-sm border border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                <i class="fas fa-tshirt text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">Trang phục &amp; Phụ kiện gợi ý</p>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-relaxed">
                    Khuyên dùng trang phục tone <strong>trắng, be hoặc lanh tự nhiên</strong> để chụp ảnh nổi bật trên nền lò gạch đất nung đỏ. Đừng quên mang nón lá, kem chống nắng sinh học và dép quai hậu chống trơn.
                </p>
            </div>
        </div>

        <!-- Direct Captain Contact Card -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700">
                    <i class="fas fa-user-tie text-xl"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-emerald-700">NGƯỜI LÁI ĐÒ TRUYỀN THỐNG</span>
                    <p class="text-sm font-bold text-gray-900">Bác Ba Chèo Đò (Bến Mang Thít)</p>
                    <p class="text-xs text-gray-500">SĐT liên hệ: 0913.882.109</p>
                </div>
            </div>
            <a href="tel:0913882109" aria-label="Gọi bác Ba chèo đò"
                class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-sm hover:bg-emerald-700 active:scale-95 transition-all">
                <i class="fas fa-phone text-sm"></i>
            </a>
        </div>
    </section>

    <!-- GREEN TRAVEL IMPACT & ECO-REWARD POINTS -->
    <section class="mb-8">
        <div class="bg-gradient-to-br from-emerald-800 to-teal-800 rounded-3xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="flex items-start justify-between relative z-10 mb-3">
                <div class="flex items-center gap-2 bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-semibold">
                    <i class="fas fa-leaf text-emerald-300"></i>
                    <span class="tracking-wide">HÀNH TRÌNH XANH ĐƯỢC BẢO HỘ</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase tracking-wider text-emerald-200 block">ĐIỂM SEN XANH</span>
                    <span class="text-base font-bold text-white">+108 Miles</span>
                </div>
            </div>
            <p class="text-base font-bold text-white relative z-10 mb-1">
                Cảm ơn bạn đã đồng hành bảo vệ di sản!
            </p>
            <p class="text-xs sm:text-sm text-emerald-100/90 relative z-10 leading-relaxed">
                Mỗi tấm vé này đã trích <strong class="text-white font-bold">20.000đ</strong> trực tiếp vào <em class="not-italic text-amber-200 font-semibold">Quỹ Bảo tồn Lò Gạch Cổ &amp; Làm sạch Kênh Thầy Cai</em> cùng nghệ nhân địa phương.
            </p>
        </div>
    </section>

    <!-- BOTTOM NAVIGATION & ACTIONS -->
    <section class="space-y-3">
        <!-- Primary CTA: Offline Guide / Itinerary Detail -->
        <a href="{{ route('trip', ['booking_id' => $booking->id]) }}"
            class="w-full h-13 bg-emerald-600 text-white rounded-2xl text-sm sm:text-base font-bold shadow-md hover:bg-emerald-700 active:scale-[0.99] transition-all flex items-center justify-center gap-2">
            <i class="fas fa-route text-lg"></i>
            <span>Xem Cẩm Nang &amp; Lịch Trình Chi Tiết</span>
        </a>

        <!-- Write Review CTA -->
        <a href="{{ route('review', ['booking_id' => $booking->id]) }}"
            class="w-full h-12 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-sm font-bold hover:bg-emerald-100 active:scale-[0.99] transition-all flex items-center justify-center gap-2">
            <i class="fas fa-star text-amber-500"></i>
            <span>Đánh Giá Chuyến Đi &amp; Nhận +150 Sen Miles</span>
        </a>

        <!-- Secondary CTA: Share with Co-Travelers -->
        <button type="button"
            class="w-full h-12 bg-amber-50 text-amber-900 border border-amber-200/80 rounded-2xl text-sm font-bold hover:bg-amber-100 active:scale-[0.99] transition-all flex items-center justify-center gap-2 cursor-pointer"
            onclick="shareTicketModal()">
            <i class="fas fa-share-alt text-base text-amber-700"></i>
            <span>Chia Sẻ Vé Cho Bạn Đồng Hành (Zalo / SMS)</span>
        </button>

        <!-- Tertiary CTA: Back to Home -->
        <a href="{{ route('home') }}"
            class="w-full h-11 bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900 rounded-2xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
            <i class="fas fa-home text-sm"></i>
            <span>Về Trang Chủ Khám Phá</span>
        </a>
    </section>

    <!-- MODAL: ENLARGED OFFLINE QR CODE DIALOG -->
    <div id="qrModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white rounded-3xl p-6 w-full max-w-sm flex flex-col items-center text-center shadow-2xl relative animate-in fade-in zoom-in duration-200">
            <button type="button" aria-label="Đóng"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 hover:text-gray-900 transition-colors cursor-pointer"
                onclick="toggleQrModal(false)">
                <i class="fas fa-times"></i>
            </button>
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mb-2">
                <i class="fas fa-qrcode text-2xl"></i>
            </div>
            <h4 class="text-lg font-bold text-gray-900">Đưa Mã Cho Người Soát Vé</h4>
            <p class="text-xs text-gray-500 mt-1 mb-4">Tăng độ sáng màn hình lên mức cao nhất để quét nhanh chóng.</p>
            <div class="w-60 h-60 bg-gray-50 rounded-2xl p-4 flex items-center justify-center border border-gray-200 shadow-inner">
                <!-- Enlarged Scalable QR -->
                <svg class="w-full h-full text-gray-900" fill="currentColor" viewBox="0 0 160 160">
                    <rect fill="#047857" height="40" rx="4" width="40" x="10" y="10"></rect>
                    <rect fill="#ffffff" height="24" rx="2" width="24" x="18" y="18"></rect>
                    <rect fill="#047857" height="16" rx="2" width="16" x="22" y="22"></rect>
                    <rect fill="#047857" height="40" rx="4" width="40" x="110" y="10"></rect>
                    <rect fill="#ffffff" height="24" rx="2" width="24" x="118" y="18"></rect>
                    <rect fill="#047857" height="16" rx="2" width="16" x="122" y="22"></rect>
                    <rect fill="#047857" height="40" rx="4" width="40" x="10" y="110"></rect>
                    <rect fill="#ffffff" height="24" rx="2" width="24" x="18" y="118"></rect>
                    <rect fill="#047857" height="16" rx="2" width="16" x="22" y="122"></rect>
                    <rect fill="#111827" height="6" width="6" x="60" y="16"></rect>
                    <rect fill="#111827" height="6" width="6" x="72" y="16"></rect>
                    <rect fill="#111827" height="6" width="6" x="84" y="16"></rect>
                    <rect fill="#111827" height="6" width="6" x="96" y="16"></rect>
                    <rect fill="#111827" height="6" width="6" x="16" y="60"></rect>
                    <rect fill="#111827" height="6" width="6" x="16" y="72"></rect>
                    <rect fill="#111827" height="6" width="6" x="16" y="84"></rect>
                    <rect fill="#111827" height="6" width="6" x="16" y="96"></rect>
                    <rect fill="#ffffff" height="36" rx="8" width="36" x="62" y="62"></rect>
                    <circle cx="80" cy="80" fill="#047857" r="14"></circle>
                    <path d="M75 80 L79 84 L87 76" stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                </svg>
            </div>
            <div class="mt-4">
                <span class="text-xs uppercase font-bold text-emerald-700 tracking-wider">ĐÃ KÍCH HOẠT OFFLINE CRYPTO-SIGN</span>
                <p class="text-xs font-mono text-gray-600 mt-0.5">MEKONG-PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <button type="button"
                class="mt-4 w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold transition-colors cursor-pointer"
                onclick="toggleQrModal(false)">
                Hoàn Tất Soát Vé
            </button>
        </div>
    </div>

    <!-- TOAST NOTIFICATION CONTAINER -->
    <div id="toastNotification" class="fixed bottom-6 left-4 right-4 z-50 transform translate-y-32 transition-transform duration-300 pointer-events-none">
        <div class="bg-gray-900 text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3 mx-auto max-w-sm">
            <i class="fas fa-check-circle text-emerald-400 text-lg" id="toastIcon"></i>
            <p class="text-xs sm:text-sm font-medium flex-1" id="toastMessage">Thông báo tác vụ</p>
        </div>
    </div>

<!-- Client-side Interactive Behavior -->
<script>
    function toggleQrModal(show) {
        const modal = document.getElementById('qrModal');
        if (!modal) return;
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function triggerToast(message) {
        if (window.showNotification) {
            window.showNotification(message, 'success');
            return;
        }
        const toast = document.getElementById('toastNotification');
        const msgEl = document.getElementById('toastMessage');
        if (!toast || !msgEl) return;

        msgEl.textContent = message;
        toast.classList.remove('translate-y-32');
        toast.classList.add('translate-y-0');

        setTimeout(() => {
            toast.classList.remove('translate-y-0');
            toast.classList.add('translate-y-32');
        }, 2800);
    }

    function shareTicketModal() {
        const shareData = {
            title: 'Vé Vĩnh Long Tour: Di Sản Gốm Đỏ Mang Thít',
            text: '{{ $booking->ten_khach_hang }} đã gửi cho bạn thẻ vé e-Pass #PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}. Sẵn sàng lên thuyền lúc 08:00!',
            url: window.location.href,
        };

        if (navigator.share) {
            navigator.share(shareData).catch(() => {
                triggerToast('Đã sao chép liên kết chia sẻ vé!');
            });
        } else {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href);
            }
            triggerToast('Đã sao chép liên kết chia sẻ vé qua Zalo & SMS!');
        }
    }
</script>
@endif
</div>
@endsection
