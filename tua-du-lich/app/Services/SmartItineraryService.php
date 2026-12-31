<?php

namespace App\Services;

use App\Models\DiemDen;
use App\Models\TuaDuLich;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Throwable;

class SmartItineraryService
{
    public const ORIGIN_NAME = 'Trường Đại học Trà Vinh (TVU)';

    public const ORIGIN_LAT = 9.9234;

    public const ORIGIN_LNG = 106.3465;

    /**
     * Phân tích câu mô tả mong muốn tự nhiên bằng tiếng Việt để trích xuất tham số, chủ đề (biển, miệt vườn, tâm linh...) và từ khóa.
     *
     * @return array{
     *     days: ?int,
     *     pax: ?int,
     *     vehicle: ?string,
     *     style: ?string,
     *     budget: ?string,
     *     intent_tags: array<int, string>,
     *     focus_clusters: array<int, string>,
     *     normalized_ascii: string,
     *     prefers_relaxed: bool
     * }
     */
    public function parsePrompt(string $prompt): array
    {
        $clean = trim($prompt);
        if ($clean === '') {
            return [
                'days' => null,
                'pax' => null,
                'vehicle' => null,
                'style' => null,
                'budget' => null,
                'intent_tags' => [],
                'focus_clusters' => [],
                'normalized_ascii' => '',
                'prefers_relaxed' => false,
            ];
        }

        $lower = mb_strtolower($clean, 'UTF-8');
        $ascii = Str::lower(Str::ascii($clean));

        $days = null;
        if (preg_match('/\b(4\s*ngay|4n3d|bon\s*ngay)\b/u', $ascii) === 1) {
            $days = 4;
        } elseif (preg_match('/\b(3\s*ngay|3n2d|ba\s*ngay)\b/u', $ascii) === 1) {
            $days = 3;
        } elseif (preg_match('/\b(2\s*ngay|2n1d|hai\s*ngay)\b/u', $ascii) === 1) {
            $days = 2;
        } elseif (preg_match('/\b(1\s*ngay|trong\s*ngay|mot\s*ngay|di\s*ve\s*trong\s*ngay)\b/u', $ascii) === 1) {
            $days = 1;
        } elseif (preg_match('/\b(\d+)\s*ngay\b/u', $ascii, $dayMatch) === 1) {
            $days = max(1, min(4, (int) $dayMatch[1]));
        }

        $pax = null;
        if (preg_match('/\b(\d+)\s*(nguoi|khach|thanh\s*vien|pax)\b/u', $ascii, $paxMatch) === 1) {
            $pax = max(1, min(50, (int) $paxMatch[1]));
        } elseif (str_contains($ascii, 'cap doi') || str_contains($ascii, 'hai vo chong')) {
            $pax = 2;
        } elseif (str_contains($ascii, 'mot minh') || str_contains($ascii, 'di solo') || str_contains($ascii, 'doc hanh')) {
            $pax = 1;
        }

        $vehicle = null;
        if (preg_match('/\b(o\s*to|oto|xe\s*hoi|xe\s*rieng|4\s*cho|7\s*cho)\b/u', $ascii) === 1) {
            $vehicle = 'o_to';
        } elseif (preg_match('/\b(xe\s*may|phuot|xe\s*so|tay\s*ga|con\s*tay)\b/u', $ascii) === 1) {
            $vehicle = 'xe_may';
        }

        $budget = null;
        if (preg_match('/\b(tiet\s*kiem|binh\s*dan|gia\s*re|sinh\s*vien)\b/u', $ascii) === 1) {
            $budget = 'Tiết kiệm';
        } elseif (preg_match('/\b(thoai\s*mai|cao\s*cap|sang\s*trong|du\s*da)\b/u', $ascii) === 1) {
            $budget = 'Thoải mái';
        } elseif (preg_match('/\b(tieu\s*chuan|vua\s*phai)\b/u', $ascii) === 1) {
            $budget = 'Tiêu chuẩn';
        }

        $tagPositions = [];

        $accentedBeachPos = mb_strpos($lower, 'biển');
        $asciiBeachPos = $this->earliestKeywordPosition($ascii, [
            'di bien',
            'tam bien',
            'bai bien',
            'ven bien',
            'gio bien',
            'ngam bien',
            'ra bien',
            'bien ba dong',
            'bien con bung',
            'ba dong',
            'con bung',
            'dien gio',
            'quat gio',
            'hai san',
            'duyen hai',
            'thanh phu',
            'dong hai',
            'con tau',
        ]);
        $beachPos = $this->minNullableInt($accentedBeachPos !== false ? $accentedBeachPos : null, $asciiBeachPos);
        if ($beachPos !== null) {
            $tagPositions['bien'] = $beachPos;
        }

        $khmerPos = $this->earliestKeywordPosition($ascii, [
            'khmer',
            'ao ba om',
            'chua hang',
            'chua ang',
            'tra vinh',
            'chua co',
            'nodol',
            'long tri',
            'con chim',
            'tra cu',
        ]);
        if ($khmerPos !== null) {
            $tagPositions['khmer'] = $khmerPos;
        }

        $benTrePos = $this->earliestKeywordPosition($ascii, [
            'ben tre',
            'xu dua',
            'keo dua',
            'con phung',
            'con quy',
            'con oc',
            'lan vuong',
            'lang be',
            'ha thao',
            'cai mon',
            'cho lach',
            'phu da',
            'vam ho',
            'san chim',
            'my long',
            'banh trang',
            'mo cay',
            'nguyen dinh chieu',
            'nguyen thi dinh',
            'vien minh',
        ]);
        if ($benTrePos !== null) {
            $tagPositions['ben_tre'] = $benTrePos;
        }

        $accentedPotteryPos = mb_strpos($lower, 'gốm');
        $asciiPotteryPos = $this->earliestKeywordPosition($ascii, [
            'lang gom',
            'lo gach',
            'mang thit',
            'gom do',
            'tu buoi',
            'nha gom',
            'van thanh',
        ]);
        $potteryPos = $this->minNullableInt($accentedPotteryPos !== false ? $accentedPotteryPos : null, $asciiPotteryPos);
        if ($potteryPos !== null) {
            $tagPositions['lang_gom'] = $potteryPos;
        }

        $orchardPos = $this->earliestKeywordPosition($ascii, [
            'cu lao an binh',
            'an binh',
            'vinh sang',
            'miet vuon',
            'trai cay',
            'vuon cay',
            'sau giao',
            'sau rieng',
            'ri6',
            'cai cuong',
            'da dieu',
            'binh hoa phuoc',
        ]);
        if ($orchardPos !== null) {
            $tagPositions['miet_vuon'] = $orchardPos;
        }

        $floatingMarketPos = $this->earliestKeywordPosition($ascii, [
            'cho noi',
            'tra on',
            'phuoc hau',
            'vuon kinh da',
            'tan quy',
            'cau ke',
        ]);
        if ($floatingMarketPos !== null) {
            $tagPositions['cho_noi'] = $floatingMarketPos;
        }

        $accentedTemplePos = mb_strpos($lower, 'chùa');
        $asciiSpiritualPos = $this->earliestKeywordPosition($ascii, [
            'di chua',
            'vieng chua',
            'ngoi chua',
            'tam linh',
            'thien vien',
            'truc lam',
            'co tu',
            'phat ngoc',
            'xa loi',
            'tien chau',
            'bao tang',
            'di tich',
            'pham hung',
        ]);
        $spiritualPos = $this->minNullableInt($accentedTemplePos !== false ? $accentedTemplePos : null, $asciiSpiritualPos);
        if ($spiritualPos !== null) {
            $tagPositions['tam_linh'] = $spiritualPos;
        }

        $relaxedPos = $this->earliestKeywordPosition($ascii, [
            'thu gian',
            'nhe nhang',
            'lich thoang',
            'khong chay day',
            'thong tha',
            'nghi duong',
        ]);
        if ($relaxedPos !== null) {
            $tagPositions['thu_gian'] = $relaxedPos;
        }

        $diversePos = $this->earliestKeywordPosition($ascii, [
            'da dang',
            'nhieu vung',
            'toan vung',
            'lien tinh',
            'nhieu diem',
            'kham pha het',
        ]);
        if ($diversePos !== null) {
            $tagPositions['da_dang'] = $diversePos;
        }

        asort($tagPositions);
        $intentTags = array_keys($tagPositions);

        $style = null;
        if (isset($tagPositions['bien'])) {
            $style = 'bien_duyen_hai';
        } elseif (isset($tagPositions['da_dang'])) {
            $style = 'kham_pha_da_dang';
        } else {
            $styleCandidates = [];
            $mietVuonCandidate = $this->minNullableInt(
                $tagPositions['miet_vuon'] ?? null,
                $this->minNullableInt($tagPositions['lang_gom'] ?? null, $this->minNullableInt($tagPositions['cho_noi'] ?? null, $tagPositions['ben_tre'] ?? null))
            );
            if ($mietVuonCandidate !== null) {
                $styleCandidates['miet_vuon_lang_gom'] = $mietVuonCandidate;
            }

            $vanHoaCandidate = $this->minNullableInt($tagPositions['tam_linh'] ?? null, $tagPositions['khmer'] ?? null);
            if ($vanHoaCandidate !== null) {
                $styleCandidates['van_hoa_tam_linh'] = $vanHoaCandidate;
            }

            if (isset($tagPositions['thu_gian'])) {
                $styleCandidates['thu_gian'] = $tagPositions['thu_gian'];
            }

            asort($styleCandidates);
            if ($styleCandidates !== []) {
                $style = (string) array_key_first($styleCandidates);
            }
        }

        $clusterKeywordMap = [
            'bien_duyen_hai_ba_dong' => ['ba dong', 'dien gio', 'quat gio', 'dong hai', 'duyen hai', 'truc lam', 'di bien', 'tam bien', 'bai bien', 'hai san'],
            'bien_thanh_phu_ba_tri' => ['con bung', 'thanh phu', 'vam ho', 'san chim', 'ba tri', 'nguyen dinh chieu'],
            'van_hoa_khmer_tra_vinh' => ['ao ba om', 'chua ang', 'chua hang', 'khmer', 'chua co', 'nodol', 'long tri', 'con chim', 'tra vinh'],
            'cu_lao_an_binh' => ['cu lao an binh', 'an binh', 'vinh sang', 'sau giao', 'cai cuong', 'tien chau', 'ri6', 'da dieu'],
            'lang_gom_mang_thit' => ['mang thit', 'lo gach', 'lang gom', 'gom do', 'tu buoi', 'nha gom', 'van thanh'],
            'trung_tam_vinh_long' => ['phat ngoc', 'xa loi', 'bao tang vinh long', 'cho vinh long', 'cau my thuan', 'pham hung', 'truong huy'],
            'tra_on_cau_ke' => ['tra on', 'cho noi', 'phuoc hau', 'vuon kinh da', 'tan quy', 'cau ke'],
            'miet_vuon_cho_lach' => ['cai mon', 'cho lach', 'phu da'],
            'xu_dua_ben_tre' => ['ben tre', 'xu dua', 'keo dua', 'con phung', 'con quy', 'con oc', 'lan vuong', 'lang be', 'ha thao', 'my long', 'mo cay', 'vien minh'],
        ];

        $clusterPositions = [];
        foreach ($clusterKeywordMap as $clusterKey => $keywords) {
            $pos = $this->earliestKeywordPosition($ascii, $keywords);
            if ($clusterKey === 'bien_duyen_hai_ba_dong' && $accentedBeachPos !== false) {
                $pos = $this->minNullableInt($pos, $accentedBeachPos);
            }
            if ($pos !== null) {
                $clusterPositions[$clusterKey] = $pos;
            }
        }
        asort($clusterPositions);

        $prefersRelaxed = isset($tagPositions['thu_gian'])
            || str_contains($lower, 'thoáng')
            || str_contains($lower, 'thư giãn')
            || str_contains($lower, 'nhẹ nhàng');

        return [
            'days' => $days,
            'pax' => $pax,
            'vehicle' => $vehicle,
            'style' => $style,
            'budget' => $budget,
            'intent_tags' => $intentTags,
            'focus_clusters' => array_keys($clusterPositions),
            'normalized_ascii' => $ascii,
            'prefers_relaxed' => $prefersRelaxed,
        ];
    }

    /**
     * Chuẩn hóa mức ngân sách về 1 trong 3 hạng chuẩn: Tiết kiệm, Tiêu chuẩn, Thoải mái.
     */
    public function normalizeBudget(?string $budget): string
    {
        return match (trim((string) $budget)) {
            'Tiết kiệm' => 'Tiết kiệm',
            'Thoải mái', 'Cao cấp' => 'Thoải mái',
            default => 'Tiêu chuẩn',
        };
    }

    /**
     * Chuẩn hóa phương tiện di chuyển.
     */
    public function normalizeVehicle(?string $vehicle): string
    {
        $clean = Str::lower(Str::ascii(trim((string) $vehicle)));

        if (in_array($clean, ['o_to', 'oto', 'o to', 'xe hoi', 'xe_hoi'], true)) {
            return 'o_to';
        }

        return 'xe_may';
    }

    /**
     * Chuẩn hóa phong cách lịch trình (hỗ trợ đầy đủ 5 phong cách chủ đề).
     */
    public function normalizeStyle(?string $style): string
    {
        return match (trim((string) $style)) {
            'bien_duyen_hai' => 'bien_duyen_hai',
            'van_hoa_tam_linh' => 'van_hoa_tam_linh',
            'kham_pha_da_dang' => 'kham_pha_da_dang',
            'thu_gian' => 'thu_gian',
            default => 'miet_vuon_lang_gom',
        };
    }

