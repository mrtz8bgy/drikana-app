<?php

namespace Tests\Feature;

use App\Models\ProductionOrder;
use App\Models\RepairOrder;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorWithdrawal;
use App\Models\Workshop;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceProviderWalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_user_types_create_service_profiles_and_keep_operational_roles_exclusive(): void
    {
        $admin = User::where('email', 'admin@drikana.test')->firstOrFail();
        $seller = $this->createProviderUser($admin, 'vendor', 'seller-account@test.com');
        $this->assertTrue($seller->hasRole('vendor'));
        $sellerProfile = Vendor::where('user_id', $seller->id)->firstOrFail();
        $this->assertSame('seller', $sellerProfile->provider_type);
        $this->actingAs($admin)->get(route('marketplace.vendors.edit', $sellerProfile))->assertOk();

        $maker = $this->createProviderUser($admin, 'maker', 'maker-account@test.com');

        $this->assertTrue($maker->hasRole('maker'));
        $this->assertFalse($maker->hasRole('vendor'));
        $this->assertFalse($maker->hasRole('repairer'));
        $this->assertDatabaseHas('vendors', [
            'user_id' => $maker->id,
            'provider_type' => 'maker',
        ]);

        $this->actingAs($admin)->put(route('admin.users.update', $maker), [
            'name' => $maker->name,
            'email' => $maker->email,
            'user_type' => 'repairer',
            'status' => 'active',
        ])->assertRedirect();

        $maker->refresh();
        $this->assertTrue($maker->hasRole('repairer'));
        $this->assertFalse($maker->hasRole('maker'));
        $this->assertFalse($maker->hasRole('vendor'));
        $this->assertDatabaseHas('vendors', [
            'user_id' => $maker->id,
            'provider_type' => 'repairer',
        ]);
    }

    public function test_service_wallets_settle_only_when_delivered_and_paid_and_refunds_reverse_earnings(): void
    {
        $admin = User::where('email', 'admin@drikana.test')->firstOrFail();
        $maker = $this->createProviderUser($admin, 'maker', 'wallet-maker@test.com');
        $repairer = $this->createProviderUser($admin, 'repairer', 'wallet-repairer@test.com');
        $makerProfile = Vendor::where('user_id', $maker->id)->firstOrFail();
        $repairerProfile = Vendor::where('user_id', $repairer->id)->firstOrFail();
        $workshop = Workshop::create(['name' => 'کارگاه نمونه', 'code' => 'WALLET-01', 'status' => 'active']);
        Setting::setValue('marketplace_commission_percent', '10.00', 'marketplace');

        $production = ProductionOrder::create([
            'order_number' => 'PRD-WALLET-001',
            'workshop_id' => $workshop->id,
            'assigned_user_id' => $maker->id,
            'title' => 'سفارش ساخت',
            'status' => 'completed',
            'final_cost' => '100000.00',
        ]);

        $this->actingAs($admin)->put(route('production.orders.update', $production), [
            'status' => 'completed',
            'payment_status' => 'paid',
            'assigned_user_id' => $maker->id,
            'final_cost' => '100000.00',
        ])->assertRedirect();
        $this->assertDatabaseMissing('marketplace_commissions', ['production_order_id' => $production->id]);

        $this->put(route('production.orders.update', $production), [
            'status' => 'delivered',
            'payment_status' => 'paid',
            'assigned_user_id' => $maker->id,
            'final_cost' => '100000.00',
        ])->assertRedirect();
        $this->assertDatabaseHas('marketplace_commissions', [
            'production_order_id' => $production->id,
            'vendor_id' => $makerProfile->id,
            'base_amount' => '100000.00',
            'commission_amount' => '10000.00',
        ]);
        $this->assertDatabaseHas('vendor_wallets', [
            'vendor_id' => $makerProfile->id,
            'balance' => '90000.00',
        ]);

        $this->actingAs($maker)->post(route('vendor.wallet.withdrawals.store'), [
            'amount' => '1000',
            'account_holder' => $maker->name,
            'iban' => 'IR123456789012345678901234',
        ])->assertRedirect()->assertSessionHas('success');
        $withdrawal = VendorWithdrawal::where('vendor_id', $makerProfile->id)->firstOrFail();
        $this->actingAs($maker)->get(route('vendor.wallet'))->assertOk()->assertSee('سازنده');

        $repair = RepairOrder::create([
            'repair_number' => 'REP-WALLET-001',
            'workshop_id' => $workshop->id,
            'assigned_user_id' => $repairer->id,
            'title' => 'سفارش تعمیر',
            'problem_description' => 'شرح نمونه',
            'status' => 'completed',
            'assessment_fee' => '5000.00',
            'repair_cost' => '15000.00',
        ]);
        $this->actingAs($admin)->get(route('production.repairs.show', $repair))
            ->assertOk()->assertSee('REP-WALLET-001');
        $this->actingAs($admin)->put(route('production.repairs.update', $repair), [
            'status' => 'delivered',
            'payment_status' => 'paid',
            'assigned_user_id' => $repairer->id,
            'assessment_fee' => '5000.00',
            'repair_cost' => '15000.00',
        ])->assertRedirect();
        $this->assertDatabaseHas('marketplace_commissions', [
            'repair_order_id' => $repair->id,
            'vendor_id' => $repairerProfile->id,
            'base_amount' => '20000.00',
            'commission_amount' => '2000.00',
        ]);
        $this->assertDatabaseHas('vendor_wallets', [
            'vendor_id' => $repairerProfile->id,
            'balance' => '18000.00',
        ]);
        $this->actingAs($repairer)->get(route('vendor.wallet'))->assertOk()->assertSee('تعمیرکار');

        $this->actingAs($admin)->put(route('production.orders.update', $production), [
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'assigned_user_id' => $maker->id,
            'final_cost' => '100000.00',
        ])->assertRedirect();
        $this->assertDatabaseHas('marketplace_commissions', [
            'production_order_id' => $production->id,
            'status' => 'reversed',
        ]);
        $this->assertDatabaseHas('vendor_wallets', [
            'vendor_id' => $makerProfile->id,
            'balance' => '0.00',
        ]);
        $this->assertDatabaseHas('vendor_withdrawals', [
            'id' => $withdrawal->id,
            'status' => 'rejected',
        ]);
        $this->assertDatabaseHas('vendor_wallet_transactions', [
            'production_order_id' => $production->id,
            'type' => 'production_reversal',
        ]);
    }

    private function createProviderUser(User $admin, string $type, string $email): User
    {
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => ucfirst($type).' Wallet User',
            'email' => $email,
            'password' => 'password123',
            'user_type' => $type,
            'status' => 'active',
        ])->assertRedirect();

        return User::where('email', $email)->firstOrFail();
    }
}
