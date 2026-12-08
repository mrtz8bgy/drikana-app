<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
class ArticleController extends Controller {
    public function index(Request $request) {
        $articles = Article::published()->with('category')
            ->when($request->filled('category'),fn($q)=>$q->where('category_id',$request->category))
            ->when($request->filled('q'),fn($q)=>$q->where('title','like','%'.$request->q.'%'))
            ->latest('published_at')->paginate(12)->withQueryString();
        return view('shop.articles.index',['articles'=>$articles,'categories'=>ArticleCategory::where('is_active',true)->orderBy('sort_order')->get()]);
    }
    public function show(Article $article) {
        if ($article->status!=='published') abort(404);
        $article->increment('views');
        $related = Article::published()->where('id','!=',$article->id)->where('category_id',$article->category_id)->latest('published_at')->take(3)->get();
        return view('shop.articles.show',['article'=>$article,'related'=>$related]);
    }
}
