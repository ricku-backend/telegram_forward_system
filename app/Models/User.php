<?php

namespace App\Models;

use App\Traits\HasSubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasSubscription;

    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'role',
        'avatar',
        'revoked_permissions',
        'font_preference',
        'agreed_to_terms_at',
        'registered_via',
        'last_login_via',
        'profile_completed_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'agreed_to_terms_at' => 'datetime',
            'profile_completed_at' => 'datetime',
            'password' => 'hashed',
            'revoked_permissions' => 'array',
        ];
    }

    // ──────────────────────────────────────
    // Avatar
    // ──────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://'))) {
            return $this->avatar;
        }

        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }
        return '';
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, 1));
    }

    // ──────────────────────────────────────
    // Font
    // ──────────────────────────────────────

    public function getEffectiveFontAttribute(): array
    {
        return SiteSetting::effectiveFont($this->font_preference);
    }

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function telegramGroups()
    {
        return $this->belongsToMany(TelegramGroup::class, 'user_telegram_groups')
                    ->withTimestamps();
    }

    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function primarySocialAccount()
    {
        return $this->hasOne(SocialAccount::class)->latestOfMany();
    }

    // ──────────────────────────────────────
    // Role Helpers
    // ──────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isCompanyAdmin(): bool
    {
        return $this->role === 'company_admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // ──────────────────────────────────────
    // Two-Factor Authentication
    // ──────────────────────────────────────

    public function hasTwoFactorEnabled(): bool
    {
        return !empty($this->two_factor_secret) && !empty($this->two_factor_confirmed_at);
    }

    public function getRecoveryCodes(): array
    {
        if (empty($this->two_factor_recovery_codes)) {
            return [];
        }
        return json_decode(decrypt($this->two_factor_recovery_codes), true) ?? [];
    }

    public function setRecoveryCodes(array $codes): void
    {
        $this->two_factor_recovery_codes = encrypt(json_encode($codes));
        $this->save();
    }

    public function replaceRecoveryCode(string $code): void
    {
        $codes = $this->getRecoveryCodes();
        $codes = array_values(array_filter($codes, fn($c) => $c !== $code));
        $this->setRecoveryCodes($codes);
    }

    // ──────────────────────────────────────
    // Permission Override — Check revoked
    // ──────────────────────────────────────

    public function getRevokedPermissions(): array
    {
        return $this->revoked_permissions ?? [];
    }

    public function isPermissionRevoked(string $permission): bool
    {
        return in_array($permission, $this->getRevokedPermissions());
    }

        public function hasPermissionTo($permission, $guardName = null): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $permissionName = is_string($permission) ? $permission : $permission->name;

        if ($this->isPermissionRevoked($permissionName)) {
            return false;
        }

        // Call the HasRoles trait's method via Spatie's approach
        try {
            return $this->getPermissionsViaRoles()->contains('name', $permissionName)
                || $this->getDirectPermissions()->contains('name', $permissionName);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getEffectivePermissions(): array
    {
        if ($this->isSuperAdmin()) {
            return \Spatie\Permission\Models\Permission::all()->pluck('name')->toArray();
        }

        $rolePerms = $this->getPermissionsViaRoles()->pluck('name')->toArray();
        $directPerms = $this->getDirectPermissions()->pluck('name')->toArray();
        $revoked = $this->getRevokedPermissions();

        $all = array_unique(array_merge($rolePerms, $directPerms));
        return array_values(array_diff($all, $revoked));
    }

    // ──────────────────────────────────────
    // Data Scoping Helpers
    // ──────────────────────────────────────

    public function accessibleGroupIds(): array
    {
        if ($this->isSuperAdmin()) {
            return TelegramGroup::pluck('id')->toArray();
        }

        if ($this->isCompanyAdmin()) {
            return TelegramGroup::whereHas('telegramBot', function ($q) {
                $q->where('company_id', $this->company_id);
            })->pluck('id')->toArray();
        }

        return $this->telegramGroups()->pluck('telegram_groups.id')->toArray();
    }

    public function accessibleGroupChatIds(): array
    {
        if ($this->isSuperAdmin()) {
            return TelegramGroup::pluck('group_chat_id')->toArray();
        }

        if ($this->isCompanyAdmin()) {
            return TelegramGroup::whereHas('telegramBot', function ($q) {
                $q->where('company_id', $this->company_id);
            })->pluck('group_chat_id')->toArray();
        }

        return $this->telegramGroups()->pluck('group_chat_id')->toArray();
    }

    public function accessibleBotIds(): array
    {
        if ($this->isSuperAdmin()) {
            return TelegramBot::pluck('id')->toArray();
        }

        if ($this->isCompanyAdmin()) {
            return TelegramBot::where('company_id', $this->company_id)->pluck('id')->toArray();
        }

        $groupIds = $this->accessibleGroupIds();
        return TelegramGroup::whereIn('id', $groupIds)
            ->pluck('telegram_bot_id')
            ->unique()
            ->toArray();
    }
}