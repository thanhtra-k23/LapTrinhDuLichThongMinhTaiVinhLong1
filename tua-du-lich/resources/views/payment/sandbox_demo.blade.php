@extends('layouts.app')

@section('title', 'Cổng thanh toán điện tử VNPay | Vĩnh Long Tour')

@section('content')
<div class="min-h-screen bg-slate-50 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- VNPay Header Banner -->
        <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden mb-6">
            <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-white text-blue-600 flex items-center justify-center font-extrabold text-xl shadow-md">
                        <span>VN</span>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-200">Cổng Thanh Toán Điện Tử</span>
                        <h1 class="text-xl sm:text-2xl font-black tracking-tight">VNPAY Sandbox Gateway</h1>
                    </div>
                </div>
                <span class="bg-amber-400 text-slate-950 text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm animate-pulse">
                    Môi trường Test
                </span>
            </div>

            <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                Hệ thống đang chạy chế độ mô phỏng thanh toán trực tuyến bảo đảm an toàn. Bạn có thể sử dụng thông tin thẻ thử nghiệm NCB bên dưới để hoàn tất giao dịch.
            </p>
        </div>

        <!-- Payment Details Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-6">
            <!-- Order Summary Banner -->
            <div class="bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200/80 space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Mã đơn đặt tour</span>
                        <p class="text-base font-extrabold text-slate-900">#PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $isDeposit ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                        {{ $isDeposit ? '⚡ Đặt cọc 20% giữ vé' : 'Thanh toán 100% trọn gói' }}
                    </span>
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Tour trải nghiệm:</span>
                        <span class="font-bold text-slate-900 text-right">{{ $booking->departure->tour->ten }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Khách hàng đại diện:</span>
                        <span class="font-semibold text-slate-800">{{ $booking->ten_khach_hang }} ({{ $booking->sdt_khach_hang }})</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Số lượng hành khách:</span>
                        <span class="font-semibold text-slate-800">{{ $booking->so_nguoi_lon }} Người lớn @if($booking->so_tre_em > 0), {{ $booking->so_tre_em }} Trẻ em @endif</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Tổng giá trị đơn hàng:</span>
                        <span class="font-bold text-slate-800">{{ number_format($booking->tong_tien, 0, ',', '.') }} VNĐ</span>
                    </div>

                    @if($isDeposit)
                    <div class="flex justify-between text-amber-700 bg-amber-50/80 p-2 rounded-lg font-medium">
                        <span>Tiền còn lại thu tại bến tàu (80%):</span>
                        <span class="font-bold">{{ number_format($booking->so_tien_con_lai, 0, ',', '.') }} VNĐ</span>
                    </div>
                    @endif
                </div>

                <!-- Big Amount to Pay Now -->
                <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Số tiền cần thanh toán ngay:</span>
                        @if($isDeposit)
                        <p class="text-[11px] text-amber-600 font-semibold">(20% Đặt cọc bảo đảm giữ chỗ)</p>
                        @endif
                    </div>
                    <span class="text-2xl sm:text-3xl font-black text-blue-700 tracking-tight">
                        {{ number_format($amount, 0, ',', '.') }} <span class="text-sm font-bold text-slate-500">VNĐ</span>
                    </span>
                </div>
            </div>

            <!-- Sandbox Test Card NCB Box -->
            <div class="bg-gradient-to-br from-blue-50/70 to-indigo-50/50 rounded-2xl p-5 border border-blue-100 space-y-3">
                <div class="flex items-center gap-2 text-blue-900 font-bold text-sm">
                    <i class="fas fa-credit-card text-blue-600"></i>
                    <span>Thông tin thẻ thử nghiệm VNPay (Test Credentials):</span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-white p-2.5 rounded-xl border border-blue-100 shadow-2xs">
                        <span class="text-[10px] text-slate-400 block uppercase font-semibold">Ngân hàng</span>
                        <span class="font-bold text-slate-800 text-sm">NCB (Quốc Dân)</span>
                    </div>
                    <div class="bg-white p-2.5 rounded-xl border border-blue-100 shadow-2xs">
                        <span class="text-[10px] text-slate-400 block uppercase font-semibold">Số thẻ ATM</span>
                        <span class="font-mono font-bold text-blue-800 text-sm">9704198526191432198</span>
                    </div>
                    <div class="bg-white p-2.5 rounded-xl border border-blue-100 shadow-2xs">
                        <span class="text-[10px] text-slate-400 block uppercase font-semibold">Tên chủ thẻ</span>
                        <span class="font-bold text-slate-800 text-sm uppercase">NGUYEN VAN A</span>
                    </div>
                    <div class="bg-white p-2.5 rounded-xl border border-blue-100 shadow-2xs">
                        <span class="text-[10px] text-slate-400 block uppercase font-semibold">Ngày phát hành / OTP</span>
                        <span class="font-mono font-bold text-emerald-700 text-sm">07/15 • OTP: 123456</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3 pt-2">
                <a href="{{ route('payment.demo.confirm', ['booking_id' => $booking->id]) }}"
                    class="w-full py-4 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-base rounded-2xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2 transition active:scale-[0.99] cursor-pointer">
                    <i class="fas fa-check-circle text-lg"></i>
                    <span>Xác Nhận Thanh Toán Thành Công (Mô Phỏng 00)</span>
                </a>

                <a href="{{ route('checkout', ['tour_id' => $booking->departure->id_tua]) }}"
                    class="w-full py-3 px-6 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-2xl flex items-center justify-center gap-2 transition cursor-pointer">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Hủy giao dịch & quay lại đơn hàng</span>
                </a>
            </div>

            <p class="text-[11px] text-center text-slate-400">
                🔒 Kết nối được bảo vệ bởi tiêu chuẩn mã hóa SSL 256-bit và thuật toán băm SHA-512 VNPAY.
            </p>
        </div>
    </div>
</div>
@endsection
