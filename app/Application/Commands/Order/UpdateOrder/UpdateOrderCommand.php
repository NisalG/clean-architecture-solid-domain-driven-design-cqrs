<?php

namespace App\Application\Commands\Order\UpdateOrder;

use App\Domain\Order\ValueObjects\OrderId;
use App\Domain\Order\ValueObjects\CustomerName;

final class UpdateOrderCommand
{
    public function __construct(
        public readonly OrderId $orderId,
        public readonly array $items,
        public readonly ?CustomerName $customerName = null
    ) {}
}