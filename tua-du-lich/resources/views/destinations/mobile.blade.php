@extends('layouts.mobile')

@section('content')
<div class="flex flex-col w-full px-gutter-sm pt-space-md pb-space-lg">
    <!-- Header -->
    <div class="flex flex-col mb-space-md">
        <span class="font-label-caps text-label-caps text-primary uppercase font-bold">Khám phá</span>
        <h2 class="font-headline-md text-headline-md text-on-surface font-extrabold tracking-tight">Điểm đến nổi bật</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Hành trình khám phá các di sản văn hóa, thiên nhiên và ẩm thực tuyệt vời của Vĩnh Long.</p>
    </div>

    <!-- Destinations Grid (Mobile) -->
    <div class="flex flex-col gap-space-sm">
        @foreach($destinations as $dest)
        @php
            $images = is_array($dest->hinh_anh) ? $dest->hinh_anh : (is_string($dest->hinh_anh) ? json_decode($dest->hinh_anh, true) : []);
            $bgImage = $images && count($images) > 0 ? $images[0] : '';
        @endphp
        <a href="{{ route('destination', $dest->duong_dan) }}" class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm flex flex-col group block border border-surface-container-high/50">
            <div class="relative h-48 w-full overflow-hidden">
                <img src="{{ $bgImage }}" class="w-full h-full object-cover" alt="{{ $dest->ten }}" />
                <div class="absolute top-space-xs left-space-xs px-2.5 py-1 bg-secondary-fixed text-on-secondary-fixed rounded-full font-label-caps text-label-caps font-bold shadow-xs">
                    {{ $dest->category ? $dest->category->ten : 'Khám phá' }}
                </div>
                <div class="absolute top-space-xs right-space-xs px-2 py-0.5 bg-on-background/70 backdrop-blur-md rounded-full text-surface font-label-md text-label-md flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-secondary-fixed text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    <span>{{ $dest->danh_gia }}</span>
                </div>
            </div>
            <div class="p-space-md flex flex-col justify-between flex-grow gap-space-sm">
                <div>
                    <h3 class="font-title-md text-title-md font-bold text-on-surface line-clamp-2">{{ $dest->ten }}</h3>
                    
                    <div class="flex items-center gap-1.5 text-on-surface-variant mt-1.5">
                        <span class="material-symbols-outlined text-[16px]">location_on</span>
                        <span class="font-label-md text-label-md line-clamp-1">{{ $dest->vi_tri }}</span>
                    </div>
                </div>
                
                <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                    {{ $dest->mo_ta_ngan }}
                </p>

                <div class="flex items-center justify-between pt-space-xs border-t border-surface-container">
                    <span class="font-label-md text-label-md text-primary font-semibold">Xem chi tiết</span>
                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-space-lg flex justify-center pb-8">
        {{ $destinations->links('vendor.pagination.tailwind') }}
    </div>
</div>
@endsection
