<?php

namespace App\Domain\Order\Entities;

use App\Application\DTOs\Order\MoneyDTO;
use App\Domain\Order\ValueObjects\OrderItemId;

final class OrderItem
{
    private OrderItemId $id;
    private string $productName;
    private string $productSku;
    private int $quantity;
    private MoneyDTO $unitPrice;
    private ?string $description;

    public function __construct(
        string $productName,
        string $productSku,
        int $quantity,
        MoneyDTO $unitPrice,
        ?string $description = null,
        ?OrderItemId $id = null
    ) {
        if (empty(trim($productName))) {
            throw new \InvalidArgumentException('Product name cannot be empty');
        }

        if (empty(trim($productSku))) {
            throw new \InvalidArgumentException('Product SKU cannot be empty');
        }

        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero');
        }

        $this->productName = trim($productName);
        $this->productSku = trim($productSku);
        $this->quantity = $quantity;
        $this->unitPrice = $unitPrice;
        $this->description = $description ? trim($description) : null;
        $this->id = $id ?? OrderItemId::generate();
    }

    /**
     * Gets the unique identifier for this order item.
     *
     * @return OrderItemId The order item's unique identifier
     */
    public function getId(): OrderItemId
    {
        return $this->id;
    }

    /**
     * Gets the product name for this order item.
     *
     * @return string The product name
     */
    public function getProductName(): string
    {
        return $this->productName;
    }

    /**
     * Gets the product SKU (Stock Keeping Unit) for this order item.
     *
     * @return string The product SKU
     */
    public function getProductSku(): string
    {
        return $this->productSku;
    }

    /**
     * Gets the product identifier (using SKU as the product ID).
     *
     * @return string The product identifier
     */
    public function getProductId(): string
    {
        return $this->productSku;
    }

    /**
     * Gets the quantity of this order item.
     *
     * @return int The quantity ordered
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * Gets the unit price for this order item.
     *
     * @return MoneyDTO The price per unit
     */
    public function getUnitPrice(): MoneyDTO
    {
        return $this->unitPrice;
    }

    /**
     * Gets the optional description for this order item.
     *
     * @return string|null The item description, or null if none provided
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Calculates the total price for this order item (unit price × quantity).
     *
     * @return MoneyDTO The total price for this item
     */
    public function getTotalPrice(): MoneyDTO
    {
        return $this->unitPrice->multiply($this->quantity);
    }

    /**
     * Updates the quantity of this order item.
     *
     * @param int $newQuantity The new quantity (must be greater than 0)
     * @throws \InvalidArgumentException If quantity is not greater than zero
     */
    public function updateQuantity(int $newQuantity): void
    {
        if ($newQuantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero');
        }
        $this->quantity = $newQuantity;
    }

    /**
     * Updates the unit price of this order item.
     *
     * @param MoneyDTO $newUnitPrice The new unit price
     */
    public function updateUnitPrice(MoneyDTO $newUnitPrice): void
    {
        $this->unitPrice = $newUnitPrice;
    }

    /**
     * Updates the description of this order item.
     *
     * @param string|null $newDescription The new description, or null to clear it
     */
    public function updateDescription(?string $newDescription): void
    {
        $this->description = $newDescription ? trim($newDescription) : null;
    }

    /**
     * Converts the order item to an array representation.
     *
     * @return array The order item data as an associative array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->getValue(),
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'quantity' => $this->quantity,
            'unit_price' => $this->unitPrice->toArray(),
            'total_price' => $this->getTotalPrice()->toArray(),
            'description' => $this->description,
        ];
    }

    /**
     * Checks if this order item is equal to another order item based on their IDs.
     *
     * @param OrderItem $other The other order item to compare with
     * @return bool True if the items have the same ID, false otherwise
     */
    public function equals(OrderItem $other): bool
    {
        return $this->id->equals($other->id);
    }
}
