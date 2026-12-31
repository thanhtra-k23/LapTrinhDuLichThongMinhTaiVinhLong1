@extends('layouts.app')

@section('content')
<div class="w-full bg-[#f8fafc] min-h-screen py-8 pb-36">
    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Progress Stepper (Modern Emerald Glowing Steps) -->
        <div class="mb-8">
            <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100 max-w-3xl mx-auto">
                <div class="flex items-center justify-between relative">
                    <!-- Background Connector Bar -->
                    <div class="absolute left-8 right-8 top-1/2 -translate-y-1/2 h-[3px] bg-slate-100 -z-0">
                        <div class="h-full bg-gradient-to-r from-emerald-600 to-teal-500 transition-all duration-500" style="width: 50%;"></div>
                    </div>

                    <!-- Step 1: Complete -->
                    <div class="flex flex-col items-center gap-1.5 z-10">
                        <a href="{{ route('tour', $tour->duong_dan) }}" class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm shadow-sm hover:scale-105 transition-transform" title="Quay lại chi tiết tour">
                            <i class="fas fa-check text-xs"></i>
                        </a>
                        <span class="text-xs font-semibold text-slate-600">Chọn Tour</span>
                    </div>

                    <!-- Step 2: Active -->
                    <div class="flex flex-col items-center gap-1.5 z-10">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-700 to-teal-600 text-white flex items-center justify-center font-bold text-sm shadow-md ring-4 ring-emerald-100 animate-pulse">
                            <span>2</span>
                        </div>
                        <span class="text-xs font-bold text-emerald-800">Đặt Vé & Thanh Toán</span>
                    </div>

                    <!-- Step 3: Upcoming -->
                    <div class="flex flex-col items-center gap-1.5 z-10">
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center font-bold text-sm">
                            <span>3</span>
                        </div>
                        <span class="text-xs font-medium text-slate-400">Nhận Vé e-Pass</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Checkout Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- ================= LEFT COLUMN: TÓM TẮT HÀNH TRÌNH & ĐỔI NGÀY ================= -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">

                <!-- Tour Overview Card -->
                <div class="bg-white rounded-3xl p-6 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden relative">
                    <!-- Subtle Background Accent Glow -->
                    <div class="absolute -top-12 -right-12 w-40 h-40 bg-emerald-100/60 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="flex gap-4">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden shrink-0 relative bg-slate-100 shadow-inner">
                            @php
                                $tourImages = is_array($tour->hinh_anh) ? $tour->hinh_anh : (is_string($tour->hinh_anh) ? json_decode($tour->hinh_anh, true) : []);
                                $tourThumb = \App\Models\TuaDuLich::resolveImageUrl($tourImages[0] ?? null);
                            @endphp
                            <img class="w-full h-full object-cover" src="{{ $tourThumb }}" alt="{{ $tour->ten }}"/>
                            <span class="absolute top-2 left-2 bg-emerald-800/90 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                                {{ $tour->muc_ngan_sach ?? 'Tiêu chuẩn' }}
                            </span>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                    <i class="fas fa-clock text-[10px]"></i> {{ $tour->thoi_gian_text }}
                                </span>
                                @if(($hinhThucDat ?? 'ghep_doan') === 'bao_tour')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-amber-800 bg-amber-100 px-2 py-0.5 rounded-md">
                                        <i class="fas fa-bus text-[10px]"></i> Bao trọn tour (Xe riêng {{ $seatCount ?? $departure->tong_so_cho }} chỗ)
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-snug line-clamp-2 hover:text-emerald-700 transition-colors">
                                <a href="{{ route('tour', $tour->duong_dan) }}">{{ $tour->ten }}</a>
                            </h2>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-1 flex items-center gap-1">
                                <i class="fas fa-map-marker-alt text-rose-500 text-[11px]"></i> Vĩnh Long • Miền Tây Sông Nước
                            </p>
                        </div>
                    </div>

                    <!-- Departure Date & Change Date Box -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="bg-gradient-to-br from-emerald-50/80 to-teal-50/50 rounded-2xl p-4 border border-emerald-100/80">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <i class="far fa-calendar-check text-base"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-800">Ngày khởi hành</p>
                                        <p class="text-sm font-bold text-slate-900 truncate" id="display-departure-date">
                                            {{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->isoFormat('dddd, DD/MM/YYYY') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Change Date Button -->
                                <button type="button" onclick="toggleDateSelector()" id="btn-toggle-date-selector"
                                    class="shrink-0 px-3 py-1.5 bg-white hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl text-xs font-bold shadow-sm border border-emerald-200 transition-all flex items-center gap-1.5 cursor-pointer">
                                    <i class="fas fa-calendar-alt text-[11px]"></i>
                                    <span>Đổi ngày</span>
                                </button>
                            </div>

                            <!-- Interactive Date Selector Drawer -->
                            <div id="date-selector-drawer" class="hidden mt-4 pt-3 border-t border-emerald-200/60 space-y-3">
                                <p class="text-xs font-bold text-slate-700 flex items-center justify-between">
                                    <span>Chọn ngày khởi hành khác:</span>
                                    <button type="button" onclick="toggleDateSelector()" class="text-slate-400 hover:text-slate-600 text-xs">
                                        <i class="fas fa-times"></i> Đóng
                                    </button>
                                </p>

                                @if(isset($allDepartures) && $allDepartures->count() > 0)
                                <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                    @foreach($allDepartures as $dep)
                                    @php
                                        $isCurrent = $departure->id && $dep->id === $departure->id;
                                        $isBaoMode = ($hinhThucDat ?? 'ghep_doan') === 'bao_tour';
                                        $canSelectInMode = $isBaoMode ? $dep->isFullyEmpty() : ($dep->so_cho_trong > 0 && $dep->trang_thai === 'available');
                                    @endphp
                                    <div @if($canSelectInMode) onclick="selectDepartureDate('{{ $dep->id }}', '{{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format('Y-m-d') }}', '{{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->isoFormat('dddd, DD/MM/YYYY') }}', {{ $dep->so_cho_trong }})" @endif
                                        class="p-2.5 rounded-xl border {{ $isCurrent ? 'border-emerald-500 bg-white shadow-sm ring-1 ring-emerald-500/30' : ($canSelectInMode ? 'border-slate-200 bg-white/70 hover:bg-white hover:border-emerald-300' : 'border-slate-200 bg-slate-100/80 opacity-60 cursor-not-allowed') }} flex items-center justify-between {{ $canSelectInMode ? 'cursor-pointer' : 'cursor-not-allowed' }} transition-all">
                                        <div class="flex items-center gap-2">
                                            <i class="far {{ $isCurrent ? 'fa-check-circle text-emerald-600 font-bold' : 'fa-circle text-slate-300' }} text-sm"></i>
                                            <div>
                                                <p class="text-xs font-bold text-slate-800">
                                                    {{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->format('d/m/Y') }}
                                                    <span class="text-[11px] font-normal text-slate-500">({{ \Carbon\Carbon::parse($dep->ngay_khoi_hanh)->isoFormat('dddd') }})</span>
                                                </p>
                                                @if($isBaoMode && !$dep->isFullyEmpty())
                                                    <p class="text-[10px] text-rose-600 font-medium">Đã có khách ghép (Không thể bao)</p>
                                                @else
                                                    <p class="text-[10px] text-emerald-700 font-medium">{{ $isBaoMode ? 'Trống 100% (' . $dep->tong_so_cho . ' chỗ)' : 'Còn ' . $dep->so_cho_trong . ' chỗ trống' }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-bold text-slate-700">{{ number_format($unitPrice, 0, ',', '.') }}đ</span>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                                @if(($hinhThucDat ?? 'ghep_doan') !== 'bao_tour')
                                <!-- Custom Date Picker (Tạm thời ẩn khi Bao tour vì chưa quản lý lịch xe) -->
                                <div class="pt-2 border-t border-emerald-100/60">
                                    <label class="text-[11px] font-semibold text-slate-600 block mb-1">Hoặc chọn một ngày khác theo yêu cầu:</label>
                                    <div class="flex items-center gap-2">
                                        <input type="date" id="custom-date-input" min="{{ date('Y-m-d') }}" value="{{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->format('Y-m-d') }}"
                                            class="w-full px-3 py-1.5 text-xs font-semibold text-slate-800 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                        <button type="button" onclick="applyCustomDate()"
                                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shrink-0 transition cursor-pointer">
                                            Áp dụng
                                        </button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Custom Itinerary Recap or Standard Inclusions -->
                    @if(isset($customItineraries) && count($customItineraries) > 0)
                    <div class="mt-5 pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fas fa-route text-emerald-600"></i>
                                Lịch trình thông minh đã cá nhân hóa
                            </h3>
                            <span class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">
                                {{ count($customItineraries) }} Ngày
                            </span>
                        </div>

                        <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                            @foreach($customItineraries as $day)
                            <div class="bg-slate-50/80 rounded-2xl p-3.5 border border-slate-100">
                                <h4 class="text-xs font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <span class="w-5 h-5 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-[10px] font-bold">
                                        N{{ $day['ngay_thu'] ?? '' }}
                                    </span>
                                    <span>{{ $day['tieu_de'] ?? ('Ngày '.($day['ngay_thu'] ?? '')) }}</span>
                                </h4>
                                <ul class="space-y-1.5 pl-6 border-l-2 border-emerald-200/70 ml-2.5 text-xs text-slate-600">
                                    @foreach(($day['activities'] ?? []) as $act)
                                    <li class="relative">
                                        <span class="absolute -left-[19px] top-1.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                                        <p class="font-medium text-slate-800 leading-snug">{{ $act['tieu_de'] ?? ($act['destination']['ten'] ?? 'Hoạt động tham quan') }}</p>
                                        @if(isset($act['destination']['ten']))
                                        <p class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                            <i class="fas fa-map-pin text-rose-400 text-[10px]"></i> {{ $act['destination']['ten'] }}
                                        </p>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <!-- Standard Tour Inclusions -->
                    <div class="mt-5 pt-4 border-t border-slate-100 space-y-2">
                        <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Dịch vụ trọn gói đã bao gồm:</p>
                        <div class="grid grid-cols-1 gap-2 text-xs text-slate-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
                                <span>Cano / Tàu du lịch đưa đón suốt tuyến</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
                                <span>Vé tham quan tất cả các điểm trong hành trình</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
                                <span>Hướng dẫn viên bản xứ Vĩnh Long nhiệt tình</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
                                <span>Bảo hiểm hành khách sông nước chuẩn quốc tế</span>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                <!-- Trust Guarantee Badge -->
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl p-4 border border-emerald-100/80 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-900">Cam Kết Chất Lượng 100%</p>
                        <p class="text-[11px] text-emerald-700">Được đồng hành bởi Sở Văn Hóa & Du Lịch Tỉnh Vĩnh Long</p>
                    </div>
                </div>

            </div>

            <!-- ================= RIGHT COLUMN: FORM ĐẶT CHỖ & THANH TOÁN ================= -->
            <div class="lg:col-span-7 space-y-6">

                @if(isset($addToBooking) && $addToBooking)
                    <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-emerald-800">
                                <i class="fas fa-plus-circle text-emerald-600"></i>
                                Đặt thêm vé vào đơn #PASS-{{ str_pad((string) $addToBooking->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="text-xs text-emerald-900">
                                Hiện tại đơn đã có <strong>{{ $addToBooking->so_nguoi_lon }} người lớn</strong>
                                @if($addToBooking->so_tre_em > 0) + <strong>{{ $addToBooking->so_tre_em }} trẻ em</strong>@endif
                                ({{ number_format($addToBooking->tong_tien, 0, ',', '.') }}đ). Chọn số vé cần đặt thêm bên dưới (còn tối đa {{ $departure->so_cho_trong }} chỗ).
                            </p>
                        </div>
                        <a href="{{ route('ticket', ['booking_id' => $addToBooking->id]) }}"
                            class="shrink-0 px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition text-center">
                            Xem đơn gốc
                        </a>
                    </div>
                @elseif(isset($existingBooking) && $existingBooking)
                    <div class="bg-amber-50 border border-amber-200 rounded-3xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-amber-800">
                                <i class="fas fa-exclamation-triangle text-amber-600"></i>
                                Bạn đã đặt ngày khởi hành này (#PASS-{{ str_pad((string) $existingBooking->id, 5, '0', STR_PAD_LEFT) }})
                            </span>
                            <p class="text-xs text-amber-950">
                                Đơn hiện tại đang có <strong>{{ $existingBooking->so_nguoi_lon + $existingBooking->so_tre_em }} vé</strong>. Nếu muốn đi thêm người, bạn nên <strong>đặt thêm vé vào đơn cũ</strong> thay vì tạo đơn trùng.
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2 shrink-0">
                            @if(!$existingBooking->isBaoTour() && ($departure->so_cho_trong ?? 0) > 0)
                                <a href="{{ route('checkout', ['tour_id' => $tour->id, 'add_to_booking_id' => $existingBooking->id]) }}"
                                    class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-xs transition">
                                    + Đặt thêm vé vào đơn này
                                </a>
                            @endif
                            <a href="{{ route('ticket', ['booking_id' => $existingBooking->id]) }}"
                                class="px-3.5 py-2 rounded-xl bg-white hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold transition">
                                Xem vé đã đặt
                            </a>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('ticket') }}" id="checkout-form" class="space-y-6">
                    @csrf
                    <!-- Hidden Form Inputs -->
                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                    @if(isset($addToBooking) && $addToBooking)
                        <input type="hidden" name="add_to_booking_id" value="{{ $addToBooking->id }}">
                    @endif
                    <input type="hidden" name="hinh_thuc_dat" value="{{ $hinhThucDat ?? 'ghep_doan' }}">
                    <input type="hidden" name="is_custom_date" id="form-is-custom-date" value="{{ !empty($isCustomDate) ? '1' : '0' }}">
                    <input type="hidden" name="seat_count" id="form-seat-count" value="{{ $seatCount ?? $departure->tong_so_cho ?? 16 }}">
                    <input type="hidden" name="phi_xe_rieng" value="{{ $travelFee ?? 0 }}">
                    <input type="hidden" name="unit_price_snapshot" value="{{ $unitPrice }}">
                    <input type="hidden" name="custom_itineraries_json" value="{{ $itinerariesJson ?? '' }}">
                    <input type="hidden" name="departure_id" id="form-departure-id" value="{{ $departure->id }}">
                    <input type="hidden" name="ngay_khoi_hanh" id="form-ngay-khoi-hanh" value="{{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->format('Y-m-d') }}">
                    <input type="hidden" name="adult_count" id="form-adult-count" value="{{ $paxCount ?? 1 }}">
                    <input type="hidden" name="child_count" id="form-child-count" value="0">
                    <input type="hidden" name="total_amount" id="form-total-amount" value="0">
                    <input type="hidden" name="loai_thanh_toan" id="form-loai-thanh-toan" value="toan_bo">
                    <input type="hidden" name="so_tien_coc" id="form-so-tien-coc" value="0">
                    <input type="hidden" name="so_tien_con_lai" id="form-so-tien-con-lai" value="0">
                    <input type="hidden" name="payment_method" id="form-payment-method" value="vnpay">

                    <!-- CARD 1: PHÂN LOẠI & SỐ LƯỢNG VÉ -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 space-y-5">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900">
                                    {{ isset($addToBooking) && $addToBooking ? '1. Số Vé Đặt Thêm Vào Đơn Cũ' : '1. Số Lượng Hành Khách' }}
                                </h3>
                                <p class="text-xs text-slate-500">
                                    @if(isset($addToBooking) && $addToBooking)
                                        Số vé bên dưới sẽ được cộng trực tiếp vào đơn #PASS-{{ str_pad((string) $addToBooking->id, 5, '0', STR_PAD_LEFT) }}
                                    @else
                                        {{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? 'Bao xe riêng tối đa ' . ($seatCount ?? $departure->tong_so_cho) . ' khách (tiền xe đã tính trọn gói)' : 'Giá vé được tự động nhân theo số lượng chọn' }}
                                    @endif
                                </p>
                            </div>
                            <span id="checkout-seats-badge" class="text-xs font-bold px-3 py-1 rounded-full {{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' }}">
                                {{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? 'Xe riêng ' . ($seatCount ?? $departure->tong_so_cho) . ' chỗ' : 'Còn ' . $departure->so_cho_trong . ' chỗ' }}
                            </span>
                        </div>

                        <!-- Ticket Row 1: Adult -->
                        <div class="flex items-center justify-between py-2">
                            <div>
                                <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="fas fa-user text-emerald-700 text-xs"></i>
                                    <span>Vé Người Lớn</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Từ 1m2 trở lên • <span class="font-bold text-emerald-700">{{ number_format($unitPrice, 0, ',', '.') }}đ</span> / khách
                                </p>
                            </div>

                            <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-2xl p-1.5">
                                <button type="button" onclick="adjustCount('adult', -1)" aria-label="Giảm vé người lớn"
                                    class="w-9 h-9 rounded-xl bg-white hover:bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-base shadow-sm transition active:scale-95 cursor-pointer">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="text-base font-extrabold text-slate-900 w-8 text-center" id="count-adult">{{ $paxCount ?? 1 }}</span>
                                <button type="button" onclick="adjustCount('adult', 1)" aria-label="Tăng vé người lớn"
                                    class="w-9 h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center font-bold text-base shadow-sm transition active:scale-95 cursor-pointer">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Ticket Row 2: Child -->
                        <div class="flex items-center justify-between py-2 pt-3 border-t border-slate-100">
                            <div>
                                <p class="text-sm font-bold text-slate-900 flex items-center gap-1.5">
                                    <i class="fas fa-child text-amber-500 text-xs"></i>
                                    <span>Vé Trẻ Em</span>
                                    <span class="text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 px-1.5 py-0.5 rounded-md uppercase">Ưu đãi</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Dưới 1m2 (kèm áo phao trẻ nhỏ &amp; suất ăn) • <span class="font-bold text-amber-600">195.000đ</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-2xl p-1.5">
                                <button type="button" onclick="adjustCount('child', -1)" aria-label="Giảm vé trẻ em"
                                    class="w-9 h-9 rounded-xl bg-white hover:bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-base shadow-sm transition active:scale-95 cursor-pointer">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="text-base font-extrabold text-slate-900 w-8 text-center" id="count-child">0</span>
                                <button type="button" onclick="adjustCount('child', 1)" aria-label="Tăng vé trẻ em"
                                    class="w-9 h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center font-bold text-base shadow-sm transition active:scale-95 cursor-pointer">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: TRẢI NGHIỆM CÁ NHÂN HÓA THÊM (ADD-ONS) -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 space-y-4">
                        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900">2. Dịch Vụ Trải Nghiệm Thêm</h3>
                                <p class="text-xs text-slate-500">Tùy chọn nâng tầm chuyến đi theo nhu cầu của bạn</p>
                            </div>
                            <span class="text-xs font-semibold text-emerald-700">Tùy chọn</span>
                        </div>

                        <!-- Addon 1 -->
                        <label class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 hover:bg-emerald-50/40 border border-slate-200/80 hover:border-emerald-300 transition-all cursor-pointer group">
                            <input type="checkbox" id="addon-photo" onchange="recalculateTotal()" checked
                                class="mt-1 w-5 h-5 rounded-lg text-emerald-600 focus:ring-emerald-500 border-slate-300 cursor-pointer">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-800 group-hover:text-emerald-800 transition-colors">
                                        Gói chụp ảnh kỷ niệm chuyến đi
                                    </span>
                                    <span class="text-xs font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-lg shrink-0">
                                        +150.000đ / đoàn
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Thợ ảnh địa phương đồng hành xuyên suốt hành trình, tặng 25 file ảnh gốc &amp; 5 ảnh chỉnh màu nghệ thuật.
                                </p>
                            </div>
                        </label>
                    </div>

                    @php
                        $currentUser = $user ?? request()->user() ?? auth()->user() ?? session('user');
                        if (! $currentUser && session('user_id')) {
                            $currentUser = \App\Models\User::find(session('user_id'));
                        }
                        if (! $currentUser && session('user_name')) {
                            $currentUser = \App\Models\User::where('ten', session('user_name'))->first();
                        }

                        $customerName = old('ten_khach_hang', $currentUser?->ten ?? '');
                        $customerPhone = old('sdt_khach_hang', $currentUser?->so_dien_thoai ?? '');
                        $customerEmail = old('email_khach_hang', $currentUser?->email ?? '');
                    @endphp

                    <!-- CARD 3: THÔNG TIN HÀNH KHÁCH / NGƯỜI LIÊN HỆ -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 space-y-4">
                        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2">
                                    <span>3. Thông Tin Người Đặt Vé</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        <i class="fas fa-shield-alt mr-1 text-[10px]"></i> Đã xác thực đăng nhập
                                    </span>
                                </h3>
                                <p class="text-xs text-slate-500">Thông tin vé điện tử e-Pass và mã QR check-in bến tàu</p>
                            </div>
                            @if($currentUser)
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full flex items-center gap-1.5 border border-emerald-200">
                                <i class="fas fa-check-circle text-xs"></i> Tự động đồng bộ
                            </span>
                            @endif
                        </div>

                        @if($currentUser)
                        <!-- Logged-in User Profile Banner -->
                        <div class="bg-gradient-to-r from-emerald-50/90 via-teal-50/60 to-slate-50 p-4 rounded-2xl border border-emerald-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-700 to-teal-600 text-white font-extrabold flex items-center justify-center shrink-0 shadow-md text-base">
                                    {{ mb_strtoupper(mb_substr($currentUser->ten ?: 'U', 0, 1, 'UTF-8'), 'UTF-8') }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $currentUser->ten }}</p>
                                        <span class="text-[10px] bg-emerald-600 text-white font-bold px-2 py-0.5 rounded-md uppercase tracking-wider">
                                            {{ $currentUser->vai_tro === 'admin' ? 'Quản trị' : 'Thành viên' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 truncate mt-0.5">
                                        <span>{{ $currentUser->email }}</span>
                                        @if(!empty($currentUser->so_dien_thoai))
                                            <span class="mx-1.5 text-slate-300">•</span>
                                            <span class="font-semibold text-emerald-700">{{ $currentUser->so_dien_thoai }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs text-emerald-700 font-semibold hidden sm:inline-flex items-center gap-1 shrink-0 bg-white/80 px-2.5 py-1 rounded-xl border border-emerald-200/60 shadow-2xs">
                                <i class="fas fa-magic text-[11px]"></i> Điền tự động
                            </span>
                        </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Họ và tên -->
                            <div>
                                <label for="ten_khach_hang" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Họ và tên người đại diện <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" name="ten_khach_hang" id="ten_khach_hang" required
                                        value="{{ $customerName }}"
                                        placeholder="Nhập họ và tên người đại diện nhận vé"
                                        class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none transition font-medium text-slate-900">
                                    <i class="fas fa-user absolute left-3.5 top-3 text-emerald-600 text-xs"></i>
                                </div>
                            </div>

                            <!-- Số điện thoại -->
                            <div>
                                <label for="sdt_khach_hang" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Số điện thoại (Zalo nhận vé) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="tel" name="sdt_khach_hang" id="sdt_khach_hang" required
                                        value="{{ $customerPhone }}"
                                        placeholder="VD: 0908 123 456"
                                        class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none transition font-medium text-slate-900">
                                    <i class="fas fa-phone absolute left-3.5 top-3 text-emerald-600 text-xs"></i>
                                </div>
                                @if(empty($customerPhone))
                                <p class="text-[10px] text-amber-600 mt-1 flex items-center gap-1 font-medium">
                                    <i class="fas fa-exclamation-circle"></i> Tài khoản của bạn chưa cập nhật SĐT, vui lòng nhập số điện thoại để nhận vé Zalo.
                                </p>
                                @endif
                            </div>

                            <!-- Email -->
                            <div class="sm:col-span-2">
                                <label for="email_khach_hang" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Email nhận vé điện tử <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="email" name="email_khach_hang" id="email_khach_hang" required
                                        value="{{ $customerEmail }}"
                                        placeholder="VD: email@example.com"
                                        class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none transition font-medium text-slate-900">
                                    <i class="fas fa-envelope absolute left-3.5 top-3 text-emerald-600 text-xs"></i>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Thông tin được tự động trích xuất từ tài khoản đăng nhập của bạn, bạn vẫn có thể chỉnh sửa nếu đặt vé hộ người thân.</p>
                            </div>

                            <!-- Ghi chú đặc biệt -->
                            <div class="sm:col-span-2">
                                <label for="ghi_chu" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Yêu cầu đặc biệt (Ăn chay, dị ứng, áo phao trẻ em...)
                                </label>
                                <div class="relative">
                                    <textarea name="ghi_chu" id="ghi_chu" rows="2"
                                        placeholder="VD: Đoàn có 1 người ăn chay, chuẩn bị áo phao size S cho trẻ nhỏ..."
                                        class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-slate-200 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 focus:outline-none transition resize-none"></textarea>
                                    <i class="fas fa-comment-dots absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 4: MÃ ƯU ĐÃI & PHƯƠNG THỨC THANH TOÁN -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 space-y-5">
                        <div class="pb-3 border-b border-slate-100">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900">4. Mã Giảm Giá & Phương Thức Thanh Toán</h3>
                            <p class="text-xs text-slate-500">Hỗ trợ thanh toán nhanh 24/7 qua cổng VNPAY an toàn</p>
                        </div>

                        <!-- Voucher Promo Field -->
                        <div class="bg-emerald-50/70 p-4 rounded-2xl border border-emerald-100">
                            <label class="block text-xs font-bold text-emerald-900 mb-1.5">Mã ưu đãi khuyến mại</label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <input type="text" id="voucher-code" value="MEKONGGREEN"
                                        class="w-full pl-9 pr-3 py-2 text-sm uppercase font-bold text-emerald-800 bg-white rounded-xl border border-emerald-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <i class="fas fa-tag absolute left-3 top-2.5 text-emerald-600 text-xs"></i>
                                </div>
                                <button type="button" onclick="toggleVoucher()" id="btn-voucher"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 cursor-pointer">
                                    <i class="fas fa-check-circle" id="voucher-btn-icon"></i>
                                    <span id="voucher-btn-text">Đã áp dụng</span>
                                </button>
                            </div>
                            <p class="text-xs text-emerald-700 font-medium mt-2 flex items-center gap-1.5" id="voucher-desc">
                                <i class="fas fa-gift text-emerald-600"></i>
                                <span>Giảm 50.000đ từ Quỹ khuyến khích du lịch xanh Vĩnh Long</span>
                            </p>
                        </div>

                        <!-- CHÍNH SÁCH ĐẶT CỌC 20% QUA VNPAY -->
                        <div class="bg-gradient-to-r from-emerald-50 via-teal-50 to-blue-50/70 p-4 sm:p-5 rounded-2xl border border-emerald-200/90 flex items-start gap-3.5 shadow-2xs">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-700 to-teal-600 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                                <i class="fas fa-hand-holding-usd text-lg"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-sm font-bold text-slate-900">Thanh Toán Đặt Cọc 20% Giữ Chỗ Qua VNPay</h4>
                                    <span class="text-[10px] bg-amber-500 text-white font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Mức thanh toán: 20%</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    Khi chọn phương thức <strong>VNPay-QR / Chuyển khoản VietQR</strong>, hệ thống sẽ chuyển trực tiếp sang cổng thanh toán VNPay với mức thu <strong>20% tiền cọc</strong> để đảm bảo giữ vé chắc chắn (tránh tình trạng hủy vé làm trống chỗ). <strong>80% số tiền còn lại</strong> quý khách sẽ thanh toán khi đến bến tàu Vĩnh Long.
                                </p>
                            </div>
                        </div>

                        <!-- Payment Method: VNPay Only -->
                        <div class="space-y-2.5 pt-2">
                            <label onclick="selectPaymentMethod('vnpay', this)"
                                class="payment-method-card flex items-center justify-between p-4 rounded-2xl bg-emerald-50/60 border-2 border-emerald-600 cursor-pointer transition-all shadow-xs">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-emerald-700 shadow-sm text-lg">
                                        <i class="fas fa-qrcode"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-bold text-slate-900">Thanh Toán Qua Cổng VNPay</span>
                                            <span class="bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Cổng thanh toán duy nhất</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Hỗ trợ VNPay-QR, ứng dụng ngân hàng, thẻ ATM nội địa &amp; Visa/Mastercard qua VNPay</p>
                                    </div>
                                </div>
                                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 payment-indicator">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- CARD 5: BIỂU PHÍ CHI TIẾT (ITEMIZED RECEIPT) -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.04)] border border-slate-100 space-y-3.5">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                            <span>Chi Tiết Biểu Phí Đặt Vé</span>
                            <span class="text-xs font-normal text-slate-500">Đã gồm thuế & phí phục vụ</span>
                        </h3>

                        <!-- Line 1: Adult -->
                        <div class="flex justify-between text-xs text-slate-600">
                            <span>Vé người lớn (<span id="receipt-adult-count">{{ $paxCount ?? 1 }}</span> x {{ number_format($unitPrice, 0, ',', '.') }}đ)</span>
                            <span class="font-bold text-slate-900" id="receipt-adult-total">{{ number_format($unitPrice * ($paxCount ?? 1), 0, ',', '.') }}đ</span>
                        </div>

                        @if(($travelFee ?? 0) === 0 && ($tour->phi_di_chuyen ?? 0) > 0)
                        <div class="flex justify-between text-[11px] text-slate-500 pl-2 border-l-2 border-emerald-300">
                            <span>Đã gồm tiền xe ({{ number_format($tour->phi_di_chuyen, 0, ',', '.') }}đ ÷ {{ $seatCount ?? $tour->so_cho_xe_chuan }} chỗ xe)</span>
                            <span class="font-semibold text-emerald-700">{{ number_format($tour->phiDiChuyenTheoCho($seatCount ?? $tour->so_cho_xe_chuan), 0, ',', '.') }}đ/khách</span>
                        </div>
                        @endif

                        @if(($travelFee ?? 0) > 0)
                        <!-- Line 1b: Transport Fee (Charged once per trip) -->
                        <div class="flex justify-between text-xs text-slate-600">
                            <span>{{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? 'Tiền xe riêng cả chuyến' : 'Tiền xe chung 1 chuyến' }} ({{ number_format($tour->quang_duong_tong_km, 1) }} km × {{ number_format($tour->don_gia_di_chuyen_km, 0, ',', '.') }}đ/km)</span>
                            <span class="font-bold text-slate-900" id="receipt-travel-fee">{{ number_format($travelFee, 0, ',', '.') }}đ</span>
                        </div>
                        @endif

                        @if(($hinhThucDat ?? 'ghep_doan') === 'bao_tour')
                        <div class="flex justify-between text-xs text-amber-800 bg-amber-50/70 px-2.5 py-1.5 rounded-xl border border-amber-200/70">
                            <span id="receipt-empty-seat-label">Phí giữ xe / bù ghế trống (sàn {{ $minSeatFloor ?? 1 }} chỗ)</span>
                            <span class="font-bold" id="receipt-empty-seat-fee">{{ number_format($emptySeatFee ?? 0, 0, ',', '.') }}đ</span>
                        </div>
                        @endif

                        <!-- Line 2: Child -->
                        <div class="flex justify-between text-xs text-slate-600">
                            <span>Vé trẻ em (<span id="receipt-child-count">0</span> x 195.000đ)</span>
                            <span class="font-bold text-slate-900" id="receipt-child-total">0đ</span>
                        </div>

                        <!-- Line 3: Addons -->
                        <div class="flex justify-between text-xs text-slate-600" id="receipt-addon-row">
                            <span>Dịch vụ thêm (<span id="receipt-addon-name">Gói chụp ảnh di sản</span>)</span>
                            <span class="font-bold text-slate-900" id="receipt-addon-total">150.000đ</span>
                        </div>

                        <!-- Line 4: Discount -->
                        <div class="flex justify-between text-xs text-emerald-700 font-semibold" id="receipt-discount-row">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-tag text-[10px]"></i> Ưu đãi mã MEKONGGREEN
                            </span>
                            <span id="receipt-discount-total">-50.000đ</span>
                        </div>

                        <!-- Line 5: River insurance -->
                        <div class="flex justify-between text-xs text-slate-500">
                            <span>Bảo hiểm hành khách đường thủy & Phí bến bãi</span>
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">MIỄN PHÍ</span>
                        </div>

                        <!-- Line 6: Deposit Row (Visible when deposit is active) -->
                        <div class="hidden bg-amber-50/90 p-3.5 rounded-2xl border border-amber-200/80 space-y-2" id="receipt-deposit-breakdown">
                            <div class="flex justify-between items-center text-xs text-amber-950 font-bold">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-check-circle text-amber-600"></i>
                                    Tiền đặt cọc giữ chỗ (20%):
                                </span>
                                <span class="font-extrabold text-amber-800 text-sm" id="receipt-deposit-amount">0đ</span>
                            </div>
                            <div class="flex justify-between items-center text-[11px] text-slate-600 pt-1 border-t border-amber-200/50">
                                <span>Số tiền còn lại thanh toán tại bến (80%):</span>
                                <span class="font-bold text-slate-800" id="receipt-remaining-amount">0đ</span>
                            </div>
                        </div>

                        <!-- Total Line -->
                        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between bg-slate-50/70 p-4 rounded-2xl">
                            <div>
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block" id="label-pay-now">Số Tiền Thanh Toán Ngay:</span>
                                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 leading-none mt-1" id="receipt-grand-total">
                                    0đ
                                </p>
                                <span class="text-[11px] text-slate-400 mt-1 block" id="receipt-gross-subtext">Tổng giá trị đơn: 0đ</span>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-800 bg-emerald-100/80 px-2.5 py-1 rounded-xl">
                                    <i class="fas fa-shield-alt text-emerald-600 text-[11px]"></i> Giá bảo đảm
                                </span>
                            </div>
                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- PERSISTENT CHECKOUT BAR (FLOATING AT BOTTOM ON ALL SCREENS) -->
    <aside class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-xl shadow-[0_-10px_30px_rgba(0,0,0,0.08)] py-4 z-40 border-t border-slate-200/80">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Price Display -->
                <div class="w-full sm:w-auto flex items-center justify-between sm:flex-col sm:items-start">
                    <span class="text-xs text-slate-500 font-medium" id="footer-label-total">Số tiền thanh toán ngay:</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-black text-emerald-700" id="footer-total">0đ</span>
                        <span class="text-xs font-semibold text-slate-400 line-through" id="footer-strikethrough-total">0đ</span>
                    </div>
                </div>

                <!-- Action Button & Trust -->
                <div class="w-full sm:w-auto flex items-center gap-4 sm:gap-6 justify-between sm:justify-end">
                    <div class="hidden md:flex items-center gap-3 text-slate-500 text-xs">
                        <span class="flex items-center gap-1 text-emerald-700 font-semibold">
                            <i class="fas fa-shield-alt text-[10px]"></i> Cổng VNPay 256-bit
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-undo text-emerald-600 text-[10px]"></i> Đổi ngày miễn phí
                        </span>
                    </div>

                    <button type="button" onclick="submitBookingForm()" id="btn-submit-booking"
                        class="w-full sm:w-auto px-8 sm:px-10 py-3.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-sm sm:text-base rounded-2xl shadow-lg shadow-emerald-600/25 active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span id="btn-submit-text">Xác Nhận & Hoàn Tất Đặt Tour</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </aside>

</div>

<!-- JAVASCRIPT CALCULATOR & EVENT HANDLERS -->
<script>
    const unitPrice = {{ $unitPrice }};
    const travelFee = {{ $travelFee ?? 0 }};
    const childPrice = 195000;
    const isBaoTour = {{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? 'true' : 'false' }};
    const guideFee = {{ (int) ($guideFee ?? 0) }};
    const emptySeatUnitFee = {{ (int) ($emptySeatUnitFee ?? 0) }};
    const privateMinFillRatio = {{ \App\Models\TuaDuLich::PRIVATE_MIN_FILL_RATIO }};
    let maxCapacitySeats = {{ ($hinhThucDat ?? 'ghep_doan') === 'bao_tour' ? max(1, (int) ($seatCount ?? 16)) : max(1, (int) ($departure->so_cho_trong ?: ($seatCount ?? 16))) }};
    let isVoucherApplied = true;

    // Toggle Date Selector Drawer
    function toggleDateSelector() {
        const drawer = document.getElementById('date-selector-drawer');
        if (!drawer) return;
        drawer.classList.toggle('hidden');
    }

    // Select Departure Date from List
    function selectDepartureDate(depId, dateStr, formattedDate, seatsRemaining) {
        document.getElementById('form-departure-id').value = depId;
        document.getElementById('form-is-custom-date').value = '0';
        document.getElementById('form-ngay-khoi-hanh').value = dateStr;
        document.getElementById('display-departure-date').innerText = formattedDate;
        const customInput = document.getElementById('custom-date-input');
        if (customInput) customInput.value = dateStr;
        if (seatsRemaining > 0) {
            maxCapacitySeats = seatsRemaining;
            document.getElementById('form-seat-count').value = seatsRemaining;
        }

        recalculateTotal();
        toggleDateSelector();
        showNotification('Đã đổi ngày khởi hành sang ' + formattedDate, 'success');
    }

    // Apply Custom Date
    function applyCustomDate() {
        // Tạm thời khóa tự chọn ngày riêng khi Bao tour (chưa quản lý lịch xe)
        if (isBaoTour) {
            showNotification('Bao trọn tour chỉ áp dụng cho lịch khởi hành có sẵn còn trống 100%.', 'error');
            return;
        }
        const input = document.getElementById('custom-date-input');
        if (!input || !input.value) return;
        const parts = input.value.split('-');
        if (parts.length === 3) {
            const dateObj = new Date(parts[0], parts[1] - 1, parts[2]);
            const options = { weekday: 'long', year: 'numeric', month: '2-digit', day: '2-digit' };
            const formatted = dateObj.toLocaleDateString('vi-VN', options);
            
            if (isBaoTour) {
                document.getElementById('form-departure-id').value = '';
                document.getElementById('form-is-custom-date').value = '1';
            }
            document.getElementById('form-ngay-khoi-hanh').value = input.value;
            document.getElementById('display-departure-date').innerText = formatted;
            toggleDateSelector();
            showNotification('Đã chọn ngày khởi hành mới: ' + formatted, 'success');
        }
    }

    // Adjust Passenger Count Stepper
    function adjustCount(type, delta) {
        const countEl = document.getElementById('count-' + type);
        if (!countEl) return;
        const otherEl = document.getElementById('count-' + (type === 'adult' ? 'child' : 'adult'));
        const otherCount = parseInt(otherEl?.innerText || '0', 10) || 0;
        let count = parseInt(countEl.innerText, 10) || 0;
        
        if (type === 'adult') {
            count = Math.max(1, count + delta); // Tối thiểu 1 người lớn
        } else {
            count = Math.max(0, count + delta); // Trẻ em tối thiểu 0
        }

        if (delta > 0 && (count + otherCount) > maxCapacitySeats) {
            showNotification('Số khách tối đa của xe này là ' + maxCapacitySeats + ' người.', 'error');
            return;
        }
        
        countEl.innerText = count;
        recalculateTotal();
    }

    // Recalculate Grand Total & Update All Receipt Elements
    function recalculateTotal() {
        const adultCount = parseInt(document.getElementById('count-adult').innerText, 10) || 1;
        const childCount = parseInt(document.getElementById('count-child').innerText, 10) || 0;

        const adultTotal = adultCount * unitPrice;
        const childTotal = childCount * childPrice;

        // Add-ons calculation
        let addonTotal = 0;
        let addonNames = [];
        
        const photoAddon = document.getElementById('addon-photo');
        if (photoAddon && photoAddon.checked) {
            addonTotal += 150000;
            addonNames.push('Chụp ảnh kỷ niệm');
        }

        // Voucher discount
        const discount = isVoucherApplied ? 50000 : 0;

        // Bao tour: tính thêm phí HDV riêng & bù ghế trống nếu tổng khách ít hơn mức sàn 60% của xe
        const totalPax = adultCount + childCount;
        const minSeatFloor = isBaoTour ? Math.max(1, Math.ceil(Math.max(1, maxCapacitySeats) * privateMinFillRatio)) : 0;
        const missingSeats = isBaoTour ? Math.max(0, minSeatFloor - totalPax) : 0;
        const emptySeatFee = missingSeats * emptySeatUnitFee;

        const grossTotal = adultTotal + travelFee + emptySeatFee + childTotal + addonTotal;
        const grandTotal = Math.max(0, grossTotal - discount);

        const formatMoney = num => new Intl.NumberFormat('vi-VN').format(num) + 'đ';
        const emptyLabelEl = document.getElementById('receipt-empty-seat-label');
        const emptyFeeEl = document.getElementById('receipt-empty-seat-fee');
        if (emptyLabelEl) {
            emptyLabelEl.innerText = missingSeats > 0
                ? `Phí giữ xe / bù ghế trống (thiếu ${missingSeats}/${minSeatFloor} chỗ sàn × ${formatMoney(emptySeatUnitFee)})`
                : `Phí giữ xe / bù ghế trống (đã đạt ≥ ${minSeatFloor} chỗ sàn)`;
        }
        if (emptyFeeEl) {
            emptyFeeEl.innerText = missingSeats > 0 ? formatMoney(emptySeatFee) : 'Miễn phí (0đ)';
        }

        // Update Hidden Inputs for Server Submission
        document.getElementById('form-adult-count').value = adultCount;
        document.getElementById('form-child-count').value = childCount;
        document.getElementById('form-total-amount').value = grandTotal;

        // Update Itemized Receipt
        document.getElementById('receipt-adult-count').innerText = adultCount;
        document.getElementById('receipt-adult-total').innerText = formatMoney(adultTotal);

        document.getElementById('receipt-child-count').innerText = childCount;
        document.getElementById('receipt-child-total').innerText = formatMoney(childTotal);

        const addonRow = document.getElementById('receipt-addon-row');
        if (addonRow) {
            if (addonTotal > 0) {
                addonRow.classList.remove('hidden');
                document.getElementById('receipt-addon-name').innerText = addonNames.join(' + ');
                document.getElementById('receipt-addon-total').innerText = formatMoney(addonTotal);
            } else {
                addonRow.classList.add('hidden');
            }
        }

        const discountRow = document.getElementById('receipt-discount-row');
        if (discountRow) {
            if (discount > 0) {
                discountRow.classList.remove('hidden');
                document.getElementById('receipt-discount-total').innerText = '-' + formatMoney(discount);
            } else {
                discountRow.classList.add('hidden');
            }
        }

        // Chỉ hỗ trợ thanh toán đặt cọc 20% qua VNPay
        document.getElementById('form-payment-method').value = 'vnpay';

        const depositAmount = Math.round(grandTotal * 0.20);
        const remainingAmount = grandTotal - depositAmount;
        const payNow = depositAmount;

        document.getElementById('form-loai-thanh-toan').value = 'dat_coc_20';
        document.getElementById('form-so-tien-coc').value = depositAmount;
        document.getElementById('form-so-tien-con-lai').value = remainingAmount;

        const depositBox = document.getElementById('receipt-deposit-breakdown');
        if (depositBox) {
            depositBox.classList.remove('hidden');
            document.getElementById('receipt-deposit-amount').innerText = formatMoney(depositAmount);
            document.getElementById('receipt-remaining-amount').innerText = formatMoney(remainingAmount);
        }

        const labelPayNow = document.getElementById('label-pay-now');
        if (labelPayNow) labelPayNow.innerText = 'Số Tiền Đặt Cọc Thanh Toán Ngay (20%):';

        const grossSubtext = document.getElementById('receipt-gross-subtext');
        if (grossSubtext) {
            grossSubtext.innerText = 'Tổng đơn: ' + formatMoney(grandTotal) + ' • Còn lại ' + formatMoney(remainingAmount) + ' trả tại bến';
        }

        const footerLabel = document.getElementById('footer-label-total');
        if (footerLabel) footerLabel.innerText = 'Đặt cọc VNPay (20%):';

        const footerStrike = document.getElementById('footer-strikethrough-total');
        if (footerStrike) footerStrike.innerText = 'Tổng: ' + formatMoney(grandTotal);

        const submitBtnText = document.getElementById('btn-submit-text');
        if (submitBtnText) {
            submitBtnText.innerText = 'Thanh Toán Cọc 20% Qua VNPay • ' + formatMoney(depositAmount);
        }

        // Grand Totals
        document.getElementById('receipt-grand-total').innerText = formatMoney(payNow);
        document.getElementById('footer-total').innerText = formatMoney(payNow);
    }

    // Toggle Voucher Promo Code
    function toggleVoucher() {
        isVoucherApplied = !isVoucherApplied;
        const btnText = document.getElementById('voucher-btn-text');
        const btnIcon = document.getElementById('voucher-btn-icon');
        const desc = document.getElementById('voucher-desc');
        const btn = document.getElementById('btn-voucher');

        if (isVoucherApplied) {
            btnText.innerText = 'Đã áp dụng';
            btnIcon.className = 'fas fa-check-circle';
            btn.className = 'px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 cursor-pointer';
            desc.innerHTML = '<i class="fas fa-gift text-emerald-600"></i><span>Giảm 50.000đ từ Quỹ khuyến khích du lịch xanh Vĩnh Long</span>';
        } else {
            btnText.innerText = 'Áp dụng';
            btnIcon.className = 'fas fa-plus-circle';
            btn.className = 'px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5 cursor-pointer';
            desc.innerHTML = '<span class="text-slate-400">Chưa áp dụng mã giảm giá</span>';
        }
        recalculateTotal();
    }

    // Select Payment Method (VNPay only)
    function selectPaymentMethod(method, cardEl) {
        document.getElementById('form-payment-method').value = 'vnpay';
        if (cardEl) {
            cardEl.className = 'payment-method-card flex items-center justify-between p-4 rounded-2xl bg-emerald-50/60 border-2 border-emerald-600 cursor-pointer transition-all shadow-xs';
        }
        recalculateTotal();
    }

    // Submit Booking Form with Validation
    function submitBookingForm() {
        const form = document.getElementById('checkout-form');
        const name = document.getElementById('ten_khach_hang').value.trim();
        const phone = document.getElementById('sdt_khach_hang').value.trim();
        const email = document.getElementById('email_khach_hang').value.trim();

        if (!name) {
            showNotification('Vui lòng nhập họ và tên người đặt vé!', 'error');
            document.getElementById('ten_khach_hang').focus();
            return;
        }

        if (!phone) {
            showNotification('Vui lòng nhập số điện thoại để nhận vé qua Zalo/SMS!', 'error');
            document.getElementById('sdt_khach_hang').focus();
            return;
        }

        if (!email) {
            showNotification('Vui lòng nhập email để nhận vé điện tử e-Pass!', 'error');
            document.getElementById('email_khach_hang').focus();
            return;
        }

        // Show loading on button & prevent double submit
        const btn = document.getElementById('btn-submit-booking');
        if (btn && btn.dataset.vlLoading === '1') {
            return;
        }
        if (window.setButtonLoading && btn) {
            window.setButtonLoading(btn, true, 'Đang xử lý đặt vé...');
        } else if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin text-sm"></i><span>Đang xử lý đặt vé...</span>';
        }

        form.submit();
    }

    // Initial Calculation on Page Ready
    document.addEventListener('DOMContentLoaded', function() {
        recalculateTotal();
    });
</script>
@endsection
