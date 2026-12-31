@extends('layouts.admin')

@section('title', 'Quản Lý Đội Ngũ Hướng Dẫn Viên - Vĩnh Long Tour')
@section('page_title', 'Đội Ngũ Hướng Dẫn Viên Bản Địa')
@section('page_subtitle', 'Quản lý hồ sơ hướng dẫn viên và lịch phân công dẫn đoàn')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <span class="text-secondary small">Tổng cộng <strong>{{ $guides->count() }}</strong> hướng dẫn viên trong hệ thống</span>
  </div>
  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createGuideModal">
    <i class="bi bi-person-plus-fill"></i> Thêm Hướng Dẫn Viên
  </button>
</div>

<div class="row g-4">
  @forelse($guides as $guide)
    @php
      $editData = [
        'id' => $guide->id,
        'ten' => $guide->ten,
        'so_dien_thoai' => $guide->so_dien_thoai,
        'tieu_su' => $guide->tieu_su,
        'hinh_anh' => $guide->hinh_anh,
        'update_url' => route('admin.guides.update', $guide),
      ];
    @endphp
    <div class="col-md-6 col-xl-4">
      <div class="card card-hover h-100 p-4 d-flex flex-column">
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="{{ $guide->hinh_anh ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80' }}"
            alt="{{ $guide->ten }}" class="avatar-lg rounded-circle object-fit-cover border border-primary">
          <div>
            <h5 class="fw-bold mb-1 fs-6">{{ $guide->ten }}</h5>
            <div class="text-primary small font-mono"><i class="bi bi-telephone-fill me-1"></i>{{ $guide->so_dien_thoai }}</div>
            <span class="travel-badge badge-eco mt-1"><i class="bi bi-calendar2-check"></i> {{ $guide->departures_count }} chuyến phụ trách</span>
          </div>
        </div>

        <div class="text-secondary small flex-grow-1 mb-3">{!! $guide->tieu_su !!}</div>

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
          <button type="button" class="btn btn-sm btn-outline-primary" onclick='openEditGuideModal(@json($editData))'>
            <i class="bi bi-pencil-square"></i> Chỉnh sửa
          </button>
          <form action="{{ route('admin.guides.destroy', $guide) }}" method="POST" onsubmit="return confirm('Xóa hướng dẫn viên này?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Xóa</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-5 text-center text-secondary">
        <i class="bi bi-person-vcard fs-1 mb-2"></i>
        <p class="mb-2">Chưa có hướng dẫn viên nào trong danh sách.</p>
        <div>
          <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createGuideModal">
            <i class="bi bi-plus-circle"></i> Thêm Hướng Dẫn Viên Đầu Tiên
          </button>
        </div>
      </div>
    </div>
  @endforelse
</div>

<!-- Modal Thêm Hướng Dẫn Viên -->
<div class="modal fade" id="createGuideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-travel-gradient text-white">
        <h5 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Thêm Hướng Dẫn Viên Mới</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.guides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="ten" class="form-control" required placeholder="VD: Nguyễn Minh Khang">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Số điện thoại <span class="text-danger">*</span></label>
            <input type="text" name="so_dien_thoai" class="form-control font-mono" required placeholder="0909123456">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải Ảnh đại diện từ máy (<code>public/photos/guides</code>)</label>
            <input type="file" name="hinh_anh_file" accept="image/*" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label small text-secondary">Hoặc nhập Link Ảnh đại diện</label>
            <input type="text" name="hinh_anh" class="form-control font-mono small" placeholder="https://...">
          </div>
          <div>
            <label class="form-label small fw-bold">Tiểu sử &amp; Kinh nghiệm dẫn đoàn</label>
            <textarea name="tieu_su" rows="3" class="form-control rich-editor" data-height="180px" placeholder="Kinh nghiệm thuyết minh văn hóa, lịch sử Vĩnh Long..."></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu Hồ Sơ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sửa Hướng Dẫn Viên -->
<div class="modal fade" id="editGuideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold">Cập Nhật Hồ Sơ Hướng Dẫn Viên</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editGuideForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="ten" id="edit_guide_ten" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold">Số điện thoại <span class="text-danger">*</span></label>
            <input type="text" name="so_dien_thoai" id="edit_guide_sdt" class="form-control font-mono" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải Ảnh đại diện mới (<code>public/photos/guides</code>)</label>
            <input type="file" name="hinh_anh_file" accept="image/*" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label small text-secondary">Đường dẫn ảnh hiện tại</label>
            <input type="text" name="hinh_anh" id="edit_guide_anh" class="form-control font-mono small">
          </div>
          <div>
            <label class="form-label small fw-bold">Tiểu sử</label>
            <textarea name="tieu_su" id="edit_guide_tieu_su" rows="3" class="form-control rich-editor" data-height="180px" placeholder="Kinh nghiệm thuyết minh văn hóa, lịch sử Vĩnh Long..."></textarea>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Cập Nhật</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditGuideModal(data) {
  const form = document.getElementById('editGuideForm');
  form.action = data.update_url;
  document.getElementById('edit_guide_ten').value = data.ten || '';
  document.getElementById('edit_guide_sdt').value = data.so_dien_thoai || '';
  document.getElementById('edit_guide_anh').value = data.hinh_anh || '';
  document.getElementById('edit_guide_tieu_su').value = data.tieu_su || '';

  const modal = new bootstrap.Modal(document.getElementById('editGuideModal'));
  modal.show();
}
</script>
@endpush

