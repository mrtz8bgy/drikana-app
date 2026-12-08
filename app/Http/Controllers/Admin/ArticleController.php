<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ArticleController extends Controller {
    public function index(Request $request) {
        $articles = Article::with('category')->when($request->filled('q'),fn($q)=>$q->where('title','like','%'.$request->q.'%'))->latest()->paginate(15)->withQueryString();
        return view('admin.articles.index',['articles'=>$articles]);
    }
    public function create() { return view('admin.articles.create',['categories'=>ArticleCategory::where('is_active',true)->orderBy('sort_order')->get()]); }
    public function store(Request $request) {
        $data = $request->validate([
            'title'=>'required|string|max:255','category_id'=>'nullable|exists:article_categories,id',
            'excerpt'=>'nullable|string|max:500','body'=>'required|string','status'=>'required|in:draft,published',
            'seo_title'=>'nullable|string|max:255','seo_description'=>'nullable|string|max:500','is_featured'=>'nullable|boolean',
        ]);
        $data['slug'] = Str::slug($request->input('slug') ?: $data['title']) ?: 'article-'.time();
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status']==='published' ? now() : null;
        $data['is_featured'] = $request->boolean('is_featured');
        if ($request->hasFile('cover')) { $data['cover'] = $request->file('cover')->store('articles','public'); }
        $article = Article::create($data);
        AuditService::log('article.create','content',$article,null,$data);
        return redirect(route('admin.articles.index'))->with('success','مقاله ثبت شد.');
    }
    public function edit(Article $article) { return view('admin.articles.edit',['article'=>$article,'categories'=>ArticleCategory::orderBy('sort_order')->get()]); }
    public function update(Request $request, Article $article) {
        $data = $request->validate([
            'title'=>'required|string|max:255','category_id'=>'nullable|exists:article_categories,id',
            'excerpt'=>'nullable|string|max:500','body'=>'required|string','status'=>'required|in:draft,published',
            'seo_title'=>'nullable|string|max:255','seo_description'=>'nullable|string|max:500','is_featured'=>'nullable|boolean',
        ]);
        $old = $article->toArray();
        $data['published_at'] = $data['status']==='published' ? ($article->published_at ?: now()) : null;
        $data['is_featured'] = $request->boolean('is_featured');
        if ($request->hasFile('cover')) { $data['cover'] = $request->file('cover')->store('articles','public'); }
        $article->update($data);
        AuditService::log('article.update','content',$article,$old,$data);
        return redirect(route('admin.articles.index'))->with('success','مقاله به‌روزرسانی شد.');
    }
    public function destroy(Article $article) {
        AuditService::log('article.delete','content',$article);
        $article->delete(); return redirect(route('admin.articles.index'))->with('success','مقاله حذف شد.');
    }
}
