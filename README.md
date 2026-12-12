# University Management System — Backend

Laravel 10 API backend for an academic management system. This file is the current
handoff document for the backend refactor, scope reduction, RBAC rollout, and auth
hardening work completed so far. It is also intended to be used as context for
future backend change prompts.

## 1. Project Overview

- **Framework:** Laravel 10.50.3
- **Language/runtime:** PHP 8.2.12
- **Authentication:** Laravel Sanctum (API tokens), Laravel Socialite (Google/GitHub)
- **2FA:** `pragmarx/google2fa` for authenticator-app secrets; email OTP for login verification
- **Media:** Cloudinary
- **Backend path:** `D:\Etec center\Backend\project\UniversityManagement\Backend`
- **Frontend path:** `D:\Etec center\Backend\project\UniversityManagement\Frontend`
- **Local PHP binary:** `C:\xampp\php\php.exe`

The backend is being shaped into a modular monolith with controllers grouped by
domain under `app/Http/Controllers/Api/V1/`.

## 2. Current Environment Status

- **MySQL is unavailable locally.** Connections to `127.0.0.1:3306` fail with
  `SQLSTATE[HY000] [2002]`. As a result:
  - No migrations have been run.
  - No live HTTP endpoint tests have been run.
  - No live database/schema inspection has been performed.
- All schema knowledge is migration-derived.
- No database migrations, schema changes, or destructive DB operations were made
  during the recent work.
- The frontend was not changed during the auth-hardening pass.
- Configuration/routes were not cached at the time of verification.

## 3. Repository State Summary

### 3.1 Controller reorganisation

Controllers were moved into domain folders under:

```text
app/Http/Controllers/Api/V1/
├── Academic/
├── Admin/
├── Attendance/
├── Auth/
├── Finance/
├── Reports/
├── Scheduling/
├── Settings/
├── Students/
└── Teachers/
```

### 3.2 Route organisation

Routes are split by audience rather than kept in one large file:

```text
routes/api.php
routes/api/v1/public.php
routes/api/v1/auth.php
routes/api/v1/admin.php
routes/api/v1/staff.php
routes/api/v1/shared.php
```

Current route count: **115**.

`routes/api.php` loads public routes outside `auth:sanctum`; the remaining route
files are loaded inside the `auth:sanctum` group.

### 3.3 Scope reduction completed

The following modules were removed from backend code:

- Hostel
- Vehicle/Transportation
- Library
- E-learning store/courses/lessons/enrollments
- Contact
- Separate Parent management module

Important retained data/domain rules:

- Guardian data remains via the `Parents` model and `students.parent_id`.
- Core `StudentEnrollment` remains for academic enrollment.
- E-learning `enrollments` table/model was removed from code.
- Existing `payments.category` values (`tuition`, `dormitory`, `course`) were left
  untouched in the database. New application validation accepts `tuition` only;
  historical values remain readable.
- Database cleanup was deliberately deferred. The approved future plan is in
  `docs/DB_CLEANUP_PLAN.md`. No cleanup migrations have been created or run.

### 3.4 Verification baseline after scope reduction

- PHP syntax check: all checked files passed.
- Route count reduced from 194 to 113 before auth hardening.
- No dangling references to removed classes were found.
- No removed URI families remained in the route table.

## 4. RBAC and Authorization

### 4.1 Canonical roles

The canonical roles match the `users.role` database enum:

- `admin`
- `teacher`
- `user`
- `department_head`
- `dean`
- `cashier`

Legacy roles `librarian` and `hostel_manager` remain in the enum for compatibility
but currently receive no permissions.

### 4.2 Permission system

- Permission values are defined in `app/Enums/Permission.php`.
- Role-to-permission mapping is centralised in `app/Support/RolePermissions.php`.
- `User` model helpers:
  - `isAdmin()`
  - `hasRole()`
  - `hasAnyRole()`
  - `hasPermission()`
- `CheckRole` middleware no longer gives admins an implicit bypass; role checks are
  explicit.
- `CheckPermission` middleware is registered as the `permission` middleware alias.
- `AuthServiceProvider` registers Gates for all permissions and policies for:
  - `User`
  - `Students`
  - `Teachers`
  - `Payment`
