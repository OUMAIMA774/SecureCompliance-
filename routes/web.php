<?php
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AlertManagementController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AnalysisManagementController;
use App\Http\Controllers\Auditor\AuditorDashboardController;
use App\Http\Controllers\AnalystDashboardController;
use App\Http\Controllers\AnalystAlertController;
use App\Http\Controllers\Auditor\AuditorAnalysisController;
use App\Http\Controllers\AnalystReviewTaskController;
use App\Http\Controllers\Auditor\AuditorReviewTaskController;
use App\Http\Controllers\Admin\ReviewTaskController;
use App\Http\Controllers\Auditor\AuditorAlertController;
use App\Http\Controllers\Auditor\AuditorAuditLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [AnalystDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/admin', function () {
    return 'Bienvenue Admin';
})->middleware(['auth', 'role:admin']);

Route::get('/analyste', function () {
    return 'Bienvenue Analyste';
})->middleware(['auth', 'role:analyste']);

Route::get('/auditeur', function () {
    return 'Bienvenue Auditeur';
})->middleware(['auth', 'role:auditeur']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('analyses', AnalysisController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::get('/mes-alertes', [AnalystAlertController::class, 'index'])
        ->name('analyst.alerts.index');

    // ✅ NOUVEAU — résoudre une alerte
    Route::patch('/alerts/{alert}/resolve', [\App\Http\Controllers\AnalystAlertController::class, 'resolve'])
        ->name('analyst.alerts.resolve');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');

    Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])
        ->name('users.updateRole');

    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/alerts', [AlertManagementController::class, 'index'])
        ->name('alerts.index');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

    Route::get('/analyses', [AnalysisManagementController::class, 'index'])
        ->name('analyses.index');

    Route::get('/analyses/{analysis}', [AnalysisManagementController::class, 'show'])
        ->name('analyses.show');
    Route::get('/tasks', [ReviewTaskController::class, 'index'])
    ->name('tasks.index');

Route::get('/tasks/{task}', [ReviewTaskController::class, 'show'])
    ->name('tasks.show');
    
});

Route::middleware(['auth', 'role:auditeur'])
    ->prefix('auditeur')
    ->name('auditor.')
    ->group(function () {

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile');

        Route::get('/dashboard', [AuditorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/tasks', [AuditorReviewTaskController::class, 'index'])
            ->name('tasks.index');

        Route::get('/tasks/{task}', [AuditorReviewTaskController::class, 'show'])
            ->name('tasks.show');

        Route::get('/analyses', [AuditorAnalysisController::class, 'index'])
            ->name('analyses.index');

        Route::get('/analyses/{analysis}', [AuditorAnalysisController::class, 'show'])
            ->name('analyses.show');

        Route::get('/analyses/{analysis}/tasks/create', [AuditorReviewTaskController::class, 'create'])
            ->name('tasks.create');

        Route::post('/analyses/{analysis}/tasks', [AuditorReviewTaskController::class, 'store'])
            ->name('tasks.store');

        Route::patch('/tasks/{task}/close', [AuditorReviewTaskController::class, 'closeTask'])
            ->name('tasks.close');

        Route::patch('/tasks/{task}/return', [AuditorReviewTaskController::class, 'returnToAnalyst'])
            ->name('tasks.return');

        Route::get('/alertes', [AuditorAlertController::class, 'index'])
            ->name('alerts.index');

        Route::get('/audit-logs', [AuditorAuditLogController::class, 'index'])
            ->name('audit-logs.index');
    });
Route::middleware(['auth', 'role:analyste'])
    ->prefix('analyste')
    ->name('analyst.')
    ->group(function () {

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile');

        Route::get('/tasks', [AnalystReviewTaskController::class, 'index'])
            ->name('tasks.index');

        Route::get('/tasks-renvoyees', [AnalystReviewTaskController::class, 'returned'])
            ->name('tasks.returned');

        Route::get('/tasks/{task}', [AnalystReviewTaskController::class, 'show'])
            ->name('tasks.show');

        Route::patch('/tasks/{task}/start', [AnalystReviewTaskController::class, 'start'])
            ->name('tasks.start');

        Route::patch('/tasks/{task}/submit', [AnalystReviewTaskController::class, 'submit'])
            ->name('tasks.submit');

        Route::patch('/tasks/{task}/acknowledge-closed', [AnalystReviewTaskController::class, 'acknowledgeClosed'])
            ->name('tasks.acknowledgeClosed');
    });
require __DIR__.'/auth.php';