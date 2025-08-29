<?php

namespace App\Domain\Order\ValueObjects;

final class OrderStatus
{
      public const PENDING = 'pending';
      public const CONFIRMED = 'confirmed';
      public const SHIPPED = 'shipped';
      public const DELIVERED = 'delivered';
      public const CANCELLED = 'cancelled';

      private static array $validStatuses = [
            self::PENDING,
            self::CONFIRMED,
            self::SHIPPED,
            self::DELIVERED,
            self::CANCELLED,
      ];

      private function __construct(
            private readonly string $value
      ) {
            if (!in_array($this->value, self::$validStatuses, true)) {
                  throw new \InvalidArgumentException(
                        sprintf(
                              'Invalid order status: %s. Valid statuses are: %s',
                              $this->value,
                              implode(', ', self::$validStatuses)
                        )
                  );
            }
      }

      /**
       * Creates an OrderStatus instance from a string value.
       *
       * @param string $value The status string value
       * @return self A new OrderStatus instance
       * @throws \InvalidArgumentException If the status value is invalid
       */
      public static function fromString(string $value): self
      {
            return new self($value);
      }

      /**
       * Creates a pending order status.
       *
       * @return self An OrderStatus instance with pending status
       */
      public static function pending(): self
      {
            return new self(self::PENDING);
      }

      /**
       * Creates a confirmed order status.
       *
       * @return self An OrderStatus instance with confirmed status
       */
      public static function confirmed(): self
      {
            return new self(self::CONFIRMED);
      }

      /**
       * Creates a shipped order status.
       *
       * @return self An OrderStatus instance with shipped status
       */
      public static function shipped(): self
      {
            return new self(self::SHIPPED);
      }

      /**
       * Creates a delivered order status.
       *
       * @return self An OrderStatus instance with delivered status
       */
      public static function delivered(): self
      {
            return new self(self::DELIVERED);
      }

      /**
       * Creates a cancelled order status.
       *
       * @return self An OrderStatus instance with cancelled status
       */
      public static function cancelled(): self
      {
            return new self(self::CANCELLED);
      }

      /**
       * Gets the string value of this order status.
       *
       * @return string The status value (e.g., 'pending', 'confirmed')
       */
      public function getValue(): string
      {
            return $this->value;
      }

      /**
       * Checks if this order status is pending.
       *
       * @return bool True if status is pending, false otherwise
       */
      public function isPending(): bool
      {
            return $this->value === self::PENDING;
      }

      /**
       * Checks if this order status is confirmed.
       *
       * @return bool True if status is confirmed, false otherwise
       */
      public function isConfirmed(): bool
      {
            return $this->value === self::CONFIRMED;
      }

      /**
       * Checks if this order status is shipped.
       *
       * @return bool True if status is shipped, false otherwise
       */
      public function isShipped(): bool
      {
            return $this->value === self::SHIPPED;
      }

      /**
       * Checks if this order status is delivered.
       *
       * @return bool True if status is delivered, false otherwise
       */
      public function isDelivered(): bool
      {
            return $this->value === self::DELIVERED;
      }

      /**
       * Checks if this order status is cancelled.
       *
       * @return bool True if status is cancelled, false otherwise
       */
      public function isCancelled(): bool
      {
            return $this->value === self::CANCELLED;
      }

      /**
       * Checks if this order status is completed (delivered).
       *
       * @return bool True if status is delivered (completed), false otherwise
       */
      public function isCompleted(): bool
      {
            return $this->value === self::DELIVERED;
      }

      /**
       * Checks if this order status can transition to another status.
       * Implements business rules for valid status transitions.
       *
       * @param OrderStatus $newStatus The status to transition to
       * @return bool True if the transition is valid, false otherwise
       */
      public function canTransitionTo(OrderStatus $newStatus): bool
      {
            $transitions = [
                  self::PENDING => [self::CONFIRMED, self::CANCELLED],
                  self::CONFIRMED => [self::SHIPPED, self::CANCELLED],
                  self::SHIPPED => [self::DELIVERED],
                  self::DELIVERED => [],
                  self::CANCELLED => [],
            ];

            return in_array($newStatus->getValue(), $transitions[$this->value] ?? [], true);
      }

      /**
       * Checks if this order status is equal to another order status.
       *
       * @param OrderStatus $other The other order status to compare with
       * @return bool True if the statuses are equal, false otherwise
       */
      public function equals(OrderStatus $other): bool
      {
            return $this->value === $other->value;
      }

      /**
       * Converts the order status to a string representation.
       *
       * @return string The status value as a string
       */
      public function __toString(): string
      {
            return $this->value;
      }
}