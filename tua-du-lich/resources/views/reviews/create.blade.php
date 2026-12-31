@extends('layouts.app')

@section('content')
@php
    $tour = $selectedTour ?? $booking?->departure?->tour;
    $departure = $booking?->departure;
    $tourImages = is_array($tour?->hinh_anh) ? $tour->hinh_anh : (is_string($tour?->hinh_anh) ? json_decode($tour->hinh_anh, true) : []);
    $tourThumb = \App\Models\TuaDuLich::resolveImageUrl($tourImages[0] ?? null);
    $paxCount = $booking ? ((int) $booking->so_nguoi_lon + (int) $booking->so_tre_em) : null;
    $destSummary = !empty($destinationNames)
        ? implode(' • ', array_slice($destinationNames, 0, 3)) . (count($destinationNames) > 3 ? ' (+' . (count($destinationNames) - 3) . ' điểm)' : '')
        : ($tour?->tom_tat ?: 'Miền Tây Sông Nước');
@endphp

<div class="w-full bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors">Trang chủ</a>
            <i class="fas fa-chevron-right text-[10px] text-gray-400"></i>
            <a href="{{ route('trip') }}" class="hover:text-emerald-700 transition-colors">Chuyến đi của tôi</a>
            @if($tour)
                <i class="fas fa-chevron-right text-[10px] text-gray-400"></i>
                <a href="{{ route('tour', $tour->duong_dan) }}" class="hover:text-emerald-700 transition-colors truncate max-w-[240px]">{{ $tour->ten }}</a>
            @endif
            <i class="fas fa-chevron-right text-[10px] text-gray-400"></i>
            <span class="font-bold text-emerald-700">Viết đánh giá</span>
        </nav>

        <!-- Hero Card -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-800 via-green-700 to-teal-700 text-white p-6 md:p-8 shadow-lg">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-sm text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-star text-amber-300"></i>
                        @if($booking)
                            <span>Đã đặt tour • #PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                        @else
                            <span>Đánh giá trải nghiệm tour</span>
                        @endif
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Chia sẻ cảm nhận của {{ $user->ten ?? 'bạn' }} về chuyến đi
                    </h1>
                    <p class="text-sm text-emerald-50/90 max-w-2xl leading-relaxed">
                        Những nhận xét chân thực của bạn giúp du khách khác lựa chọn hành trình phù hợp và giúp Vĩnh Long Tour nâng cao chất lượng phục vụ.
                    </p>
                </div>

                <!-- Selected Tour Context Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white/12 backdrop-blur-md rounded-2xl p-4 border border-white/15 flex items-center gap-4">
                        <img src="{{ $tourThumb }}" alt="{{ $tour?->ten ?? 'Tour' }}"
                            class="w-20 h-20 rounded-xl object-cover shrink-0 border border-white/20 shadow-sm">
                        <div class="min-w-0 flex-1 space-y-1">
                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-amber-400/20 text-amber-200 px-2 py-0.5 rounded-md">
                                {{ $tour?->thoi_gian_text ?? 'Tour du lịch' }}
                            </span>
                            <h2 class="text-sm sm:text-base font-bold text-white line-clamp-2 leading-snug">
                                {{ $tour?->ten ?? 'Chọn tour để đánh giá' }}
                            </h2>
                            <p class="text-xs text-emerald-100/85 line-clamp-1">
                                <i class="fas fa-map-marker-alt text-amber-300 mr-1"></i>{{ $destSummary }}
                            </p>
                            @if($booking && $departure)
                                <p class="text-[11px] text-emerald-100 font-medium pt-0.5">
                                    <i class="far fa-calendar-check mr-1"></i>Ngày đi: {{ \Carbon\Carbon::parse($departure->ngay_khoi_hanh)->format('d/m/Y') }}
                                    • {{ $paxCount }} khách
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm">
                <p class="font-bold mb-1"><i class="fas fa-exclamation-circle mr-1"></i> Vui lòng kiểm tra lại thông tin:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Main Form -->
        <form method="POST" action="{{ route('review.store') }}" enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking?->id ?? '' }}">
            <input type="hidden" name="diem_danh_gia" id="input-diem-danh-gia" value="{{ old('diem_danh_gia', 5) }}">

            <!-- LEFT COLUMN (7 cols) -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Chọn tour / đơn đã đặt để đánh giá đúng ID -->
                <div class="bg-white rounded-3xl p-6 shadow-xs border border-gray-100 space-y-4">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                <i class="fas fa-route"></i>
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">1. Tour &amp; Chuyến đi cần đánh giá</h2>
                                <p class="text-xs text-gray-500">Đảm bảo đánh giá được gắn đúng vào tour bạn muốn nhận xét</p>
                            </div>
                        </div>
                        @if($tour)
                            <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700">
                                Tour #{{ $tour->id }}
                            </span>
                        @endif
                    </div>

                    @if(isset($userBookings) && $userBookings->count() > 0)
                        <div class="space-y-1.5">
                            <p class="text-xs font-semibold text-gray-600">Các chuyến đi bạn đã đặt:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($userBookings as $item)
                                    @php
                                        $isActiveBooking = $booking && $booking->id === $item->id;
                                    @endphp
                                    <a href="{{ route('review', ['booking_id' => $item->id]) }}"
                                        class="px-3 py-1.5 rounded-xl text-xs font-bold border transition {{ $isActiveBooking ? 'bg-emerald-700 text-white border-emerald-700 shadow-xs' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-emerald-500' }}">
                                        #PASS-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }} • {{ \Illuminate\Support\Str::limit($item->departure?->tour?->ten ?? 'Tour', 32) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <label for="review-tour-select" class="block text-xs font-bold text-gray-700 mb-1.5">
                            Hoặc chọn tour trực tiếp:
                        </label>
                        <select name="id_tua" id="review-tour-select" required
                            onchange="window.location.href='{{ route('review') }}?tour_id=' + this.value"
                            class="w-full bg-gray-50 hover:bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-600/30 focus:border-emerald-600 transition cursor-pointer">
                            @foreach($allTours as $tOption)
                                <option value="{{ $tOption->id }}" {{ (int) old('id_tua', $tour?->id) === (int) $tOption->id ? 'selected' : '' }}>
                                    {{ $tOption->ten }} ({{ $tOption->thoi_gian_text }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 2. Chấm điểm sao & Cảm nhận -->
                <div class="bg-white rounded-3xl p-6 shadow-xs border border-gray-100 space-y-6">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                <i class="fas fa-star"></i>
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">2. Mức độ hài lòng &amp; Nhận xét</h2>
                                <p class="text-xs text-gray-500">Chọn số sao và viết trải nghiệm thực tế của bạn</p>
                            </div>
                        </div>
                    </div>

                    <!-- Overall Star Rating -->
                    <div class="bg-gray-50 rounded-2xl p-4 sm:p-5 border border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Đánh giá chung</span>
                            <div class="flex items-center gap-1.5 mt-2" id="star-rating-buttons">
                                @for ($s = 1; $s <= 5; $s++)
                                    <button type="button" data-star="{{ $s }}" onclick="selectStarRating({{ $s }})"
                                        class="star-btn text-amber-400 hover:scale-110 transition-transform cursor-pointer focus:outline-none"
                                        aria-label="Chọn {{ $s }} sao">
                                        <i class="fas fa-star text-2xl sm:text-3xl"></i>
                                    </button>
                                @endfor
                            </div>
                        </div>
                        <span id="star-rating-label"
                            class="inline-flex items-center px-4 py-2 rounded-full bg-amber-100 text-amber-900 text-xs sm:text-sm font-bold self-start sm:self-center">
                            Tuyệt vời vượt mong đợi (5/5)
                        </span>
                    </div>

                    <!-- Highlight Tags -->
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-gray-700">
                            Điểm bạn hài lòng nhất (nhấn để chèn nhanh gợi ý nếu muốn):
                        </label>
                        <div class="flex flex-wrap gap-2" id="impression-chips">
                            @foreach (['Lịch trình hợp lý', 'Xe di chuyển thoải mái', 'Điểm tham quan đẹp', 'Hướng dẫn viên nhiệt tình', 'Giá cả hợp lý', 'Ẩm thực đặc sắc'] as $chip)
                                <button type="button" data-chip="{{ $chip }}"
                                    class="impression-chip px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 border border-gray-200 transition cursor-pointer">
                                    + {{ $chip }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Review Textarea (Blank by default!) -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="review-textarea" class="text-sm font-bold text-gray-900">
                                Nội dung đánh giá <span class="text-red-500">*</span>
                            </label>
                            <span id="char-counter" class="text-xs text-gray-400 font-medium">0/2000 ký tự</span>
                        </div>
                        <textarea name="binh_luan" id="review-textarea" required minlength="10" maxlength="2000" rows="5"
                            placeholder="Hãy chia sẻ cảm nhận chân thực của bạn về lịch trình, phương tiện, điểm tham quan và chất lượng phục vụ (tối thiểu 10 ký tự)..."
                            class="w-full p-4 rounded-2xl bg-gray-50 border border-gray-200 text-sm text-gray-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600/25 focus:border-emerald-600 transition leading-relaxed">{{ old('binh_luan', '') }}</textarea>
                        @error('binh_luan')
                            <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 3. Upload Ảnh Thực Tế -->
                <div class="bg-white rounded-3xl p-6 shadow-xs border border-gray-100 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                                <i class="fas fa-camera"></i>
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">3. Hình ảnh kỷ niệm (tùy chọn)</h2>
                                <p class="text-xs text-gray-500">Tối đa 5 ảnh chụp thực tế từ chuyến đi của bạn</p>
                            </div>
                        </div>
                    </div>

                    <label for="review-photos-input"
                        class="flex flex-col items-center justify-center gap-2 p-6 rounded-2xl border-2 border-dashed border-gray-200 hover:border-emerald-500 bg-gray-50/70 hover:bg-emerald-50/30 transition cursor-pointer text-center">
                        <i class="fas fa-cloud-upload-alt text-2xl text-emerald-600"></i>
                        <span class="text-sm font-bold text-gray-800">Nhấn để chọn ảnh từ máy</span>
                        <span class="text-xs text-gray-500">Hỗ trợ JPG, PNG, WEBP (tối đa 4MB/ảnh)</span>
                        <input type="file" name="photos[]" id="review-photos-input" multiple accept="image/*" class="hidden">
                    </label>

                    <div id="photo-preview-grid" class="hidden grid-cols-3 sm:grid-cols-5 gap-3"></div>
                </div>
            </div>

            <!-- RIGHT COLUMN (5 cols Sticky Submit) -->
            <div class="lg:col-span-5 space-y-5 sticky top-24">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-5">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-gray-100">
                        <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center">
                            <i class="fas fa-check"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Hoàn tất &amp; Gửi đánh giá</h2>
                            <p class="text-xs text-gray-500">Hiển thị ngay trên trang chi tiết tour</p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        Chia sẻ trải nghiệm thực tế của bạn để giúp cộng đồng du khách chọn được hành trình phù hợp và giúp dịch vụ ngày càng tốt hơn.
                    </p>

                    <div class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-100 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600 font-medium">Tour đang đánh giá:</span>
                            <span class="font-mono font-bold text-emerald-800">#{{ $tour?->id ?? '--' }}</span>
                        </div>
                        <p class="text-sm font-bold text-gray-900 line-clamp-2">{{ $tour?->ten ?? 'Chưa chọn tour' }}</p>
                        <div class="flex items-center justify-between pt-2 border-t border-emerald-200/60 text-xs">
                            <span class="text-gray-600">Số sao đã chọn:</span>
                            <span id="summary-star-badge" class="font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">5 / 5 sao</span>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input checked class="accent-emerald-700 w-4 h-4 mt-0.5 rounded" type="checkbox" />
                        <span class="text-xs text-gray-600 leading-snug">
                            Cho phép hiển thị đánh giá công khai trên trang chi tiết tour của <strong class="text-gray-900">Vĩnh Long Tour</strong>.
                        </span>
                    </label>

                    <div class="space-y-2.5 pt-1">
                        <button type="submit" id="submit-review-btn" data-loading-text="Đang gửi đánh giá..."
                            class="w-full py-3.5 px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm sm:text-base font-bold shadow-sm hover:shadow transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>Gửi Đánh Giá</span>
                            <i class="fas fa-paper-plane text-xs"></i>
                        </button>

                        @if($tour)
                            <a href="{{ route('tour', $tour->duong_dan) }}"
                                class="block w-full py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold text-center transition">
                                Xem lại trang Tour này
                            </a>
                        @endif

                        <a href="{{ route('ticket') }}"
                            class="block w-full py-2 text-gray-500 hover:text-gray-900 text-xs font-semibold text-center transition">
                            Để sau / Quay về trang Vé đã đặt
                        </a>
                    </div>
                </div>

                <div class="px-4 py-3 bg-white rounded-2xl border border-gray-100 flex items-center justify-between text-gray-500 text-xs">
                    <span class="flex items-center gap-1.5">
                        <i class="fas fa-shield-alt text-emerald-600"></i>
                        <span>Đánh giá xác thực</span>
                    </span>
                    <span>Vĩnh Long Tour</span>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function selectStarRating(rating) {
        const input = document.getElementById('input-diem-danh-gia');
        const label = document.getElementById('star-rating-label');
        const summaryBadge = document.getElementById('summary-star-badge');
        const stars = document.querySelectorAll('#star-rating-buttons .star-btn');
        if (input) input.value = rating;

        const labels = {
            1: 'Cần cải thiện thêm (1/5)',
            2: 'Tạm ổn (2/5)',
            3: 'Khá hài lòng (3/5)',
            4: 'Rất hài lòng! (4/5)',
            5: 'Tuyệt vời vượt mong đợi (5/5)'
        };
        if (label) label.textContent = labels[rating] || `${rating}/5`;
        if (summaryBadge) summaryBadge.textContent = `${rating} / 5 sao`;

        stars.forEach((btn, idx) => {
            if (idx < rating) {
                btn.classList.add('text-amber-400');
                btn.classList.remove('text-gray-300');
            } else {
                btn.classList.remove('text-amber-400');
                btn.classList.add('text-gray-300');
            }
        });
    }

    const textarea = document.getElementById('review-textarea');
    const charCounter = document.getElementById('char-counter');
    const updateCharCount = () => {
        if (textarea && charCounter) {
            charCounter.textContent = `${textarea.value.length}/2000 ký tự`;
        }
    };
    if (textarea) {
        updateCharCount();
        textarea.addEventListener('input', updateCharCount);
    }

    document.querySelectorAll('.impression-chip').forEach(btn => {
        btn.addEventListener('click', () => {
            const text = btn.getAttribute('data-chip');
            const isSelected = btn.classList.contains('bg-emerald-700');
            if (isSelected) {
                btn.classList.remove('bg-emerald-700', 'text-white', 'border-emerald-700');
                btn.classList.add('bg-gray-100', 'text-gray-700', 'border-gray-200');
            } else {
                btn.classList.add('bg-emerald-700', 'text-white', 'border-emerald-700');
                btn.classList.remove('bg-gray-100', 'text-gray-700', 'border-gray-200');
                if (textarea && text && !textarea.value.includes(text)) {
                    const prefix = textarea.value.trim().length > 0 ? `${textarea.value.trim()}. ` : '';
                    textarea.value = `${prefix}${text}`;
                    updateCharCount();
                }
            }
        });
    });

    const photoInput = document.getElementById('review-photos-input');
    const previewGrid = document.getElementById('photo-preview-grid');
    if (photoInput && previewGrid) {
        photoInput.addEventListener('change', () => {
            previewGrid.innerHTML = '';
            const files = Array.from(photoInput.files || []).slice(0, 5);
            if (files.length === 0) {
                previewGrid.classList.add('hidden');
                previewGrid.classList.remove('grid');
                return;
            }
            previewGrid.classList.remove('hidden');
            previewGrid.classList.add('grid');
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const wrap = document.createElement('div');
                    wrap.className = 'aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-100';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-full object-cover';
                    wrap.appendChild(img);
                    previewGrid.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    selectStarRating(parseInt(document.getElementById('input-diem-danh-gia')?.value || '5', 10) || 5);
</script>
@endsection
