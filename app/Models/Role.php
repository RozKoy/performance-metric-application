<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasUuids;

    /**
     * The slug of the role that bypasses every permission check.
     */
    public const SUPER_ADMIN = 'super-admin';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'roles';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_protected',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_protected' => 'boolean',
    ];

    /**
     * Get the permissions granted to the role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Get the users assigned to the role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Determine if this is the protected super admin role.
     */
    public function isSuperAdmin(): bool
    {
        return $this->slug === self::SUPER_ADMIN;
    }

    /**
     * Get the primary key of the super admin role.
     */
    public static function superAdminId(): ?string
    {
        return static::query()->where('slug', self::SUPER_ADMIN)->value('id');
    }

    /**
     * Determine if the role grants the given permission.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->isSuperAdmin() || $this->permissions->contains('slug', $permission);
    }
}
