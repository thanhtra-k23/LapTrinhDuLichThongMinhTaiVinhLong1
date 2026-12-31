<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonDatTua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Danh sách Đơn đặt Tour & Vé điện tử QR Pass.
     */
    public function index(Request $request): View
    {
        $query = DonDatTua::with(['departure.tour', 'departure.guide', 'user', 'review'])
            ->latest();

        if ($request->filled('search')) {
            $keyword = trim((string) $request->query('search'));
            $cleanId = (int) preg_replace('/[^0-9]/', '', $keyword);
            $query->where(function ($q) use ($keyword, $cleanId): void {
                $q->where('ten_khach_hang', 'like', "%{$keyword}%")
                    ->orWhere('email_khach_hang', 'like', "%{$keyword}%")
                    ->orWhere('sdt_khach_hang', 'like', "%{$keyword}%");
                if ($cleanId > 0) {
                    $q->orWhere('id', $cleanId);
                }
            });
        }

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('trang_thai', $request->query('status'));
        }

        if ($request->filled('payment_type') && $request->query('payment_type') !== 'all') {
            $query->where('loai_thanh_toan', $request->query('payment_type'));
        }

        $bookings = $query->get();

        $allBookings = DonDatTua::all();
        $summary = [
            'total' => $allBookings->count(),
            'paid' => $allBookings->where('trang_thai', 'paid')->count(),
            'deposited' => $allBookings->where('trang_thai', 'deposited')->count(),
            'pending_payment' => $allBookings->where('trang_thai', 'pending_payment')->count(),
            'cancelled' => $allBookings->where('trang_thai', 'cancelled')->count(),
            'collected_amount' => $allBookings->sum(function (DonDatTua $b): int {
                if ($b->trang_thai === 'paid') {
                    return (int) $b->tong_tien;
                }
                if ($b->trang_thai === 'deposited') {
                    return (int) ($b->so_tien_coc > 0 ? $b->so_tien_coc : round($b->tong_tien * 0.2));
                }

                return 0;
            }),
        ];

        return view('admin.bookings.index', compact('bookings', 'summary'));
    }

    /**
     * Cập nhật trạng thái thanh toán & đơn đặt tour.
     */
    public function updateStatus(Request $request, DonDatTua $booking): RedirectResponse
    {
        $validated = $request->validate([
            'trang_thai' => ['required', 'string', 'in:paid,deposited,pending_payment,cancelled'],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
        ]);

        $newStatus = $validated['trang_thai'];
        $oldStatus = $booking->trang_thai;

        $updateData = [
            'trang_thai' => $newStatus,
        ];

        if ($request->has('ghi_chu')) {
            $updateData['ghi_chu'] = $validated['ghi_chu'];
        }

        if ($newStatus === 'paid') {
            $updateData['so_tien_coc'] = $booking->tong_tien;
            $updateData['so_tien_con_lai'] = 0;
            $updateData['loai_thanh_toan'] = 'thanh_toan_100';
        } elseif ($newStatus === 'deposited') {
            $deposit = $booking->so_tien_coc > 0 ? $booking->so_tien_coc : (int) round($booking->tong_tien * 0.2);
            $updateData['so_tien_coc'] = $deposit;
            $updateData['so_tien_con_lai'] = max(0, $booking->tong_tien - $deposit);
            $updateData['loai_thanh_toan'] = 'dat_coc_20';
        }

        // Hoàn lại chỗ trống nếu đơn chuyển sang trạng thái đã hủy
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            $booking->releaseSeatsOnDeparture();
        }

        $booking->update($updateData);

        $statusLabels = [
            'paid' => 'Đã thanh toán 100%',
            'deposited' => 'Đã đặt cọc 20%',
            'pending_payment' => 'Chờ thanh toán',
            'cancelled' => 'Đã hủy đơn',
        ];

        return back()->with('success', 'Đã cập nhật đơn đặt #'.$booking->id.' sang trạng thái: '.($statusLabels[$newStatus] ?? $newStatus));
    }

    /**
     * Xóa đơn đặt tour.
     */
    public function destroy(DonDatTua $booking): RedirectResponse
    {
        $id = $booking->id;
        $booking->delete();

        return back()->with('success', 'Đã xóa đơn đặt tour #'.$id.' khỏi hệ thống.');
    }
}
