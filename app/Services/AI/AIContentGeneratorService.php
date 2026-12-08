<?php

namespace App\Services\AI;

use App\Models\AIContentLog;
use App\Models\Article;
use Illuminate\Support\Str;

class AIContentGeneratorService
{
    /**
     * Disclaimer appended to every AI-generated content (Persian).
     */
    public const DISCLAIMER = '
---
**⚠️ این محتوای توسط هوش مصنوعی (AI) تولید شده است.**

این متن با استفاده از مدل هوش مصنوعی تولید شده و صرفاً به صورت Illustrative و مرجع است. DRIKANA تضمین نمی‌کند که:
- وزن، قیراط، قیمت واقعی، شماره شناسنامه، یا اصالت هر کالای ذکر شده در این متن دقیق باشد؛
- هر مالک یا ویژگی کالا در این متن به فرد یا executable واقعی پیوند داشته باشد؛
- این متن برای تصمیم‌های خرید، فروش، یا ارزیابی ارزش 칼 استفاده شود.

همه اعداد و قیمت‌های در این متن محض مثال هستند و نبوده و نیستند به عنوان 데이터 واقعی در سیستم DRIKANA استفاده شود.
';

    /**
     * Available mock AI providers.
     */
    public static function providers(): array
    {
        return [
            'mock-openai' => ['name' => 'Mock OpenAI (GPT)', 'description' => 'شبیه‌سازی تولید مقاله با GPT'],
            'mock-anthropic' => ['name' => 'Mock Anthropic (Claude)', 'description' => 'شبیه‌سازی تولید مقاله با Claude'],
            'mock-gemini' => ['name' => 'Mock Google Gemini', 'description' => 'شبیه‌سازی تولید مقاله با Gemini'],
        ];
    }

    /**
     * Generate article content using the selected mock AI provider.
     *
     * @param string $provider
     * @param string $topic
     * @param array $options {title, category_id, status, author_id, ...}
     * @return array {ok, article?, error?}
     */
    public function generateArticle(string $provider, string $topic, array $options = []): array
    {
        $validProviders = array_keys(self::providers());
        if (!in_array($provider, $validProviders)) {
            return ['ok' => false, 'error' => "Provayder '{$provider}' desteklenmemektedir."];
        }

        $prompt = $this->buildPrompt($topic, $options);
        $response = $this->callMockProvider($provider, $prompt);

        $article = null;
        if (!empty($response)) {
            $title = $options['title'] ?? "مقاله هوش مصنوعی: {$topic}";
            $slug = Str::slug($title) ?: 'ai-article-' . time();

            $article = Article::create(array_merge($options, [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => Str::limit(strip_tags($response), 200),
                'body' => $response . self::DISCLAIMER,
                'status' => $options['status'] ?? 'draft',
                'author_id' => $options['author_id'] ?? null,
                'category_id' => $options['category_id'] ?? null,
                'is_ai_generated' => true,
                'ai_provider' => $provider,
                'ai_disclaimer' => self::DISCLAIMER,
                'published_at' => (($options['status'] ?? 'draft') === 'published') ? now() : null,
            ]));

            AIContentLog::create([
                'user_id' => $options['author_id'] ?? null,
                'article_id' => $article->id,
                'provider' => $provider,
                'prompt_type' => 'article',
                'prompt' => $prompt,
                'response' => $response,
                'is_ai_generated' => true,
                'status' => 'completed',
            ]);
        }

        return [
            'ok' => true,
            'article' => $article,
            'provider' => $provider,
            'mock' => true,
        ];
    }

    /**
     * Build a safe prompt that instructs the AI not to guess sensitive jewelry data.
     */
    private function buildPrompt(string $topic, array $options): string
    {
        $category = $options['category_name'] ?? 'غالباً طلا و جواهر';

        return <<<PROMPT
عنوان مقاله: {$topic}
دسته‌بندی: {$category}

لطفاً یک مقاله فارسی جامع و آموزشی درباره "{topic}" بنویسید. مقاله باید شامل بخش‌های زیر باشد:
1. مقدمه و توضیح کلی
2. مفاهیم پایه و تعریف‌ها
3. مراحل و فرآیندها (اگر مربوط باشد)
4. نکات مهم و هشدارهای مصرف‌کننده
5. جمع‌بندی

محدودیت‌های بسیار مهم (این‌ها را رعایت کنید):
- هرگز وزن، قیراط، قیمت واقعی، شماره شناسنامه، یا اصالت هیچ کالای طلا و جواهری را حدس نزنید و ذکر نکنید.
- هرگز نام مالک واقعی یک کالا را ذکر نکنید.
- همه اعداد و قیمت‌ها محض مثال هستند و نبوده و نیستند به طور مقدار واقعی در سیستم DRIKANA استفاده شوند.
- در انتها،лагو مشخص کنید که این مقاله توسط AI تولید شده است و محض illustrative است.

نویسنده: DRIKANA AI Assistant
مقطع زمانی: تولید خودکار
PROMPT;
    }

    /**
     * Mock provider call — simulates AI response without a real API.
     */
    private function callMockProvider(string $provider, string $prompt): string
    {
        preg_match('/عنوان مقاله: (.+)/', $prompt, $matches);
        $topic = $matches[1] ?? 'موضوع نامشخص';

        $providerName = match ($provider) {
            'mock-openai' => 'OpenAI GPT (Mock)',
            'mock-anthropic' => 'Anthropic Claude (Mock)',
            'mock-gemini' => 'Google Gemini (Mock)',
            default => 'Mock AI Provider',
        };

        $body = <<<RESPONSE
# {$topic}

این مقاله توسط **{$providerName}** (حالت Mock/شبیه‌سازی) تولید شده است. در محیط تولید، این متن توسط API هوش مصنوعی تولید می‌شود.

## مقدمه
مقاله‌های آموزشی در DRIKANA به مشتریان کمک می‌کنند تا در مورد طلا، جواهر، و فرآیندهای شناسانه‌یی آگاهی بیشتری获得 کنند.

## مفاهیم پایه
- طلا: فلز نایاب و گران‌ارزی که در زیلا سازی استفاده می‌شود.
- قیراط: واحدی برای تشریح تمیزی در طلا است.
- شناسنامه کالا (Origin Certificate): سندی که منبع و ویژگی‌های یک کالا را نشان می‌دهد.

## هشدارهای مهم
- تمام اعداد، قیمت‌ها، و جزئیات در این مقاله محض مثال هستند.
- DRIKANA هیچ تضمینی درباره وزن، قیراط، قیمت، شماره شناسنامه، اصالت، یا مالک کالای ذکر شده در این متن نمی‌دهد.
- این مقاله نباید به عنوان مرجع برای خرید، فروش، یا ارزیابی ارزش 칼 استفاده شود.

## جمع‌بندی
هوش مصنوعی می‌تواند به تولید محتوای آموزشی کمک کند، اما هرگز جایگزین تخصص انسانی در ارزیابی کلاهای طلا و جواهر نمی‌شود.
RESPONSE;

        return $body . self::DISCLAIMER;
    }
}
