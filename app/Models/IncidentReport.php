<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class IncidentReport extends Model {
    public const PUBLIC_WARNING_STATUSES = ['initial_registered','pending_review','needs_documents','internal_approved','reported_to_authorities','in_progress'];
    public const FINDABLE_STATUSES = ['initial_registered','pending_review','needs_documents','internal_approved','reported_to_authorities','in_progress'];

    protected $fillable = [
        'report_number','origin_certificate_id','reporter_id','incident_type','status',
        'incident_date','incident_time','province','city','area','exact_address','geolocation',
        'incident_description','circumstances','last_seen_location','approximate_value',
        'reporter_name','reporter_phone','judicial_ref','police_station','police_report_number',
        'additional_notes','is_draft','is_duplicate_check_passed','reviewed_by','reviewed_at','review_reason'
    ];
    protected $casts = [
        'incident_date'=>'date','approximate_value'=>'decimal:2','is_draft'=>'boolean',
        'is_duplicate_check_passed'=>'boolean','reviewed_at'=>'datetime',
    ];
    public function originCertificate(): BelongsTo { return $this->belongsTo(OriginCertificate::class); }
    public function reporter(): BelongsTo { return $this->belongsTo(User::class,'reporter_id'); }
    public function attachments(): HasMany { return $this->hasMany(IncidentReportAttachment::class); }
    public function statusHistories(): HasMany { return $this->hasMany(IncidentReportStatusHistory::class); }
    public function reviews(): HasMany { return $this->hasMany(IncidentReportReview::class); }
    public function locations(): HasMany { return $this->hasMany(IncidentReportLocation::class); }
    public function accessLogs(): HasMany { return $this->hasMany(IncidentReportAccessLog::class); }
    public function notifications(): HasMany { return $this->hasMany(IncidentReportNotification::class); }
    public function reviewedBy(): BelongsTo { return $this->belongsTo(User::class,'reviewed_by'); }
    public function currentLocation(): HasOne { return $this->hasOne(IncidentReportLocation::class)->latestOfMany(); }
    public function canBeMarkedFound(): bool {
        return in_array($this->status,self::FINDABLE_STATUSES,true);
    }
    public function statusLabelFor(?string $status=null): string {
        return [
            'draft'=>'پیش‌نویس',
            'initial_registered'=>'ثبت اولیه',
            'pending_review'=>'در انتظار بررسی',
            'needs_documents'=>'نیازمند تکمیل مدارک',
            'internal_approved'=>'تأیید داخلی',
            'rejected'=>'رد شده',
            'reported_to_authorities'=>'ارجاع به مراجع',
            'in_progress'=>'در حال پیگیری',
            'found'=>'پیدا شده',
            'delivered_to_verified_owner'=>'تحویل به مالک احراز‌شده',
            'closed'=>'مختومه',
        ][$status ?? $this->status] ?? 'وضعیت نامشخص';
    }
    public function statusLabel(): string {
        return $this->statusLabelFor();
    }
    public function incidentTypeLabel(): string {
        return $this->incident_type === 'stolen' ? 'سرقت' : 'مفقودی';
    }
    public static function generateReportNumber(): string {
        return 'LST-'.now()->format('Y').'-'.str_pad(self::count()+1,6,'0',STR_PAD_LEFT);
    }
    public static function hasActiveReportForOrigin(int $originCertificateId): bool {
        return self::where('origin_certificate_id',$originCertificateId)
            ->whereIn('status',['pending_review','internal_approved','reported_to_authorities','in_progress'])
            ->exists();
    }
    public function isTransferBlocked(): bool {
        return $this->where('origin_certificate_id',$this->origin_certificate_id)
            ->whereIn('status',['pending_review','internal_approved','reported_to_authorities','in_progress'])
            ->exists();
    }
    public function logAccess(User $user, string $action, ?string $details=null): void {
        IncidentReportAccessLog::create([
            'incident_report_id'=>$this->id,'user_id'=>$user->id,'action'=>$action,
            'ip_address'=>request()->ip(),'user_agent'=>request()->userAgent(),'details'=>$details
        ]);
    }
    public function changeStatus(string $newStatus, User $user, ?string $reason=null): void {
        $oldStatus = $this->status;
        $this->update(['status'=>$newStatus]);
        IncidentReportStatusHistory::create([
            'incident_report_id'=>$this->id,'from_status'=>$oldStatus,'to_status'=>$newStatus,
            'changed_by'=>$user->id,'reason'=>$reason,'ip_address'=>request()->ip(),
            'user_agent'=>request()->userAgent()
        ]);
        Log::channel('stack')->info("Incident report {$this->report_number} status changed: {$oldStatus} -> {$newStatus}",[
            'report_id'=>$this->id,'user_id'=>$user->id,'reason'=>$reason
        ]);
    }
}
