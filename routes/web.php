<?php

use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PointRecordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamAttendanceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/ponto', [PointRecordController::class, 'store'])
        ->name('ponto.store')
        ->middleware('can:create,App\Models\PointRecord');

    Route::middleware('can:viewTeam,App\Models\PointRecord')->group(function () {
        Route::get('/equipe/hoje', [TeamAttendanceController::class, 'today'])->name('team.today');
        Route::get('/equipe/online', [TeamAttendanceController::class, 'online'])->name('team.online');
    });

    Route::match(['get', 'post'], '/relatorios', [AttendanceReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('can:report.viewAny');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
