<?php
namespace Tests\Feature;
use App\Models\User; use App\Models\Order; use App\Models\Report;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Phase5Test extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); $this->seed(MarketplaceSeeder::class); }
    public function test_admin_can_access_reports_dashboard(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->get('/admin/reports/dashboard')->assertOk();
    }
    public function test_admin_can_generate_sales_report(): void {
        $a = User::where('email','admin@drikana.test')->first();
        Order::create(['user_id'=>1,'status'=>'delivered','payment_status'=>'paid','total'=>500000]);
        $this->actingAs($a)->get('/admin/reports/sales')->assertOk()->assertSee('گزارش فروش');
    }
    public function test_admin_can_see_products_report(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->get('/admin/reports/products')->assertOk();
    }
    public function test_admin_can_see_customers_report(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->get('/admin/reports/customers')->assertOk();
    }
    public function test_admin_can_create_report(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/reports',['title'=>'گزارش تست','type'=>'sales'])->assertSessionHas('success');
        $this->assertDatabaseHas('reports',['title'=>'گزارش تست','type'=>'sales']);
    }
    public function test_customer_cannot_access_reports(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/reports/dashboard')->assertForbidden();
    }
    public function test_report_model_creation(): void {
        $r = Report::create(['title'=>'تست','type'=>'sales','total_amount'=>100000,'record_count'=>5,'generated_by'=>1]);
        $this->assertDatabaseHas('reports',['id'=>$r->id,'type'=>'sales']);
    }
}