- Policies extend `BasePolicy`.

### 4.3 Role access summary

- `admin`: all permissions.
- `dean`: academic structure management plus academic/teacher/student views and reports.
- `department_head`: view-only academics, teachers, students, attendance, exams,
  results, reports, notices, and timetable.
- `cashier`: manage payments and view students/reports.
- `teacher`: existing teaching workspace writes plus student/attendance/exam/result
  access and notice/timetable views.
- `user`: no management permissions.
- `librarian`, `hostel_manager`: no permissions.

### 4.4 Route protection

- 13 shared teaching routes use `role:admin,teacher`.
- 82 permission-middleware attachments were applied during RBAC rollout.
- Admin routes use explicit `permission:` middleware.
- Staff routes use `permission:attendance.unlock`.
- No `CheckRole:admin` route remains.
- Route permission/role references validate against the enums.

## 5. Auth Hardening Completed

The following changes were implemented in the backend.

### 5.1 Missing 2FA login verification route

- Added public route:

```text
POST /api/verify-login-otp
```

- Uses `AuthController@verifyLoginOtp`.
- Protected by `throttle:otp-limiter`.
- Login flow remains:
  1. `POST /api/login` validates credentials.
  2. If `users.two_factor_enabled` is true, a 6-digit OTP is generated.
  3. OTP is bcrypt-hashed into `users.otp_code`.
  4. `users.otp_expires_at` is set to 10 minutes from now.
  5. OTP is emailed to the user.
  6. Login returns `status: "requires_2fa"` and the user's email.
  7. `POST /api/verify-login-otp` validates the OTP and issues a Sanctum token.

Current response shape for verification:

```json
{
  "status": "success",
  "message": "Login successful!",
  "token": "...",
  "user": {}
}
```

Verification hardening details:

- Email no longer uses `exists:users,email` validation, avoiding enumeration.
- OTP must be 6 digits.
- Null checks exist for `otp_code` and `otp_expires_at`.
- Expired OTPs are rejected.
- Users with 2FA disabled are rejected.
- OTP fields are cleared after a successful verification.
- OTP generation uses `random_int()` rather than `rand()`.

**Known frontend gap:** the frontend currently does not handle
`status: "requires_2fa"` or call `/api/verify-login-otp`. Backend support exists,
but frontend wiring is still required.

### 5.2 Admin 2FA status route

- Added authenticated admin route:

```text
PUT /api/admin/users/{id}/2fa
```

- Uses `permission:users.manage`.
- Controller also calls `$this->authorize('update', $user)`.
- Request body:

```json
{
  "two_factor_enabled": true
}
```

Behavior:

- Enables or disables 2FA for the target user.
- When disabling, clears:
  - `users.otp_code`
  - `users.otp_expires_at`
  - `users.google2fa_secret`

### 5.3 Password-reset OTP hardening

File: `app/Http/Controllers/Api/V1/Auth/OtpPasswordResetController.php`

Changes:

- `POST /api/forgot-password-senotp`
  - No longer validates `exists:users,email`, preventing user enumeration.
  - Always returns a generic response:
    `If an account with that email exists, an OTP has been sent.`
  - Only creates/sends an OTP when the user exists.
  - OTP is generated with `random_int()`.
  - OTP is stored as a bcrypt hash via `Hash::make()`.
  - OTP TTL is 10 minutes.
- `POST /api/forgot-password-verify`
  - Accepts email and a 6-digit OTP.
  - Looks up the stored OTP by email.
  - Validates expiry and compares using `Hash::check()`.
  - Generic failure message: `Invalid or expired OTP.`
- `POST /api/reset-password-reset`
  - Accepts email, 6-digit OTP, password, and password confirmation.
  - Re-validates the hashed OTP.
  - Updates the password with `Hash::make()`.
  - Clears `users.otp_code` and `users.otp_expires_at`.
  - Revokes all Sanctum tokens for the user.
  - Deletes all password OTP records for that email.
  - Generic failure message remains `Invalid or expired OTP.`

Because OTPs are now hashed, any pre-existing plaintext `password_otps` rows will
no longer verify. Affected users must request a new OTP.

