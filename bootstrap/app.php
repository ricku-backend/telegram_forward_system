<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\TenantMiddleware;
use App\Http\Middleware\TwoFactorMiddleware;
use App\Http\Middleware\EnforceTwoFactorAfterSocialLogin;
use App\Http\Middleware\CheckPlanFeature;
use App\Http\Middleware\CheckPlanLimit;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // ✅ Add 2FA check to web middleware group
        $middleware->web(append: [
            TwoFactorMiddleware::class,
            EnforceTwoFactorAfterSocialLogin::class,
        ]);

        // ✅ Exclude webhook from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'telegram/webhook/*',
            'api/*',
            'reminder-bot/webhook/*',
        ]);

        // ✅ Register custom middleware aliases
        $middleware->alias([
            'tenant'       => TenantMiddleware::class,
            'plan.feature' => CheckPlanFeature::class,
            'plan.limit'   => CheckPlanLimit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();