<?php

namespace App\Http\Controllers;

use App\Models\DiemDen;
use App\Models\KeHoachDaLuu;
use App\Models\TuaDuLich;
use App\Models\User;
use App\Services\SmartItineraryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

class KeHoachAiController extends Controller
{
    public function __construct(private readonly SmartItineraryService $itineraryService) {}

    /**
     * Hiển thị giao diện Lập lịch trình du lịch thông minh đa cụm (Desktop).
     */
    public function index(Request $request): View
    {
        return view('planner.index', $this->buildPlannerViewData($request));
    }

    /**
     * Hiển thị giao diện Lập lịch trình du lịch thông minh đa cụm (Mobile).
     */
    public function indexMobile(Request $request): View
    {
        return view('planner.mobile', $this->buildPlannerViewData($request));
    }

    /**
     * Hiển thị danh sách lịch trình thông minh đã lưu của người dùng hiện tại.
     */
    public function savedIndex(Request $request): View
    {
        $user = $this->resolveCurrentUser($request);
        $savedItineraries = $user
            ? KeHoachDaLuu::query()
                ->where('id_nguoi_dung', $user->id)
                ->latest('id')
                ->get()
            : collect();

        return view('planner.saved', [
            'savedItineraries' => $savedItineraries,
        ]);
    }

    /**
     * Lưu lịch trình thông minh (bao gồm các chỉnh sửa điểm dừng & ngân sách trên giao diện) vào CSDL.
     */
    public function storeSaved(Request $request): JsonResponse
    {
        $user = $this->resolveCurrentUser($request);
        if (! $user) {
            return response()->json([
                'message' => 'Vui lòng đăng nhập để lưu lịch trình.',
            ], 401);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'days' => ['required', 'integer', 'min:1', 'max:4'],
            'pax' => ['required', 'integer', 'min:1', 'max:50'],
            'budget' => ['required', 'string', 'max:50'],
            'vehicle' => ['required', 'string', 'max:30'],
            'style' => ['required', 'string', 'max:60'],
            'start_date' => ['nullable', 'date'],
            'prompt' => ['nullable', 'string', 'max:1000'],
            'total_distance_km' => ['required', 'numeric', 'min:0'],
            'per_pax_total' => ['required', 'integer', 'min:0'],
            'origin' => ['nullable', 'array'],
            'itinerary' => ['required', 'array'],
            'itinerary.days' => ['required', 'array', 'min:1'],
        ]);

        $saved = KeHoachDaLuu::query()->create([
            'id_nguoi_dung' => $user->id,
            'tieu_de' => trim($validated['title']),
            'so_ngay' => (int) $validated['days'],
            'so_nguoi' => (int) $validated['pax'],
            'ngan_sach' => $this->itineraryService->normalizeBudget($validated['budget']),
            'phuong_tien' => $this->itineraryService->normalizeVehicle($validated['vehicle']),
            'phong_cach' => $this->itineraryService->normalizeStyle($validated['style']),
            'ngay_bat_dau' => $validated['start_date'] ?? null,
            'prompt' => $validated['prompt'] ?? null,
            'diem_xuat_phat' => $validated['origin'] ?? [
                'name' => SmartItineraryService::ORIGIN_NAME,
                'lat' => SmartItineraryService::ORIGIN_LAT,
                'lng' => SmartItineraryService::ORIGIN_LNG,
            ],
            'du_lieu_lich_trinh' => $validated['itinerary'],
            'tong_quang_duong_km' => round((float) $validated['total_distance_km'], 1),
            'tong_chi_phi' => (int) $validated['per_pax_total'] * (int) $validated['pax'],
            'share_token' => Str::random(24),
        ]);

