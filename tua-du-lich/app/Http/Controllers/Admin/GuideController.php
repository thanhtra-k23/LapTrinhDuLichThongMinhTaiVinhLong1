<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HuongDanVien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuideController extends Controller
{
    /**
     * Danh sách Đội ngũ Hướng dẫn viên.
     */
    public function index(): View
    {
        $guides = HuongDanVien::withCount('departures')
            ->with(['departures.tour'])
            ->orderByDesc('id')
            ->get();

        return view('admin.guides.index', compact('guides'));
    }

    /**
     * Thêm mới Hướng dẫn viên.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'so_dien_thoai' => ['required', 'string', 'max:30'],
            'tieu_su' => ['nullable', 'string', 'max:2000'],
            'hinh_anh_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh' => ['nullable', 'string', 'max:1000'],
        ], [
            'ten.required' => 'Vui lòng nhập họ tên hướng dẫn viên.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại liên hệ.',
        ]);

        $photoPath = $this->uploadPhoto($request, 'hinh_anh_file', 'guides')
            ?: ($validated['hinh_anh'] ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80');

        HuongDanVien::create([
            'ten' => $validated['ten'],
            'so_dien_thoai' => $validated['so_dien_thoai'],
            'tieu_su' => $validated['tieu_su'] ?: 'Hướng dẫn viên bản địa giàu kinh nghiệm chuyên tuyến di sản và sinh thái miệt vườn Vĩnh Long.',
            'hinh_anh' => $photoPath,
        ]);

        return back()->with('success', 'Đã thêm hướng dẫn viên "'.$validated['ten'].'" thành công!');
    }

    /**
     * Cập nhật thông tin Hướng dẫn viên.
     */
    public function update(Request $request, HuongDanVien $guide): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'so_dien_thoai' => ['required', 'string', 'max:30'],
            'tieu_su' => ['nullable', 'string', 'max:2000'],
            'hinh_anh_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh' => ['nullable', 'string', 'max:1000'],
        ]);

        $uploadedPhoto = $this->uploadPhoto($request, 'hinh_anh_file', 'guides');

        $guide->update([
            'ten' => $validated['ten'],
            'so_dien_thoai' => $validated['so_dien_thoai'],
            'tieu_su' => $validated['tieu_su'] ?? $guide->tieu_su,
            'hinh_anh' => $uploadedPhoto ?: ($validated['hinh_anh'] ?: $guide->hinh_anh),
        ]);

        return back()->with('success', 'Đã cập nhật thông tin hướng dẫn viên "'.$guide->ten.'"!');
    }

    /**
     * Xóa Hướng dẫn viên.
     */
    public function destroy(HuongDanVien $guide): RedirectResponse
    {
        $name = $guide->ten;
        $guide->departures()->update(['id_huong_dan_vien' => null]);
        $guide->delete();

        return back()->with('success', 'Đã xóa hướng dẫn viên "'.$name.'".');
    }

    /**
     * Lưu ảnh đại diện hướng dẫn viên vào public/photos/{folder}.
     */
    private function uploadPhoto(Request $request, string $fieldName, string $folder): ?string
    {
        if (! $request->hasFile($fieldName)) {
            return null;
        }

        $file = $request->file($fieldName);
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $targetDir = public_path('photos/'.$folder);
        File::ensureDirectoryExists($targetDir);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time().'_'.Str::random(6).'.'.$ext;
        $file->move($targetDir, $filename);

        return '/photos/'.$folder.'/'.$filename;
    }
}
