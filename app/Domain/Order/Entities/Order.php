<?php

namespace App\Domain\Order\Entities;

use App\Application\DTOs\Order\MoneyDTO;
use App\Domain\Order\Entities\OrderItem;
use App\Domain\Order\Exceptions\OrderModificationException;
use App\Domain\Order\ValueObjects\OrderId;
use App\Domain\Order\ValueObjects\OrderItemId;
use App\Domain\Order\ValueObjects\CustomerName;
use App\Domain\Order\ValueObjects\OrderStatus;

class Order
{
    private OrderId $id;
    private CustomerName $customerName;
    /** @var OrderItem[] */
    private array $items = [];
    private OrderStatus $status;

    public function __construct(
        array $items,
        CustomerName $customerName,
        ?OrderStatus $status = null,
        ?OrderId $id = null
    ) {
        $this->validateItems($items);
        $this->validateCustomer($customerName);

        $this->items = $items;
        $this->customerName = $customerName;
        $this->status = $status ?? OrderStatus::pending();
        $this->id = $id ?? OrderId::generate();
    }

    /**
     * Validates the order items
     * @throws OrderModificationException
     */
    private function validateItems(array $items): void
    {
        if (empty($items)) {
            throw OrderModificationException::withContext(
                'Order must contain at least one item.',
                OrderModificationException::INVALID_ITEMS,
                ['items' => $items]
            );
        }

        // Check for duplicate SKUs
        $skus = [];
        foreach ($items as $item) {
            if ($item instanceof OrderItem) {
                $sku = (string) $item->getProductSku(); // Ensure SKU is treated as string
                if (in_array($sku, $skus, true)) {
                    throw OrderModificationException::withContext(
                        'Duplicate product SKU found in order items.',
                        OrderModificationException::INVALID_ITEMS,
                        [
                            'duplicate_sku' => $sku, 
                            'all_skus' => $skus,
                            'item' => [
                                'product_name' => $item->getProductName(),
                                'quantity' => $item->getQuantity(),
                                'unit_price' => $item->getUnitPrice()
                            ]
                        ]
                    );
                }
                $skus[] = $sku;
            }
        }

        foreach ($items as $index => $item) {
            if (!$item instanceof OrderItem) {
                throw OrderModificationException::withContext(
                    'All order items must be valid OrderItem instances.',
                    OrderModificationException::INVALID_ITEM_INSTANCE,
                    [
                        'item_index' => $index,
                        'item_type' => is_object($item) ? get_class($item) : gettype($item)
                    ]
                );
            }

            if ($item->getQuantity() <= 0) {
                throw OrderModificationException::withContext(
                    'Item quantity must be greater than zero.',
                    OrderModificationException::INVALID_ITEM_QUANTITY,
                    [
                        'item_index' => $index,
                        'product_id' => $item->getProductId(),
                        'quantity' => $item->getQuantity()
                    ]
                );
            }
        }
    }

    /**
     * Validates the customer information
     * @throws OrderModificationException
     */
    private function validateCustomer(CustomerName $customerName): void
    {
        if (empty(trim($customerName->getValue()))) {
            throw OrderModificationException::withContext(
                'Customer name cannot be empty.',
                OrderModificationException::INVALID_CUSTOMER,
                ['customer_name' => $customerName->value()]
            );
        }
    }

    /**
     * Gets the unique identifier for this order.
     *
     * @return OrderId The order's unique identifier
     */
    public function getId(): OrderId
    {
        return $this->id;
    }

    /**
     * Sets the order's unique identifier.
     *
     * @param OrderId $id The new order ID
     */
    public function setId(OrderId $id): void
    {
        $this->id = $id;
    }

    /**
     * Gets the customer name associated with this order.
     *
     * @return CustomerName The customer's name
     */
    public function getCustomerName(): CustomerName
    {
        return $this->customerName;
    }
    
    /**
     * Gets the customer email address (placeholder implementation).
     * In a real application, this would fetch from a Customer entity.
     *
     * @return string The customer's email address
     */
    public function getCustomerEmail(): string
    {
        // In a real application, you would fetch this from a Customer entity
        // For now, we'll generate a placeholder email based on the customer name
        $name = strtolower(str_replace(' ', '.', (string)$this->getCustomerName()));
        return "{$name}@example.com";
    }

    /**
     * Updates the customer name
     * @throws OrderModificationException
     */
    public function setCustomerName(CustomerName $customerName): void
    {
        $this->validateCustomer($customerName);
        $this->customerName = $customerName;
    }

