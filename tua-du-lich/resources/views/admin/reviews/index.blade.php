@extends('layouts.admin')

@section('title', 'Quản Lý Đánh Giá & Phản Hồi - Vĩnh Long Tour')
@section('page_title', 'Quản Lý Đánh Giá & Phản Hồi Du Khách')
@section('page_subtitle', 'Kiểm duyệt nhận xét, hình ảnh thực tế và theo dõi mức độ hài lòng của du khách')

@section('content')
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card p-4 h-100 d-flex flex-column justify-content-center align-items-center text-center">
      <div class="display-4 fw-bold text-warning mb-1 font-mono">{{ number_format($avgRating, 1) }}<span class="fs-4 text-secondary">/5.0</span></div>
      <div class="text-warning mb-2 fs-5">
        <i class="bi bi-star-fill"></i>
        <i class="bi bi-star-fill"></i>
        <i class="bi bi-star-fill"></i>
        <i class="bi bi-star-fill"></i>
        <i class="bi bi-star-half"></i>
      </div>
      <span class="text-secondary small">Dựa trên tổng số <strong>{{ $allReviews->count() }}</strong> đánh giá xác thực</span>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card p-4 h-100">
      <h6 class="fw-bold mb-3">Phân Bổ Điểm Hài Lòng &amp; Bộ Lọc</h6>
      <form action="{{ route('admin.reviews.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
          <select name="tour_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="all">-- Tất cả các Tour --</option>
            @foreach($tours as $t)
              <option value="{{ $t->id }}" {{ (string) request('tour_id') === (string) $t->id ? 'selected' : '' }}>
                {{ $t->ten }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <select name="rating" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="all">-- Mọi mức sao --</option>
            <option value="5" {{ request('rating') === '5' ? 'selected' : '' }}>5 Sao (Tuyệt vời)</option>
            <option value="4" {{ request('rating') === '4' ? 'selected' : '' }}>4 Sao (Rất tốt)</option>
            <option value="3" {{ request('rating') === '3' ? 'selected' : '' }}>3 Sao (Khá)</option>
            <option value="2" {{ request('rating') === '2' ? 'selected' : '' }}>2 Sao</option>
            <option value="1" {{ request('rating') === '1' ? 'selected' : '' }}>1 Sao</option>
          </select>
        </div>
        <div class="col-md-2">
          <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-light border w-100">Tất cả</a>
        </div>
      </form>

      @for($star = 5; $star >= 3; $star--)
        @php
          $cnt = $allReviews->filter(fn ($r) => round((float) $r->diem_danh_gia) == $star)->count();
          $pct = $allReviews->count() > 0 ? round(($cnt / $allReviews->count()) * 100) : ($star === 5 ? 100 : 0);
        @endphp
        <div class="d-flex align-items-center gap-2 mb-1.5 small">
          <span class="fw-semibold" style="width: 55px;">{{ $star }} <i class="bi bi-star-fill text-warning"></i></span>
          <div class="progress flex-grow-1" style="height: 8px;">
            <div class="progress-bar bg-warning" style="width: {{ $pct }}%;"></div>
          </div>
          <span class="text-secondary font-mono" style="width: 45px; text-align: right;">{{ $cnt }}</span>
        </div>
      @endfor
    </div>
  </div>
</div>

<div class="row g-4">
  @forelse($reviews as $rev)
    @php
      $photos = is_array($rev->hinh_anh) ? $rev->hinh_anh : [];
    @endphp
    <div class="col-md-6">
      <div class="card card-hover h-100 p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="d-flex align-items-center gap-3">
            <img src="{{ $rev->anh_dai_dien ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80' }}"
              alt="Avatar" class="avatar">
            <div>
              <h6 class="fw-bold mb-0">{{ $rev->ten_nguoi_danh_gia ?: ($rev->user?->ten ?? 'Du khách ẩn danh') }}</h6>
              <span class="text-secondary small">{{ $rev->created_at?->format('d/m/Y H:i') }}</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark font-mono fs-6">
              <i class="bi bi-star-fill me-1"></i>{{ number_format((float) $rev->diem_danh_gia, 1) }}
            </span>
            <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </div>
        </div>

        <div class="mb-2">
          <span class="travel-badge badge-eco">
            <i class="bi bi-signpost-2"></i> {{ $rev->tour?->ten ?? 'Tour Vĩnh Long' }}
          </span>
          @if($rev->id_don_dat)
            <span class="badge bg-light text-secondary border ms-1 font-mono">Đơn #VL-{{ str_pad((string) $rev->id_don_dat, 4, '0', STR_PAD_LEFT) }}</span>
          @endif
        </div>

        <p class="text-dark small mb-3">{{ $rev->binh_luan }}</p>

        @if(!empty($photos))
          <div class="d-flex flex-wrap gap-2 pt-2 border-top">
            @foreach($photos as $img)
              <a href="{{ asset($img) }}" target="_blank">
                <img src="{{ asset($img) }}" alt="Review Photo" class="rounded-2 object-fit-cover border" style="width: 72px; height: 56px;">
              </a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-5 text-center text-secondary">
        <i class="bi bi-chat-square-quote fs-1 mb-2"></i>
        <p class="mb-0">Chưa có đánh giá nào từ du khách.</p>
      </div>
    </div>
  @endforelse
</div>
@endsection

