<?php

namespace App\Domain\Shared\Events;

interface DomainEventDispatcher
{
    /**
     * Dispatches a domain event to all registered subscribers.
     *
     * @param DomainEventInterface $event The domain event to dispatch
     */
    public function dispatch(DomainEventInterface $event): void;

    /**
     * Subscribes a callable to handle events of a specific name.
     *
     * @param string $eventName The name of the event to subscribe to
     * @param callable $subscriber The callable that will handle the event
     */
    public function subscribe(string $eventName, callable $subscriber): void;
}
