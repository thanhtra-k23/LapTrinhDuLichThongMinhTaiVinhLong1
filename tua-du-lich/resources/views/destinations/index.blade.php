@extends('layouts.app')

@section('content')
    <div class="max-w-[1360px] mx-auto px-margin-sm md:px-margin-md lg:px-margin-lg pt-28 pb-16">
        <div class="mb-8">
            <h1 class="font-display-hero text-display-hero text-on-surface mb-4">Khám Phá <span class="text-primary">Vĩnh
                    Long</span></h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Vùng đất địa linh nhân kiệt với những miệt
                vườn trù phú, di sản văn hóa lâu đời và thiên nhiên tuyệt đẹp chờ bạn khám phá.</p>
        </div>

        <!-- Thanh Tìm Kiếm & Lọc Điểm Đến -->
        <form action="{{ route('destinations') }}" method="GET" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-5 mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Tìm điểm tham quan</label>
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nhập tên địa danh, huyện, cù lao..."
                            class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Danh mục khám phá</label>
                    <select name="category_id" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <option value="">Tất cả danh mục</option>
                        @if(isset($categories))
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->ten }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Loại vé</label>
                    <select name="price_type" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-600 focus:outline-none">
                        <option value="">Tất cả</option>
                        <option value="free" @selected(request('price_type') === 'free')>Miễn phí vé vào</option>
                        <option value="paid" @selected(request('price_type') === 'paid')>Có vé tham quan</option>
                    </select>
                </div>
                <div class="lg:col-span-3 flex gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-green-700 hover:bg-green-800 text-white text-sm font-bold rounded-xl shadow-xs transition cursor-pointer flex items-center justify-center gap-1.5">
                        <i class="fas fa-filter text-xs"></i> Tìm kiếm
                    </button>
                    @if(request()->hasAny(['q', 'category_id', 'price_type', 'sort']))
                        <a href="{{ route('destinations') }}" class="py-2.5 px-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold rounded-xl transition flex items-center justify-center" title="Xóa bộ lọc">
                            <i class="fas fa-redo-alt text-xs"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if($destinations->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-xs mb-10">
                <i class="fas fa-map-marked-alt text-4xl text-gray-300 mb-3 block"></i>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Không tìm thấy điểm đến phù hợp</h3>
                <p class="text-sm text-gray-500 mb-4">Hãy thử tìm với từ khóa hoặc danh mục khác.</p>
                <a href="{{ route('destinations') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 text-white text-sm font-bold rounded-xl hover:bg-green-800 transition">
                    Xem tất cả điểm đến
                </a>
            </div>
        @endif

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($destinations as $dest)
                <div
                    class="group relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm flex flex-col transform transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(0,100,255,0.25)] z-0 hover:z-10">
                    <!-- Image Area -->
                    <a href="{{ route('destination', $dest->duong_dan) }}"
                        class="block relative h-[230px] w-full overflow-hidden">
                        <div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-700 ease-out"
                            style="background-image: url('{{ is_array($dest->hinh_anh) ? $dest->hinh_anh[0] ?? '' : '' }}')">
                        </div>

                        <!-- Badge Top Left -->
                        <div class="absolute top-3 left-3">
                            <span
                                class="bg-blue-50/95 backdrop-blur-sm text-blue-700 text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                Đánh giá: {{ $dest->danh_gia }} <i class="fas fa-star text-[10px] text-yellow-500"></i>
                            </span>
                        </div>

                        <!-- Badge Bottom Right (Xem nhanh) -->
                        <div class="absolute bottom-6 right-3">
                            <span
                                class="bg-black/60 backdrop-blur-md text-yellow-400 border border-yellow-400/30 text-[11px] font-medium px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                                <i class="far fa-eye text-[10px]"></i> Khám phá
                            </span>
                        </div>
                    </a>

                    <!-- Ô thông tin (Nhỏ lại, Inset box) -->
                    <div
                        class="bg-white rounded-xl mx-2 mb-2 -mt-4 relative z-10 border border-gray-100 flex flex-col p-4 shadow-sm flex-1">
                        <!-- Title -->
                        <a href="{{ route('destination', $dest->duong_dan) }}" class="mb-3">
                            <h3
                                class="font-bold text-gray-900 text-[14px] leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                                <span
                                    class="inline-flex items-center justify-center bg-green-100 border border-green-200 text-green-700 text-[9px] w-4 h-4 rounded-full mr-1 align-middle"><i
                                        class="fas fa-map-pin text-[7px]"></i></span>
                                {{ $dest->ten }}
                            </h3>
                        </a>

                        <!-- Location & Category -->
                        <div class="flex items-center justify-between text-[12px] text-gray-500 mb-3">
                            <span class="flex items-center gap-1.5 truncate max-w-[60%]">
                                <i class="fas fa-map-marker-alt text-gray-400"></i> <span
                                    class="truncate">{{ $dest->vi_tri }}</span>
                            </span>
                            <span class="flex items-center gap-1.5 shrink-0">
                                <i class="fas fa-tag text-gray-400"></i> <span
                                    class="truncate max-w-[70px]">{{ $dest->category ? $dest->category->ten : 'Khám phá' }}</span>
                            </span>
                        </div>

                        <!-- Best time to visit -->
                        @if ($dest->thoi_gian_dep_nhat)
                            <div class="flex items-center gap-1.5 text-[11px] text-gray-500 mb-5">
                                <i class="far fa-calendar-alt text-gray-400"></i> <span class="truncate">Đẹp nhất:
                                    {{ $dest->thoi_gian_dep_nhat }}</span>
                            </div>
                        @else
                            <div class="mb-5 h-[16px]"></div>
                        @endif

                        <!-- Footer -->
                        <div class="flex justify-between items-end mt-auto pt-2 relative">
                            <div>
                                <p class="text-[11px] text-gray-500 mb-0.5">Vé vào cổng:</p>
                                <p class="text-[16px] font-bold text-primary">
                                    {{ $dest->gia_ve > 0 ? number_format($dest->gia_ve, 0, ',', '.') . 'đ' : 'Miễn phí' }}
                                </p>
                            </div>
                            <!-- View Details Button (Attached to bottom right of info box) -->
                            <a href="{{ route('destination', $dest->duong_dan) }}"
                                class="absolute -bottom-4 -right-4 bg-primary text-white text-[12px] font-medium px-4 py-2.5 rounded-tl-xl rounded-br-xl hover:bg-green-800 transition-colors shadow-sm">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex justify-center">
            {{ $destinations->links() }}
        </div>
    </div>
@endsection
