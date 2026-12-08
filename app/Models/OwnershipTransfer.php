<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OwnershipTransfer extends Model {
    protected $fillable=['origin_certificate_id','from_user_id','to_user_id','from_store_id','to_store_id','transfer_type','price','document_ref','notes','transferred_at'];
    public function certificate(): BelongsTo { return $this->belongsTo(OriginCertificate::class,'origin_certificate_id'); }
    public function fromUser(): BelongsTo { return $this->belongsTo(User::class,'from_user_id'); }
    public function toUser(): BelongsTo { return $this->belongsTo(User::class,'to_user_id'); }
    public function fromStore(): BelongsTo { return $this->belongsTo(VendorStore::class,'from_store_id'); }
    public function toStore(): BelongsTo { return $this->belongsTo(VendorStore::class,'to_store_id'); }
}
