<?php
namespace Tests\Feature;
use App\Models\User; use App\Models\OriginCertificate; use App\Models\Ownership;
use App\Models\OwnershipTransfer; use App\Models\Product;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Phase6Test extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); $this->seed(MarketplaceSeeder::class); }
    public function test_origin_id_format_is_immutable_pattern(): void {
        $cert = OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000154','serial'=>'DRK-THR-025-018-000154','status'=>'active']);
        $this->assertStringStartsWith('DRK-',$cert->origin_id);
        $this->assertMatchesRegularExpression('/^DRK-[A-Z]{3}-\d{3}-\d{3}-\d{6}$/',$cert->origin_id);
    }
    public function test_serial_is_unique_and_not_reused(): void {
        OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000001','serial'=>'DRK-THR-025-018-000001','status'=>'retired']);
        $this->expectException(\Illuminate\Database\QueryException::class);
        OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000002','serial'=>'DRK-THR-025-018-000001','status'=>'active']);
    }
    public function test_origin_id_never_changes_on_owner_update(): void {
        $cert = OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000100','serial'=>'DRK-THR-025-018-000100','status'=>'active']);
        $cert->update(['notes'=>'تغییر مالک']);
        $this->assertSame('DRK-THR-025-018-000100',$cert->fresh()->origin_id);
    }
    public function test_admin_can_create_certificate(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/origin/certificates',[
            'city_code'=>'THR','workshop'=>25,'category'=>18,'karat'=>'18','weight'=>4.5,'notes'=>'تست شناسانه'
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('origin_certificates',['origin_id'=>'DRK-THR-025-018-000001']);
    }
    public function test_customer_can_view_certificate(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000200','serial'=>'DRK-THR-025-018-000200','status'=>'active']);
        $this->actingAs($c)->get('/customer/certificate/'.$cert->id)->assertOk()->assertSee($cert->origin_id);
    }
    public function test_ownership_can_be_assigned(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000300','serial'=>'DRK-THR-025-018-000300','status'=>'active']);
        $u = User::where('email','customer@drikana.test')->first();
        $this->actingAs($a)->post('/admin/origin/certificates/'.$cert->id.'/ownership',[
            'owned_by_type'=>'user','user_id'=>$u->id,'owned_by_name'=>'تست مشتری',
            'acquired_at'=>'2026-12-08','acquisition_method'=>'خرید'
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('ownerships',['origin_certificate_id'=>$cert->id,'owned_by_name'=>'تست مشتری']);
    }
    public function test_transfer_can_be_recorded(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $cert = OriginCertificate::create(['origin_id'=>'DRK-THR-025-018-000400','serial'=>'DRK-THR-025-018-000400','status'=>'active']);
        $u1 = User::where('email','customer@drikana.test')->first();
        $u2 = User::factory()->create(['email'=>'buyer@test.com']);
        $this->actingAs($a)->post('/admin/origin/certificates/'.$cert->id.'/transfer',[
            'transfer_type'=>'فروش','from_user_id'=>$u1->id,'to_user_id'=>$u2->id,'price'=>26900000,'document_ref'=>'INV-2026-001'
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('ownership_transfers',['origin_certificate_id'=>$cert->id,'transfer_type'=>'فروش']);
    }
    public function test_customer_cannot_access_admin_origin(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/origin/certificates')->assertForbidden();
    }
}
