<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Peminjam\ProfileController as PeminjamProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\PeminjamMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            $modules = [
                'public.php',
                'auth.php',
            ];

            foreach ($modules as $module) {
                $path = base_path("routes/modules/{$module}");
                if (file_exists($path)) {
                    Route::middleware('web')->group($path);
                }
            }

            Route::middleware(['web', 'auth', 'admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(function () {
                    Route::resource('users', AdminUserController::class)->except(['show']);
                });

            Route::middleware(['web', 'auth', 'peminjam'])
                ->prefix('peminjam')
                ->name('peminjam.')
                ->group(function () {
                    Route::get('/profile', [PeminjamProfileController::class, 'edit'])->name('profile.edit');
                    Route::put('/profile', [PeminjamProfileController::class, 'update'])->name('profile.update');
                });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'peminjam' => PeminjamMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
