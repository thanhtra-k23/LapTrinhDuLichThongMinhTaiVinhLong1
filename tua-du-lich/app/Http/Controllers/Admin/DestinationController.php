<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use App\Models\DiemDen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /**
     * Hiển thị Cẩm nang Điểm đến & Công cụ Quản trị Địa danh GPS + Danh mục.
     */
    public function index(Request $request): View
    {
        $categories = DanhMuc::withCount('destinations')->orderBy('id')->get();

        $query = DiemDen::with('category')->orderByDesc('id');

        if ($request->filled('search')) {
            $keyword = trim((string) $request->query('search'));
            $query->where(function ($q) use ($keyword): void {
                $q->where('ten', 'like', "%{$keyword}%")
                    ->orWhere('vi_tri', 'like', "%{$keyword}%")
                    ->orWhere('mo_ta_ngan', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id') && $request->query('category_id') !== 'all') {
            $query->where('id_danh_muc', (int) $request->query('category_id'));
        }

        $destinations = $query->get();

        return view('admin.destinations.index', compact('destinations', 'categories'));
    }

    /**
     * Thêm mới điểm đến du lịch.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'id_danh_muc' => ['required', 'integer', 'exists:danh_muc,id'],
            'vi_tri' => ['required', 'string', 'max:255'],
            'vi_do' => ['nullable', 'numeric', 'between:-90,90'],
            'kinh_do' => ['nullable', 'numeric', 'between:-180,180'],
            'gia_ve' => ['nullable', 'integer', 'min:0'],
            'danh_gia' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'thoi_gian_dep_nhat' => ['nullable', 'string', 'max:255'],
            'hinh_anh_files' => ['nullable', 'array'],
            'hinh_anh_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh_url' => ['nullable', 'string', 'max:2000'],
            'mo_ta_ngan' => ['nullable', 'string', 'max:1000'],
            'mo_ta_chi_tiet' => ['nullable', 'string'],
        ], [
            'ten.required' => 'Vui lòng nhập tên điểm đến.',
            'id_danh_muc.required' => 'Vui lòng chọn danh mục điểm đến.',
            'vi_tri.required' => 'Vui lòng nhập địa chỉ / vị trí điểm đến.',
            'hinh_anh_files.*.image' => 'Tệp tải lên phải là định dạng hình ảnh (JPG, PNG, WEBP).',
            'hinh_anh_files.*.max' => 'Kích thước mỗi ảnh không được vượt quá 5MB.',
        ]);

        $slug = Str::slug($validated['ten']);
        if (DiemDen::where('duong_dan', $slug)->exists()) {
            $slug .= '-'.rand(100, 999);
        }

        $images = $this->uploadPhotos($request, 'hinh_anh_files', 'destinations');

        if (! empty($validated['hinh_anh_url'])) {
            foreach (preg_split('/[\r\n,]+/', $validated['hinh_anh_url']) as $url) {
                $url = trim($url);
                if ($url !== '') {
                    $images[] = $url;
                }
            }
        }
        if (empty($images)) {
            $images[] = 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=800&q=80';
        }

        DiemDen::create([
            'ten' => $validated['ten'],
            'duong_dan' => $slug,
            'id_danh_muc' => (int) $validated['id_danh_muc'],
            'vi_tri' => $validated['vi_tri'],
            'vi_do' => $validated['vi_do'] ?? 10.2537,
            'kinh_do' => $validated['kinh_do'] ?? 105.9722,
            'gia_ve' => (int) ($validated['gia_ve'] ?? 0),
            'danh_gia' => (float) ($validated['danh_gia'] ?? 4.8),
            'thoi_gian_dep_nhat' => $validated['thoi_gian_dep_nhat'] ?: 'Quanh năm (07:30 - 17:00)',
            'hinh_anh' => $images,
            'mo_ta_ngan' => $validated['mo_ta_ngan'] ?: 'Điểm đến sinh thái & văn hóa tiêu biểu tại Vĩnh Long.',
            'mo_ta_chi_tiet' => $validated['mo_ta_chi_tiet'] ?: ($validated['mo_ta_ngan'] ?: ''),
        ]);

        return back()->with('success', 'Đã thêm điểm đến "'.$validated['ten'].'" thành công!');
    }

    /**
     * Cập nhật thông tin điểm đến.
     */
    public function update(Request $request, DiemDen $destination): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'id_danh_muc' => ['required', 'integer', 'exists:danh_muc,id'],
            'vi_tri' => ['required', 'string', 'max:255'],
            'vi_do' => ['nullable', 'numeric', 'between:-90,90'],
            'kinh_do' => ['nullable', 'numeric', 'between:-180,180'],
            'gia_ve' => ['nullable', 'integer', 'min:0'],
            'danh_gia' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'thoi_gian_dep_nhat' => ['nullable', 'string', 'max:255'],
            'hinh_anh_files' => ['nullable', 'array'],
            'hinh_anh_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh_url' => ['nullable', 'string', 'max:2000'],
            'mo_ta_ngan' => ['nullable', 'string', 'max:1000'],
            'mo_ta_chi_tiet' => ['nullable', 'string'],
        ]);

        $uploadedImages = $this->uploadPhotos($request, 'hinh_anh_files', 'destinations');

        $urlImages = [];
        if (! empty($validated['hinh_anh_url'])) {
            foreach (preg_split('/[\r\n,]+/', $validated['hinh_anh_url']) as $url) {
                $url = trim($url);
                if ($url !== '') {
                    $urlImages[] = $url;
                }
            }
        }

        // Nếu có upload ảnh mới thì đặt ảnh mới lên đầu để làm ảnh đại diện chính
        if (! empty($uploadedImages)) {
            $images = array_values(array_unique(array_merge($uploadedImages, $urlImages)));
        } elseif (! empty($urlImages)) {
            $images = $urlImages;
        } else {
            $images = is_array($destination->hinh_anh) ? $destination->hinh_anh : [];
        }

        $destination->update([
            'ten' => $validated['ten'],
            'id_danh_muc' => (int) $validated['id_danh_muc'],
            'vi_tri' => $validated['vi_tri'],
            'vi_do' => $validated['vi_do'] ?? $destination->vi_do,
            'kinh_do' => $validated['kinh_do'] ?? $destination->kinh_do,
            'gia_ve' => (int) ($validated['gia_ve'] ?? 0),
            'danh_gia' => (float) ($validated['danh_gia'] ?? $destination->danh_gia),
            'thoi_gian_dep_nhat' => $validated['thoi_gian_dep_nhat'] ?: $destination->thoi_gian_dep_nhat,
            'hinh_anh' => $images,
            'mo_ta_ngan' => $validated['mo_ta_ngan'] ?? $destination->mo_ta_ngan,
            'mo_ta_chi_tiet' => $validated['mo_ta_chi_tiet'] ?? $destination->mo_ta_chi_tiet,
        ]);

        return back()->with('success', 'Đã cập nhật điểm đến "'.$destination->ten.'" thành công!');
    }

    /**
     * Xóa điểm đến.
     */
    public function destroy(DiemDen $destination): RedirectResponse
    {
        $name = $destination->ten;
        $destination->delete();

        return back()->with('success', 'Đã xóa điểm đến "'.$name.'" khỏi hệ thống.');
    }

    /**
     * Thêm danh mục điểm đến mới.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['ten']);
        if (DanhMuc::where('duong_dan', $slug)->exists()) {
            $slug .= '-'.rand(10, 99);
        }

        DanhMuc::create([
            'ten' => $validated['ten'],
            'duong_dan' => $slug,
        ]);

        return back()->with('success', 'Đã thêm danh mục "'.$validated['ten'].'" thành công!');
    }

    /**
     * Cập nhật danh mục điểm đến.
     */
    public function updateCategory(Request $request, DanhMuc $category): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
        ]);

        $category->update([
            'ten' => $validated['ten'],
            'duong_dan' => Str::slug($validated['ten']),
        ]);

        return back()->with('success', 'Đã cập nhật danh mục "'.$category->ten.'"!');
    }

    /**
     * Xóa danh mục điểm đến.
     */
    public function destroyCategory(DanhMuc $category): RedirectResponse
    {
        if ($category->destinations()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục "'.$category->ten.'" vì đang có điểm đến trực thuộc.');
        }

        $name = $category->ten;
        $category->delete();

        return back()->with('success', 'Đã xóa danh mục "'.$name.'".');
    }

    /**
     * Phát luồng âm thanh thuyết minh (Text-to-Speech MP3 Tiếng Việt / Đa ngôn ngữ).
     */
    public function streamAudio(Request $request): Response
    {
        $text = trim((string) $request->query('text', 'Chào mừng bạn đến với Cẩm nang Điểm đến Vĩnh Long Tour.'));
        $lang = strtolower(trim((string) $request->query('lang', 'vi')));
        if (! in_array($lang, ['vi', 'en'], true)) {
            $lang = 'vi';
        }

        // Làm sạch văn bản và tách thành các đoạn ngắn <= 170 ký tự để đọc mượt mà trọn vẹn câu
        $cleanText = preg_replace('/\s+/u', ' ', strip_tags($text)) ?: 'Điểm đến du lịch Vĩnh Long.';
        $words = explode(' ', $cleanText);
        $chunks = [];
        $current = '';

        foreach ($words as $word) {
            if (mb_strlen($current.' '.$word, 'UTF-8') > 170) {
                if ($current !== '') {
                    $chunks[] = trim($current);
                }
                $current = $word;
            } else {
                $current = $current === '' ? $word : $current.' '.$word;
            }
        }
        if ($current !== '') {
            $chunks[] = trim($current);
        }

        $chunks = array_slice($chunks, 0, 5);
        $audioBinary = '';

        foreach ($chunks as $chunk) {
            try {
                $res = Http::withoutVerifying()->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                    'Referer' => 'https://translate.google.com/',
                ])->timeout(8)->get('https://translate.google.com/translate_tts', [
                    'ie' => 'UTF-8',
                    'client' => 'tw-ob',
                    'tl' => $lang,
                    'q' => $chunk,
                ]);

                if ($res->successful() && strlen($res->body()) > 100) {
                    $audioBinary .= $res->body();
                }
            } catch (\Throwable $e) {
                // Bỏ qua nếu mạng gián đoạn
            }
        }

        if ($audioBinary === '') {
            return response('', 204);
        }

        return response($audioBinary, 200, [
            'Content-Type' => 'audio/mpeg',
            'Content-Length' => strlen($audioBinary),
            'Cache-Control' => 'public, max-age=86400',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * Lưu các tệp ảnh tải lên vào thư mục public/photos/{folder}.
     *
     * @return array<int, string>
     */
    private function uploadPhotos(Request $request, string $fieldName, string $folder): array
    {
        if (! $request->hasFile($fieldName)) {
            return [];
        }

        $targetDir = public_path('photos/'.$folder);
        File::ensureDirectoryExists($targetDir);

        $paths = [];
        $files = $request->file($fieldName);
        if (! is_array($files)) {
            $files = [$files];
        }

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = time().'_'.Str::random(6).'.'.$ext;
                $file->move($targetDir, $filename);
                $paths[] = '/photos/'.$folder.'/'.$filename;
            }
        }

        return $paths;
    }
}
