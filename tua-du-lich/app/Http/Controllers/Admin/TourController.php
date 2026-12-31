<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiemDen;
use App\Models\HoatDongTua;
use App\Models\HuongDanVien;
use App\Models\LichTrinhTua;
use App\Models\TuaDuLich;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    /**
     * Danh sách các Tour du lịch thông minh & Bộ lọc quản trị.
     */
    public function index(Request $request): View
    {
        $query = TuaDuLich::with(['itineraries.activities.destination', 'departures'])
            ->withCount(['departures', 'reviews'])
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $keyword = trim((string) $request->query('search'));
            $query->where(function ($q) use ($keyword): void {
                $q->where('ten', 'like', "%{$keyword}%")
                    ->orWhere('tom_tat', 'like', "%{$keyword}%")
                    ->orWhere('muc_ngan_sach', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('budget') && $request->query('budget') !== 'all') {
            $query->where('muc_ngan_sach', $request->query('budget'));
        }

        $tours = $query->get();

        return view('admin.tours.index', compact('tours'));
    }

    /**
     * Trang chi tiết Quản trị Lịch trình (LichTrinhTua + HoatDongTua) và Lịch khởi hành của 1 Tour.
     */
    public function show(TuaDuLich $tour): View
    {
        $tour->load([
            'itineraries' => fn ($q) => $q->orderBy('ngay_thu'),
            'itineraries.activities' => fn ($q) => $q->orderBy('gio_bat_dau'),
            'itineraries.activities.destination',
            'departures' => fn ($q) => $q->orderBy('ngay_khoi_hanh', 'asc')->orderBy('id', 'asc'),
            'departures.guide',
            'departures.bookings',
            'reviews.user',
        ]);

        $destinations = DiemDen::orderBy('ten')->get();
        $guides = HuongDanVien::orderBy('ten')->get();

        return view('admin.tours.show', compact('tour', 'destinations', 'guides'));
    }

    /**
     * Tạo mới một Tour du lịch.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'muc_ngan_sach' => ['required', 'string', 'max:100'],
            'gia_co_ban' => ['required', 'integer', 'min:0'],
            'so_ngay' => ['required', 'integer', 'min:1', 'max:30'],
            'so_dem' => ['required', 'integer', 'min:0', 'max:30'],
            'hinh_anh_files' => ['nullable', 'array'],
            'hinh_anh_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh_url' => ['nullable', 'string', 'max:2000'],
            'tom_tat' => ['nullable', 'string', 'max:1000'],
            'mo_ta_chi_tiet' => ['nullable', 'string'],
        ], [
            'ten.required' => 'Vui lòng nhập tên tour du lịch.',
            'gia_co_ban.required' => 'Vui lòng nhập giá cơ bản của tour.',
            'hinh_anh_files.*.image' => 'Tệp tải lên phải là định dạng hình ảnh (JPG, PNG, WEBP).',
        ]);

        $slug = Str::slug($validated['ten']);
        if (TuaDuLich::where('duong_dan', $slug)->exists()) {
            $slug .= '-'.rand(100, 999);
        }

        $images = $this->uploadPhotos($request, 'hinh_anh_files', 'tours');

        if (! empty($validated['hinh_anh_url'])) {
            foreach (preg_split('/[\r\n,]+/', $validated['hinh_anh_url']) as $url) {
                $url = trim($url);
                if ($url !== '') {
                    $images[] = $url;
                }
            }
        }
        if (empty($images)) {
            $images[] = 'https://ik.imgkit.net/tvlk/blog/2025/05/cu-lao-an-binh-2-1024x682.jpg?tr=q-70,c-at_max,w-1000,h-600';
        }

        $tour = TuaDuLich::create([
            'ten' => $validated['ten'],
            'duong_dan' => $slug,
            'muc_ngan_sach' => $validated['muc_ngan_sach'],
            'gia_co_ban' => (int) $validated['gia_co_ban'],
            'so_ngay' => (int) $validated['so_ngay'],
            'so_dem' => (int) $validated['so_dem'],
            'hinh_anh' => $images,
            'tom_tat' => $validated['tom_tat'] ?: 'Hành trình khám phá sinh thái miệt vườn và văn hóa đặc sắc Vĩnh Long.',
            'mo_ta_chi_tiet' => $validated['mo_ta_chi_tiet'] ?: ($validated['tom_tat'] ?: ''),
        ]);

        return redirect()
            ->route('admin.tours.show', $tour)
            ->with('success', 'Đã tạo tour "'.$tour->ten.'" thành công! Hãy thiết lập lịch trình và lịch khởi hành bên dưới.');
    }

    /**
     * Cập nhật thông tin Tour du lịch.
     */
    public function update(Request $request, TuaDuLich $tour): RedirectResponse
    {
        $validated = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'muc_ngan_sach' => ['required', 'string', 'max:100'],
            'gia_co_ban' => ['required', 'integer', 'min:0'],
            'so_ngay' => ['required', 'integer', 'min:1', 'max:30'],
            'so_dem' => ['required', 'integer', 'min:0', 'max:30'],
            'hinh_anh_files' => ['nullable', 'array'],
            'hinh_anh_files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hinh_anh_url' => ['nullable', 'string', 'max:2000'],
            'tom_tat' => ['nullable', 'string', 'max:1000'],
            'mo_ta_chi_tiet' => ['nullable', 'string'],
        ]);

        $uploadedImages = $this->uploadPhotos($request, 'hinh_anh_files', 'tours');

        $urlImages = [];
        if (! empty($validated['hinh_anh_url'])) {
            foreach (preg_split('/[\r\n,]+/', $validated['hinh_anh_url']) as $url) {
                $url = trim($url);
                if ($url !== '') {
                    $urlImages[] = $url;
                }
            }
        }

        if (! empty($uploadedImages)) {
            $images = array_values(array_unique(array_merge($uploadedImages, $urlImages)));
        } elseif (! empty($urlImages)) {
            $images = $urlImages;
        } else {
            $images = is_array($tour->hinh_anh) ? $tour->hinh_anh : [];
        }

        $tour->update([
            'ten' => $validated['ten'],
            'muc_ngan_sach' => $validated['muc_ngan_sach'],
            'gia_co_ban' => (int) $validated['gia_co_ban'],
            'so_ngay' => (int) $validated['so_ngay'],
            'so_dem' => (int) $validated['so_dem'],
            'hinh_anh' => $images,
            'tom_tat' => $validated['tom_tat'] ?? $tour->tom_tat,
            'mo_ta_chi_tiet' => $validated['mo_ta_chi_tiet'] ?? $tour->mo_ta_chi_tiet,
        ]);

        return back()->with('success', 'Đã cập nhật thông tin tour "'.$tour->ten.'" thành công!');
    }

    /**
     * Xóa Tour du lịch.
     */
    public function destroy(TuaDuLich $tour): RedirectResponse
    {
        $name = $tour->ten;
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Đã xóa tour "'.$name.'" khỏi hệ thống.');
    }

    /**
     * Thêm một Ngày lịch trình mới cho Tour.
     */
    public function storeItinerary(Request $request, TuaDuLich $tour): RedirectResponse
    {
        $validated = $request->validate([
            'ngay_thu' => ['required', 'integer', 'min:1', 'max:30'],
            'tieu_de' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
        ]);

        LichTrinhTua::create([
            'id_tua' => $tour->id,
            'ngay_thu' => (int) $validated['ngay_thu'],
            'tieu_de' => $validated['tieu_de'],
            'mo_ta' => $validated['mo_ta'] ?? '',
        ]);

        return back()->with('success', 'Đã thêm Ngày '.$validated['ngay_thu'].': '.$validated['tieu_de']);
    }

    /**
     * Cập nhật Ngày lịch trình.
     */
    public function updateItinerary(Request $request, LichTrinhTua $itinerary): RedirectResponse
    {
        $validated = $request->validate([
            'ngay_thu' => ['required', 'integer', 'min:1', 'max:30'],
            'tieu_de' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
        ]);

        $itinerary->update($validated);

        return back()->with('success', 'Đã cập nhật Ngày '.$itinerary->ngay_thu.' thành công!');
    }

    /**
     * Xóa Ngày lịch trình.
     */
    public function destroyItinerary(LichTrinhTua $itinerary): RedirectResponse
    {
        $day = $itinerary->ngay_thu;
        $itinerary->activities()->delete();
        $itinerary->delete();

        return back()->with('success', 'Đã xóa lịch trình Ngày '.$day.'.');
    }

    /**
     * Thêm Hoạt động trong Ngày lịch trình.
     */
    public function storeActivity(Request $request, LichTrinhTua $itinerary): RedirectResponse
    {
        $validated = $request->validate([
            'id_diem_den' => ['nullable', 'integer', 'exists:diem_den,id'],
            'gio_bat_dau' => ['required', 'string'],
            'gio_ket_thuc' => ['required', 'string'],
            'thoi_gian_di_chuyen_phut' => ['nullable', 'integer', 'min:0'],
            'tieu_de' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
        ]);

        HoatDongTua::create([
            'id_lich_trinh' => $itinerary->id,
            'id_diem_den' => $validated['id_diem_den'] ?: null,
            'gio_bat_dau' => $validated['gio_bat_dau'],
            'gio_ket_thuc' => $validated['gio_ket_thuc'],
            'thoi_gian_di_chuyen_phut' => (int) ($validated['thoi_gian_di_chuyen_phut'] ?? 15),
            'tieu_de' => $validated['tieu_de'],
            'mo_ta' => $validated['mo_ta'] ?? '',
        ]);

        // Tự động sắp xếp lại điểm đến trong ngày theo tuyến đường gần nhất (giữ nguyên thời lượng đã chọn)
        $itinerary->tour?->optimizeSmartRoute(false);

        return back()->with('success', 'Đã thêm hoạt động "'.$validated['tieu_de'].'" vào Ngày '.$itinerary->ngay_thu.' và tự động sắp xếp theo tuyến đường ngắn nhất.');
    }

    /**
     * Cập nhật Hoạt động trong Ngày lịch trình (cho phép tùy chỉnh thời lượng ở lại, giờ giấc, điểm đến).
     */
    public function updateActivity(Request $request, HoatDongTua $activity): RedirectResponse
    {
        $validated = $request->validate([
            'id_diem_den' => ['nullable', 'integer', 'exists:diem_den,id'],
            'gio_bat_dau' => ['required', 'string'],
            'gio_ket_thuc' => ['required', 'string'],
            'thoi_gian_di_chuyen_phut' => ['nullable', 'integer', 'min:0'],
            'tieu_de' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
        ]);

        $activity->update([
            'id_diem_den' => $validated['id_diem_den'] ?: null,
            'gio_bat_dau' => $validated['gio_bat_dau'],
            'gio_ket_thuc' => $validated['gio_ket_thuc'],
            'thoi_gian_di_chuyen_phut' => (int) ($validated['thoi_gian_di_chuyen_phut'] ?? $activity->thoi_gian_di_chuyen_phut ?? 15),
            'tieu_de' => $validated['tieu_de'],
            'mo_ta' => $validated['mo_ta'] ?? '',
        ]);

        // Cập nhật lại giờ nối tiếp trong ngày nhưng giữ nguyên thời lượng tham quan mà người dùng vừa chọn
        $activity->itinerary?->tour?->optimizeSmartRoute(false);

        return back()->with('success', 'Đã cập nhật thời gian & thông tin cho hoạt động "'.$validated['tieu_de'].'".');
    }

    /**
     * Xóa Hoạt động trong Ngày lịch trình.
     */
    public function destroyActivity(HoatDongTua $activity): RedirectResponse
    {
        $title = $activity->tieu_de;
        $tour = $activity->itinerary?->tour;
        $activity->delete();

        $tour?->optimizeSmartRoute(false);

        return back()->with('success', 'Đã xóa hoạt động "'.$title.'" và cập nhật lại lộ trình di chuyển.');
    }

    /**
     * Tối ưu hóa toàn bộ lộ trình điểm đến trong Tour theo tuyến đường ngắn nhất (Nearest-Neighbor + 2-Opt).
     */
    public function optimizeRoute(TuaDuLich $tour): RedirectResponse
    {
        $tour->optimizeSmartRoute(true);

        return back()->with('success', 'Đã sắp xếp toàn bộ điểm đến của tour "'.$tour->ten.'" theo tuyến đường thông minh ngắn nhất!');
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
