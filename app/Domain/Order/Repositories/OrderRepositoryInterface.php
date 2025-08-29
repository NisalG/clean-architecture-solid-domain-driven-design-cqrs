<?php

namespace App\Domain\Order\Repositories;

use App\Application\DTOs\Order\MoneyDTO;
use App\Domain\Order\Entities\Order;
use App\Domain\Order\ValueObjects\OrderId;

interface OrderRepositoryInterface
{
    /**
     * Saves an order to the repository.
     *
     * @param Order $order The order to save
     * @return Order The saved order with updated ID if it was newly created
     */
    public function save(Order $order): Order;

    /**
     * Finds an order by its unique identifier.
     *
     * @param OrderId $id The order ID to search for
     * @return Order|null The order if found, null otherwise
     */
    public function findById(OrderId $id): ?Order;

    /**
     * Deletes an order by its unique identifier.
     *
     * @param OrderId $id The order ID to delete
     * @return bool True if the order was deleted, false otherwise
     */
    public function deleteById(OrderId $id): bool;

    /**
     * Retrieves a paginated list of orders.
     * Simple list - adjust to return paginator if you want
     *
     * @param int $perPage Number of orders per page
     * @param int $page The page number to retrieve
     * @return array Array of orders for the requested page
     */
    public function list(int $perPage = 15, int $page = 1): array;

    /**
     * Finds orders within a specific total price range.
     *
     * @param MoneyDTO $minPrice The minimum total price
     * @param MoneyDTO $maxPrice The maximum total price
     * @return array Array of orders within the price range
     */
    public function findByTotalPriceRange(MoneyDTO $minPrice, MoneyDTO $maxPrice): array;
}
