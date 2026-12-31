<?php

namespace Tests\Feature;

use App\Models\KeHoachDaLuu;
use App\Models\User;
use App\Services\SmartItineraryService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use ReflectionMethod;
use Tests\TestCase;

class SmartItineraryPlannerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_smart_itinerary_defaults_origin_to_tvu(): void
    {
        /** @var SmartItineraryService $service */
        $service = app(SmartItineraryService::class);
        $itinerary = $service->generate(days: 2, pax: 2, budget: 'Tiêu chuẩn', vehicle: 'xe_may');

        $this->assertSame('Trường Đại học Trà Vinh (TVU)', $itinerary['origin']['name']);
        $this->assertEqualsWithDelta(9.9234, $itinerary['origin']['lat'], 0.0001);
        $this->assertEqualsWithDelta(106.3465, $itinerary['origin']['lng'], 0.0001);
        $this->assertStringContainsString('Trường Đại học Trà Vinh (TVU)', $itinerary['budget_estimate']['note']);
    }

    public function test_smart_itinerary_uses_current_geolocation_origin_when_provided(): void
    {
        $response = $this->get(route('planner', [
            'days' => 2,
            'pax' => 2,
            'origin_lat' => 10.0452,
            'origin_lng' => 105.7469,
            'origin_name' => 'Vị trí hiện tại của bạn',
        ]));

        $response->assertOk();
        $response->assertSee('Vị trí hiện tại của bạn');
        $response->assertSee('10.0452');
        $response->assertSee('105.7469');
    }

    public function test_fuel_cost_is_calculated_by_distance_rather_than_days(): void
    {
        /** @var SmartItineraryService $service */
        $service = app(SmartItineraryService::class);
        $method = new ReflectionMethod(SmartItineraryService::class, 'calculateBudgetEstimate');
        $method->setAccessible(true);

        $oneDayEstimate = $method->invoke($service, 1, 0, 2, 'Tiêu chuẩn', 'xe_may', 50000, 100.0, 'trong ngày');
        $threeDaySameDistance = $method->invoke($service, 3, 2, 2, 'Tiêu chuẩn', 'xe_may', 50000, 100.0, '3 ngày 2 đêm');
        $threeHundredKmTwoPax = $method->invoke($service, 3, 2, 2, 'Tiêu chuẩn', 'xe_may', 50000, 300.0, '3 ngày 2 đêm');
        $threeHundredKmOnePax = $method->invoke($service, 3, 2, 1, 'Tiêu chuẩn', 'xe_may', 50000, 300.0, '3 ngày 2 đêm');

        $extractItem = static function (array $estimate, string $key): int {
            foreach ($estimate['items'] as $item) {
                if (($item['key'] ?? '') === $key) {
                    return (int) $item['amount'];
                }
            }

            return -1;
        };

        // 100 km xe máy (800đ/km) cho 2 người (1 xe chia 2) = 40.000đ/người, không phụ thuộc số ngày
        $this->assertSame(40000, $extractItem($oneDayEstimate, 'transport'));
        $this->assertSame(40000, $extractItem($threeDaySameDistance, 'transport'));
        // 300 km xe máy: 2 người (1 xe chia 2) = 120.000đ/người (nhóm = 240.000đ); 1 người = 240.000đ/người
        $this->assertSame(120000, $extractItem($threeHundredKmTwoPax, 'transport'));
        $this->assertSame(240000, $extractItem($threeHundredKmOnePax, 'transport'));

        // Homestay 2 đêm (300.000đ/phòng/đêm): 2 người chung 1 phòng = 300.000đ/người; 1 người = 600.000đ/người
        $this->assertSame(300000, $extractItem($threeHundredKmTwoPax, 'lodging'));
        $this->assertSame(600000, $extractItem($threeHundredKmOnePax, 'lodging'));

        // Vé tham quan, ăn uống, phát sinh tính riêng theo từng người (không chia)
        $this->assertSame(50000, $extractItem($threeDaySameDistance, 'tickets'));
        $this->assertSame(450000, $extractItem($threeDaySameDistance, 'food'));
        $this->assertSame(450000, $extractItem($threeHundredKmOnePax, 'food'));
    }

    public function test_guest_cannot_save_or_view_saved_itineraries(): void
    {
        $this->get(route('planner.saved.index'))->assertRedirect(route('login'));
        $this->postJson(route('planner.saved.store'), [])->assertStatus(401);
    }

    public function test_authenticated_user_can_save_view_reopen_and_delete_smart_itinerary(): void
    {
        $user = User::query()->create([
            'ten' => 'Tester TVU 1',
            'email' => 'tester_tvu_1_'.uniqid().'@example.com',
            'mat_khau' => bcrypt('password123'),
            'vai_tro' => 'khach_hang',
        ]);
        $otherUser = User::query()->create([
            'ten' => 'Tester TVU 2',
            'email' => 'tester_tvu_2_'.uniqid().'@example.com',
            'mat_khau' => bcrypt('password123'),
            'vai_tro' => 'khach_hang',
        ]);

        /** @var SmartItineraryService $service */
        $service = app(SmartItineraryService::class);
        $generated = $service->generate(days: 2, pax: 2, budget: 'Tiêu chuẩn', vehicle: 'xe_may');

        $session = [
            'is_logged_in' => true,
            'user_id' => $user->id,
            'user_name' => $user->ten,
            'user' => $user,
        ];

        $saveResponse = $this->withSession($session)->postJson(route('planner.saved.store'), [
            'title' => 'Lịch trình TVU - Trà Vinh 2N1Đ',
            'days' => 2,
            'pax' => 2,
            'budget' => 'Tiêu chuẩn',
            'vehicle' => 'xe_may',
            'style' => 'miet_vuon_lang_gom',
            'start_date' => $generated['start_date'],
            'prompt' => '',
            'total_distance_km' => $generated['total_distance_km'],
            'per_pax_total' => $generated['total_price_per_pax'],
            'origin' => $generated['origin'],
            'itinerary' => $generated,
        ]);

        $saveResponse->assertCreated()->assertJsonStructure(['message', 'id', 'share_token', 'share_url', 'open_url', 'saved_list_url']);
        $savedId = (int) $saveResponse->json('id');
        $shareToken = (string) $saveResponse->json('share_token');

        $this->assertNotEmpty($shareToken);

        // Khách không đăng nhập vẫn mở được link chia sẻ công khai
        $this->get(route('planner', ['share' => $shareToken]))
            ->assertOk()
            ->assertSee('Lịch trình TVU - Trà Vinh 2N1Đ');

        $this->assertDatabaseHas('ke_hoach_da_luu', [
            'id' => $savedId,
            'id_nguoi_dung' => $user->id,
            'tieu_de' => 'Lịch trình TVU - Trà Vinh 2N1Đ',
        ]);

        // Xem danh sách đã lưu
        $this->withSession($session)
            ->get(route('planner.saved.index'))
            ->assertOk()
            ->assertSee('Lịch trình TVU - Trà Vinh 2N1Đ');

        // Mở lại lịch trình đã lưu trên trang planner
        $this->withSession($session)
            ->get(route('planner', ['saved' => $savedId]))
            ->assertOk()
            ->assertSee('Trường Đại học Trà Vinh (TVU)');

        // Người dùng khác không thể xóa lịch trình này
        $this->withSession([
            'is_logged_in' => true,
            'user_id' => $otherUser->id,
            'user_name' => $otherUser->ten,
            'user' => $otherUser,
        ])->deleteJson(route('planner.saved.destroy', $savedId))->assertForbidden();

        // Chủ sở hữu xóa thành công
        $this->withSession($session)
            ->delete(route('planner.saved.destroy', $savedId))
            ->assertRedirect(route('planner.saved.index'));

        $this->assertNull(KeHoachDaLuu::find($savedId));
    }

    public function test_login_with_redirect_query_returns_user_to_smart_planner(): void
    {
        $user = User::query()->create([
            'ten' => 'Tester Redirect',
            'email' => 'tester_redirect_'.uniqid().'@example.com',
            'mat_khau' => bcrypt('password123'),
            'vai_tro' => 'khach_hang',
        ]);

        $this->get(route('login', ['redirect' => '/ai-planner?days=2']))->assertOk();

        $this->post(route('login'), [
            'tenDangNhap' => $user->email,
            'matKhau' => 'password123',
        ])->assertRedirect('/ai-planner?days=2');
    }
}