        return response()->json([
            'message' => 'Đã lưu lịch trình thông minh thành công!',
            'id' => $saved->id,
            'share_token' => $saved->share_token,
            'share_url' => route('planner', ['share' => $saved->share_token]),
            'open_url' => route('planner', ['saved' => $saved->id]),
            'saved_list_url' => route('planner.saved.index'),
        ], 201);
    }

    /**
     * Xóa một lịch trình đã lưu thuộc quyền sở hữu của người dùng hiện tại.
     */
    public function destroySaved(Request $request, KeHoachDaLuu $savedItinerary): RedirectResponse|JsonResponse
    {
        $user = $this->resolveCurrentUser($request);
        if (! $user || (int) $savedItinerary->id_nguoi_dung !== (int) $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn không có quyền xóa lịch trình này.'], 403);
            }

            return back()->with('error', 'Bạn không có quyền xóa lịch trình này.');
        }

        $savedItinerary->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Đã xóa lịch trình đã lưu.']);
        }

        return redirect()->route('planner.saved.index')->with('success', 'Đã xóa lịch trình khỏi danh sách.');
    }

    /**
     * Chuẩn hóa tham số đầu vào (ưu tiên ý định trích xuất từ prompt trước giá trị mặc định của form), tạo lịch trình đa cụm và lọc tour gợi ý.
     *
     * @return array{
     *     itinerary: array<string, mixed>,
     *     days: int,
     *     nights: int,
     *     pax: int,
     *     budget: string,
     *     startDate: string,
     *     endDate: string,
     *     vehicle: string,
     *     style: string,
     *     prompt: string,
     *     variant: int,
     *     recommendedTour: ?TuaDuLich,
     *     recommendedTours: Collection<int, TuaDuLich>,
     *     hasExactDurationMatch: bool,
     *     allDestinations: Collection<int, DiemDen>
     * }
     */
    private function buildPlannerViewData(Request $request): array
    {
        $currentUser = $this->resolveCurrentUser($request);
        $savedRecord = null;

        if ($request->filled('share')) {
            $savedRecord = KeHoachDaLuu::query()
                ->where('share_token', trim((string) $request->input('share')))
                ->first();
        } elseif ($request->filled('saved') && $currentUser) {
            $savedRecord = KeHoachDaLuu::query()
                ->where('id', (int) $request->input('saved'))
                ->where('id_nguoi_dung', $currentUser->id)
                ->first();
        }

        if ($savedRecord && is_array($savedRecord->du_lieu_lich_trinh)) {
            $itinerary = $savedRecord->du_lieu_lich_trinh;
            $itinerary['title'] = $savedRecord->tieu_de ?: ($itinerary['title'] ?? 'Lịch trình du lịch thông minh');
            $days = max(1, min(4, (int) ($savedRecord->so_ngay ?: 3)));
            $nights = max(0, $days - 1);
            $pax = max(1, min(50, (int) ($savedRecord->so_nguoi ?: 2)));
            $budget = (string) ($savedRecord->ngan_sach ?: 'Tiêu chuẩn');
            $vehicle = (string) ($savedRecord->phuong_tien ?: 'xe_may');
            $style = (string) ($savedRecord->phong_cach ?: 'miet_vuon_lang_gom');
            $prompt = (string) ($savedRecord->prompt ?? '');
            $variant = (int) ($itinerary['variant'] ?? 0);
            $startDate = (string) ($itinerary['start_date'] ?? ($savedRecord->ngay_bat_dau?->toDateString() ?? now()->addDays(3)->toDateString()));
            $endDate = (string) ($itinerary['end_date'] ?? Carbon::parse($startDate)->addDays($days - 1)->toDateString());
            $parsedPrompt = $this->itineraryService->parsePrompt($prompt);
        } else {
            $prompt = trim((string) $request->input('prompt', ''));
            $parsedPrompt = $this->itineraryService->parsePrompt($prompt);

            $reqDays = $request->filled('days') ? (int) $request->input('days') : null;
            $rawDays = ($parsedPrompt['days'] !== null && ($reqDays === null || $reqDays === 3))
                ? $parsedPrompt['days']
                : ($reqDays ?? 3);
            $days = max(1, min(4, $rawDays));
            $nights = max(0, $days - 1);

            $reqPax = $request->filled('pax') ? (int) $request->input('pax') : null;
            $rawPax = ($parsedPrompt['pax'] !== null && ($reqPax === null || $reqPax === 2))
                ? $parsedPrompt['pax']
                : ($reqPax ?? 2);
            $pax = max(1, min(50, $rawPax));

            $reqVehicle = $request->filled('vehicle')
                ? $this->itineraryService->normalizeVehicle((string) $request->input('vehicle'))
                : null;
            $vehicle = ($parsedPrompt['vehicle'] !== null && ($reqVehicle === null || $reqVehicle === 'xe_may'))
                ? $parsedPrompt['vehicle']
                : ($reqVehicle ?? 'xe_may');

            $reqStyle = $request->filled('style')
                ? $this->itineraryService->normalizeStyle((string) $request->input('style'))
                : null;
            $style = ($parsedPrompt['style'] !== null && ($reqStyle === null || $reqStyle === 'miet_vuon_lang_gom' || in_array('bien', $parsedPrompt['intent_tags'], true)))
                ? $parsedPrompt['style']
                : ($reqStyle ?? 'miet_vuon_lang_gom');

            $reqBudget = $request->filled('budget')
                ? $this->itineraryService->normalizeBudget((string) $request->input('budget'))
                : null;
            $budget = ($parsedPrompt['budget'] !== null && ($reqBudget === null || $reqBudget === 'Tiêu chuẩn'))
                ? $parsedPrompt['budget']
                : ($reqBudget ?? 'Tiêu chuẩn');

            $variant = max(0, (int) $request->input('variant', 0));

            $rawStartDate = $request->filled('start_date')
                ? (string) $request->input('start_date')
                : now()->addDays(3)->toDateString();

            $originLat = $request->filled('origin_lat') && is_numeric($request->input('origin_lat'))
                ? (float) $request->input('origin_lat')
                : null;
            $originLng = $request->filled('origin_lng') && is_numeric($request->input('origin_lng'))
                ? (float) $request->input('origin_lng')
                : null;
            $originName = $request->filled('origin_name')
                ? Str::limit(trim((string) $request->input('origin_name')), 120, '')
                : null;

            $itinerary = $this->itineraryService->generate(
                days: $days,
                pax: $pax,
                budget: $budget,
                startDate: $rawStartDate,
                vehicle: $vehicle,
                style: $style,
                prompt: $prompt,
                variant: $variant,
                originLat: $originLat,
                originLng: $originLng,
                originName: $originName
            );

            $startDate = (string) $itinerary['start_date'];
            $endDate = (string) $itinerary['end_date'];
            $style = (string) ($itinerary['style'] ?? $style);
        }

        $savedCount = $currentUser
            ? KeHoachDaLuu::query()->where('id_nguoi_dung', $currentUser->id)->count()
            : 0;

        $recommendedTours = $this->findRecommendedTours($days, $pax, $budget, $startDate);
        $recommendedTour = $recommendedTours->first();
        $hasExactDurationMatch = $recommendedTours->contains(
            fn (TuaDuLich $tour): bool => (int) $tour->so_ngay === $days
        );

        $allDestinations = $this->resolveAllDestinations($style, $parsedPrompt);

        return [
            'itinerary' => $itinerary,
            'days' => $days,
            'nights' => $nights,
            'pax' => $pax,
            'budget' => $budget,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'vehicle' => $vehicle,
            'style' => $style,
            'prompt' => $prompt,
            'variant' => $variant,
            'recommendedTour' => $recommendedTour,
            'recommendedTours' => $recommendedTours,
            'hasExactDurationMatch' => $hasExactDurationMatch,
            'allDestinations' => $allDestinations,
            'savedCount' => $savedCount,
            'loadedSavedId' => $savedRecord?->id,
            'loadedShareToken' => $savedRecord?->share_token,
        ];
    }

    /**
     * Lọc tối đa 3 tour trọn gói có ít nhất 1 lịch khởi hành công khai tương lai còn mở và đủ chỗ cho nhóm khách.
     *
     * @return Collection<int, TuaDuLich>
     */
    private function findRecommendedTours(int $days, int $pax, string $budget, string $startDate): Collection
    {
        try {
            $todayStr = now()->toDateString();
            $targetTimestamp = strtotime($startDate) ?: time();

            /** @var EloquentCollection<int, TuaDuLich> $tours */
            $tours = TuaDuLich::query()
                ->with([
                    'itineraries.activities.destination',
                    'departures' => function ($query) use ($todayStr, $pax): void {
                        $query->where(function ($sub): void {
                            $sub->whereNull('loai_lich')
                                ->orWhere('loai_lich', '!=', 'bao_tour');
                        })
                            ->where('trang_thai', 'available')
                            ->where('ngay_khoi_hanh', '>=', $todayStr)
                            ->where('so_cho_trong', '>=', $pax)
                            ->orderBy('ngay_khoi_hanh', 'asc')
                            ->orderBy('id', 'asc');
                    },
                ])
                ->get();

            $eligible = $tours->filter(function (TuaDuLich $tour) use ($todayStr, $pax): bool {
                $validDeps = $tour->departures->filter(function ($dep) use ($todayStr, $pax): bool {
                    $depDate = $dep->ngay_khoi_hanh
                        ? Carbon::parse($dep->ngay_khoi_hanh)->toDateString()
                        : null;

                    return ($dep->loai_lich ?? 'ghep_doan') !== 'bao_tour'
                        && ($dep->trang_thai ?? '') === 'available'
                        && $depDate !== null
                        && $depDate >= $todayStr
                        && (int) ($dep->so_cho_trong ?? 0) >= $pax;
                })->values();

                $tour->setRelation('departures', $validDeps);

                return $validDeps->isNotEmpty();
            })->values();

            $durationGap = fn (TuaDuLich $tour): int => abs((int) $tour->so_ngay - $days);
            $budgetMismatch = fn (TuaDuLich $tour): int => $this->itineraryService->normalizeBudget($tour->muc_ngan_sach) === $budget ? 0 : 1;
            $departureGap = function (TuaDuLich $tour) use ($targetTimestamp): int {
                $firstDep = $tour->departures->first();
                if (! $firstDep || ! $firstDep->ngay_khoi_hanh) {
                    return PHP_INT_MAX;
                }

                return abs(Carbon::parse($firstDep->ngay_khoi_hanh)->timestamp - $targetTimestamp);
            };

            return $eligible->sort(function (TuaDuLich $a, TuaDuLich $b) use ($durationGap, $budgetMismatch, $departureGap): int {
                return ($durationGap($a) <=> $durationGap($b))
                    ?: ($budgetMismatch($a) <=> $budgetMismatch($b))
                    ?: ($departureGap($a) <=> $departureGap($b))
                    ?: ((int) $a->id <=> (int) $b->id);
            })->take(3)->values();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Lấy toàn bộ điểm đến có tọa độ hợp lệ trong CSDL (bao gồm cả biển duyên hải, văn hóa Khmer, xứ Dừa và Vĩnh Long), sắp xếp theo mức độ liên quan và đánh giá.
     *
     * @param  array{
     *     intent_tags: array<int, string>,
     *     normalized_ascii: string
     * }  $parsedPrompt
     * @return Collection<int, DiemDen>
     */
    private function resolveAllDestinations(string $style, array $parsedPrompt): Collection
    {
        try {
            $allDestinations = DiemDen::query()
                ->with('category')
                ->whereNotNull('vi_do')
                ->whereNotNull('kinh_do')
                ->get();

            if ($allDestinations->isNotEmpty()) {
                $scoresById = [];
                foreach ($allDestinations as $dest) {
                    $scoresById[(int) $dest->id] = $this->itineraryService->scoreDestination([
                        'name_ascii' => Str::lower(Str::ascii((string) $dest->ten)),
                        'location_ascii' => Str::lower(Str::ascii((string) $dest->vi_tri)),
                        'desc_ascii' => Str::lower(Str::ascii((string) $dest->mo_ta_ngan)),
                        'category' => $dest->category ? (string) $dest->category->ten : '',
                        'rating' => (float) ($dest->danh_gia ?? 4.7),
                    ], $style, $parsedPrompt);
                }

                return $allDestinations->sort(function (DiemDen $a, DiemDen $b) use ($scoresById): int {
                    $scoreA = $scoresById[(int) $a->id] ?? 0.0;
                    $scoreB = $scoresById[(int) $b->id] ?? 0.0;

                    return ($scoreB <=> $scoreA)
                        ?: ((float) ($b->danh_gia ?? 0) <=> (float) ($a->danh_gia ?? 0))
                        ?: ((int) $a->id <=> (int) $b->id);
                })->values();
            }
        } catch (Throwable) {
            // Fall through to multi-region built-in catalog when DB is unavailable.
        }

        $fallbackCollection = collect();
        foreach (array_values($this->itineraryService->getBuiltinLandmarkCatalog()) as $idx => $item) {
            $model = new DiemDen([
                'ten' => $item['name'],
                'duong_dan' => $item['slug'],
                'mo_ta_ngan' => $item['short_desc'],
                'vi_tri' => $item['vi_tri'],
                'vi_do' => $item['vi_do'],
                'kinh_do' => $item['kinh_do'],
                'gia_ve' => $item['price'],
                'danh_gia' => $item['rating'],
                'hinh_anh' => [],
            ]);
            $model->id = $idx + 1;
            $fallbackCollection->push($model);
        }

        return $fallbackCollection;
    }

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
}
