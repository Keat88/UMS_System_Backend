<?php

namespace App\Models;

use App\Enums\Permission;
use App\Enums\UserRole;
use App\Support\RolePermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'google_id',
        'github_id',
        'avatar',
        'otp_code',         // Added for 2FA
        'otp_expires_at',   // Added for 2FA expiration
        'last_active_at',
        'two_factor_enabled',
        // Added for session timeout tracking
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
        'google2fa_secret'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',     // Cast as date object for easy comparisons
        'last_active_at' => 'datetime',
        'two_factor_enabled' => 'boolean',

    ];

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN->value;
    }

    public function hasRole(UserRole|string $role): bool
    {
        return $this->hasAnyRole([$role]);
    }

    public function hasAnyRole(array $roles): bool
    {
        $values = array_map(
            static fn (UserRole|string $role) => $role instanceof UserRole ? $role->value : $role,
            $roles
        );

        return in_array((string) $this->role, $values, true);
    }

    public function hasPermission(Permission|string $permission): bool
    {
        return RolePermissions::roleHas($this->role, $permission);
    }

    public function admin()
    {
        return $this->hasOne(Admins::class);
    }
    public function teacher()
    {
        return $this->hasOne(Teachers::class);
    }

    public function notices()
    {
        return $this->hasMany(Notice::class);
    }
    public function activityLog()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