    /**
     * Tạo lịch trình du lịch thông minh đa cụm từ toàn bộ điểm đến trong CSDL, hỗ trợ xoay vòng gợi ý theo `$variant`.
     *
     * @param  int|array{
     *     days?: int,
     *     pax?: int,
     *     budget?: string,
     *     start_date?: string,
     *     startDate?: string,
     *     vehicle?: string,
     *     style?: string,
     *     prompt?: string,
     *     variant?: int
     * }  $days
     * @return array{
     *     title: string,
     *     intro_greeting: string,
     *     intro_vehicle: string,
     *     intro_strategy: string,
     *     total_duration: string,
     *     total_nodes: int,
     *     total_distance_km: float,
     *     origin: array{name: string, lat: float, lng: float},
     *     days: array<int, array<string, mixed>>,
     *     budget_estimate: array{
     *         note: string,
     *         per_pax_total: int,
     *         group_total: int,
     *         pax: int,
     *         items: array<int, array{key: string, label: string, amount: int}>
     *     },
     *     total_price_per_pax: int,
     *     grand_total: int,
     *     budget_tier: string,
     *     vehicle: string,
     *     style: string,
     *     variant: int,
     *     start_date: string,
     *     end_date: string,
     *     prompt: string
     * }
     */
    public function generate(
        int|array $days = 3,
        int $pax = 2,
        string $budget = 'Tiêu chuẩn',
        ?string $startDate = null,
        string $vehicle = 'xe_may',
        string $style = 'miet_vuon_lang_gom',
        string $prompt = '',
        int $variant = 0,
        ?float $originLat = null,
        ?float $originLng = null,
        ?string $originName = null
    ): array {
        if (is_array($days)) {
            $options = $days;
            $prompt = trim((string) ($options['prompt'] ?? ''));
            $parsed = $this->parsePrompt($prompt);

            $optDays = array_key_exists('days', $options) && $options['days'] !== null ? (int) $options['days'] : null;
            $resolvedDays = ($parsed['days'] !== null && ($optDays === null || $optDays === 3))
                ? $parsed['days']
                : ($optDays ?? 3);

            $optPax = array_key_exists('pax', $options) && $options['pax'] !== null ? (int) $options['pax'] : null;
            $resolvedPax = ($parsed['pax'] !== null && ($optPax === null || $optPax === 2))
                ? $parsed['pax']
                : ($optPax ?? 2);

            $optBudget = array_key_exists('budget', $options) && $options['budget'] !== null
                ? $this->normalizeBudget((string) $options['budget'])
                : null;
            $resolvedBudget = ($parsed['budget'] !== null && ($optBudget === null || $optBudget === 'Tiêu chuẩn'))
                ? $parsed['budget']
                : ($optBudget ?? 'Tiêu chuẩn');

            $optVehicle = array_key_exists('vehicle', $options) && $options['vehicle'] !== null
                ? $this->normalizeVehicle((string) $options['vehicle'])
                : null;
            $resolvedVehicle = ($parsed['vehicle'] !== null && ($optVehicle === null || $optVehicle === 'xe_may'))
                ? $parsed['vehicle']
                : ($optVehicle ?? 'xe_may');

            $optStyle = array_key_exists('style', $options) && $options['style'] !== null
                ? $this->normalizeStyle((string) $options['style'])
                : null;
            $resolvedStyle = ($parsed['style'] !== null && ($optStyle === null || $optStyle === 'miet_vuon_lang_gom'))
                ? $parsed['style']
                : ($optStyle ?? 'miet_vuon_lang_gom');

            $startDate = (string) ($options['start_date'] ?? $options['startDate'] ?? now()->addDays(3)->toDateString());
            $variant = max(0, (int) ($options['variant'] ?? 0));

            $originLat = isset($options['origin_lat']) && is_numeric($options['origin_lat']) ? (float) $options['origin_lat'] : $originLat;
            $originLng = isset($options['origin_lng']) && is_numeric($options['origin_lng']) ? (float) $options['origin_lng'] : $originLng;
            $originName = isset($options['origin_name']) ? trim((string) $options['origin_name']) : $originName;

            $days = $resolvedDays;
            $pax = $resolvedPax;
            $budget = $resolvedBudget;
            $vehicle = $resolvedVehicle;
            $style = $resolvedStyle;
        } else {
            $prompt = trim($prompt);
            $parsed = $this->parsePrompt($prompt);
            $variant = max(0, $variant);
        }

        $hasCustomOrigin = $originLat !== null
            && $originLng !== null
            && is_finite($originLat)
            && is_finite($originLng)
            && $originLat >= -90.0 && $originLat <= 90.0
            && $originLng >= -180.0 && $originLng <= 180.0
            && !($originLat === 0.0 && $originLng === 0.0);

        $resolvedOriginLat = $hasCustomOrigin ? round($originLat, 8) : self::ORIGIN_LAT;
        $resolvedOriginLng = $hasCustomOrigin ? round($originLng, 8) : self::ORIGIN_LNG;
        $resolvedOriginName = $hasCustomOrigin
            ? (trim((string) $originName) !== '' ? trim((string) $originName) : 'Vị trí hiện tại của bạn')
            : self::ORIGIN_NAME;

        $days = max(1, min(4, $days));
        $nights = max(0, $days - 1);
        $pax = max(1, min(50, $pax));
        $budget = $this->normalizeBudget($budget);
        $vehicle = $this->normalizeVehicle($vehicle);
        $style = $this->normalizeStyle($style);

        if (in_array('bien', $parsed['intent_tags'], true)) {
            $style = 'bien_duyen_hai';
        } elseif ($style === 'miet_vuon_lang_gom' && $parsed['style'] !== null) {
            $style = $parsed['style'];
        }

        $startCarbon = $this->parseStartDate($startDate);
        $endCarbon = $startCarbon->copy()->addDays($days - 1);

        $allPool = $this->loadDestinationPool();

        $isClassicBenchmark = $variant === 0
            && $style === 'miet_vuon_lang_gom'
            && $parsed['intent_tags'] === []
            && $parsed['focus_clusters'] === []
            && !$this->hasDirectDestinationMention($allPool, $parsed['normalized_ascii']);

        if ($isClassicBenchmark) {
            $builtDays = $this->buildClassicVinhLongBenchmarkDays(
                $days,
                $startCarbon,
                $allPool,
                $vehicle,
                $parsed['prefers_relaxed'],
                $resolvedOriginLat,
                $resolvedOriginLng,
                $resolvedOriginName
            );
        } else {
            $builtDays = $this->buildDynamicMultiClusterDays(
                days: $days,
                startCarbon: $startCarbon,
                pool: $allPool,
                style: $style,
                parsedPrompt: $parsed,
                vehicle: $vehicle,
                variant: $variant,
                originLat: $resolvedOriginLat,
                originLng: $resolvedOriginLng,
                originName: $resolvedOriginName
            );
        }

        $totalNodes = 0;
        $totalDistanceKm = 0.0;
        $actualTicketSum = 0;
        $selectedClusterTitles = [];

        foreach ($builtDays as $builtDay) {
            $totalNodes += (int) $builtDay['node_count'];
            $totalDistanceKm += (float) $builtDay['total_distance_km'];
            $selectedClusterTitles[] = (string) ($builtDay['cluster_label'] ?? $builtDay['title']);

            foreach ($builtDay['nodes'] as $node) {
                $actualTicketSum += (int) $node['price'];
            }
        }

        $totalDistanceKm = round($totalDistanceKm, 1);
        $durationText = $days > 1 ? "{$days} ngày {$nights} đêm" : '1 ngày (Trong ngày)';
        $durationLower = $days > 1 ? "{$days} ngày {$nights} đêm" : 'trong ngày';
        $title = $this->buildItineraryTitle($days, $nights, $style);

        $budgetEstimate = $this->calculateBudgetEstimate(
            days: $days,
            nights: $nights,
            pax: $pax,
            budget: $budget,
            vehicle: $vehicle,
            actualTicketSum: $actualTicketSum,
            totalDistanceKm: $totalDistanceKm,
            durationLower: $durationLower,
            originName: $resolvedOriginName
        );

        return [
            'title' => $title,
            'intro_greeting' => $this->buildIntroGreeting($days, $nights, $startCarbon, $endCarbon, $style),
            'intro_vehicle' => $this->buildIntroVehicle($vehicle, $pax, $style),
            'intro_strategy' => $this->buildIntroStrategy($style, $selectedClusterTitles),
            'total_duration' => $durationText,
            'total_nodes' => $totalNodes,
            'total_distance_km' => $totalDistanceKm,
            'origin' => [
                'name' => $resolvedOriginName,
                'lat' => $resolvedOriginLat,
                'lng' => $resolvedOriginLng,
            ],
            'days' => $builtDays,
            'budget_estimate' => $budgetEstimate,
            'total_price_per_pax' => $budgetEstimate['per_pax_total'],
            'grand_total' => $budgetEstimate['group_total'],
            'budget_tier' => $budget,
            'vehicle' => $vehicle,
            'style' => $style,
            'variant' => $variant,
            'start_date' => $startCarbon->toDateString(),
            'end_date' => $endCarbon->toDateString(),
            'prompt' => $prompt,
        ];
    }

    /**
     * Tải toàn bộ điểm đến từ CSDL (kèm danh mục) và bổ sung danh mục dự phòng khi CSDL offline hoặc thiếu điểm cốt lõi.
     *
     * @return array<int, array{
     *     id: ?int,
     *     slug: ?string,
     *     name: string,
     *     name_ascii: string,
     *     category: string,
     *     short_desc: string,
     *     desc_ascii: string,
     *     image: string,
     *     price: int,
     *     rating: float,
     *     vi_do: float,
     *     kinh_do: float,
     *     vi_tri: string,
     *     location_ascii: string,
     *     cluster_key: string
     * }>
     */
    private function loadDestinationPool(): array
    {
        $pool = [];
        $seenSlugs = [];
        $fallbackImage = $this->safeResolveImageUrl(null);

        try {
            $dbRecords = DiemDen::query()
                ->with('category')
                ->whereNotNull('vi_do')
                ->whereNotNull('kinh_do')
                ->get();

            foreach ($dbRecords as $record) {
                $lat = (float) $record->vi_do;
                $lng = (float) $record->kinh_do;
                if ($lat === 0.0 && $lng === 0.0) {
                    continue;
                }

                $name = trim((string) $record->ten);
                if ($name === '') {
                    continue;
                }

                $slug = trim((string) $record->duong_dan);
                $normSlug = $slug !== '' ? $slug : Str::slug($name);

                $rawImages = $record->hinh_anh;
                if (is_string($rawImages)) {
                    $rawImages = json_decode($rawImages, true);
                }
                $firstImg = is_array($rawImages) && $rawImages !== [] ? (string) reset($rawImages) : null;

                $categoryName = $record->category ? trim((string) $record->category->ten) : 'Sinh thái';
                $shortDesc = trim((string) $record->mo_ta_ngan) !== ''
                    ? trim((string) $record->mo_ta_ngan)
                    : "Điểm tham quan đặc sắc tại {$record->vi_tri}.";
                $viTri = trim((string) $record->vi_tri) !== '' ? trim((string) $record->vi_tri) : 'Vĩnh Long';

                $nameAscii = Str::lower(Str::ascii($name));
                $locationAscii = Str::lower(Str::ascii($viTri));
                $descAscii = Str::lower(Str::ascii($shortDesc));

                $clusterKey = $this->classifyDestinationCluster($normSlug, $nameAscii, $locationAscii, $descAscii, $lat, $lng);

                $pool[] = [
                    'id' => (int) $record->id,
                    'slug' => $slug !== '' ? $slug : null,
                    'name' => $name,
                    'name_ascii' => $nameAscii,
                    'category' => $categoryName,
                    'short_desc' => $shortDesc,
                    'desc_ascii' => $descAscii,
                    'image' => $this->safeResolveImageUrl($firstImg),
                    'price' => max(0, (int) ($record->gia_ve ?? 0)),
                    'rating' => max(4.0, min(5.0, (float) ($record->danh_gia ?? 4.7))),
                    'vi_do' => $lat,
                    'kinh_do' => $lng,
                    'vi_tri' => $viTri,
                    'location_ascii' => $locationAscii,
                    'cluster_key' => $clusterKey,
                ];

                $seenSlugs[$normSlug] = true;
                $seenSlugs[Str::slug($name)] = true;
            }
        } catch (Throwable) {
            $pool = [];
        }

        foreach ($this->getBuiltinLandmarkCatalog() as $item) {
            $alreadyExists = isset($seenSlugs[$item['slug']]);
            if (!$alreadyExists) {
                foreach ($item['aliases'] as $alias) {
                    if (isset($seenSlugs[$alias])) {
                        $alreadyExists = true;
                        break;
                    }
                }
            }

            if ($alreadyExists) {
                continue;
            }

            $nameAscii = Str::lower(Str::ascii($item['name']));
            $locationAscii = Str::lower(Str::ascii($item['vi_tri']));
            $descAscii = Str::lower(Str::ascii($item['short_desc']));

            $pool[] = [
                'id' => null,
                'slug' => null,
                'name' => $item['name'],
                'name_ascii' => $nameAscii,
                'category' => $item['category'],
                'short_desc' => $item['short_desc'],
                'desc_ascii' => $descAscii,
                'image' => $fallbackImage,
                'price' => $item['price'],
                'rating' => $item['rating'],
                'vi_do' => $item['vi_do'],
                'kinh_do' => $item['kinh_do'],
                'vi_tri' => $item['vi_tri'],
                'location_ascii' => $locationAscii,
                'cluster_key' => $this->classifyDestinationCluster(
                    $item['slug'],
                    $nameAscii,
                    $locationAscii,
                    $descAscii,
                    $item['vi_do'],
                    $item['kinh_do']
                ),
            ];
        }

        return $pool;
    }

    /**
     * Phân loại tự động bất kỳ điểm đến nào trong CSDL vào cụm địa lý dựa trên từ khóa vị trí và khoảng cách Haversine (~22km).
     */
    private function classifyDestinationCluster(
        string $slug,
        string $nameAscii,
        string $locationAscii,
        string $descAscii,
        float $lat,
        float $lng
    ): string {
        $combined = "{$slug} {$nameAscii} {$locationAscii}";

        if ($this->containsAny($combined, ['ba dong', 'ba-dong', 'dien gio', 'dien-gio', 'dong hai', 'dong-hai', 'duyen hai', 'truong long hoa', 'long vinh'])) {
            return 'bien_duyen_hai_ba_dong';
        }

        if ($this->containsAny($combined, ['con bung', 'con-bung', 'thanh phu', 'vam ho', 'vam-ho', 'ba tri', 'nguyen dinh chieu', 'my chanh hoa'])) {
            return 'bien_thanh_phu_ba_tri';
        }

        if ($this->containsAny($combined, ['ao ba om', 'chua ang', 'chua hang', 'kompong', 'khmer', 'chua co', 'nodol', 'long tri', 'con chim', 'den tho bac ho', 'ong tram', 'nguyet hoa', 'tra cu', 'tp. tra vinh'])) {
            return 'van_hoa_khmer_tra_vinh';
        }

        if ($this->containsAny($combined, ['mang thit', 'lo gach', 'tu buoi', 'nha gom', 'van thanh mieu', 'duong gom do', 'cai nhum', 'nhon phu'])) {
            return 'lang_gom_mang_thit';
        }

        if ($this->containsAny($combined, ['cu lao an binh', 'vinh sang', 'sau giao', 'cai cuong', 'tien chau', 'da dieu', 'ri6', 'binh hoa phuoc', 'com keo cuu long', 'xa an binh'])) {
            return 'cu_lao_an_binh';
        }

        if ($this->containsAny($combined, ['tra on', 'cho noi', 'phuoc hau', 'vuon kinh da', 'tan quy', 'cau ke', 'luc sy thanh', 'ngai tu'])) {
            return 'tra_on_cau_ke';
        }

        if ($this->containsAny($combined, ['cai mon', 'cho lach', 'phu da'])) {
            return 'miet_vuon_cho_lach';
        }

        if ($this->containsAny($combined, ['con phung', 'con quy', 'con oc', 'lan vuong', 'lang be', 'ha thao', 'my long', 'mo cay', 'keo dua', 'vien minh', 'nguyen thi dinh', 'giong trom', 'tp. ben tre', 'phu tuc', 'an khanh', 'nhon thanh'])) {
            return 'xu_dua_ben_tre';
        }

        if ($this->containsAny($combined, ['phat ngoc', 'xa loi', 'bao tang vinh long', 'cho vinh long', 'cau my thuan', 'pham hung', 'truong huy', 'truong an', 'tan ngai', 'tan hoa'])) {
            return 'trung_tam_vinh_long';
        }

        if ($this->containsAny($descAscii, ['bai bien', 'tam bien', 'quat gio', 'duyen hai'])) {
            return 'bien_duyen_hai_ba_dong';
        }

        $clusterDefinitions = $this->getClusterDefinitions();
        $nearestKey = null;
        $nearestDist = PHP_FLOAT_MAX;

        foreach ($clusterDefinitions as $clusterKey => $def) {
            $dist = TuaDuLich::calculateHaversineKm($lat, $lng, $def['center_lat'], $def['center_lng']);
            if ($dist < $nearestDist) {
                $nearestDist = $dist;
                $nearestKey = $clusterKey;
            }
        }

        if ($nearestKey !== null && $nearestDist <= 22.0) {
            return $nearestKey;
        }

        $areaPart = trim(explode(',', $locationAscii)[0] ?? 'mien tay');

        return 'khu_vuc_' . (Str::slug($areaPart) ?: 'mien-tay');
    }

