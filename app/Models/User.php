<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id', 'is_active'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, LogsActivity, Notifiable;

    /** The role whose people can be assigned orders and appear in sales reports. */
    public const SALES_ROLE = 'Sales Executive';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'app_authentication_secret' => 'encrypted',
            'app_authentication_recovery_codes' => 'encrypted:array',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** Only active staff with a role can open the admin panel. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && $this->role_id !== null;
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->role?->is_super;
    }

    public function hasPermission(string $section, string $ability): bool
    {
        return $this->is_active && (bool) $this->role?->allows($section, $ability);
    }

    // ---- Two-factor login (authenticator app) ----

    public function getAppAuthenticationSecret(): ?string
    {
        return $this->app_authentication_secret;
    }

    public function saveAppAuthenticationSecret(?string $secret): void
    {
        // Turning it off is only allowed for super admins; staff must keep it on.
        if ($secret === null && ! (Filament::auth()->user()?->isSuperAdmin() ?? false)) {
            return;
        }

        $this->app_authentication_secret = $secret;
        $this->save();
    }

    public function getAppAuthenticationHolderName(): string
    {
        return $this->email;
    }

    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        return $this->app_authentication_recovery_codes;
    }

    public function saveAppAuthenticationRecoveryCodes(?array $codes): void
    {
        // Same rule: recovery codes can only be cleared by a super admin.
        if ($codes === null && ! (Filament::auth()->user()?->isSuperAdmin() ?? false)) {
            return;
        }

        $this->app_authentication_recovery_codes = $codes;
        $this->save();
    }

    public function scopeSalesExecutives($query)
    {
        return $query->whereHas('role', fn ($q) => $q->where('name', self::SALES_ROLE));
    }

    /**
     * Options for "assign order to" dropdowns: active sales executives only.
     * $keepId keeps the currently assigned person visible, so old orders don't show a blank box.
     */
    public static function salesExecutiveOptions(?int $keepId = null): array
    {
        return static::query()
            ->where(function ($q) use ($keepId) {
                $q->salesExecutives()->where('is_active', true);

                if ($keepId) {
                    $q->orWhere('id', $keepId);
                }
            })
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }
}
