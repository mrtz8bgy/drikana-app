<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ProductionOrder extends Model {
    protected $fillable=['order_number','workshop_id','customer_id','assigned_user_id','product_variant_id','title','description','karat','weight','quantity','status','payment_status','estimated_cost','final_cost','started_at','completed_at','due_date','customer_name','customer_phone','customer_address','service_location','scheduled_start','scheduled_end','images','customer_notes'];
    protected $casts=['karat'=>'decimal:2','weight'=>'decimal:3','estimated_cost'=>'decimal:2','final_cost'=>'decimal:2','quantity'=>'integer','scheduled_start'=>'date','scheduled_end'=>'date','images'=>'array'];
    public function workshop(): BelongsTo { return $this->belongsTo(Workshop::class); }
    public function customer(): BelongsTo { return $this->belongsTo(User::class); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class,'assigned_user_id'); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class); }
    public function qc(): HasOne { return $this->hasOne(QcInspection::class,'production_order_id'); }
}
