<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
class Category extends Model {
    protected $fillable=['name','slug','description','parent_id','sort_order','is_active','image'];
    public function parent(): BelongsTo { return $this->belongsTo(Category::class,'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Category::class,'parent_id'); }
    public function products(): HasMany { return $this->hasMany(Product::class); }

    public function imageUrl(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return asset('images/article-gold-purity.jpg');
    }
}
