<?php

namespace Tests\Feature;

use App\Models\User; use App\Models\Organization; use App\Models\OrganizationSectionAccess;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
    }

    public function test_admin_can_list_organizations(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        Organization::create(['name' => 'پلیس تهران', 'type' => 'police', 'status' => 'active']);
        $response = $this->actingAs($a)->get('/admin/organizations');
        $response->assertStatus(200);
        $response->assertSee('پلیس تهران');
    }

    public function test_admin_can_create_organization(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->post('/admin/organizations', [
            'name' => 'بانک مرکزی ایران', 'type' => 'central-bank',
            'national_id' => '0123456789', 'registration_no' => 'REG-001',
            'manager_name' => 'مدیر تست', 'status' => 'active',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('organizations', ['name' => 'بانک مرکزی ایران', 'type' => 'central-bank']);
    }

    public function test_customer_cannot_access_organizations(): void
    {
        $c = User::where('email', 'customer@drikana.test')->first();
        $response = $this->actingAs($c)->get('/admin/organizations');
        $response->assertStatus(403);
    }

    public function test_admin_can_attach_and_detach_user(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $org = Organization::create(['name' => 'اصناف تهران', 'type' => 'gold-union', 'status' => 'active']);
        $u = User::factory()->create(['email' => 'officer@test.com', 'name' => 'آفسر تست']);

        $this->actingAs($a)->post('/admin/organizations/' . $org->id . '/attach-user', [
            'user_id' => $u->id, 'role_in_org' => 'officer',
        ]);
        $this->assertTrue($org->fresh()->users->contains('id', $u->id));

        $this->actingAs($a)->delete('/admin/organizations/' . $org->id . '/users/' . $u->id);
        $this->assertFalse($org->fresh()->users->contains('id', $u->id));
    }

    public function test_organization_section_access(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $org = Organization::create(['name' => 'پلیس', 'type' => 'police', 'status' => 'active']);

        $this->actingAs($a)->post('/admin/organizations/' . $org->id . '/access', [
            'sections' => [
                'lost-stolen' => ['can_view' => true, 'can_edit' => false, 'can_export' => false, 'status' => 'active'],
                'origin-certificates' => ['can_view' => false, 'can_edit' => false, 'can_export' => false, 'status' => 'suspended'],
            ],
        ]);

        $org->refresh();
        $this->assertTrue($org->hasSectionAccess('lost-stolen', 'view'));
        $this->assertFalse($org->hasSectionAccess('origin-certificates', 'view'));
    }

    public function test_mock_adapter_police_search(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->post('/admin/mock-adapter/test', [
            'adapter' => 'police', 'endpoint' => 'search-incident',
            'payload' => ['incident_number' => 'LST-2026-000100'],
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('mock_adapter_logs', ['adapter_name' => 'police', 'endpoint' => 'search-incident']);
    }

    public function test_mock_adapter_gold_union_verify_certificate(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->post('/admin/mock-adapter/test', [
            'adapter' => 'gold-union', 'endpoint' => 'verify-certificate',
            'payload' => ['certificate_id' => 'CERT-001', 'origin_id' => 'DRK-THR-025-018-001100'],
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('mock_adapter_logs', ['adapter_name' => 'gold-union', 'status' => 'success']);
    }

    public function test_organization_has_section_access_methods(): void
    {
        $org = Organization::create(['name' => 'تست', 'type' => 'other', 'status' => 'active']);
        $this->assertFalse($org->hasSectionAccess('lost-stolen', 'view'));

        OrganizationSectionAccess::create([
            'organization_id' => $org->id, 'section' => 'lost-stolen',
            'can_view' => true, 'can_edit' => true, 'can_export' => false, 'status' => 'active',
        ]);
        $org->refresh();
        $this->assertTrue($org->hasSectionAccess('lost-stolen', 'view'));
        $this->assertTrue($org->hasSectionAccess('lost-stolen', 'edit'));
        $this->assertFalse($org->hasSectionAccess('lost-stolen', 'export'));
    }
}
