<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model {
    protected $fillable=['category_id','vendor_store_id','title','slug','sku','description','short_description','featured_image','gallery','colors','base_price','stock_quantity','karat','weight','material','gemstone','dimensions','care_info','labor_fee_percent','profit_percent','status','is_special','is_featured','views'];
    protected function casts(): array {
        return ['gallery'=>'array','colors'=>'array','base_price'=>'decimal:2','karat'=>'decimal:2','weight'=>'decimal:3','is_special'=>'boolean','is_featured'=>'boolean'];
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function store(): BelongsTo { return $this->belongsTo(VendorStore::class,'vendor_store_id'); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function incrementView() { $this->increment('views'); }
}
