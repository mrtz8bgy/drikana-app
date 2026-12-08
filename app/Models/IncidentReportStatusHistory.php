<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportStatusHistory extends Model {
    protected $fillable = ['incident_report_id','from_status','to_status','changed_by','reason','ip_address','user_agent'];
    protected $casts = ['created_at'=>'datetime'];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
    public function changer(): BelongsTo { return $this->belongsTo(User::class,'changed_by'); }
}
