<?php
namespace Tests\Feature;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ArticleTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(RolePermissionSeeder::class); }
    public function test_published_articles_are_visible_on_blog(): void {
        $cat = ArticleCategory::create(['name'=>'تست','slug'=>'test-cat']);
        Article::create(['title'=>'مقاله تست طلا','slug'=>'test-gold','body'=>'<p>متن</p>','status'=>'published','published_at'=>now(),'category_id'=>$cat->id]);
        $this->get('/blog')->assertOk()->assertSee('مقاله تست طلا');
        $this->get('/blog/test-gold')->assertOk()->assertSee('مقاله تست طلا');
    }
    public function test_article_cover_url_supports_legacy_uploaded_and_missing_covers(): void {
        $legacy = new Article(['cover'=>'images/article-gold-purity.jpg']);
        $uploaded = new Article(['cover'=>'articles/cover.jpg']);
        $missing = new Article();
        $this->assertSame(asset('images/article-gold-purity.jpg'),$legacy->cover_url);
        $this->assertSame(asset('storage/articles/cover.jpg'),$uploaded->cover_url);
        $this->assertSame(asset('images/article-gold-purity.jpg'),$missing->cover_url);
    }
    public function test_draft_article_is_not_visible(): void {
        Article::create(['title'=>'پیش‌نویس مخفی','slug'=>'draft-hidden','body'=>'<p>متن</p>','status'=>'draft']);
        $this->get('/blog/draft-hidden')->assertNotFound();
    }
    public function test_admin_can_create_article(): void {
        $admin = User::where('email','admin@drikana.test')->first();
        $this->actingAs($admin)->post('/admin/articles',['title'=>'مقاله جدید','body'=>'<p>بدنه</p>','status'=>'published'])->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles',['title'=>'مقاله جدید','status'=>'published']);
    }
    public function test_customer_cannot_manage_articles(): void {
        $c = User::where('email','customer@drikana.test')->first();
        $this->actingAs($c)->get('/admin/articles')->assertForbidden();
    }
}
