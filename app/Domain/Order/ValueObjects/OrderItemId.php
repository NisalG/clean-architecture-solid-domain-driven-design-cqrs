<?php

namespace App\Domain\Order\ValueObjects;

use Ramsey\Uuid\Uuid;

final class OrderItemId
{
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * Generates a new unique OrderItemId using UUID4.
     *
     * @return self A new OrderItemId instance with a unique UUID
     */
    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }

    /**
     * Creates an OrderItemId instance from a UUID string.
     *
     * @param string $value The UUID string value
     * @return self A new OrderItemId instance
     * @throws \InvalidArgumentException If the UUID format is invalid
     */
    public static function fromString(string $value): self
    {
        if (!Uuid::isValid($value)) {
            throw new \InvalidArgumentException('Invalid UUID format for OrderItemId');
        }
        return new self($value);
    }

    /**
     * Gets the UUID string value of this order item ID.
     *
     * @return string The UUID string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Checks if this order item ID is equal to another order item ID.
     *
     * @param OrderItemId $other The other order item ID to compare with
     * @return bool True if the IDs are equal, false otherwise
     */
    public function equals(OrderItemId $other): bool
    {
        return $this->value === $other->value;
    }

    /**
     * Converts the order item ID to a string representation.
     *
     * @return string The UUID string
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
