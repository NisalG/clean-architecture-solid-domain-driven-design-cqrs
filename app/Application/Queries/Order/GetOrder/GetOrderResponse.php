<?php

namespace App\Application\Queries\Order\GetOrder;

final class GetOrderResponse
{
    public function __construct(public array $order) {}
    /**
     * Converts the order response to an array representation.
     *
     * @return array The order data as an array
     */
    public function toArray(): array
    {
        return $this->order;
    }
}
