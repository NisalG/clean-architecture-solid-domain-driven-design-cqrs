<?php

namespace App\Infrastructure\Events;

use App\Domain\Shared\Events\DomainEventInterface;
use App\Domain\Shared\Events\DomainEventDispatcher;
use Illuminate\Contracts\Events\Dispatcher as LaravelDispatcher;

class LaravelDomainEventDispatcher implements DomainEventDispatcher
{
    public function __construct(
        private LaravelDispatcher $laravelDispatcher
    ) {}

    /**
     * Dispatches a domain event using Laravel's event system.
     *
     * @param DomainEventInterface $event The domain event to dispatch
     */
    public function dispatch(DomainEventInterface $event): void
    {
        $this->laravelDispatcher->dispatch($event);
    }

    /**
     * Subscribes a callable to handle events of a specific name using Laravel's event system.
     *
     * @param string $eventName The name of the event to subscribe to
     * @param callable $subscriber The callable that will handle the event
     */
    public function subscribe(string $eventName, callable $subscriber): void
    {
        $this->laravelDispatcher->listen($eventName, $subscriber);
    }
}