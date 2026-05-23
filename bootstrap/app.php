<?php

use App\Console\Commands\AnnulerReservationsNonConfirmees;
use App\Http\Middleware\RestrictToOrganizer;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'organisateur' => RestrictToOrganizer::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('reservations:annuler-non-confirmees')->daily();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (
            \Illuminate\Auth\AuthenticationException $e,
            \Illuminate\Http\Request $request
        ) {
            if ($request->expectsJson() || str_starts_with($request->path(), 'api')) {
                return response()->json(['message' => 'Non authentifié.'], 401);
            }
        });
    })
    ->create();
