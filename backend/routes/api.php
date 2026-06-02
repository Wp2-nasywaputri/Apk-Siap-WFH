<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\HomeLocationController;
use App\Http\Controllers\LocationLogController;
use App\Http\Controllers\MonitoringPageController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingApiController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\RiwayatPendidikanController;
use App\Http\Controllers\RiwayatJabatanController;
use App\Http\Controllers\RiwayatPangkatController;
use App\Http\Controllers\RiwayatPenempatanController;
use App\Http\Controllers\RiwayatDiklatController;
use App\Http\Controllers\RiwayatPelanggaranController;
use App\Http\Controllers\AktaKelahiranController;
use App\Http\Controllers\AttendanceReportController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']);
    Route::post('auth/photo', [AuthController::class, 'updatePhoto']);

    Route::get('settings', [SettingApiController::class, 'index']);

    Route::apiResource('employees', EmployeeController::class)->names('api.employees');
    Route::apiResource('pegawai', PegawaiController::class);

    Route::apiResource('pegawai.riwayat-pendidikan', RiwayatPendidikanController::class)->shallow();
    Route::apiResource('pegawai.riwayat-jabatan', RiwayatJabatanController::class)->shallow();
    Route::apiResource('pegawai.riwayat-pangkat', RiwayatPangkatController::class)->shallow();
    Route::apiResource('pegawai.riwayat-penempatan', RiwayatPenempatanController::class)->shallow();
    Route::apiResource('pegawai.riwayat-diklat', RiwayatDiklatController::class)->shallow();
    Route::apiResource('pegawai.riwayat-pelanggaran', RiwayatPelanggaranController::class)->shallow();
    Route::apiResource('pegawai.akta-kelahiran', AktaKelahiranController::class)->shallow();

    Route::get('attendance', [AttendanceController::class, 'index']);
    Route::post('attendance', [AttendanceController::class, 'store']);
    Route::post('attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceController::class, 'checkOut']);

    Route::post('absen/masuk', [AttendanceController::class, 'mobileCheckIn']);
    Route::post('absen/pulang', [AttendanceController::class, 'mobileCheckOut']);
    Route::post('absen/wfh-report', [AttendanceController::class, 'mobileUploadWfhReport']);

        Route::get('absensi', [AttendanceController::class, 'mobileHistory']);

    Route::get('reports/attendance/pdf', [AttendanceReportController::class, 'pdf']);
    Route::get('reports/attendance/excel', [AttendanceReportController::class, 'excel']);

    Route::post('location-log', [LocationLogController::class, 'store']);
    Route::post('location-log/mock-gps', [LocationLogController::class, 'reportMockGps']);

    Route::get('wfh/tracking', [MonitoringPageController::class, 'mobileTracking']);

    Route::get('home-location', [HomeLocationController::class, 'show']);
    Route::post('home-location', [HomeLocationController::class, 'store']);

    Route::get('schedules', [ScheduleController::class, 'index']);
    Route::post('schedules/generate', [ScheduleController::class, 'generate']);

    Route::apiResource('schedule-templates', TemplateController::class);

    Route::get('leave-types', [LeaveController::class, 'leaveTypes']);
    Route::apiResource('leave-requests', LeaveController::class)->only(['index', 'store', 'show', 'update']);
    Route::post('leave-requests/{leaveRequest}/approve', [LeaveController::class, 'approve']);
    Route::post('leave-requests/{leaveRequest}/reject', [LeaveController::class, 'reject']);

    Route::post('fingerprint/upload', [FingerprintController::class, 'upload']);

    Route::post('performance/calculate', [PerformanceController::class, 'calculate']);
});

