<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Models\Book;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\DB;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        then: function () {
             Route::middleware('web')
                ->prefix('hivetest')
                ->group(base_path('routes/web.php'));
        },
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'super_admin' => SuperAdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 403 && ! $request->expectsJson()) {
                return response()->view('errors.403', ['exception' => $e], 403);
            }
        });
    })
    ->withSchedule(function ($schedule) {
        $schedule->command('mail:send-reminders')->dailyAt('09:00');
        $schedule->command('app:cancel-expired-bookings')->hourly();
        
        // Auto-return expired virtual books
        $schedule->call(function () {
            DB::table('bookings')
                ->join('books', 'bookings.bookable_id', '=', 'books.id')
                ->where('bookings.bookable_type', Book::class)
                ->where('books.type', 'Virtual')
                ->whereIn('bookings.status', ['approved', 'out'])
                ->where('bookings.end_time', '<', now())
                ->update(['bookings.status' => 'returned', 'bookings.returned_at' => now()]);
        })->everyFiveMinutes();

        $schedule->call(function () {
            DB::table('notifications')
                ->where('read_at', '<', now()->subDays(14))
                ->whereNotNull('read_at')
                ->delete();
        })->daily();
    })
    ->create();
