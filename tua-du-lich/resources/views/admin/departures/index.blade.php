@extends('layouts.admin')

@section('title', 'Lịch Khởi Hành - Vĩnh Long Tour')
@section('page_title', 'Lịch Khởi Hành & Chỗ Trống')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <form action="{{ route('admin.departures.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
    <select name="tour_id" class="form-select form-select-sm" style="width: 240px;" onchange="this.form.submit()">
      <option value="all">-- Tất cả Tour ({{ $departures->count() }}) --</option>
      @foreach($tours as $t)
        <option value="{{ $t->id }}" {{ (string) request('tour_id') === (string) $t->id ? 'selected' : '' }}>
          {{ $t->ten }}
        </option>
      @endforeach
    </select>

    <select name="status" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
      <option value="all">-- Trạng thái --</option>
      <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Nhận khách</option>
      <option value="full" {{ request('status') === 'full' ? 'selected' : '' }}>Kín chỗ</option>
      <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
      <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
    </select>
  </form>

  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createDepartureModal">
    <i class="bi bi-plus-lg"></i> Mở Lịch Mới
  </button>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Tour du lịch</th>
          <th>Ngày khởi hành</th>
          <th>Giá vé</th>
          <th>Hướng dẫn viên</th>
          <th style="width: 170px;">Chỗ trống</th>
          <th>Trạng thái</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($departures as $dep)
          @php
            $total = max(1, (int) $dep->tong_so_cho);
            $booked = max(0, $total - (int) $dep->so_cho_trong);
            $percent = min(100, round(($booked / $total) * 100));
            $editData = [
              'id' => $dep->id,
              'id_tua' => $dep->id_tua,
              'id_huong_dan_vien' => $dep->id_huong_dan_vien,
              'ngay_khoi_hanh' => $dep->ngay_khoi_hanh?->format('Y-m-d'),
              'ngay_ket_thuc' => $dep->ngay_ket_thuc?->format('Y-m-d'),
              'gia' => (int) $dep->gia,
              'tong_so_cho' => (int) $dep->tong_so_cho,
              'so_cho_trong' => (int) $dep->so_cho_trong,
              'trang_thai' => $dep->trang_thai,
              'update_url' => route('admin.departures.update', $dep),
            ];
          @endphp
          <tr>
            <td>
              <a href="{{ route('admin.tours.show', $dep->id_tua) }}" class="fw-semibold text-dark text-decoration-none">
                {{ $dep->tour?->ten ?? 'Tour #'.$dep->id_tua }}
              </a>
              @if($dep->isBaoTour())
                <div class="mt-1"><span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Đoàn riêng (Bao xe)</span></div>
              @endif
            </td>
            <td class="font-mono small text-nowrap">
              <span class="text-primary fw-semibold">{{ $dep->ngay_khoi_hanh?->format('d/m/Y') }}</span>
              <span class="text-secondary">&rarr; {{ $dep->ngay_ket_thuc?->format('d/m/Y') }}</span>
            </td>
            <td class="font-mono fw-semibold text-primary text-nowrap">{{ number_format($dep->gia, 0, ',', '.') }}₫</td>
            <td class="small text-nowrap">
              {{ $dep->guide?->ten ?? 'Chưa phân công' }}
            </td>
            <td>
              <div class="d-flex justify-content-between small mb-1" style="font-size: 0.74rem;">
                <span>{{ $dep->so_cho_trong }}/{{ $dep->tong_so_cho }} chỗ</span>
                <span class="font-mono">{{ $percent }}%</span>
              </div>
              <div class="progress" style="height: 5px;">
                <div class="progress-bar bg-primary" style="width: {{ max(6, $percent) }}%;"></div>
              </div>
            </td>
            <td class="text-nowrap">
              @if($dep->trang_thai === 'available')
                <span class="travel-badge badge-eco">Nhận khách</span>
              @elseif($dep->trang_thai === 'full')
                <span class="travel-badge badge-hot">Kín chỗ</span>
              @else
                <span class="badge bg-secondary-subtle text-secondary">{{ $dep->trang_thai }}</span>
              @endif
            </td>
            <td class="text-end text-nowrap">
              <div class="d-inline-flex gap-1">
                <button type="button" class="btn btn-icon btn-light border" onclick='openEditDepartureModal(@json($editData))'>
                  <i class="bi bi-pencil"></i>
                </button>
                <form action="{{ route('admin.departures.destroy', $dep) }}" method="POST" onsubmit="return confirm('Xóa lịch khởi hành này?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-icon btn-light border text-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-secondary">Chưa có lịch khởi hành nào.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tạo Lịch Khởi Hành -->
