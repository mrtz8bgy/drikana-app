<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdditionalCatalogCategoriesSeeder;
use Database\Seeders\CategoryContentSeeder;
use Database\Seeders\DemoContentSeeder;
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
            'description' => 'گردنبندهای متنوع برای استفاده روزمره.',
            'parent_id' => $parent->id,
            'sort_order' => 3,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('necklaces.jpg'),
        ])->assertRedirect(route('marketplace.categories.index'));

        $category = Category::where('slug', 'necklaces')->firstOrFail();
        $this->assertSame($parent->id, $category->parent_id);
        $this->assertSame('گردنبندهای متنوع برای استفاده روزمره.', $category->description);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_category_description_is_editable_and_displayed_in_the_catalog(): void
    {
        $admin = User::where('email', 'admin@drikana.test')->firstOrFail();
        $category = Category::where('slug', 'rings')->firstOrFail();
        $description = 'راهنمای دسته‌بندی انگشتر برای نمایش در فروشگاه.';

        $this->actingAs($admin)->put(route('marketplace.categories.update', $category), [
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $description,
            'parent_id' => $category->parent_id,
            'sort_order' => $category->sort_order,
            'is_active' => '1',
        ])->assertRedirect(route('marketplace.categories.index'));

        $this->get(route('shop.categories.index'))->assertOk()->assertSee($description);
        $this->get(route('shop.index', ['category' => $category->id]))->assertOk()->assertSee($description);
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

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee($parent->name)
            ->assertSee('انگشتر');

        $remainingChildren = max(0, $parent->children->count() - 2);
        if ($remainingChildren > 0) {
            $response->assertSee('+'.$remainingChildren, false)
                ->assertSee(route('shop.categories.index'), false);
        }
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

    public function test_shop_offers_sort_options_instead_of_category_chips(): void
    {
        $this->seed(AdditionalCatalogCategoriesSeeder::class);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('name="sort"', false)
            ->assertSee('value="newest"', false)
            ->assertSee('value="cheapest"', false)
            ->assertSee('value="most_expensive"', false)
            ->assertSee('value="best_selling"', false)
            ->assertDontSee('نمایش همه دسته‌بندی‌ها')
            ->assertDontSee('child-category-filter');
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

    public function test_category_content_seeder_fills_empty_categories_without_overwriting_later_edits(): void
    {
        $this->seed(AdditionalCatalogCategoriesSeeder::class);
        $this->seed(DemoContentSeeder::class);
        $this->seed(CategoryContentSeeder::class);

        $categories = Category::all();
        $this->assertSame(45, $categories->count());
        $this->assertSame(0, $categories->filter(fn ($item) => blank($item->description))->count());
        $this->assertSame(0, Category::whereDoesntHave('products', fn ($query) => $query->where('status', 'published'))->count());

        $category = Category::where('slug', 'mens-watches')->firstOrFail();
        $sample = Product::where('slug', 'sample-mens-watches')->firstOrFail();
        $this->assertNotEmpty($category->description);
        $this->assertSame($category->id, $sample->category_id);
        $this->assertSame('published', $sample->status);
        $this->assertSame(0.0, (float) $sample->base_price);
        $this->assertSame(0, $sample->stock_quantity);

        $this->seed(CategoryContentSeeder::class);
        $this->assertSame(1, Product::where('slug', 'sample-mens-watches')->count());
        $sample->update(['care_info' => null]);
        $this->seed(CategoryContentSeeder::class);
        $this->assertSame('اطلاعات نگهداری این محصول نمونه پس از ثبت مدل و جنس واقعی تکمیل می‌شود.', $sample->fresh()->care_info);
        $category->update(['description' => 'توضیح ویرایش‌شده توسط مدیر']);
        $this->seed(CategoryContentSeeder::class);
        $this->assertSame('توضیح ویرایش‌شده توسط مدیر', $category->fresh()->description);

        $this->get(route('shop.index', ['category' => $category->id]))
            ->assertOk()
            ->assertSee($sample->title)
            ->assertSee('قیمت پس از تکمیل اطلاعات');
        $this->get(route('shop.show', $sample))
            ->assertOk()
            ->assertSee('اطلاعات نگهداری این محصول نمونه پس از ثبت مدل و جنس واقعی تکمیل می‌شود.')
            ->assertSee('این محصول در حال حاضر برای خرید موجود نیست.')
            ->assertDontSee('افزودن به سبد خرید');
    }
}