### 5.4 Rate limiting

File: `app/Providers/AppServiceProvider.php`

Named limiters now include:

- `login-limiter`
  - 5 requests per minute per IP.
  - Applied to `POST /api/login`.
- `otp-limiter`
  - 5 requests per minute per IP + email.
  - 20 requests per minute per IP.
  - Applied to:
    - `POST /api/verify-login-otp`
    - `POST /api/forgot-password-verify`
    - `POST /api/reset-password-reset`
- `password-reset-limiter`
  - 3 requests per minute per IP + email.
  - 10 requests per minute per IP.
  - Applied to `POST /api/forgot-password-senotp`.
- `registration-limiter`
  - 5 requests per minute per IP.
  - Applied to `POST /api/register`.

All custom limiter responses return HTTP 429 with a `status: "error"` payload.

### 5.5 Public settings exposure

File: `app/Http/Controllers/Api/V1/Settings/SettingController.php`

- `GET /api/settings` remains public because the frontend header/login pages use it
  without a token.
- Public response is restricted to:

```text
schoolName
academicYear
```

- If the request includes a valid Sanctum token and the user has
  `settings.view`, the endpoint returns all system settings. This preserves the
  admin settings page, which calls the same endpoint with an authenticated token.
- `getInderUser()` also uses the same public allowlist constant.

Relevant frontend expectations:

- `Frontend/src/context/AuthContext.jsx` expects `data.settings.schoolName`.
- Public navbar/login pages use `schoolName` and `academicYear`.
- Admin `SystemSettings.jsx` expects the full settings object, including:
  - `emailAlerts`
  - `smsGateway`
  - `twoFactorAuth`
  - `sessionTimeout`
  - `gradingScale`
  - `libraryMaxBooks` (legacy key still present in frontend)

### 5.6 Social authentication hardening

File: `app/Http/Controllers/Api/V1/Auth/SocialController.php`

- Removed hardcoded callback URLs.
- Callback URL now resolves from:
  - `config('services.{provider}.redirect')`
  - fallback to `url('/api/auth/{provider}/callback')`
- Removed hardcoded frontend redirect URL.
- Frontend URL now resolves from:

```php
config('services.frontend.url', 'http://localhost:5173')
```

- `config/services.php` now reads:
  - `GOOGLE_REDIRECT_URL` with fallback to `GOOGLE_REDIRECT_URI`
  - `GITHUB_REDIRECT_URL` with fallback to `GITHUB_REDIRECT_URI`
  - `FRONTEND_URL` for the frontend base URL
- Exception responses no longer leak message, file, or line details.
  Errors are reported with `report($e)` and return a generic 500 message.
- A missing provider email returns a generic 422 response.
- Social login no longer issues a token for users with `two_factor_enabled`.
  Such users are redirected to the frontend login page with
  `?error=two_factor_required`.

**Known limitation:** social login does not yet provide a full 2FA challenge flow.
Users with 2FA enabled must sign in with email/password and complete OTP verification.

### 5.7 Additional auth cleanup

- `disable2fa()` now clears:
  - `google2fa_secret`
  - `otp_code`
  - `otp_expires_at`
- Password reset clears pending login OTP fields before saving the new password.

## 6. Auth-Related Route Surface

Public routes:

```text
POST /api/register
POST /api/login
POST /api/verify-login-otp
POST /api/forgot-password-senotp
POST /api/forgot-password-verify
POST /api/reset-password-reset
GET  /api/auth/google/redirect
GET  /api/auth/google/callback
GET  /api/auth/github/redirect
GET  /api/auth/github/callback
GET  /api/settings
```

Authenticated routes include:

```text
GET  /api/user
GET  /api/logout
PUT  /api/teacher/profile
PUT  /api/teacher/password
POST /api/teacher/2fa/enable
POST /api/teacher/2fa/disable
PUT  /api/admin/users/{id}/2fa
POST /api/settings
```

## 7. Verification Performed

### 7.1 Syntax

```text
php -l over app, routes, config, database, tests
result: 210 files checked, 0 failures
```

### 7.2 Routes

```text
php artisan route:list
result: 115 routes
```

