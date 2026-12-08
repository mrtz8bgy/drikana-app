<?php
namespace Database\Seeders;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
class ArticleSeeder extends Seeder {
    public function run(): void {
        $admin = User::where('email','admin@drikana.test')->first();
        $cats = [
            ['name'=>'راهنمای خرید طلا','slug'=>'gold-buying-guide','description'=>'آموزش خرید طلای اصل و تشخیص تقلب'],
            ['name'=>'نگهداری جواهرات','slug'=>'jewelry-care','description'=>'روش نگهداری و تمیز کردن زیورآلات'],
            ['name'=>'اخبار بازار طلا','slug'=>'gold-market-news','description'=>'تحلیل و اخبار بازار طلا و سکه'],
        ];
        foreach ($cats as $c) ArticleCategory::firstOrCreate(['slug'=>$c['slug']],$c);
        $articles = [
            ['title'=>'چگونه طلای اصل را از تقلبی تشخیص دهیم؟','slug'=>'how-to-identify-real-gold','category_id'=>1,'excerpt'=>'راهنمای کامل تشخیص طلای اصل با کد استاندارد، عیار و تست‌های خانگی.','body'=>'<p>تشخیص طلای اصل یکی از مهم‌ترین مهارت‌های خریداران است. در این مقاله با کد استاندارد ۷۵۰، عیار ۱۸، تست آهنربا و بررسی فاکتور رسمی آشنا می‌شوید.</p><p>همیشه از فروشگاه‌های دارای مجوز و شناسنامه دیجیتال خرید کنید.</p>','status'=>'published','is_featured'=>true,'cover'=>'images/article-gold-purity.jpg'],
            ['title'=>'نگهداری صحیح از جواهرات طلا و الماس','slug'=>'jewelry-care-guide','category_id'=>2,'excerpt'=>'روش‌های تمیز کردن، نگهداری و جلوگیری از خط و خش روی زیورآلات.','body'=>'<p>برای حفظ درخشش جواهرات، آن‌ها را در جعبه‌های نرم نگه دارید، از تماس با عطر و مواد شیمیایی دور کنید و هر چند ماه یک‌بار به‌صورت تخصصی تمیز کنید.</p>','status'=>'published','is_featured'=>false,'cover'=>'images/article-gold-purity.jpg'],
            ['title'=>'تحلیل بازار طلا و عوامل مؤثر بر قیمت سکه','slug'=>'gold-market-analysis','category_id'=>3,'excerpt'=>'بررسی عوامل داخلی و خارجی مؤثر بر قیمت طلا، سکه و دلار.','body'=>'<p>قیمت طلا تحت تأثیر قیمت جهانی اونس، نرخ دلار، حباب سکه و عرضه و تقاضای داخلی قرار می‌گیرد. در این مقاله هر عامل را جداگانه بررسی می‌کنیم.</p>','status'=>'published','is_featured'=>true,'cover'=>'images/article-gold-purity.jpg'],
            ['title'=>'راهنمای انتخاب انگشتر نامزدی','slug'=>'engagement-ring-guide','category_id'=>1,'excerpt'=>'از انتخاب سنگ تا بودجه‌بندی؛ هر آنچه برای خرید انگشتر نامزدی باید بدانید.','body'=>'<p>انتخاب انگشتر نامزدی نیازمند توجه به سلیقه، بودجه و کیفیت سنگ است. این راهنما به شما کمک می‌کند بهترین انتخاب را داشته باشید.</p>','status'=>'draft','is_featured'=>false,'cover'=>'images/article-gold-purity.jpg'],
            // مقالات تولیدشده توسط AI
            ['title'=>'شناسایی طلا اصیل vs مصنوعی — راهنمای کامل','slug'=>'ai-real-gold-vs-fake','category_id'=>1,'excerpt'=>'مقوله طلا اصیل و مصنوعی را در این مقاله آموزشی بررسی می‌کنیم.','body'=>'<p>در این مقاله به بررسی تفاوت‌های طلا اصیل و مصنوعی می‌پردازیم.</p>','status'=>'published','is_featured'=>false,'is_ai_generated'=>true,'ai_provider'=>'mock-openai','ai_disclaimer'=>'⚠️ این محتوای توسط هوش مصنوعی (AI) تولید شده است. تمام اعداد و قیمت‌ها محض مثال هستند.','cover'=>'images/article-gold-purity.jpg','published_at'=>now()],
            ['title'=>'شناسنامه کالا (Origin Certificate) چیست؟','slug'=>'ai-origin-certificate-guide','category_id'=>3,'excerpt'=>'همه آنچه باید درباره شناسنامه منبع کالا بدانید.','body'=>'<p>شناسنامه کالا یکی از مهم‌ترین اسناد در تجارت طلا و جواهر است.</p>','status'=>'published','is_featured'=>false,'is_ai_generated'=>true,'ai_provider'=>'mock-anthropic','ai_disclaimer'=>'⚠️ این محتوای توسط هوش مصنوعی (AI) تولید شده است. تمام اعداد و قیمت‌ها محض مثال هستند.','cover'=>'images/origin-certificate.jpg','published_at'=>now()],
        ];
        foreach ($articles as $a) {
            $a['author_id'] = $admin?->id;
            if (!isset($a['published_at']) && $a['status']==='published') $a['published_at'] = now();
            Article::firstOrCreate(['slug'=>$a['slug']],$a);
        }
    }
}
