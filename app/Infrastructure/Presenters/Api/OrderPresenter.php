<?php

namespace App\Infrastructure\Presenters\Api;

use App\Domain\Order\Entities\Order;
use App\Infrastructure\Presenters\PresenterInterface;

/**
 * Order Presenter for API responses
 * Part of Infrastructure layer - handles output formatting
 * Converts domain objects to API-specific response format
 */
final class OrderPresenter implements PresenterInterface
{
    /**
     * Presents order data in API-specific format.
     * Handles both single orders and collections of orders.
     *
     * @param mixed $data The order data (Order entity or array of Orders)
     * @return array The formatted data for API response
     * @throws \InvalidArgumentException If data is not an Order or array of Orders
     */
    public function present(mixed $data): array
    {
        if ($data instanceof Order) {
            return $this->presentSingle($data);
        }

        if (is_array($data)) {
            return $this->presentCollection($data);
        }

        throw new \InvalidArgumentException('OrderPresenter can only present Order entities or arrays of Orders');
    }

    /**
     * Presents a single order with detailed formatting including customer, items, and pricing.
     *
     * @param Order $order The order entity to present
     * @return array The formatted order data
     */
    private function presentSingle(Order $order): array
    {
        return [
            'id' => $order->getId()->getValue(),
            'customer' => [
                'name' => $order->getCustomerName()->getValue(),
                'first_name' => $order->getCustomerName()->getFirstName(),
                'last_name' => $order->getCustomerName()->getLastName(),
                'initials' => $order->getCustomerName()->getInitials(),
            ],
            'items' => $this->presentItems($order->getItems()),
            'pricing' => [
                'total' => $order->totalPrice()->toArray(),
                'formatted_total' => $order->totalPrice()->format(),
                'currency' => $order->totalPrice()->getCurrency(),
            ],
            'status' => [
                'code' => $order->getStatus()->getValue(),
                'label' => $this->getStatusLabel($order->getStatus()->getValue()),
            ],
            'summary' => [
                'item_count' => $order->getItemCount(),
                'total_amount' => $order->totalPrice()->getAmount(),
            ]
        ];
    }

    /**
     * Presents a collection of orders with metadata summary.
     *
     * @param array $orders Array of Order entities
     * @return array The formatted collection with orders and metadata
     */
    private function presentCollection(array $orders): array
    {
        return [
            'orders' => array_map([$this, 'presentSingle'], $orders),
            'meta' => [
                'count' => count($orders),
                'total_value' => $this->calculateTotalValue($orders),
            ]
        ];
    }

    /**
     * Presents order items with detailed product and pricing information.
     *
     * @param array $items Array of OrderItem entities
     * @return array The formatted items data
     */
    private function presentItems(array $items): array
    {
        return array_map(function ($item) {
            return [
                'id' => $item->getId()->getValue(),
                'product' => [
                    'name' => $item->getProductName(),
                    'sku' => $item->getProductSku(),
                    'description' => $item->getDescription(),
                ],
                'quantity' => $item->getQuantity(),
                'pricing' => [
                    'unit_price' => $item->getUnitPrice()->toArray(),
                    'total_price' => $item->getTotalPrice()->toArray(),
                    'formatted_unit_price' => $item->getUnitPrice()->format(),
                    'formatted_total_price' => $item->getTotalPrice()->format(),
                ]
            ];
        }, $items);
    }

    /**
     * Converts status codes to human-readable labels.
     *
     * @param string $status The order status code
     * @return string The human-readable status label
     */
    private function getStatusLabel(string $status): string
    {
        return match($status) {
            'pending' => 'Pending Confirmation',
            'confirmed' => 'Order Confirmed',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst($status)
        };
    }

    /**
     * Calculates the total monetary value of a collection of orders.
     *
     * @param array $orders Array of Order entities
     * @return float The sum of all order totals
     */
    private function calculateTotalValue(array $orders): float
    {
        return array_reduce($orders, function ($total, Order $order) {
            return $total + $order->totalPrice()->getAmount();
        }, 0.0);
    }
}
