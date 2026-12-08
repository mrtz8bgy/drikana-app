<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CartItem extends Model {
    protected $fillable=['cart_id','variant_id','quantity'];
    protected $appends=['unit_price'];
    public function getUnitPriceAttribute(): float {
        $variant=$this->variant;
        return (float)($variant?->price_override ?? 0);
    }
    public function cart(): BelongsTo { return $this->belongsTo(Cart::class); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class); }
}
