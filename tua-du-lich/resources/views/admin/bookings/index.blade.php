@extends('layouts.admin')

@section('title', 'Đơn Đặt Tour & Vé QR - Vĩnh Long Tour')
@section('page_title', 'Đơn Đặt Tour & Vé Điện Tử')

@section('content')
<!-- 4 Thẻ Thống Kê Gọn Gàng -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card d-flex justify-content-between align-items-center">
      <div>
        <div class="text-secondary small mb-1">Tổng thực thu</div>
        <h4 class="fw-bold mb-0 text-primary font-mono">{{ number_format($summary['collected_amount'], 0, ',', '.') }}₫</h4>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary"><i class="bi bi-wallet2"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card d-flex justify-content-between align-items-center">
      <div>
        <div class="text-secondary small mb-1">Đã thanh toán 100%</div>
        <h4 class="fw-bold mb-0 text-dark font-mono">{{ $summary['paid'] }}</h4>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary"><i class="bi bi-check2-all"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card d-flex justify-content-between align-items-center">
      <div>
        <div class="text-secondary small mb-1">Đã đặt cọc 20%</div>
        <h4 class="fw-bold mb-0 text-dark font-mono">{{ $summary['deposited'] }}</h4>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary"><i class="bi bi-shield-check"></i></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card d-flex justify-content-between align-items-center">
      <div>
        <div class="text-secondary small mb-1">Chờ TT / Đã hủy</div>
        <h4 class="fw-bold mb-0 text-dark font-mono">{{ $summary['pending_payment'] }} / {{ $summary['cancelled'] }}</h4>
      </div>
      <div class="kpi-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-clock-history"></i></div>
    </div>
  </div>
</div>

<!-- Bộ Lọc -->
<div class="card p-3 mb-4">
  <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-2 align-items-center">
    <div class="col-md-5">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Tìm mã đơn, tên khách, SĐT, email...">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="all">-- Tất cả trạng thái ({{ $summary['total'] }}) --</option>
        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Đã thanh toán 100%</option>
        <option value="deposited" {{ request('status') === 'deposited' ? 'selected' : '' }}>Đã đặt cọc 20%</option>
        <option value="pending_payment" {{ request('status') === 'pending_payment' ? 'selected' : '' }}>Chờ thanh toán</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Tìm kiếm</button>
    </div>
    <div class="col-md-2">
      <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light border w-100">Đặt lại</a>
    </div>
  </form>
</div>

<!-- Bảng Đơn Đặt -->
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Mã vé</th>
          <th>Khách hàng</th>
          <th>Tour &amp; Ngày đi</th>
          <th>Số khách</th>
          <th>Tổng tiền</th>
          <th>Đã thu</th>
          <th>Trạng thái</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($bookings as $booking)
          @php
            $collected = $booking->trang_thai === 'paid'
              ? $booking->tong_tien
              : ($booking->trang_thai === 'deposited' ? ($booking->so_tien_coc ?: round($booking->tong_tien * 0.2)) : 0);
          @endphp
          <tr>
            <td class="font-mono fw-bold text-primary text-nowrap">#VL-{{ str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT) }}</td>
            <td>
              <div class="fw-semibold">{{ $booking->ten_khach_hang }}</div>
              <div class="text-secondary small font-mono">{{ $booking->sdt_khach_hang }}</div>
            </td>
            <td>
              <div class="fw-medium text-truncate" style="max-width: 220px;">{{ $booking->departure?->tour?->ten ?? 'Tour Lịch trình thông minh' }}</div>
              <div class="text-secondary small font-mono d-flex align-items-center gap-1 flex-wrap">
                <span>{{ $booking->departure?->ngay_khoi_hanh?->format('d/m/Y') ?? 'Linh hoạt' }}</span>
                @if($booking->isBaoTour())
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Bao tour (Xe riêng)</span>
                @endif
              </div>
            </td>
            <td class="text-nowrap small">
              {{ $booking->so_nguoi_lon }} NL{{ $booking->so_tre_em > 0 ? ', '.$booking->so_tre_em.' TE' : '' }}
            </td>
            <td class="font-mono fw-semibold text-nowrap">{{ number_format($booking->tong_tien, 0, ',', '.') }}₫</td>
            <td class="font-mono text-primary fw-semibold text-nowrap">{{ number_format($collected, 0, ',', '.') }}₫</td>
            <td class="text-nowrap">
              <form action="{{ route('admin.bookings.updateStatus', $booking) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="trang_thai" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                  <option value="paid" {{ $booking->trang_thai === 'paid' ? 'selected' : '' }}>Đã thu 100%</option>
                  <option value="deposited" {{ $booking->trang_thai === 'deposited' ? 'selected' : '' }}>Đã cọc 20%</option>
                  <option value="pending_payment" {{ $booking->trang_thai === 'pending_payment' ? 'selected' : '' }}>Chờ TT</option>
                  <option value="cancelled" {{ $booking->trang_thai === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
              </form>
            </td>
            <td class="text-end text-nowrap">
              <div class="d-inline-flex gap-1">
                <a href="{{ route('ticket', ['booking_id' => $booking->id]) }}" target="_blank" class="btn btn-icon btn-light border" title="Mở Vé QR">
                  <i class="bi bi-qr-code text-primary"></i>
                </a>
                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Xóa đơn đặt này?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-icon btn-light border text-danger" title="Xóa">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-secondary">Không tìm thấy đơn đặt tour nào.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
