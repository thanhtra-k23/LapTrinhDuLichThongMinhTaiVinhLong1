@extends('layouts.admin')

@section('title', 'Điểm Đến & Audio Guide - Quản Trị Vĩnh Long Tour')
@section('page_title', 'Cẩm Nang Điểm Đến & Thuyết Minh Audio')

@section('content')
<!-- Audio Guide Player Bar -->
<audio id="ttsAudioElement" preload="none"></audio>
<div class="card audio-player-card p-3.5 px-4 mb-4 border-0 shadow-sm">
  <div class="row g-3 align-items-center">
    <div class="col-md-5 d-flex align-items-center gap-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width: 46px; height: 46px; background-color: #15803d;">
        <i class="bi bi-headphones fs-5"></i>
      </div>
      <div class="overflow-hidden">
        <div class="fw-bold text-white text-truncate" id="audioTitle">
          {{ $destinations->first()?->ten ?? 'Làng Gốm Mang Thít' }}
        </div>
        <div class="text-white-50 small" id="audioAuthor">Giọng đọc Tiếng Việt chuẩn (MP3 Stream)</div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-primary rounded-circle p-0" id="playBtn" onclick="toggleAudio()" style="width: 38px; height: 38px;">
          <i class="bi bi-play-fill fs-5" id="playIcon"></i>
        </button>
        <div class="flex-grow-1">
          <div class="progress bg-secondary bg-opacity-50" id="audioProgressWrap" onclick="seekAudio(event)" style="height: 6px; cursor: pointer;">
            <div class="progress-bar" id="audioProgress" style="width: 0%; background-color: #4ade80;"></div>
          </div>
          <div class="d-flex justify-content-between text-white-50 mt-1 font-mono" style="font-size: 0.7rem;">
            <span id="currentTime">00:00</span>
            <span id="totalDuration">00:25</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 text-md-end">
      <select id="audioLangSelect" class="form-select form-select-sm bg-dark text-white border-secondary d-inline-block" style="width: 145px;" onchange="changeLanguage(this.value)">
        <option value="vi" selected>Tiếng Việt (VI)</option>
        <option value="en">English (US)</option>
      </select>
    </div>
  </div>
</div>

<!-- Bộ Lọc Danh Mục & Công Cụ -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
  <ul class="nav nav-pills gap-1.5" id="destTabs">
    <li class="nav-item">
      <button class="nav-link active" onclick="filterCategory('all', this)">
        Tất cả ({{ $destinations->count() }})
      </button>
    </li>
    @foreach($categories as $cat)
      <li class="nav-item">
        <button class="nav-link" onclick="filterCategory('cat-{{ $cat->id }}', this)">
          {{ $cat->ten }} ({{ $cat->destinations_count }})
        </button>
      </li>
    @endforeach
  </ul>

  <div class="d-flex align-items-center gap-2">
    <div class="btn-group btn-group-sm">
      <button type="button" class="btn btn-light border active" id="btnGridView" onclick="switchDestView('grid')" title="Xem dạng thẻ">
        <i class="bi bi-grid"></i>
      </button>
      <button type="button" class="btn btn-light border" id="btnTableView" onclick="switchDestView('table')" title="Xem dạng bảng">
        <i class="bi bi-list-ul"></i>
      </button>
    </div>

    <button type="button" class="btn btn-light border btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
      <i class="bi bi-tags text-primary"></i> Danh mục
    </button>

    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createDestModal">
      <i class="bi bi-plus-lg"></i> Thêm Điểm Đến
    </button>
  </div>
</div>

