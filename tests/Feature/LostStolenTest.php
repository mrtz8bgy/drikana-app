<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\OriginCertificate;
use App\Models\IncidentReport;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
class LostStolenTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
        Storage::fake('local');
    }
    public function test_admin_can_access_lost_stolen_dashboard(): void {
        $a = User::where('email', 'admin@drikana.test')->first();
        $this->actingAs($a)->get('/admin/lost-stolen/dashboard')->assertOk();
    }
    public function test_customer_can_create_lost_report(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-000500', 'serial' => 'DRK-THR-025-018-000500', 'status' => 'active']);
        $this->actingAs($c)->post('/customer/lost-stolen/reports', [
            'origin_certificate_id' => $cert->id,
            'incident_type' => 'lost',
            'incident_date' => '2026-12-08',
            'incident_time' => '14:30',
            'province' => 'تهران',
            'city' => 'تهران',
            'exact_address' => 'خیابان ولیعصر',
            'incident_description' => 'انگشتر طلایی مفقود شد',
            'reporter_name' => 'تست کاربر',
            'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹',
            'is_draft' => 0,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('incident_reports', ['report_number' => 'LST-2026-000001', 'incident_type' => 'lost', 'status' => 'pending_review']);
    }
    public function test_customer_can_create_stolen_report(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-000600', 'serial' => 'DRK-THR-025-018-000600', 'status' => 'active']);
        $this->actingAs($c)->post('/customer/lost-stolen/reports', [
            'origin_certificate_id' => $cert->id,
            'incident_type' => 'stolen',
            'incident_date' => '2026-12-08',
            'incident_time' => '10:00',
            'province' => 'تهران',
            'city' => 'تهران',
            'exact_address' => 'خیابان tomarno',
            'incident_description' => 'دستبند سرقت شده است',
            'reporter_name' => 'تست کاربر',
            'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹',
            'is_draft' => 0,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('incident_reports', ['report_number' => 'LST-2026-000001', 'incident_type' => 'stolen']);
    }
    public function test_duplicate_report_prevention(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-000700', 'serial' => 'DRK-THR-025-018-000700', 'status' => 'active']);
        IncidentReport::create([
            'report_number' => 'LST-2026-000999', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $c->id, 'incident_type' => 'lost', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'تست', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);
        $this->actingAs($c)->post('/customer/lost-stolen/reports', [
            'origin_certificate_id' => $cert->id,
            'incident_type' => 'lost', 'incident_date' => '2026-12-08', 'incident_time' => '12:00',
            'province' => 'تهران', 'city' => 'تهران', 'exact_address' => 'تست',
            'incident_description' => 'تست تکراری', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹',
            'is_draft' => 0,
        ]);
        // تکراری نباید ذخیره شود
        $this->assertDatabaseCount('incident_reports', 1);
    }
    public function test_customer_cannot_access_admin_lost_stolen(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/lost-stolen/dashboard')->assertForbidden();
    }
    public function test_customer_can_see_own_reports(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-000800', 'serial' => 'DRK-THR-025-018-000800', 'status' => 'active']);
        IncidentReport::create([
            'report_number' => 'LST-2026-000700', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $c->id, 'incident_type' => 'lost', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'تست', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);
        $this->actingAs($c)->get('/customer/lost-stolen/reports')->assertOk()->assertSee('LST-2026-000700');
    }
    public function test_customer_cannot_see_other_customer_reports(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $other = User::create(['name' => 'Diğer', 'email' => 'other-ls@test.com', 'password' => Hash::make('password'), 'user_type' => 'customer']);
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-000900', 'serial' => 'DRK-THR-025-018-000900', 'status' => 'active']);
        IncidentReport::create([
            'report_number' => 'LST-2026-000800', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $other->id, 'incident_type' => 'stolen', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'تست دیگر', 'reporter_name' => 'دیگر', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);
        $this->actingAs($c)->get('/customer/lost-stolen/reports')->assertDontSee('LST-2026-000800');
    }
    public function test_admin_can_view_report_details_and_access_is_logged(): void {
        $a = User::where('email', 'admin@drikana.test')->first();
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-001300', 'serial' => 'DRK-THR-025-018-001300', 'status' => 'active']);
        $report = IncidentReport::create([
            'report_number' => 'LST-2026-001100', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $c->id, 'incident_type' => 'lost', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'گزارش برای مشاهده', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);

        $this->actingAs($a)->get('/admin/lost-stolen/reports/'.$report->id)
            ->assertOk()
            ->assertSee('LST-2026-001100');

        $this->assertDatabaseHas('incident_report_access_logs', [
            'incident_report_id' => $report->id,
            'user_id' => $a->id,
            'action' => 'view',
        ]);
    }
    public function test_customer_can_view_own_report_details(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-001400', 'serial' => 'DRK-THR-025-018-001400', 'status' => 'active']);
        $report = IncidentReport::create([
            'report_number' => 'LST-2026-001200', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $c->id, 'incident_type' => 'stolen', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'گزارش خود مشتری', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);

        $this->actingAs($c)->get('/customer/lost-stolen/reports/'.$report->id)
            ->assertOk()
            ->assertSee('LST-2026-001200');

        $this->assertDatabaseHas('incident_report_access_logs', [
            'incident_report_id' => $report->id,
            'user_id' => $c->id,
            'action' => 'view_own',
        ]);
    }
    public function test_origin_certificate_linked_to_report(): void {
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-001000', 'serial' => 'DRK-THR-025-018-001000', 'status' => 'active']);
        $this->actingAs($c)->post('/customer/lost-stolen/reports', [
            'origin_certificate_id' => $cert->id,
            'incident_type' => 'stolen', 'incident_date' => '2026-12-08', 'incident_time' => '09:00',
            'province' => 'تهران', 'city' => 'تهران', 'exact_address' => 'آدرس',
            'incident_description' => 'تست اتصال شناسانه', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹',
            'is_draft' => 0,
        ])->assertSessionHas('success');
        $report = IncidentReport::where('report_number', 'LST-2026-000001')->first();
        $this->assertSame($cert->id, $report->origin_certificate_id);
        $this->assertSame('DRK-THR-025-018-001000', $report->originCertificate->origin_id);
    }
    public function test_admin_can_review_report(): void {
        $a = User::where('email', 'admin@drikana.test')->first();
        $c = User::where('email', 'customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-001100', 'serial' => 'DRK-THR-025-018-001100', 'status' => 'active']);
        $report = IncidentReport::create([
            'report_number' => 'LST-2026-000900', 'origin_certificate_id' => $cert->id,
            'reporter_id' => $c->id, 'incident_type' => 'lost', 'status' => 'pending_review',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'تست بررسی', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);
        $this->actingAs($a)->post('/admin/lost-stolen/reports/' . $report->id . '/do-review', [
            'result' => 'approved', 'comments' => 'تأیید شده'
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('incident_reports', ['id' => $report->id, 'status' => 'internal_approved']);
    }
    public function test_report_number_format(): void {
        $this->assertStringStartsWith('LST-2026-', IncidentReport::generateReportNumber());
    }
    public function test_active_report_blocks_transfer(): void {
        $cert = OriginCertificate::create(['origin_id' => 'DRK-THR-025-018-001200', 'serial' => 'DRK-THR-025-018-001200', 'status' => 'active']);
        IncidentReport::create([
            'report_number' => 'LST-2026-001000', 'origin_certificate_id' => $cert->id,
            'reporter_id' => 1, 'incident_type' => 'stolen', 'status' => 'internal_approved',
            'incident_date' => '2026-12-08', 'province' => 'تهران', 'city' => 'تهران',
            'exact_address' => 'تست', 'incident_description' => 'تست مسدودیت', 'reporter_name' => 'تست', 'reporter_phone' => '۰۹۱۲۳۴۵۶۷۸۹'
        ]);
        $this->assertTrue(IncidentReport::hasActiveReportForOrigin($cert->id));
    }
}
