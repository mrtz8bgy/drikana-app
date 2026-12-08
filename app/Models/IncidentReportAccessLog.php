<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportAccessLog extends Model {
    protected $fillable = ['incident_report_id','user_id','action','ip_address','user_agent','details'];
    protected $casts = ['created_at'=>'datetime'];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
