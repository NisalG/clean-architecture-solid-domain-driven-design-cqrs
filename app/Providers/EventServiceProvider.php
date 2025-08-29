<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Domain\Order\Events\OrderCreated;
use App\Infrastructure\Listeners\SendOrderConfirmationEmail;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderCreated::class => [
            SendOrderConfirmationEmail::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}