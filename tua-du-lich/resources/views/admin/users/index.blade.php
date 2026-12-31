@extends('layouts.admin')

@section('title', 'Quản Lý Tài Khoản & Phân Quyền - Vĩnh Long Tour')
@section('page_title', 'Quản Lý Tài Khoản & Phân Quyền Hệ Thống')
@section('page_subtitle', 'Quản trị tài khoản Admin, Điều hành viên và Hội viên du khách')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                style="width: 240px;" placeholder="Tìm tên, email, SĐT...">
            <select name="role" class="form-select form-select-sm" style="width: 180px;" onchange="this.form.submit()">
                <option value="all">-- Mọi vai trò ({{ $users->count() }}) --</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                <option value="nhan_vien" {{ request('role') === 'nhan_vien' ? 'selected' : '' }}>Nhân viên điều hành
                </option>
                <option value="khach_hang" {{ request('role') === 'khach_hang' ? 'selected' : '' }}>Khách hàng</option>
            </select>
            <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-search"></i></button>
        </form>

        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus-fill"></i> Tạo Tài Khoản Mới
        </button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary text-uppercase">
                    <tr>
                        <th>ID</th>
                        <th>Họ và tên</th>
                        <th>Email đăng nhập</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò / Quyền hạn</th>
                        <th>Ngày tham gia</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        @php
                            $editData = [
                                'id' => $u->id,
                                'ten' => $u->ten,
                                'email' => $u->email,
                                'so_dien_thoai' => $u->so_dien_thoai,
                                'vai_tro' => $u->vai_tro,
                                'update_url' => route('admin.users.update', $u),
                            ];
                        @endphp
                        <tr>
                            <td class="font-mono small text-secondary">#{{ $u->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small"
                                        style="width: 34px; height: 34px;">
                                        {{ mb_strtoupper(mb_substr($u->ten ?: 'U', 0, 1, 'UTF-8'), 'UTF-8') }}
                                    </div>
                                    <span class="fw-semibold small">{{ $u->ten }}</span>
                                </div>
                            </td>
                            <td class="font-mono small">{{ $u->email }}</td>
                            <td class="font-mono small">{{ $u->so_dien_thoai ?: 'Chưa cập nhật' }}</td>
                            <td>
                                @if ($u->vai_tro === 'admin')
                                    <span class="travel-badge badge-hot"><i class="bi bi-shield-lock-fill"></i> Quản trị
                                        viên (Admin)</span>
                                @elseif($u->vai_tro === 'nhan_vien')
                                    <span class="travel-badge badge-ai"><i class="bi bi-person-gear"></i> Nhân viên điều
                                        hành</span>
                                @else
                                    <span class="travel-badge badge-eco"><i class="bi bi-person-check"></i> Du khách thành
                                        viên</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $u->created_at?->format('d/m/Y') ?? '2026' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick='openEditUserModal(@json($editData))'>
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </button>
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST"
                                        onsubmit="return confirm('Xóa tài khoản này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tạo Tài Khoản Mới -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-travel-gradient text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Tạo Tài Khoản Người Dùng Mới</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="ten" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Số điện thoại</label>
                            <input type="text" name="so_dien_thoai" class="form-control font-mono">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Vai trò hệ thống <span
                                    class="text-danger">*</span></label>
                            <select name="vai_tro" class="form-select" required>
                                <option value="khach_hang">Du khách thành viên (khach_hang)</option>
                                <option value="nhan_vien">Nhân viên điều hành (nhan_vien)</option>
                                <option value="admin">Quản trị viên cấp cao (admin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label small fw-bold">Mật khẩu khởi tạo <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="mat_khau" class="form-control" minlength="6" required
                                placeholder="Tối thiểu 6 ký tự">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Tạo Tài
                            Khoản</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Sửa Tài Khoản -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Cập Nhật Tài Khoản &amp; Phân Quyền</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="ten" id="edit_user_ten" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_user_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Số điện thoại</label>
                            <input type="text" name="so_dien_thoai" id="edit_user_sdt"
                                class="form-control font-mono">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Vai trò / Quyền hạn <span
                                    class="text-danger">*</span></label>
                            <select name="vai_tro" id="edit_user_role" class="form-select" required>
                                <option value="khach_hang">Du khách thành viên (khach_hang)</option>
                                <option value="nhan_vien">Nhân viên điều hành (nhan_vien)</option>
                                <option value="admin">Quản trị viên cấp cao (admin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label small fw-bold">Đặt lại mật khẩu mới (Để trống nếu giữ nguyên)</label>
                            <input type="password" name="mat_khau_moi" class="form-control" minlength="6"
                                placeholder="Nhập mật khẩu mới nếu muốn đổi...">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu Thay
                            Đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openEditUserModal(data) {
            const form = document.getElementById('editUserForm');
            form.action = data.update_url;
            document.getElementById('edit_user_ten').value = data.ten || '';
            document.getElementById('edit_user_email').value = data.email || '';
            document.getElementById('edit_user_sdt').value = data.so_dien_thoai || '';
            document.getElementById('edit_user_role').value = data.vai_tro || 'khach_hang';

            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            modal.show();
        }
    </script>
@endpush
