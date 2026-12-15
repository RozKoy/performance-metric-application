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

    public const UNIT_LEVELS_VIEW = 'unit_levels.view';

    public const UNIT_LEVELS_CREATE = 'unit_levels.create';

    public const UNIT_LEVELS_UPDATE = 'unit_levels.update';

    public const UNIT_LEVELS_DELETE = 'unit_levels.delete';

    public const UNITS_VIEW = 'units.view';

    public const UNITS_CREATE = 'units.create';

    public const UNITS_UPDATE = 'units.update';

    public const UNITS_DELETE = 'units.delete';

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
            'unit_levels' => [
                self::UNIT_LEVELS_VIEW,
                self::UNIT_LEVELS_CREATE,
                self::UNIT_LEVELS_UPDATE,
                self::UNIT_LEVELS_DELETE,
            ],
            'units' => [
                self::UNITS_VIEW,
                self::UNITS_CREATE,
                self::UNITS_UPDATE,
                self::UNITS_DELETE,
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
