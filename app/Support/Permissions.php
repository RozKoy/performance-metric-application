<?php

namespace App\Support;

final class Permissions
{
    public const ROLES_VIEW = 'roles.view';

    public const ROLES_CREATE = 'roles.create';

    public const ROLES_UPDATE = 'roles.update';

    public const ROLES_DELETE = 'roles.delete';

    public const USERS_VIEW = 'users.view';

    public const USERS_CREATE = 'users.create';

    public const USERS_UPDATE = 'users.update';

    public const USERS_DELETE = 'users.delete';

    public const USERS_UNLOCK = 'users.unlock';

    /**
     * Get every permission grouped by the feature it belongs to.
     *
     * @return array<string, list<string>>
     */
    public static function grouped(): array
    {
        return [
            'roles' => [
                self::ROLES_VIEW,
                self::ROLES_CREATE,
                self::ROLES_UPDATE,
                self::ROLES_DELETE,
            ],
            'users' => [
                self::USERS_VIEW,
                self::USERS_CREATE,
                self::USERS_UPDATE,
                self::USERS_DELETE,
                self::USERS_UNLOCK,
            ],
        ];
    }

    /**
     * Get every permission in a single flat list.
     *
     * @return list<string>
     */
    public static function all(): array
    {
        return array_merge(...array_values(self::grouped()));
    }

    /**
     * Get the feature group a permission belongs to.
     */
    public static function groupOf(string $permission): string
    {
        return explode('.', $permission, 2)[0];
    }
}
