<?php

namespace App\Application\Commands\Order\DeleteOrder;

use App\Domain\Order\Repositories\OrderRepositoryInterface;

final class DeleteOrderHandler
{
    public function __construct(private OrderRepositoryInterface $orders) {}

    /**
     * Handles the deletion of an order by its ID.
     *
     * @param DeleteOrderCommand $cmd The command containing the order ID to delete
     * @return bool True if the order was successfully deleted, false otherwise
     */
    public function handle(DeleteOrderCommand $cmd): bool
    {
        return $this->orders->deleteById($cmd->orderId);
    }
}