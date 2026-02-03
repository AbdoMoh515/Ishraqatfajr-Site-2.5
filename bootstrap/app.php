<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions; // لاحظ أنها Exceptions وليس ExceptionHandling
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\OwnerMiddleware; // NEW: استيراد OwnerMiddleware الخاص بك

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // تسجيل الـ Middleware aliases هنا
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'owner' => OwnerMiddleware::class, // NEW: إضافة OwnerMiddleware
        ]);

        // إذا كان لديك middleware groups (مثل 'web' أو 'api')، ضعها هنا
        // $middleware->web(append: [
        //     \App\Http\Middleware\YourCustomWebMiddleware::class,
        // ]);
        // $middleware->api(prepend: [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // يمكنك تخصيص كيفية التعامل مع الاستثناءات هنا
        // $exceptions->dontReport([
        //     \Illuminate\Auth\AuthenticationException::class,
        // ]);
    })
    ->create();

