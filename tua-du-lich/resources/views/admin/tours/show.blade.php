@extends('layouts.admin')

@section('title', 'Thiết Kế Lịch Trình Tour: ' . $tour->ten)
@section('page_title', 'Thiết Kế Lịch Trình & Khởi Hành: ' . $tour->ten)
@section('page_subtitle', 'Quản lý chi tiết từng ngày, hoạt động điểm đến và lịch mở bán của Tour')

@section('content')
    <style>
        .rich-text-preview p {
            margin-bottom: 0.45rem;
        }

        .rich-text-preview p:last-child {
            margin-bottom: 0;
        }

        .tour-action-btn {
            height: 38px;
            padding: 0 0.95rem;
            border-radius: 10px;
            font-size: 0.81rem;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .tour-action-btn-smart {
            background-color: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .tour-action-btn-smart:hover {
            background-color: #dcfce7;
            color: #166534;
            border-color: #86efac;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(21, 128, 61, 0.12);
        }

        .tour-action-btn-add {
            background: linear-gradient(135deg, #15803d 0%, #0f766e 100%);
            color: #ffffff;
            border: 0;
            box-shadow: 0 2px 6px rgba(21, 128, 61, 0.22);
        }

        .tour-action-btn-add:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(21, 128, 61, 0.28);
            filter: brightness(1.04);
        }
    </style>
    <!-- Header Thông Tin Tour -->
    <div class="card p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-7 d-flex align-items-center gap-3">
                @php
                    $imgs = is_array($tour->hinh_anh) ? $tour->hinh_anh : [];
                    $thumb =
                        $imgs[0] ??
                        'https://ik.imgkit.net/tvlk/blog/2025/05/cu-lao-an-binh-2-1024x682.jpg?tr=q-70,c-at_max,w-1000,h-600';
                @endphp
                <img src="{{ $thumb }}" alt="{{ $tour->ten }}" class="rounded-3 object-fit-cover flex-shrink-0"
                    style="width: 110px; height: 80px;">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="travel-badge badge-eco"><i class="bi bi-clock"></i> {{ $tour->thoi_gian_text }}</span>
                        <span class="travel-badge badge-ai">{{ $tour->muc_ngan_sach ?: 'Tiêu chuẩn' }}</span>
                        <span class="text-secondary small font-mono">Slug: /tours/{{ $tour->duong_dan }}</span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $tour->ten }}</h5>
                    <p class="text-secondary small mb-0">{{ $tour->tom_tat }}</p>
                </div>
            </div>

            <div class="col-lg-5 text-lg-end">
                <div class="d-inline-flex flex-wrap align-items-center gap-3">
                    <div class="text-end">
                        <span class="text-secondary d-block small">Giá cơ bản / Giá 1 khách (chia xe
                            {{ $tour->so_cho_xe_chuan }} chỗ)</span>
                        <span
                            class="fw-bold text-primary font-mono">{{ number_format($tour->gia_co_ban, 0, ',', '.') }}₫</span>
                        <span class="text-secondary mx-1">/</span>
                        <span
                            class="fw-bold text-success font-mono">{{ number_format($tour->gia_tong, 0, ',', '.') }}₫</span>
                        <span class="text-secondary d-block" style="font-size: 0.74rem;">
                            Tiền xe cả chuyến: {{ number_format($tour->phi_di_chuyen, 0, ',', '.') }}₫ ÷
                            {{ $tour->so_cho_xe_chuan }} chỗ =
                            {{ number_format($tour->phi_di_chuyen_moi_khach, 0, ',', '.') }}₫/khách
                        </span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tour', $tour->duong_dan) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-box-arrow-up-right"></i> Xem trên Web
                        </a>
                        <a href="{{ route('admin.tours.index') }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Cột trái: Quản lý Lịch trình theo Ngày & Hoạt động -->
        <div class="col-xl-7">
            <div class="d-flex flex-column gap-2.5 mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Lịch Trình Chi Tiết Theo Ngày ({{ $tour->itineraries->count() }} ngày)</h6>
                    <span class="text-secondary small d-block">Mỗi hoạt động gắn với Điểm đến sẽ tự động cộng giá vé &amp;
                        tiền xe
                        cả chuyến
                        ({{ number_format($tour->quang_duong_tong_km, 1) }} km ×
                        {{ number_format($tour->don_gia_di_chuyen_km, 0, ',', '.') }}đ/km =
                        {{ number_format($tour->phi_di_chuyen, 0, ',', '.') }}₫) chia đều cho {{ $tour->so_cho_xe_chuan }}
                        chỗ xe</span>
                </div>
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2"
                    style="padding: 10px 0px 10px 0px;">
                    <form action="{{ route('admin.tours.optimize-route', $tour) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn tour-action-btn tour-action-btn-smart"
                            data-loading-text="Đang tối ưu lộ trình..."
                            title="Tự động sắp xếp các điểm đến theo lộ trình ngắn nhất (Nearest-Neighbor + 2-Opt)">
                            <i class="bi bi-signpost-split"></i>
                            <span>Sắp xếp thông minh</span>
                        </button>
                    </form>
                    <button type="button" class="btn tour-action-btn tour-action-btn-add" data-bs-toggle="modal"
                        data-bs-target="#addDayModal">
                        <i class="bi bi-plus-lg"></i>
                        <span>Thêm ngày lịch trình</span>
                    </button>
                </div>
            </div>

            @php $globalActOrder = 0; @endphp
            @forelse($tour->itineraries as $itinerary)
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2.5 px-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-pill px-2.5 py-1">Ngày {{ $itinerary->ngay_thu }}</span>
                            <strong class="small">{{ $itinerary->tieu_de }}</strong>
                        </div>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2"
                                onclick="openAddActivityModal({{ $itinerary->id }}, {{ $itinerary->ngay_thu }})">
                                <i class="bi bi-plus-lg"></i> Thêm Hoạt động
                            </button>
                            <form action="{{ route('admin.itineraries.destroy', $itinerary) }}" method="POST"
                                onsubmit="return confirm('Xóa toàn bộ Ngày {{ $itinerary->ngay_thu }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2"><i
                                        class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        @if ($itinerary->mo_ta)
                            <div class="text-secondary small mb-3 rich-text-preview">{!! $itinerary->mo_ta !!}</div>
                        @endif

                        <div class="d-flex flex-column gap-2">
                            @forelse($itinerary->activities as $actIdx => $act)
                                @php
                                    $globalActOrder++;
                                    $actStartCarbon = $act->gio_bat_dau
                                        ? \Carbon\Carbon::parse($act->gio_bat_dau)
                                        : null;
                                    $actEndCarbon = $act->gio_ket_thuc
                                        ? \Carbon\Carbon::parse($act->gio_ket_thuc)
                                        : null;
                                    $stayMins =
                                        $actStartCarbon && $actEndCarbon && $actEndCarbon->gt($actStartCarbon)
                                            ? (int) $actStartCarbon->diffInMinutes($actEndCarbon)
                                            : 120;
                                    $stayHours = intdiv($stayMins, 60);
                                    $stayRemMins = $stayMins % 60;
                                    $stayLabel =
                                        $stayHours > 0
                                            ? ($stayRemMins > 0
                                                ? "{$stayHours} giờ {$stayRemMins} phút"
                                                : "{$stayHours} giờ")
                                            : "{$stayRemMins} phút";
                                @endphp
                                <div
                                    class="p-2.5 rounded-3 border bg-white d-flex justify-content-between align-items-start gap-2">
                                    <div class="d-flex gap-3">
                                        <div class="d-flex flex-column align-items-center gap-1 align-self-start">
                                            <span class="badge bg-dark rounded-pill px-2 py-1"
                                                style="font-size: 0.7rem;">Nhánh #{{ $globalActOrder }}</span>
                                            <div
                                                class="text-center font-mono small fw-bold text-primary bg-primary-subtle px-2 py-1 rounded-2">
                                                {{ \Carbon\Carbon::parse($act->gio_bat_dau)->format('H:i') }}<br>
                                                <span class="text-secondary fw-normal"
                                                    style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($act->gio_ket_thuc)->format('H:i') }}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-bold small">
                                                <span class="text-primary me-1">[Điểm #{{ $globalActOrder }} • Chặng
                                                    {{ $actIdx + 1 }}]</span>{{ $act->tieu_de }}
                                            </div>
                                            @if ($act->destination)
                                                <span class="travel-badge badge-eco my-1">
                                                    <i class="bi bi-geo-alt-fill"></i> {{ $act->destination->ten }}
                                                    (Vé: {{ number_format($act->destination->gia_ve, 0, ',', '.') }}₫)
                                                </span>
                                            @endif
                                            <span class="badge bg-light text-secondary border ms-1">
                                                <i class="bi bi-car-front"></i> Di chuyển:
                                                {{ $act->thoi_gian_di_chuyen_phut }} phút
                                            </span>
                                            <span
                                                class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1">
                                                <i class="bi bi-hourglass-split"></i> Ở lại: {{ $stayLabel }}
                                            </span>
                                            @if ($act->mo_ta)
                                                <p class="text-secondary mb-0 mt-1" style="font-size: 0.78rem;">
                                                    {{ $act->mo_ta }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2"
                                            title="Chỉnh sửa thời lượng ở lại & thông tin" data-id="{{ $act->id }}"
                                            data-title="{{ $act->tieu_de }}" data-dest-id="{{ $act->id_diem_den }}"
                                            data-start="{{ \Carbon\Carbon::parse($act->gio_bat_dau)->format('H:i') }}"
                                            data-end="{{ \Carbon\Carbon::parse($act->gio_ket_thuc)->format('H:i') }}"
                                            data-move="{{ (int) $act->thoi_gian_di_chuyen_phut }}"
                                            data-desc="{{ $act->mo_ta }}" onclick="openEditActivityModal(this)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('admin.activities.destroy', $act) }}" method="POST"
                                            onsubmit="return confirm('Xóa hoạt động này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger p-1"
                                                title="Xóa hoạt động"><i class="bi bi-x-circle"></i></button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3 text-secondary small border rounded-3 bg-light-subtle">
                                    Chưa có hoạt động nào trong Ngày {{ $itinerary->ngay_thu }}. Nhấn "+ Thêm Hoạt động" để
                                    thiết kế lộ trình.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                <div class="card p-4 text-center text-secondary">
                    <i class="bi bi-calendar2-range fs-2 mb-2"></i>
                    <p class="mb-2">Tour này chưa có lịch trình chi tiết theo ngày.</p>
                    <div>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addDayModal">
                            <i class="bi bi-plus-circle"></i> Tạo Ngày 1 Ngay
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Cột phải: Quản lý Lịch khởi hành của Tour -->
        <div class="col-xl-5">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Lịch Khởi Hành Của Tour ({{ $tour->departures->count() }})</h6>
                        <span class="text-secondary small">Mở bán chỗ &amp; phân công hướng dẫn viên</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-success text-white" data-bs-toggle="modal"
                        data-bs-target="#addTourDepartureModal">
                        <i class="bi bi-calendar-plus"></i> Thêm Mới
                    </button>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($tour->departures as $dep)
                        <div
                            class="p-3 rounded-3 border bg-light-subtle d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span
                                        class="fw-bold font-mono text-primary">{{ $dep->ngay_khoi_hanh?->format('d/m/Y') }}
                                        &rarr; {{ $dep->ngay_ket_thuc?->format('d/m/Y') }}</span>
                                    <span
                                        class="badge {{ $dep->trang_thai === 'available' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $dep->trang_thai === 'available' ? 'Đang nhận khách' : $dep->trang_thai }}
                                    </span>
                                </div>
                                <div class="small text-secondary">
                                    Giá vé: <strong
                                        class="text-dark font-mono">{{ number_format($dep->gia, 0, ',', '.') }}₫</strong>
                                    &bull; Chỗ trống: <strong>{{ $dep->so_cho_trong }}/{{ $dep->tong_so_cho }}</strong>
                                    @if ($dep->guide)
                                        &bull; HDV: <strong>{{ $dep->guide->ten }}</strong>
                                    @endif
                                </div>
                            </div>
                            <form action="{{ route('admin.departures.destroy', $dep) }}" method="POST"
                                onsubmit="return confirm('Xóa lịch khởi hành này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    @empty
                        <p class="text-secondary small text-center py-3 mb-0">Chưa có lịch khởi hành nào cho tour này.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Ngày Lịch Trình -->
    <div class="modal fade" id="addDayModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Thêm Ngày Lịch Trình Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.tours.itineraries.store', $tour) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ngày thứ <span class="text-danger">*</span></label>
                            <input type="number" name="ngay_thu" class="form-control font-mono"
                                value="{{ $tour->itineraries->count() + 1 }}" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tiêu đề Ngày <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="tieu_de" class="form-control" required
                                placeholder="VD: Khám phá Cù lao An Bình - Chèo xuồng ba lá">
                        </div>
                        <div>
                            <label class="form-label small fw-bold">Mô tả tổng quan trong ngày</label>
                            <textarea name="mo_ta" rows="3" class="form-control rich-editor" data-height="160px"
                                placeholder="Tóm tắt trải nghiệm trong ngày..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Lưu Ngày</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Hoạt Động Vào Ngày -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-travel-gradient text-white">
                    <h5 class="modal-title fw-bold" id="addActivityModalTitle">Thêm Hoạt Động Trong Ngày</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="addActivityForm" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Giờ bắt đầu <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="gio_bat_dau" id="addActivityStart"
                                    class="form-control font-mono" value="08:00" required
                                    oninput="syncEndTimeFromDuration('add')">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Giờ kết thúc <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="gio_ket_thuc" id="addActivityEnd"
                                    class="form-control font-mono" value="10:00" required
                                    oninput="syncDurationFromTimes('add')">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Thời lượng ở lại địa điểm (phút) <span
                                        class="text-secondary fw-normal">— tự do chọn theo ý bạn</span></label>
                                <div class="d-flex flex-wrap align-items-center gap-1.5">
                                    <input type="number" id="addActivityDurationMins"
                                        class="form-control form-control-sm font-mono" style="width: 110px;"
                                        value="120" min="5" step="5"
                                        oninput="applyDurationPreset('add', this.value)">
                                    @foreach ([60 => '1 tiếng', 120 => '2 tiếng', 180 => '3 tiếng', 240 => '4 tiếng', 300 => '5 tiếng', 360 => '6 tiếng'] as $mins => $lbl)
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2"
                                            onclick="applyDurationPreset('add', {{ $mins }})">{{ $lbl }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Tên hoạt động <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="tieu_de" class="form-control" required
                                    placeholder="VD: Tham quan Làng Gốm Đỏ Mang Thít">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Gắn với Điểm đến GPS</label>
                                <select name="id_diem_den" class="form-select">
                                    <option value="">-- Hoạt động tự do / Ăn uống --</option>
                                    @foreach ($destinations as $dest)
                                        <option value="{{ $dest->id }}">{{ $dest->ten }} (Vé:
                                            {{ number_format($dest->gia_ve, 0, ',', '.') }}₫)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Di chuyển (Phút)</label>
                                <input type="number" name="thoi_gian_di_chuyen_phut" class="form-control font-mono"
                                    value="20" min="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Mô tả chi tiết hoạt động</label>
                                <textarea name="mo_ta" rows="2" class="form-control" placeholder="Trải nghiệm thực tế tại điểm dừng..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Thêm Hoạt
                            Động</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Chỉnh Sửa Hoạt Động & Thời Lượng Ở Lại -->
    <div class="modal fade" id="editActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Chỉnh Sửa Hoạt Động &amp; Thời Lượng</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="editActivityForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Giờ bắt đầu <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="gio_bat_dau" id="editActivityStart"
                                    class="form-control font-mono" required oninput="syncEndTimeFromDuration('edit')">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Giờ kết thúc <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="gio_ket_thuc" id="editActivityEnd"
                                    class="form-control font-mono" required oninput="syncDurationFromTimes('edit')">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Thời lượng ở lại địa điểm (phút)</label>
                                <div class="d-flex flex-wrap align-items-center gap-1.5">
                                    <input type="number" id="editActivityDurationMins"
                                        class="form-control form-control-sm font-mono" style="width: 110px;"
                                        value="120" min="5" step="5"
                                        oninput="applyDurationPreset('edit', this.value)">
                                    @foreach ([60 => '1 tiếng', 120 => '2 tiếng', 180 => '3 tiếng', 240 => '4 tiếng', 300 => '5 tiếng', 360 => '6 tiếng'] as $mins => $lbl)
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0.5 px-2"
                                            onclick="applyDurationPreset('edit', {{ $mins }})">{{ $lbl }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Tên hoạt động <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="tieu_de" id="editActivityTitle" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Gắn với Điểm đến GPS</label>
                                <select name="id_diem_den" id="editActivityDest" class="form-select">
                                    <option value="">-- Hoạt động tự do / Ăn uống --</option>
                                    @foreach ($destinations as $dest)
                                        <option value="{{ $dest->id }}">{{ $dest->ten }} (Vé:
                                            {{ number_format($dest->gia_ve, 0, ',', '.') }}₫)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Di chuyển (Phút)</label>
                                <input type="number" name="thoi_gian_di_chuyen_phut" id="editActivityMove"
                                    class="form-control font-mono" min="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Mô tả chi tiết hoạt động</label>
                                <textarea name="mo_ta" id="editActivityDesc" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu Thời Lượng
                            &amp; Thay Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Mở Lịch Khởi Hành Mới Cho Tour -->
    <div class="modal fade" id="addTourDepartureModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus me-2"></i>Mở Lịch Khởi Hành Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.departures.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_tua" value="{{ $tour->id }}">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            @php
                                $defaultTourDepStart = now()->addDays(5)->format('Y-m-d');
                                $defaultTourDepEnd = $tour->tinhNgayKetThuc($defaultTourDepStart);
                            @endphp
                            <div class="col-6">
                                <label class="form-label small fw-bold">Ngày khởi hành <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="ngay_khoi_hanh" id="newDepartureStartInput"
                                    class="form-control font-mono" value="{{ $defaultTourDepStart }}" required
                                    oninput="syncNewTourDepartureEndDate(this.value)"
                                    onchange="syncNewTourDepartureEndDate(this.value)">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Ngày kết thúc (tự động) <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="ngay_ket_thuc" id="newDepartureEndInput"
                                    class="form-control font-mono bg-light" value="{{ $defaultTourDepEnd }}"
                                    readonly tabindex="-1" style="pointer-events: none;" required>
                                <div class="form-text text-muted small">Tự động theo thời lượng tour
                                    ({{ $tour->thoi_gian_text }}).</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Số chỗ của xe (tổng chỗ) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="tong_so_cho" id="newDepartureSeatsInput"
                                    class="form-control font-mono" value="20" min="1" required
                                    oninput="recalcNewDeparturePrice(this.value)">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Giá hệ thống tự tính</label>
                                <div class="form-control bg-light font-mono fw-bold text-primary d-flex align-items-center"
                                    id="newDeparturePricePreview">
                                    {{ number_format($tour->giaChoSoCho(20) ?: $tour->gia_co_ban, 0, ',', '.') }}₫/khách
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Hướng dẫn viên phụ trách</label>
                                <select name="id_huong_dan_vien" class="form-select">
                                    <option value="">-- Phân công sau --</option>
                                    @foreach ($guides as $g)
                                        <option value="{{ $g->id }}">{{ $g->ten }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Trạng thái</label>
                                <select name="trang_thai" class="form-select">
                                    <option value="available">Đang nhận khách (Available)</option>
                                    <option value="full">Đã kín chỗ (Full)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-success text-white"><i class="bi bi-check2-circle"></i> Mở
                            Lịch Khởi Hành</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function parseTimeToMins(val) {
            if (!val || !val.includes(':')) return 0;
            const [h, m] = val.split(':').map(n => parseInt(n, 10) || 0);
            return h * 60 + m;
        }

        function minsToTimeStr(totalMins) {
            const clamped = Math.max(0, Math.min(23 * 60 + 59, totalMins));
            const h = String(Math.floor(clamped / 60)).padStart(2, '0');
            const m = String(clamped % 60).padStart(2, '0');
            return `${h}:${m}`;
        }

        function applyDurationPreset(prefix, mins) {
            const duration = Math.max(5, parseInt(mins, 10) || 120);
            const durInput = document.getElementById(prefix + 'ActivityDurationMins');
            const startInput = document.getElementById(prefix + 'ActivityStart');
            const endInput = document.getElementById(prefix + 'ActivityEnd');
            if (durInput) durInput.value = duration;
            if (startInput && endInput) {
                const startMins = parseTimeToMins(startInput.value || '08:00');
                endInput.value = minsToTimeStr(startMins + duration);
            }
        }

        function syncEndTimeFromDuration(prefix) {
            const durInput = document.getElementById(prefix + 'ActivityDurationMins');
            if (durInput) {
                applyDurationPreset(prefix, durInput.value);
            }
        }

        function syncDurationFromTimes(prefix) {
            const startInput = document.getElementById(prefix + 'ActivityStart');
            const endInput = document.getElementById(prefix + 'ActivityEnd');
            const durInput = document.getElementById(prefix + 'ActivityDurationMins');
            if (!startInput || !endInput || !durInput) return;
            const diff = parseTimeToMins(endInput.value) - parseTimeToMins(startInput.value);
            if (diff > 0) {
                durInput.value = diff;
            }
        }

        function openAddActivityModal(itineraryId, dayNumber) {
            const form = document.getElementById('addActivityForm');
            form.action = '/admin/itineraries/' + itineraryId + '/activities';
            document.getElementById('addActivityModalTitle').textContent = 'Thêm Hoạt Động - Ngày ' + dayNumber;
            applyDurationPreset('add', 120);
            const modal = new bootstrap.Modal(document.getElementById('addActivityModal'));
            modal.show();
        }

        function openEditActivityModal(btn) {
            const form = document.getElementById('editActivityForm');
            form.action = '/admin/activities/' + btn.dataset.id;
            document.getElementById('editActivityTitle').value = btn.dataset.title || '';
            document.getElementById('editActivityDest').value = btn.dataset.destId || '';
            document.getElementById('editActivityStart').value = btn.dataset.start || '08:00';
            document.getElementById('editActivityEnd').value = btn.dataset.end || '10:00';
            document.getElementById('editActivityMove').value = btn.dataset.move || '15';
            document.getElementById('editActivityDesc').value = btn.dataset.desc || '';
            syncDurationFromTimes('edit');
            const modal = new bootstrap.Modal(document.getElementById('editActivityModal'));
            modal.show();
        }

        function syncNewTourDepartureEndDate(startVal) {
            const endInput = document.getElementById('newDepartureEndInput');
            if (!endInput || !startVal || !/^\d{4}-\d{2}-\d{2}$/.test(startVal)) {
                return;
            }
            const [y, m, d] = startVal.split('-').map(n => parseInt(n, 10));
            const tourDays = {{ max(1, (int) $tour->so_ngay_thuc_te) }};
            const utcDate = new Date(Date.UTC(y, m - 1, d + tourDays - 1));
            const yy = utcDate.getUTCFullYear();
            const mm = String(utcDate.getUTCMonth() + 1).padStart(2, '0');
            const dd = String(utcDate.getUTCDate()).padStart(2, '0');
            endInput.value = `${yy}-${mm}-${dd}`;
        }

        function recalcNewDeparturePrice(seatVal) {
            const seats = Math.max(1, parseInt(seatVal, 10) || {{ (int) $tour->so_cho_xe_chuan }});
            const basePlusTickets = {{ (int) $tour->gia_co_ban + (int) $tour->tong_gia_ve }};
            const groupTransport = {{ (int) $tour->phi_di_chuyen }};
            const computedPrice = basePlusTickets + Math.round(groupTransport / seats);
            const previewEl = document.getElementById('newDeparturePricePreview');
            if (previewEl) {
                previewEl.textContent = new Intl.NumberFormat('vi-VN').format(computedPrice) + '₫/khách';
            }
        }
    </script>
@endpush
