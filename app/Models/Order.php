<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Order extends Model {
    protected $fillable=['user_id','customer_first_name','customer_last_name','customer_phone','province','city','postal_code','status','payment_status','subtotal','labor_fee','profit','tax','shipping_cost','total','price_snapshot','address'];
    protected function casts(): array {
        return ['price_snapshot'=>'array'];
    }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function marketplaceCommissions(): HasMany { return $this->hasMany(MarketplaceCommission::class); }
}
