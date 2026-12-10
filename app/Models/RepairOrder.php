<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
class RepairOrder extends Model {
    protected $fillable=['repair_number','workshop_id','customer_id','assigned_user_id','origin_certificate_id','title','description','problem_description','status','payment_status','assessment_fee','repair_cost','received_at','completed_at','due_date','customer_name','customer_phone','customer_address','service_location','scheduled_start','scheduled_end','images','customer_notes'];
    protected $casts=['assessment_fee'=>'decimal:2','repair_cost'=>'decimal:2','scheduled_start'=>'date','scheduled_end'=>'date','images'=>'array'];
    public function workshop(): BelongsTo { return $this->belongsTo(Workshop::class); }
    public function customer(): BelongsTo { return $this->belongsTo(User::class); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class,'assigned_user_id'); }
    public function certificate(): BelongsTo { return $this->belongsTo(OriginCertificate::class,'origin_certificate_id'); }
    public function qc(): HasOne { return $this->hasOne(QcInspection::class,'repair_order_id'); }
}
