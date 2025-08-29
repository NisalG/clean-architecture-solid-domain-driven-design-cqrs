<?php

namespace App\Domain\Shared\Events;

interface DomainEventInterface
{
    /**
     * Gets the timestamp when this domain event occurred.
     *
     * @return \DateTimeImmutable The timestamp when the event occurred
     */
    public function occurredOn(): \DateTimeImmutable;

    /**
     * Gets the unique name identifier for this domain event.
     *
     * @return string The event name identifier
     */
    public function eventName(): string;
}
