<?php

namespace App\Providers;

use App\Modules\Administration\Contracts\AuditLog;
use App\Modules\Administration\Contracts\Settings;
use App\Modules\Administration\Infrastructure\DatabaseAuditLog;
use App\Modules\Administration\Infrastructure\DatabaseSettings;
use App\Modules\Analytics\Contracts\KpiReadModel;
use App\Modules\Analytics\Infrastructure\LiveKpiQuery;
use App\Modules\Customer\Contracts\AgentDirectory;
use App\Modules\Customer\Contracts\AgentOrderRules;
use App\Modules\Customer\Domain\CustomerAddress;
use App\Modules\Customer\Domain\CustomerAddressPolicy;
use App\Modules\Customer\Infrastructure\AgentOrderRuleChecker;
use App\Modules\Customer\Infrastructure\EloquentAgentDirectory;
use App\Modules\Identity\Infrastructure\IdentityGates;
use App\Modules\Inventory\Contracts\StockAvailability;
use App\Modules\Inventory\Infrastructure\StockBalanceAvailability;
use App\Modules\Notification\Contracts\EmailPort;
use App\Modules\Notification\Infrastructure\MailerEmailSender;
use App\Modules\Notification\Listeners\SendOrderCancelledEmail;
use App\Modules\Notification\Listeners\SendOrderPaidEmail;
use App\Modules\Notification\Listeners\SendOrderPlacedEmail;
use App\Modules\Order\Actions\ApplyOrderTransition;
use App\Modules\Order\Actions\CancelOrder;
use App\Modules\Order\Contracts\OrderCancellations;
use App\Modules\Order\Contracts\OrderLedger;
use App\Modules\Order\Contracts\OrderTransitions;
use App\Modules\Order\Domain\Events\OrderCancelled;
use App\Modules\Order\Domain\Events\OrderPlaced;
use App\Modules\Order\Infrastructure\EloquentOrderLedger;
use App\Modules\Payment\Domain\Events\PaymentPaid;
use App\Modules\Pricing\Contracts\AgentPriceQuote;
use App\Modules\Pricing\Contracts\HppLookup;
use App\Modules\Pricing\Contracts\ProfitSnapshots;
use App\Modules\Pricing\Infrastructure\EloquentProfitSnapshots;
use App\Modules\Pricing\Infrastructure\HppVersionLookup;
use App\Modules\Pricing\Infrastructure\LevelAgentPriceQuote;
use App\Modules\Pricing\Listeners\CaptureOrderProfitSnapshot;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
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
        $this->app->bind(Settings::class, DatabaseSettings::class);
        $this->app->bind(KpiReadModel::class, LiveKpiQuery::class);
        $this->app->bind(EmailPort::class, MailerEmailSender::class);
        $this->app->bind(OrderTransitions::class, ApplyOrderTransition::class);
        $this->app->bind(OrderCancellations::class, CancelOrder::class);
        $this->app->bind(StockAvailability::class, StockBalanceAvailability::class);
        $this->app->bind(AgentPriceQuote::class, LevelAgentPriceQuote::class);
        $this->app->bind(AgentDirectory::class, EloquentAgentDirectory::class);
        $this->app->bind(AgentOrderRules::class, AgentOrderRuleChecker::class);
        $this->app->bind(HppLookup::class, HppVersionLookup::class);
        $this->app->bind(OrderLedger::class, EloquentOrderLedger::class);
        $this->app->bind(ProfitSnapshots::class, EloquentProfitSnapshots::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        IdentityGates::register();
        Gate::policy(CustomerAddress::class, CustomerAddressPolicy::class);

        Event::listen(OrderPlaced::class, SendOrderPlacedEmail::class);
        Event::listen(OrderPlaced::class, CaptureOrderProfitSnapshot::class);
        Event::listen(PaymentPaid::class, SendOrderPaidEmail::class);
        Event::listen(OrderCancelled::class, SendOrderCancelledEmail::class);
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
