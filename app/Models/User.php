<?php

namespace App\Models;

use App\Notifications\AdminResetPasswordNotification;
use App\Support\RoleAccess;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'designation',
        'branch',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Determine if the user can access the Filament admin panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_active;
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class, 'user_id');
    }

    public function isSuperAdmin(): bool
    {
        return RoleAccess::isSuperAdmin($this);
    }

    public function isPrivileged(): bool
    {
        return RoleAccess::isPrivileged($this);
    }

    public function roleRank(): int
    {
        return RoleAccess::rank($this);
    }

    public function effectiveRoleRank(): int
    {
        return RoleAccess::userRoleRank($this);
    }

    public function canManageUser(self $target): bool
    {
        return RoleAccess::canManageUser($this, $target);
    }

    public function canManageCredentialsFor(self $target): bool
    {
        return RoleAccess::canManageCredentials($this, $target);
    }

    /**
     * Send password reset email synchronously from noreply@winwinsolutions.lk.
     */
    public function sendPasswordResetNotification($token): void
    {
        $panel = Filament::getPanel('admin');
        $url = $panel
            ? $panel->getResetPasswordUrl($token, $this)
            : url('/admin/password-reset/reset?token=' . urlencode((string) $token) . '&email=' . urlencode((string) $this->getEmailForPasswordReset()));

        $this->notifyNow(new AdminResetPasswordNotification((string) $token, $url));
    }
}
