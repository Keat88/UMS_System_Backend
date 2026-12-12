# Database Cleanup & Module Removal Plan

> **STATUS: PLAN ONLY — NOT EXECUTED.**
> No tables or columns were dropped in this change set. This document is a proposal
> for future approval and execution. Migrations are not created or run yet.

## 1. Purpose

The application code for the following modules has been removed from active use:

- E-learning course store (courses, categories, modules, lessons, orders, enrollments, reviews)
- Hostel management (hostels, rooms, assignments, hostel payments)
- Library management (books, categories, borrowing/issues)
- Vehicle / transportation
- Contact inquiries
- Separate parent management (guardian data is retained)

This plan describes how to safely remove the now-unused database tables **after**
approval, backup, and verification. It intentionally does **not** drop anything now.

## 2. Code changes already applied (for context)

- Removed controllers, models, resources, factories and seeders for the modules above.
- Removed their routes (`routes/api/v1/{public,auth,admin,shared}.php`).
- Removed dashboard references (`DashboardController`) and `User` relations to
  e-learning `orders` / `enrollments`.
- Removed the now-unused `parent__students` pivot relations from `Students` and
  `Parents`. Guardian data remains available via `parents` + `students.parent_id`.
- Route count reduced from **194** to **113**. Full `php -l` passes; no dangling
  class references remain.

## 3. Safety preconditions (do not skip)

1. Full database backup (schema + data), verified restorable.
2. Execute first in a staging copy of production data.
3. Put the API in maintenance mode / freeze writes.
4. Confirm no deployed code still references the tables (code removal must be live first).
5. Confirm the frontend no longer calls removed endpoints (they now return 404).
6. Have a rollback plan that does not rely on `migrate:rollback` for dropped tables.

## 4. Tables by module (exact names)

### E-learning
| Table | Migration | Notes |
|---|---|---|
| `course_reviews` | `2026_09_12_094921_create_course_reviews_table.php` | Child of `courses` |
| `lessons` | `2026_09_12_094648_create_lessons_table.php` | Child of `courses_modules` |
| `enrollments` | `2026_09_12_094819_create_inrollments_table.php` | **E-learning only**; NOT `student_enrollments` |
| `orders` | `2026_09_12_094731_create_orders_table.php` | E-learning orders only |
| `courses_modules` | `2026_09_12_094540_create_courses_modules_table.php` | Child of `courses` |
| `courses` | `2026_09_12_094437_create_courses_table.php` | E-learning store; NOT academic `subjects` |
| `course_categories` | `2026_09_12_094320_create_course_categories_table.php` | Parent of `courses` |
| `contacts` | `2026_09_12_095000_create_contacts_table.php` | Contact inquiries |

### Hostel
| Table | Migration | Notes |
|---|---|---|
| `hostel_payments` | `2026_08_26_220517_create_hostel_payments_table.php` | Financial — archive before drop |
| `hostel_assignments` | `2026_08_18_172403_create_student__hostels_table.php` | Table name is `hostel_assignments` |
| `hostel_rooms` | `2026_08_18_170338_create_hostel_rooms_table.php` | Parent of assignments |
| `hostels` | `2026_08_18_170335_create_hostels_table.php` | Parent of `hostel_rooms` |

### Library
| Table | Migration | Notes |
|---|---|---|
| `book_issues` | `2026_08_18_172730_create_book_issues_table.php` | Child of `books` / `students` |
| `books` | `2026_08_18_165811_create_books_table.php` | Child of `book_categories` |
| `book_categories` | `2026_08_18_165802_create_book_categories_table.php` | |

### Vehicle / Transportation
| Table | Migration | Notes |
|---|---|---|
| `student__transports` | `2026_08_18_172221_create_student__transports_table.php` | Table name has double underscore |
| `vehicles` | `2026_08_18_165639_create_vehicles_table.php` | |

### Separate parent management
| Table | Migration | Notes |
|---|---|---|
| `parent__students` | `2026_08_18_171258_create_parent__students_table.php` | Optional; pivot no longer referenced |

## 5. Recommended drop order (children → parents)

```
course_reviews
lessons
enrollments
orders
courses_modules
courses
course_categories
contacts

hostel_payments
hostel_assignments
hostel_rooms
hostels

book_issues
books
book_categories

student__transports
vehicles

parent__students   (optional, after guardian-data verification)
```

Rationale: remove child/FK tables before their parents to avoid constraint errors.
Review the actual `SHOW CREATE TABLE` output in staging before finalizing order.

## 6. Data that MUST be preserved (do not drop)

Core academic, user, and financial tables:

`users`, `students`, `parents`, `teachers`, `admins`, `academic_years`, `buildings`,
`faculties`, `departments`, `subjects`, `department_subjects`, `class_rooms`,
`notices`, `fees`, `time_tables`, `exams`, `resultes`, `attendances`, `payments`,
`scores`, `invoices`, `grades`, `student_enrollments`, `student_groups`,
`activity_logs`, `password_otps`, `system_settings`, plus Laravel framework tables.

