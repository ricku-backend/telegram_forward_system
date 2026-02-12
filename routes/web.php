<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\TelegramBotController;
use App\Http\Controllers\TelegramGroupController;
use App\Http\Controllers\ForwardKeywordController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ScheduledForwardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Companies (Super Admin only)
    Route::middleware('can:manage_companies')->group(function () {
        Route::resource('companies', CompanyController::class);
    });

    // Users Management
    Route::middleware('can:manage_users')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Telegram Bots
    Route::middleware('can:manage_bots')->group(function () {
        // Webhook management routes
        Route::get('bots/{bot}/webhook-info', [TelegramBotController::class, 'getWebhookInfo'])
            ->name('bots.webhook-info');
        Route::post('bots/{bot}/set-webhook', [TelegramBotController::class, 'setWebhook'])
            ->name('bots.set-webhook');
        Route::post('bots/{bot}/reset-webhook', [TelegramBotController::class, 'resetWebhook'])
            ->name('bots.reset-webhook');
        
        // Bot CRUD routes
        Route::resource('bots', TelegramBotController::class);
    });

    // Telegram Groups
    Route::middleware('can:manage_groups')->group(function () {
        Route::resource('groups', TelegramGroupController::class)->except(['show']);
    });

    // Forward Keywords
    Route::middleware('can:manage_keywords')->group(function () {
        Route::get('keywords/get-groups', [ForwardKeywordController::class, 'getGroups'])
            ->name('keywords.get-groups');
        Route::resource('keywords', ForwardKeywordController::class)->except(['show']);
    });

    // Scheduled Forwards
    Route::middleware('can:manage_scheduled_forwards')->group(function () {
        Route::resource('scheduled', ScheduledForwardController::class);
    });

    // Audit Logs
    Route::middleware('can:view_audit_logs')->group(function () {
        Route::get('audit/export/csv', [AuditLogController::class, 'export'])->name('audit.export');
        Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('audit/{log}', [AuditLogController::class, 'show'])->name('audit.show');
    });
});

require __DIR__.'/auth.php';
