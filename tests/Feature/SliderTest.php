<?php

namespace Tests\Feature;

use App\Models\Slider; use App\Models\User;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SliderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
    }

    public function test_admin_can_list_sliders(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        Slider::create(['title' => 'تخفیف عید', 'image' => 'slider-1.jpg', 'sort_order' => 1, 'is_active' => true]);
        $response = $this->actingAs($a)->get('/admin/sliders');
        $response->assertStatus(200);
        $response->assertSee('تخفیف عید');
    }

    public function test_customer_cannot_access_sliders(): void
    {
        $c = User::where('email', 'customer@drikana.test')->first();
        $response = $this->actingAs($c)->get('/admin/sliders');
        $response->assertStatus(403);
    }

    public function test_admin_can_create_slider(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $image = \Illuminate\Http\UploadedFile::fake()->create('/tmp/test-slider.png', 67);
        $response = $this->actingAs($a)->post('/admin/sliders', [
            'title' => 'اسلایدر تست',
            'subtitle' => 'زیرعنوان تست',
            'image' => $image,
            'link' => '/shop',
            'sort_order' => 1,
            'is_active' => '1',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('sliders', ['title' => 'اسلایدر تست', 'is_active' => true]);
    }

    public function test_admin_can_update_slider(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $s = Slider::create(['title' => 'قدیم', 'image' => 'old.jpg', 'sort_order' => 1, 'is_active' => true]);
        $response = $this->actingAs($a)->put('/admin/sliders/' . $s->id, [
            'title' => 'جدید',
            'subtitle' => 'زیرعنوان جدید',
            'link' => '/shop',
            'sort_order' => 2,
            'is_active' => '1',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('sliders', ['id' => $s->id, 'title' => 'جدید', 'sort_order' => 2]);
    }

    public function test_admin_can_delete_slider(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $s = Slider::create(['title' => 'حذف شود', 'image' => 'del.jpg', 'sort_order' => 1, 'is_active' => true]);
        $response = $this->actingAs($a)->delete('/admin/sliders/' . $s->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('sliders', ['id' => $s->id]);
    }

    public function test_homepage_shows_active_sliders(): void
    {
        Slider::create(['title' => 'اسـلایدر فعال', 'image' => 'active.jpg', 'sort_order' => 1, 'is_active' => true]);
        Slider::create(['title' => 'اسلایدر غیرفعال', 'image' => 'inactive.jpg', 'sort_order' => 2, 'is_active' => false]);
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('اسـلایدر فعال');
        $response->assertDontSee('اسلایدر غیرفعال');
        $response->assertSee('images/sliders/active.jpg');
        $response->assertSee('data-home-slider', false);
    }

    public function test_slider_image_url_accessor(): void
    {
        $s = Slider::create(['title' => 'تست URL', 'image' => 'test.jpg']);
        $this->assertStringContainsString('images/sliders/test.jpg', $s->imageUrl());
    }

    public function test_slider_image_url_uses_public_storage_for_uploaded_images(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('sliders/uploaded.jpg', 'image');
        $s = Slider::create(['title' => 'تصویر بارگذاری‌شده', 'image' => 'uploaded.jpg']);

        $this->assertStringContainsString('storage/sliders/uploaded.jpg', $s->imageUrl());
    }

    public function test_slider_active_scope(): void
    {
        Slider::create(['title' => 'A', 'image' => 'a.jpg', 'sort_order' => 2, 'is_active' => true]);
        Slider::create(['title' => 'B', 'image' => 'b.jpg', 'sort_order' => 1, 'is_active' => false]);
        Slider::create(['title' => 'C', 'image' => 'c.jpg', 'sort_order' => 1, 'is_active' => true]);
        $active = Slider::active()->get();
        $this->assertCount(2, $active);
        $this->assertTrue($active->first()->sort_order <= $active->last()->sort_order);
    }
}
