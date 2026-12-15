<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Password;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Notifications\AccountActivationNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasUuids;
    use Notifiable;

    /**
     * The number of consecutive failed login attempts allowed before the
     * account is locked.
     */
    public const MAX_FAILED_LOGIN_ATTEMPTS = 5;

    /**
     * The status value for an active account.
     */
    public const STATUS_ACTIVE = 'active';

    /**
     * The status value for an inactive account.
     */
    public const STATUS_INACTIVE = 'inactive';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password'              => 'hashed',
        'status'                => 'string',
        'locked_at'             => 'datetime',
        'email_verified_at'     => 'datetime',
        'failed_login_attempts' => 'integer',
    ];

    /**
     * Get the roles assigned to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Get the units assigned to the user.
     */
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'unit_user');
    }

    /**
     * Determine if the user has the given role.
     */
    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    /**
     * Determine if the user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->roles->contains(fn (Role $role) => $role->isSuperAdmin());
    }

    /**
     * Determine if the user is the only remaining super admin.
     */
    public function isLastSuperAdmin(): bool
    {
        return $this->isSuperAdmin() && static::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', Role::SUPER_ADMIN))
            ->count() <= 1;
    }

    /**
     * Determine if the user has the given permission through any of their roles.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->roles->contains(fn (Role $role) => $role->hasPermission($permission));
    }

    /**
     * Determine if the account is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Determine if the account is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    /**
     * Determine if the account is locked.
     */
    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }

    /**
     * Record a failed login attempt and lock the account when the threshold is
     * reached.
     */
    public function recordFailedLogin(): void
    {
        $this->increment('failed_login_attempts');
        $this->refresh();

        if ($this->failed_login_attempts >= self::MAX_FAILED_LOGIN_ATTEMPTS && !$this->isLocked()) {
            $this->forceFill(['locked_at' => now()])->save();
        }
    }

    /**
     * Clear the failed login counter and remove any lock from the account.
     */
    public function unlock(): void
    {
        $this->forceFill([
            'failed_login_attempts' => 0,
            'locked_at'             => null,
        ])->save();
    }

    /**
     * Send the password reset notification using the application's styled
     * notification instead of the framework default.
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Send an account activation notification with a fresh password token.
     */
    public function sendAccountActivationNotification(): void
    {
        $token = Password::createToken($this);

        $this->notify(new AccountActivationNotification($token));
    }
}
