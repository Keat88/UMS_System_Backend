<?php

namespace App\Enums;

/**
 * Values must match the `users.role` database enum.
 *
 * @see database/migrations/2014_10_12_000000_create_users_table.php
 */
enum UserRole: string
{
    case ADMIN = 'admin';
    case TEACHER = 'teacher';
    case USER = 'user';
    case DEPARTMENT_HEAD = 'department_head';
    case DEAN = 'dean';
    case CASHIER = 'cashier';

    // Legacy roles still allowed by the database enum; they have no permissions.
    case LIBRARIAN = 'librarian';
    case HOSTEL_MANAGER = 'hostel_manager';

    public static function values(): array
    {
        return array_map(static fn (self $role) => $role->value, self::cases());
    }

    /**
     * Roles that can be assigned to a user through the admin API.
     */
    public static function assignable(): array
    {
        return array_values(array_filter(
            self::values(),
            static fn (string $role) => ! self::isLegacy($role)
        ));
    }

    public static function isLegacy(string $role): bool
    {
        return in_array($role, [self::LIBRARIAN->value, self::HOSTEL_MANAGER->value], true);
    }
}
