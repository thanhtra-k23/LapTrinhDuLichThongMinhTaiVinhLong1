<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use App\Models\TuaDuLich;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Danh sách Đánh giá & Phản hồi của du khách.
     */
    public function index(Request $request): View
    {
        $query = DanhGia::with(['tour', 'user', 'booking'])->latest();

        if ($request->filled('tour_id') && $request->query('tour_id') !== 'all') {
            $query->where('id_tua', (int) $request->query('tour_id'));
        }

        if ($request->filled('rating') && $request->query('rating') !== 'all') {
            $star = (int) $request->query('rating');
            $query->whereBetween('diem_danh_gia', [$star - 0.4, $star + 0.5]);
        }

        $reviews = $query->get();
        $tours = TuaDuLich::orderBy('ten')->get();

        $allReviews = DanhGia::all();
        $avgRating = round((float) ($allReviews->avg('diem_danh_gia') ?: 5.0), 1);

        return view('admin.reviews.index', compact('reviews', 'tours', 'avgRating', 'allReviews'));
    }

    /**
     * Xóa đánh giá.
     */
    public function destroy(DanhGia $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá khỏi hệ thống.');
    }
}
