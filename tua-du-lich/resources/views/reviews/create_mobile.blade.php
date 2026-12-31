@extends('layouts.mobile')

@section('content')
    <div class="flex flex-col w-full px-margin-sm pb-28 gap-space-lg">
        <!-- Emotional Completion Header -->
        <div
            class="relative overflow-hidden bg-gradient-to-br from-primary-container via-primary to-[#00473a] text-on-primary rounded-2xl p-space-md shadow-md">
            <div
                class="absolute -right-6 -bottom-6 w-36 h-36 rounded-full bg-tertiary-fixed/10 blur-2xl pointer-events-none">
            </div>
            <div class="relative z-10 flex flex-col gap-space-xs">
                <div class="flex items-center justify-between">
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-on-primary/15 backdrop-blur-md text-on-primary font-label-caps text-label-caps">
                        <span class="material-symbols-outlined text-[15px] text-tertiary-fixed"
                            style="font-variation-settings: 'FILL' 1;">eco</span>
                        HÀNH TRÌNH HOÀN THÀNH
                    </span>
                    <span class="font-label-md text-label-md text-on-primary/80">#VL-TOUR-2026</span>
                </div>
                <div class="mt-2">
                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-primary">
                        Cảm ơn bạn đã đồng hành!
                    </h2>
                    <p class="font-body-sm text-body-sm text-on-primary/90 mt-1 leading-snug">
                        Mỗi bước chân của bạn đã góp phần giữ ấm những lò gạch rêu phong và làn sóng yên bình trên sông Cổ
                        Chiên.
                    </p>
                </div>
                <!-- Trip Info Micro-Card -->
                <div
                    class="mt-3 p-3 bg-surface-container-lowest/15 backdrop-blur-md rounded-xl flex items-center gap-space-sm text-on-primary">
                    <div
                        class="w-10 h-10 rounded-lg bg-surface-container-lowest/20 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">kayaking</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-label-lg text-label-lg font-bold truncate">Kỳ nghỉ 3N2Đ: Miệt vườn &amp; Di sản Gốm
                            Mang Thít</p>
                        <div class="flex items-center gap-2 text-on-primary/80 font-label-md text-label-md mt-0.5">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">calendar_today</span>
                                18 - 20 Th4, 2025
                            </span>
                            <span>•</span>
                            <span class="text-tertiary-fixed font-semibold">Tàu sinh thái &amp; Xe đạp</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Section 1: Star Rating & Emotional Tags -->
        <section class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-md">
            <div class="text-center flex flex-col items-center">
                <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider">Đánh giá chung</span>
                <h3 class="font-title-md text-title-md font-bold text-on-surface mt-0.5">Bạn cảm thấy chuyến đi thế nào?
                </h3>
                <!-- 5-Star Interactive Row -->
                <div class="flex items-center justify-center gap-2 my-2.5" id="star-container">
                    <button aria-label="1 sao" class="star-btn transition-transform active:scale-125 focus:outline-none"
                        data-star="1" type="button">
                        <span class="material-symbols-outlined text-[36px] text-secondary-container transition-colors"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                    </button>
                    <button aria-label="2 sao" class="star-btn transition-transform active:scale-125 focus:outline-none"
                        data-star="2" type="button">
                        <span class="material-symbols-outlined text-[36px] text-secondary-container transition-colors"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                    </button>
                    <button aria-label="3 sao" class="star-btn transition-transform active:scale-125 focus:outline-none"
                        data-star="3" type="button">
                        <span class="material-symbols-outlined text-[36px] text-secondary-container transition-colors"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                    </button>
                    <button aria-label="4 sao" class="star-btn transition-transform active:scale-125 focus:outline-none"
                        data-star="4" type="button">
                        <span class="material-symbols-outlined text-[36px] text-secondary-container transition-colors"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                    </button>
                    <button aria-label="5 sao" class="star-btn transition-transform active:scale-125 focus:outline-none"
                        data-star="5" type="button">
                        <span class="material-symbols-outlined text-[36px] text-secondary-container transition-colors"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                    </button>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed/50 text-secondary font-label-md text-label-md font-bold"
                    id="rating-text">
                    <span class="material-symbols-outlined text-[16px]">sentiment_very_satisfied</span>
                    Tuyệt vời vượt mong đợi! (5/5)
                </div>
            </div>
            <!-- Quick Emotional Impression Tags -->
            <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface-variant font-semibold">Ấn tượng đặc biệt của bạn
                    (Chọn nhiều)</label>
                <div class="flex flex-wrap gap-2 pt-1" id="tag-cloud">
                    <button
                        class="tag-chip active px-3 py-1.5 rounded-full text-label-md font-label-md bg-primary text-on-primary transition-all"
                        type="button">
                        ✨ Cảnh đẹp mê mẩn
                    </button>
                    <button
                        class="tag-chip active px-3 py-1.5 rounded-full text-label-md font-label-md bg-primary text-on-primary transition-all"
                        type="button">
                        🚣 Bác chèo nhiệt tình
                    </button>
                    <button
                        class="tag-chip active px-3 py-1.5 rounded-full text-label-md font-label-md bg-primary text-on-primary transition-all"
                        type="button">
                        🌊 Đúng con nước êm
                    </button>
                    <button
                        class="tag-chip px-3 py-1.5 rounded-full text-label-md font-label-md bg-surface-container text-on-surface transition-all"
                        type="button">
                        🐟 Đặc sản ngon đậm vị
                    </button>
                    <button
                        class="tag-chip px-3 py-1.5 rounded-full text-label-md font-label-md bg-surface-container text-on-surface transition-all"
                        type="button">
                        🌿 Thân thiện môi trường
                    </button>
                    <button
                        class="tag-chip px-3 py-1.5 rounded-full text-label-md font-label-md bg-surface-container text-on-surface transition-all"
                        type="button">
                        🏺 Văn hóa gốm sâu sắc
                    </button>
                </div>
            </div>
            <!-- Feedback Textarea -->
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between items-center">
                    <label class="font-label-md text-label-md text-on-surface-variant font-semibold"
                        for="review-content">Lời tự sự của bạn</label>
                    <span class="font-label-caps text-label-caps text-on-surface-variant/70">Tối thiểu 20 ký tự</span>
                </div>
                <div class="relative">
                    <textarea
                        class="w-full bg-surface-container-low text-on-surface rounded-xl p-3 text-body-sm font-body-sm focus:outline-none focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest placeholder:text-on-surface-variant/50 transition-all resize-none"
                        id="review-content"
                        placeholder="Chia sẻ cảm nghĩ của bạn về vương quốc lò gạch Mang Thít, con nước sông Cổ Chiên hiền hòa hay mâm cơm cá tai tượng miệt vườn..."
                        rows="4"></textarea>
                </div>
            </div>
        </section>
        <!-- Section 2: Photo & Video Upload -->
        <section class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-title-md text-title-md font-bold text-on-surface">Khoảnh khắc đáng nhớ</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Đã thêm 3/10 hình ảnh &amp; video</p>
                </div>
                <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-primary/10 text-primary font-label-caps text-label-caps font-bold">
                    <span class="material-symbols-outlined text-[13px]">add_circle</span>
                    +50 SEN MILES
                </span>
            </div>
            <!-- Gallery Grid with 3 rich realistic placeholders -->
            <div class="grid grid-cols-4 gap-2 pt-1">
                <div class="relative aspect-square rounded-xl overflow-hidden shadow-xs group">
                    <img class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfHfxrYXd1Fx97Ihes3AgkxPeeKdukdqVEQaBXDeVFM0y0XXhFEBpR9YFG5DsnK-lQ-h9a2Y08W3pv6k2A1aTvrTq9AxFNTrZVhbrKBABXU_93w4UUblEQBXz1ImG2k25LGTUd-w0WIDfxXyNn2P12kfCAGzzqr6IrcSfKZvWb8Ub-RuBTPABuU-7JX4Pq8qy4pseywDEIlo_hX3AlJUxV4r0Vj40cS3ymJuTkeE2k9EFOg230y-AJow" />
                    <button
                        class="absolute top-1 right-1 w-5 h-5 bg-inverse-surface/60 text-inverse-on-surface rounded-full flex items-center justify-center"
                        type="button">
                        <span class="material-symbols-outlined text-[13px]">close</span>
                    </button>
                </div>
                <div class="relative aspect-square rounded-xl overflow-hidden shadow-xs group">
                    <img class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBRL78hLwL4bWdPnVHnmuzoosE3d7sJ1fO7WHQKwnx1V1ttURzqydQzU2JnzZvvqvOF7sbKwgeYfFzTpHxBKHNNw8JzQL7z2cIvbBdxteTLemu7gAMjM2J_22w_F_BQyQGJLWQ-SHRodlS5qkdRD-DinIdblK6pQS23E8W8zekYjSnHmFyj6pquw4QkeZWrqMoskzdkyUELR77Bz8pJ4tFISN1e0hAoRJrOlxv8StR-6hNPu1wq1r8iRg" />
                    <button
                        class="absolute top-1 right-1 w-5 h-5 bg-inverse-surface/60 text-inverse-on-surface rounded-full flex items-center justify-center"
                        type="button">
                        <span class="material-symbols-outlined text-[13px]">close</span>
                    </button>
                </div>
                <div class="relative aspect-square rounded-xl overflow-hidden shadow-xs group">
                    <img class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBV3gCye3Kx40T1qamEMF08pkeh1-NoXdAiX9ZLb_i0raKljXzWMmCOThbXnegQD7qcF7OO3GylTRTXt7ttX9ZsJsybjs2qLYq2ILbaxa3x0dLpx4qODYoaaqQMJHQjmcbCMV62z7IW-44_8sIeXEPq9PjoOE0_0im3TyVir46yfFTPK8gLKfc5xRJjW3m2vZGsDd0VYQAzXN12h54Z37HR88L0ikcM-isL9Riej2Etsspj8aPGnpD12A" />
                    <button
                        class="absolute top-1 right-1 w-5 h-5 bg-inverse-surface/60 text-inverse-on-surface rounded-full flex items-center justify-center"
                        type="button">
                        <span class="material-symbols-outlined text-[13px]">close</span>
                    </button>
                </div>
                <!-- Add Button -->
                <button
                    class="aspect-square rounded-xl bg-surface-container-low flex flex-col items-center justify-center text-primary hover:bg-surface-container transition-colors focus:outline-none"
                    type="button">
                    <span class="material-symbols-outlined text-[26px]">add_photo_alternate</span>
                    <span class="font-label-caps text-label-caps font-bold mt-1 text-center leading-none">+ Thêm</span>
                </button>
            </div>
        </section>
        <!-- Section 4: Eco Impact & Reward Miles -->
        <section
            class="bg-gradient-to-r from-surface-container to-surface-container-high p-space-md rounded-2xl flex flex-col gap-space-sm">
            <div class="flex items-start gap-3">
                <div
                    class="w-11 h-11 rounded-2xl bg-tertiary-container text-on-tertiary-container flex items-center justify-center shrink-0 shadow-sm">
                    <span class="material-symbols-outlined text-[24px]">forest</span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <h4 class="font-title-md text-title-md font-bold text-on-surface">Sứ Giả Xanh Mekong</h4>
                        <span
                            class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-caps text-label-caps">Tác
                            Động Thật</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Vĩnh Long Tour trích <strong>10.000đ</strong> từ chuyến đi này để trồng 01 cây bần chống sạt lở
                        cù lao An Bình mang tên bạn.
                    </p>
                </div>
            </div>
            <!-- Reward Pill Box -->
            <div
                class="bg-surface-container-lowest/80 backdrop-blur-xs rounded-xl p-3 flex items-center justify-between mt-1">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px] text-primary"
                        style="font-variation-settings: 'FILL' 1;">stars</span>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface font-bold">+150 Sen Miles tích lũy</p>
                        <p class="font-label-md text-label-md text-on-surface-variant text-[11px]">Kèm Voucher 10% kỳ nghỉ
                            sau</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[18px] text-on-surface-variant/50">chevron_right</span>
            </div>
        </section>
        <!-- Section 5: Public Sharing Preference -->
        <div class="px-1 flex items-center justify-between text-on-surface-variant">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">public</span>
                <span class="font-label-md text-label-md">Hiển thị đánh giá công khai trên bản đồ</span>
            </div>
            <input checked="" class="accent-primary w-4 h-4 rounded cursor-pointer" type="checkbox" />
        </div>
        <!-- Sticky Bottom Bar (Fixed) -->
        <div
            class="fixed bottom-0 inset-x-0 bg-surface-container-lowest/95 backdrop-blur-lg shadow-[0_-4px_20px_rgba(0,0,0,0.06)] p-margin-sm pb-safe z-40 flex flex-col gap-2">
            <button
                class="w-full h-12 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md hover:bg-primary transition-all active:scale-[0.99]"
                id="submit-review-btn" type="button">
                <span class="material-symbols-outlined text-[20px]">send</span>
                <span>Gửi đánh giá trải nghiệm</span>
            </button>
            <button
                class="w-full py-1 text-center text-on-surface-variant font-label-md text-label-md hover:text-on-surface transition-colors"
                type="button">
                Để sau / Bỏ qua đánh giá
            </button>
        </div>
    </div>
    <!-- Interactive Client-side Script -->
    <script>
        (() => {
            // 1. Star Rating Interactive Handling
            const stars = document.querySelectorAll('.star-btn');
            const ratingText = document.getElementById('rating-text');
            const ratingLabels = [
                "Chưa hài lòng (1/5)",
                "Cần cải thiện thêm (2/5)",
                "Trải nghiệm tạm ổn (3/5)",
                "Rất hài lòng & chu đáo (4/5)",
                "Tuyệt vời vượt mong đợi! (5/5)"
            ];

            stars.forEach((btn, idx) => {
                btn.addEventListener('click', () => {
                    const rating = idx + 1;
                    stars.forEach((s, sIdx) => {
                        const icon = s.querySelector('.material-symbols-outlined');
                        if (sIdx < rating) {
                            icon.classList.remove('text-surface-dim');
                            icon.classList.add('text-secondary-container');
                            icon.style.fontVariationSettings = "'FILL' 1";
                        } else {
                            icon.classList.remove('text-secondary-container');
                            icon.classList.add('text-surface-dim');
                            icon.style.fontVariationSettings = "'FILL' 0";
                        }
                    });
                    if (ratingText) {
                        ratingText.innerHTML =
                            `<span class="material-symbols-outlined text-[16px]">sentiment_satisfied</span> ${ratingLabels[rating - 1]}`;
                    }
                });
            });

            // 2. Tag Toggle
            const tagChips = document.querySelectorAll('.tag-chip');
            tagChips.forEach(chip => {
                chip.addEventListener('click', () => {
                    chip.classList.toggle('active');
                    if (chip.classList.contains('active')) {
                        chip.classList.remove('bg-surface-container', 'text-on-surface');
                        chip.classList.add('bg-primary', 'text-on-primary');
                    } else {
                        chip.classList.remove('bg-primary', 'text-on-primary');
                        chip.classList.add('bg-surface-container', 'text-on-surface');
                    }
                });
            });

            const submitBtn = document.getElementById('submit-review-btn');

            // 3. Subtle success micro-action on submit
            if (submitBtn) {
                submitBtn.addEventListener('click', () => {
                    submitBtn.innerHTML = `
          <span class="material-symbols-outlined text-[20px] animate-spin">sync</span>
          <span>Đang ghi nhận...</span>
        `;
                    setTimeout(() => {
                        submitBtn.classList.remove('bg-primary-container');
                        submitBtn.classList.add('bg-tertiary-container');
                        submitBtn.innerHTML = `
            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            <span>Đã gửi thành công! Cảm ơn bạn</span>
          `;
                    }, 800);
                });
            }
        })();
    </script>
@endsection
