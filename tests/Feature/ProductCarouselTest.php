<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Slider;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_product_carousels_and_only_active_discounts(): void
    {
        $featured = $this->createProduct('featured-carousel', ['is_featured' => true]);
        $bestSeller = $this->createProduct('best-selling-carousel');
        $secondBestSeller = $this->createProduct('second-best-selling-carousel');
        $this->createOrderItem($this->createVariant($bestSeller, 1000), 6, 'paid');
        $this->createOrderItem($this->createVariant($secondBestSeller, 1000), 3, 'paid');

        $discounted = $this->createProduct('active-discount-carousel', [
            'discount_percent' => 15,
            'discount_starts_at' => now()->subDay(),
            'discount_ends_at' => now()->addDay(),
        ]);
        $this->createProduct('future-discount-carousel', [
            'discount_percent' => 20,
            'discount_starts_at' => now()->addDay(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($featured->title)
            ->assertSee($bestSeller->title)
            ->assertSee($discounted->title)
            ->assertSee('محصولات بعدی')
            ->assertDontSee('future-discount-carousel');
    }

    public function test_home_slider_local_link_uses_the_application_base_path(): void
    {
        Slider::create([
            'title' => 'Homepage slider',
            'link' => '/shop',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('shop.index').'"', false);
    }

    public function test_product_page_shows_related_products_from_the_same_category(): void
    {
        $category = Category::create(['name' => 'دستبند', 'slug' => 'bracelets']);
        $product = $this->createProduct('carousel-current', ['category_id' => $category->id]);
        $related = $this->createProduct('carousel-related', ['category_id' => $category->id]);
        $this->createProduct('carousel-unrelated');

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee($related->title)
            ->assertDontSee('carousel-unrelated');
    }

    public function test_checkout_applies_active_product_discount_to_saved_order_price(): void
    {
        $customer = User::create([
            'name' => 'Cart Customer',
            'email' => 'carousel-customer@example.test',
            'password' => Hash::make('password'),
        ]);
        $product = $this->createProduct('checkout-discount', [
            'discount_percent' => 15,
            'discount_starts_at' => now()->subDay(),
            'discount_ends_at' => now()->addDay(),
        ]);
        $variant = $this->createVariant($product, null);
        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'variant_id' => $variant->id, 'quantity' => 2]);

        $this->actingAs($customer)->post(route('order.store'), [
            'customer_first_name' => 'Cart',
            'customer_last_name' => 'Customer',
            'customer_phone' => '09120000000',
            'province' => 'تهران',
            'city' => 'تهران',
            'postal_code' => '1234567890',
            'address' => 'نشانی آزمایشی',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(1700.0, (float) $order->subtotal);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price' => 850,
        ]);
    }

    public function test_product_discount_is_inactive_outside_its_schedule(): void
    {
        $future = $this->createProduct('future-discount', [
            'discount_percent' => 20,
            'discount_starts_at' => now()->addDay(),
        ]);
        $expired = $this->createProduct('expired-discount', [
            'discount_percent' => 20,
            'discount_ends_at' => now()->subDay(),
        ]);

        $this->assertFalse($future->isDiscountActive());
        $this->assertFalse($expired->isDiscountActive());
        $this->assertSame(1000.0, $future->priceAfterDiscount(1000));
    }

    public function test_admin_can_save_a_scheduled_product_discount(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::where('email', 'admin@drikana.test')->firstOrFail();
        $product = $this->createProduct('admin-scheduled-discount');

        $this->actingAs($admin)->put(route('marketplace.products.update', $product), [
            'title' => $product->title,
            'slug' => $product->slug,
            'karat' => 18,
            'weight' => 1,
            'status' => 'published',
            'discount_percent' => 25,
            'discount_starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'discount_ends_at' => now()->addHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $product->refresh();
        $this->assertSame('25.00', $product->discount_percent);
        $this->assertTrue($product->isDiscountActive());
    }

    private function createProduct(string $slug, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'title' => $slug,
            'slug' => $slug,
            'base_price' => 1000,
            'status' => 'published',
        ], $attributes));
    }

    private function createVariant(Product $product, ?float $price): ProductVariant
    {
        return ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $product->slug.'-variant',
            'price_override' => $price,
            'is_active' => true,
        ]);
    }

    private function createOrderItem(ProductVariant $variant, int $quantity, string $paymentStatus): void
    {
        $order = Order::create(['payment_status' => $paymentStatus]);

        OrderItem::create([
            'order_id' => $order->id,
            'variant_id' => $variant->id,
            'quantity' => $quantity,
            'unit_price' => $variant->price_override,
        ]);
    }
}
