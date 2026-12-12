<?php

use App\Http\Controllers\Api\V1\Academic\AcademicYearController;
use App\Http\Controllers\Api\V1\Academic\DepartmentController;
use App\Http\Controllers\Api\V1\Academic\FacultyController;
use App\Http\Controllers\Api\V1\Academic\SubjectController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Finance\PaymentController;
use App\Http\Controllers\Api\V1\Reports\ReportController;
use App\Http\Controllers\Api\V1\Scheduling\BuildingController;
use App\Http\Controllers\Api\V1\Scheduling\ClassController;
use App\Http\Controllers\Api\V1\Settings\SettingController;
use App\Http\Controllers\Api\V1\Students\StudentController;
use App\Http\Controllers\Api\V1\Teachers\TeacherController;
use App\Http\Controllers\TrancsacTion\NoticeController;
use App\Http\Controllers\TrancsacTion\Time_Table;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. ADMIN DASHBOARD & REPORTS
// ==========================================
Route::middleware('permission:dashboard.admin')->group(function () {
    Route::get('/admin-dashboard', [DashboardController::class, 'Adminsdashboard'])->name('admin-dashboard');
    Route::get('/get-recently', [DashboardController::class, 'getRecently'])->name('admin-get-recenytly');
    Route::get('/form-schedult', [DashboardController::class, 'getDataForSchedult'])->name('form-schedult');
});

Route::middleware('permission:reports.view')->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('admin-reports');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('admin-reports-exportexcel');
});

Route::post('/settings', [SettingController::class, 'update'])->middleware('permission:settings.manage');

// ==========================================
// 2. USER MANAGEMENT
// ==========================================
Route::prefix('users')->controller(UserController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:users.view')->name('admin.users.index');
    Route::get('/show/{user}', 'show')->middleware('permission:users.view')->name('admin.users.show');
});

Route::prefix('admin')->controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->middleware('permission:users.view');
    Route::post('/users', 'store')->middleware('permission:users.manage');
    Route::get('/users/{id}', 'show')->middleware('permission:users.view');
    Route::put('/users/{id}', 'update')->middleware('permission:users.manage');
    Route::delete('/users/{id}', 'destroy')->middleware('permission:users.manage');
});

Route::put('/admin/users/{id}/2fa', [AuthController::class, 'updateUser2Fa'])
    ->middleware('permission:users.manage')
    ->name('admin.users.2fa');

// ==========================================
// 3. ACADEMIC STRUCTURE
// ==========================================
Route::prefix('building')->group(function () {
    Route::get('/index', [BuildingController::class, 'index'])->middleware('permission:academics.view');
    Route::post('/store', [BuildingController::class, 'store'])->middleware('permission:academics.manage');
    Route::put('/update/{building}', [BuildingController::class, 'update'])->middleware('permission:academics.manage');
});

Route::prefix('faculty')->group(function () {
    Route::get('/index', [FacultyController::class, 'index'])->middleware('permission:academics.view');
    Route::post('/store', [FacultyController::class, 'store'])->middleware('permission:academics.manage');
    Route::get('/show/{faculty}', [FacultyController::class, 'show'])->middleware('permission:academics.view');
    Route::put('/update/{faculty}', [FacultyController::class, 'update'])->middleware('permission:academics.manage');
});

Route::prefix('department')->group(function () {
    Route::get('/index', [DepartmentController::class, 'index'])->middleware('permission:academics.view');
    Route::post('/store', [DepartmentController::class, 'store'])->middleware('permission:academics.manage');
    Route::get('/show/{department}', [DepartmentController::class, 'show'])->middleware('permission:academics.view');
    Route::put('/update/{department}', [DepartmentController::class, 'update'])->middleware('permission:academics.manage');
});

Route::prefix('academic-years')->controller(AcademicYearController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:academics.view')->name('academic-years.index');
    Route::post('/store', 'store')->middleware('permission:academics.manage')->name('academic-years.store');
    Route::put('/update/{id}', 'update')->middleware('permission:academics.manage')->name('academic-years.update');
    Route::get('/show/{id}', 'show')->middleware('permission:academics.view')->name('academic-years.show');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:academics.manage')->name('academic-years.destroy');
});

