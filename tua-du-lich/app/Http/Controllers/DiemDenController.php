<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\DiemDen;
use App\Models\TuaDuLich;
use Illuminate\Http\Request;

class DiemDenController extends Controller
{
    public function index(Request $request)
    {
        $query = DiemDen::with('category');

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($keyword) {
                $sub->where('ten', 'like', "%{$keyword}%")
                    ->orWhere('vi_tri', 'like', "%{$keyword}%")
                    ->orWhere('mo_ta_ngan', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('id_danh_muc', (int) $request->input('category_id'));
        }

        if ($request->input('price_type') === 'free') {
            $query->where('gia_ve', 0);
        } elseif ($request->input('price_type') === 'paid') {
            $query->where('gia_ve', '>', 0);
        }

        $sort = $request->input('sort');
        if ($sort === 'price_asc') {
            $query->orderBy('gia_ve', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('gia_ve', 'desc');
        } else {
            $query->orderByDesc('danh_gia');
        }

        $destinations = $query->paginate(12)->withQueryString();
        $categories = DanhMuc::all();

        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function indexMobile(Request $request)
    {
        $destinations = DiemDen::with('category')->paginate(12)->withQueryString();

        return view('destinations.mobile', compact('destinations'));
    }

    /**
     * Hàm xử lý chức năng show 
     */
    public function show($slug)
    {
        $destination = DiemDen::where('duong_dan', $slug)->firstOrFail();

        $relatedTours = TuaDuLich::with(['itineraries.activities.destination', 'departures'])
            ->whereHas('itineraries.activities', function ($q) use ($destination) {
                $q->where('id_diem_den', $destination->id);
            })->get();

        return view('destinations.show', compact('destination', 'relatedTours'));
    }

    /**
     * Tìm kiếm dữ liệu theo điều kiện
     */
    public function find(Request $request)
    {
        return $this->index($request);
    }
}
