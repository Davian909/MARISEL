<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int              $id
 * @property string           $name
 * @property string           $email
 * @property string           $role
 * @property string           $user_category
 * @property string|null      $institution
 * @property string           $status
 * @property Carbon|null      $email_verified_at
 * @property string           $password
 * @property string|null      $two_factor_secret
 * @property string|null      $two_factor_recovery_codes
 * @property Carbon|null      $two_factor_confirmed_at
 * @property string|null      $remember_token
 * @property Carbon|null      $created_at
 * @property Carbon|null      $updated_at
 * @property Carbon|null      $deleted_at
 */
// SECURITY NOTE: 'role' is intentionally excluded from the $fillable attribute
// list to prevent mass-assignment. Roles are assigned strictly through controlled
// authorization logic (the CreateNewUser action, UserController, and PromoteAdminCommand).
#[Fillable(['name', 'email', 'password', 'user_category', 'institution', 'status'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Three-level authorization roles.
     */
    public const ROLE_ADMIN_MASTER = 'admin_master';
    public const ROLE_ADMIN        = 'admin';
    public const ROLE_USER         = 'user';

    /**
     * Four approved user classifications (separate from authorization role).
     */
    public const CATEGORY_ADMINISTRATOR   = 'administrator';
    public const CATEGORY_NELAYAN         = 'nelayan';
    public const CATEGORY_USER            = 'user';
    public const CATEGORY_INSTANSI_TERKAIT = 'instansi_terkait';

    /**
     * Account status values.
     */
    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // -------------------------------------------------------------------------
    // Role Authorization Helpers
    // -------------------------------------------------------------------------

    /**
     * Return true when this account is the protected Super Administrator (AdminMaster).
     */
    public function isAdminMaster(): bool
    {
        return $this->role === self::ROLE_ADMIN_MASTER;
    }

    /**
     * Return true when this account is an operational Administrator.
     */
    public function isRegularAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Return true when this account has administrator privileges (AdminMaster OR Regular Admin).
     */
    public function isAdmin(): bool
    {
        return $this->isAdminMaster() || $this->isRegularAdmin();
    }

    /**
     * Return true when this account is a standard regular user.
     */
    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    // -------------------------------------------------------------------------
    // Account Status Helpers
    // -------------------------------------------------------------------------

    /**
     * Return true when the account status is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Return true when the account status is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    // -------------------------------------------------------------------------
    // Human-Readable Presentation Accessors
    // -------------------------------------------------------------------------

    /**
     * Get the human-readable Indonesian label for user_category.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->user_category) {
            self::CATEGORY_ADMINISTRATOR   => 'Administrator',
            self::CATEGORY_NELAYAN         => 'Nelayan',
            self::CATEGORY_INSTANSI_TERKAIT => 'Instansi Terkait',
            default                        => 'User',
        };
    }

    /**
     * Get the human-readable Indonesian label for status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE   => 'Aktif',
            self::STATUS_INACTIVE => 'Tidak Aktif',
            default               => ucfirst($this->status),
        };
    }

    /**
     * Get the human-readable role badge label.
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_MASTER => 'Admin Master',
            self::ROLE_ADMIN        => 'Administrator',
            default                 => 'User',
        };
    }

    /**
     * Derive two-letter initials from the user's name.
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
