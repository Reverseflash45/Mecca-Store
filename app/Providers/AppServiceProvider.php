<?php

namespace App\Providers;

use App\Modules\Administration\Contracts\AuditLog;
use App\Modules\Administration\Infrastructure\DatabaseAuditLog;
use App\Modules\Customer\Domain\CustomerAddress;
use App\Modules\Customer\Domain\CustomerAddressPolicy;
use App\Modules\Identity\Infrastructure\IdentityGates;
use App\Modules\Order\Actions\ApplyOrderTransition;
use App\Modules\Order\Actions\CancelOrder;
use App\Modules\Order\Contracts\OrderCancellations;
use App\Modules\Order\Contracts\OrderTransitions;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuditLog::class, DatabaseAuditLog::class);
        $this->app->bind(OrderTransitions::class, ApplyOrderTransition::class);
        $this->app->bind(OrderCancellations::class, CancelOrder::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        IdentityGates::register();
        Gate::policy(CustomerAddress::class, CustomerAddressPolicy::class);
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