<!-- Chế độ Thẻ (Card Grid) -->
<div class="row g-4" id="destGrid">
  @forelse($destinations as $dest)
    @php
      $imgList = is_array($dest->hinh_anh) ? $dest->hinh_anh : [];
      $thumb = $imgList[0] ?? 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=700&q=80';
      $editData = [
        'id' => $dest->id,
        'ten' => $dest->ten,
        'id_danh_muc' => $dest->id_danh_muc,
        'vi_tri' => $dest->vi_tri,
        'vi_do' => (float) $dest->vi_do,
        'kinh_do' => (float) $dest->kinh_do,
        'gia_ve' => (int) $dest->gia_ve,
        'danh_gia' => (float) $dest->danh_gia,
        'thoi_gian_dep_nhat' => $dest->thoi_gian_dep_nhat,
        'hinh_anh_url' => implode("\n", $imgList),
        'mo_ta_ngan' => $dest->mo_ta_ngan,
        'mo_ta_chi_tiet' => $dest->mo_ta_chi_tiet,
        'update_url' => route('admin.destinations.update', $dest),
      ];
    @endphp
    <div class="col-md-6 col-lg-4 col-xl-3 dest-card-item" data-category="cat-{{ $dest->id_danh_muc }}">
      <div class="card card-hover h-100 overflow-hidden d-flex flex-column">
        <div class="img-overflow-hidden">
          <img src="{{ $thumb }}" class="dest-thumb" alt="{{ $dest->ten }}" onerror="this.src='https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=700&q=80'">
          <span class="badge bg-primary position-absolute top-0 start-0 m-2.5">
            {{ $dest->category?->ten ?? 'Điểm đến' }}
          </span>
        </div>

        <div class="card-body p-3 d-flex flex-column flex-grow-1">
          <h6 class="fw-bold mb-1 text-truncate">{{ $dest->ten }}</h6>
          <div class="text-secondary small mb-2 text-truncate">
            <i class="bi bi-geo-alt text-primary me-1"></i>{{ $dest->vi_tri }}
          </div>
          <p class="text-secondary small mb-3 flex-grow-1" style="font-size: 0.8rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $dest->mo_ta_ngan }}
          </p>

          <div class="d-flex justify-content-between align-items-center pt-2.5 border-top">
            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2.5"
              onclick="playTrack(@js($dest->ten), @js($dest->mo_ta_ngan ?: $dest->ten))">
              <i class="bi bi-volume-up"></i> Nghe Audio
            </button>

            <div class="d-flex align-items-center gap-1">
              <button type="button" class="btn btn-icon btn-light border"
                onclick='openEditDestModal(@json($editData))' title="Chỉnh sửa">
                <i class="bi bi-pencil text-secondary"></i>
              </button>
              <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" onsubmit="return confirm('Xóa điểm đến này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-icon btn-light border text-danger" title="Xóa">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-5 text-center text-secondary">Chưa có điểm đến nào.</div>
    </div>
  @endforelse
</div>

<!-- Chế độ Bảng (Table View) -->
<div class="card d-none" id="destTableView">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Điểm đến</th>
          <th>Danh mục</th>
          <th>Vị trí</th>
          <th>Tọa độ GPS</th>
          <th>Giá vé</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @foreach($destinations as $dest)
          @php
            $imgList = is_array($dest->hinh_anh) ? $dest->hinh_anh : [];
            $thumb = $imgList[0] ?? 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=200&q=80';
            $editData = [
              'id' => $dest->id,
              'ten' => $dest->ten,
              'id_danh_muc' => $dest->id_danh_muc,
              'vi_tri' => $dest->vi_tri,
              'vi_do' => (float) $dest->vi_do,
              'kinh_do' => (float) $dest->kinh_do,
              'gia_ve' => (int) $dest->gia_ve,
              'danh_gia' => (float) $dest->danh_gia,
              'thoi_gian_dep_nhat' => $dest->thoi_gian_dep_nhat,
              'hinh_anh_url' => implode("\n", $imgList),
              'mo_ta_ngan' => $dest->mo_ta_ngan,
              'mo_ta_chi_tiet' => $dest->mo_ta_chi_tiet,
              'update_url' => route('admin.destinations.update', $dest),
            ];
          @endphp
          <tr class="dest-table-row" data-category="cat-{{ $dest->id_danh_muc }}">
            <td>
              <div class="d-flex align-items-center gap-2.5">
                <img src="{{ $thumb }}" alt="{{ $dest->ten }}" class="rounded-2 object-fit-cover" style="width: 44px; height: 34px;">
                <span class="fw-semibold">{{ $dest->ten }}</span>
              </div>
            </td>
            <td><span class="travel-badge badge-eco">{{ $dest->category?->ten ?? 'Điểm đến' }}</span></td>
            <td class="text-secondary small">{{ $dest->vi_tri }}</td>
            <td class="font-mono small text-primary text-nowrap">
              {{ rtrim(rtrim(number_format((float) $dest->vi_do, 7, '.', ''), '0'), '.') }}, {{ rtrim(rtrim(number_format((float) $dest->kinh_do, 7, '.', ''), '0'), '.') }}
            </td>
            <td class="font-mono small fw-semibold text-nowrap">
              {{ $dest->gia_ve > 0 ? number_format($dest->gia_ve, 0, ',', '.').'₫' : 'Miễn phí' }}
            </td>
            <td class="text-end text-nowrap">
              <div class="d-inline-flex gap-1">
                <button type="button" class="btn btn-icon btn-light border" onclick='openEditDestModal(@json($editData))'>
                  <i class="bi bi-pencil"></i>
                </button>
                <form action="{{ route('admin.destinations.destroy', $dest) }}" method="POST" onsubmit="return confirm('Xóa điểm đến này?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-icon btn-light border text-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Thêm Điểm Đến -->
<div class="modal fade" id="createDestModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Thêm Điểm Đến Mới</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-bold">Tên điểm đến <span class="text-danger">*</span></label>
              <input type="text" name="ten" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Danh mục <span class="text-danger">*</span></label>
              <select name="id_danh_muc" class="form-select" required>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->ten }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Địa chỉ / Huyện, Tỉnh <span class="text-danger">*</span></label>
              <input type="text" name="vi_tri" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Khung giờ đẹp nhất</label>
              <input type="text" name="thoi_gian_dep_nhat" class="form-control" placeholder="07:30 - 16:30">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Vĩ độ GPS</label>
              <input type="text" inputmode="decimal" name="vi_do" id="create_dest_vi_do" class="form-control font-mono" value="9.9234000" placeholder="VD: 9.9175888 hoặc dán cặp tọa độ">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Kinh độ GPS</label>
              <input type="text" inputmode="decimal" name="kinh_do" id="create_dest_kinh_do" class="form-control font-mono" value="106.3465000" placeholder="VD: 106.3040650">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Giá vé (₫)</label>
              <input type="number" name="gia_ve" class="form-control font-mono" value="0" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Đánh giá (1-5)</label>
              <input type="number" step="0.1" name="danh_gia" class="form-control font-mono" value="4.8" min="1" max="5">
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải ảnh lên từ máy tính (Lưu vào <code>public/photos/destinations</code>)</label>
              <input type="file" name="hinh_anh_files[]" multiple accept="image/*" class="form-control" onchange="previewSelectedFiles(this, 'createDestPreview')">
              <div id="createDestPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div class="col-12">
              <label class="form-label small text-secondary">Hoặc nhập Link Hình ảnh (Tùy chọn)</label>
              <textarea name="hinh_anh_url" rows="1" class="form-control font-mono small" placeholder="https://..."></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả ngắn &amp; Thuyết minh Audio</label>
              <textarea name="mo_ta_ngan" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả chi tiết</label>
              <textarea name="mo_ta_chi_tiet" rows="3" class="form-control rich-editor" data-height="220px" placeholder="Nhập bài viết giới thiệu chi tiết về điểm đến..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-primary">Lưu Điểm Đến</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sửa Điểm Đến -->
