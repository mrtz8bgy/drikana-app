<?php
namespace Tests\Feature;
use App\Models\Category; use App\Models\Setting; use App\Models\User; use App\Models\Vendor; use App\Models\VendorStore; use App\Models\VendorWallet; use App\Models\VendorWithdrawal;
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

    public function test_paid_checkout_credits_seller_and_refund_reverses_commission_once(): void {
        $this->seed(\Database\Seeders\MarketplaceSeeder::class);
        Setting::setValue('marketplace_commission_percent', '10.00', 'marketplace');
        $customer = User::where('email','customer@drikana.test')->firstOrFail();
        $variant = ProductVariant::firstOrFail();
        $cart = Cart::create(['user_id'=>$customer->id]);
        CartItem::create(['cart_id'=>$cart->id,'variant_id'=>$variant->id,'quantity'=>2]);

        $this->actingAs($customer)->post(route('order.store'), [
            'customer_first_name'=>'آرمان',
            'customer_last_name'=>'رضایی',
            'customer_phone'=>'09121112222',
            'province'=>'تهران',
            'city'=>'تهران',
            'postal_code'=>'1234567890',
            'address'=>'خیابان نمونه',
        ])->assertRedirect();

        $order=Order::firstOrFail();
        $vendor=Vendor::where('national_id','1234567890')->firstOrFail();
        $this->assertDatabaseHas('marketplace_commissions', [
            'order_id'=>$order->id,
            'vendor_id'=>$vendor->id,
            'commission_percent'=>'10.00',
            'base_amount'=>'53800000.00',
            'commission_amount'=>'5380000.00',
        ]);
        $this->assertDatabaseHas('vendor_wallets', [
            'vendor_id'=>$vendor->id,
            'balance'=>'48420000.00',
        ]);

        app(\App\Services\MarketplaceWalletService::class)->settlePaidOrder($order);
        $this->assertDatabaseCount('marketplace_commissions', 1);
        $this->assertDatabaseCount('vendor_wallet_transactions', 1);

        $wallet=VendorWallet::where('vendor_id',$vendor->id)->firstOrFail();
        $withdrawal=$wallet->withdrawals()->create([
            'vendor_id'=>$vendor->id,
            'amount'=>'10000000.00',
            'status'=>'pending',
            'account_holder'=>'فروشنده نمونه',
            'iban'=>'IR123456789012345678901234',
        ]);
        $wallet->balance='38420000.00';
        $wallet->save();
        $withdrawal->transactions()->create([
            'vendor_id'=>$vendor->id,
            'vendor_wallet_id'=>$wallet->id,
            'type'=>'withdrawal_hold',
            'amount'=>'-10000000.00',
            'balance_after'=>$wallet->balance,
        ]);

        $admin=User::where('email','admin@drikana.test')->firstOrFail();
        $this->actingAs($admin)->put(route('marketplace.orders.update',$order), [
            'status'=>'cancelled',
            'payment_status'=>'refunded',
            'shipping_cost'=>0,
        ])->assertRedirect();

        $this->assertDatabaseHas('marketplace_commissions', ['order_id'=>$order->id,'status'=>'reversed']);
        $this->assertDatabaseHas('vendor_wallets', ['vendor_id'=>$vendor->id,'balance'=>'0.00']);
        $this->assertDatabaseHas('vendor_wallet_transactions', ['order_id'=>$order->id,'type'=>'sale_reversal']);
        $this->assertDatabaseHas('vendor_withdrawals', ['id'=>$withdrawal->id,'status'=>'rejected']);
        $this->assertDatabaseHas('vendor_wallet_transactions', [
            'vendor_withdrawal_id'=>$withdrawal->id,
            'type'=>'withdrawal_release',
        ]);
    }

    public function test_vendor_withdrawal_reserves_funds_and_admin_can_pay_or_release_them(): void {
        $admin=User::where('email','admin@drikana.test')->firstOrFail();
        $vendorUser=User::create([
            'name'=>'فروشنده آزمایشی',
            'email'=>'seller-wallet@test.com',
            'password'=>\Illuminate\Support\Facades\Hash::make('password'),
            'user_type'=>'vendor',
        ]);
        $customer=User::where('email','customer@drikana.test')->firstOrFail();
        $this->actingAs($customer)->get(route('vendor.wallet'))->assertForbidden();
        $this->actingAs($admin)->post(route('marketplace.vendors.store'),[
            'name'=>'فروشنده آزمایشی',
            'status'=>'active',
            'user_id'=>$vendorUser->id,
        ])->assertRedirect();
        $this->assertTrue($vendorUser->fresh()->hasRole('vendor'));
        $vendor=Vendor::where('user_id',$vendorUser->id)->firstOrFail();
        $wallet=VendorWallet::create(['vendor_id'=>$vendor->id,'balance'=>'50000.00']);

        $this->actingAs($vendorUser)->get(route('vendor.wallet'))
            ->assertOk()->assertSee('50,000');
        $requestData=[
            'amount'=>'12000.00',
            'account_holder'=>'فروشنده آزمایشی',
            'iban'=>'IR123456789012345678901234',
        ];
        $this->post(route('vendor.wallet.withdrawals.store'),array_merge($requestData,[
            'amount'=>'50001.00',
        ]))->assertSessionHasErrors('amount');
        $this->assertDatabaseHas('vendor_wallets',['id'=>$wallet->id,'balance'=>'50000.00']);
        $this->post(route('vendor.wallet.withdrawals.store'),$requestData)
            ->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('vendor_wallets',['id'=>$wallet->id,'balance'=>'38000.00']);
        $withdrawal=VendorWithdrawal::firstOrFail();

        $this->actingAs($admin)->get(route('marketplace.finance.withdrawals'))
            ->assertOk()->assertSee('فروشنده آزمایشی')->assertSee('IR123456789012345678901234');
        $this->actingAs($admin)->patch(route('marketplace.finance.withdrawals.update',$withdrawal),[
            'action'=>'approve',
        ])->assertRedirect();
        $this->patch(route('marketplace.finance.withdrawals.update',$withdrawal),[
            'action'=>'paid',
        ])->assertRedirect();
        $this->assertDatabaseHas('vendor_withdrawals',['id'=>$withdrawal->id,'status'=>'paid']);
        $this->assertDatabaseHas('vendor_wallets',['id'=>$wallet->id,'balance'=>'38000.00']);

        $this->actingAs($vendorUser)->post(route('vendor.wallet.withdrawals.store'),array_merge($requestData,[
            'amount'=>'5000.50',
        ]))->assertRedirect()->assertSessionHas('success');
        $secondWithdrawal=$vendor->withdrawals()->where('status','pending')->firstOrFail();
        $this->actingAs($admin)->patch(route('marketplace.finance.withdrawals.update',$secondWithdrawal),[
            'action'=>'reject',
            'admin_note'=>'بررسی نمونه',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('vendor_withdrawals',['id'=>$secondWithdrawal->id,'status'=>'rejected']);
        $this->assertDatabaseHas('vendor_wallets',['id'=>$wallet->id,'balance'=>'38000.00']);
        $this->assertDatabaseHas('vendor_wallet_transactions',['type'=>'withdrawal_release','amount'=>'5000.50']);
    }

    public function test_admin_can_update_marketplace_commission_rate(): void {
        $admin=User::where('email','admin@drikana.test')->firstOrFail();

        $this->actingAs($admin)->get(route('marketplace.finance.index'))->assertOk();
        $this->put(route('marketplace.finance.commission.update'),[
            'commission_percent'=>'12.50',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('12.50',Setting::getValue('marketplace_commission_percent'));
    }
}
