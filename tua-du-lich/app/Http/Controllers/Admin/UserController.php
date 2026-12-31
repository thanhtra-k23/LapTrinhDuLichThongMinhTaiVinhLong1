<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Danh sách Tài khoản & Phân quyền hệ thống.
     */
    public function index(Request $request): View
    {
        $query = User::orderByDesc('id');

        if ($request->filled('role') && $request->query('role') !== 'all') {
            $query->where('vai_tro', $request->query('role'));
        }

        if ($request->filled('search')) {
            $keyword = trim((string) $request->query('search'));
            $query->where(function ($q) use ($keyword): void {
                $q->where('ten', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('so_dien_thoai', 'like', "%{$keyword}%");
            });
        }

        $users = $query->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Tạo tài khoản người dùng mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:nguoi_dung,email'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'vai_tro' => ['required', 'string', 'in:admin,nhan_vien,khach_hang'],
            'mat_khau' => ['required', 'string', 'min:6'],
        ], [
            'email.unique' => 'Email này đã tồn tại trong hệ thống.',
        ]);

        User::create([
            'ten' => $validated['ten'],
            'email' => strtolower(trim($validated['email'])),
            'so_dien_thoai' => $validated['so_dien_thoai'] ?: null,
            'vai_tro' => $validated['vai_tro'],
            'mat_khau' => Hash::make($validated['mat_khau']),
        ]);

        return back()->with('success', 'Đã thêm tài khoản "'.$validated['ten'].'" thành công!');
    }

    /**
     * Cập nhật thông tin & quyền hạn người dùng.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:nguoi_dung,email,'.$user->id],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'vai_tro' => ['required', 'string', 'in:admin,nhan_vien,khach_hang'],
            'mat_khau_moi' => ['nullable', 'string', 'min:6'],
        ]);

        $updateData = [
            'ten' => $validated['ten'],
            'email' => strtolower(trim($validated['email'])),
            'so_dien_thoai' => $validated['so_dien_thoai'] ?: null,
            'vai_tro' => $validated['vai_tro'],
        ];

        if (! empty($validated['mat_khau_moi'])) {
            $updateData['mat_khau'] = Hash::make($validated['mat_khau_moi']);
        }

        $user->update($updateData);

        return back()->with('success', 'Đã cập nhật tài khoản "'.$user->ten.'" thành công!');
    }

    /**
     * Xóa tài khoản người dùng.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $currentUserId = $request->session()->get('user_id') ?? auth()->id();
        if ((int) $user->id === (int) $currentUserId) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản quản trị đang đăng nhập.');
        }

        $name = $user->ten;
        $user->delete();

        return back()->with('success', 'Đã xóa tài khoản "'.$name.'".');
    }
}