<div class="modal fade" id="editDestModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Cập Nhật Điểm Đến</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="editDestForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-bold">Tên điểm đến <span class="text-danger">*</span></label>
              <input type="text" name="ten" id="edit_dest_ten" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Danh mục <span class="text-danger">*</span></label>
              <select name="id_danh_muc" id="edit_dest_danh_muc" class="form-select" required>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}">{{ $cat->ten }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Địa chỉ / Vị trí <span class="text-danger">*</span></label>
              <input type="text" name="vi_tri" id="edit_dest_vi_tri" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Khung giờ đẹp nhất</label>
              <input type="text" name="thoi_gian_dep_nhat" id="edit_dest_thoi_gian" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Vĩ độ GPS</label>
              <input type="text" inputmode="decimal" name="vi_do" id="edit_dest_vi_do" class="form-control font-mono" placeholder="VD: 9.9175888 hoặc dán cặp tọa độ">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Kinh độ GPS</label>
              <input type="text" inputmode="decimal" name="kinh_do" id="edit_dest_kinh_do" class="form-control font-mono" placeholder="VD: 106.3040650">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Giá vé (₫)</label>
              <input type="number" name="gia_ve" id="edit_dest_gia_ve" class="form-control font-mono" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-bold">Đánh giá (1-5)</label>
              <input type="number" step="0.1" name="danh_gia" id="edit_dest_danh_gia" class="form-control font-mono" min="1" max="5">
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Tải ảnh mới từ máy tính (Lưu vào <code>public/photos/destinations</code>)</label>
              <input type="file" name="hinh_anh_files[]" multiple accept="image/*" class="form-control" onchange="previewSelectedFiles(this, 'editDestPreview')">
              <div id="editDestPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div class="col-12">
              <label class="form-label small text-secondary">Đường dẫn hình ảnh hiện tại</label>
              <textarea name="hinh_anh_url" id="edit_dest_hinh_anh" rows="2" class="form-control font-mono small"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả ngắn &amp; Thuyết minh Audio</label>
              <textarea name="mo_ta_ngan" id="edit_dest_mo_ta_ngan" rows="2" class="form-control"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label small fw-bold">Mô tả chi tiết</label>
              <textarea name="mo_ta_chi_tiet" id="edit_dest_mo_ta_chi_tiet" rows="3" class="form-control rich-editor" data-height="220px" placeholder="Nhập bài viết giới thiệu chi tiết về điểm đến..."></textarea>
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

