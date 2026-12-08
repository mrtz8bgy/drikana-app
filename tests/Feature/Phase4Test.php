<?php
namespace Tests\Feature;
use App\Models\User; use App\Models\Product; use App\Models\ProductVariant;
use App\Models\ProductReview; use App\Models\Discount; use App\Models\Notification;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Phase4Test extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); $this->seed(MarketplaceSeeder::class); }
    public function test_customer_can_add_review(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $p = Product::first();
        $this->actingAs($c)->post('/shop/'.$p->slug.'/review',['rating'=>5,'comment'=>'عالی بود'])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('product_reviews',['user_id'=>$c->id,'product_id'=>$p->id,'rating'=>5]);
    }
    public function test_customer_cannot_add_duplicate_review(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $p = Product::first();
        ProductReview::create(['user_id'=>$c->id,'product_id'=>$p->id,'rating'=>4,'is_approved'=>true]);
        $this->actingAs($c)->post('/shop/'.$p->slug.'/review',['rating'=>5,'comment'=>'تکراری'])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseCount('product_reviews',1);
    }
    public function test_review_shows_on_product_page(): void {
        $p = Product::first();
        ProductReview::create(['user_id'=>1,'product_id'=>$p->id,'rating'=>5,'comment'=>'عالیه','is_approved'=>true]);
        $this->get('/shop/'.$p->slug)->assertOk()->assertSee('عالیه');
    }
    public function test_admin_can_approve_review(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $r = ProductReview::create(['user_id'=>2,'product_id'=>Product::first()->id,'rating'=>3,'comment'=>'تست','is_approved'=>false]);
        $this->actingAs($a)->patch('/admin/reviews/'.$r->id,['is_approved'=>true])->assertSessionHas('success');
        $this->assertDatabaseHas('product_reviews',['id'=>$r->id,'is_approved'=>true]);
    }
    public function test_admin_can_delete_review(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $r = ProductReview::create(['user_id'=>2,'product_id'=>Product::first()->id,'rating'=>3,'comment'=>'حذف','is_approved'=>true]);
        $this->actingAs($a)->delete('/admin/reviews/'.$r->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('product_reviews',['id'=>$r->id]);
    }
    public function test_customer_can_see_notifications(): void {
        $c = User::where('email','customer@drikana.test')->first();
        Notification::create(['user_id'=>$c->id,'title'=>'تست','message'=>'پیام تست','type'=>'info']);
        $this->actingAs($c)->get('/customer/notifications')->assertOk()->assertSee('پیام تست');
    }
    public function test_customer_can_mark_notification_read(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $n = Notification::create(['user_id'=>$c->id,'title'=>'تست','message'=>'پیام','type'=>'info']);
        $this->actingAs($c)->patch('/customer/notifications/'.$n->id.'/read')->assertSessionHas('success');
        $this->assertDatabaseHas('notifications',['id'=>$n->id,'is_read'=>true]);
    }
    public function test_admin_can_create_discount(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/discounts',['code'=>'TEST10','title'=>'تست تخفیف','type'=>'percent','value'=>10,'is_active'=>1])->assertSessionHas('success');
        $this->assertDatabaseHas('discounts',['code'=>'TEST10']);
    }
    public function test_discount_is_valid_logic(): void {
        $d = Discount::create(['code'=>'VALID','title'=>'تست','type'=>'percent','value'=>20,'min_order'=>100000,'is_active'=>1]);
        $this->assertTrue($d->isValid());
        $this->assertEquals(20000, $d->calculateDiscount(100000));
    }
    public function test_discount_expired_is_invalid(): void {
        $d = Discount::create(['code'=>'EXP','title'=>'منقضی','type'=>'percent','value'=>20,'expires_at'=>now()->subDay(),'is_active'=>1]);
        $this->assertFalse($d->isValid());
    }
    public function test_customer_cannot_access_admin_reviews(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/reviews')->assertForbidden();
    }
}
