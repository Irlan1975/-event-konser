<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Services\ManualTransferGateway;
use App\Services\PaymentGatewayResolver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ganti binding ini ke implementasi MidtransGateway saat migrasi pembayaran.
        $this->app->bind(PaymentGateway::class, ManualTransferGateway::class);
        $this->app->singleton(PaymentGatewayResolver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Date::setLocale(config('app.locale'));

        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
