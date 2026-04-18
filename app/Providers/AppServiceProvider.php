<?php
namespace App\Providers;

use App\Models\Events\Event;
use App\Models\Reminders\Reminder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('event', function ($value) {
            return Event::where('id', $value)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        });

        Route::bind('reminder', function ($value) {
            return Reminder::where('id', $value)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        });
    }
}
