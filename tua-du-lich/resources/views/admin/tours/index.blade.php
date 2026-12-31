@extends('layouts.admin')

@section('title', 'Quản Lý Tour - Vĩnh Long Tour')
@section('page_title', 'Quản Lý Tour Du Lịch')

@section('content')
<!-- Thanh Lọc & Thêm Tour -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <ul class="nav nav-pills gap-1.5" id="tourTabs">
    <li class="nav-item">
      <button class="nav-link active" onclick="filterTourBudget('all', this)">
        Tất cả ({{ $tours->count() }})
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link" onclick="filterTourBudget('Tiết kiệm', this)">Tiết kiệm</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" onclick="filterTourBudget('Tiêu chuẩn', this)">Tiêu chuẩn</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" onclick="filterTourBudget('Cao cấp', this)">Cao cấp</button>
    </li>
  </ul>

  <div class="d-flex align-items-center gap-2">
    <form action="{{ route('admin.tours.index') }}" method="GET" class="d-flex gap-1">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Tìm tên tour...">
      <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-search"></i></button>
    </form>

    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createTourModal">
      <i class="bi bi-plus-lg"></i> Thêm Tour Mới
    </button>
  </div>
</div>

<!-- Lưới Thẻ Tour -->
<div class="row g-4">
  @forelse($tours as $tour)
    @php
      $imgs = is_array($tour->hinh_anh) ? $tour->hinh_anh : [];
      $thumb = $imgs[0] ?? 'https://ik.imgkit.net/tvlk/blog/2025/05/cu-lao-an-binh-2-1024x682.jpg?tr=q-70,c-at_max,w-1000,h-600';
      $editData = [
        'id' => $tour->id,
        'ten' => $tour->ten,
        'muc_ngan_sach' => $tour->muc_ngan_sach ?: 'Tiêu chuẩn',
        'gia_co_ban' => (int) $tour->gia_co_ban,
        'so_ngay' => (int) $tour->so_ngay,
        'so_dem' => (int) $tour->so_dem,
        'hinh_anh_url' => implode("\n", $imgs),
        'tom_tat' => $tour->tom_tat,
        'mo_ta_chi_tiet' => $tour->mo_ta_chi_tiet,
        'update_url' => route('admin.tours.update', $tour),
      ];
    @endphp
    <div class="col-md-6 col-lg-4 col-xl-3 tour-card-item" data-budget="{{ $tour->muc_ngan_sach }}">
      <div class="card card-hover h-100 overflow-hidden d-flex flex-column">
        <div class="img-overflow-hidden">
          <img src="{{ $thumb }}" class="tour-card-img" alt="{{ $tour->ten }}" onerror="this.src='https://ik.imgkit.net/tvlk/blog/2025/05/cu-lao-an-binh-2-1024x682.jpg?tr=q-70,c-at_max,w-1000,h-600'">
          <span class="badge bg-primary position-absolute top-0 start-0 m-2.5">
            {{ $tour->thoi_gian_text }}
          </span>
        </div>

        <div class="card-body p-3 d-flex flex-column flex-grow-1">
          <h6 class="fw-bold mb-1 text-truncate" title="{{ $tour->ten }}">{{ $tour->ten }}</h6>
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <span class="fw-bold text-success font-mono d-block" title="Giá 1 khách (đã chia tiền xe theo {{ $tour->so_cho_xe_chuan }} chỗ)">{{ number_format($tour->gia_tong, 0, ',', '.') }}₫/khách</span>
              <span class="text-secondary" style="font-size: 0.75rem;">Cơ bản: {{ number_format($tour->gia_co_ban, 0, ',', '.') }}₫ • Xe {{ number_format($tour->phi_di_chuyen, 0, ',', '.') }}₫ ÷ {{ $tour->so_cho_xe_chuan }} chỗ • {{ $tour->muc_ngan_sach ?: 'Tiêu chuẩn' }}</span>
            </div>
            <span class="text-secondary small">{{ $tour->departures_count }} lịch mở</span>
          </div>

          <p class="text-secondary small mb-3 flex-grow-1" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $tour->tom_tat }}
          </p>

          <div class="d-flex justify-content-between align-items-center pt-2.5 border-top gap-1.5">
            <a href="{{ route('admin.tours.show', $tour) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
              Lịch trình ({{ $tour->itineraries->count() }}N)
            </a>
            <button type="button" class="btn btn-icon btn-light border" onclick='openEditTourModal(@json($editData))' title="Sửa Tour">
              <i class="bi bi-pencil text-secondary"></i>
            </button>
            <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST" onsubmit="return confirm('Xóa tour này?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-icon btn-light border text-danger" title="Xóa Tour">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-5 text-center text-secondary">Chưa có tour nào phù hợp.</div>
    </div>
  @endforelse
</div>

<!-- Modal Thêm Tour Mới -->
<div class="modal fade" id="createTourModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Tạo Tour Du Lịch Mới</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-bold">Tên Tour <span class="text-danger">*</span></label>
              <input type="text" name="ten" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Ngân sách <span class="text-danger">*</span></label>
              <select name="muc_ngan_sach" class="form-select" required>
                <option value="Tiết kiệm">Tiết kiệm</option>
                <option value="Tiêu chuẩn" selected>Tiêu chuẩn</option>
                <option value="Tiêu chuẩn sinh thái">Tiêu chuẩn sinh thái</option>
                <option value="Cao cấp">Cao cấp</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Giá cơ bản (₫) <span class="text-danger">*</span></label>
              <input type="number" name="gia_co_ban" class="form-control font-mono" value="1250000" min="0" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Số ngày <span class="text-danger">*</span></label>
              <input type="number" name="so_ngay" class="form-control font-mono" value="2" min="1" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Số đêm <span class="text-danger">*</span></label>
              <input type="number" name="so_dem" class="form-control font-mono" value="1" min="0" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải ảnh lên từ máy tính (Lưu vào <code>public/photos/tours</code>)</label>
              <input type="file" name="hinh_anh_files[]" multiple accept="image/*" class="form-control" onchange="previewTourFiles(this, 'createTourPreview')">
              <div id="createTourPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div class="col-12">
              <label class="form-label small text-secondary">Hoặc nhập Link Hình ảnh (Tùy chọn)</label>
              <textarea name="hinh_anh_url" rows="1" class="form-control font-mono small" placeholder="https://..."></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Tóm tắt</label>
              <textarea name="tom_tat" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả chi tiết</label>
              <textarea name="mo_ta_chi_tiet" rows="3" class="form-control rich-editor" data-height="220px" placeholder="Nhập lịch trình, điểm nổi bật và mô tả chi tiết tour..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary">Lưu &amp; Thiết Lập Lịch Trình</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sửa Tour -->
<div class="modal fade" id="editTourModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Cập Nhật Thông Tin Tour</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editTourForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-bold">Tên Tour <span class="text-danger">*</span></label>
              <input type="text" name="ten" id="edit_tour_ten" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Ngân sách <span class="text-danger">*</span></label>
              <select name="muc_ngan_sach" id="edit_tour_ngan_sach" class="form-select" required>
                <option value="Tiết kiệm">Tiết kiệm</option>
                <option value="Tiêu chuẩn">Tiêu chuẩn</option>
                <option value="Tiêu chuẩn sinh thái">Tiêu chuẩn sinh thái</option>
                <option value="Cao cấp">Cao cấp</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Giá cơ bản (₫) <span class="text-danger">*</span></label>
              <input type="number" name="gia_co_ban" id="edit_tour_gia" class="form-control font-mono" min="0" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Số ngày <span class="text-danger">*</span></label>
              <input type="number" name="so_ngay" id="edit_tour_so_ngay" class="form-control font-mono" min="1" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Số đêm <span class="text-danger">*</span></label>
              <input type="number" name="so_dem" id="edit_tour_so_dem" class="form-control font-mono" min="0" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải ảnh mới từ máy tính (Lưu vào <code>public/photos/tours</code>)</label>
              <input type="file" name="hinh_anh_files[]" multiple accept="image/*" class="form-control" onchange="previewTourFiles(this, 'editTourPreview')">
              <div id="editTourPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div class="col-12">
              <label class="form-label small text-secondary">Đường dẫn hình ảnh hiện tại</label>
              <textarea name="hinh_anh_url" id="edit_tour_hinh_anh" rows="2" class="form-control font-mono small"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Tóm tắt</label>
              <textarea name="tom_tat" id="edit_tour_tom_tat" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả chi tiết</label>
              <textarea name="mo_ta_chi_tiet" id="edit_tour_mo_ta" rows="3" class="form-control rich-editor" data-height="220px" placeholder="Nhập lịch trình, điểm nổi bật và mô tả chi tiết tour..."></textarea>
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
function filterTourBudget(budget, btn) {
  document.querySelectorAll('#tourTabs .nav-link').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  document.querySelectorAll('.tour-card-item').forEach(el => {
    const itemBudget = el.getAttribute('data-budget') || '';
    el.style.display = (budget === 'all' || itemBudget.includes(budget)) ? '' : 'none';
  });
}

function openEditTourModal(data) {
  const form = document.getElementById('editTourForm');
  form.action = data.update_url;
  document.getElementById('edit_tour_ten').value = data.ten || '';
  document.getElementById('edit_tour_ngan_sach').value = data.muc_ngan_sach || 'Tiêu chuẩn';
  document.getElementById('edit_tour_gia').value = data.gia_co_ban ?? 0;
  document.getElementById('edit_tour_so_ngay').value = data.so_ngay ?? 1;
  document.getElementById('edit_tour_so_dem').value = data.so_dem ?? 0;
  document.getElementById('edit_tour_hinh_anh').value = data.hinh_anh_url || '';
  document.getElementById('edit_tour_tom_tat').value = data.tom_tat || '';
  document.getElementById('edit_tour_mo_ta').value = data.mo_ta_chi_tiet || '';
  document.getElementById('editTourPreview').innerHTML = '';

  new bootstrap.Modal(document.getElementById('editTourModal')).show();
}

function previewTourFiles(input, containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;
  container.innerHTML = '';
  if (!input.files) return;

  Array.from(input.files).forEach(file => {
    const reader = new FileReader();
    reader.onload = function (e) {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.className = 'rounded-2 border object-fit-cover';
      img.style.width = '72px';
      img.style.height = '54px';
      container.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
}
</script>
@endpush
