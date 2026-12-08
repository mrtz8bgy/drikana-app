<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
class ProductVariant extends Model {
    protected $fillable=['product_id','size','weight','sku','price_override','is_active'];
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function inventory(): HasOne { return $this->hasOne(Inventory::class, 'variant_id'); }
}
