<?php

namespace App\Application\Commands\Order\CreateOrder;

use App\Domain\Order\ValueObjects\CustomerName;

final class CreateOrderCommand
{
    public function __construct(
        public array $items,
        public CustomerName $customerName
    ) {}
}
