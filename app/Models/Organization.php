<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name','type','national_id','registration_no','address','manager_name','status'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organization_user')
            ->withPivot('role_in_org', 'joined_at')
            ->withTimestamps();
    }

    public function sectionAccess(): HasMany
    {
        return $this->hasMany(OrganizationSectionAccess::class, 'organization_id');
    }

    public function mockAdapterLogs(): HasMany
    {
        return $this->hasMany(MockAdapterLog::class, 'organization_id');
    }

    /**
     * Check if this organization has access to a section.
     */
    public function hasSectionAccess(string $section, string $permission = 'view'): bool
    {
        $access = $this->sectionAccess()->where('section', $section)->where('status', 'active')->first();
        if (!$access) {
            return false;
        }
        return match ($permission) {
            'view' => $access->can_view,
            'edit' => $access->can_edit,
            'export' => $access->can_export,
            default => false,
        };
    }
}
