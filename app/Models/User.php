<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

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
            'password'              => 'hashed',
            'locked_at'             => 'datetime',
            'email_verified_at'     => 'datetime',
            'failed_login_attempts' => 'integer',
        ];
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
}
