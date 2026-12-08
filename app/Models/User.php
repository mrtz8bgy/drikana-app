<?php
namespace App\Models;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $fillable = ['name','email','password','mobile','national_code','user_type','status','is_verified'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','password'=>'hashed','is_verified'=>'boolean'];
    }
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class)->withTimestamps(); }
    public function hasRole(string $slug): bool { return $this->roles->contains('slug',$slug); }
    public function hasAnyRole(array $slugs): bool { return $this->roles->whereIn('slug',$slugs)->isNotEmpty(); }
    public function hasPermission(string $slug): bool {
        if ($this->hasRole('super-admin')) return true;
        return $this->roles->flatMap->permissions->contains('slug',$slug);
    }
    public function permissionSlugs(): array {
        if ($this->hasRole('super-admin')) return ['*'];
        return $this->roles->flatMap->permissions->pluck('slug')->unique()->values()->all();
    }
    public function orders(): HasMany { return $this->hasMany(Order::class); }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_user')
            ->withPivot('role_in_org', 'joined_at')
            ->withTimestamps();
    }
}
