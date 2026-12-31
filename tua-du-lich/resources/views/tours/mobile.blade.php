@extends('layouts.mobile')

@section('content')
<div class="flex flex-col w-full px-gutter-sm pt-space-md pb-space-lg">
    <!-- Header -->
    <div class="flex flex-col mb-space-md">
        <span class="font-label-caps text-label-caps text-primary uppercase font-bold">Tour trọn gói</span>
        <h2 class="font-headline-md text-headline-md text-on-surface font-extrabold tracking-tight">Hành trình trải nghiệm</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Thiết kế lịch trình chi tiết và tối ưu chi phí dành cho bạn.</p>
    </div>

    <!-- Tours Grid (Mobile) -->
    <div class="flex flex-col gap-space-md">
        @foreach($tours as $tour)
        @php
            $images = is_array($tour->hinh_anh) ? $tour->hinh_anh : (is_string($tour->hinh_anh) ? json_decode($tour->hinh_anh, true) : []);
            $bgImage = $images && count($images) > 0 ? $images[0] : '';
        @endphp
        <a href="{{ route('tourMobile', $tour->duong_dan) }}" class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm flex flex-col group block border border-surface-container-high/50 relative">
            <!-- Badge Tour mới -->
            <div class="absolute top-space-xs left-space-xs z-10">
                <span class="bg-error/95 backdrop-blur-sm text-on-error px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[14px] text-yellow-300" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
                    <span class="font-label-caps text-label-caps font-bold">Tour mới</span>
                </span>
            </div>

            <div class="relative h-48 w-full overflow-hidden">
                <img src="{{ $bgImage }}" class="w-full h-full object-cover" alt="{{ $tour->ten }}" />
            </div>
            
            <div class="p-space-md flex flex-col justify-between flex-grow gap-space-sm relative -mt-3 bg-surface-container-lowest rounded-t-xl z-20">
                <div class="mb-1">
                    <span class="px-2 py-1 rounded-md bg-primary/10 text-primary font-label-caps text-label-caps font-bold">Miền Tây</span>
                </div>
                
                <h3 class="font-title-md text-title-md font-bold text-on-surface line-clamp-2 leading-snug">{{ $tour->ten }}</h3>
                
                <div class="flex items-center gap-space-sm font-label-md text-label-md text-on-surface-variant mt-1">
                    <div class="flex items-center gap-1 bg-surface-container px-2 py-1 rounded-lg">
                        <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                        <span>{{ $tour->so_ngay }} Ngày</span>
                    </div>
                    <div class="flex items-center gap-1 bg-surface-container px-2 py-1 rounded-lg">
                        <span class="material-symbols-outlined text-[16px] text-primary">directions_car</span>
                        <span>Xe & Tàu</span>
                    </div>
                </div>

                <div class="flex justify-between items-end mt-2 pt-3 border-t border-surface-container">
                    <div>
                        <p class="font-label-caps text-label-caps text-on-surface-variant mb-0.5">Giá trọn gói từ</p>
                        <p class="font-title-md text-title-md font-extrabold text-primary">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</p>
                    </div>
                    <div class="px-4 py-2 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-bold flex items-center gap-1">
                        <span>Chi tiết</span>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-space-lg flex justify-center pb-8">
        {{ $tours->links('vendor.pagination.tailwind') }}
    </div>
</div>
@endsection
