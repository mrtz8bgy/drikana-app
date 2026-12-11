<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model {
    protected $fillable=['category_id','vendor_store_id','title','slug','sku','description','short_description','featured_image','gallery','colors','base_price','discount_percent','discount_starts_at','discount_ends_at','stock_quantity','karat','weight','material','gemstone','dimensions','care_info','labor_fee_percent','profit_percent','status','is_special','is_featured','views'];
    protected function casts(): array {
        return ['gallery'=>'array','colors'=>'array','base_price'=>'decimal:2','discount_percent'=>'decimal:2','discount_starts_at'=>'datetime','discount_ends_at'=>'datetime','karat'=>'decimal:2','weight'=>'decimal:3','is_special'=>'boolean','is_featured'=>'boolean'];
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function store(): BelongsTo { return $this->belongsTo(VendorStore::class,'vendor_store_id'); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function isDiscountActive(): bool {
        if ((float)($this->discount_percent ?? 0) <= 0) return false;

        $now=now();
        return (!$this->discount_starts_at || $this->discount_starts_at->lte($now))
            && (!$this->discount_ends_at || $this->discount_ends_at->gte($now));
    }
    public function priceAfterDiscount(float $price): float {
        if (!$this->isDiscountActive()) return round($price);

        return round($price * (1 - ((float)$this->discount_percent / 100)));
    }
    public function incrementView() { $this->increment('views'); }
}
