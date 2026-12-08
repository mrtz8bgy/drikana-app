<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportNotification extends Model {
    protected $fillable = ['incident_report_id','user_id','type','title','message','channel','is_read'];
    protected $casts = ['is_read'=>'boolean','created_at'=>'datetime'];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
