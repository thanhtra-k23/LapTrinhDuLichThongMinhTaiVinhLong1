<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DiemDen;
use App\Models\TuaDuLich;
use Illuminate\Http\Request;

class DiemDenController extends Controller
{
    /**
     * Get a list of all destinations
     */
    public function index()
    {
        $destinations = DiemDen::all();

        return response()->json([
            'success' => true,
            'data' => $destinations,
        ]);
    }

    /**
     * Get a specific destination by slug or ID
     */
    public function show($id)
    {
        $destination = DiemDen::where('duong_dan', $id)->orWhere('id', $id)->first();

        if (!$destination) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy điểm đến',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $destination,
        ]);
    }

    /**
     * Get a list of all tours
     */
    public function tours()
    {
        $tours = TuaDuLich::all();

        return response()->json([
            'success' => true,
            'data' => $tours,
        ]);
    }

    /**
     * Smart Planner Endpoint
     */
    public function generateTrip(Request $request)
    {
        $destinations = DiemDen::where('vi_tri', 'like', '%Vĩnh Long%')->inRandomOrder()->take(3)->get();

        return response()->json([
            'success' => true,
            'message' => 'Lịch trình thông minh được tạo thành công',
            'data' => [
                'title' => 'Chuyến đi Vĩnh Long ' . $request->input('duration', '2 ngày'),
                'budget_level' => $request->input('budget_level', 'Tiêu chuẩn'),
                'itinerary' => $destinations,
            ],
        ]);
    }
}
