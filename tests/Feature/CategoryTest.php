<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\AdditionalCatalogCategoriesSeeder;
use Database\Seeders\MarketplaceSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
    }

    public function test_admin_can_create_a_subcategory_with_an_image(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@drikana.test')->firstOrFail();
        $parent = Category::where('slug', 'gold-jewelry')->firstOrFail();

        $this->actingAs($admin)->post(route('marketplace.categories.store'), [
            'name' => 'گردنبند',
            'slug' => 'necklaces',
            'parent_id' => $parent->id,
            'sort_order' => 3,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('necklaces.jpg'),
        ])->assertRedirect(route('marketplace.categories.index'));

        $category = Category::where('slug', 'necklaces')->firstOrFail();
        $this->assertSame($parent->id, $category->parent_id);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_category_image_url_uses_public_storage(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('categories/rings.jpg', 'image');
        $category = Category::create([
            'name' => 'انگشتر',
            'slug' => 'rings-image-test',
            'image' => 'categories/rings.jpg',
        ]);

        $this->assertStringContainsString('storage/categories/rings.jpg', $category->imageUrl());
    }

    public function test_filtering_a_parent_category_includes_its_subcategory_products(): void
    {
        $parent = Category::where('slug', 'gold-jewelry')->firstOrFail();

        $this->get(route('shop.index', ['category' => $parent->id]))
            ->assertOk()
            ->assertSee('انگشتر طلای پرنسس ۱۸ عیار')
            ->assertSee('دستبند طلای کارتبه ۱۸ عیار');
    }

    public function test_homepage_displays_active_categories_and_their_children(): void
    {
        $parent = Category::with('children')->where('slug', 'gold-jewelry')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($parent->name)
            ->assertSee('انگشتر');
    }

    public function test_additional_catalog_categories_and_subcategories_are_seeded_idempotently(): void
    {
        $this->seed(AdditionalCatalogCategoriesSeeder::class);
        $this->seed(AdditionalCatalogCategoriesSeeder::class);

        $expectedRoots = [
            'watches',
            'precious-stones',
            'tools-hardware',
            'cosmetics',
            'digital-goods',
            'mobile-accessories',
        ];

        $this->assertSame(6, Category::whereIn('slug', $expectedRoots)->whereNull('parent_id')->count());
        $this->assertSame(6, Category::whereIn('slug', $expectedRoots)->whereNull('parent_id')->where('is_active', true)->count());
        $this->assertSame(34, Category::whereIn('parent_id', Category::whereIn('slug', $expectedRoots)->select('id'))->count());
        $this->assertSame(
            Category::where('slug', 'mobile-accessories')->value('id'),
            Category::where('slug', 'phone-cases')->value('parent_id')
        );
    }

    public function test_shop_hides_subcategory_chips_on_mobile_and_links_to_all_categories(): void
    {
        $this->seed(AdditionalCatalogCategoriesSeeder::class);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee(route('shop.categories.index'), false)
            ->assertSee('نمایش همه دسته‌بندی‌ها')
            ->assertSee('child-category-filter');
    }

    public function test_all_categories_page_lists_parent_categories_and_selectable_subcategories(): void
    {
        $this->seed(AdditionalCatalogCategoriesSeeder::class);
        $watch=Category::where('slug','watches')->firstOrFail();
        $smartWatch=Category::where('slug','smart-watches')->firstOrFail();

        $this->get(route('shop.categories.index'))
            ->assertOk()
            ->assertSee('نمایش همهٔ دسته‌بندی‌ها')
            ->assertSee($watch->name)
            ->assertSee($smartWatch->name)
            ->assertSee(route('shop.index',['category'=>$watch->id]),false)
            ->assertSee(route('shop.index',['category'=>$smartWatch->id]),false);
    }
}
