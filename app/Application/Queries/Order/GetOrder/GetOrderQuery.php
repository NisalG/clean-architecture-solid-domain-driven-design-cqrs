<?php

namespace App\Application\Queries\Order\GetOrder;

use App\Domain\Order\ValueObjects\OrderId;

final class GetOrderQuery
{
    public function __construct(public OrderId $orderId) {}
}