    /**
     * Metadata cấu hình cho 9 cụm địa lý toàn vùng (Vĩnh Long – Duyên Hải Biển – Trà Vinh – Bến Tre).
     *
     * @return array<string, array{
     *     label: string,
     *     title_full: string,
     *     title_departure: string,
     *     center_lat: float,
     *     center_lng: float,
     *     is_coastal: bool,
     *     has_waterway: bool,
     *     early_start: bool,
     *     style_scores: array<string, int>,
     *     tag_scores: array<string, int>,
     *     breakfast_text: string,
     *     transit_text: string,
     *     lunch_text: string,
     *     sunset_text: string,
     *     dinner_text: string,
     *     gift_text: string,
     *     highlight_template: string
     * }>
     */
    private function getClusterDefinitions(): array
    {
        return [
            'bien_duyen_hai_ba_dong' => [
                'label' => 'Biển Ba Động & Điện gió Duyên Hải',
                'title_full' => 'Khám phá Biển Ba Động & Cánh đồng Điện gió Duyên Hải',
                'title_departure' => 'Dạo biển Duyên Hải, thưởng thức hải sản & khởi hành về nhà',
                'center_lat' => 9.6600,
                'center_lng' => 106.5550,
                'is_coastal' => true,
                'has_waterway' => false,
                'early_start' => false,
                'style_scores' => [
                    'bien_duyen_hai' => 95,
                    'kham_pha_da_dang' => 46,
                    'thu_gian' => 38,
                    'miet_vuon_lang_gom' => 12,
                    'van_hoa_tam_linh' => 22,
                ],
                'tag_scores' => ['bien' => 95, 'tam_linh' => 15, 'thu_gian' => 25, 'da_dang' => 30],
                'breakfast_text' => 'Ăn sáng điểm tâm, khởi hành cung đường ven biển đi Duyên Hải',
                'transit_text' => 'Di chuyển dọc tuyến đường duyên hải rợp gió biển mát lành',
                'lunch_text' => 'Ăn trưa hải sản tươi sống miền biển Duyên Hải (cua biển, tôm tích, nghêu hấp sả)',
                'sunset_text' => 'Dạo bãi biển nghe sóng vỗ, ngắm hoàng hôn bên cánh đồng tua-bin quạt gió biển',
                'dinner_text' => 'Thưởng thức hải sản nướng ven biển, nghỉ đêm tại khách sạn/homestay miền biển',
                'gift_text' => 'Mua hải sản tươi khô, tôm khô & đặc sản miền biển Duyên Hải làm quà',
                'highlight_template' => 'Tận hưởng gió biển trong lành, tắm biển & dạo đồi cát phi lao, check-in cánh đồng điện gió ngoài khơi và thưởng thức hải sản tươi sống miền duyên hải.',
            ],
            'bien_thanh_phu_ba_tri' => [
                'label' => 'Biển Cồn Bửng & Sinh thái ven biển',
                'title_full' => 'Biển Cồn Bửng, rừng ngập mặn & di sản vùng duyên hải',
                'title_departure' => 'Dạo biển Cồn Bửng, mua đặc sản hải sản & khởi hành về nhà',
                'center_lat' => 9.9800,
                'center_lng' => 106.5880,
                'is_coastal' => true,
                'has_waterway' => true,
                'early_start' => false,
                'style_scores' => [
                    'bien_duyen_hai' => 86,
                    'kham_pha_da_dang' => 42,
                    'thu_gian' => 34,
                    'van_hoa_tam_linh' => 28,
                    'miet_vuon_lang_gom' => 15,
                ],
                'tag_scores' => ['bien' => 85, 'ben_tre' => 45, 'tam_linh' => 15, 'da_dang' => 28],
                'breakfast_text' => 'Ăn sáng, khởi hành về miền biển hoang sơ Thạnh Phú – Ba Tri',
                'transit_text' => 'Khám phá cung đường sinh thái rừng ngập mặn ven biển',
                'lunch_text' => 'Ăn trưa hải sản tươi ngon vùng biển Cồn Bửng (ghẹ biển, ốc viết, cá kho tộ)',
                'sunset_text' => 'Tản bộ bãi biển Cồn Bửng hoang sơ, đón gió biển chiều êm đềm',
                'dinner_text' => 'Ăn tối hải sản địa phương, nghỉ ngơi thư giãn gần biển',
                'gift_text' => 'Mua hải sản miền biển Thạnh Phú & đặc sản kẹo dừa làm quà',
                'highlight_template' => 'Khám phá vẻ đẹp mộc mạc hoang sơ của bãi biển Cồn Bửng, hệ sinh thái rừng ngập mặn – sân chim ven biển và thưởng thức hải sản dân dã tươi ngọt.',
            ],
            'van_hoa_khmer_tra_vinh' => [
                'label' => 'Di sản văn hóa Khmer & Ao Bà Om',
                'title_full' => 'Không gian văn hóa Khmer, Ao Bà Om & cổ tự trăm năm',
                'title_departure' => 'Vãn cảnh cổ tự Khmer, mua đặc sản Trà Cuôn & khởi hành về nhà',
                'center_lat' => 9.9200,
                'center_lng' => 106.3150,
                'is_coastal' => false,
                'has_waterway' => true,
                'early_start' => false,
                'style_scores' => [
                    'van_hoa_tam_linh' => 72,
                    'kham_pha_da_dang' => 48,
                    'bien_duyen_hai' => 45,
                    'thu_gian' => 36,
                    'miet_vuon_lang_gom' => 24,
                ],
                'tag_scores' => ['khmer' => 95, 'tam_linh' => 55, 'bien' => 25, 'da_dang' => 35],
                'breakfast_text' => 'Ăn sáng bún nước lèo đặc sản, uống cà phê dưới tán cây cổ thụ',
                'transit_text' => 'Di chuyển tham quan cụm danh thắng văn hóa Khmer',
                'lunch_text' => 'Ăn trưa đặc sản địa phương & thưởng thức dừa sáp dầm mát lạnh',
                'sunset_text' => 'Tản bộ quanh mặt hồ Ao Bà Om rợp bóng sao dầu trăm tuổi lúc chiều tà',
                'dinner_text' => 'Ăn tối ẩm thực bản địa, dạo phố đêm thanh bình và nghỉ ngơi',
                'gift_text' => 'Mua bánh tét Trà Cuôn, dừa sáp & cốm dẹp đặc sản làm quà',
                'highlight_template' => 'Chiêm ngưỡng kiến trúc chùa Khmer cổ kính lộng lẫy, tản bộ dưới rừng cây cổ thụ Ao Bà Om yên bình và thưởng thức hương vị ẩm thực giao thoa độc đáo.',
            ],
            'cu_lao_an_binh' => [
                'label' => 'Cù lao An Bình & Miệt vườn sông nước',
                'title_full' => 'Khám phá cù lao An Bình',
                'title_departure' => 'Miệt vườn cù lao An Bình, cổ tự Tiên Châu & mua đặc sản trước khi về',
                'center_lat' => 10.2700,
                'center_lng' => 105.9800,
                'is_coastal' => false,
                'has_waterway' => true,
                'early_start' => false,
                'style_scores' => [
                    'miet_vuon_lang_gom' => 82,
                    'thu_gian' => 80,
                    'kham_pha_da_dang' => 50,
                    'van_hoa_tam_linh' => 48,
                    'bien_duyen_hai' => 10,
                ],
                'tag_scores' => ['miet_vuon' => 90, 'thu_gian' => 45, 'tam_linh' => 25, 'da_dang' => 30],
                'breakfast_text' => 'Khởi hành, ăn sáng tại trung tâm TP. Vĩnh Long',
                'transit_text' => 'Qua phà An Bình hóng gió sông Cổ Chiên sang cù lao xanh mát',
                'lunch_text' => 'Ăn trưa với đặc sản miền Tây (cá tai tượng chiên xù, lẩu mắm đồng quê)',
                'sunset_text' => 'Check-in cảnh sông nước, ngắm hoàng hôn bên sông Cổ Chiên',
                'dinner_text' => 'Ăn tối trong không gian nhà vườn, về homestay miệt vườn nghỉ ngơi',
                'gift_text' => 'Mua trái cây tươi tại vườn & đặc sản bánh tét, nem tại Chợ Vĩnh Long làm quà',
                'highlight_template' => 'Trải nghiệm qua phà sang cù lao xanh mát giữa sông Cổ Chiên, thưởng thức trái cây miệt vườn, ghé nhà cổ – cổ tự trăm năm và đón hoàng hôn sông nước.',
            ],
            'lang_gom_mang_thit' => [
                'label' => 'Làng gạch gốm Mang Thít & Góc đẹp gốm đỏ',
                'title_full' => 'Làng gốm và những góc đẹp Vĩnh Long',
                'title_departure' => 'Làng gốm Mang Thít, góc đẹp gốm đỏ & mua đặc sản trước khi về',
                'center_lat' => 10.2150,
                'center_lng' => 105.9950,
                'is_coastal' => false,
                'has_waterway' => false,
                'early_start' => false,
                'style_scores' => [
                    'miet_vuon_lang_gom' => 80,
                    'van_hoa_tam_linh' => 78,
                    'kham_pha_da_dang' => 52,
                    'thu_gian' => 55,
                    'bien_duyen_hai' => 14,
                ],
                'tag_scores' => ['lang_gom' => 95, 'tam_linh' => 35, 'da_dang' => 32],
                'breakfast_text' => 'Ăn sáng, thưởng thức cà phê sáng Vĩnh Long',
                'transit_text' => 'Khởi hành dọc dòng kênh Thầy Cai đi Làng gạch gốm Mang Thít',
                'lunch_text' => 'Ăn trưa đặc sản sông nước Vĩnh Long',
                'sunset_text' => 'Dạo mát & chụp ảnh nắng chiều rực rỡ trên không gian gốm đỏ Vĩnh Long',
                'dinner_text' => 'Ăn tối, khám phá phố bờ kè Vĩnh Long về đêm',
                'gift_text' => 'Mua quà lưu niệm gốm đỏ & đặc sản miền Tây tại Chợ Vĩnh Long',
                'highlight_template' => 'Chiêm ngưỡng di sản hàng trăm lò gạch cổ rêu phong bên kênh Thầy Cai, khám phá kiến trúc gốm đỏ truyền thống và check-in những góc nghệ thuật biểu tượng của Vĩnh Long.',
            ],
            'trung_tam_vinh_long' => [
                'label' => 'Trung tâm & Cửa ngõ TP. Vĩnh Long',
                'title_full' => 'Văn hóa tâm linh & nhịp sống phố sông TP. Vĩnh Long',
                'title_departure' => 'Tham quan và thư giãn trước khi về',
                'center_lat' => 10.2537,
                'center_lng' => 105.9650,
                'is_coastal' => false,
                'has_waterway' => false,
                'early_start' => false,
                'style_scores' => [
                    'van_hoa_tam_linh' => 74,
                    'thu_gian' => 68,
                    'miet_vuon_lang_gom' => 62,
                    'kham_pha_da_dang' => 40,
                    'bien_duyen_hai' => 16,
                ],
                'tag_scores' => ['tam_linh' => 60, 'thu_gian' => 40],
                'breakfast_text' => 'Ăn sáng, uống cà phê ven sông Cổ Chiên',
                'transit_text' => 'Thong thả di chuyển tham quan các điểm văn hóa trung tâm Vĩnh Long',
                'lunch_text' => 'Ăn trưa ẩm thực địa phương tại TP. Vĩnh Long',
                'sunset_text' => 'Hóng gió mát bên bờ sông Tiền, ngắm toàn cảnh Cầu Mỹ Thuận lúc hoàng hôn',
                'dinner_text' => 'Ăn tối, dạo mát quảng trường & bờ kè Vĩnh Long về đêm',
                'gift_text' => 'Mua đặc sản làm quà tại Chợ Vĩnh Long (bánh tét, bưởi Năm Roi, cam xoàn)',
                'highlight_template' => 'Nhịp sinh hoạt thong thả chiêm bái bảo tháp Phật Ngọc Xá Lợi, tìm hiểu lịch sử văn hóa bên bến sông Cổ Chiên và mua đặc sản miền Tây làm quà trước khi về.',
            ],
            'tra_on_cau_ke' => [
                'label' => 'Chợ nổi Trà Ôn, Vườn kinh đá & Cù lao sông Hậu',
                'title_full' => 'Sắc màu chợ nổi Trà Ôn & Vườn kinh đá bên sông Hậu',
                'title_departure' => 'Chợ nổi Trà Ôn, Vườn kinh đá & mua đặc sản trước khi về',
                'center_lat' => 9.9450,
                'center_lng' => 105.9550,
                'is_coastal' => false,
                'has_waterway' => true,
                'early_start' => true,
                'style_scores' => [
                    'miet_vuon_lang_gom' => 66,
                    'van_hoa_tam_linh' => 68,
                    'kham_pha_da_dang' => 47,
                    'thu_gian' => 54,
                    'bien_duyen_hai' => 15,
                ],
                'tag_scores' => ['cho_noi' => 95, 'miet_vuon' => 45, 'tam_linh' => 45, 'khmer' => 25],
                'breakfast_text' => 'Khởi hành sớm đi Trà Ôn, thưởng thức điểm tâm nóng hổi bên bến sông',
                'transit_text' => 'Lên ghe xuồng đón nắng sớm trên dòng sông Hậu hiền hòa',
                'lunch_text' => 'Ăn trưa đặc sản ven sông Hậu & thưởng thức trái cây miệt vườn',
                'sunset_text' => 'Ngắm cảnh ghe thuyền thương hồ xuôi ngược dưới nắng chiều sông Hậu',
                'dinner_text' => 'Ăn tối ẩm thực sông nước miền Tây, nghỉ ngơi thư giãn',
                'gift_text' => 'Mua cam sành Trà Ôn, măng cụt Tân Quy & đặc sản miền Tây làm quà',
                'highlight_template' => 'Đón bình minh thương hồ mộc mạc tại Chợ nổi Trà Ôn, vãn cảnh Vườn kinh đá độc bản tại Chùa Phước Hậu và khám phá vườn trái cây trù phú bên dòng sông Hậu.',
            ],
            'miet_vuon_cho_lach' => [
                'label' => 'Vườn trái cây Cái Mơn & Cồn Phú Đa',
                'title_full' => 'Vương quốc trái cây Cái Mơn, làng hoa Chợ Lách & Cồn Phú Đa',
                'title_departure' => 'Thưởng thức trái cây Cái Mơn & mua quà nhà vườn trước khi về',
                'center_lat' => 10.2250,
                'center_lng' => 106.1500,
                'is_coastal' => false,
                'has_waterway' => true,
                'early_start' => false,
                'style_scores' => [
                    'thu_gian' => 72,
                    'miet_vuon_lang_gom' => 68,
                    'kham_pha_da_dang' => 44,
                    'van_hoa_tam_linh' => 26,
                    'bien_duyen_hai' => 16,
                ],
                'tag_scores' => ['ben_tre' => 70, 'miet_vuon' => 65, 'thu_gian' => 45],
                'breakfast_text' => 'Ăn sáng, khởi hành sang vùng miệt vườn cây giống & hoa kiểng Chợ Lách',
                'transit_text' => 'Vi vu trên những con đường làng rợp bóng cây ăn trái & vườn hoa kiểng',
                'lunch_text' => 'Ăn trưa đặc sản bánh xèo ốc gạo Cồn Phú Đa & gà thả vườn',
                'sunset_text' => 'Thư giãn dưới tán vườn cây trĩu quả, đón gió mát sông Cổ Chiên',
                'dinner_text' => 'Ăn tối đồng quê ấm cúng, nghỉ đêm tại homestay nhà vườn',
                'gift_text' => 'Mua trái cây chín cây Cái Mơn & đặc sản nhà vườn làm quà',
                'highlight_template' => 'Đắm mình giữa vương quốc cây ăn trái và hoa kiểng Cái Mơn trù phú, thưởng thức đặc sản bánh xèo ốc gạo Cồn Phú Đa và tận hưởng không khí nhà vườn thanh bình.',
            ],
            'xu_dua_ben_tre' => [
                'label' => 'Sông nước Xứ Dừa, Cồn Phụng & Làng nghề',
                'title_full' => 'Khám phá sông nước Xứ Dừa, tứ linh Cồn Phụng & làng nghề truyền thống',
                'title_departure' => 'Trải nghiệm làng nghề Xứ Dừa, mua đặc sản kẹo dừa & khởi hành về nhà',
                'center_lat' => 10.2600,
                'center_lng' => 106.3650,
                'is_coastal' => false,
                'has_waterway' => true,
                'early_start' => false,
                'style_scores' => [
                    'kham_pha_da_dang' => 54,
                    'miet_vuon_lang_gom' => 60,
                    'thu_gian' => 64,
                    'van_hoa_tam_linh' => 42,
                    'bien_duyen_hai' => 30,
                ],
                'tag_scores' => ['ben_tre' => 95, 'miet_vuon' => 35, 'thu_gian' => 35, 'da_dang' => 38],
                'breakfast_text' => 'Ăn sáng hủ tiếu, khởi hành khám phá miệt sông nước Xứ Dừa',
                'transit_text' => 'Xuôi thuyền ngắm cảnh tứ linh cồn & rặng dừa nước xanh mướt',
                'lunch_text' => 'Ăn trưa ẩm thực Xứ Dừa (cơm trái dừa, tôm càng xanh, cá tai tượng chiên xù)',
                'sunset_text' => 'Chèo xuồng ba lá len lỏi rạch dừa nước mát rượi và nghe đờn ca tài tử',
                'dinner_text' => 'Ăn tối ven sông, thưởng thức nước dừa tươi và nghỉ ngơi',
                'gift_text' => 'Mua kẹo dừa thủ công nóng hổi, bánh tráng sữa Mỹ Lồng làm quà',
                'highlight_template' => 'Trải nghiệm xuồng chèo dưới bóng dừa xanh mát, khám phá tứ linh Cồn Phụng – Cồn Quy sôi động và tận mắt xem nghệ nhân làm kẹo dừa, bánh tráng truyền thống.',
            ],
        ];
    }

