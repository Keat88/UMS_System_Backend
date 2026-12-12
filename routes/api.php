<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/api/v1/public.php';

Route::middleware('auth:sanctum')->group(function () {
    require __DIR__ . "/api/v1/auth.php";
    require __DIR__ . '/api/v1/admin.php';
    require __DIR__ . '/api/v1/staff.php';
    require __DIR__ . '/api/v1/shared.php';
});
