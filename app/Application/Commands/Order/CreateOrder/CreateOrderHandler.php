<?php

namespace App\Application\Commands\Order\CreateOrder;

use App\Domain\Order\Entities\Order;
use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Order\Services\OrderPricingService;
use App\Domain\Shared\Events\DomainEventDispatcher;
use App\Domain\Order\Events\OrderCreated;

final class CreateOrderHandler
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private OrderPricingService $pricingService,
        private DomainEventDispatcher $eventDispatcher
    ) {}

    /**
     * Handles the creation of a new order from the provided command data.
     * Converts item data to OrderItem entities, creates an Order, calculates pricing,
     * saves the order, and dispatches an OrderCreated event.
     *
     * @param CreateOrderCommand $command The command containing order items and customer information
     * @return Order The newly created and saved order entity
     */
    public function handle(CreateOrderCommand $command): Order
    {
        // Convert request data to OrderItem entities
        $orderItems = [];
        foreach ($command->items as $itemData) {
            $orderItems[] = new \App\Domain\Order\Entities\OrderItem(
                $itemData['product_name'],
                $itemData['product_sku'], // Using the actual product SKU
                $itemData['quantity'],
                new \App\Application\DTOs\Order\MoneyDTO($itemData['unit_price']), // Use the provided unit price
                $itemData['product_name'] // Using product_name as description
            );
        }

        $order = new Order($orderItems, $command->customerName);

        // Use Domain Service for pricing calculations
        $finalPrice = $this->pricingService->calculateFinalPrice($order);

        $saved = $this->orders->save($order);

        $this->eventDispatcher->dispatch(new OrderCreated($saved));

        return $saved;
    }
}
