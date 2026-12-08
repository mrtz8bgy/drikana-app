<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
class Discount extends Model {
    protected $fillable=['code','title','type','value','min_order','max_discount','starts_at','expires_at','usage_limit','used_count','is_active'];
    protected $casts=['is_active'=>'boolean','starts_at'=>'date','expires_at'=>'date'];
    public function usages(): HasMany { return $this->hasMany(DiscountUsage::class); }
    public function isValid(): bool {
        if (!$this->is_active) return false;
        if ($this->starts_at && Carbon::now()->lt($this->starts_at)) return false;
        if ($this->expires_at && Carbon::now()->gt($this->expires_at)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        return true;
    }
    public function calculateDiscount(float $orderTotal): float {
        if (!$this->isValid()) return 0;
        if ($orderTotal < $this->min_order) return 0;
        $amount = $this->type === 'percent' ? $orderTotal * ($this->value / 100) : $this->value;
        if ($this->max_discount && $amount > $this->max_discount) $amount = $this->max_discount;
        return $amount;
    }
}
