<?php

namespace App\Domain\Order\Events;

use App\Domain\Shared\Events\DomainEventInterface;
use App\Domain\Order\Entities\Order;

class OrderCreated implements DomainEventInterface
{
    private \DateTimeImmutable $occurredOn;
    
    public function __construct(
        private Order $order
    ) {
        $this->occurredOn = new \DateTimeImmutable();
    }

    /**
     * Gets the order that was created.
     *
     * @return Order The newly created order entity
     */
    public function getOrder(): Order
    {
        return $this->order;
    }

    /**
     * Gets the timestamp when this event occurred.
     *
     * @return \DateTimeImmutable The timestamp when the event occurred
     */
    public function occurredOn(): \DateTimeImmutable
    {
        return $this->occurredOn;
    }

    /**
     * Gets the name of this domain event.
     *
     * @return string The event name identifier
     */
    public function eventName(): string
    {
        return 'order.created';
    }
}