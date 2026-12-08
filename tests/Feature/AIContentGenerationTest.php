<?php

namespace Tests\Feature;

use App\Models\Article; use App\Models\AIContentLog; use App\Models\User;
use Database\Seeders\RolePermissionSeeder; use Database\Seeders\MarketplaceSeeder;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AIContentGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MarketplaceSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_admin_can_access_ai_content_page(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->get('/admin/ai-content');
        $response->assertStatus(200);
        $response->assertSee('تولید محتوا با هوش مصنوعی');
    }

    public function test_customer_cannot_access_ai_content(): void
    {
        $c = User::where('email', 'customer@drikana.test')->first();
        $response = $this->actingAs($c)->get('/admin/ai-content');
        $response->assertStatus(403);
    }

    public function test_ai_generates_article_with_disclaimer(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $category = \App\Models\ArticleCategory::first();

        $response = $this->actingAs($a)->post('/admin/ai-content/generate', [
            'provider' => 'mock-openai',
            'topic' => 'شناسایی طلا اصیل',
            'title' => 'راهنمای شناسایی طلا اصیل',
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('articles', [
            'title' => 'راهنمای شناسایی طلا اصیل',
            'is_ai_generated' => true,
            'ai_provider' => 'mock-openai',
        ]);

        $article = Article::where('title', 'راهنمای شناسایی طلا اصیل')->first();
        $this->assertNotNull($article);
        $this->assertStringContainsString('توسط هوش مصنوعی (AI) تولید شده است', $article->body);
        $this->assertStringContainsString('وزن، قیراط، قیمت واقعی، شماره شناسنامه، یا اصالت', $article->body);
    }

    public function test_ai_never_guesses_sensitive_jewelry_data(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->post('/admin/ai-content/generate', [
            'provider' => 'mock-gemini',
            'topic' => 'قیراط طلا',
            'title' => 'راهنمای قیراط طلا',
            'status' => 'draft',
        ]);
        $response->assertRedirect();

        $article = Article::where('title', 'راهنمای قیراط طلا')->first();
        $this->assertNotNull($article);
        $body = $article->body;

        // AI must NOT contain specific real weight, karat, price, certificate, owner guesses
        $this->assertStringNotContainsString('۱۸ قیراط', $body);
        $this->assertStringNotContainsString('۲۱ قیراط', $body);
        $this->assertStringNotContainsString('DRK-', $body);
        $this->assertStringContainsString('توسط هوش مصنوعی (AI) تولید شده است', $body);
        $this->assertStringContainsString('هیچ تضمینی درباره وزن، قیراط، قیمت', $body);
    }

    public function test_ai_content_log_is_created(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/ai-content/generate', [
            'provider' => 'mock-anthropic',
            'topic' => 'چگونه طلاخرید کنید',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('ai_content_logs', [
            'provider' => 'mock-anthropic',
            'prompt_type' => 'article',
            'is_ai_generated' => true,
            'status' => 'completed',
        ]);
    }

    public function test_ai_marks_article_as_ai_generated(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $this->actingAs($a)->post('/admin/ai-content/generate', [
            'provider' => 'mock-openai',
            'topic' => 'تأثیر قیراط على قیمت طلا',
            'title' => 'راهنمای قیراط طلا',
            'status' => 'published',
        ]);

        $article = Article::where('title', 'راهنمای قیراط طلا')->first();
        $this->assertNotNull($article);
        $this->assertTrue($article->is_ai_generated);
        $this->assertEquals('mock-openai', $article->ai_provider);
        $this->assertNotNull($article->published_at);
    }

    public function test_ai_content_page_shows_providers(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->get('/admin/ai-content');
        $response->assertSee('Mock OpenAI (GPT)');
        $response->assertSee('Mock Anthropic (Claude)');
        $response->assertSee('Mock Google Gemini');
    }

    public function test_ai_logs_page_accessible(): void
    {
        $a = User::where('email', 'admin@drikana.test')->first();
        $response = $this->actingAs($a)->get('/admin/ai-content/logs');
        $response->assertStatus(200);
    }
}
