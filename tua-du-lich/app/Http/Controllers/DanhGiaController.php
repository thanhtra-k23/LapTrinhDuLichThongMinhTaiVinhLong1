<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DonDatTua;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DanhGiaController extends Controller
{
    /**
     * Hiển thị giao diện viết đánh giá chuyến đi theo đúng tour hoặc đơn đặt vé.
     */
    public function create(Request $request): View
    {
        $user = $this->resolveCurrentUser($request);
        $userBookings = $this->loadUserBookings($user);
        $allTours = TuaDuLich::orderBy('ten')->get();

        [$booking, $selectedTour] = $this->resolveBookingAndTour($request, $userBookings, $allTours);

        $destinationNames = [];
        if ($selectedTour) {
            $selectedTour->loadMissing('itineraries.activities.destination');
            foreach ($selectedTour->itineraries as $itinerary) {
                foreach ($itinerary->activities as $act) {
                    if ($act->destination?->ten) {
                        $destinationNames[] = $act->destination->ten;
                    }
                }
            }
            $destinationNames = array_values(array_unique($destinationNames));
        }

        return view('reviews.create', compact(
            'booking',
            'userBookings',
            'user',
            'selectedTour',
            'allTours',
            'destinationNames'
        ));
    }

    /**
     * Hiển thị giao diện đánh giá trên Mobile.
     */
    public function createMobile(Request $request): View
    {
        $user = $this->resolveCurrentUser($request);
        $userBookings = $this->loadUserBookings($user);
        $allTours = TuaDuLich::orderBy('ten')->get();

        [$booking, $selectedTour] = $this->resolveBookingAndTour($request, $userBookings, $allTours);

        return view('reviews.create_mobile', compact('booking', 'selectedTour', 'allTours', 'user'));
    }

    /**
     * Lưu đánh giá chuyến đi mới vào cơ sở dữ liệu.
     */
    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer'],
            'id_tua' => ['required', 'integer', 'exists:tua_du_lich,id'],
            'diem_danh_gia' => ['required', 'numeric', 'min:1', 'max:5'],
            'binh_luan' => ['required', 'string', 'min:10', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:4096'],
        ], [
            'id_tua.required' => 'Vui lòng chọn tour cần đánh giá.',
            'id_tua.exists' => 'Tour được chọn không tồn tại.',
            'binh_luan.required' => 'Vui lòng chia sẻ cảm nhận của bạn về chuyến đi.',
            'binh_luan.min' => 'Nội dung đánh giá cần tối thiểu 10 ký tự.',
        ]);

        $user = $this->resolveCurrentUser($request);
        $tourId = (int) $validated['id_tua'];
        $booking = null;

        if (! empty($validated['booking_id'])) {
            $candidate = DonDatTua::with('departure')->find((int) $validated['booking_id']);
            if ($candidate && (int) $candidate->departure?->id_tua === $tourId) {
                $booking = $candidate;
            }
        }

        $uploadedPhotos = [];
        if ($request->hasFile('photos')) {
            $destDir = public_path('photos/reviews');
            if (! is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }

            foreach ($request->file('photos') as $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                    $fileName = 'review_'.time().'_'.substr(md5((string) uniqid('', true)), 0, 8).'.'.$ext;
                    $file->move($destDir, $fileName);
                    $uploadedPhotos[] = '/photos/reviews/'.$fileName;
                }
            }
        }

        $reviewerName = $user?->ten
            ?? $booking?->ten_khach_hang
            ?? 'Du khách Vĩnh Long';

        DanhGia::create([
            'id_nguoi_dung' => $user?->id,
            'id_don_dat' => $booking?->id,
            'id_tua' => $tourId,
            'diem_danh_gia' => (float) $validated['diem_danh_gia'],
            'binh_luan' => trim($validated['binh_luan']),
            'ten_nguoi_danh_gia' => $reviewerName,
            'anh_dai_dien' => $user?->anh_dai_dien ?? null,
            'hinh_anh' => $uploadedPhotos,
        ]);

        $tour = TuaDuLich::find($tourId);
        if ($tour) {
            return redirect()->route('tour', $tour->duong_dan)
                ->with('success', 'Cảm ơn bạn đã gửi đánh giá cho tour "'.$tour->ten.'"!');
        }

        return redirect()->route('home')
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá chuyến đi!');
    }

    /**
     * Lấy thông tin người dùng hiện tại từ Auth hoặc session.
     */
    private function resolveCurrentUser(Request $request): ?User
    {
        $user = $request->user() ?: auth()->user() ?: session('user');
        if (! $user && session('user_id')) {
            $user = User::find(session('user_id'));
        }
        if (! $user && session('user_name')) {
            $user = User::where('ten', session('user_name'))->first();
        }

        return $user instanceof User ? $user : null;
    }

    /**
     * Tải các đơn đặt tour hợp lệ của người dùng (bao gồm paid, deposited, confirmed).
     */
    private function loadUserBookings(?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        return DonDatTua::with(['departure.tour.itineraries.activities.destination'])
            ->where(function ($query) use ($user): void {
                $query->where('id_nguoi_dung', $user->id);
                if (! empty($user->email)) {
                    $query->orWhere('email_khach_hang', $user->email);
                }
            })
            ->whereIn('trang_thai', ['paid', 'deposited', 'confirmed'])
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Xác định chính xác đơn đặt vé và tour cần đánh giá theo booking_id hoặc tour_id.
     *
     * @return array{0: ?DonDatTua, 1: ?TuaDuLich}
     */
    private function resolveBookingAndTour(Request $request, Collection $userBookings, Collection $allTours): array
    {
        $booking = null;
        $selectedTour = null;

        if ($request->filled('booking_id')) {
            $requestedId = (int) $request->input('booking_id');
            $booking = $userBookings->firstWhere('id', $requestedId);
            $selectedTour = $booking?->departure?->tour;
        }

        if (! $selectedTour && $request->filled('tour_id')) {
            $requestedTourId = (int) $request->input('tour_id');
            $selectedTour = $allTours->firstWhere('id', $requestedTourId)
                ?? TuaDuLich::find($requestedTourId);

            if ($selectedTour) {
                $booking = $userBookings->first(
                    fn (DonDatTua $b): bool => (int) ($b->departure?->id_tua) === (int) $selectedTour->id
                );
            }
        }

        if (! $selectedTour) {
            $booking = $booking ?? $userBookings->first();
            $selectedTour = $booking?->departure?->tour ?? $allTours->first();
        }

        return [$booking, $selectedTour];
    }
}
