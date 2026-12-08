<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class QcInspection extends Model {
    protected $fillable=['production_order_id','repair_order_id','inspector_id','inspection_type','result','notes','defects_found','certificate_issued'];
    protected $casts=['certificate_issued'=>'boolean'];
    public function productionOrder(): BelongsTo { return $this->belongsTo(ProductionOrder::class,'production_order_id'); }
    public function repairOrder(): BelongsTo { return $this->belongsTo(RepairOrder::class,'repair_order_id'); }
    public function inspector(): BelongsTo { return $this->belongsTo(User::class,'inspector_id'); }
}
