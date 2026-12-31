<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HuongDanVien;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartureController extends Controller
{
    /**
     * Danh sách Lịch khởi hành & Quản lý chỗ trống.
     */
    public function index(Request $request): View
    {
        $query = LichKhoiHanh::with(['tour', 'guide'])
            ->withCount('bookings')
            ->orderBy('ngay_khoi_hanh', 'asc');

        if ($request->filled('tour_id') && $request->query('tour_id') !== 'all') {
            $query->where('id_tua', (int) $request->query('tour_id'));
        }

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('trang_thai', $request->query('status'));
        }

        $departures = $query->get();
        $tours = TuaDuLich::with('itineraries')->orderBy('ten')->get();
        $guides = HuongDanVien::orderBy('ten')->get();

        return view('admin.departures.index', compact('departures', 'tours', 'guides'));
    }

    /**
     * Tạo mới một Lịch khởi hành.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_tua' => ['required', 'integer', 'exists:tua_du_lich,id'],
            'id_huong_dan_vien' => ['nullable', 'integer', 'exists:huong_dan_vien,id'],
            'ngay_khoi_hanh' => ['required', 'date'],
            'ngay_ket_thuc' => ['nullable', 'date'],
            'tong_so_cho' => ['required', 'integer', 'min:1', 'max:500'],
            'so_cho_trong' => ['nullable', 'integer', 'min:0', 'max:500'],
            'trang_thai' => ['required', 'string', 'in:available,full,completed,cancelled'],
        ]);

        $tour = TuaDuLich::with('itineraries.activities.destination')->findOrFail((int) $validated['id_tua']);
        $seatCount = (int) $validated['tong_so_cho'];
        $availableSeats = isset($validated['so_cho_trong']) ? (int) $validated['so_cho_trong'] : $seatCount;

        LichKhoiHanh::create($this->buildDeparturePayload($tour, $validated, $availableSeats));

        return back()->with('success', 'Đã thêm lịch khởi hành mới ngày '.$validated['ngay_khoi_hanh'].' thành công!');
    }

    /**
     * Cập nhật Lịch khởi hành.
     */
    public function update(Request $request, LichKhoiHanh $departure): RedirectResponse
    {
        $validated = $request->validate([
            'id_tua' => ['required', 'integer', 'exists:tua_du_lich,id'],
            'id_huong_dan_vien' => ['nullable', 'integer', 'exists:huong_dan_vien,id'],
            'ngay_khoi_hanh' => ['required', 'date'],
            'ngay_ket_thuc' => ['nullable', 'date'],
            'tong_so_cho' => ['required', 'integer', 'min:1', 'max:500'],
            'so_cho_trong' => ['required', 'integer', 'min:0', 'max:500'],
            'trang_thai' => ['required', 'string', 'in:available,full,completed,cancelled'],
        ]);

        $tour = TuaDuLich::with('itineraries.activities.destination')->findOrFail((int) $validated['id_tua']);

        $departure->update($this->buildDeparturePayload($tour, $validated, (int) $validated['so_cho_trong']));

        return back()->with('success', 'Đã cập nhật lịch khởi hành #'.$departure->id.' thành công!');
    }

    /**
     * Chuẩn hóa dữ liệu lịch khởi hành với giá vé và ngày kết thúc tự động tính theo Tour.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildDeparturePayload(TuaDuLich $tour, array $validated, int $availableSeats): array
    {
        $seatCount = (int) $validated['tong_so_cho'];

        return [
            'id_tua' => $tour->id,
            'id_huong_dan_vien' => ! empty($validated['id_huong_dan_vien']) ? (int) $validated['id_huong_dan_vien'] : null,
            'ngay_khoi_hanh' => $validated['ngay_khoi_hanh'],
            'ngay_ket_thuc' => $tour->tinhNgayKetThuc((string) $validated['ngay_khoi_hanh']),
            'gia' => $tour->giaChoSoCho($seatCount),
            'tong_so_cho' => $seatCount,
            'so_cho_trong' => $availableSeats,
            'trang_thai' => $validated['trang_thai'],
        ];
    }

    /**
     * Xóa Lịch khởi hành.
     */
    public function destroy(LichKhoiHanh $departure): RedirectResponse
    {
        if ($departure->bookings()->exists()) {
            return back()->with('error', 'Không thể xóa lịch khởi hành này vì đã có khách đặt tour.');
        }

        $departure->delete();

        return back()->with('success', 'Đã xóa lịch khởi hành thành công.');
    }
}
