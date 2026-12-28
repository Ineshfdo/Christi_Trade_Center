<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    public const ROLE_USER = 'user';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_SUPERADMIN = 'superadmin';

    public const SUPERADMIN_EMAIL = 'superadmin@christitradecenter.lk';

    public const PROTECTED_PRIMARY_ADMIN_EMAIL = 'ineshfernando123@gmail.com';

    public const PROTECTED_PRIMARY_ADMIN_EMAILS = [
        'ineshfernando123@gmail.com',
        'denish@gmail.com',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
            'can_access_pos' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSuperAdminAccount(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN
            && strtolower(trim((string) $this->email)) === strtolower(self::SUPERADMIN_EMAIL);
    }

    public function isPrimaryPosAdmin(): bool
    {
        return $this->isAdmin()
            && strtolower(trim((string) $this->email)) === strtolower(self::PROTECTED_PRIMARY_ADMIN_EMAIL);
    }

    public function canAccessPos(): bool
    {
        if ($this->isSuperAdminAccount() || $this->isPrimaryPosAdmin()) {
            return true;
        }

        return $this->isAdmin() && (bool) $this->can_access_pos;
    }

    public function isSuperAdmin(): bool
    {
        return $this->canAccessPos();
    }

    public function isUser(): bool
    {
        return ($this->role ?? self::ROLE_USER) === self::ROLE_USER;
    }

    public function isProtectedPrimaryAdmin(): bool
    {
        return in_array(strtolower(trim((string) $this->email)), self::PROTECTED_PRIMARY_ADMIN_EMAILS, true);
    }
}
