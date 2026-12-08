<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportReview extends Model {
    protected $fillable = ['incident_report_id','reviewer_id','review_type','result','comments'];
    protected $casts = ['created_at'=>'datetime'];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class,'reviewer_id'); }
}