    /**
     * Xây dựng lịch trình động từ toàn bộ điểm đến trong CSDL theo chủ đề, từ khóa prompt và vòng xoay `$variant`.
     *
     * @param  array<int, array<string, mixed>>  $pool
     * @param  array{
     *     intent_tags: array<int, string>,
     *     focus_clusters: array<int, string>,
     *     normalized_ascii: string,
     *     prefers_relaxed: bool
     * }  $parsedPrompt
     * @return array<int, array<string, mixed>>
     */
    private function buildDynamicMultiClusterDays(
        int $days,
        Carbon $startCarbon,
        array $pool,
        string $style,
        array $parsedPrompt,
        string $vehicle,
        int $variant,
        float $originLat = self::ORIGIN_LAT,
        float $originLng = self::ORIGIN_LNG,
        string $originName = self::ORIGIN_NAME
    ): array {
        $definitions = $this->getClusterDefinitions();
        $promptAscii = $parsedPrompt['normalized_ascii'];

        /** @var array<string, array<int, array<string, mixed>>> $grouped */
        $grouped = [];
        foreach ($pool as $dest) {
            $scoredDest = $dest;
            $scoredDest['item_score'] = $this->scoreDestination($dest, $style, $parsedPrompt);
            $scoredDest['direct_mention'] = $this->isDestinationDirectlyMentioned($dest, $promptAscii);
            $grouped[$dest['cluster_key']][] = $scoredDest;
        }

        $clusterMetas = [];
        foreach ($grouped as $clusterKey => $items) {
            usort($items, function (array $a, array $b): int {
                return ($b['item_score'] <=> $a['item_score'])
                    ?: ($b['rating'] <=> $a['rating'])
                    ?: strcmp((string) $a['name'], (string) $b['name']);
            });
            $grouped[$clusterKey] = $items;

            $def = $definitions[$clusterKey] ?? $this->buildFallbackClusterDefinition($clusterKey, $items);
            $definitions[$clusterKey] = $def;

            $baseScore = (float) ($def['style_scores'][$style] ?? 30);
            foreach ($parsedPrompt['intent_tags'] as $tagIdx => $tag) {
                $tagWeight = max(0.5, 1.0 - ($tagIdx * 0.15));
                $baseScore += ((float) ($def['tag_scores'][$tag] ?? 0)) * $tagWeight;
            }

            $focusPos = array_search($clusterKey, $parsedPrompt['focus_clusters'], true);
            if ($focusPos !== false) {
                $baseScore += max(35.0, 90.0 - ($focusPos * 18.0));
            }

            $topSlice = array_slice($items, 0, 3);
            $avgTopItemScore = count($topSlice) > 0
                ? array_sum(array_column($topSlice, 'item_score')) / count($topSlice)
                : 0.0;

            $hasDirectMention = false;
            foreach ($items as $it) {
                if (!empty($it['direct_mention'])) {
                    $hasDirectMention = true;
                    $baseScore += 130.0;
                    break;
                }
            }

            $clusterMetas[$clusterKey] = [
                'key' => $clusterKey,
                'score' => $baseScore + ($avgTopItemScore * 0.45),
                'has_direct_mention' => $hasDirectMention,
                'is_coastal' => $def['is_coastal'],
                'center_lat' => $def['center_lat'],
                'center_lng' => $def['center_lng'],
                'count' => count($items),
            ];
        }

        uasort($clusterMetas, function (array $a, array $b): int {
            return ($b['score'] <=> $a['score'])
                ?: ($b['count'] <=> $a['count'])
                ?: strcmp((string) $a['key'], (string) $b['key']);
        });

        $rankedClusterKeys = array_keys($clusterMetas);
        $selectedClusterKeys = $this->pickClustersForDays(
            rankedClusterKeys: $rankedClusterKeys,
            clusterMetas: $clusterMetas,
            days: $days,
            style: $style,
            intentTags: $parsedPrompt['intent_tags'],
            variant: $variant
        );

        $selectedClusterKeys = $this->orderClustersAsRoute(
            $selectedClusterKeys,
            $clusterMetas,
            $style,
            $parsedPrompt['intent_tags'],
            $originLat,
            $originLng
        );

        $builtDays = [];
        $prevLat = $originLat;
        $prevLng = $originLng;
        $prevName = $originName;
        $usedSlugs = [];

        foreach ($selectedClusterKeys as $idx => $clusterKey) {
            $dayNum = $idx + 1;
            $isFinalDay = $dayNum === $days;
            $dayCarbon = $startCarbon->copy()->addDays($idx);
            $def = $definitions[$clusterKey];
            $clusterItems = $grouped[$clusterKey] ?? [];

            $targetStopCount = match (true) {
                $days === 1 => 4,
                $isFinalDay && $days >= 3 => 3,
                $parsedPrompt['prefers_relaxed'] || $style === 'thu_gian' => 3,
                default => min(4, max(2, count($clusterItems))),
            };

            $pickedStops = $this->pickStopsFromCluster(
                clusterItems: $clusterItems,
                allPool: $pool,
                targetCount: $targetStopCount,
                variant: $variant,
                dayIndex: $idx,
                isFinalDay: $isFinalDay,
                usedSlugs: $usedSlugs,
                anchorLat: $def['center_lat'],
                anchorLng: $def['center_lng']
            );

            foreach ($pickedStops as $st) {
                $stKey = $st['slug'] ?? Str::slug((string) $st['name']);
                $usedSlugs[$stKey] = true;
            }

            $orderedStops = $this->sortStopsGeographically($pickedStops, $prevLat, $prevLng, $isFinalDay);

            $builtDay = $this->composeDynamicDay(
                dayNum: $dayNum,
                isFinalDay: $isFinalDay,
                totalDays: $days,
                dayCarbon: $dayCarbon,
                clusterKey: $clusterKey,
                clusterDef: $def,
                stops: $orderedStops,
                vehicle: $vehicle,
                prevLat: $prevLat,
                prevLng: $prevLng,
                prevName: $prevName
            );

            $builtDays[] = $builtDay;

            if ($builtDay['nodes'] !== []) {
                $lastNode = end($builtDay['nodes']);
                $prevLat = (float) $lastNode['vi_do'];
                $prevLng = (float) $lastNode['kinh_do'];
                $prevName = (string) $lastNode['name'];
            }
        }

        return $builtDays;
    }

    /**
     * Chọn danh sách cụm địa lý cho từng ngày, hỗ trợ xoay vòng cụm tương đương khi người dùng bấm "Đổi gợi ý khác" (`$variant`).
     *
     * @param  array<int, string>  $rankedClusterKeys
     * @param  array<string, array<string, mixed>>  $clusterMetas
     * @param  array<int, string>  $intentTags
     * @return array<int, string>
     */
    private function pickClustersForDays(
        array $rankedClusterKeys,
        array $clusterMetas,
        int $days,
        string $style,
        array $intentTags,
        int $variant
    ): array {
        if ($rankedClusterKeys === []) {
            return [];
        }

        $wantsBeach = $style === 'bien_duyen_hai' || in_array('bien', $intentTags, true);
        if ($wantsBeach) {
            $coastalKeys = array_values(array_filter(
                $rankedClusterKeys,
                fn(string $k): bool => !empty($clusterMetas[$k]['is_coastal'])
            ));
            $supportingKeys = array_values(array_filter(
                $rankedClusterKeys,
                fn(string $k): bool => empty($clusterMetas[$k]['is_coastal'])
            ));

            if ($coastalKeys !== []) {
                $hasDirectFirst = !empty($clusterMetas[$coastalKeys[0]]['has_direct_mention']);
                if (!$hasDirectFirst && count($coastalKeys) > 1 && $variant > 0) {
                    $rot = $variant % count($coastalKeys);
                    $coastalKeys = array_merge(array_slice($coastalKeys, $rot), array_slice($coastalKeys, 0, $rot));
                }

                if (count($supportingKeys) > 1 && $variant > 0) {
                    $topSupportPool = array_slice($supportingKeys, 0, min(4, count($supportingKeys)));
                    $sRot = $variant % count($topSupportPool);
                    $rotatedSupport = array_merge(array_slice($topSupportPool, $sRot), array_slice($topSupportPool, 0, $sRot));
                    $supportingKeys = array_merge($rotatedSupport, array_slice($supportingKeys, count($topSupportPool)));
                }

                if ($days === 1) {
                    return [$coastalKeys[0]];
                }

                if ($days === 2) {
                    $secondOptions = array_values(array_unique(array_merge(
                        array_slice($coastalKeys, 1),
                        array_slice($supportingKeys, 0, 3)
                    )));
                    $secondPick = $secondOptions !== []
                        ? $secondOptions[$variant % count($secondOptions)]
                        : $coastalKeys[0];

                    return [$coastalKeys[0], $secondPick];
                }

                $combined = array_merge($coastalKeys, $supportingKeys);

                return array_slice($combined, 0, min($days, count($combined)));
            }
        }

        $pinnedKeys = [];
        $rotatablePool = [];
        foreach ($rankedClusterKeys as $key) {
            if (!empty($clusterMetas[$key]['has_direct_mention'])) {
                $pinnedKeys[] = $key;
            } else {
                $rotatablePool[] = $key;
            }
        }

        $candidateWindowSize = match ($style) {
            'kham_pha_da_dang' => min(count($rotatablePool), max($days + 4, 7)),
            default => min(count($rotatablePool), max($days + 3, 6)),
        };

        $window = array_slice($rotatablePool, 0, $candidateWindowSize);
        if ($window !== [] && $variant > 0) {
            $shift = $variant % count($window);
            $window = array_merge(array_slice($window, $shift), array_slice($window, 0, $shift));
        }

        $merged = array_values(array_unique(array_merge($pinnedKeys, $window, $rotatablePool)));

        return array_slice($merged, 0, min($days, count($merged)));
    }

    /**
     * Sắp xếp thứ tự các cụm đã chọn để lộ trình hợp lý: ưu tiên cụm biển/điểm nhấn chính lên đầu, ngày cuối gần trục về.
     *
     * @param  array<int, string>  $selectedKeys
     * @param  array<string, array<string, mixed>>  $clusterMetas
     * @param  array<int, string>  $intentTags
     * @return array<int, string>
     */
    private function orderClustersAsRoute(
        array $selectedKeys,
        array $clusterMetas,
        string $style,
        array $intentTags,
        float $originLat = self::ORIGIN_LAT,
        float $originLng = self::ORIGIN_LNG
    ): array {
        if (count($selectedKeys) <= 1) {
            return $selectedKeys;
        }

        $wantsBeach = $style === 'bien_duyen_hai' || in_array('bien', $intentTags, true);
        if ($wantsBeach) {
            $firstKey = $selectedKeys[0];
            $remaining = array_slice($selectedKeys, 1);

            usort($remaining, function (string $a, string $b) use ($clusterMetas, $originLat, $originLng): int {
                $distA = TuaDuLich::calculateHaversineKm(
                    $originLat,
                    $originLng,
                    (float) ($clusterMetas[$a]['center_lat'] ?? $originLat),
                    (float) ($clusterMetas[$a]['center_lng'] ?? $originLng)
                );
                $distB = TuaDuLich::calculateHaversineKm(
                    $originLat,
                    $originLng,
                    (float) ($clusterMetas[$b]['center_lat'] ?? $originLat),
                    (float) ($clusterMetas[$b]['center_lng'] ?? $originLng)
                );

                return $distB <=> $distA;
            });

            return array_merge([$firstKey], $remaining);
        }

        if (count($selectedKeys) >= 3 && in_array('trung_tam_vinh_long', $selectedKeys, true)) {
            $hasDirectCenter = !empty($clusterMetas['trung_tam_vinh_long']['has_direct_mention']);
            if (!$hasDirectCenter) {
                $others = array_values(array_filter(
                    $selectedKeys,
                    fn(string $k): bool => $k !== 'trung_tam_vinh_long'
                ));
                $others[] = 'trung_tam_vinh_long';

                return $others;
            }
        }

        return $selectedKeys;
    }

    /**
     * Chọn các điểm tham quan trong cụm với cơ chế xoay vòng theo `$variant` để khai thác hết toàn bộ 40+ điểm đến trong CSDL.
     *
     * @param  array<int, array<string, mixed>>  $clusterItems
     * @param  array<int, array<string, mixed>>  $allPool
     * @param  array<string, bool>  $usedSlugs
     * @return array<int, array<string, mixed>>
     */
    private function pickStopsFromCluster(
        array $clusterItems,
        array $allPool,
        int $targetCount,
        int $variant,
        int $dayIndex,
        bool $isFinalDay,
        array $usedSlugs,
        float $anchorLat,
        float $anchorLng
    ): array {
        $available = array_values(array_filter($clusterItems, function (array $item) use ($usedSlugs): bool {
            $slugKey = $item['slug'] ?? Str::slug((string) $item['name']);

            return !isset($usedSlugs[$slugKey]);
        }));

        if ($available === []) {
            $available = $clusterItems;
        }

        $directMentions = [];
        $regular = [];
        foreach ($available as $item) {
            if (!empty($item['direct_mention'])) {
                $directMentions[] = $item;
            } else {
                $regular[] = $item;
            }
        }

        if ($regular !== [] && $variant > 0) {
            $offset = ($variant + $dayIndex) % count($regular);
            if ($offset > 0) {
                $regular = array_merge(array_slice($regular, $offset), array_slice($regular, 0, $offset));
            }
        }

        $picked = array_slice(array_merge($directMentions, $regular), 0, $targetCount);

        if (count($picked) < min(2, $targetCount)) {
            $pickedSlugs = [];
            foreach ($picked as $p) {
                $pickedSlugs[$p['slug'] ?? Str::slug((string) $p['name'])] = true;
            }

            $nearbyCandidates = [];
            foreach ($allPool as $candidate) {
                $cKey = $candidate['slug'] ?? Str::slug((string) $candidate['name']);
                if (isset($usedSlugs[$cKey]) || isset($pickedSlugs[$cKey])) {
                    continue;
                }
                $candidate['anchor_dist'] = TuaDuLich::calculateHaversineKm(
                    $anchorLat,
                    $anchorLng,
                    (float) $candidate['vi_do'],
                    (float) $candidate['kinh_do']
                );
                $nearbyCandidates[] = $candidate;
            }

            usort($nearbyCandidates, fn(array $a, array $b): int => $a['anchor_dist'] <=> $b['anchor_dist']);
            foreach ($nearbyCandidates as $near) {
                if (count($picked) >= $targetCount) {
                    break;
                }
                if ($near['anchor_dist'] <= 32.0 || count($picked) < 2) {
                    $picked[] = $near;
                }
            }
        }

        if ($isFinalDay && count($picked) >= 2) {
            $markets = [];
            $nonMarkets = [];
            foreach ($picked as $p) {
                if (str_starts_with((string) $p['name_ascii'], 'cho ') && !str_contains((string) $p['name_ascii'], 'cho noi')) {
                    $markets[] = $p;
                } else {
                    $nonMarkets[] = $p;
                }
            }
            $picked = array_merge($nonMarkets, $markets);
        }

        return $picked;
    }

    /**
     * Sắp xếp các điểm dừng trong ngày theo thuật toán Nearest-Neighbor để đường nối trên bản đồ không bị zíc-zắc.
     *
     * @param  array<int, array<string, mixed>>  $stops
     * @return array<int, array<string, mixed>>
     */
    private function sortStopsGeographically(array $stops, float $startLat, float $startLng, bool $isFinalDay): array
    {
        if (count($stops) <= 1) {
            return array_values($stops);
        }

        $floatingMarkets = [];
        $closingMarkets = [];
        $middle = [];

        foreach ($stops as $st) {
            $nameAscii = (string) ($st['name_ascii'] ?? '');
            if (str_contains($nameAscii, 'cho noi')) {
                $floatingMarkets[] = $st;
            } elseif ($isFinalDay && str_starts_with($nameAscii, 'cho ')) {
                $closingMarkets[] = $st;
            } else {
                $middle[] = $st;
            }
        }

        $orderedMiddle = [];
        $curLat = $startLat;
        $curLng = $startLng;
        if ($floatingMarkets !== []) {
            $lastFm = end($floatingMarkets);
            $curLat = (float) $lastFm['vi_do'];
            $curLng = (float) $lastFm['kinh_do'];
        }

        $remaining = array_values($middle);
        while ($remaining !== []) {
            $bestIdx = 0;
            $bestDist = PHP_FLOAT_MAX;

            foreach ($remaining as $idx => $cand) {
                $dist = TuaDuLich::calculateHaversineKm($curLat, $curLng, (float) $cand['vi_do'], (float) $cand['kinh_do']);
                if ($dist < $bestDist) {
                    $bestDist = $dist;
                    $bestIdx = $idx;
                }
            }

            $chosen = $remaining[$bestIdx];
            $orderedMiddle[] = $chosen;
            $curLat = (float) $chosen['vi_do'];
            $curLng = (float) $chosen['kinh_do'];
            unset($remaining[$bestIdx]);
            $remaining = array_values($remaining);
        }

        return array_merge($floatingMarkets, $orderedMiddle, $closingMarkets);
    }

