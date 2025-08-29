<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Infrastructure\Repositories\Order\EloquentOrderRepository;
use App\Infrastructure\Services\Order\PaymentService;
use App\Domain\Order\Services\OrderPricingService;
use App\Application\Queries\GetOrderPricing\GetOrderPricingHandler;
use App\Infrastructure\Presenters\Api\OrderPresenter;
use App\Infrastructure\Presenters\Api\ResponsePresenter;
use App\Domain\Shared\Events\DomainEventDispatcher;
use App\Infrastructure\Events\LaravelDomainEventDispatcher;
use Illuminate\Contracts\Events\Dispatcher as LaravelDispatcher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);

        // Domain Services
        $this->app->singleton(OrderPricingService::class);
        
        // Application Handlers
        $this->app->bind(GetOrderPricingHandler::class);

        // Infrastructure Presenters
        $this->app->bind(OrderPresenter::class);
        $this->app->bind(ResponsePresenter::class);

        // PaymentService with configuration values
        $this->app->bind(PaymentService::class, function ($app) {
            return new PaymentService(
                config('services.payment.api_key', 'test_key'),
                config('services.payment.endpoint', 'https://api.payment-gateway.com'),
                config('services.payment.test_mode', true)
            );
        });

        // Domain Event Dispatcher
        $this->app->bind(DomainEventDispatcher::class, function ($app) {
            return new LaravelDomainEventDispatcher(
                $app->make(LaravelDispatcher::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
