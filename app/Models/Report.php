<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Report extends Model {
    protected $fillable=['title','type','period_from','period_to','data','total_amount','record_count','generated_by'];
    protected $casts=['data'=>'array','period_from'=>'date','period_to'=>'date','total_amount'=>'decimal:2'];
    public function generatedBy(): BelongsTo { return $this->belongsTo(User::class,'generated_by'); }
}