    /**
     * Dựng lịch trình chi tiết một ngày (07:00 – 18:30 hoặc kết thúc mua đặc sản & về nhà vào ngày cuối) từ các điểm đến thực tế.
     *
     * @param  array<string, mixed>  $clusterDef
     * @param  array<int, array<string, mixed>>  $stops
     * @return array<string, mixed>
     */
    private function composeDynamicDay(
        int $dayNum,
        bool $isFinalDay,
        int $totalDays,
        Carbon $dayCarbon,
        string $clusterKey,
        array $clusterDef,
        array $stops,
        string $vehicle,
        float $prevLat,
        float $prevLng,
        string $prevName
    ): array {
        $rows = [];
        $stopCount = count($stops);
        $hasFloatingMarket = $stopCount > 0 && str_contains((string) ($stops[0]['name_ascii'] ?? ''), 'cho noi');
        $earlyStart = !empty($clusterDef['early_start']) || $hasFloatingMarket;

        if ($isFinalDay && $totalDays >= 3) {
            $rows[] = ['time' => '07:00', 'activity' => 'Ăn sáng, uống cà phê thư giãn buổi sáng', 'kind' => 'meal'];

            $morningSlots = ['08:00', '09:30'];
            $marketStop = null;
            $sightStops = [];

            foreach ($stops as $st) {
                if ($marketStop === null && str_starts_with((string) $st['name_ascii'], 'cho ') && !str_contains((string) $st['name_ascii'], 'cho noi')) {
                    $marketStop = $st;
                } else {
                    $sightStops[] = $st;
                }
            }

            foreach (array_slice($sightStops, 0, 2) as $sIdx => $st) {
                $rows[] = [
                    'time' => $morningSlots[$sIdx] ?? '09:45',
                    'activity' => $this->formatDestinationActivityLabel($st),
                    'kind' => $this->inferDestinationRowKind($st),
                    'dest' => $st,
                ];
            }

            $rows[] = ['time' => '11:15', 'activity' => $clusterDef['lunch_text'], 'kind' => 'meal'];

            if ($marketStop !== null) {
                $rows[] = [
                    'time' => '12:45',
                    'activity' => "Mua đặc sản địa phương làm quà tại {$marketStop['name']}",
                    'kind' => 'shopping',
                    'dest' => $marketStop,
                ];
            } elseif (isset($sightStops[2])) {
                $rows[] = [
                    'time' => '12:45',
                    'activity' => $this->formatDestinationActivityLabel($sightStops[2]),
                    'kind' => $this->inferDestinationRowKind($sightStops[2]),
                    'dest' => $sightStops[2],
                ];
                $rows[] = ['time' => '14:15', 'activity' => $clusterDef['gift_text'], 'kind' => 'shopping'];
            } else {
                $rows[] = ['time' => '12:45', 'activity' => $clusterDef['gift_text'], 'kind' => 'shopping'];
            }

            $departTime = isset($sightStops[2]) && $marketStop === null ? '15:00' : '14:00';
            $rows[] = ['time' => $departTime, 'activity' => 'Khởi hành về nhà, kết thúc hành trình tốt đẹp', 'kind' => 'transit'];
        } elseif ($isFinalDay) {
            $rows[] = [
                'time' => $earlyStart ? '06:30' : '07:00',
                'activity' => $totalDays === 1 ? $clusterDef['breakfast_text'] : 'Ăn sáng, trả phòng & chuẩn bị hành trình ngày cuối',
                'kind' => 'meal',
            ];

            $marketStop = null;
            $sightStops = [];
            foreach ($stops as $st) {
                if ($marketStop === null && str_starts_with((string) $st['name_ascii'], 'cho ') && !str_contains((string) $st['name_ascii'], 'cho noi')) {
                    $marketStop = $st;
                } else {
                    $sightStops[] = $st;
                }
            }

            $morningTimes = $earlyStart ? ['07:30', '09:30'] : ['08:15', '10:00'];
            $morningStops = array_slice($sightStops, 0, 2);
            foreach ($morningStops as $mIdx => $st) {
                $rows[] = [
                    'time' => $morningTimes[$mIdx] ?? '10:00',
                    'activity' => $this->formatDestinationActivityLabel($st),
                    'kind' => $this->inferDestinationRowKind($st),
                    'dest' => $st,
                ];
            }

            $rows[] = ['time' => '11:30', 'activity' => $clusterDef['lunch_text'], 'kind' => 'meal'];

            $afternoonStops = array_slice($sightStops, 2, 2);
            $afternoonTimes = ['13:30', '15:00'];
            foreach ($afternoonStops as $aIdx => $st) {
                $rows[] = [
                    'time' => $afternoonTimes[$aIdx] ?? '15:00',
                    'activity' => $this->formatDestinationActivityLabel($st),
                    'kind' => $this->inferDestinationRowKind($st),
                    'dest' => $st,
                ];
            }

            $shoppingTime = count($afternoonStops) >= 2 ? '16:15' : (count($afternoonStops) === 1 ? '15:30' : '14:30');
            $returnTime = count($afternoonStops) >= 2 ? '17:15' : (count($afternoonStops) === 1 ? '16:30' : '15:30');

            if ($marketStop !== null) {
                $rows[] = [
                    'time' => $shoppingTime,
                    'activity' => "Mua đặc sản làm quà tại {$marketStop['name']}",
                    'kind' => 'shopping',
                    'dest' => $marketStop,
                ];
            } else {
                $rows[] = ['time' => $shoppingTime, 'activity' => $clusterDef['gift_text'], 'kind' => 'shopping'];
            }

            $rows[] = ['time' => $returnTime, 'activity' => 'Khởi hành về nhà', 'kind' => 'transit'];
        } else {
            $rows[] = [
                'time' => $earlyStart ? '06:30' : '07:00',
                'activity' => $dayNum === 1 ? $clusterDef['breakfast_text'] : 'Ăn sáng, thưởng thức cà phê địa phương',
                'kind' => 'meal',
            ];

            if (!$earlyStart) {
                $rows[] = ['time' => '08:00', 'activity' => $clusterDef['transit_text'], 'kind' => 'transit'];
            }

            $morningCount = $stopCount >= 4 ? 2 : ($stopCount >= 2 ? 1 : $stopCount);
            $morningStops = array_slice($stops, 0, $morningCount);
            $morningTimes = $earlyStart ? ['07:30', '09:30'] : ($morningCount >= 2 ? ['08:45', '10:15'] : ['09:00']);

            foreach ($morningStops as $mIdx => $st) {
                $rows[] = [
                    'time' => $morningTimes[$mIdx] ?? '10:00',
                    'activity' => $this->formatDestinationActivityLabel($st),
                    'kind' => $this->inferDestinationRowKind($st),
                    'dest' => $st,
                ];
            }

            $rows[] = ['time' => '11:30', 'activity' => $clusterDef['lunch_text'], 'kind' => 'meal'];

            $afternoonStops = array_slice($stops, $morningCount);
            $afternoonTimes = count($afternoonStops) >= 2 ? ['13:30', '15:15'] : ['13:45'];
            foreach ($afternoonStops as $aIdx => $st) {
                $rows[] = [
                    'time' => $afternoonTimes[$aIdx] ?? '15:15',
                    'activity' => $this->formatDestinationActivityLabel($st),
                    'kind' => $this->inferDestinationRowKind($st),
                    'dest' => $st,
                ];
            }

            $rows[] = ['time' => '16:45', 'activity' => $clusterDef['sunset_text'], 'kind' => 'checkin'];
            $rows[] = ['time' => '18:30', 'activity' => $clusterDef['dinner_text'], 'kind' => 'rest'];
        }

        $titleSuffix = $isFinalDay && $totalDays > 1
            ? $clusterDef['title_departure']
            : $clusterDef['title_full'];

        $stopNames = array_map(fn(array $s): string => (string) $s['name'], $stops);
        $highlight = $stopNames !== []
            ? $clusterDef['highlight_template'] . ' Điểm dừng nổi bật: ' . implode(', ', $stopNames) . '.'
            : $clusterDef['highlight_template'];

        return $this->materializeDayFromRows(
            dayNum: $dayNum,
            dayCarbon: $dayCarbon,
            areaKey: $clusterKey,
            clusterLabel: (string) $clusterDef['label'],
            titleSuffix: $titleSuffix,
            highlight: $highlight,
            hasWaterway: !empty($clusterDef['has_waterway']),
            rows: $rows,
            vehicle: $vehicle,
            prevLat: $prevLat,
            prevLng: $prevLng,
            prevName: $prevName
        );
    }

    /**
     * Giữ trọn lịch trình chuẩn mẫu Vĩnh Long (Cù lao An Bình – Làng gốm Mang Thít – Trung tâm TP. Vĩnh Long) ở chế độ mặc định `variant = 0`.
     *
     * @param  array<int, array<string, mixed>>  $pool
     * @return array<int, array<string, mixed>>
     */
    private function buildClassicVinhLongBenchmarkDays(
        int $days,
        Carbon $startCarbon,
        array $pool,
        string $vehicle,
        bool $prefersRelaxed,
        float $originLat = self::ORIGIN_LAT,
        float $originLng = self::ORIGIN_LNG,
        string $originName = self::ORIGIN_NAME
    ): array {
        $bySlug = [];
        foreach ($pool as $item) {
            if (!empty($item['slug'])) {
                $bySlug[(string) $item['slug']] = $item;
            }
            $bySlug[Str::slug((string) $item['name'])] = $item;
        }

        $findDest = function (string $canonicalSlug, array $aliases = []) use ($bySlug): ?array {
            foreach (array_merge([$canonicalSlug], $aliases) as $candidate) {
                if (isset($bySlug[$candidate])) {
                    return $bySlug[$candidate];
                }
            }

            return null;
        };

        $cuLaoAnBinh = $findDest('cu-lao-an-binh');
        $vinhSang = $findDest('khu-du-lich-sinh-thai-vinh-sang', ['cu-lao-an-binh-va-kdl-sinh-thai-vinh-sang']);
        $sauGiao = $findDest('vuon-trai-cay-sau-giao', ['vuon-sau-rieng-ri6-binh-hoa-phuoc']);
        $tienChau = $findDest('chua-tien-chau');
        $mangThit = $findDest('lang-gach-gom-mang-thit');
        $tuBuoi = $findDest('nha-gom-tu-buoi');
        $vanThanhMieu = $findDest('van-thanh-mieu-vinh-long');
        $duongGomDo = $findDest('duong-gom-do-va-hoa-vinh-long', ['duong-gom-do-va-hoa']);
        $phatNgocXaLoi = $findDest('chua-phat-ngoc-xa-loi-vinh-long', ['chua-phat-ngoc-xa-loi']);
        $baoTang = $findDest('bao-tang-vinh-long');
        $choVinhLong = $findDest('cho-vinh-long');
        $choNoiTraOn = $findDest('cho-noi-tra-on');
        $chuaPhuocHau = $findDest('chua-phuoc-hau-vuon-kinh-da', ['chua-phuoc-hau']);
        $phamHung = $findDest('khu-luu-niem-pham-hung');

        $plans = [];

        if ($days === 1) {
            $plans[] = [
                'area_key' => 'cu_lao_an_binh',
                'cluster_label' => 'Cù lao An Bình & Làng gốm Vĩnh Long',
                'title_suffix' => 'Khám phá cù lao An Bình & góc đẹp gốm đỏ Vĩnh Long',
                'highlight' => 'Trải nghiệm trọn vẹn miệt vườn sông nước cù lao An Bình, check-in di sản gốm đỏ đặc trưng và mua đặc sản miền Tây làm quà trong ngày.',
                'has_waterway' => true,
                'rows' => [
                    ['time' => '07:00', 'activity' => 'Khởi hành, ăn sáng tại trung tâm Vĩnh Long', 'kind' => 'meal'],
                    ['time' => '08:15', 'activity' => 'Qua phà khám phá cù lao An Bình & Khu du lịch sinh thái Vinh Sang', 'kind' => 'sightseeing', 'dest' => $vinhSang],
                    ['time' => '10:30', 'activity' => 'Ghé Chùa Tiên Châu cổ kính trên cù lao', 'kind' => 'sightseeing', 'dest' => $tienChau],
                    ['time' => '11:30', 'activity' => 'Ăn trưa với đặc sản miền Tây', 'kind' => 'meal'],
                    ['time' => '13:30', 'activity' => 'Tham quan, chụp ảnh lò gạch cổ Làng gạch gốm Mang Thít', 'kind' => 'sightseeing', 'dest' => $mangThit],
                    ['time' => '15:15', 'activity' => 'Ghé Đường Gốm đỏ và Hoa Vĩnh Long', 'kind' => 'checkin', 'dest' => $duongGomDo],
                    ['time' => '16:15', 'activity' => 'Mua đặc sản làm quà tại Chợ Vĩnh Long', 'kind' => 'shopping', 'dest' => $choVinhLong],
                    ['time' => '17:00', 'activity' => 'Khởi hành về nhà', 'kind' => 'transit'],
                ],
            ];
        } else {
            $orchardActivity = $prefersRelaxed
                ? 'Nghỉ ngơi thư giãn dưới tán vườn cây, thưởng thức trái cây tại Vườn trái cây Sáu Giao'
                : 'Nghỉ ngơi, tham quan vườn cây tại Vườn trái cây Sáu Giao';

            $plans[] = [
                'area_key' => 'cu_lao_an_binh',
                'cluster_label' => 'Cù lao An Bình',
                'title_suffix' => 'Khám phá cù lao An Bình',
                'highlight' => 'Trải nghiệm sông nước miền Tây qua phà An Bình, vui chơi sinh thái miệt vườn cây ăn trái, viếng cổ tự Tiên Châu và ngắm hoàng hôn bên sông Cổ Chiên.',
                'has_waterway' => true,
                'rows' => [
                    ['time' => '07:00', 'activity' => 'Khởi hành, ăn sáng', 'kind' => 'meal'],
                    ['time' => '08:30', 'activity' => 'Qua phà khám phá cù lao An Bình', 'kind' => 'sightseeing', 'dest' => $cuLaoAnBinh],
                    ['time' => '09:00', 'activity' => 'Tham quan Khu du lịch sinh thái Vinh Sang', 'kind' => 'sightseeing', 'dest' => $vinhSang],
                    ['time' => '11:30', 'activity' => 'Ăn trưa với đặc sản miền Tây', 'kind' => 'meal'],
                    ['time' => '13:00', 'activity' => $orchardActivity, 'kind' => $prefersRelaxed ? 'rest' : 'sightseeing', 'dest' => $sauGiao],
                    ['time' => '15:00', 'activity' => 'Ghé Chùa Tiên Châu', 'kind' => 'sightseeing', 'dest' => $tienChau],
                    ['time' => '16:30', 'activity' => 'Check-in cảnh sông nước, ngắm hoàng hôn', 'kind' => 'checkin'],
                    ['time' => '18:30', 'activity' => 'Ăn tối, về homestay nghỉ ngơi', 'kind' => 'rest'],
                ],
            ];

            if ($days === 2) {
                $plans[] = [
                    'area_key' => 'lang_gom_mang_thit',
                    'cluster_label' => 'Làng gốm Mang Thít & Góc đẹp Vĩnh Long',
                    'title_suffix' => 'Làng gốm Mang Thít, góc đẹp Vĩnh Long & thư giãn trước khi về',
                    'highlight' => 'Săn ảnh lò gạch cổ Mang Thít buổi sáng nắng đẹp, ghé Nhà Gốm Tư Buôi, check-in Đường Gốm đỏ và mua đặc sản tại Chợ Vĩnh Long trước khi về.',
                    'has_waterway' => false,
                    'rows' => [
                        ['time' => '07:00', 'activity' => 'Ăn sáng, trả phòng homestay', 'kind' => 'meal'],
                        ['time' => '08:00', 'activity' => 'Khởi hành đi Làng gạch gốm Mang Thít', 'kind' => 'transit'],
                        ['time' => '08:45', 'activity' => 'Tham quan, chụp ảnh lò gạch cổ Làng gạch gốm Mang Thít', 'kind' => 'sightseeing', 'dest' => $mangThit],
                        ['time' => '10:45', 'activity' => 'Ghé Nhà Gốm Tư Buôi', 'kind' => 'sightseeing', 'dest' => $tuBuoi],
                        ['time' => '12:00', 'activity' => 'Ăn trưa đặc sản Vĩnh Long', 'kind' => 'meal'],
                        ['time' => '13:30', 'activity' => 'Tham quan Văn Thánh Miếu & Đường Gốm đỏ và Hoa Vĩnh Long', 'kind' => 'checkin', 'dest' => $duongGomDo],
                        ['time' => '15:00', 'activity' => 'Mua đặc sản làm quà tại Chợ Vĩnh Long', 'kind' => 'shopping', 'dest' => $choVinhLong],
                        ['time' => '16:00', 'activity' => 'Khởi hành về nhà', 'kind' => 'transit'],
                    ],
                ];
            } else {
                $plans[] = [
                    'area_key' => 'lang_gom_mang_thit',
                    'cluster_label' => 'Làng gốm Mang Thít & Góc đẹp Vĩnh Long',
                    'title_suffix' => 'Làng gốm và những góc đẹp Vĩnh Long',
                    'highlight' => 'Chiêm ngưỡng vẻ đẹp hoài cổ của hàng trăm lò gạch gốm Mang Thít bên kênh Thầy Cai, khám phá không gian gốm đỏ Tư Buôi, Văn Thánh Miếu và check-in Đường Gốm đỏ và Hoa.',
                    'has_waterway' => false,
                    'rows' => [
                        ['time' => '07:00', 'activity' => 'Ăn sáng', 'kind' => 'meal'],
                        ['time' => '08:00', 'activity' => 'Khởi hành đi Làng gạch gốm Mang Thít', 'kind' => 'transit'],
                        ['time' => '09:00', 'activity' => 'Tham quan, chụp ảnh lò gạch cổ tại Làng gạch gốm Mang Thít', 'kind' => 'sightseeing', 'dest' => $mangThit],
                        ['time' => '11:30', 'activity' => 'Ăn trưa', 'kind' => 'meal'],
                        ['time' => '13:30', 'activity' => 'Ghé Nhà Gốm Tư Buôi', 'kind' => 'sightseeing', 'dest' => $tuBuoi],
                        ['time' => '15:00', 'activity' => 'Tham quan Văn Thánh Miếu Vĩnh Long', 'kind' => 'sightseeing', 'dest' => $vanThanhMieu],
                        ['time' => '16:30', 'activity' => 'Ghé Đường Gốm đỏ và Hoa Vĩnh Long', 'kind' => 'checkin', 'dest' => $duongGomDo],
                        ['time' => '18:30', 'activity' => 'Ăn tối, khám phá Vĩnh Long về đêm', 'kind' => 'meal'],
                    ],
                ];

                if ($days === 4) {
                    $plans[] = [
                        'area_key' => 'tra_on_cau_ke',
                        'cluster_label' => 'Chợ nổi Trà Ôn & Vườn kinh đá',
                        'title_suffix' => 'Sắc màu chợ nổi Trà Ôn & Vườn kinh đá',
                        'highlight' => 'Đón nhịp sinh hoạt thương hồ buổi sớm trên Chợ nổi Trà Ôn, tản bộ giữa Vườn kinh đá Chùa Phước Hậu thanh tịnh và thăm Khu lưu niệm Phạm Hùng.',
                        'has_waterway' => true,
                        'rows' => [
                            ['time' => '06:30', 'activity' => 'Khởi hành đi Trà Ôn, ăn sáng điểm tâm miền Tây', 'kind' => 'meal'],
                            ['time' => '07:30', 'activity' => 'Tham quan, đi ghe khám phá Chợ nổi Trà Ôn trên sông Hậu', 'kind' => 'sightseeing', 'dest' => $choNoiTraOn],
                            ['time' => '09:30', 'activity' => 'Viếng Chùa Phước Hậu (Vườn kinh đá)', 'kind' => 'sightseeing', 'dest' => $chuaPhuocHau],
                            ['time' => '11:30', 'activity' => 'Ăn trưa đặc sản ven sông Hậu', 'kind' => 'meal'],
                            ['time' => '14:00', 'activity' => 'Tham quan Khu lưu niệm Phạm Hùng tại Long Hồ', 'kind' => 'sightseeing', 'dest' => $phamHung],
                            ['time' => '16:30', 'activity' => 'Dạo mát bờ sông, thưởng thức cà phê chiều', 'kind' => 'checkin'],
                            ['time' => '18:30', 'activity' => 'Ăn tối, khám phá ẩm thực đêm Vĩnh Long', 'kind' => 'meal'],
                        ],
                    ];
                }

                $plans[] = [
                    'area_key' => 'trung_tam_vinh_long',
                    'cluster_label' => 'Trung tâm TP. Vĩnh Long',
                    'title_suffix' => 'Tham quan và thư giãn trước khi về',
                    'highlight' => 'Nhịp sinh hoạt buổi sáng nhẹ nhàng, uống cà phê phố sông, viếng Chùa Phật Ngọc Xá Lợi, ghé Bảo tàng Vĩnh Long và mua đặc sản tại Chợ Vĩnh Long trước khi khởi hành về nhà.',
                    'has_waterway' => false,
                    'rows' => [
                        ['time' => '07:00', 'activity' => 'Ăn sáng, uống cà phê', 'kind' => 'meal'],
                        ['time' => '08:00', 'activity' => 'Tham quan Chùa Phật Ngọc Xá Lợi Vĩnh Long', 'kind' => 'sightseeing', 'dest' => $phatNgocXaLoi],
                        ['time' => '09:30', 'activity' => 'Ghé Bảo tàng Vĩnh Long', 'kind' => 'sightseeing', 'dest' => $baoTang],
                        ['time' => '11:00', 'activity' => 'Ăn trưa', 'kind' => 'meal'],
                        ['time' => '12:30', 'activity' => 'Mua đặc sản làm quà tại Chợ Vĩnh Long', 'kind' => 'shopping', 'dest' => $choVinhLong],
                        ['time' => '13:30', 'activity' => 'Khởi hành về nhà', 'kind' => 'transit'],
                    ],
                ];
            }
        }

        $builtDays = [];
        $prevLat = $originLat;
        $prevLng = $originLng;
        $prevName = $originName;

        foreach ($plans as $idx => $plan) {
            $builtDay = $this->materializeDayFromRows(
                dayNum: $idx + 1,
                dayCarbon: $startCarbon->copy()->addDays($idx),
                areaKey: $plan['area_key'],
                clusterLabel: $plan['cluster_label'],
                titleSuffix: $plan['title_suffix'],
                highlight: $plan['highlight'],
                hasWaterway: $plan['has_waterway'],
                rows: $plan['rows'],
                vehicle: $vehicle,
                prevLat: $prevLat,
                prevLng: $prevLng,
                prevName: $prevName
            );

            $builtDays[] = $builtDay;

            if ($builtDay['nodes'] !== []) {
                $lastNode = end($builtDay['nodes']);
                $prevLat = (float) $lastNode['vi_do'];
                $prevLng = (float) $lastNode['kinh_do'];
                $prevName = (string) $lastNode['name'];
            }
        }

        return $builtDays;
    }

