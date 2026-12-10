<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
class Vendor extends Model {
    protected $fillable=['name','user_id','national_id','status','commission_percent','provider_type'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function stores(): HasMany { return $this->hasMany(VendorStore::class); }
    public function wallet(): HasOne { return $this->hasOne(VendorWallet::class); }
    public function withdrawals(): HasMany { return $this->hasMany(VendorWithdrawal::class); }
    public function commissions(): HasMany { return $this->hasMany(MarketplaceCommission::class); }
    public function walletTransactions(): HasMany { return $this->hasMany(VendorWalletTransaction::class); }
}
