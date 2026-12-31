<?php

namespace Tests\Feature;

use App\Models\TuaDuLich;
use App\Models\User;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    public function test_admin_pages_render_successfully_for_admin_user(): void
    {
        $admin = User::where('vai_tro', 'admin')->first() ?? new User([
            'id' => 999,
            'ten' => 'Admin Test',
            'email' => 'admin@test.local',
            'vai_tro' => 'admin',
        ]);

        $sessionData = [
            'user' => $admin,
            'user_id' => $admin->id,
            'user_name' => $admin->ten,
            'user_role' => 'admin',
            'role' => 'admin',
            'quyen' => 'admin',
            'is_logged_in' => true,
        ];

        $routes = [
            '/admin',
            '/admin/destinations',
            '/admin/tours',
            '/admin/departures',
            '/admin/bookings',
            '/admin/reviews',
            '/admin/guides',
            '/admin/users',
        ];

        foreach ($routes as $uri) {
            $response = $this->withSession($sessionData)->get($uri);
            $response->assertStatus(200);
        }

        $tour = TuaDuLich::first();
        if ($tour) {
            $this->withSession($sessionData)
                ->get('/admin/tours/'.$tour->id)
                ->assertStatus(200);
        }

        $ttsResponse = $this->get('/tts-audio?lang=vi&text='.urlencode('Thuyết minh điểm đến Làng Gốm Mang Thít tỉnh Vĩnh Long'));
        $ttsResponse->assertStatus(200);
        $this->assertEquals('audio/mpeg', $ttsResponse->headers->get('Content-Type'));
        $this->assertGreaterThan(1000, strlen($ttsResponse->getContent()));
    }
}
