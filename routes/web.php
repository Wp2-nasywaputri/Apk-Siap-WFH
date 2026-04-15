<?php

use App\Http\Controllers\AttendancePageController;
use App\Http\Controllers\EmployeePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('employees.index');
});

Route::resource('employees', EmployeePageController::class)->except(['show']);

Route::get('attendances', [AttendancePageController::class, 'index'])->name('attendances.index');

