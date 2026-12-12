<?php

namespace App\Enums;

enum Permission: string
{
    case USERS_VIEW = 'users.view';
    case USERS_MANAGE = 'users.manage';

    case STUDENTS_VIEW = 'students.view';
    case STUDENTS_CREATE = 'students.create';
    case STUDENTS_MANAGE = 'students.manage';

    case TEACHERS_VIEW = 'teachers.view';
    case TEACHERS_MANAGE = 'teachers.manage';

    case ACADEMICS_VIEW = 'academics.view';
    case ACADEMICS_MANAGE = 'academics.manage';

    case ATTENDANCE_VIEW = 'attendance.view';
    case ATTENDANCE_MANAGE = 'attendance.manage';
    case ATTENDANCE_UNLOCK = 'attendance.unlock';

    case EXAMS_VIEW = 'exams.view';
    case EXAMS_MANAGE = 'exams.manage';

    case RESULTS_VIEW = 'results.view';
    case RESULTS_MANAGE = 'results.manage';

    case FINANCE_VIEW = 'finance.view';
    case FINANCE_MANAGE = 'finance.manage';

    case REPORTS_VIEW = 'reports.view';

    case NOTICES_VIEW = 'notices.view';
    case NOTICES_MANAGE = 'notices.manage';

    case TIMETABLE_VIEW = 'timetable.view';
    case TIMETABLE_MANAGE = 'timetable.manage';

    case SETTINGS_VIEW = 'settings.view';
    case SETTINGS_MANAGE = 'settings.manage';

    case DASHBOARD_ADMIN = 'dashboard.admin';
    case DASHBOARD_TEACHER = 'dashboard.teacher';

    public static function values(): array
    {
        return array_map(static fn (self $permission) => $permission->value, self::cases());
    }
}
