<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CartItem extends Model {
    protected $fillable=['cart_id','variant_id','quantity'];
    protected $appends=['unit_price'];
    public function getUnitPriceAttribute(): float {
        $variant=$this->variant;
        $product=$variant?->product;
        $price=(float)($variant?->price_override ?: ($product?->base_price ?? 0));

        return $product ? $product->priceAfterDiscount($price) : $price;
    }
    public function cart(): BelongsTo { return $this->belongsTo(Cart::class); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class); }
}
