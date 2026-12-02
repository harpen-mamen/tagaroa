<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::get('/storage/{path}', function (string $path) {
                $disk = Storage::disk('public');
                $root = realpath($disk->path(''));
                $fullPath = $root ? realpath($disk->path($path)) : false;

                if (! $root || ! $fullPath || ! str_starts_with($fullPath, $root.DIRECTORY_SEPARATOR) || ! is_file($fullPath) || str_starts_with(basename($fullPath), '.')) {
                    abort(404);
                }

                return response()->file($fullPath, [
                    'Cache-Control' => 'public, max-age=604800',
                ]);
            })->where('path', '.*')->name('storage.public');
        },
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('tagaroa:publish-scheduled')->everyMinute()->withoutOverlapping();
        $schedule->command('tagaroa:sync-world-news')->everyTenMinutes()->withoutOverlapping();
    })
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
