<?php

namespace App\Infrastructure\Repositories\Order;

use App\Application\DTOs\Order\MoneyDTO;
use App\Models\Order as EloquentOrder;
use App\Domain\Order\Entities\Order as DomainOrder;
use App\Domain\Order\Repositories\OrderRepositoryInterface;
use App\Domain\Order\ValueObjects\OrderId;
use App\Domain\Order\ValueObjects\CustomerName;
use App\Domain\Order\ValueObjects\OrderStatus;

final class EloquentOrderRepository implements OrderRepositoryInterface
{
    /**
     * Saves a domain order entity to the database using Eloquent ORM.
     * Handles both creation and updates by checking if the order has an existing ID.
     *
     * @param DomainOrder $order The domain order entity to save
     * @return DomainOrder The saved order with updated ID if it was newly created
     */
    public function save(DomainOrder $order): DomainOrder
    {
        if ($order->getId()->isNotNull()) {
            $elo = EloquentOrder::find($order->getId()->getValue());
            if (!$elo) {
                // treat as create if not found
                $elo = new EloquentOrder();
            }
        } else {
            $elo = new EloquentOrder();
        }

        $elo->customer_name = $order->getCustomerName()->getValue();
        $elo->items = array_map(fn($item) => $item->toArray(), $order->getItems());
        $elo->total_price = $order->totalPrice()->getAmount();
        $elo->status = $order->getStatus()->getValue();
        $elo->save();

        $order->setId(OrderId::fromInt($elo->id));
        return $order;
    }

    /**
     * Finds and returns a domain order entity by its ID.
     * Converts Eloquent model data back to domain entities.
     *
     * @param OrderId $id The order ID to search for
     * @return DomainOrder|null The domain order if found, null otherwise
     */
    public function findById(OrderId $id): ?DomainOrder
    {
        $elo = EloquentOrder::find($id->getValue());
        if (!$elo) return null;

        // Convert stored items back to OrderItem entities
        $orderItems = [];
        foreach ($elo->items as $itemData) {
            $orderItems[] = new \App\Domain\Order\Entities\OrderItem(
                $itemData['product_name'],
                $itemData['product_sku'],
                $itemData['quantity'],
                new MoneyDTO($itemData['unit_price']['amount'], $itemData['unit_price']['currency']),
                $itemData['description'] ?? null,
                \App\Domain\Order\ValueObjects\OrderItemId::fromString($itemData['id'])
            );
        }

        return new DomainOrder(
            $orderItems,
            CustomerName::fromString($elo->customer_name),
            OrderStatus::fromString($elo->status),
            OrderId::fromInt($elo->id)
        );
    }

    /**
     * Deletes an order from the database by its ID.
     *
     * @param OrderId $id The order ID to delete
     * @return bool True if the order was found and deleted, false otherwise
     */
    public function deleteById(OrderId $id): bool
    {
        $elo = EloquentOrder::find($id->getValue());
        if (!$elo) return false;
        return (bool)$elo->delete();
    }

    /**
     * Retrieves a paginated list of orders from the database.
     * Converts Eloquent models back to domain entities and returns them as arrays.
     *
     * @param int $perPage Number of orders per page (default: 15)
     * @param int $page The page number to retrieve (default: 1)
     * @return array Array of order data converted to arrays
     */
    public function list(int $perPage = 15, int $page = 1): array
    {
        $skip = ($page - 1) * $perPage;
        $el = EloquentOrder::query()->orderBy('id', 'desc')->skip($skip)->take($perPage)->get();
        return $el->map(function ($e) {
            // Convert stored items back to OrderItem entities
            $orderItems = [];
            foreach ($e->items as $itemData) {
                $orderItems[] = new \App\Domain\Order\Entities\OrderItem(
                    $itemData['product_name'],
                    $itemData['product_sku'],
                    $itemData['quantity'],
                    new MoneyDTO($itemData['unit_price']['amount'], $itemData['unit_price']['currency']),
                    $itemData['description'] ?? null,
                    \App\Domain\Order\ValueObjects\OrderItemId::fromString($itemData['id'])
                );
            }

            $order = new DomainOrder(
                $orderItems,
                CustomerName::fromString($e->customer_name),
                OrderStatus::fromString($e->status),
                OrderId::fromInt($e->id)
            );
            return $order->toArray();
        })->all();
    }

    /**
     * Finds orders within a specific total price range.
     * Converts Eloquent models back to domain entities and returns them as arrays.
     *
     * @param MoneyDTO $minPrice The minimum total price
     * @param MoneyDTO $maxPrice The maximum total price
     * @return array Array of orders within the price range, converted to arrays
     */
    public function findByTotalPriceRange(MoneyDTO $minPrice, MoneyDTO $maxPrice): array
    {
        return EloquentOrder::whereBetween('total_price', [$minPrice->getAmount(), $maxPrice->getAmount()])
            ->get()
            ->map(function ($e) {
                // Convert stored items back to OrderItem entities
                $orderItems = [];
                foreach ($e->items as $itemData) {
                    $orderItems[] = new \App\Domain\Order\Entities\OrderItem(
                        $itemData['product_name'],
                        $itemData['product_sku'],
                        $itemData['quantity'],
                        new MoneyDTO($itemData['unit_price']['amount'], $itemData['unit_price']['currency']),
                        $itemData['description'] ?? null,
                        \App\Domain\Order\ValueObjects\OrderItemId::fromString($itemData['id'])
                    );
                }

                $order = new DomainOrder(
                    $orderItems,
                    CustomerName::fromString($e->customer_name),
                    OrderStatus::fromString($e->status),
                    OrderId::fromInt($e->id)
                );
                return $order->toArray();
            })
            ->all();
    }
}
