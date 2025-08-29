<?php

namespace App\Application\Commands\Order\UpdateOrder;

use App\Domain\Order\Repositories\OrderRepositoryInterface;

final class UpdateOrderHandler
{
    public function __construct(private OrderRepositoryInterface $orders) {}

    /**
     * Handles the update of an existing order with new items and optionally a new customer name.
     * Returns the updated order data as an array or null if the order is not found.
     *
     * @param UpdateOrderCommand $cmd The command containing order ID, new items, and optional customer name
     * @return array|null The updated order data as array, or null if order not found
     */
    public function handle(UpdateOrderCommand $cmd): ?array
    {
        $order = $this->orders->findById($cmd->orderId);
        if (!$order) return null;

        $order->updateItems($cmd->items);
        
        // Update customer name if provided
        if ($cmd->customerName !== null) {
            $order->setCustomerName($cmd->customerName);
        }
        
        $updatedOrder = $this->orders->save($order);
        return $updatedOrder->toArray();
    }
}