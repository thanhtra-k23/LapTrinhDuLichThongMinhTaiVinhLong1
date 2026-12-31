@extends('layouts.mobile')

@section('content')
    <div class="flex flex-col w-full px-gutter-sm space-y-space-lg">
        <!-- Trip Overview Card -->
        <section class="relative w-full rounded-xl bg-surface-container-lowest p-space-md shadow-md overflow-hidden">
            <div class="flex items-start justify-between gap-space-sm mb-space-xs">
                <div class="flex flex-col">
                    <span class="font-label-caps text-label-caps text-secondary uppercase font-bold tracking-wider">S?p di?n
                        ra � C�n 3 ng�y</span>
                    <h1 class="font-title-md text-title-md text-on-surface font-bold mt-1">K? ngh? 3N2�: Mi?t vu?n Vinh Long
                        xanh m�t</h1>
                </div>
                <span
                    class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-md text-label-md shrink-0">#VL-TOUR-2026</span>
            </div>
            <!-- Quick Meta Chips -->
            <div class="flex flex-wrap items-center gap-space-xs mt-space-sm">
                <div
                    class="flex items-center gap-1 bg-surface-container px-2.5 py-1 rounded-lg text-on-surface-variant font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px] text-primary">groups</span>
                    <span>4 h�nh kh�ch</span>
                </div>
                <div
                    class="flex items-center gap-1 bg-surface-container px-2.5 py-1 rounded-lg text-on-surface-variant font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
                    <span>12 di?m d?ng</span>
                </div>
                <div
                    class="flex items-center gap-1 bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md px-2.5 py-1 rounded-lg">
                    <span class="material-symbols-outlined text-[16px] text-secondary">calendar_month</span>
                    <span>18 - 20 Th4, 2025</span>
                </div>
            </div>
            <!-- Live River & Weather Status Box -->
            <div class="mt-space-md p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-space-xs">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">waves</span>
                        </div>
                        <div>
                            <div class="font-label-caps text-label-caps text-on-surface-variant uppercase">Th?y tri?u s�ng
                                Ti?n</div>
                            <div class="font-label-lg text-label-lg font-bold text-on-surface">Nu?c L?n 07:30 <span
                                    class="text-primary font-normal">(Thu?n ti?n t�u ghe)</span></div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div
                            class="flex items-center justify-end gap-1 text-secondary font-bold font-label-lg text-label-lg">
                            <span class="material-symbols-outlined text-[18px]">wb_sunny</span>
                            <span>29�C</span>
                        </div>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">N?ng nh?, gi� m�t</span>
                    </div>
                </div>
                <!-- Packing progress inline -->
                <div class="mt-space-xs pt-space-xs flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-label-md text-label-md text-on-surface-variant font-medium">Ti?n d? chu?n
                            b?:</span>
                        <span class="font-label-md text-label-md font-bold text-primary" id="progress-text">5/6 h?ng
                            m?c</span>
                    </div>
                    <div class="w-24 h-2 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full bg-primary rounded-full transition-all duration-300" id="progress-bar-fill"
                            style="width: 83%;"></div>
                    </div>
                </div>
            </div>
            <!-- Offline Sync Action Row -->
            <div class="mt-space-md grid grid-cols-2 gap-space-sm">
                <button
                    class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md active:scale-95 transition-all shadow-sm"
                    id="btn-sync-offline">
                    <span class="material-symbols-outlined text-[18px]">cloud_sync</span>
                    <span id="sync-text">�?ng b? ngo?i tuy?n</span>
                </button>
                <button
                    class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg bg-surface-container text-primary font-label-md text-label-md active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]">download_for_offline</span>
                    <span>T?i g�i PDF + KML</span>
                </button>
            </div>
        </section>
        <!-- Digital Travel Pass & Offline QR Tickets Carousel -->
        <section class="w-full flex flex-col space-y-space-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-secondary text-[22px]">qr_code_2</span>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">V� &amp; Th? di?n t? ngo?i tuy?n</h2>
                </div>
                <span
                    class="px-2 py-0.5 rounded-full bg-primary-fixed-dim text-on-primary-fixed-variant font-label-caps text-label-caps">Kh�ng
                    c?n 4G/Wifi</span>
            </div>
            <!-- Horizontal Swipeable Cards -->
            <div
                class="flex overflow-x-auto gap-space-md pb-2 -mx-gutter-sm px-gutter-sm snap-x snap-mandatory scroll-smooth">
                <!-- Ticket 1: Boat Cruise -->
                <div
                    class="min-w-[280px] max-w-[280px] snap-center rounded-xl bg-surface-container-lowest p-space-md shadow-md flex flex-col justify-between shrink-0">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="font-label-caps text-label-caps bg-primary text-on-primary px-2 py-0.5 rounded-full">T�u
                                Sinh Th�i</span>
                            <span class="font-label-caps text-label-caps text-secondary font-bold">#AB-88219</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">Thuy?n du l?ch
                            C� Lao An B�nh</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Xu?t b?n l�c 08:15 � B?n T�u Vinh
                            Long</p>
                        <!-- Mock Offline High Contrast QR -->
                        <div
                            class="my-space-md flex flex-col items-center justify-center p-3 bg-surface-container rounded-lg">
                            <svg class="w-28 h-28 text-on-surface" fill="currentColor" viewbox="0 0 100 100">
                                <!-- Corner Finder 1 -->
                                <rect height="28" rx="2" width="28" x="5" y="5"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="9" y="9"></rect>
                                <rect height="12" width="12" x="13" y="13"></rect>
                                <!-- Corner Finder 2 -->
                                <rect height="28" rx="2" width="28" x="67" y="5"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="71" y="9"></rect>
                                <rect height="12" width="12" x="75" y="13"></rect>
                                <!-- Corner Finder 3 -->
                                <rect height="28" rx="2" width="28" x="5" y="67"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="9" y="71"></rect>
                                <rect height="12" width="12" x="13" y="75"></rect>
                                <!-- Data payload bits -->
                                <rect height="8" width="8" x="38" y="10"></rect>
                                <rect height="6" width="6" x="50" y="6"></rect>
                                <rect height="6" width="10" x="42" y="24"></rect>
                                <rect height="14" width="6" x="10" y="42"></rect>
                                <rect height="6" width="12" x="22" y="46"></rect>
                                <rect height="20" width="20" x="40" y="40"></rect>
                                <rect fill="#ffffff" height="12" width="12" x="44" y="44"></rect>
                                <rect height="4" width="4" x="48" y="48"></rect>
                                <rect height="14" width="8" x="68" y="40"></rect>
                                <rect height="8" width="12" x="80" y="44"></rect>
                                <rect height="8" width="14" x="40" y="68"></rect>
                                <rect height="12" width="8" x="42" y="82"></rect>
                                <rect height="14" width="14" x="60" y="72"></rect>
                                <rect height="6" width="16" x="78" y="70"></rect>
                                <rect height="12" width="12" x="82" y="82"></rect>
                            </svg>
                            <span
                                class="font-label-caps text-label-caps text-on-surface-variant mt-2 font-bold tracking-wider">CH?NG
                                TH?C OFFLINE S?N S�NG</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md font-bold flex items-center justify-center gap-1 active:bg-primary-fixed/40 transition-colors"
                        onclick="toggleModal('V� Thuy?n C� Lao An B�nh', '#AB-88219')">
                        <span class="material-symbols-outlined text-[18px]">zoom_in</span>
                        <span>Ph�ng to m� QR</span>
                    </button>
                </div>
                <!-- Ticket 2: Mang Thit Ceramic Village -->
                <div
                    class="min-w-[280px] max-w-[280px] snap-center rounded-xl bg-surface-container-lowest p-space-md shadow-md flex flex-col justify-between shrink-0">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="font-label-caps text-label-caps bg-secondary text-on-secondary px-2 py-0.5 rounded-full">Di
                                S?n Ngh? Thu?t</span>
                            <span class="font-label-caps text-label-caps text-secondary font-bold">#MT-GOM-04</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">V� L�ng G?m
                            �? Mang Th�t</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Check-in 14:00 � Vuong qu?c L�
                            G?ch</p>
                        <div
                            class="my-space-md flex flex-col items-center justify-center p-3 bg-surface-container rounded-lg">
                            <svg class="w-28 h-28 text-on-surface" fill="currentColor" viewbox="0 0 100 100">
                                <rect height="28" rx="2" width="28" x="5" y="5"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="9" y="9"></rect>
                                <rect height="12" width="12" x="13" y="13"></rect>
                                <rect height="28" rx="2" width="28" x="67" y="5"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="71" y="9"></rect>
                                <rect height="12" width="12" x="75" y="13"></rect>
                                <rect height="28" rx="2" width="28" x="5" y="67"></rect>
                                <rect fill="#ffffff" height="20" width="20" x="9" y="71"></rect>
                                <rect height="12" width="12" x="13" y="75"></rect>
                                <rect height="10" width="16" x="42" y="8"></rect>
                                <rect height="6" width="14" x="10" y="44"></rect>
                                <rect height="16" width="8" x="28" y="40"></rect>
                                <rect height="12" width="12" x="44" y="38"></rect>
                                <rect height="8" width="14" x="66" y="38"></rect>
                                <rect height="16" width="8" x="84" y="40"></rect>
                                <rect height="8" width="18" x="38" y="72"></rect>
                                <rect height="16" width="10" x="62" y="68"></rect>
                                <rect height="14" width="16" x="78" y="74"></rect>
                            </svg>
                            <span
                                class="font-label-caps text-label-caps text-on-surface-variant mt-2 font-bold tracking-wider">X�C
                                MINH C?NG L� G?CH</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md font-bold flex items-center justify-center gap-1 active:bg-primary-fixed/40 transition-colors"
                        onclick="toggleModal('V� L�ng G?m Mang Th�t', '#MT-GOM-04')">
                        <span class="material-symbols-outlined text-[18px]">zoom_in</span>
                        <span>Ph�ng to m� QR</span>
                    </button>
                </div>
                <!-- Ticket 3: Homestay Ut Trinh -->
                <div
                    class="min-w-[280px] max-w-[280px] snap-center rounded-xl bg-surface-container-lowest p-space-md shadow-md flex flex-col justify-between shrink-0">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="font-label-caps text-label-caps bg-tertiary-container text-on-tertiary-container px-2 py-0.5 rounded-full">Luu
                                Tr� Xanh</span>
                            <span class="font-label-caps text-label-caps text-tertiary font-bold">#HS-UTTRINH-2P</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">Homestay �t
                            Trinh 2 Ph�ng</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">2 d�m mi?t vu?n � C� an s�ng d�n
                            d�</p>
                        <div
                            class="my-space-md flex flex-col items-center justify-center p-3 bg-surface-container rounded-lg">
                            <div
                                class="flex items-center justify-center w-28 h-28 bg-surface-container-high rounded-lg text-primary">
                                <span class="material-symbols-outlined text-[48px]">cottage</span>
                            </div>
                            <span
                                class="font-label-caps text-label-caps text-on-surface-variant mt-2 font-bold tracking-wider">M��?T
                                CH? H?P L?</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-2 rounded-lg bg-surface-container text-primary font-label-md text-label-md font-bold flex items-center justify-center gap-1 active:bg-primary-fixed/40 transition-colors"
                        onclick="toggleModal('Voucher Homestay �t Trinh', '#HS-UTTRINH-2P')">
                        <span class="material-symbols-outlined text-[18px]">badge</span>
                        <span>Xem chi ti?t ph�ng</span>
                    </button>
                </div>
            </div>
        </section>
        <!-- Smart Packing List -->
        <section class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-md">
            <div class="flex items-center justify-between mb-space-sm">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">checklist</span>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">H�nh l� g?i � th�ng minh</h2>
                </div>
                <span class="font-label-caps text-label-caps text-secondary uppercase font-semibold">T?i uu v�ng s�ng
                    nu?c</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Ch?m v�o t?ng m�n d? d�nh d?u d� b?
                v�o balo:</p>
            <!-- Checklist Interactive Pills -->
            <div class="flex flex-wrap gap-2" id="packing-container">
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all active:scale-95 shadow-sm"
                    data-checked="true" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>Kem ch?ng mu?i th?o du?c</span>
                </button>
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all active:scale-95 shadow-sm"
                    data-checked="true" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>T�i ch?ng nu?c di?n tho?i</span>
                </button>
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all active:scale-95 shadow-sm"
                    data-checked="true" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>Ti?n m?t m?nh gi� nh? (Gh� ghe xu?ng)</span>
                </button>
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all active:scale-95 shadow-sm"
                    data-checked="true" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>N�n l� / Mu r?ng v�nh</span>
                </button>
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md transition-all active:scale-95 shadow-sm"
                    data-checked="true" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>B�nh nu?c c� nh�n gi? nhi?t</span>
                </button>
                <button
                    class="packing-pill flex items-center gap-1.5 px-3 py-2 rounded-full bg-surface-container text-on-surface font-label-md text-label-md transition-all active:scale-95"
                    data-checked="false" onclick="toggleCheck(this)">
                    <span class="material-symbols-outlined text-[16px] text-outline-variant">radio_button_unchecked</span>
                    <span>�o kho�c ch?ng n?ng m?ng nh?</span>
                </button>
            </div>
        </section>
        <!-- Waterways & Offline Lifeline Map Module -->
        <section class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-md flex flex-col space-y-space-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">map</span>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">Lu?ng l?ch &amp; Tr?m h? tr?</h2>
                </div>
                <span
                    class="font-label-caps text-label-caps px-2 py-0.5 rounded bg-surface-container text-primary font-bold">��
                    luu: 68 MB</span>
            </div>
            <!-- Map View Container -->
            <div class="relative w-full h-44 rounded-lg overflow-hidden" data-location="Vinh Long, Mekong Delta, Vietnam"
                style="">
                <!-- Ambient overlay indicators inside map -->
                <div
                    class="absolute top-2 left-2 z-10 bg-surface/90 backdrop-blur-md px-2.5 py-1 rounded-md shadow-sm flex items-center gap-1 text-on-surface font-label-md text-label-md">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <span>GPS Ngo?i tuy?n s?n s�ng</span>
                </div>
                <!-- Quick map points pins summary -->
                <div class="absolute bottom-2 inset-x-2 z-10 grid grid-cols-2 gap-2">
                    <div
                        class="bg-surface-container-lowest/95 backdrop-blur-md p-2 rounded-md shadow-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[18px]">battery_charging_full</span>
                        <div class="text-left leading-none">
                            <span class="font-label-md text-label-md font-bold text-on-surface block">6 tr?m s?c</span>
                            <span class="font-label-caps text-label-caps text-on-surface-variant">Mi?n ph� c�ng c?ng</span>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest/95 backdrop-blur-md p-2 rounded-md shadow-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[18px]">water_drop</span>
                        <div class="text-left leading-none">
                            <span class="font-label-md text-label-md font-bold text-on-surface block">12 di?m nu?c</span>
                            <span class="font-label-caps text-label-caps text-on-surface-variant">Ti?p nu?c s?ch</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SOS & Rescue Hotline Card -->
        <section class="w-full rounded-xl bg-surface-container-high p-space-md shadow-md flex flex-col space-y-space-sm">
            <div class="flex items-center gap-2 text-secondary">
                <span class="material-symbols-outlined text-[24px]">crisis_alert</span>
                <h2 class="font-title-md text-title-md font-bold text-on-surface">C?u h? kh?n c?p du?ng th?y</h2>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Ho?t d?ng 24/7 tr?c ti?p tr�n s�ng C? Chi�n, s�ng
                Ti?n v� c�c c?n b�i Vinh Long.</p>
            <div class="grid grid-cols-1 gap-2 pt-1">
                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-lowest active:scale-[0.98] transition-all shadow-sm"
                    href="tel:19008686">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-9 h-9 rounded-full bg-secondary-fixed text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">support_agent</span>
                        </div>
                        <div>
                            <div class="font-label-lg text-label-lg font-bold text-on-surface">T?ng d�i Du l?ch Vinh Long
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary font-bold">1900 8686 (B?m ph�m 1)</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-secondary text-[22px]">phone_in_talk</span>
                </a>
                <a class="flex items-center justify-between p-3 rounded-lg bg-surface-container-lowest active:scale-[0.98] transition-all shadow-sm"
                    href="tel:02703822295">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">sailing</span>
                        </div>
                        <div>
                            <div class="font-label-lg text-label-lg font-bold text-on-surface">CSGT �u?ng th?y C? Chi�n
                            </div>
                            <div class="font-body-sm text-body-sm text-primary font-bold">(0270) 3822 295</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-primary text-[22px]">call</span>
                </a>
            </div>
        </section>
        <!-- Saved Next Spots & Highlights (Tabs + Mini Cards) -->
        <section class="w-full flex flex-col space-y-space-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">recommend</span>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">G?i � tr?i nghi?m ti?p theo</h2>
                </div>
                <span class="font-label-caps text-label-caps text-on-surface-variant font-bold">G?n l? tr�nh</span>
            </div>
            <!-- Category Mini-Filter Pills -->
            <div class="flex gap-2 overflow-x-auto pb-1 -mx-gutter-sm px-gutter-sm scrollbar-none">
                <button class="px-3 py-1 rounded-full bg-primary text-on-primary font-label-md text-label-md shrink-0">T?t
                    c?</button>
                <button
                    class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md shrink-0">?m
                    th?c</button>
                <button
                    class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md shrink-0">Nh�
                    vu?n</button>
                <button
                    class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md shrink-0">Ch?
                    n?i</button>
            </div>
            <!-- Grid of Recommendations -->
            <div class="grid grid-cols-1 gap-space-sm pt-1">
                <!-- Item 1: Bun Bo Cay -->
                <div class="rounded-xl bg-surface-container-lowest p-space-sm shadow-md flex items-center gap-space-md">
                    <img class="w-20 h-20 rounded-lg object-cover shrink-0"
                        data-alt="A steaming aromatic bowl of spicy Vinh Long beef noodle soup Bun Bo Cay served in a rustic ceramic bowl with fresh herbs, bean sprouts, lime wedges, vibrant warm broth, soft natural morning sunlight."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5uWMm0AKhjHMW7LngY627q6J-biFGp0iquVvrGGGe1mUMDU3AXfj-NU0QwBeIvtMmxhM-9fTCYIGSxbr1zL8r_Gb4vPGJ4EXwJI4S8lMWnlbIUMP68zZ_ZC52MFW5KDBFxdnI0GHI0vZFrQPQPb_C2-wWg60CHxffskL2B9zy5cAjuz8q4AQjh0zll90pg4T0AFqsd7Mrm9mDMtHsVSW3bT8xP9QrEIH0oJkihTBeCb9ap55X00oxRg" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-label-caps text-label-caps text-secondary font-bold uppercase">?m th?c s�ng
                                nu?c</span>
                            <span class="font-label-md text-label-md text-on-surface-variant flex items-center"><span
                                    class="material-symbols-outlined text-[14px] text-amber-500 fill-current">star</span>
                                4.8</span>
                        </div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface truncate mt-0.5">B�n b� cay Ba
                            Ng�n</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">C�ch b?n d� An B�nh 600m
                            � Nu?c d�ng sa t? ?t hi?m d?c trung</p>
                        <div class="flex items-center gap-2 mt-1 text-primary font-label-md text-label-md font-bold">
                            <span class="material-symbols-outlined text-[16px]">near_me</span>
                            <span>C�ch b?n 1.2 km</span>
                        </div>
                    </div>
                </div>
                <!-- Item 2: Buoi Nam Roi -->
                <div class="rounded-xl bg-surface-container-lowest p-space-sm shadow-md flex items-center gap-space-md">
                    <img class="w-20 h-20 rounded-lg object-cover shrink-0"
                        data-alt="A lush tropical Nam Roi pomelo orchard in Binh Minh Vinh Long, clusters of large round fresh green citrus hanging on leafy branches, soft river mist, dappled sunlight, tranquil eco-farm."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6EoIyw0wnSZJWn0lM_qpsk0wCOl0qBEt7MSHGCRp6Wna4ntbADvlRQK3LBvvCEdXOE2aajQ6G5PzAOIDnG70RCyKEAerTWPQ75T426rnVGHZJ4N3q_JcYtGXDLGqdk0On-ihxxqIkU0IjV1xW0t477I4kuVztemz5kJFTHwxGu-RLgtUW-aBcpFbO1mDvxABdtYjza2fPn9mib0PXAV214i7vVUB0kJ-Xk_Krgpt714O-oQdLh2oasw" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-label-caps text-label-caps text-primary font-bold uppercase">Tr�i c�y mi?t
                                vu?n</span>
                            <span class="font-label-md text-label-md text-on-surface-variant flex items-center"><span
                                    class="material-symbols-outlined text-[14px] text-amber-500 fill-current">star</span>
                                4.9</span>
                        </div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface truncate mt-0.5">Vu?n bu?i Nam Roi
                            B�nh Minh</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">H�i t?i c�nh &amp; thu?ng
                            th?c tr� hoa bu?i truy?n th?ng</p>
                        <div class="flex items-center gap-2 mt-1 text-primary font-label-md text-label-md font-bold">
                            <span class="material-symbols-outlined text-[16px]">directions_boat</span>
                            <span>15 ph�t di d�</span>
                        </div>
                    </div>
                </div>
                <!-- Item 3: Cho Noi Tra On -->
                <div class="rounded-xl bg-surface-container-lowest p-space-sm shadow-md flex items-center gap-space-md">
                    <img class="w-20 h-20 rounded-lg object-cover shrink-0"
                        data-alt="Vibrant floating market on the Hau river at Tra On Vinh Long during early dawn, wooden sampans loaded with pumpkins, melons, tropical fruits, morning fog, authentic Mekong cultural atmosphere."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuACjXtFuHLTwe1bVMPUXsKR5OYs_HWtLi_YuTwh_-IESqnhx1mX-N_MddmSnIfMr6tSQjmXXLRil2jui_9wiRTPqV5yEfhK4P4OM_yOp2jUYjF6M61uTUgJGI01HfLKSpFTF0e3tSuThdGPdN8sERu4nY039mOf1gkpFHOOA2-pZ8pTaaneYTvPajksMhsEQFi9NeFyCcJrx0HdlrAwPbe0PVlFKE0zpabrn18BAdykc731zZG4xIkkwg" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-label-caps text-label-caps text-secondary font-bold uppercase">Van h�a bu�n
                                ghe</span>
                            <span class="font-label-md text-label-md text-on-surface-variant flex items-center"><span
                                    class="material-symbols-outlined text-[14px] text-amber-500 fill-current">star</span>
                                4.7</span>
                        </div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface truncate mt-0.5">Ch? n?i Tr� �n
                        </h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">H?p nh?n nh?p t? 05:00
                            s�ng theo con nu?c l?n</p>
                        <div class="flex items-center gap-2 mt-1 text-primary font-label-md text-label-md font-bold">
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                            <span>Khuy�n di s?m mai</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- QR Zoom Modal Bottom Sheet -->
    <div class="fixed inset-0 z-50 flex items-end justify-center bg-inverse-surface/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300"
        id="qr-modal">
        <div
            class="w-full max-w-lg bg-surface-container-lowest rounded-t-2xl p-space-lg flex flex-col items-center transform translate-y-full transition-transform duration-300">
            <div class="w-12 h-1.5 rounded-full bg-outline-variant mb-space-md"></div>
            <span class="font-label-caps text-label-caps text-secondary font-bold uppercase tracking-wider"
                id="modal-code">#AB-88219</span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold text-center mt-1" id="modal-title">V�
                Thuy?n Du L?ch C� Lao An B�nh</h3>
            <!-- Expanded High Brightness QR Container -->
            <div
                class="w-64 h-64 p-4 bg-surface-container rounded-xl flex items-center justify-center my-space-md shadow-inner">
                <svg class="w-full h-full text-on-surface" fill="currentColor" viewbox="0 0 100 100">
                    <rect height="28" rx="2" width="28" x="5" y="5"></rect>
                    <rect fill="#ffffff" height="20" width="20" x="9" y="9"></rect>
                    <rect height="12" width="12" x="13" y="13"></rect>
                    <rect height="28" rx="2" width="28" x="67" y="5"></rect>
                    <rect fill="#ffffff" height="20" width="20" x="71" y="9"></rect>
                    <rect height="12" width="12" x="75" y="13"></rect>
                    <rect height="28" rx="2" width="28" x="5" y="67"></rect>
                    <rect fill="#ffffff" height="20" width="20" x="9" y="71"></rect>
                    <rect height="12" width="12" x="13" y="75"></rect>
                    <rect height="8" width="8" x="38" y="10"></rect>
                    <rect height="6" width="6" x="50" y="6"></rect>
                    <rect height="6" width="10" x="42" y="24"></rect>
                    <rect height="14" width="6" x="10" y="42"></rect>
                    <rect height="6" width="12" x="22" y="46"></rect>
                    <rect height="20" width="20" x="40" y="40"></rect>
                    <rect fill="#ffffff" height="12" width="12" x="44" y="44"></rect>
                    <rect height="4" width="4" x="48" y="48"></rect>
                    <rect height="14" width="8" x="68" y="40"></rect>
                    <rect height="8" width="12" x="80" y="44"></rect>
                    <rect height="8" width="14" x="40" y="68"></rect>
                    <rect height="12" width="8" x="42" y="82"></rect>
                    <rect height="14" width="14" x="60" y="72"></rect>
                    <rect height="6" width="16" x="78" y="70"></rect>
                    <rect height="12" width="12" x="82" y="82"></rect>
                </svg>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant text-center px-4 mb-space-md">
                �? s�ng m�n h�nh t? d?ng t?i da d? m�y qu�t c?m tay c?a hoa ti�u/so�t v� nh?n di?n t?c th� ngay c? du?i tr?i
                n?ng.
            </p>
            <button
                class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold active:scale-[0.98] transition-transform"
                onclick="closeModal()">
                ��ng th? v�
            </button>
        </div>
    </div>
    <script>
        function toggleCheck(button) {
            const isChecked = button.getAttribute('data-checked') === 'true';
            const newState = !isChecked;
            button.setAttribute('data-checked', String(newState));

            const icon = button.querySelector('.material-symbols-outlined');
            if (newState) {
                button.classList.remove('bg-surface-container', 'text-on-surface');
                button.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
                icon.textContent = 'check_circle';
                icon.classList.remove('text-outline-variant');
            } else {
                button.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
                button.classList.add('bg-surface-container', 'text-on-surface');
                icon.textContent = 'radio_button_unchecked';
                icon.classList.add('text-outline-variant');
            }
            updateProgress();
        }

        function updateProgress() {
            const pills = document.querySelectorAll('.packing-pill');
            const checked = Array.from(pills).filter(p => p.getAttribute('data-checked') === 'true');
            const total = pills.length;
            const count = checked.length;

            const progressText = document.getElementById('progress-text');
            const progressBar = document.getElementById('progress-bar-fill');

            if (progressText && progressBar) {
                progressText.textContent = `${count}/${total} h?ng m?c`;
                const pct = Math.round((count / total) * 100);
                progressBar.style.width = pct + '%';
            }
        }

        function toggleModal(title, code) {
            const modal = document.getElementById('qr-modal');
            const sheet = modal.querySelector('div');
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-code').textContent = code;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.classList.add('opacity-100');
            sheet.classList.remove('translate-y-full');
            sheet.classList.add('translate-y-0');
        }

        function closeModal() {
            const modal = document.getElementById('qr-modal');
            const sheet = modal.querySelector('div');
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.classList.remove('opacity-100');
            sheet.classList.add('translate-y-full');
            sheet.classList.remove('translate-y-0');
        }

        document.getElementById('btn-sync-offline')?.addEventListener('click', function() {
            const syncText = document.getElementById('sync-text');
            const originalText = syncText.textContent;
            syncText.textContent = '�ang d?ng b?...';
            setTimeout(() => {
                syncText.textContent = '�� c?p nh?t m?i nh?t!';
                setTimeout(() => {
                    syncText.textContent = originalText;
                }, 2000);
            }, 1200);
        });
    </script>
@endsection
