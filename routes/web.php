<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleFormController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\WorkActionController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\WorkFileController;
use App\Http\Controllers\WorkIssueController;
use App\Http\Controllers\WorkNoteController;
use App\Http\Controllers\Master\DepartmentController;
use App\Http\Controllers\Master\RegionController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\WorkTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestLink'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Webhook Google Form (tanpa session)
Route::post('/webhooks/google-form', [GoogleFormController::class, 'webhook'])->name('google-form.webhook');

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pekerjaan
    Route::get('/works', [WorkController::class, 'index'])->name('works.index');
    Route::get('/works/create', [WorkController::class, 'create'])->name('works.create');
    Route::post('/works', [WorkController::class, 'store'])->name('works.store');
    Route::get('/works/my', [WorkController::class, 'myWorks'])->name('works.my');
    Route::get('/works/verification-queue', [WorkController::class, 'verificationQueue'])->name('works.verification-queue');
    Route::get('/works/{work}', [WorkController::class, 'show'])->name('works.show');
    Route::get('/works/{work}/edit', [WorkController::class, 'edit'])->name('works.edit');
    Route::put('/works/{work}', [WorkController::class, 'update'])->name('works.update');
    Route::delete('/works/{work}', [WorkController::class, 'destroy'])->name('works.destroy');
    Route::get('/works/{work}/pdf', [WorkController::class, 'reportPdf'])->name('works.pdf');

    // Aksi pekerjaan
    Route::post('/works/{work}/start', [WorkActionController::class, 'start'])->name('works.start');
    Route::post('/works/{work}/progress', [WorkActionController::class, 'storeProgress'])->name('works.progress');
    Route::post('/works/{work}/check-in', [WorkActionController::class, 'checkIn'])->name('works.checkin');
    Route::post('/works/{work}/check-out', [WorkActionController::class, 'checkOut'])->name('works.checkout');
    Route::post('/works/{work}/submit-verification', [WorkActionController::class, 'submitVerification'])->name('works.submit-verification');
    Route::post('/works/{work}/verify', [WorkActionController::class, 'verify'])->name('works.verify');
    Route::post('/works/{work}/assign', [WorkActionController::class, 'assign'])->name('works.assign');
    Route::post('/works/{work}/status', [WorkActionController::class, 'changeStatus'])->name('works.status');

    // File, catatan, kendala
    Route::post('/works/{work}/files', [WorkFileController::class, 'store'])->name('works.files.store');
    Route::delete('/works/{work}/files/{file}', [WorkFileController::class, 'destroy'])->name('works.files.destroy');
    Route::post('/works/{work}/notes', [WorkNoteController::class, 'store'])->name('works.notes.store');
    Route::post('/works/{work}/issues', [WorkIssueController::class, 'store'])->name('works.issues.store');
    Route::post('/works/{work}/issues/{issue}/resolve', [WorkIssueController::class, 'resolve'])->name('works.issues.resolve');

    // Monitoring
    Route::get('/monitoring/map', [MonitoringController::class, 'map'])->name('monitoring.map');
    Route::get('/monitoring/overdue', [MonitoringController::class, 'overdue'])->name('monitoring.overdue');
    Route::get('/monitoring/performance', [MonitoringController::class, 'performance'])->name('monitoring.performance');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

    // Master Data
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('departments', DepartmentController::class)->except(['create', 'edit', 'show']);
        Route::resource('regions', RegionController::class)->except(['create', 'edit', 'show']);
        Route::resource('work-types', WorkTypeController::class)->except(['create', 'edit', 'show'])
            ->parameters(['work-types' => 'workType']);
    });

    // Integrasi Google Form
    Route::get('/integration/google-form', [GoogleFormController::class, 'index'])->name('google-form.index');
    Route::post('/integration/google-form/settings', [GoogleFormController::class, 'saveSettings'])->name('google-form.settings');
    Route::post('/integration/google-form/sync', [GoogleFormController::class, 'sync'])->name('google-form.sync');

    // Activity Log
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::match(['get', 'post'], '/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::match(['get', 'post'], '/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Pengaturan Aplikasi (khusus Super Admin)
    Route::prefix('settings')->name('settings.')->middleware('role:super_admin')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/general', [SettingController::class, 'updateGeneral'])->name('general');
        Route::post('/general/reset-logo', [SettingController::class, 'resetLogo'])->name('general.reset-logo');
        Route::post('/homepage', [SettingController::class, 'updateHomepage'])->name('homepage');
        Route::post('/homepage/reset', [SettingController::class, 'resetHomepage'])->name('homepage.reset');
        Route::post('/smtp', [SettingController::class, 'updateSmtp'])->name('smtp');
        Route::post('/smtp/test', [SettingController::class, 'testSmtp'])->name('smtp.test');
    });
});
