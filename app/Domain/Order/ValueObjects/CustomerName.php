<?php

namespace App\Domain\Order\ValueObjects;

final class CustomerName
{
      private function __construct(
            private readonly string $value
      ) {
            $this->validate($this->value);
      }

      /**
       * Creates a CustomerName instance from a string value.
       *
       * @param string $value The customer name string
       * @return self A new CustomerName instance
       * @throws \InvalidArgumentException If the value is invalid
       */
      public static function fromString(string $value): self
      {
            return new self($value);
      }

      /**
       * Gets the full customer name value.
       *
       * @return string The complete customer name
       */
      public function getValue(): string
      {
            return $this->value;
      }

      /**
       * Extracts and returns the first name from the full customer name.
       *
       * @return string The first name, or empty string if not available
       */
      public function getFirstName(): string
      {
            $parts = explode(' ', trim($this->value));
            return $parts[0] ?? '';
      }

      /**
       * Extracts and returns the last name(s) from the full customer name.
       *
       * @return string The last name(s), or empty string if not available
       */
      public function getLastName(): string
      {
            $parts = explode(' ', trim($this->value));
            return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
      }

      /**
       * Generates initials from the customer name (e.g., "John Doe" -> "J.D.").
       *
       * @return string The customer's initials with periods
       */
      public function getInitials(): string
      {
            $parts = explode(' ', trim($this->value));
            return implode('.', array_map(fn($part) => strtoupper(substr($part, 0, 1)), $parts)) . '.';
      }

      /**
       * Checks if this customer name is equal to another customer name.
       * Comparison is case-insensitive and ignores leading/trailing whitespace.
       *
       * @param CustomerName $other The other customer name to compare with
       * @return bool True if the names are equal, false otherwise
       */
      public function equals(CustomerName $other): bool
      {
            return strtolower(trim($this->value)) === strtolower(trim($other->value));
      }

      /**
       * Converts the customer name to a string representation.
       *
       * @return string The customer name as a string
       */
      public function __toString(): string
      {
            return $this->value;
      }

      /**
       * Validates the customer name according to business rules.
       *
       * @param string $value The customer name to validate
       * @throws \InvalidArgumentException If the name violates any validation rules
       */
      private function validate(string $value): void
      {
            $trimmed = trim($value);

            if (empty($trimmed)) {
                  throw new \InvalidArgumentException('Customer name cannot be empty');
            }

            if (strlen($trimmed) < 2) {
                  throw new \InvalidArgumentException('Customer name must be at least 2 characters long');
            }

            if (strlen($trimmed) > 100) {
                  throw new \InvalidArgumentException('Customer name cannot exceed 100 characters');
            }

            if (!preg_match('/^[a-zA-Z\s\'-]+$/', $trimmed)) {
                  throw new \InvalidArgumentException('Customer name can only contain letters, spaces, hyphens, and apostrophes');
            }
      }
}