<!-- Modal Quản Lý Danh Mục -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title fw-bold">Quản Lý Danh Mục</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex gap-2 mb-3">
          @csrf
          <input type="text" name="ten" class="form-control form-control-sm" required placeholder="Tên danh mục mới...">
          <button type="submit" class="btn btn-sm btn-primary flex-shrink-0">Thêm</button>
        </form>

        <div class="list-group">
          @foreach($categories as $cat)
            <div class="list-group-item d-flex justify-content-between align-items-center gap-2 py-2">
              <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="d-flex align-items-center gap-2 flex-grow-1">
                @csrf
                @method('PUT')
                <input type="text" name="ten" value="{{ $cat->ten }}" class="form-control form-control-sm">
                <button type="submit" class="btn btn-icon btn-light border text-primary"><i class="bi bi-check2"></i></button>
              </form>
              <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Xóa danh mục này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-icon btn-light border text-danger"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const ttsEndpoint = @js(route('tts.audio'));
const audioEl = document.getElementById('ttsAudioElement');
let currentLang = 'vi';
let currentTitle = @js($destinations->first()?->ten ?? 'Làng Gốm Mang Thít');
let currentDescription = @js($destinations->first()?->mo_ta_ngan ?? 'Điểm đến văn hóa và sinh thái đặc sắc tại tỉnh Vĩnh Long.');

function formatSeconds(sec) {
  if (!sec || isNaN(sec) || !isFinite(sec)) return '00:00';
  const m = Math.floor(sec / 60);
  const s = Math.floor(sec % 60);
  return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
}

if (audioEl) {
  audioEl.addEventListener('timeupdate', function () {
    const cur = audioEl.currentTime || 0;
    const dur = audioEl.duration || 0;
    document.getElementById('currentTime').textContent = formatSeconds(cur);
    if (dur > 0 && isFinite(dur)) {
      document.getElementById('totalDuration').textContent = formatSeconds(dur);
      const pct = Math.min(100, Math.round((cur / dur) * 100));
      document.getElementById('audioProgress').style.width = pct + '%';
    }
  });

  audioEl.addEventListener('play', function () {
    document.getElementById('playIcon').className = 'bi bi-pause-fill fs-5';
  });

  audioEl.addEventListener('pause', function () {
    document.getElementById('playIcon').className = 'bi bi-play-fill fs-5';
  });

  audioEl.addEventListener('ended', function () {
    document.getElementById('playIcon').className = 'bi bi-play-fill fs-5';
    document.getElementById('audioProgress').style.width = '100%';
  });
}

function buildNarrationText() {
  if (currentLang === 'en') {
    return 'Welcome to ' + currentTitle + ' in Vinh Long Province. ' + currentDescription;
  }
  return 'Thuyết minh điểm đến ' + currentTitle + '. ' + currentDescription;
}

function loadAndPlayAudio() {
  const fullText = buildNarrationText();
  const streamUrl = ttsEndpoint + '?lang=' + encodeURIComponent(currentLang) + '&text=' + encodeURIComponent(fullText);

  document.getElementById('audioAuthor').textContent = 'Đang tải âm thanh thuyết minh Tiếng Việt...';
  audioEl.src = streamUrl;
  audioEl.load();

  audioEl.play().then(() => {
    updateAuthorLabel();
  }).catch(() => {
    // Dự phòng bằng Web Speech API nếu trình duyệt chặn hoặc mất kết nối
    updateAuthorLabel();
    if ('speechSynthesis' in window) {
      window.speechSynthesis.cancel();
      const utterance = new SpeechSynthesisUtterance(fullText);
      utterance.lang = currentLang === 'en' ? 'en-US' : 'vi-VN';
      window.speechSynthesis.speak(utterance);
    }
  });
}

function toggleAudio() {
  if (!audioEl.src) {
    loadAndPlayAudio();
    return;
  }
  if (audioEl.paused) {
    audioEl.play();
  } else {
    audioEl.pause();
  }
}