    /**
     * Chuyển danh sách dòng timeline thô thành object ngày hoàn chỉnh gồm `schedule` và `nodes`.
     *
     * @param  array<int, array{time: string, activity: string, kind: string, dest?: ?array<string, mixed>}>  $rows
     * @return array<string, mixed>
     */
    private function materializeDayFromRows(
        int $dayNum,
        Carbon $dayCarbon,
        string $areaKey,
        string $clusterLabel,
        string $titleSuffix,
        string $highlight,
        bool $hasWaterway,
        array $rows,
        string $vehicle,
        float $prevLat,
        float $prevLng,
        string $prevName
    ): array {
        $schedule = [];
        $nodes = [];
        $dayDistanceKm = 0.0;
        $dayTravelMinutes = 0;
        $avgSpeedKmh = $vehicle === 'o_to' ? 40.0 : 33.0;
        $rowCount = count($rows);

        foreach ($rows as $idx => $row) {
            $dest = $row['dest'] ?? null;

            if (is_array($dest)) {
                $curLat = (float) $dest['vi_do'];
                $curLng = (float) $dest['kinh_do'];
                $legKm = TuaDuLich::calculateLegDistanceKmBetween($prevLat, $prevLng, $curLat, $curLng);
                $travelMins = $legKm <= 0.0 ? 0 : max(8, (int) round(($legKm / $avgSpeedKmh) * 60));

                $nextTime = $idx + 1 < $rowCount ? $rows[$idx + 1]['time'] : $this->addMinutesToTime($row['time'], 75);
                $durationText = $this->calculateSlotDurationText($row['time'], $nextTime);

                $schedule[] = [
                    'time' => $row['time'],
                    'activity' => $row['activity'],
                    'kind' => $row['kind'],
                    'is_destination' => true,
                    'destination_id' => $dest['id'],
                    'slug' => $dest['slug'],
                    'name' => $dest['name'],
                    'short_desc' => $dest['short_desc'],
                    'image' => $dest['image'],
                    'price' => (int) $dest['price'],
                    'vi_do' => $curLat,
                    'kinh_do' => $curLng,
                    'vi_tri' => $dest['vi_tri'],
                ];

                $nodes[] = [
                    'id' => $dest['id'],
                    'slug' => $dest['slug'],
                    'name' => $dest['name'],
                    'start_time' => $row['time'],
                    'end_time' => $nextTime,
                    'activity' => $row['activity'],
                    'short_desc' => $dest['short_desc'],
                    'image' => $dest['image'],
                    'price' => (int) $dest['price'],
                    'vi_do' => $curLat,
                    'kinh_do' => $curLng,
                    'vi_tri' => $dest['vi_tri'],
                    'day' => $dayNum,
                    'distance_km' => $legKm,
                    'travel_time' => $travelMins,
                    'duration_text' => $durationText,
                    'travel_text' => "Di chuyển {$travelMins} phút (~{$legKm} km) từ {$prevName}",
                ];

                $dayDistanceKm += $legKm;
                $dayTravelMinutes += $travelMins;
                $prevLat = $curLat;
                $prevLng = $curLng;
                $prevName = (string) $dest['name'];
            } else {
                $schedule[] = [
                    'time' => $row['time'],
                    'activity' => $row['activity'],
                    'kind' => $row['kind'],
                    'is_destination' => false,
                    'destination_id' => null,
                    'slug' => null,
                    'name' => null,
                    'short_desc' => null,
                    'image' => null,
                    'price' => 0,
                    'vi_do' => null,
                    'kinh_do' => null,
                    'vi_tri' => null,
                ];
            }
        }

        $dayDistanceKm = round($dayDistanceKm, 1);
        $waterRatio = $hasWaterway ? 0.22 : 0.0;

        return [
            'day' => $dayNum,
            'area_key' => $areaKey,
            'cluster_label' => $clusterLabel,
            'title' => "Ngày {$dayNum} – {$titleSuffix}",
            'date' => $dayCarbon->format('d/m/Y'),
            'date_short' => $dayCarbon->format('d/m'),
            'weekday' => $this->vietnameseWeekday($dayCarbon),
            'highlight' => $highlight,
            'total_distance_km' => $dayDistanceKm,
            'road_km' => round($dayDistanceKm * (1.0 - $waterRatio), 1),
            'water_km' => round($dayDistanceKm * $waterRatio, 1),
            'total_travel_minutes' => $dayTravelMinutes,
            'travel_duration_text' => $this->formatDurationText($dayTravelMinutes),
            'node_count' => count($nodes),
            'schedule' => $schedule,
            'nodes' => $nodes,
        ];
    }

    /**
     * Chấm điểm mức độ phù hợp của từng điểm đến trong CSDL theo chủ đề `$style`, từ khóa ý định và tên nhắc trực tiếp trong `$prompt`.
     *
     * @param  array<string, mixed>  $dest
     * @param  array{
     *     intent_tags: array<int, string>,
     *     normalized_ascii: string
     * }  $parsedPrompt
     */
    public function scoreDestination(array $dest, string $style, array $parsedPrompt): float
    {
        $score = ((float) ($dest['rating'] ?? 4.6)) * 10.0;
        $text = "{$dest['name_ascii']} {$dest['location_ascii']} {$dest['desc_ascii']}";
        $categoryAscii = Str::lower(Str::ascii((string) ($dest['category'] ?? '')));

        if ($this->isDestinationDirectlyMentioned($dest, $parsedPrompt['normalized_ascii'])) {
            $score += 120.0;
        }

        $isBeachSpot = $this->containsAny($text, ['bai bien', 'bien ba dong', 'bien con bung', 'dien gio', 'quat gio', 'duyen hai', 'thanh phu', 'ngap man']);
        $isTempleOrHeritage = $this->containsAny($categoryAscii, ['tam linh', 'di tich', 'van hoa'])
            || $this->containsAny($text, ['chua', 'thien vien', 'van thanh', 'bao tang', 'nha co', 'khu luu niem', 'lang mo']);
        $isOrchardOrEco = $this->containsAny($categoryAscii, ['sinh thai', 'vui choi'])
            || $this->containsAny($text, ['vuon', 'cu lao', 'con ', 'sinh thai', 'miet vuon']);

        if ($style === 'bien_duyen_hai' && $isBeachSpot) {
            $score += 65.0;
        }
        if ($style === 'van_hoa_tam_linh' && $isTempleOrHeritage) {
            $score += 40.0;
        }
        if (in_array($style, ['miet_vuon_lang_gom', 'thu_gian'], true) && $isOrchardOrEco) {
            $score += 25.0;
        }

        foreach ($parsedPrompt['intent_tags'] as $tag) {
            if ($tag === 'bien' && $isBeachSpot) {
                $score += 70.0;
            } elseif ($tag === 'khmer' && $this->containsAny($text, ['khmer', 'ao ba om', 'chua ang', 'chua hang', 'chua co', 'tra vinh'])) {
                $score += 65.0;
            } elseif ($tag === 'ben_tre' && $this->containsAny($text, ['ben tre', 'keo dua', 'con phung', 'con quy', 'lan vuong', 'cai mon', 'my long', 'vam ho'])) {
                $score += 60.0;
            } elseif ($tag === 'lang_gom' && $this->containsAny($text, ['gom', 'lo gach', 'mang thit', 'tu buoi'])) {
                $score += 65.0;
            } elseif ($tag === 'miet_vuon' && $this->containsAny($text, ['cu lao', 'vinh sang', 'vuon', 'trai cay', 'sau rieng', 'cai mon'])) {
                $score += 55.0;
            } elseif ($tag === 'cho_noi' && $this->containsAny($text, ['cho noi', 'tra on', 'phuoc hau', 'vuon kinh da'])) {
                $score += 65.0;
            } elseif ($tag === 'tam_linh' && $isTempleOrHeritage) {
                $score += 50.0;
            }
        }

        return $score;
    }

    /**
     * Kiểm tra xem câu prompt của người dùng có nhắc trực tiếp tên điểm đến cụ thể nào trong CSDL hay không.
     *
     * @param  array<string, mixed>  $dest
     */
    private function isDestinationDirectlyMentioned(array $dest, string $promptAscii): bool
    {
        if ($promptAscii === '') {
            return false;
        }

        $fullName = trim((string) ($dest['name_ascii'] ?? ''));
        if ($fullName !== '' && mb_strlen($fullName) >= 5 && str_contains($promptAscii, $fullName)) {
            return true;
        }

        $shortName = trim((string) preg_replace('/^(khu du lich sinh thai|kdl sinh thai|khu du lich|kdl|khu luu niem|khu di tich|lang nghe|vuon trai cay)\s+/u', '', $fullName));
        $baseBeforeParen = trim(explode('(', $shortName)[0] ?? '');

        if ($baseBeforeParen !== '' && mb_strlen($baseBeforeParen) >= 6 && str_contains($promptAscii, $baseBeforeParen)) {
            return true;
        }

        return false;
    }

