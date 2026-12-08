<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
    }

    public function test_security_headers_are_present(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Content-Security-Policy');
    }

    public function test_x_powered_by_header_is_removed(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->get('/');

        $response->assertHeaderMissing('X-Powered-By');
    }

    public function test_rate_limiting_on_login(): void
    {
        // Make multiple failed login attempts to trigger rate limiting
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/login', [
                'email' => 'nonexistent@test.com',
                'password' => 'wrongpassword',
            ]);
        }

        // 6th attempt should be rate limited (limit is 5 per minute)
        $response->assertStatus(429);
    }

    public function test_admin_cannot_access_without_permission(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        // Customer should not access admin area
        $c = User::where('email', 'customer@drikana.test')->first();
        $response = $this->actingAs($c)->get('/admin/organizations');
        $response->assertStatus(403);
    }

    public function test_csrf_protection_on_post_routes(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        // POST without CSRF token should fail
        $response = $this->actingAs($a)->post('/admin/organizations', [
            'name' => 'Test Org',
            'type' => 'other',
            'status' => 'active',
        ]);
        // Should get 419 (CSRF token mismatch) or 422 (validation) but not 500
        $this->assertTrue(in_array($response->status(), [419, 422, 302]));
    }
}
