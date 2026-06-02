<?php

use App\Http\Controllers\AttendancePageController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\EmployeePageController;
use App\Http\Controllers\HolidayPageController;
use App\Http\Controllers\LeavePageController;
use App\Http\Controllers\ScheduleGeneratePageController;
use App\Http\Controllers\ScheduleMonthlyPageController;
use App\Http\Controllers\WorkShiftPageController;
use App\Http\Controllers\FingerprintImportPageController;
use App\Http\Controllers\OvertimeReportController;
use App\Http\Controllers\PerformancePageController;
use App\Http\Controllers\ScheduleTemplatePageController;
use App\Http\Controllers\SettingPageController;
use App\Http\Controllers\MonitoringPageController;
use App\Http\Controllers\UserPageController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthWebController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthWebController::class, 'login']);
Route::post('logout', [AuthWebController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('performance.index');
    });

    Route::resource('employees', EmployeePageController::class);
    Route::get('employees/{employee}/device', [EmployeePageController::class, 'device'])->name('employees.device');
    Route::put('employees/{employee}/device', [EmployeePageController::class, 'updateDevice'])->name('employees.device.update');
    Route::resource('shifts', WorkShiftPageController::class)->except(['show']);
    Route::resource('holidays', HolidayPageController::class)->except(['show']);
    Route::get('schedule/generate', [ScheduleGeneratePageController::class, 'index'])->name('schedule.generate.index');
    Route::post('schedule/generate', [ScheduleGeneratePageController::class, 'store'])->name('schedule.generate.store');
    Route::get('schedule/monthly', [ScheduleMonthlyPageController::class, 'index'])->name('schedule.monthly.index');
    Route::post('schedule/monthly', [ScheduleMonthlyPageController::class, 'store'])->name('schedule.monthly.store');
    Route::get('schedule/monthly/pdf', [ScheduleMonthlyPageController::class, 'exportPdf'])->name('schedule.monthly.pdf');
    Route::get('schedule/monthly/pdf-security-pramubakti', [ScheduleMonthlyPageController::class, 'exportPdfSecurityPramubakti'])->name('schedule.monthly.pdf_security_pramubakti');
    Route::get('schedule/monthly/excel', [ScheduleMonthlyPageController::class, 'exportExcel'])->name('schedule.monthly.excel');
    Route::post('schedule/monthly/delete', [ScheduleMonthlyPageController::class, 'deleteMonth'])->name('schedule.monthly.delete');

    Route::post('employees/{employee}/education-histories', [EmployeePageController::class, 'storeEducation'])->name('employees.education.store');
    Route::put('employees/education-histories/{history}', [EmployeePageController::class, 'updateEducation'])->name('employees.education.update');
    Route::delete('employees/education-histories/{history}', [EmployeePageController::class, 'destroyEducation'])->name('employees.education.destroy');

    Route::post('employees/{employee}/job-histories', [EmployeePageController::class, 'storeJob'])->name('employees.job.store');
    Route::put('employees/job-histories/{history}', [EmployeePageController::class, 'updateJob'])->name('employees.job.update');
    Route::delete('employees/job-histories/{history}', [EmployeePageController::class, 'destroyJob'])->name('employees.job.destroy');

    Route::post('employees/{employee}/rank-histories', [EmployeePageController::class, 'storeRank'])->name('employees.rank.store');
    Route::put('employees/rank-histories/{history}', [EmployeePageController::class, 'updateRank'])->name('employees.rank.update');
    Route::delete('employees/rank-histories/{history}', [EmployeePageController::class, 'destroyRank'])->name('employees.rank.destroy');

    Route::post('employees/{employee}/placement-histories', [EmployeePageController::class, 'storePlacement'])->name('employees.placement.store');
    Route::put('employees/placement-histories/{history}', [EmployeePageController::class, 'updatePlacement'])->name('employees.placement.update');
    Route::delete('employees/placement-histories/{history}', [EmployeePageController::class, 'destroyPlacement'])->name('employees.placement.destroy');

    Route::post('employees/{employee}/training-histories', [EmployeePageController::class, 'storeTraining'])->name('employees.training.store');
    Route::put('employees/training-histories/{history}', [EmployeePageController::class, 'updateTraining'])->name('employees.training.update');
    Route::delete('employees/training-histories/{history}', [EmployeePageController::class, 'destroyTraining'])->name('employees.training.destroy');

    Route::post('employees/{employee}/violation-histories', [EmployeePageController::class, 'storeViolation'])->name('employees.violation.store');
    Route::put('employees/violation-histories/{history}', [EmployeePageController::class, 'updateViolation'])->name('employees.violation.update');
    Route::delete('employees/violation-histories/{history}', [EmployeePageController::class, 'destroyViolation'])->name('employees.violation.destroy');

    Route::post('employees/{employee}/children-birth-certificates', [EmployeePageController::class, 'storeChild'])->name('employees.child.store');
    Route::put('employees/children-birth-certificates/{certificate}', [EmployeePageController::class, 'updateChild'])->name('employees.child.update');
    Route::delete('employees/children-birth-certificates/{certificate}', [EmployeePageController::class, 'destroyChild'])->name('employees.child.destroy');

    Route::post('employees/{employee}/study-assignments', [EmployeePageController::class, 'storeStudyAssignment'])->name('employees.study_assignment.store');
    Route::put('employees/study-assignments/{assignment}', [EmployeePageController::class, 'updateStudyAssignment'])->name('employees.study_assignment.update');
    Route::delete('employees/study-assignments/{assignment}', [EmployeePageController::class, 'destroyStudyAssignment'])->name('employees.study_assignment.destroy');

    Route::post('employees/{employee}/overtimes', [EmployeePageController::class, 'storeOvertime'])->name('employees.overtime.store');
    Route::put('employees/overtimes/{overtime}', [EmployeePageController::class, 'updateOvertime'])->name('employees.overtime.update');
    Route::delete('employees/overtimes/{overtime}', [EmployeePageController::class, 'destroyOvertime'])->name('employees.overtime.destroy');

    Route::get('reports/employees/master', [EmployeePageController::class, 'reportMaster'])->name('reports.employees.master');
    Route::get('employees/{employee}/report', [EmployeePageController::class, 'reportDetail'])->name('employees.report.detail');
    Route::get('employees/{employee}/archive', [EmployeePageController::class, 'downloadArchive'])->name('employees.archive');

    Route::get('attendances', [AttendancePageController::class, 'index'])->name('attendances.index');
    Route::get('attendances/create', [AttendancePageController::class, 'create'])->name('attendances.create');
    Route::post('attendances', [AttendancePageController::class, 'store'])->name('attendances.store');
    Route::get('attendances/{attendance}/edit', [AttendancePageController::class, 'edit'])->name('attendances.edit');
    Route::put('attendances/{attendance}', [AttendancePageController::class, 'update'])->name('attendances.update');
    Route::delete('attendances/{attendance}', [AttendancePageController::class, 'destroy'])->name('attendances.destroy');
    Route::post('attendances/{attendance}/wfh-report', [AttendancePageController::class, 'uploadWfhReport'])->name('attendances.wfh_report.upload');

    Route::get('leaves', [LeavePageController::class, 'index'])->name('leaves.index');
    Route::post('leaves', [LeavePageController::class, 'store'])->name('leaves.store');
    Route::get('leaves/{leave}/proof', [LeavePageController::class, 'proof'])->name('leaves.proof');
    Route::get('leaves/{leave}/edit', [LeavePageController::class, 'edit'])->name('leaves.edit');
    Route::put('leaves/{leave}', [LeavePageController::class, 'update'])->name('leaves.update');
    Route::get('leaves/report/pdf', [LeavePageController::class, 'reportPdf'])->name('leaves.report.pdf');
    Route::delete('leaves/{leave}', [LeavePageController::class, 'destroy'])->name('leaves.destroy');

    Route::resource('templates', ScheduleTemplatePageController::class)->except(['show']);

    Route::get('settings/performance', [SettingPageController::class, 'performance'])->name('settings.performance');
    Route::post('settings/performance', [SettingPageController::class, 'updatePerformance'])->name('settings.performance.update');

    Route::get('performance', [PerformancePageController::class, 'index'])->name('performance.index');
    Route::get('performance/export', [PerformancePageController::class, 'export'])->name('performance.export');
    Route::get('performance/pdf', [PerformancePageController::class, 'pdf'])->name('performance.pdf');
    Route::get('performance/{employee}', [PerformancePageController::class, 'detail'])->name('performance.detail');

    Route::get('reports/attendance', [AttendanceReportController::class, 'index'])->name('reports.attendance');
    Route::get('reports/attendance/pdf', [AttendanceReportController::class, 'pdf'])->name('reports.attendance.pdf');
    Route::get('reports/attendance/excel', [AttendanceReportController::class, 'excel'])->name('reports.attendance.excel');
    Route::get('reports/attendance-editing/pdf', [AttendanceReportController::class, 'attendanceEditingPdf'])->name('reports.attendance_editing.pdf');
    Route::get('reports/attendance-issues/pdf', [AttendanceReportController::class, 'attendanceIssuesPdf'])->name('reports.attendance_issues.pdf');
    Route::get('reports/daily-recap/pdf', [AttendanceReportController::class, 'dailyRecapPdf'])->name('reports.daily_recap.pdf');
    Route::get('reports/daily-recap/excel', [AttendanceReportController::class, 'dailyRecapExcel'])->name('reports.daily_recap.excel');
    Route::get('reports/wfh-daily/pdf', [AttendanceReportController::class, 'wfhDailyPdf'])->name('reports.wfh_daily.pdf');
    Route::get('reports/wfh-daily/excel', [AttendanceReportController::class, 'wfhDailyExcel'])->name('reports.wfh_daily.excel');
    Route::get('reports/wfh-monthly/pdf', [AttendanceReportController::class, 'wfhMonthlyPdf'])->name('reports.wfh_monthly.pdf');
    Route::get('reports/wfh-monthly/excel', [AttendanceReportController::class, 'wfhMonthlyExcel'])->name('reports.wfh_monthly.excel');
    Route::get('reports/meal-allowance/pdf', [AttendanceReportController::class, 'mealAllowancePdf'])->name('reports.meal_allowance.pdf');

    Route::get('reports/overtime', [OvertimeReportController::class, 'index'])->name('reports.overtime');
    Route::get('reports/overtime/pdf', [OvertimeReportController::class, 'pdf'])->name('reports.overtime.pdf');
    Route::get('reports/overtime/recap', [OvertimeReportController::class, 'recap'])->name('reports.overtime.recap');
    Route::get('reports/overtime/recap/pdf', [OvertimeReportController::class, 'recapPdf'])->name('reports.overtime.recap_pdf');
    Route::get('reports/overtime/detail-all', [OvertimeReportController::class, 'detailAll'])->name('reports.overtime.detail_all');
    Route::get('reports/overtime/detail-all/pdf', [OvertimeReportController::class, 'detailAllPdf'])->name('reports.overtime.detail_all_pdf');

    Route::get('fingerprint/import', [FingerprintImportPageController::class, 'index'])->name('fingerprint.import');
    Route::post('fingerprint/import', [FingerprintImportPageController::class, 'upload'])->name('fingerprint.import.upload');

    Route::get('monitoring/wfh', [MonitoringPageController::class, 'index'])->name('monitoring.wfh.index');
    Route::get('monitoring/wfh/data', [MonitoringPageController::class, 'data'])->name('monitoring.wfh.data');
    Route::get('monitoring/wfh/employee/{employee}', [MonitoringPageController::class, 'employeePath'])->name('monitoring.wfh.employee');
    Route::get('reports/wfh-monitoring', [MonitoringPageController::class, 'report'])->name('monitoring.wfh.report');
    Route::get('reports/wfh-monitoring/data', [MonitoringPageController::class, 'reportData'])->name('monitoring.wfh.report.data');
    Route::get('reports/wfh-monitoring/pdf', [MonitoringPageController::class, 'reportPdf'])->name('monitoring.wfh.report.pdf');
    Route::get('reports/wfh-monitoring/excel', [MonitoringPageController::class, 'reportExcel'])->name('monitoring.wfh.report.excel');
    Route::get('reports/wfh-monitoring/ranking', [MonitoringPageController::class, 'reportRanking'])->name('monitoring.wfh.report.ranking');
    Route::get('reports/wfh-monitoring/monthly-excel', [MonitoringPageController::class, 'reportMonthlyExcel'])->name('monitoring.wfh.report.monthly.excel');
    Route::get('reports/wfh-monitoring/ranking-excel', [MonitoringPageController::class, 'reportRankingExcel'])->name('monitoring.wfh.report.ranking.excel');
    Route::get('reports/wfh-monitoring-asn-daily/pdf', [MonitoringPageController::class, 'reportAsnDailyPdf'])->name('monitoring.wfh.report.asn_daily.pdf');
    Route::get('secret/wfh-tools', [MonitoringPageController::class, 'secretTools'])->name('secret.wfh.tools');
    Route::post('secret/wfh-tools/whitelist', [MonitoringPageController::class, 'secretWhitelist'])->name('secret.wfh.tools.whitelist');
    Route::get('secret/wfh-tools/whitelist', function() {
        return redirect()->route('secret.wfh.tools');
    });
    Route::post('secret/wfh-tools/dummy-tracking', [MonitoringPageController::class, 'secretDummyTracking'])->name('secret.wfh.tools.dummy');
    Route::get('secret/wfh-tools/dummy-tracking', function() {
        return redirect()->route('secret.wfh.tools');
    });

    Route::get('users', [UserPageController::class, 'index'])->name('users.index');
    Route::post('users', [UserPageController::class, 'store'])->name('users.store');
    Route::patch('users/{user}', [UserPageController::class, 'update'])->name('users.update');
    Route::post('users/{user}/reset-password', [UserPageController::class, 'resetPassword'])->name('users.reset-password');
});
