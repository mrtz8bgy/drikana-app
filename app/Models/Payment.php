<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Payment extends Model {
    protected $fillable=['order_id','gateway','amount','status','transaction_id','idempotency_key'];
    public $incrementing=false;
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
}
