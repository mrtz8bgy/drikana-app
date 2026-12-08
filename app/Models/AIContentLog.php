<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIContentLog extends Model
{
    protected $table = 'ai_content_logs';

    protected $fillable = [
        'user_id','article_id','provider','prompt_type','prompt','response',
        'is_ai_generated','status','error_message'
    ];

    protected $casts = [
        'is_ai_generated' => 'boolean',
        'status' => 'string',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class,'user_id'); }
    public function article(): BelongsTo { return $this->belongsTo(Article::class,'article_id'); }
}
