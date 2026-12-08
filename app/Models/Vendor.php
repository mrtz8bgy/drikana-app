<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Vendor extends Model {
    protected $fillable=['name','user_id','national_id','status','commission_percent'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function stores(): HasMany { return $this->hasMany(VendorStore::class); }
}