    /**
     * Gets all items in this order.
     *
     * @return OrderItem[] Array of order items
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Gets the current status of this order.
     *
     * @return OrderStatus The order's current status
     */
    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    /**
     * Updates the order status with validation
     * @throws OrderModificationException
     */
    public function updateStatus(OrderStatus $newStatus): void
    {
        if ($this->status->isCompleted()) {
            throw OrderModificationException::withContext(
                'Cannot update status of a completed order.',
                OrderModificationException::ORDER_ALREADY_COMPLETED,
                [
                    'current_status' => $this->status->getValue(),
                    'attempted_status' => $newStatus->getValue()
                ]
            );
        }

        if ($this->status->isCancelled()) {
            throw OrderModificationException::withContext(
                'Cannot update status of a cancelled order.',
                OrderModificationException::ORDER_ALREADY_CANCELLED,
                ['status' => $this->status->getValue()]
            );
        }

        if (!$this->status->canTransitionTo($newStatus)) {
            throw OrderModificationException::withContext(
                "Cannot transition from status '{$this->status->getValue()}' to '{$newStatus->getValue()}'",
                OrderModificationException::INVALID_ORDER_STATUS,
                [
                    'current_status' => $this->status->getValue(),
                    'attempted_status' => $newStatus->getValue()
                ]
            );
        }
        
        $this->status = $newStatus;
    }

    /**
     * Calculates the total price of all items in the order.
     *
     * @return MoneyDTO The total price of the order
     */
    public function totalPrice(): MoneyDTO
    {
        $total = new MoneyDTO(0);
        foreach ($this->items as $item) {
            $total = $total->add($item->getTotalPrice());
        }
        return $total;
    }

    /**
     * Updates all items in the order
     * @throws OrderModificationException
     */
    public function updateItems(array $items): void
    {
        $this->validateItems($items);
        $this->items = $items;
    }

    /**
     * Adds an item to the order
     * @throws OrderModificationException
     */
    public function addItem(OrderItem $item): void
    {
        if ($this->status->isCompleted() || $this->status->isCancelled()) {
            throw OrderModificationException::withContext(
                'Cannot add items to a completed or cancelled order.',
                OrderModificationException::UNAUTHORIZED_MODIFICATION,
                ['status' => $this->status->getValue()]
            );
        }

        if ($item->getQuantity() <= 0) {
            throw OrderModificationException::withContext(
                'Item quantity must be greater than zero.',
                OrderModificationException::INVALID_ITEM_QUANTITY,
                [
                    'product_id' => $item->getProductId(),
                    'quantity' => $item->getQuantity()
                ]
            );
        }

        $this->items[] = $item;
    }

    /**
     * Removes an item from the order
     * @throws OrderModificationException
     */
    public function removeItem(OrderItemId $itemId): void
    {
        if ($this->status->isCompleted() || $this->status->isCancelled()) {
            throw OrderModificationException::withContext(
                'Cannot remove items from a completed or cancelled order.',
                OrderModificationException::UNAUTHORIZED_MODIFICATION,
                ['status' => $this->status->getValue()]
            );
        }

        $initialCount = count($this->items);
        $this->items = array_filter($this->items, function (OrderItem $item) use ($itemId) {
            return !$item->getId()->equals($itemId);
        });

        if ($initialCount === count($this->items)) {
            throw OrderModificationException::withContext(
                'Item not found in order.',
                OrderModificationException::INVALID_ITEM_INSTANCE,
                ['item_id' => $itemId->getValue()]
            );
        }

        if (empty($this->items)) {
            throw OrderModificationException::withContext(
                'Cannot remove all items from an order.',
                OrderModificationException::INVALID_ITEMS,
                ['current_item_count' => 1]
            );
        }
    }

    /**
     * Finds an order item by its ID.
     *
     * @param OrderItemId $itemId The ID of the item to find
     * @return OrderItem|null The order item if found, null otherwise
     */
    public function findItem(OrderItemId $itemId): ?OrderItem
    {
        foreach ($this->items as $item) {
            if ($item->getId()->equals($itemId)) {
                return $item;
            }
        }
        return null;
    }

    /**
     * Gets the total number of items in the order.
     *
     * @return int The number of items in the order
     */
    public function getItemCount(): int
    {
        return count($this->items);
    }

    /**
     * Converts the order to an array representation.
     *
     * @return array The order data as an associative array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->getValue(),
            'customer_name' => $this->customerName->getValue(),
            'customer_first_name' => $this->customerName->getFirstName(),
            'customer_last_name' => $this->customerName->getLastName(),
            'customer_initials' => $this->customerName->getInitials(),
            'items' => array_map(fn(OrderItem $item) => $item->toArray(), $this->items),
            'total_price' => $this->totalPrice()->toArray(),
            'status' => $this->status->getValue(),
        ];
    }
}
