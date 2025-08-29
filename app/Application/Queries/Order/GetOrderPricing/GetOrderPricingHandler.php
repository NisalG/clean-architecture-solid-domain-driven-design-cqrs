<?php

namespace App\Application\Queries\Order\GetOrderPricing;

use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Order\Services\OrderPricingService;

final class GetOrderPricingHandler
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private OrderPricingService $pricingService
    ) {}

    /**
     * Handles the calculation of detailed pricing information for an order.
     * Calculates base total, various discounts (volume and bulk item), and final price.
     *
     * @param GetOrderPricingQuery $query The query containing the order ID to calculate pricing for
     * @return GetOrderPricingResponse|null The pricing response with detailed breakdown, or null if order not found
     */
    public function handle(GetOrderPricingQuery $query): ?GetOrderPricingResponse
    {
        $order = $this->orderRepository->findById($query->orderId);
        
        if (!$order) {
            return null;
        }

        // Use Domain Service for complex pricing calculations
        $baseTotal = $order->totalPrice();
        $volumeDiscount = $this->pricingService->calculateVolumeDiscount($order);
        $bulkItemDiscount = $this->pricingService->calculateBulkItemDiscount($order);
        $totalDiscount = $volumeDiscount->add($bulkItemDiscount);
        $finalPrice = $this->pricingService->calculateFinalPrice($order);

        return new GetOrderPricingResponse(
            $order->getId()->getValue(),
            $baseTotal,
            $volumeDiscount,
            $bulkItemDiscount,
            $totalDiscount,
            $finalPrice
        );
    }
}
