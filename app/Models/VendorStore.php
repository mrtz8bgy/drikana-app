<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class VendorStore extends Model {
    protected $fillable=['name','slug','description','vendor_id','status'];
    public function vendor(): BelongsTo { return $this->belongsTo(Vendor::class); }
    public function products(): HasMany { return $this->hasMany(Product::class,'vendor_store_id'); }
}