Route::prefix('subject')->controller(SubjectController::class)->group(function () {
    Route::post('/store', 'store')->middleware('permission:academics.manage')->name('subject.store');
    Route::get('/index', 'index')->middleware('permission:academics.view')->name('subject.index');
    Route::get('/show/{id}', 'show')->middleware('permission:academics.view')->name('subject.show');
    Route::put('/update/{id}', 'update')->middleware('permission:academics.manage')->name('subject.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:academics.manage')->name('subject.destroy');
});

Route::prefix('classroom')->controller(ClassController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:academics.view')->name('classroom.index');
    Route::post('/store', 'store')->middleware('permission:academics.manage')->name('classroom.store');
    Route::put('/update/{id}', 'update')->middleware('permission:academics.manage')->name('classroom.update');
    Route::get('/show/{id}', 'show')->middleware('permission:academics.view')->name('classroom.show');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:academics.manage')->name('classroom.destroy');
});

// ==========================================
// 4. TEACHER MANAGEMENT
// ==========================================
Route::prefix('teacher')->controller(TeacherController::class)->group(function () {
    Route::post('/store', 'store')->middleware('permission:teachers.manage')->name('teacher.store');
    Route::get('/index', 'index')->middleware('permission:teachers.view')->name('teacher.index');
    Route::get('/show/{id}', 'show')->middleware('permission:teachers.view')->name('teacher.show');
    Route::put('/update/{id}', 'update')->middleware('permission:teachers.manage')->name('teacher.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:teachers.manage')->name('teacher.destroy');
});

// ==========================================
// 5. FINANCE
// ==========================================
Route::prefix('payments')->controller(PaymentController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:finance.view')->name('payments.index');
    Route::post('/store', 'store')->middleware('permission:finance.manage')->name('payments.store');
    Route::put('/update/{id}', 'update')->middleware('permission:finance.manage')->name('payments.update');
    Route::get('/show/{id}', 'show')->middleware('permission:finance.view')->name('payments.show');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:finance.manage')->name('payments.destroy');
});

// ==========================================
// 6. NOTICES
// ==========================================
Route::prefix('notice')->controller(NoticeController::class)->group(function () {
    Route::post('/store', 'store')->middleware('permission:notices.manage')->name('notice.store');
    Route::get('/index', 'index')->middleware('permission:notices.view')->name('notice.index');
    Route::get('/getNoticeDashboard', 'getNoticeDashboard')->middleware('permission:notices.view')->name('notice.getNoticeDashboard');
    Route::get('/show/{id}', 'show')->middleware('permission:notices.view')->name('notice.show');
    Route::match(['post', 'put'], '/notice/update/{id}', 'update')->middleware('permission:notices.manage')->name('notice.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:notices.manage')->name('notice.destroy');
    Route::get('/dashboard', 'dashboard')->middleware('permission:notices.view')->name('notice.dashboard');
});

// ==========================================
// 7. TIMETABLE
// ==========================================
Route::prefix('timetable')->controller(Time_Table::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:timetable.view')->name('timetable.index');
    Route::post('/store', 'store')->middleware('permission:timetable.manage')->name('timetable.store');
    Route::get('/show/{id}', 'show')->middleware('permission:timetable.view')->name('timetable.show');
    Route::put('/update/{id}', 'update')->middleware('permission:timetable.manage')->name('timetable.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:timetable.manage')->name('timetable.destroy');
    Route::post('/auto-generate', 'autoGenerate')->middleware('permission:timetable.manage')->name('timetable.autoGenerate');
});

// ==========================================
// 8. STUDENT ADMIN MODIFICATIONS
// ==========================================
Route::prefix('student')->controller(StudentController::class)->group(function () {
    Route::put('/update/{id}', 'update')->middleware('permission:students.manage')->name('student.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:students.manage')->name('student.destroy');
});
