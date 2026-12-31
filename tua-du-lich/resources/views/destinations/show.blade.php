@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full bg-gray-50 min-h-screen pb-16">
  <!-- Breadcrumb -->
  <section class="w-full bg-white shadow-sm border-b border-gray-100 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-gray-500 flex-wrap">
        <a class="hover:text-green-700 transition-colors flex items-center gap-1 font-medium" href="{{ route('home') }}">
          <i class="fas fa-home"></i> Trang chủ
        </a>
        <span class="text-gray-300 font-bold">/</span>
        <a class="hover:text-green-700 transition-colors font-medium" href="{{ route('destinations') }}">Điểm đến</a>
        <span class="text-gray-300 font-bold">/</span>
        <span class="text-gray-900 font-semibold truncate">{{ $destination->ten }}</span>
      </nav>
    </div>
  </section>

  <!-- Destination Header -->
  <section class="w-full pt-8 pb-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-2 mb-6">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1 text-gray-500 text-sm font-medium bg-gray-100 px-3 py-1 rounded-full">
            <i class="fas fa-map-marker-alt text-green-700"></i> {{ $destination->vi_tri }}
          </span>
          <span class="inline-flex items-center gap-1 text-gray-500 text-sm font-medium bg-gray-100 px-3 py-1 rounded-full">
            <i class="fas fa-tag text-green-700"></i> {{ $destination->category ? $destination->category->ten : 'Khám phá' }}
          </span>
        </div>
        <h1 class="text-3xl md:text-5xl font-bold text-gray-900 tracking-tight mt-2 leading-tight">
          {{ $destination->ten }}
        </h1>
        <p class="text-lg md:text-xl text-gray-600 mt-2 font-medium">
          {{ $destination->mo_ta_ngan }}
        </p>
      </div>

      <!-- Main Image -->
      @php
        $images = is_array($destination->hinh_anh) ? $destination->hinh_anh : (is_string($destination->hinh_anh) ? json_decode($destination->hinh_anh, true) : []);
        $bgImage = $images && count($images) > 0 ? $images[0] : '';
      @endphp
      <div class="w-full relative rounded-2xl overflow-hidden shadow-lg h-[400px] md:h-[500px]">
        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 hover:scale-105" style="background-image: url('{{ $bgImage }}')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-6 left-6 flex items-center gap-3">
           <span class="bg-white/90 backdrop-blur-md text-gray-900 text-sm font-bold px-4 py-2 rounded-xl shadow flex items-center gap-1">
             <i class="fas fa-star text-yellow-400"></i> {{ $destination->danh_gia }} Đánh giá
           </span>
        </div>
      </div>
      
      <!-- Content Details -->
      <div class="mt-12 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-10">
        <div class="prose prose-lg prose-green max-w-none text-gray-700">
          {!! $destination->mo_ta_chi_tiet !!}
        </div>
      </div>
      
      <!-- Related Tours -->
      @if($relatedTours->count() > 0)
      <div class="mt-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Các Tour có đi qua <span class="text-green-700">{{ $destination->ten }}</span></h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($relatedTours as $tour)
          <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col group h-full">
            <div class="relative h-48 overflow-hidden">
              <div class="w-full h-full bg-cover bg-center group-hover:scale-110 transition-transform duration-500" style="background-image: url('{{ is_array($tour->hinh_anh) ? ($tour->hinh_anh[0] ?? '') : '' }}')"></div>
              <span class="absolute bottom-3 right-3 px-3 py-1 rounded-lg bg-gray-900/80 text-white font-medium text-sm backdrop-blur-sm">{{ $tour->so_ngay }}N{{ $tour->so_dem }}Đ</span>
            </div>
            <div class="p-6 flex-1 flex flex-col">
              <div class="mb-3">
                 <span class="text-xs font-bold text-green-700 uppercase tracking-wider bg-green-50 px-2.5 py-1 rounded-md">{{ $tour->muc_ngan_sach ?? 'Tiêu chuẩn' }}</span>
              </div>
              <a href="{{ route('tour', $tour->duong_dan) }}">
                  <h3 class="text-lg font-bold text-gray-900 hover:text-green-700 transition-colors mb-2 line-clamp-2">{{ $tour->ten }}</h3>
              </a>
              <p class="text-gray-500 text-sm line-clamp-2 mb-6">{{ $tour->tom_tat }}</p>
              
              <div class="pt-4 border-t border-gray-100 flex items-center justify-between mt-auto">
                <div>
                  <span class="text-gray-500 text-xs block mb-1">Giá từ</span>
                  <span class="text-lg text-green-700 font-bold">{{ number_format($tour->gia_tong ?? $tour->gia_co_ban, 0, ',', '.') }}đ</span>
                </div>
                <a class="px-5 py-2.5 rounded-xl bg-green-700 hover:bg-green-800 text-white font-medium shadow-sm transition-colors text-sm" href="{{ route('tour', $tour->duong_dan) }}">
                  Chi tiết <i class="fas fa-arrow-right ml-1"></i>
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @else
      <div class="mt-12 text-center p-10 bg-white rounded-2xl shadow-sm border border-gray-100">
        <i class="far fa-compass text-4xl text-gray-300 mb-4 block"></i>
        <p class="text-gray-500 mb-6">Chưa có tour nào khả dụng cho điểm đến này.</p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-green-700 text-white font-medium rounded-xl shadow-sm hover:bg-green-800 transition-colors">
          Khám phá các Tour khác
        </a>
      </div>
      @endif
    </div>
  </section>
</div>
@endsection
