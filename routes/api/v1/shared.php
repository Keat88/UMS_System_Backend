<?php

use App\Http\Controllers\Api\V1\Attendance\AttendanceController;
use App\Http\Controllers\Api\V1\Scheduling\ClassController;
use App\Http\Controllers\Api\V1\Settings\SettingController;
use App\Http\Controllers\Api\V1\Students\ExamController;
use App\Http\Controllers\Api\V1\Students\ExamResulte;
use App\Http\Controllers\Api\V1\Students\StudentController;
use App\Http\Controllers\Api\V1\Teachers\TeacherController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 👥 SHARED ROUTES (role/permission gated)
// ==========================================

// Teaching workspace
Route::middleware('role:admin,teacher')->group(function () {
    // Note: Keep static routes above parameterized routes.
    Route::get('/classes/student-attendance', [TeacherController::class, 'getStudentsByClass']);
    Route::get('/class-activeform', [ClassController::class, 'getActiveClasses'])->name('class-activeform');

    Route::get('/classes/{classId}', [ClassController::class, 'showClassData']);
    Route::post('/classes/{classId}/attendance', [ClassController::class, 'updateAttendance']);
    Route::put('/classes/{classId}/scores', [TeacherController::class, 'updateOrCreateScores']);
    Route::get('/classes/{id}/show', [TeacherController::class, 'teacherClassScore']);

    Route::get('/teacher/dashboard', [TeacherController::class, 'dashboardSummary']);
    Route::get('/teacher/setting', [TeacherController::class, 'teacherSetting']);
    Route::get('/teacher-notices', [TeacherController::class, 'getTeacherNotices'])->name('teacher.notice');
    Route::put('/teacher/profile', [SettingController::class, 'updateProfile']);
    Route::put('/teacher/password', [SettingController::class, 'updatePassword']);
    Route::post('/teacher/2fa/enable', [SettingController::class, 'enable2fa']);
    Route::post('/teacher/2fa/disable', [SettingController::class, 'disable2fa']);
});

// Attendance Tracking
Route::prefix('attendance')->controller(AttendanceController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:attendance.view')->name('attendance.index');
    Route::post('/store', 'store')->middleware('permission:attendance.manage')->name('attendance.store');
    Route::get('/show/{id}', 'show')->middleware('permission:attendance.view')->name('attendance.show');
});

// Student Info
Route::prefix('student')->controller(StudentController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:students.view')->name('student.index');
    Route::get('/show/{id}', 'show')->middleware('permission:students.view')->name('student.show');
    Route::post('/store', 'store')->middleware('permission:students.create')->name('student.store');
});

// Exam Management
Route::prefix('exams')->controller(ExamController::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:exams.view')->name('exams.index');
    Route::post('/store', 'store')->middleware('permission:exams.manage')->name('exams.store');
    Route::get('/show/{id}', 'show')->middleware('permission:exams.view')->name('exams.show');
    Route::put('/update/{id}', 'update')->middleware('permission:exams.manage')->name('exams.update');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:exams.manage')->name('exams.destroy');
});

// Exam Results / Grading
Route::prefix('exam-resulte')->controller(ExamResulte::class)->group(function () {
    Route::get('/index', 'index')->middleware('permission:results.view')->name('exam-resulte.index');
    Route::post('/store', 'store')->middleware('permission:results.manage')->name('exam-resulte.store');
    Route::put('/update/{id}', 'update')->middleware('permission:results.manage')->name('exam-resulte.update');
    Route::get('/show/{id}', 'show')->middleware('permission:results.view')->name('exam-resulte.show');
    Route::delete('/destroy/{id}', 'destroy')->middleware('permission:results.manage')->name('exam-resulte.destroy');
});
