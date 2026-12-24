<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if ($this->app->isLocal() && (request()->header('X-Forwarded-Proto') === 'https' || str_ends_with(request()->getHost(), '.lhr.life'))) {
            URL::forceRootUrl('https://' . request()->getHttpHost());
            URL::forceScheme('https');
        }

        View::composer('layouts.admin', function ($view) {
            $view->with('adminUnreadCount', \App\Models\ContactMessage::where('is_read', false)->count());
        });
    }
}
