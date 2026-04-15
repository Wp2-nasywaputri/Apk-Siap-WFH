<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);

    Route::apiResource('employees', EmployeeController::class);

    Route::get('attendance', [AttendanceController::class, 'index']);
    Route::post('attendance', [AttendanceController::class, 'store']);
    Route::post('attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceController::class, 'checkOut']);

    Route::get('schedules', [ScheduleController::class, 'index']);
    Route::post('schedules/generate', [ScheduleController::class, 'generate']);

    Route::apiResource('schedule-templates', TemplateController::class);

    Route::get('leave-types', [LeaveController::class, 'leaveTypes']);
    Route::apiResource('leave-requests', LeaveController::class)->only(['index', 'store', 'show', 'update']);
    Route::post('leave-requests/{leaveRequest}/approve', [LeaveController::class, 'approve']);
    Route::post('leave-requests/{leaveRequest}/reject', [LeaveController::class, 'reject']);

    Route::post('fingerprint/upload', [FingerprintController::class, 'upload']);
});

