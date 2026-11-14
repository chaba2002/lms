<?php

namespace App\Providers;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGateway;
use App\Services\Video\BunnyVideoProvider;
use App\Services\Video\VideoProviderInterface;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
         public function register(): void
    {
      

        $this->app->bind(VideoProviderInterface::class, BunnyVideoProvider::class);
        $this->app->bind(SmsGateway::class, LogSmsGateway::class);
    }

        public function boot(): void
    {
        // Super admin anaweza kila kitu
        Gate::before(fn ($user, $ability) => $user->hasRole('super-admin') ? true : null);
        Paginator::useBootstrapFive();
    }
}
