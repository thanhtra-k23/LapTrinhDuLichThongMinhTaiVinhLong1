@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Danh sách <span class="text-green-700">Tour Trọn Gói</span></h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Lựa chọn những hành trình được thiết kế tỉ mỉ nhất để bạn có thể tận hưởng vẻ đẹp trọn vẹn của Vĩnh Long và miền Tây sông nước.</p>
        </div>

        <!-- Thanh Tìm Kiếm & Bộ Lọc Tour -->
        <form action="{{ route('tours') }}" method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5 mb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Tìm kiếm hành trình</label>
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nhập tên tour, Mang Thít, An Bình..."
                            class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                    </div>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Thời lượng</label>
                    <select name="so_ngay" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <option value="">Tất cả số ngày</option>
                        <option value="1" @selected(request('so_ngay') == '1')>1 Ngày</option>
                        <option value="2" @selected(request('so_ngay') == '2')>2 Ngày 1 Đêm</option>
                        <option value="3" @selected(request('so_ngay') == '3')>3 Ngày 2 Đêm</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Ngân sách</label>
                    <select name="muc_ngan_sach" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <option value="">Tất cả mức giá</option>
                        <option value="Tiết kiệm" @selected(request('muc_ngan_sach') === 'Tiết kiệm')>Tiết kiệm</option>
                        <option value="Tiêu chuẩn" @selected(request('muc_ngan_sach') === 'Tiêu chuẩn')>Tiêu chuẩn</option>
                        <option value="Cao cấp" @selected(request('muc_ngan_sach') === 'Cao cấp')>Cao cấp</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Sắp xếp</label>
                    <select name="sort" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <option value="">Mới nhất</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá thấp đến cao</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá cao đến thấp</option>
                    </select>
                </div>
                <div class="lg:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-green-700 hover:bg-green-800 text-white text-sm font-bold rounded-xl shadow-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                        <i class="fas fa-filter text-xs"></i> Lọc
                    </button>
                    @if(request()->hasAny(['q', 'so_ngay', 'muc_ngan_sach', 'sort']))
                        <a href="{{ route('tours') }}" class="py-2.5 px-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-xl transition flex items-center justify-center" title="Xóa bộ lọc">
                            <i class="fas fa-redo-alt text-xs"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if($tours->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-xs mb-12">
                <i class="fas fa-route text-4xl text-gray-300 mb-3 block"></i>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Không tìm thấy tour phù hợp</h3>
                <p class="text-sm text-gray-500 mb-4">Vui lòng thử từ khóa hoặc tiêu chí lọc khác.</p>
                <a href="{{ route('tours') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 text-white text-sm font-bold rounded-xl hover:bg-green-800 transition">
                    Xem tất cả tour
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @foreach($tours as $tour)
            <div class="group relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm flex flex-col transform transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(0,100,255,0.25)] z-0 hover:z-10 h-full">
                <!-- Image Area -->
                <a href="{{ route('tour', $tour->duong_dan) }}" class="block relative h-[230px] w-full overflow-hidden">
                    <div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-700 ease-out" style="background-image: url('{{ is_array($tour->hinh_anh) ? $tour->hinh_anh[0] ?? '' : '' }}')">
                    </div>
                    
                    <!-- Badge Top Left -->
                    <div class="absolute top-3 left-3">
                        <span class="bg-red-500/95 backdrop-blur-sm text-white text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5">
                            <i class="fas fa-fire text-yellow-300"></i> Tour mới
                        </span>
                    </div>
                    
                    <!-- Badge Bottom Right (Xem nhanh) -->
                    <div class="absolute bottom-6 right-3">
                        <span class="bg-black/60 backdrop-blur-md text-yellow-400 border border-yellow-400/30 text-[11px] font-medium px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                            <i class="far fa-eye text-xs"></i> Khám phá
                        </span>
                    </div>
                </a>
                
                <!-- Ô thông tin (Nhỏ lại, Inset box) -->
                <div class="bg-white rounded-xl mx-2 mb-2 -mt-4 relative z-10 border border-gray-100 flex flex-col p-4 shadow-sm flex-1">
                    <!-- Category Tag -->
                    <div class="mb-2">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-green-700 bg-green-50 px-2 py-1 rounded-md">Miền Tây</span>
                    </div>
                    
                    <!-- Title -->
                    <a href="{{ route('tour', $tour->duong_dan) }}" class="mb-3">
                        <h3 class="font-bold text-gray-900 text-[14px] leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                            {{ $tour->ten }}
                        </h3>
                    </a>
                    
                    <!-- Duration & Transport -->
                    <div class="flex items-center gap-3 text-[12px] text-gray-500 mb-5">
                        <span class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md">
                            <i class="far fa-clock text-green-600"></i> {{ $tour->so_ngay }} Ngày
                        </span>
                        <span class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md">
                            <i class="fas fa-car-side text-green-600"></i> Xe & Tàu
                        </span>
                    </div>
                    
                    <!-- Footer -->
                    <div class="flex justify-between items-end mt-auto pt-2 relative border-t border-gray-50">
                        <div class="pt-2">
                            <p class="text-[11px] text-gray-500 mb-0.5">Giá trọn gói từ:</p>
                            <p class="text-[17px] font-bold text-primary">{{ number_format($tour->gia_tong, 0, ',', '.') }}đ</p>
                        </div>
                        <!-- View Details Button (Attached to bottom right of info box) -->
                        <a href="{{ route('tour', $tour->duong_dan) }}" class="absolute -bottom-4 -right-4 bg-primary text-white text-[12px] font-medium px-4 py-2.5 rounded-tl-xl rounded-br-xl hover:bg-green-800 transition-colors shadow-sm">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="flex justify-center mt-12">
            {{ $tours->links() }}
        </div>
    </div>
</div>
@endsection