<div class="modal fade" id="createDepartureModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Mở Lịch Khởi Hành Mới</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.departures.store') }}" method="POST">
        @csrf
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-bold">Chọn Tour <span class="text-danger">*</span></label>
              <select name="id_tua" id="create_dep_tua" class="form-select" required>
                @foreach($tours as $t)
                  <option value="{{ $t->id }}" data-days="{{ max(1, (int) $t->so_ngay_thuc_te) }}" data-duration="{{ $t->thoi_gian_text }}">{{ $t->ten }} ({{ $t->thoi_gian_text }} • {{ number_format($t->gia_co_ban, 0, ',', '.') }}₫)</option>
                @endforeach
              </select>
            </div>
            @php
              $defaultCreateStart = now()->addDays(7)->format('Y-m-d');
              $defaultCreateEnd = $tours->first()?->tinhNgayKetThuc($defaultCreateStart) ?? $defaultCreateStart;
            @endphp
            <div class="col-6">
              <label class="form-label small fw-bold">Ngày khởi hành <span class="text-danger">*</span></label>
              <input type="date" name="ngay_khoi_hanh" id="create_dep_start" class="form-control font-mono" value="{{ $defaultCreateStart }}" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Ngày kết thúc (tự động) <span class="text-danger">*</span></label>
              <input type="date" name="ngay_ket_thuc" id="create_dep_end" class="form-control font-mono bg-light" value="{{ $defaultCreateEnd }}" readonly tabindex="-1" style="pointer-events: none;" required>
              <div class="form-text text-muted small" id="create_dep_end_note">Tự động tính theo thời lượng tour.</div>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Tổng số chỗ của xe <span class="text-danger">*</span></label>
              <input type="number" name="tong_so_cho" class="form-control font-mono" value="20" min="1" required>
              <div class="form-text text-muted small">Giá áp dụng cho 1 khách sẽ được hệ thống tự động tính theo Tour và số chỗ xe này.</div>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Hướng dẫn viên</label>
              <select name="id_huong_dan_vien" class="form-select">
                <option value="">-- Phân công sau --</option>
                @foreach($guides as $g)
                  <option value="{{ $g->id }}">{{ $g->ten }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Trạng thái</label>
              <select name="trang_thai" class="form-select">
                <option value="available">Nhận khách</option>
                <option value="full">Kín chỗ</option>
                <option value="completed">Hoàn thành</option>
                <option value="cancelled">Đã hủy</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary">Lưu Lịch Khởi Hành</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sửa Lịch Khởi Hành -->
<div class="modal fade" id="editDepartureModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Cập Nhật Lịch Khởi Hành</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editDepartureForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-bold">Tour du lịch <span class="text-danger">*</span></label>
              <select name="id_tua" id="edit_dep_tua" class="form-select" required>
                @foreach($tours as $t)
                  <option value="{{ $t->id }}" data-days="{{ max(1, (int) $t->so_ngay_thuc_te) }}" data-duration="{{ $t->thoi_gian_text }}">{{ $t->ten }} ({{ $t->thoi_gian_text }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Ngày khởi hành <span class="text-danger">*</span></label>
              <input type="date" name="ngay_khoi_hanh" id="edit_dep_start" class="form-control font-mono" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Ngày kết thúc (tự động) <span class="text-danger">*</span></label>
              <input type="date" name="ngay_ket_thuc" id="edit_dep_end" class="form-control font-mono bg-light" readonly tabindex="-1" style="pointer-events: none;" required>
              <div class="form-text text-muted small" id="edit_dep_end_note">Tự động tính theo thời lượng tour.</div>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Tổng chỗ <span class="text-danger">*</span></label>
              <input type="number" name="tong_so_cho" id="edit_dep_total" class="form-control font-mono" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Còn trống <span class="text-danger">*</span></label>
              <input type="number" name="so_cho_trong" id="edit_dep_avail" class="form-control font-mono" required>
            </div>
            <div class="col-12">
              <div class="small text-secondary bg-light rounded-2 px-3 py-2 border">
                <i class="bi bi-calculator text-primary me-1"></i> Giá bán sẽ tự động cập nhật theo Tour và tổng số chỗ xe khi lưu.
              </div>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Hướng dẫn viên</label>
              <select name="id_huong_dan_vien" id="edit_dep_guide" class="form-select">
                <option value="">-- Chưa gán --</option>
                @foreach($guides as $g)
                  <option value="{{ $g->id }}">{{ $g->ten }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Trạng thái</label>
              <select name="trang_thai" id="edit_dep_status" class="form-select">
                <option value="available">Nhận khách</option>
                <option value="full">Kín chỗ</option>
                <option value="completed">Hoàn thành</option>
                <option value="cancelled">Đã hủy</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function calculateDepartureEndIso(startIso, days) {
  if (!startIso || !/^\d{4}-\d{2}-\d{2}$/.test(startIso)) {
    return '';
  }
  const [y, m, d] = startIso.split('-').map(n => parseInt(n, 10));
  const safeDays = Math.max(1, parseInt(days, 10) || 1);
  const utcDate = new Date(Date.UTC(y, m - 1, d + safeDays - 1));
  const yy = utcDate.getUTCFullYear();
  const mm = String(utcDate.getUTCMonth() + 1).padStart(2, '0');
  const dd = String(utcDate.getUTCDate()).padStart(2, '0');
  return `${yy}-${mm}-${dd}`;
}

function syncDepartureEndDate(tourSelectId, startInputId, endInputId, noteId) {
  const tourSelect = document.getElementById(tourSelectId);
  const startInput = document.getElementById(startInputId);
  const endInput = document.getElementById(endInputId);
  const noteEl = document.getElementById(noteId);
  if (!tourSelect || !startInput || !endInput) {
    return;
  }

  const selectedOpt = tourSelect.options[tourSelect.selectedIndex];
  const days = Math.max(1, parseInt(selectedOpt?.dataset?.days || '1', 10) || 1);
  const durationLabel = selectedOpt?.dataset?.duration || `${days} ngày`;
  const computedEnd = calculateDepartureEndIso(startInput.value, days);
  if (computedEnd) {
    endInput.value = computedEnd;
  }
  if (noteEl) {
    noteEl.textContent = `Tự động tính theo thời lượng tour (${durationLabel}).`;
  }
}

document.addEventListener('DOMContentLoaded', function () {
  const bindSync = (tourId, startId, endId, noteId) => {
    const tourEl = document.getElementById(tourId);
    const startEl = document.getElementById(startId);
    const handler = () => syncDepartureEndDate(tourId, startId, endId, noteId);
    tourEl?.addEventListener('change', handler);
    startEl?.addEventListener('input', handler);
    startEl?.addEventListener('change', handler);
    handler();
  };

  bindSync('create_dep_tua', 'create_dep_start', 'create_dep_end', 'create_dep_end_note');
  bindSync('edit_dep_tua', 'edit_dep_start', 'edit_dep_end', 'edit_dep_end_note');
});

function openEditDepartureModal(data) {
  const form = document.getElementById('editDepartureForm');
  form.action = data.update_url;
  document.getElementById('edit_dep_tua').value = data.id_tua || '';
  document.getElementById('edit_dep_start').value = data.ngay_khoi_hanh || '';
  document.getElementById('edit_dep_total').value = data.tong_so_cho ?? 20;
  document.getElementById('edit_dep_avail').value = data.so_cho_trong ?? 20;
  document.getElementById('edit_dep_guide').value = data.id_huong_dan_vien || '';
  document.getElementById('edit_dep_status').value = data.trang_thai || 'available';
  syncDepartureEndDate('edit_dep_tua', 'edit_dep_start', 'edit_dep_end', 'edit_dep_end_note');

  new bootstrap.Modal(document.getElementById('editDepartureModal')).show();
}
</script>
@endpush
