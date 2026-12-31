@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight flex items-center gap-2.5">
                    <i class="fas fa-bookmark text-emerald-700"></i>
                    <span>Lịch trình thông minh đã lưu</span>
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Xem lại, mở chỉnh sửa tiếp trên bản đồ hoặc xóa các lịch trình tự túc bạn đã lưu.
                </p>
            </div>
            <a href="{{ route('planner') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Tạo lịch trình mới</span>
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-semibold text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if($savedItineraries->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-10 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto">
                    <i class="fas fa-route text-2xl"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Bạn chưa lưu lịch trình thông minh nào</h2>
                <p class="text-sm text-gray-500 max-w-md mx-auto">
                    Hãy tạo một lịch trình tự túc xuất phát từ Trường Đại học Trà Vinh (TVU) và bấm nút <strong>Lưu lịch trình</strong> để giữ lại tại đây.
                </p>
                <div class="pt-2">
                    <a href="{{ route('planner') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-green-700 hover:bg-green-800 text-white text-sm font-bold transition">
                        <i class="fas fa-compass text-xs"></i>
                        <span>Bắt đầu lập lịch trình</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($savedItineraries as $item)
                    @php
                        $originLabel = is_array($item->diem_xuat_phat) ? ($item->diem_xuat_phat['name'] ?? 'Trường Đại học Trà Vinh (TVU)') : 'Trường Đại học Trà Vinh (TVU)';
                        $vehicleLabel = $item->phuong_tien === 'o_to' ? 'Ô tô' : 'Xe máy';
                    @endphp
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between gap-4 hover:border-emerald-300 transition">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-base font-extrabold text-gray-900 leading-snug">
                                    {{ $item->tieu_de }}
                                </h2>
                                <span class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                                    {{ $item->so_ngay }} ngày
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-2 text-xs text-gray-600">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-200">
                                    <i class="fas fa-map-marker-alt text-emerald-700"></i>
                                    {{ $originLabel }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-200">
                                    <i class="fas fa-road text-sky-700"></i>
                                    ~{{ number_format((float) $item->tong_quang_duong_km, 1) }} km
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-200">
                                    <i class="fas fa-users text-amber-700"></i>
                                    {{ $item->so_nguoi }} người • {{ $vehicleLabel }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs text-gray-500">
                                <span>Lưu lúc {{ $item->created_at?->format('H:i d/m/Y') }}</span>
                                <span class="font-extrabold text-emerald-700 text-sm">
                                    ~{{ number_format((int) $item->tong_chi_phi, 0, ',', '.') }}đ
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100 flex-wrap">
                            @if($item->share_token)
                                <button type="button"
                                    onclick="navigator.clipboard && navigator.clipboard.writeText('{{ route('planner', ['share' => $item->share_token]) }}'); alert('Đã sao chép link chia sẻ công khai!');"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-sky-200 bg-sky-50 hover:bg-sky-100 text-sky-800 text-xs font-bold transition cursor-pointer">
                                    <i class="fas fa-share-alt"></i>
                                    <span>Chia sẻ</span>
                                </button>
                            @endif
                            <form method="POST" action="{{ route('planner.saved.destroy', $item) }}"
                                onsubmit="return confirm('Bạn có chắc muốn xóa lịch trình đã lưu này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition cursor-pointer">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>Xóa</span>
                                </button>
                            </form>
                            <a href="{{ route('planner', ['saved' => $item->id]) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-green-700 hover:bg-green-800 text-white text-xs font-bold shadow-sm transition">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Mở lại lịch trình</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
