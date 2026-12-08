<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\AIContentLog;
use App\Services\AI\AIContentGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Audit as FacadesAudit;

class AIContentController extends Controller
{
    protected AIContentGeneratorService $ai;

    public function __construct(AIContentGeneratorService $ai)
    {
        $this->ai = $ai;
    }

    public function index()
    {
        $providers = AIContentGeneratorService::providers();
        $categories = ArticleCategory::where('is_active', true)->orderBy('sort_order')->get();
        $aiArticles = Article::aiGenerated()->latest()->paginate(10);
        $aiLogs = AIContentLog::latest()->limit(10)->get();
        return view('admin.ai-content.index', compact('providers', 'categories', 'aiArticles', 'aiLogs'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:mock-openai,mock-anthropic,mock-gemini',
            'topic' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:article_categories,id',
            'status' => 'required|in:draft,published',
        ]);

        $category = ArticleCategory::find($request->category_id);
        $options = [
            'title' => $request->title,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'author_id' => auth()->id(),
            'category_name' => $category?->name,
        ];

        $result = $this->ai->generateArticle($request->provider, $request->topic, $options);

        if (!$result['ok']) {
            return back()->with('error', 'خطا در تولید محتوا: ' . $result['error']);
        }

        $article = $result['article'];
        $msg = 'مقاله هوش مصنوعی با موفقیت تولید شد.';
        if ($request->status === 'published') {
            $msg .= ' (منتشر شده)';
        } else {
            $msg .= ' (پیش‌نویس)';
        }

        return redirect()->route('admin.articles.edit', $article)
            ->with('success', $msg)
            ->with('ai_generated', true);
    }

    public function logs()
    {
        $logs = AIContentLog::with('user', 'article')->latest()->paginate(15);
        return view('admin.ai-content.logs', compact('logs'));
    }

    public function destroyLog(AIContentLog $log)
    {
        $log->delete();
        return back()->with('success', 'لاگ AI حذف شد.');
    }
}
