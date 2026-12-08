<?php
namespace Tests\Feature;
use App\Models\User; use App\Models\Product; use App\Models\ProductVariant; use App\Models\Order; use App\Models\CustomerAddress;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class CustomerTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); }
    public function test_customer_can_access_dashboard(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/customer/dashboard')->assertOk()
            ->assertSee('حساب من')
            ->assertSee('خریدهای من')
            ->assertSee(route('customer.orders.index'))
            ->assertSee(route('customer.wishlist.index'))
            ->assertSee(route('customer.repair.requests.index'));
    }
    public function test_customer_can_update_profile(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->post('/customer/profile',['name'=>'تست کاربر','mobile'=>'۰۹۱۲۳۴۵۶۷۸۹'])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('users',['email'=>'customer@drikana.test','name'=>'تست کاربر']);
    }
    public function test_customer_can_view_profile_and_logout_controls(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/customer/profile')->assertOk()
            ->assertSee('پروفایل و امنیت')
            ->assertSee(route('logout'))
            ->assertSee(route('customer.profile.password'));
    }
    public function test_customer_can_change_password_after_confirming_current_password(): void {
        $c = User::factory()->create(['password'=>Hash::make('old-password')]);
        $this->actingAs($c)->post('/customer/profile/password',[
            'current_password'=>'old-password',
            'password'=>'new-password-123',
            'password_confirmation'=>'new-password-123',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertTrue(Hash::check('new-password-123',$c->refresh()->password));
    }
    public function test_customer_cannot_change_password_with_an_incorrect_current_password(): void {
        $c = User::factory()->create(['password'=>Hash::make('old-password')]);
        $this->actingAs($c)->post('/customer/profile/password',[
            'current_password'=>'wrong-password',
            'password'=>'new-password-123',
            'password_confirmation'=>'new-password-123',
        ])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('old-password',$c->refresh()->password));
    }
    public function test_customer_can_add_address(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->post('/customer/profile/address',['title'=>'منزل','recipient_name'=>'تست','phone'=>'۰۹۱۲۳۴۵۶۷۸۹','postal_code'=>'۱۲۳۴۵۶۷۸۹۰','address'=>'تهران، خیابان تست','city'=>'تهران','province'=>'تهران'])->assertSessionHas('success');
        $this->assertDatabaseHas('customer_addresses',['user_id'=>$c->id,'title'=>'منزل']);
    }
    public function test_customer_cannot_delete_another_users_address(): void {
        $customer = User::where('email','customer@drikana.test')->first();
        $other = User::factory()->create();
        $address = CustomerAddress::create([
            'user_id'=>$other->id,'title'=>'خانه','recipient_name'=>'کاربر دیگر',
            'phone'=>'09120000000','postal_code'=>'1234567890','address'=>'نشانی تست',
            'city'=>'تهران','province'=>'تهران',
        ]);
        $this->actingAs($customer)->delete('/customer/profile/address/'.$address->id)->assertNotFound();
        $this->assertDatabaseHas('customer_addresses',['id'=>$address->id,'user_id'=>$other->id]);
    }
    public function test_customer_can_see_own_orders_only(): void {
        $c = User::where('email','customer@drikana.test')->first();
        Order::create(['user_id'=>$c->id,'status'=>'delivered','payment_status'=>'paid','total'=>100000]);
        $this->actingAs($c)->get('/customer/orders')->assertOk()->assertSee('#');
    }
    public function test_customer_cannot_see_other_user_order(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $other = User::factory()->create(['email'=>'other@test.com']);
        $o = Order::create(['user_id'=>$other->id,'status'=>'delivered','payment_status'=>'paid','total'=>100000]);
        $this->actingAs($c)->get('/customer/orders/'.$o->id)->assertForbidden();
    }
    public function test_wishlist_add_and_remove(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->seed(\Database\Seeders\MarketplaceSeeder::class);
        $p = Product::first();
        $this->actingAs($c)->post('/customer/wishlist',['product_id'=>$p->id])->assertSessionHas('success');
        $this->assertDatabaseHas('wishlists',['user_id'=>$c->id,'product_id'=>$p->id]);
        $item = \App\Models\Wishlist::where('user_id',$c->id)->first();
        $this->actingAs($c)->delete('/customer/wishlist/'.$item->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('wishlists',['id'=>$item->id]);
    }
    public function test_admin_can_access_customer_panel_for_support(): void {
        $a = User::where('email','admin@drikana.test')->first();
        $this->actingAs($a)->get('/customer/dashboard')->assertOk()
            ->assertSee('پنل مدیریت')
            ->assertSee('کاربران و دسترسی')
            ->assertSee(route('admin.users.index'))
            ->assertSee(route('marketplace.orders.index'));
    }
}