    /**
     * Kiểm tra xem toàn bộ pool điểm đến có bất kỳ điểm nào được người dùng gọi tên trực tiếp trong prompt hay không.
     *
     * @param  array<int, array<string, mixed>>  $pool
     */
    private function hasDirectDestinationMention(array $pool, string $promptAscii): bool
    {
        if ($promptAscii === '') {
            return false;
        }

        foreach ($pool as $dest) {
            if ($this->isDestinationDirectlyMentioned($dest, $promptAscii)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tạo nhãn hoạt động tiếng Việt tự nhiên phù hợp với từng loại hình điểm đến (biển, điện gió, chùa, chợ nổi, miệt vườn...).
     *
     * @param  array<string, mixed>  $dest
     */
    private function formatDestinationActivityLabel(array $dest): string
    {
        $name = (string) $dest['name'];
        $nameAscii = (string) ($dest['name_ascii'] ?? '');

        if (str_starts_with($nameAscii, 'bien ')) {
            return "Tắm biển, dạo bãi cát & hóng gió biển tại {$name}";
        }
        if (str_contains($nameAscii, 'dien gio')) {
            return "Check-in cánh đồng tua-bin quạt gió biển tại {$name}";
        }
        if (str_contains($nameAscii, 'cho noi')) {
            return "Đi ghe trải nghiệm không khí thương hồ tại {$name}";
        }
        if (str_starts_with($nameAscii, 'cho ')) {
            return "Mua đặc sản địa phương làm quà tại {$name}";
        }
        if ($this->containsAny($nameAscii, ['chua ', 'thien vien', 'den tho', 'van thanh mieu'])) {
            return "Viếng & vãn cảnh không gian thanh tịnh tại {$name}";
        }
        if ($this->containsAny($nameAscii, ['bao tang', 'khu luu niem', 'lang mo', 'khu di tich', 'nha co'])) {
            return "Tham quan, tìm hiểu kiến trúc & lịch sử tại {$name}";
        }
        if ($this->containsAny($nameAscii, ['lang gach', 'lang nghe', 'nha gom'])) {
            return "Tham quan, khám phá làng nghề & chụp ảnh tại {$name}";
        }
        if (str_contains($nameAscii, 'duong gom') || str_starts_with($nameAscii, 'cau ')) {
            return "Dạo mát & chụp ảnh check-in tại {$name}";
        }
        if (str_starts_with($nameAscii, 'vuon ')) {
            return "Dạo vườn cây trái & thưởng thức trái cây tươi tại {$name}";
        }

        return "Tham quan & trải nghiệm {$name}";
    }

    /**
     * Suy luận loại dòng timeline (`kind`) cho điểm đến.
     *
     * @param  array<string, mixed>  $dest
     */
    private function inferDestinationRowKind(array $dest): string
    {
        $nameAscii = (string) ($dest['name_ascii'] ?? '');

        if (str_starts_with($nameAscii, 'cho ') && !str_contains($nameAscii, 'cho noi')) {
            return 'shopping';
        }
        if ($this->containsAny($nameAscii, ['dien gio', 'duong gom', 'cau my thuan'])) {
            return 'checkin';
        }

        return 'sightseeing';
    }

    /**
     * Tạo cấu hình cụm tự động cho những khu vực mới được thêm từ trang Quản trị (Admin) nằm ngoài 9 cụm mặc định.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>
     */
    private function buildFallbackClusterDefinition(string $clusterKey, array $items): array
    {
        $first = $items[0] ?? null;
        $areaName = $first !== null ? trim(explode(',', (string) $first['vi_tri'])[0] ?? 'Miền Tây') : 'Miền Tây';
        $avgLat = count($items) > 0 ? array_sum(array_column($items, 'vi_do')) / count($items) : self::ORIGIN_LAT;
        $avgLng = count($items) > 0 ? array_sum(array_column($items, 'kinh_do')) / count($items) : self::ORIGIN_LNG;

        return [
            'label' => "Khu vực {$areaName}",
            'title_full' => "Khám phá điểm đến đặc sắc tại {$areaName}",
            'title_departure' => "Tham quan {$areaName}, mua đặc sản & khởi hành về nhà",
            'center_lat' => (float) $avgLat,
            'center_lng' => (float) $avgLng,
            'is_coastal' => false,
            'has_waterway' => false,
            'early_start' => false,
            'style_scores' => [
                'kham_pha_da_dang' => 45,
                'miet_vuon_lang_gom' => 35,
                'thu_gian' => 35,
                'van_hoa_tam_linh' => 35,
                'bien_duyen_hai' => 20,
            ],
            'tag_scores' => ['da_dang' => 35],
            'breakfast_text' => "Ăn sáng, khởi hành khám phá khu vực {$areaName}",
            'transit_text' => "Di chuyển tham quan các điểm nổi bật tại {$areaName}",
            'lunch_text' => 'Ăn trưa với các món đặc sản địa phương',
            'sunset_text' => 'Dạo mát, chụp ảnh lưu niệm & tận hưởng không khí buổi chiều',
            'dinner_text' => 'Ăn tối ẩm thực bản địa, về nơi lưu trú nghỉ ngơi',
            'gift_text' => 'Mua đặc sản địa phương làm quà cho người thân',
            'highlight_template' => "Trải nghiệm không gian cảnh quan, văn hóa và ẩm thực bản địa đặc sắc tại khu vực {$areaName}.",
        ];
    }

    /**
     * Tính bảng dự trù kinh phí tự túc 5 hạng mục cho 1 người (làm tròn 10.000đ) và tổng nhóm.
     *
     * @return array{
     *     note: string,
     *     per_pax_total: int,
     *     group_total: int,
     *     pax: int,
     *     items: array<int, array{key: string, label: string, amount: int}>
     * }
     */
    private function calculateBudgetEstimate(
        int $days,
        int $nights,
        int $pax,
        string $budget,
        string $vehicle,
        int $actualTicketSum,
        float $totalDistanceKm,
        string $durationLower,
        string $originName = self::ORIGIN_NAME
    ): array {
        $multiplier = match ($budget) {
            'Tiết kiệm' => 0.80,
            'Thoải mái' => 1.45,
            default => 1.00,
        };

        $effectiveDistanceKm = max(0.0, $totalDistanceKm);

        if ($vehicle === 'o_to') {
            $vehicleCount = max(1, (int) ceil($pax / 4));
            $rawTransportPerPax = ($vehicleCount * $effectiveDistanceKm * 2500.0) / max(1, $pax);
            $transportAmount = $effectiveDistanceKm > 0.0
                ? max(15000, (int) round($rawTransportPerPax / 1000) * 1000)
                : 0;
            $transportLabel = $pax > 1
                ? "Xăng ô tô ({$vehicleCount} xe, chia {$pax} người)"
                : 'Xăng ô tô';
        } else {
            $vehicleCount = max(1, (int) ceil($pax / 2));
            $rawTransportPerPax = ($vehicleCount * $effectiveDistanceKm * 800.0) / max(1, $pax);
            $transportAmount = $effectiveDistanceKm > 0.0
                ? max(10000, (int) round($rawTransportPerPax / 1000) * 1000)
                : 0;
            $transportLabel = $pax > 1
                ? "Xăng xe máy ({$vehicleCount} xe, chia {$pax} người)"
                : 'Xăng xe máy';
        }

        $roomCount = max(1, (int) ceil($pax / 2));
        $lodgingAmount = $nights > 0
            ? $this->roundToTenThousand((300000 * $roomCount * $nights * $multiplier) / max(1, $pax))
            : 0;
        $lodgingLabel = $nights > 0
            ? ($pax > 1
                ? "Homestay/khách sạn {$nights} đêm ({$roomCount} phòng, chia {$pax} người)"
                : "Homestay/khách sạn {$nights} đêm")
            : 'Lưu trú (đi về trong ngày)';

        $foodAmount = $this->roundToTenThousand(150000 * $days * $multiplier);

        $ticketsAmount = max(0, $actualTicketSum);

        $miscAmount = $this->roundToTenThousand(50000 * $days * $multiplier);

        $items = [
            [
                'key' => 'transport',
                'label' => $transportLabel,
                'amount' => $transportAmount,
            ],
            [
                'key' => 'lodging',
                'label' => $lodgingLabel,
                'amount' => $lodgingAmount,
            ],
            [
                'key' => 'food',
                'label' => "Ăn uống {$days} ngày",
                'amount' => $foodAmount,
            ],
            [
                'key' => 'tickets',
                'label' => 'Vé tham quan, trải nghiệm',
                'amount' => $ticketsAmount,
            ],
            [
                'key' => 'misc',
                'label' => 'Cà phê, phát sinh',
                'amount' => $miscAmount,
            ],
        ];

        $perPaxTotal = $transportAmount + $lodgingAmount + $foodAmount + $ticketsAmount + $miscAmount;

        $formattedDistance = number_format($effectiveDistanceKm, 1, '.', '');

        return [
            'note' => "Ước tính cho 1 người, đi tự túc {$durationLower}; tiền xăng xe tính theo tổng quãng đường (~{$formattedDistance} km) xuất phát từ {$originName}.",
            'per_pax_total' => $perPaxTotal,
            'group_total' => $perPaxTotal * $pax,
            'pax' => $pax,
            'items' => $items,
        ];
    }

    /**
     * Tạo tiêu đề lịch trình phù hợp với chủ đề (biển duyên hải, văn hóa tâm linh, khám phá đa vùng hoặc Vĩnh Long miệt vườn).
     */
    private function buildItineraryTitle(int $days, int $nights, string $style): string
    {
        $suffix = $days > 1 ? "{$days} ngày {$nights} đêm" : 'trong ngày';

        return match ($style) {
            'bien_duyen_hai' => "Lịch trình khám phá Biển & Duyên hải miền Tây {$suffix}",
            'kham_pha_da_dang' => "Lịch trình khám phá đa sắc màu Vĩnh Long & vùng phụ cận {$suffix}",
            'van_hoa_tam_linh' => "Lịch trình văn hóa – tâm linh & di sản Vĩnh Long {$suffix}",
            default => "Lịch trình khám phá Vĩnh Long {$suffix}",
        };
    }

    /**
     * Lời mở đầu tư vấn tự nhiên theo khoảng ngày và chủ đề thực tế của chuyến đi.
     */
    private function buildIntroGreeting(int $days, int $nights, Carbon $start, Carbon $end, string $style): string
    {
        $styleFocusText = match ($style) {
            'bien_duyen_hai' => 'Lịch trình ưu tiên trải nghiệm tắm biển, đón gió biển trong lành, check-in cánh đồng điện gió ngoài khơi, thưởng thức hải sản tươi sống và nghỉ ngơi thư thái.',
            'kham_pha_da_dang' => 'Lịch trình kết hợp đa dạng nhiều cụm điểm đến đặc sắc từ miệt vườn sông nước, làng nghề truyền thống đến văn hóa bản địa và vùng duyên hải để chuyến đi luôn mới mẻ.',
            'van_hoa_tam_linh' => 'Lịch trình ưu tiên khám phá di sản kiến trúc, viếng các ngôi cổ tự thanh tịnh, tìm hiểu chiều sâu văn hóa – lịch sử và thưởng thức đặc sản địa phương với nhịp đi vừa phải.',
            'thu_gian' => 'Lịch trình ưu tiên nhịp sinh hoạt thư giãn nhẹ nhàng, hóng gió sông nước, nghỉ ngơi dưới tán vườn cây ăn trái và thưởng thức đặc sản địa phương, không chạy lịch quá dày.',
            default => 'Lịch trình ưu tiên tham quan cảnh đẹp miền Tây, trải nghiệm miệt vườn, check-in, thưởng thức đặc sản và nghỉ ngơi thoải mái, không chạy lịch quá dày.',
        };

        $regionName = $style === 'bien_duyen_hai' ? 'biển duyên hải & miền Tây' : 'Vĩnh Long';

        if ($days === 1) {
            return "Mình sẽ lên cho bạn lịch trình du lịch {$regionName} trong ngày, khởi hành ngày {$start->format('d/m/Y')}. {$styleFocusText}";
        }

        $startLabel = $start->year === $end->year
            ? $start->format('d/m')
            : $start->format('d/m/Y');

        return "Mình sẽ lên cho bạn lịch trình du lịch {$regionName} {$days} ngày {$nights} đêm, từ ngày {$startLabel} đến {$end->format('d/m/Y')}. {$styleFocusText}";
    }

    /**
     * Gợi ý phương tiện di chuyển phù hợp theo xe máy/ô tô và cung đường.
     */
    private function buildIntroVehicle(string $vehicle, int $pax, string $style): string
    {
        if ($style === 'bien_duyen_hai') {
            if ($vehicle === 'o_to') {
                return "Mình đề xuất di chuyển bằng ô tô cá nhân cho nhóm {$pax} người theo trục Quốc lộ 53 / cung đường duyên hải rất êm ái, thuận tiện mang theo đồ đi biển và mua hải sản làm quà.";
            }

            return 'Mình đề xuất đi bằng xe máy cá nhân dọc cung đường về biển Duyên Hải – Cồn Bửng thoáng đãng, dễ dàng dừng chụp ảnh cánh đồng điện gió và các bãi biển hoang sơ.';
        }

        if ($vehicle === 'o_to') {
            return "Mình đề xuất đi bằng ô tô cá nhân cho nhóm {$pax} người, kết hợp qua phà hoặc gửi xe bến tàu thuận tiện để khám phá các cụm sinh thái, làng nghề và văn hóa địa phương.";
        }

        return 'Mình đề xuất đi bằng xe máy cá nhân, kết hợp qua phà khám phá các điểm du lịch sinh thái, làng nghề và văn hóa địa phương một cách linh hoạt nhất.';
    }

    /**
     * Giải thích chiến lược gom cụm địa lý thực tế dựa trên các cụm được chọn.
     *
     * @param  array<int, string>  $selectedClusterLabels
     */
    private function buildIntroStrategy(string $style, array $selectedClusterLabels): string
    {
        $chainText = implode(' → ', array_unique(array_filter($selectedClusterLabels)));

        if ($style === 'bien_duyen_hai') {
            return "Mình sắp xếp lộ trình ưu tiên hướng biển & duyên hải ({$chainText}), gom các điểm gần nhau trong cùng một ngày để bạn có trọn thời gian tắm biển, săn hoàng hôn điện gió và thưởng thức hải sản.";
        }

        if ($style === 'kham_pha_da_dang') {
            return "Mình chia hành trình theo chuỗi cụm liên hoàn ({$chainText}), mỗi ngày một sắc thái cảnh quan khác nhau và có thể bấm \"Đổi gợi ý điểm đến khác\" để xoay vòng khám phá thêm nhiều tọa độ mới.";
        }

        if ($style === 'van_hoa_tam_linh') {
            return "Mình chọn lịch trình theo chuỗi không gian văn hóa – tâm linh – di sản ({$chainText}), gom gọn theo từng cụm khu vực để hành trình trang nhã và tiết kiệm thời gian di chuyển.";
        }

        if ($style === 'thu_gian') {
            return "Mình chọn lịch trình theo nhịp nghỉ dưỡng thư thái ({$chainText}), chia theo từng khu vực gần nhau để bạn có nhiều thời gian tận hưởng thiên nhiên mà không bị mệt.";
        }

        return 'Mình chọn lịch trình theo hướng kết hợp miệt vườn – làng gốm – văn hóa – check-in, chia theo từng khu vực để đỡ mất thời gian di chuyển.';
    }

    /**
     * Danh mục địa danh dự phòng toàn vùng (Vĩnh Long, Biển Duyên Hải, Trà Vinh, Bến Tre) khi CSDL chưa seed hoặc chạy unit test độc lập.
     *
     * @return array<int, array{
     *     name: string,
     *     slug: string,
     *     aliases: array<int, string>,
     *     category: string,
     *     vi_tri: string,
     *     vi_do: float,
     *     kinh_do: float,
     *     price: int,
     *     rating: float,
     *     short_desc: string
     * }>
     */
    public function getBuiltinLandmarkCatalog(): array
    {
        return [
            [
                'name' => 'Cù lao An Bình',
                'slug' => 'cu-lao-an-binh',
                'aliases' => ['cu-lao-an-binh'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Long Hồ, Vĩnh Long',
                'vi_do' => 10.2700,
                'kinh_do' => 105.9800,
                'price' => 0,
                'rating' => 4.9,
                'short_desc' => 'Cù lao xanh mát giữa sông Cổ Chiên nổi tiếng với miệt vườn cây ăn trái trù phú và không gian sông nước hiền hòa.',
            ],
            [
                'name' => 'Khu du lịch sinh thái Vinh Sang',
                'slug' => 'khu-du-lich-sinh-thai-vinh-sang',
                'aliases' => ['cu-lao-an-binh-va-kdl-sinh-thai-vinh-sang', 'kdl-sinh-thai-vinh-sang'],
                'category' => 'Vui chơi',
                'vi_tri' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2635,
                'kinh_do' => 105.9753,
                'price' => 50000,
                'rating' => 4.7,
                'short_desc' => 'Điểm vui chơi sinh thái miệt vườn đặc trưng với vườn cây trái, trò chơi dân gian, trượt cỏ và tát mương bắt cá.',
            ],
            [
                'name' => 'Vườn trái cây Sáu Giao',
                'slug' => 'vuon-trai-cay-sau-giao',
                'aliases' => ['vuon-trai-cay-sau-giao'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2680,
                'kinh_do' => 105.9780,
                'price' => 40000,
                'rating' => 4.8,
                'short_desc' => 'Vườn chôm chôm, nhãn và trái cây theo mùa xum xuê trên cù lao An Bình, tự tay hái và thưởng thức tại vườn.',
            ],
            [
                'name' => 'Nhà cổ Cai Cường',
                'slug' => 'nha-co-cai-cuong',
                'aliases' => ['nha-co-cai-cuong'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2745,
                'kinh_do' => 105.9875,
                'price' => 20000,
                'rating' => 4.7,
                'short_desc' => 'Ngôi nhà cổ hơn trăm năm tuổi mang kiến trúc giao thoa Pháp – Việt độc đáo bên bờ rạch Cái Muối.',
            ],
            [
                'name' => 'Chùa Tiên Châu',
                'slug' => 'chua-tien-chau',
                'aliases' => ['chua-tien-chau'],
                'category' => 'Tâm linh',
                'vi_tri' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2608,
                'kinh_do' => 105.9725,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Ngôi cổ tự lâu đời nhất Vĩnh Long nằm yên bình trên cù lao An Bình, Di tích lịch sử – văn hóa cấp Quốc gia.',
            ],
            [
                'name' => 'Vườn sầu riêng Ri6 Bình Hòa Phước',
                'slug' => 'vuon-sau-rieng-ri6-binh-hoa-phuoc',
                'aliases' => ['vuon-sau-rieng-ri6-binh-hoa-phuoc'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2810,
                'kinh_do' => 105.9920,
                'price' => 50000,
                'rating' => 4.8,
                'short_desc' => 'Quê hương giống sầu riêng Ri6 cơm vàng hạt lép trứ danh trên vùng đất phù sa Bình Hòa Phước.',
            ],
            [
                'name' => 'Làng gạch gốm Mang Thít',
                'slug' => 'lang-gach-gom-mang-thit',
                'aliases' => ['lo-gach-mang-thit'],
                'category' => 'Di tích',
                'vi_tri' => 'Mang Thít, Vĩnh Long',
                'vi_do' => 10.1856,
                'kinh_do' => 106.0125,
                'price' => 0,
                'rating' => 4.9,
                'short_desc' => 'Di sản đương đại "Vương quốc đỏ" với những dãy lò gạch gốm cổ hình chóp soi bóng bên dòng kênh Thầy Cai.',
            ],
            [
                'name' => 'Nhà Gốm Tư Buôi',
                'slug' => 'nha-gom-tu-buoi',
                'aliases' => ['nha-gom-tu-buoi'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Phường 5, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2475,
                'kinh_do' => 105.9862,
                'price' => 30000,
                'rating' => 4.8,
                'short_desc' => 'Không gian kiến trúc nhà truyền thống ba gian Nam Bộ được chế tác hoàn toàn bằng gốm đỏ Vĩnh Long.',
            ],
            [
                'name' => 'Văn Thánh Miếu Vĩnh Long',
                'slug' => 'van-thanh-mieu-vinh-long',
                'aliases' => ['van-thanh-mieu'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Phường 4, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2431,
                'kinh_do' => 105.9734,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Một trong ba Văn Thánh Miếu đầu tiên tại Nam Bộ rợp bóng hàng sao trăm tuổi bên sông Long Hồ.',
            ],
            [
                'name' => 'Đường Gốm đỏ và Hoa Vĩnh Long',
                'slug' => 'duong-gom-do-va-hoa-vinh-long',
                'aliases' => ['duong-gom-do-va-hoa', 'duong-gom-do-vinh-long'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Phường 9, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2512,
                'kinh_do' => 105.9638,
                'price' => 0,
                'rating' => 4.9,
                'short_desc' => 'Tuyến đường nghệ thuật gốm đỏ dài bậc nhất Việt Nam, điểm dạo mát và check-in biểu tượng của TP. Vĩnh Long.',
            ],
            [
                'name' => 'Chùa Phật Ngọc Xá Lợi Vĩnh Long',
                'slug' => 'chua-phat-ngoc-xa-loi-vinh-long',
                'aliases' => ['chua-phat-ngoc-xa-loi'],
                'category' => 'Tâm linh',
                'vi_tri' => 'Tân Ngãi, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2645,
                'kinh_do' => 105.9218,
                'price' => 0,
                'rating' => 4.9,
                'short_desc' => 'Ngôi chùa uy nghi gần cầu Mỹ Thuận nổi bật với bảo tháp cao 45m và không gian Phật giáo trang nghiêm.',
            ],
            [
                'name' => 'Bảo tàng Vĩnh Long',
                'slug' => 'bao-tang-vinh-long',
                'aliases' => ['bao-tang-vinh-long'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Phường 1, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2548,
                'kinh_do' => 105.9739,
                'price' => 0,
                'rating' => 4.7,
                'short_desc' => 'Nơi lưu giữ hiện vật lịch sử, văn hóa vùng đất Vĩnh Long trong khuôn viên cổ thụ đối diện bến sông Cổ Chiên.',
            ],
            [
                'name' => 'Chợ Vĩnh Long',
                'slug' => 'cho-vinh-long',
                'aliases' => ['cho-vinh-long'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Phường 1, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2542,
                'kinh_do' => 105.9758,
                'price' => 0,
                'rating' => 4.7,
                'short_desc' => 'Khu chợ trung tâm nhộn nhịp, thuận tiện mua bánh tét, nem, bưởi Năm Roi và trái cây miền Tây làm quà.',
            ],
            [
                'name' => 'Cầu Mỹ Thuận',
                'slug' => 'cau-my-thuan',
                'aliases' => ['cau-my-thuan'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Tân Hòa, TP. Vĩnh Long, Vĩnh Long',
                'vi_do' => 10.2789,
                'kinh_do' => 105.9108,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Cây cầu dây văng biểu tượng bắc qua sông Tiền, điểm ngắm hoàng hôn sông nước ấn tượng tại cửa ngõ Vĩnh Long.',
            ],
            [
                'name' => 'Khu lưu niệm Phạm Hùng',
                'slug' => 'khu-luu-niem-pham-hung',
                'aliases' => ['khu-luu-niem-pham-hung'],
                'category' => 'Di tích',
                'vi_tri' => 'Long Phước, Long Hồ, Vĩnh Long',
                'vi_do' => 10.2158,
                'kinh_do' => 105.9845,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Khu di tích lịch sử trang nghiêm giữa vườn cây xanh mát tưởng niệm Chủ tịch Hội đồng Bộ trưởng Phạm Hùng.',
            ],
            [
                'name' => 'Chợ nổi Trà Ôn',
                'slug' => 'cho-noi-tra-on',
                'aliases' => ['cho-noi-tra-on'],
                'category' => 'Văn hóa',
                'vi_tri' => 'Trà Ôn, Vĩnh Long',
                'vi_do' => 9.9614,
                'kinh_do' => 105.9186,
                'price' => 0,
                'rating' => 4.7,
                'short_desc' => 'Chợ nổi truyền thống trên sông Hậu mang đậm nét văn hóa giao thương nông sản mộc mạc của miền sông nước.',
            ],
            [
                'name' => 'Chùa Phước Hậu (Vườn kinh đá)',
                'slug' => 'chua-phuoc-hau-vuon-kinh-da',
                'aliases' => ['chua-phuoc-hau'],
                'category' => 'Tâm linh',
                'vi_tri' => 'Trà Ôn, Vĩnh Long',
                'vi_do' => 9.9723,
                'kinh_do' => 105.9087,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Ngôi tổ đình thanh tịnh bên bờ sông Hậu nổi tiếng với khu vườn hàng trăm phiến đá xanh khắc kinh Phật.',
            ],
            [
                'name' => 'Cù lao Tân Quy',
                'slug' => 'cu-lao-tan-quy',
                'aliases' => ['cu-lao-tan-quy'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Cầu Kè, Trà Vinh',
                'vi_do' => 9.8920,
                'kinh_do' => 106.0520,
                'price' => 40000,
                'rating' => 4.8,
                'short_desc' => 'Cù lao trù phú giữa sông Hậu nổi tiếng với vườn măng cụt, chôm chôm và sầu riêng chín cây.',
            ],
            [
                'name' => 'Biển Ba Động',
                'slug' => 'bien-ba-dong',
                'aliases' => ['bien-ba-dong'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Duyên Hải, Trà Vinh',
                'vi_do' => 9.6840,
                'kinh_do' => 106.5680,
                'price' => 0,
                'rating' => 4.7,
                'short_desc' => 'Bãi biển duyên hải miền Tây nổi tiếng với bãi cát thoải dài, rặng phi lao rì rào và hải sản tươi sống.',
            ],
            [
                'name' => 'Điện Gió Đông Hải',
                'slug' => 'dien-gio-dong-hai',
                'aliases' => ['dien-gio-dong-hai'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Duyên Hải, Trà Vinh',
                'vi_do' => 9.6120,
                'kinh_do' => 106.5350,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Cánh đồng tua-bin quạt gió khổng lồ vươn ra biển khơi tuyệt đẹp, tọa độ săn hoàng hôn biển ấn tượng.',
            ],
            [
                'name' => 'Thiền viện Trúc Lâm Trà Vinh',
                'slug' => 'thien-vien-truc-lam-tra-vinh',
                'aliases' => ['thien-vien-truc-lam-tra-vinh'],
                'category' => 'Tâm linh',
                'vi_tri' => 'Duyên Hải, Trà Vinh',
                'vi_do' => 9.6750,
                'kinh_do' => 106.5520,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Ngôi thiền viện uy nghi gần khu du lịch biển Ba Động mang kiến trúc Phật giáo Trúc Lâm thanh tịnh.',
            ],
            [
                'name' => 'Biển Cồn Bửng',
                'slug' => 'bien-con-bung',
                'aliases' => ['bien-con-bung'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Thạnh Phú, Bến Tre',
                'vi_do' => 9.8820,
                'kinh_do' => 106.6120,
                'price' => 0,
                'rating' => 4.6,
                'short_desc' => 'Bãi biển hoang sơ mang vẻ đẹp êm đềm của vùng duyên hải ngập mặn Thạnh Phú với hải sản dân dã tươi ngon.',
            ],
            [
                'name' => 'Sân chim Vàm Hồ',
                'slug' => 'san-chim-vam-ho',
                'aliases' => ['san-chim-vam-ho'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Ba Tri, Bến Tre',
                'vi_do' => 10.1340,
                'kinh_do' => 106.5620,
                'price' => 40000,
                'rating' => 4.7,
                'short_desc' => 'Khu bảo tồn sinh thái rừng ngập mặn ven sông Ba Lai với hàng vạn cá thể cò, vạc trú ngụ.',
            ],
            [
                'name' => 'Lăng mộ Nguyễn Đình Chiểu',
                'slug' => 'lang-mo-nguyen-dinh-chieu',
                'aliases' => ['khu-di-tich-nguyen-dinh-chieu'],
                'category' => 'Di tích',
                'vi_tri' => 'Ba Tri, Bến Tre',
                'vi_do' => 10.0512,
                'kinh_do' => 106.5925,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Khu di tích Quốc gia đặc biệt tưởng niệm Danh nhân văn hóa thế giới Nguyễn Đình Chiểu.',
            ],
            [
                'name' => 'Ao Bà Om',
                'slug' => 'ao-ba-om',
                'aliases' => ['ao-ba-om'],
                'category' => 'Di tích',
                'vi_tri' => 'TP. Trà Vinh, Trà Vinh',
                'vi_do' => 9.9312,
                'kinh_do' => 106.3115,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Danh thắng cấp Quốc gia tĩnh lặng với mặt hồ trong xanh và hàng trăm cây sao, dầu cổ thụ bộ rễ kỳ thú.',
            ],
            [
                'name' => 'Chùa Âng (Angkorajaborey)',
                'slug' => 'chua-ang-angkorajaborey',
                'aliases' => ['chua-ang-va-bao-tang-van-hoa-dan-toc-khmer', 'chua-ang'],
                'category' => 'Tâm linh',
                'vi_tri' => 'TP. Trà Vinh, Trà Vinh',
                'vi_do' => 9.9320,
                'kinh_do' => 106.3105,
                'price' => 0,
                'rating' => 4.9,
                'short_desc' => 'Ngôi chùa Khmer cổ kính hơn nghìn năm tuổi lộng lẫy bậc nhất nằm cạnh danh thắng Ao Bà Om.',
            ],
            [
                'name' => 'Chùa Hang (Kompong Chrêy)',
                'slug' => 'chua-hang-kompong-chrey',
                'aliases' => ['chua-hang-kompong-chray', 'chua-hang'],
                'category' => 'Tâm linh',
                'vi_tri' => 'Châu Thành, Trà Vinh',
                'vi_do' => 9.8785,
                'kinh_do' => 106.2950,
                'price' => 0,
                'rating' => 4.8,
                'short_desc' => 'Ngôi chùa Khmer độc đáo với cổng vòm như hang động và xưởng điêu khắc gỗ gốc cây nghệ thuật.',
            ],
            [
                'name' => 'Vườn trái cây Cái Mơn',
                'slug' => 'vuon-trai-cay-cai-mon',
                'aliases' => ['vuon-trai-cay-cai-mon'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Chợ Lách, Bến Tre',
                'vi_do' => 10.2015,
                'kinh_do' => 106.1280,
                'price' => 40000,
                'rating' => 4.8,
                'short_desc' => 'Vương quốc trái cây, cây giống và hoa kiểng trù phú bậc nhất miền Tây giáp ranh Vĩnh Long.',
            ],
            [
                'name' => 'Cồn Phụng',
                'slug' => 'con-phung',
                'aliases' => ['con-phung'],
                'category' => 'Sinh thái',
                'vi_tri' => 'Châu Thành, Bến Tre',
                'vi_do' => 10.3347,
                'kinh_do' => 106.3392,
                'price' => 50000,
                'rating' => 4.7,
                'short_desc' => 'Khu du lịch sinh thái tứ linh nổi tiếng trên sông Tiền với cảnh quan sông nước và làng nghề kẹo dừa.',
            ],
            [
                'name' => 'KDL sinh thái Lan Vương',
                'slug' => 'kdl-sinh-thai-lan-vuong',
                'aliases' => ['khu-du-lich-lan-vuong'],
                'category' => 'Vui chơi',
                'vi_tri' => 'TP. Bến Tre, Bến Tre',
                'vi_do' => 10.2285,
                'kinh_do' => 106.3520,
                'price' => 30000,
                'rating' => 4.7,
                'short_desc' => 'Không gian miệt vườn rộn ràng với các trò chơi dân gian chèo xuồng, đi cầu dây và tát mương bắt cá.',
            ],
        ];
    }

    /**
     * Kiểm tra chuỗi có chứa ít nhất một từ khóa trong danh sách hay không.
     *
     * @param  array<int, string>  $needles
     */
    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Lấy giá trị nhỏ hơn giữa hai số nguyên có thể null.
     */
    private function minNullableInt(?int $a, ?int $b): ?int
    {
        if ($a === null) {
            return $b;
        }
        if ($b === null) {
            return $a;
        }

        return min($a, $b);
    }

    /**
     * Tìm vị trí xuất hiện sớm nhất của một nhóm từ khóa không dấu trong chuỗi.
     *
     * @param  array<int, string>  $keywords
     */
    private function earliestKeywordPosition(string $haystackAscii, array $keywords): ?int
    {
        $earliest = null;
        foreach ($keywords as $kw) {
            $pos = mb_strpos($haystackAscii, $kw);
            if ($pos !== false && ($earliest === null || $pos < $earliest)) {
                $earliest = $pos;
            }
        }

        return $earliest;
    }

    /**
     * Chuẩn hóa ngày khởi hành an toàn, mặc định sau 3 ngày nếu rỗng hoặc sai định dạng.
     */
    private function parseStartDate(?string $startDate): Carbon
    {
        $raw = trim((string) $startDate);
        if ($raw !== '') {
            try {
                return Carbon::parse($raw)->startOfDay();
            } catch (Throwable) {
                return now()->addDays(3)->startOfDay();
            }
        }

        return now()->addDays(3)->startOfDay();
    }

    /**
     * Trả về thứ trong tuần bằng tiếng Việt chuẩn.
     */
    private function vietnameseWeekday(Carbon $date): string
    {
        return match ($date->dayOfWeek) {
            Carbon::MONDAY => 'Thứ Hai',
            Carbon::TUESDAY => 'Thứ Ba',
            Carbon::WEDNESDAY => 'Thứ Tư',
            Carbon::THURSDAY => 'Thứ Năm',
            Carbon::FRIDAY => 'Thứ Sáu',
            Carbon::SATURDAY => 'Thứ Bảy',
            default => 'Chủ Nhật',
        };
    }

    /**
     * Cộng thêm số phút vào chuỗi giờ HH:MM.
     */
    private function addMinutesToTime(string $hm, int $addMinutes): string
    {
        [$h, $m] = array_map('intval', explode(':', $hm));
        $total = min(23 * 60 + 55, max(0, ($h * 60) + $m + $addMinutes));

        return sprintf('%02d:%02d', intdiv($total, 60), $total % 60);
    }

    /**
     * Tính chuỗi thời lượng giữa hai mốc giờ HH:MM.
     */
    private function calculateSlotDurationText(string $startHm, string $endHm): string
    {
        [$sh, $sm] = array_map('intval', explode(':', $startHm));
        [$eh, $em] = array_map('intval', explode(':', $endHm));
        $diff = max(30, (($eh * 60) + $em) - (($sh * 60) + $sm));

        return $this->formatDurationText($diff);
    }

    /**
     * Định dạng số phút thành chuỗi giờ/phút gọn gàng.
     */
    private function formatDurationText(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0 phút';
        }

        $hours = intdiv($minutes, 60);
        $rem = $minutes % 60;

        if ($hours > 0 && $rem > 0) {
            return "{$hours}h {$rem}m";
        }
        if ($hours > 0) {
            return "{$hours}h";
        }

        return "{$rem} phút";
    }

    /**
     * Làm tròn số tiền đến bội số 10.000đ gần nhất.
     */
    private function roundToTenThousand(float|int $amount): int
    {
        return (int) (round(((float) $amount) / 10000) * 10000);
    }

    /**
     * Gọi TuaDuLich::resolveImageUrl an toàn kể cả khi chạy trong môi trường unit test độc lập.
     */
    private function safeResolveImageUrl(?string $rawUrl): string
    {
        try {
            return TuaDuLich::resolveImageUrl($rawUrl);
        } catch (Throwable) {
            return $rawUrl !== null && trim($rawUrl) !== ''
                ? trim($rawUrl)
                : '/images/vinh_long_sunset.jpg';
        }
    }
}