Auth-hardening additions account for 2 new routes over the previous 113:

- `POST api/verify-login-otp`
- `PUT api/admin/users/{id}/2fa`

### 7.3 Middleware and permission references

- All `permission:` middleware names resolve to declared `Permission` enum values.
- All `role:` middleware names resolve to declared `UserRole` enum values.
- 25 unique permission references and 1 unique role reference were validated.

### 7.4 Gate and policy checks

Booted Gate checks confirmed:

- `admin` allows `users.manage` and `settings.view`.
- `teacher`, `dean`, `department_head`, `cashier`, and `user` do not allow
  `users.manage` or `settings.view`.

### 7.5 Rate limiters

Named limiter resolution confirmed:

- `otp-limiter` returns 2 limit rules.
- `password-reset-limiter` returns 2 limit rules.
- `registration-limiter` returns 1 limit rule.

### 7.6 Not verified

Live endpoint behavior and database-backed behavior were not tested because MySQL is
unavailable. This includes:

- OTP creation and verification against real tables.
- Settings allowlist behavior with a real authenticated request.
- Password reset token revocation.
- Social login callbacks.

## 8. Known Remaining Issues and Backend Backlog

These are prompt-ready follow-up items. They are not implemented unless explicitly
stated above.

### 8.1 Frontend 2FA login flow is missing

Backend supports:

- Login returning `status: "requires_2fa"`.
- `POST /api/verify-login-otp`.

Frontend still needs:

- A 2FA OTP entry screen after login.
- A call to `/api/verify-login-otp`.
- Token storage after successful verification.

### 8.2 Teacher/admin 2FA enable flow is inconsistent

- Frontend `TeacherSettings.jsx` sends only `{ code }`.
- Backend `SettingController@enable2fa` requires `{ code, secret }`.
- The frontend uses a hardcoded mock secret in its setup panel.
- A proper setup flow needs either:
  - a backend endpoint that generates and returns a secret/otpauth URL, or
  - frontend changes to submit the actual secret.

Do not silently weaken backend validation without a replacement setup flow.

### 8.3 Response envelope inconsistency

The API mixes:

- `status: true/false` from the base controller helpers.
- `status: "success"` / `"error"` / `"requires_2fa"` from auth and other controllers.

A future pass should standardise response shapes, but this will affect frontend
consumers and should be done deliberately.

### 8.4 Attendance value inconsistency

Some attendance code uses `'P'` / `'A'`, while other code uses
`'present'` / `'absent'`. This should be standardised before reporting or analytics
changes.

### 8.5 `class_rooms` responsibilities are overloaded

`class_rooms` currently acts as both class and section concept. This creates
ambiguity in scheduling, enrollment, and reporting. Any structural change requires
a migration plan and frontend coordination.

### 8.6 Grade/section drift

There is drift between `grade` and `section` usage. This should be resolved together
with the class/section model rather than patched independently.

### 8.7 Profile email changes are not re-verified

`SettingController@updateProfile` allows changing the account email without a
verification step. Since email is used for password reset and login OTP, this is a
future auth-hardening item.

### 8.8 2FA disable/reconfigure has no re-authentication

`POST /api/teacher/2fa/disable` disables 2FA without requiring the current password
or a fresh OTP. A future hardening pass should require re-authentication.

### 8.9 Login 2FA uses email OTP even when a Google2FA secret exists

The login flow always emails an OTP when `two_factor_enabled` is true. It does not
prompt for an authenticator-app code even when `google2fa_secret` is present.
This should be made consistent with the chosen 2FA product behavior.

### 8.10 Social login auto-links by email

Social callback finds an existing user by email and links the provider ID. This is
common but should be reviewed against the provider's email-verification guarantees.
The current code blocks token issuance for 2FA-enabled users, but does not add a
separate account-linking confirmation flow.

### 8.11 Database cleanup is still pending

See `docs/DB_CLEANUP_PLAN.md` for the approved future cleanup plan. Do not create or
run cleanup migrations until the database is reachable and the checklist in that
document is satisfied.

## 9. Important Files

### Auth