function playTrack(title, description) {
  currentTitle = title || 'Điểm đến Vĩnh Long';
  currentDescription = description || '';
  document.getElementById('audioTitle').textContent = currentTitle;
  document.getElementById('audioProgress').style.width = '0%';
  document.getElementById('currentTime').textContent = '00:00';
  loadAndPlayAudio();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function seekAudio(e) {
  if (!audioEl || !audioEl.duration || !isFinite(audioEl.duration)) return;
  const wrap = document.getElementById('audioProgressWrap');
  const rect = wrap.getBoundingClientRect();
  const ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
  audioEl.currentTime = ratio * audioEl.duration;
}

function updateAuthorLabel() {
  const author = document.getElementById('audioAuthor');
  if (currentLang === 'en') {
    author.textContent = 'Smart Audio Guide • English (US)';
  } else {
    author.textContent = 'Giọng đọc Tiếng Việt chuẩn (MP3 Stream)';
  }
}

function changeLanguage(lang) {
  currentLang = lang || 'vi';
  updateAuthorLabel();
  if (!audioEl.paused || audioEl.src) {
    loadAndPlayAudio();
  }
}

function filterCategory(catKey, btn) {
  document.querySelectorAll('#destTabs .nav-link').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  document.querySelectorAll('.dest-card-item, .dest-table-row').forEach(el => {
    el.style.display = (catKey === 'all' || el.getAttribute('data-category') === catKey) ? '' : 'none';
  });
}

function switchDestView(mode) {
  const grid = document.getElementById('destGrid');
  const table = document.getElementById('destTableView');
  document.getElementById('btnGridView').classList.toggle('active', mode !== 'table');
  document.getElementById('btnTableView').classList.toggle('active', mode === 'table');
  grid.classList.toggle('d-none', mode === 'table');
  table.classList.toggle('d-none', mode !== 'table');
}

function openEditDestModal(data) {
  const form = document.getElementById('editDestForm');
  form.action = data.update_url;
  document.getElementById('edit_dest_ten').value = data.ten || '';
  document.getElementById('edit_dest_danh_muc').value = data.id_danh_muc || '';
  document.getElementById('edit_dest_vi_tri').value = data.vi_tri || '';
  document.getElementById('edit_dest_thoi_gian').value = data.thoi_gian_dep_nhat || '';
  document.getElementById('edit_dest_vi_do').value = data.vi_do || '';
  document.getElementById('edit_dest_kinh_do').value = data.kinh_do || '';
  document.getElementById('edit_dest_gia_ve').value = data.gia_ve ?? 0;
  document.getElementById('edit_dest_danh_gia').value = data.danh_gia ?? 4.8;
  document.getElementById('edit_dest_hinh_anh').value = data.hinh_anh_url || '';
  document.getElementById('edit_dest_mo_ta_ngan').value = data.mo_ta_ngan || '';
  document.getElementById('edit_dest_mo_ta_chi_tiet').value = data.mo_ta_chi_tiet || '';
  document.getElementById('editDestPreview').innerHTML = '';

  new bootstrap.Modal(document.getElementById('editDestModal')).show();
}

function bindCoordinatePairAutoSplit(latInputId, lngInputId) {
  const latInput = document.getElementById(latInputId);
  const lngInput = document.getElementById(lngInputId);
  if (!latInput || !lngInput) return;

  const trySplitAndFill = function (rawText) {
    const text = String(rawText || '').trim();
    if (!text.includes(',')) return false;
    const parts = text.split(',').map(p => p.trim()).filter(Boolean);
    if (parts.length < 2) return false;
    const lat = Number(parts[0]);
    const lng = Number(parts[1]);
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return false;
    latInput.value = parts[0];
    lngInput.value = parts[1];
    return true;
  };

  [latInput, lngInput].forEach(el => {
    el.addEventListener('paste', function (evt) {
      const pasted = (evt.clipboardData || window.clipboardData)?.getData('text');
      if (pasted && trySplitAndFill(pasted)) {
        evt.preventDefault();
      }
    });
    el.addEventListener('input', function () {
      if (el.value.includes(',')) {
        trySplitAndFill(el.value);
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  bindCoordinatePairAutoSplit('create_dest_vi_do', 'create_dest_kinh_do');
  bindCoordinatePairAutoSplit('edit_dest_vi_do', 'edit_dest_kinh_do');
});

function previewSelectedFiles(input, containerId) {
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
