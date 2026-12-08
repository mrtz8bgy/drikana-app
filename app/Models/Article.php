<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable=[
        'category_id','author_id','title','slug','excerpt','body','cover','status',
        'published_at','seo_title','seo_description','views','is_featured',
        'is_ai_generated','ai_provider','ai_disclaimer'
    ];
    protected $casts=[
        'published_at'=>'datetime','is_featured'=>'boolean','is_ai_generated'=>'boolean',
    ];
    public function category(): BelongsTo { return $this->belongsTo(ArticleCategory::class,'category_id'); }
    public function author(): BelongsTo { return $this->belongsTo(User::class,'author_id'); }
    public function aiLogs(): HasMany { return $this->hasMany(AIContentLog::class,'article_id'); }
    public function scopePublished($q) { return $q->where('status','published')->where('published_at','<=',now()); }
    public function scopeAIGenerated($q) { return $q->where('is_ai_generated', true); }
    public function scopeHumanGenerated($q) { return $q->where('is_ai_generated', false); }

    public function getCoverUrlAttribute(): string
    {
        $cover = trim((string) $this->cover);
        if ($cover === '') {
            return asset('images/article-gold-purity.jpg');
        }

        if (Str::startsWith($cover, ['http://', 'https://'])) {
            return $cover;
        }

        $cover = ltrim($cover, '/');

        return Str::startsWith($cover, 'images/')
            ? asset($cover)
            : asset('storage/' . $cover);
    }
}
