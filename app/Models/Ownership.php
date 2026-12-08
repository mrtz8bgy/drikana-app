<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Ownership extends Model {
    protected $fillable=['origin_certificate_id','user_id','vendor_store_id','owned_by_type','owned_by_name','acquired_at','acquisition_method','invoice_ref'];
    public function certificate(): BelongsTo { return $this->belongsTo(OriginCertificate::class,'origin_certificate_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function store(): BelongsTo { return $this->belongsTo(VendorStore::class,'vendor_store_id'); }
}
