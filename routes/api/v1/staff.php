<?php

use App\Http\Controllers\Api\V1\Admin\UnBlockAttendance;
use Illuminate\Support\Facades\Route;

// ==========================================
// 🛠️ ADMIN & STAFF ROUTES (Operational Control)
// ==========================================
Route::middleware('permission:attendance.unlock')->group(function () {
    Route::post('/unlockattendance/{id}', [UnBlockAttendance::class, 'unlockAttendance'])->name('unlockattendance');
    Route::post('/getattendance', [UnBlockAttendance::class, 'getBlockAttendance'])->name('getBlockAttendance');
});
