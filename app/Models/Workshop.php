<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Workshop extends Model {
    protected $fillable=['name','code','manager_name','phone','address','status'];
    public function productionOrders(): HasMany { return $this->hasMany(ProductionOrder::class); }
    public function repairOrders(): HasMany { return $this->hasMany(RepairOrder::class); }
}
