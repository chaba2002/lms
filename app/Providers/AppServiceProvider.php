<?php

namespace App\Providers;

use App\Services\Payments\ClickPesaGateway;
use App\Services\Payments\FakeGateway;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Sms\BeemSmsGateway;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGateway;
use App\Support\Site;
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

        $this->app->bind(SmsGateway::class, fn () => match (config('services.sms.driver')) {
            'beem' => new BeemSmsGateway,
            default => new LogSmsGateway,
        });

        $this->app->bind(PaymentGatewayInterface::class, function () {
            $driver = config('lms.payments.gateway');

            if ($driver === 'fake') {
                abort_if(app()->isProduction(), 500, 'FakeGateway hairuhusiwi production.');

                return app(FakeGateway::class);
            }

            return app(ClickPesaGateway::class);
        });
    }

    public function boot(): void
    {
        // Super admin anaweza kila kitu
        Gate::before(fn ($user, $ability) => $user->hasRole('super-admin') ? true : null);
        Paginator::useBootstrapFive();
        foreach (config('site_settings.fields') as $key => $field) {
            if (! empty($field['config']) && filled($value = Site::get($key))) {
                config([$field['config'] => $value]);
            }
        }
    }
}
