<?php

namespace App\Application\Queries\Order\GetOrder;

use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Order\Entities\Order;

final class GetOrderHandler
{
    public function __construct(private OrderRepositoryInterface $orders) {}

    /**
     * Handles the retrieval of a single order by its ID.
     *
     * @param GetOrderQuery $query The query containing the order ID to retrieve
     * @return Order|null The order entity if found, null otherwise
     */
    public function handle(GetOrderQuery $query): ? Order
    {
        return $this->orders->findById($query->orderId);
    }
}