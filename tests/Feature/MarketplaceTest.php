<?php
namespace Tests\Feature;
use App\Models\Category; use App\Models\Vendor; use App\Models\VendorStore;
use App\Models\Product; use App\Models\ProductVariant; use App\Models\Inventory;
use App\Models\Cart; use App\Models\CartItem; use App\Models\Order;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class MarketplaceTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); }
    public function test_product_list_shows_seeded_products(): void {
        $this->seed(\Database\Seeders\MarketplaceSeeder::class);
        $this->get('/shop')->assertOk()->assertSee('انگشتر طلای');
    }
    public function test_product_show_page_works(): void {
        $this->seed(\Database\Seeders\MarketplaceSeeder::class);
        $p = Product::first(); $this->get('/shop/'.$p->slug)->assertOk()->assertSee($p->title);
    }
    public function test_admin_can_see_marketplace_products(): void {
        $admin = \App\Models\User::where('email','admin@drikana.test')->first();
        $this->actingAs($admin)->get('/admin/marketplace/products')->assertOk();
    }
    public function test_customer_cannot_access_admin_marketplace(): void {
        $c = \App\Models\User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/marketplace/products')->assertForbidden();
    }

    public function test_checkout_saves_customer_delivery_details_and_clears_cart(): void {
        $this->seed(\Database\Seeders\MarketplaceSeeder::class);
        $customer = \App\Models\User::where('email','customer@drikana.test')->first();
        $variant = ProductVariant::first();
        $cart = Cart::create(['user_id'=>$customer->id]);
        CartItem::create(['cart_id'=>$cart->id,'variant_id'=>$variant->id,'quantity'=>2]);

        $this->actingAs($customer)->post(route('order.store'), [
            'customer_first_name'=>'آرمان',
            'customer_last_name'=>'رضایی',
            'customer_phone'=>'09121112222',
            'province'=>'تهران',
            'city'=>'تهران',
            'postal_code'=>'1234567890',
            'address'=>'خیابان نمونه، پلاک ۱۰',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('آرمان', $order->customer_first_name);
        $this->assertSame('رضایی', $order->customer_last_name);
        $this->assertSame('09121112222', $order->customer_phone);
        $this->assertSame('تهران', $order->province);
        $this->assertSame('1234567890', $order->postal_code);
        $this->assertDatabaseHas('order_items', ['order_id'=>$order->id,'variant_id'=>$variant->id,'quantity'=>2]);
        $this->assertSame(0, $cart->items()->count());
        $this->get(route('customer.orders.show',$order))
            ->assertOk()->assertSee('آرمان رضایی')->assertSee('09121112222')->assertSee('خیابان نمونه، پلاک ۱۰');
    }

    public function test_admin_can_view_order_details_and_update_payment_and_delivery_status(): void {
        $admin = \App\Models\User::where('email','admin@drikana.test')->first();
        $order = Order::create([
            'user_id'=>\App\Models\User::where('email','customer@drikana.test')->value('id'),
            'customer_first_name'=>'آرمان',
            'customer_last_name'=>'رضایی',
            'customer_phone'=>'09121112222',
            'province'=>'تهران',
            'city'=>'تهران',
            'postal_code'=>'1234567890',
            'address'=>'نشانی نمونه',
            'status'=>'processing',
            'payment_status'=>'paid',
            'subtotal'=>100000,
            'total'=>100000,
        ]);

        $this->actingAs($admin)->get(route('marketplace.orders.index'))
            ->assertOk()->assertSee('09121112222')->assertSee('customer@drikana.test')->assertSee('نشانی نمونه');
        $this->actingAs($admin)->get(route('marketplace.orders.show',$order))
            ->assertOk()->assertSee('آرمان رضایی')->assertSee('نشانی نمونه');
        $this->actingAs($admin)->put(route('marketplace.orders.update',$order), [
            'status'=>'shipped',
            'payment_status'=>'paid',
            'shipping_cost'=>25000,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id'=>$order->id,
            'status'=>'shipped',
            'payment_status'=>'paid',
            'shipping_cost'=>25000,
            'total'=>125000,
        ]);
    }
}
