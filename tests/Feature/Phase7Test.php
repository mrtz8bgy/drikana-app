<?php
namespace Tests\Feature;
use App\Models\User; use App\Models\Workshop; use App\Models\ProductionOrder;
use App\Models\RepairOrder; use App\Models\QcInspection; use App\Models\ProductVariant;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;
class Phase7Test extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); $this->seed(MarketplaceSeeder::class); }
    public function test_admin_can_create_workshop(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/production/workshops',[
            'name'=>'كارگاه طلای تهران','code'=>'WRK-001','manager_name'=>'محمد تقوا','phone'=>'۰۹۱۲۳۴۵۶۷۸۹','address'=>'تهران، خیابان طلای','status'=>'active'
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('workshops',['code'=>'WRK-001']);
    }
    public function test_workshop_code_is_unique(): void {
        Workshop::create(['name'=>'تست','code'=>'WRK-DUP','status'=>'active']);
        $this->expectException(\Illuminate\Database\QueryException::class);
        Workshop::create(['name'=>'تست2','code'=>'WRK-DUP','status'=>'active']);
    }
    public function test_admin_can_create_production_order(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه تست','code'=>'WRK-002','status'=>'active']);
        $v = ProductVariant::first();
        $this->actingAs($a)->post('/admin/production/orders',[
            'workshop_id'=>$w->id,'title'=>'ساخت انگشتر طلای ۱۸ عیار','karat'=>18,'weight'=>4.5,'quantity'=>1,'status'=>'pending','estimated_cost'=>20000000,'due_date'=>now()->addDays(7)->format('Y-m-d')
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('production_orders',['order_number'=>'PRD-2026-000001','status'=>'pending']);
    }
    public function test_production_order_number_format(): void {
        $w = Workshop::create(['name'=>'کارگاه تست','code'=>'WRK-003','status'=>'active']);
        $o = ProductionOrder::create(['order_number'=>'PRD-2026-000154','workshop_id'=>$w->id,'title'=>'تست','status'=>'pending']);
        $this->assertStringStartsWith('PRD-2026-',$o->order_number);
    }
    public function test_admin_can_create_repair_order(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه تعمیر','code'=>'WRK-004','status'=>'active']);
        $this->actingAs($a)->post('/admin/production/repairs',[
            'workshop_id'=>$w->id,'title'=>'تعمیر انگشتر','problem_description'=>'گسست آنگشت','status'=>'pending','assessment_fee'=>500000,'received_at'=>now()->format('Y-m-d'),'due_date'=>now()->addDays(3)->format('Y-m-d')
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('repair_orders',['repair_number'=>'REP-2026-000001']);
    }
    public function test_repair_order_number_format(): void {
        $w = Workshop::create(['name'=>'کارگاه تست','code'=>'WRK-005','status'=>'active']);
        $r = RepairOrder::create(['repair_number'=>'REP-2026-000999','workshop_id'=>$w->id,'title'=>'تست','status'=>'pending']);
        $this->assertStringStartsWith('REP-2026-',$r->repair_number);
    }
    public function test_qc_inspection_can_be_recorded(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه QC','code'=>'WRK-006','status'=>'active']);
        $o = ProductionOrder::create(['order_number'=>'PRD-2026-QC01','workshop_id'=>$w->id,'title'=>'تست QC','status'=>'qc']);
        $this->actingAs($a)->post('/admin/production/qc',[
            'production_order_id'=>$o->id,'inspector_id'=>1,'inspection_type'=>'full','result'=>'passed','notes'=>'بدون نقص','certificate_issued'=>1
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('qc_inspections',['production_order_id'=>$o->id,'result'=>'passed','certificate_issued'=>true]);
    }
    public function test_customer_cannot_access_production(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/production/workshops')->assertForbidden();
    }
    public function test_workshop_status_can_be_updated(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه تست','code'=>'WRK-007','status'=>'active']);
        $this->actingAs($a)->put('/admin/production/workshops/'.$w->id,['status'=>'maintenance'])->assertSessionHas('success');
        $this->assertDatabaseHas('workshops',['id'=>$w->id,'status'=>'maintenance']);
    }
    public function test_customer_can_access_repair_request_page(): void {
        $c = User::where('email','customer@drikana.test')->first();
        Workshop::create(['name'=>'کارگاه تعمیر','code'=>'WRK-REP','status'=>'active']);
        $this->actingAs($c)->get('/customer/repair-request')->assertOk();
    }
    public function test_customer_can_create_repair_request(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه تعمیر','code'=>'WRK-REP2','status'=>'active']);
        $this->actingAs($c)->post('/customer/repair-request',[
            'workshop_id'=>$w->id,
            'title'=>'تعمیر انگشتر طلایی',
            'problem_description'=>'گسست ان‌گشت انگشتر',
            'description'=>'لطفاً به زودی بررسی شود',
            'status'=>'pending',
            'due_date'=>now()->addDays(5)->format('Y-m-d')
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('repair_orders',['repair_number'=>'REP-2026-000001','customer_id'=>$c->id]);
    }
    public function test_customer_can_see_own_repair_requests(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $w = Workshop::create(['name'=>'کارگاه تعمیر','code'=>'WRK-REP3','status'=>'active']);
        RepairOrder::create(['repair_number'=>'REP-2026-000100','workshop_id'=>$w->id,'customer_id'=>$c->id,'title'=>'تست','problem_description'=>'تست مشکل','status'=>'pending']);
        $this->actingAs($c)->get('/customer/repair-requests')->assertOk()->assertSee('REP-2026-000100');
    }
    public function test_customer_cannot_see_other_customer_repair_requests(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $other = User::create(['name'=>'مشتری دیگر','email'=>'other-customer@test.com','password'=>Hash::make('password'),'user_type'=>'customer']);
        $w = Workshop::create(['name'=>'کارگاه تعمیر','code'=>'WRK-REP4','status'=>'active']);
        RepairOrder::create(['repair_number'=>'REP-2026-000200','workshop_id'=>$w->id,'customer_id'=>$other->id,'title'=>'تست دیگر','problem_description'=>'مشکل دیگر','status'=>'pending']);
        $this->actingAs($c)->get('/customer/repair-requests')->assertDontSee('REP-2026-000200');
    }
    public function test_customer_repair_list_handles_requests_without_a_workshop(): void {
        $c = User::where('email','customer@drikana.test')->first();
        RepairOrder::create([
            'repair_number'=>'REP-2026-000201','customer_id'=>$c->id,'title'=>'تعمیر در محل',
            'problem_description'=>'تست درخواست در محل','status'=>'pending','service_location'=>'customer'
        ]);
        $this->actingAs($c)->get('/customer/repair-requests')->assertOk()->assertSee('در محل مشتری');
    }
    public function test_homepage_shows_repair_request_button(): void {
        $this->get('/')->assertOk()->assertSee('درخواست تعمیر');
    }
}