- `app/Http/Controllers/Api/V1/Auth/AuthController.php`
- `app/Http/Controllers/Api/V1/Auth/OtpPasswordResetController.php`
- `app/Http/Controllers/Api/V1/Auth/SocialController.php`
- `app/Providers/AppServiceProvider.php`
- `routes/api/v1/public.php`
- `routes/api/v1/admin.php`
- `routes/api/v1/auth.php`

### RBAC

- `app/Enums/Permission.php`
- `app/Enums/UserRole.php`
- `app/Support/RolePermissions.php`
- `app/Http/Middleware/CheckRole.php`
- `app/Http/Middleware/CheckPermission.php`
- `app/Providers/AuthServiceProvider.php`
- `app/Policies/BasePolicy.php`
- `app/Policies/UserPolicy.php`
- `app/Policies/StudentPolicy.php`
- `app/Policies/TeacherPolicy.php`
- `app/Policies/PaymentPolicy.php`

### Settings

- `app/Http/Controllers/Api/V1/Settings/SettingController.php`
- `app/Models/SystemSetting.php`
- `database/seeders/SystemSettingSeeder.php`
- `config/services.php`

### Database/domain models

- `app/Models/User.php`
- `app/Models/PasswordOtp.php`
- `database/migrations/2026_08_19_060216_create_password_otps_table.php`
- `database/migrations/2026_09_07_004014_add_security_columns_to_users_table.php`
- `database/migrations/2026_09_07_094610_add_two_factor_enabled_to_users_table.php`
- `database/migrations/2026_09_17_235055_add_google2fa_secret_to_users_table.php`
- `docs/DB_CLEANUP_PLAN.md`

### Frontend files relevant to backend contracts

- `Frontend/src/context/AuthContext.jsx`
- `Frontend/src/data/AuthApi.js`
- `Frontend/src/data/api.js`
- `Frontend/src/pages/auth/LoginForm.jsx`
- `Frontend/src/pages/auth/ForgotPasswordForm.jsx`
- `Frontend/src/pages/auth/VerifyOtp.jsx`
- `Frontend/src/pages/auth/ResetPassword.jsx`
- `Frontend/src/pages/admin/SystemSettings.jsx`
- `Frontend/src/pages/teacher/TeacherSettings.jsx`

## 10. Commands

Run from the backend directory.

Route list:

```powershell
& 'C:\xampp\php\php.exe' artisan route:list
```

Auth-related routes:

```powershell
& 'C:\xampp\php\php.exe' artisan route:list --path=verify-login-otp
& 'C:\xampp\php\php.exe' artisan route:list --path=forgot-password
& 'C:\xampp\php\php.exe' artisan route:list --path=settings
& 'C:\xampp\php\php.exe' artisan route:list --path=2fa
```

Lint all backend PHP:

```powershell
$files = Get-ChildItem app,routes,config,database,tests -Recurse -Filter *.php
foreach ($f in $files) { & 'C:\xampp\php\php.exe' -l $f.FullName }
```

Clear caches if configuration appears stale:

```powershell
& 'C:\xampp\php\php.exe' artisan config:clear
& 'C:\xampp\php\php.exe' artisan route:clear
```

## 11. Constraints for Future Backend Changes

Unless explicitly approved:

- Do not run migrations or modify the database while MySQL is unavailable.
- Do not add new packages without approval.
- Do not change unrelated frontend code as part of backend-only tasks.
- Preserve shared auth/user/student/financial functionality.
- Keep route URIs and response shapes stable unless the frontend is updated in the
  same change.
- Keep role names aligned with the `users.role` database enum.
- Keep permission names aligned with `app/Enums/Permission.php`.
- Add backend tests when database availability makes them meaningful.
- Re-run lint and `route:list` after route or controller changes.

## 12. Suggested Next Steps

Recommended order after the database is available:

1. Verify migrations and the actual schema.
2. Exercise login, 2FA login verification, password reset, and settings with live
   requests.
3. Wire the frontend 2FA login flow.
4. Fix the 2FA setup/enable flow end to end.
5. Review social-login email linking and 2FA behavior.
6. Standardise API response envelopes.
7. Standardise attendance values.
8. Resolve class/section and grade/section modelling.
9. Execute the deferred DB cleanup plan with approval.
