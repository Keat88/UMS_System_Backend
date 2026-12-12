<?php

namespace App\Support;

use App\Enums\Permission;
use App\Enums\UserRole;

/**
 * Central role-to-permission matrix.
 *
 * Roles must match the `users.role` database enum. Admin receives every
 * permission; legacy roles deliberately receive none.
 */
final class RolePermissions
{
    public static function map(): array
    {
        return [
            UserRole::ADMIN->value => Permission::values(),

            UserRole::TEACHER->value => [
                Permission::STUDENTS_VIEW->value,
                Permission::STUDENTS_CREATE->value,
                Permission::ATTENDANCE_VIEW->value,
                Permission::ATTENDANCE_MANAGE->value,
                Permission::EXAMS_VIEW->value,
                Permission::EXAMS_MANAGE->value,
                Permission::RESULTS_VIEW->value,
                Permission::RESULTS_MANAGE->value,
                Permission::NOTICES_VIEW->value,
                Permission::TIMETABLE_VIEW->value,
                Permission::DASHBOARD_TEACHER->value,
            ],

            UserRole::DEPARTMENT_HEAD->value => [
                Permission::STUDENTS_VIEW->value,
                Permission::TEACHERS_VIEW->value,
                Permission::ACADEMICS_VIEW->value,
                Permission::ATTENDANCE_VIEW->value,
                Permission::EXAMS_VIEW->value,
                Permission::RESULTS_VIEW->value,
                Permission::REPORTS_VIEW->value,
                Permission::NOTICES_VIEW->value,
                Permission::TIMETABLE_VIEW->value,
            ],

            UserRole::DEAN->value => [
                Permission::STUDENTS_VIEW->value,
                Permission::TEACHERS_VIEW->value,
                Permission::ACADEMICS_VIEW->value,
                Permission::ACADEMICS_MANAGE->value,
                Permission::ATTENDANCE_VIEW->value,
                Permission::EXAMS_VIEW->value,
                Permission::RESULTS_VIEW->value,
                Permission::REPORTS_VIEW->value,
                Permission::NOTICES_VIEW->value,
                Permission::TIMETABLE_VIEW->value,
            ],

            UserRole::CASHIER->value => [
                Permission::STUDENTS_VIEW->value,
                Permission::FINANCE_VIEW->value,
                Permission::FINANCE_MANAGE->value,
                Permission::REPORTS_VIEW->value,
            ],

            UserRole::USER->value => [],

            UserRole::LIBRARIAN->value => [],
            UserRole::HOSTEL_MANAGER->value => [],
        ];
    }

    public static function forRole(string|UserRole|null $role): array
    {
        $value = $role instanceof UserRole ? $role->value : (string) $role;

        return self::map()[$value] ?? [];
    }

    public static function roleHas(string|UserRole|null $role, string|Permission $permission): bool
    {
        $permissionValue = $permission instanceof Permission ? $permission->value : $permission;

        return in_array($permissionValue, self::forRole($role), true);
    }
}
