@extends('layouts.admin')

@section('title', 'Tổng Quan & KPI - Quản Trị Vĩnh Long Tour')
@section('page_title', 'Tổng Quan Hệ Thống & KPI')

@section('content')
<!-- 4 Thẻ KPI Tối Giản -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card h-100 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-medium mb-1">Doanh thu thực thu</div>
        <h4 class="fw-bold mb-1 text-primary font-mono">{{ number_format($actualRevenue, 0, ',', '.') }}₫</h4>
        <div class="text-secondary" style="font-size: 0.76rem;">GMV: {{ number_format($totalGmv, 0, ',', '.') }}₫</div>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary">
        <i class="bi bi-wallet2"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card h-100 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-medium mb-1">Đơn đặt Tour</div>
        <h4 class="fw-bold mb-1 text-dark font-mono">{{ $totalBookings }}</h4>
        <div class="text-primary fw-medium" style="font-size: 0.76rem;">
          {{ $statusCounts['paid'] + $statusCounts['deposited'] }} đơn đã cọc / TT
        </div>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary">
        <i class="bi bi-ticket-perforated"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card h-100 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-medium mb-1">Tour đang khai thác</div>
        <h4 class="fw-bold mb-1 text-dark font-mono">{{ $totalTours }}</h4>
        <div class="text-secondary" style="font-size: 0.76rem;">{{ $totalDepartures }} lịch khởi hành</div>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary">
        <i class="bi bi-map"></i>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card h-100 d-flex align-items-center justify-content-between">
      <div>
        <div class="text-secondary small fw-medium mb-1">Điểm đến GPS</div>
        <h4 class="fw-bold mb-1 text-dark font-mono">{{ $totalDestinations }}</h4>
        <div class="text-warning-emphasis fw-medium" style="font-size: 0.76rem;">
          <i class="bi bi-star-fill text-warning me-1"></i>{{ $avgRating }}/5.0 ({{ $totalReviews }} đánh giá)
        </div>
      </div>
      <div class="kpi-icon bg-primary-subtle text-primary">
        <i class="bi bi-geo-alt"></i>
      </div>
    </div>
  </div>
</div>

<!-- Hàng Biểu Đồ -->
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="card h-100 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Doanh Thu &amp; Giá Tour (Triệu VNĐ)</h6>
        <a href="{{ route('admin.tours.index') }}" class="btn btn-sm btn-outline-primary">Quản lý Tour</a>
      </div>
      <div style="height: 270px;">
        <canvas id="tourRevenueChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Trạng Thái Đơn Đặt</h6>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light border">Chi tiết</a>
      </div>
      <div class="d-flex align-items-center justify-content-center" style="height: 250px;">
        <canvas id="bookingStatusChart"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Bảng Đơn Đặt Mới Nhất -->
<div class="card">
  <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0">Đơn Đặt Tour Gần Đây</h6>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">
      Tất cả đơn đặt <i class="bi bi-arrow-right"></i>
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Mã vé</th>
          <th>Khách hàng</th>
          <th>Tour du lịch</th>
          <th>Khởi hành</th>
          <th>Tổng tiền</th>
          <th>Đã thu</th>
          <th>Trạng thái</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentBookings as $booking)
          @php
            $collected = $booking->trang_thai === 'paid'
              ? $booking->tong_tien
              : ($booking->trang_thai === 'deposited' ? ($booking->so_tien_coc ?: round($booking->tong_tien * 0.2)) : 0);
          @endphp
          <tr>
            <td class="font-mono fw-bold text-primary text-nowrap">#VL-{{ str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT) }}</td>
            <td>
              <div class="fw-semibold text-dark">{{ $booking->ten_khach_hang }}</div>
              <div class="text-secondary small font-mono">{{ $booking->sdt_khach_hang }}</div>
            </td>
            <td>
              <div class="fw-medium text-truncate" style="max-width: 240px;">{{ $booking->departure?->tour?->ten ?? 'Tour Vĩnh Long' }}</div>
              <div class="text-secondary small">{{ $booking->so_nguoi_lon }} người lớn{{ $booking->so_tre_em > 0 ? ', '.$booking->so_tre_em.' trẻ em' : '' }}</div>
            </td>
            <td class="font-mono small text-nowrap">{{ $booking->departure?->ngay_khoi_hanh?->format('d/m/Y') ?? 'Linh hoạt' }}</td>
            <td class="font-mono fw-semibold text-nowrap">{{ number_format($booking->tong_tien, 0, ',', '.') }}₫</td>
            <td class="font-mono text-primary fw-semibold text-nowrap">{{ number_format($collected, 0, ',', '.') }}₫</td>
            <td class="text-nowrap">
              @if($booking->trang_thai === 'paid')
                <span class="travel-badge badge-eco"><i class="bi bi-check-circle-fill"></i> Đã TT 100%</span>
              @elseif($booking->trang_thai === 'deposited')
                <span class="travel-badge badge-ai"><i class="bi bi-shield-check"></i> Đã cọc 20%</span>
              @elseif($booking->trang_thai === 'cancelled')
                <span class="badge bg-danger-subtle text-danger">Đã hủy</span>
              @else
                <span class="travel-badge badge-hot"><i class="bi bi-clock"></i> Chờ TT</span>
              @endif
            </td>
            <td class="text-end text-nowrap">
              <div class="d-inline-flex gap-1">
                @if($booking->trang_thai !== 'paid')
                  <form action="{{ route('admin.bookings.updateStatus', $booking) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="trang_thai" value="paid">
                    <button type="submit" class="btn btn-icon btn-outline-primary" title="Xác nhận thu đủ 100%">
                      <i class="bi bi-check2-all"></i>
                    </button>
                  </form>
                @endif
                <a href="{{ route('ticket', ['booking_id' => $booking->id]) }}" target="_blank" class="btn btn-icon btn-light border" title="Xem vé QR">
                  <i class="bi bi-qr-code"></i>
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-secondary">Chưa có đơn đặt tour nào.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const tourStats = @json($toursWithStats);
  const statusCounts = @json($statusCounts);

  const ctxBar = document.getElementById('tourRevenueChart');
  if (ctxBar) {
    new Chart(ctxBar, {
      type: 'bar',
      data: {
        labels: tourStats.map(item => item.ten),
        datasets: [
          {
            label: 'Thực thu (Triệu ₫)',
            data: tourStats.map(item => item.doanh_thu_trieu),
            backgroundColor: '#15803d',
            borderRadius: 6
          },
          {
            label: 'Giá Tour (Triệu ₫)',
            data: tourStats.map(item => item.gia_co_ban_trieu),
            backgroundColor: '#86efac',
            borderRadius: 6
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'top' }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { callback: value => value + ' Tr' }
          }
        }
      }
    });
  }

  const ctxPie = document.getElementById('bookingStatusChart');
  if (ctxPie) {
    new Chart(ctxPie, {
      type: 'doughnut',
      data: {
        labels: ['Đã TT 100%', 'Đã cọc 20%', 'Chờ TT', 'Đã hủy'],
        datasets: [{
          data: [
            statusCounts.paid || 0,
            statusCounts.deposited || 0,
            statusCounts.pending_payment || 0,
            statusCounts.cancelled || 0
          ],
          backgroundColor: ['#15803d', '#0d9488', '#f59e0b', '#ef4444'],
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
        }
      }
    });
  }
});
</script>
@endpush
