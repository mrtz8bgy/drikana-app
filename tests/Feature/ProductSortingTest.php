<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSortingTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_sorted_by_price_in_both_directions(): void
    {
        $middle = $this->createProduct('middle-price', 200);
        $expensive = $this->createProduct('high-price', 300);
        $cheapest = $this->createProduct('variant-price', 0);
        $unpriced = $this->createProduct('unpriced', 0);
        $this->createVariant($cheapest, 100);

        $this->get(route('shop.index', ['sort' => 'cheapest']))
            ->assertOk()
            ->assertSeeInOrder([$cheapest->title, $middle->title, $expensive->title, $unpriced->title]);

        $this->get(route('shop.index', ['sort' => 'most_expensive']))
            ->assertOk()
            ->assertSeeInOrder([$expensive->title, $middle->title, $cheapest->title, $unpriced->title]);
    }

    public function test_products_can_be_sorted_by_creation_date(): void
    {
        $older = $this->createProduct('older-product', 100);
        $older->forceFill(['created_at' => now()->subDay()])->save();
        $newer = $this->createProduct('newer-product', 100);

        $this->get(route('shop.index', ['sort' => 'newest']))
            ->assertOk()
            ->assertSeeInOrder([$newer->title, $older->title]);
    }

    public function test_best_selling_sort_counts_only_paid_order_items(): void
    {
        $lessPopular = $this->createProduct('less-popular', 100);
        $morePopular = $this->createProduct('more-popular', 100);
        $lessPopularVariant = $this->createVariant($lessPopular, 100);
        $morePopularVariant = $this->createVariant($morePopular, 100);

        $this->createOrderItem($lessPopularVariant, 5, 'paid');
        $this->createOrderItem($lessPopularVariant, 50, 'unpaid');
        $this->createOrderItem($morePopularVariant, 8, 'paid');

        $this->get(route('shop.index', ['sort' => 'best_selling']))
            ->assertOk()
            ->assertSeeInOrder([$morePopular->title, $lessPopular->title]);
    }

    public function test_product_listing_paginates_and_preserves_search_and_sort_filters(): void
    {
        for ($index = 1; $index <= 13; $index++) {
            $this->createProduct('pagination-item-'.$index, $index);
        }

        $this->get(route('shop.index', ['sort' => 'cheapest', 'q' => 'pagination-item']))
            ->assertOk()
            ->assertSee('pagination-item-1')
            ->assertDontSee('pagination-item-13')
            ->assertSee('صفحه‌بندی محصولات', false)
            ->assertSee('نمایش 1 تا 12 از 13 محصول', false)
            ->assertSee('shop-page-link is-current', false)
            ->assertDontSee('Showing 1 to 12 of 13 results', false)
            ->assertSee('page=2', false)
            ->assertSee('sort=cheapest', false)
            ->assertSee('q=pagination-item', false);

        $this->get(route('shop.index', ['sort' => 'cheapest', 'q' => 'pagination-item', 'page' => 2]))
            ->assertOk()
            ->assertSee('pagination-item-13')
            ->assertDontSee('<strong>pagination-item-1</strong>', false);
    }

    private function createProduct(string $slug, float $price): Product
    {
        return Product::create([
            'title' => $slug,
            'slug' => $slug,
            'base_price' => $price,
            'status' => 'published',
        ]);
    }

    private function createVariant(Product $product, float $price): ProductVariant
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
            'unit_price' => 100,
        ]);
    }
}
