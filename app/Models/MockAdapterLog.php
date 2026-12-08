<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MockAdapterLog extends Model
{
    protected $fillable = [
        'adapter_name','endpoint','method','request_payload','response_payload','status','organization_id'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