Specific rules:

- `payments`: keep **all** rows. Historical `payments.category` values
  (`'course'`, `'dormitory'`, `'tuition'`) remain in the table and must not be
  deleted. Application validation for new payments now accepts `tuition` only.
  No FK from `payments` to `orders`/`enrollments` exists, so those drops are safe
  for payment history.
- Guardian info: keep `parents` and `students.parent_id`. The pivot `parent__students`
  is the only optional removal.
- Academic records: keep `resultes`, `scores`, `grades`, `exams`, `student_enrollments`.
- `subjects` is the academic catalog. It is **not** the e-learning `courses` table.

## 7. Pre-drop verification (read-only queries)

Run in staging and confirm before dropping:

```sql
-- 1) Row counts of tables slated for removal
SELECT 'courses' t, COUNT(*) c FROM courses
UNION ALL SELECT 'course_categories', COUNT(*) FROM course_categories
UNION ALL SELECT 'courses_modules', COUNT(*) FROM courses_modules
UNION ALL SELECT 'lessons', COUNT(*) FROM lessons
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments
UNION ALL SELECT 'course_reviews', COUNT(*) FROM course_reviews
UNION ALL SELECT 'contacts', COUNT(*) FROM contacts;

-- 2) Hostel/library/transport counts (archive if non-zero)
SELECT 'hostels' t, COUNT(*) c FROM hostels
UNION ALL SELECT 'hostel_rooms', COUNT(*) FROM hostel_rooms
UNION ALL SELECT 'hostel_assignments', COUNT(*) FROM hostel_assignments
UNION ALL SELECT 'hostel_payments', COUNT(*) FROM hostel_payments
UNION ALL SELECT 'books', COUNT(*) FROM books
UNION ALL SELECT 'book_categories', COUNT(*) FROM book_categories
UNION ALL SELECT 'book_issues', COUNT(*) FROM book_issues
UNION ALL SELECT 'vehicles', COUNT(*) FROM vehicles
UNION ALL SELECT 'student__transports', COUNT(*) FROM student__transports;

-- 3) Confirm no orphans / unexpected references to core tables
SELECT * FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE()
  AND REFERENCED_TABLE_NAME IN ('orders','enrollments','courses')
  AND TABLE_NAME NOT IN ('orders','enrollments','lessons','courses_modules','course_reviews');

-- 4) Guardian data retained
SELECT COUNT(*) FROM parents;
SELECT COUNT(*) FROM students WHERE parent_id IS NOT NULL;
SELECT COUNT(*) FROM parent__students;
```

If any table has rows that must be retained for legal/financial reasons
(especially `hostel_payments`), export/archive it first.

## 8. Future migration strategy (when approved)

- Do **not** edit or delete existing migration history.
- Add a new migration file, e.g. `2026_xx_xx_drop_unused_modules.php`.
- Use `Schema::dropIfExists('table')` in the order above, guarded by environment/README approval.
- Do not drop columns in this batch (the user explicitly prohibited column drops without review).
- Remember: the original `create_inrollments_table` migration's `down()` mistakenly drops
  `inrollments`, so never rely on rollback for that table; drop `enrollments` explicitly.
- Keep `payments.category` column and its historical values untouched.

Sketch (illustrative only — do not run yet):

```php
// database/migrations/2026_xx_xx_drop_unused_modules.php
public function up(): void
{
    Schema::dropIfExists('course_reviews');
    Schema::dropIfExists('lessons');
    Schema::dropIfExists('enrollments');
    Schema::dropIfExists('orders');
    Schema::dropIfExists('courses_modules');
    Schema::dropIfExists('courses');
    Schema::dropIfExists('course_categories');
    Schema::dropIfExists('contacts');

    Schema::dropIfExists('hostel_payments');
    Schema::dropIfExists('hostel_assignments');
    Schema::dropIfExists('hostel_rooms');
    Schema::dropIfExists('hostels');

    Schema::dropIfExists('book_issues');
    Schema::dropIfExists('books');
    Schema::dropIfExists('book_categories');

    Schema::dropIfExists('student__transports');
    Schema::dropIfExists('vehicles');

    // Optional, after guardian-data verification:
    // Schema::dropIfExists('parent__students');
}
```

## 9. Rollback strategy

- Preferred: restore the verified pre-cleanup backup.
- Re-creating dropped tables via `down()` is unreliable because data is gone.
- Keep the exported dumps of any archived module data until sign-off.

## 10. Approval checklist

- [ ] Backup completed and restore tested
- [ ] Run in staging with production-like data
- [ ] Confirmed no code references remain (already true in this change set)
- [ ] Confirmed frontend no longer calls removed endpoints
- [ ] Financial history (`payments`, `hostel_payments` archive) preserved
- [ ] Guardian data (`parents`, `students.parent_id`) preserved
- [ ] Academic records (`resultes`, `scores`, `grades`, `student_enrollments`) preserved
- [ ] Written sign-off received before executing the drop migration
