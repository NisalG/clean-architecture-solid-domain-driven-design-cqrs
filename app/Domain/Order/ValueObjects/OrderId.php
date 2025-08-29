<?php

namespace App\Domain\Order\ValueObjects;

final class OrderId
{
      private function __construct(
            private readonly ?int $value
      ) {
            if ($this->value !== null && $this->value <= 0) {
                  throw new \InvalidArgumentException('Order ID must be positive or null');
            }
      }

      /**
       * Creates an OrderId instance from an integer value.
       *
       * @param int|null $value The order ID value, or null for new orders
       * @return self A new OrderId instance
       * @throws \InvalidArgumentException If the value is not positive
       */
      public static function fromInt(?int $value): self
      {
            return new self($value);
      }

      /**
       * Generates a new OrderId for orders that haven't been persisted yet.
       *
       * @return self A new OrderId instance with null value
       */
      public static function generate(): self
      {
            return new self(null);
      }

      /**
       * Gets the order ID value.
       *
       * @return int|null The order ID, or null if not yet persisted
       */
      public function getValue(): ?int
      {
            return $this->value;
      }

      /**
       * Checks if the order ID is null (not yet persisted).
       *
       * @return bool True if the ID is null, false otherwise
       */
      public function isNull(): bool
      {
            return $this->value === null;
      }

      /**
       * Checks if the order ID is not null (has been persisted).
       *
       * @return bool True if the ID is not null, false otherwise
       */
      public function isNotNull(): bool
      {
            return $this->value !== null;
      }

      /**
       * Checks if this order ID is equal to another order ID.
       *
       * @param OrderId $other The other order ID to compare with
       * @return bool True if the IDs are equal, false otherwise
       */
      public function equals(OrderId $other): bool
      {
            return $this->value === $other->value;
      }

      /**
       * Converts the order ID to a string representation.
       *
       * @return string The order ID as a string
       */
      public function __toString(): string
      {
            return (string) $this->value;
      }
}