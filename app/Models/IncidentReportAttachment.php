<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class IncidentReportAttachment extends Model {
    protected $fillable = [
        'incident_report_id','original_filename','stored_filename','mime_type','file_path',
        'file_size','sha256_hash','uploaded_by','attachment_type','verification_status',
        'verified_by','verified_at','is_permanent_deletion_blocked'
    ];
    protected $casts = [
        'file_size'=>'integer','is_permanent_deletion_blocked'=>'boolean',
        'uploaded_at'=>'datetime','verified_at'=>'datetime',
    ];
    public function report(): BelongsTo { return $this->belongsTo(IncidentReport::class,'incident_report_id'); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class,'uploaded_by'); }
    public function verifier(): BelongsTo { return $this->belongsTo(User::class,'verified_by'); }
}
