<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportLocation extends Model {
    protected $fillable = ['incident_report_id','province','city','area','address','geolocation','location_type'];
    protected $casts = ['recorded_at'=>'datetime','created_at'=>'datetime'];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
}
