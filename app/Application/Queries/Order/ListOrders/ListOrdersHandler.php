<?php

namespace App\Application\Queries\Order\ListOrders;

use App\Domain\Order\Repositories\OrderRepositoryInterface;

final class ListOrdersHandler
{
    public function __construct(private OrderRepositoryInterface $orders) {}

    /**
     * Handles the retrieval of a paginated list of orders.
     *
     * @param ListOrdersQuery $q The query containing pagination parameters (page and perPage)
     * @return array A paginated list of orders
     */
    public function handle(ListOrdersQuery $q): array
    {
        return $this->orders->list($q->perPage, $q->page);
    }
}