<?php

namespace App\Application\DTOs\Order;

final class MoneyDTO
{
    public function __construct(
        private float $amount,
        private string $currency = 'USD'
    ) {
        if ($this->amount < 0) {
            throw new \InvalidArgumentException('Amount cannot be negative');
        }
    }

    /**
     * Gets the monetary amount value.
     *
     * @return float The amount value
     */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /**
     * Gets the currency code.
     *
     * @return string The currency code (e.g., 'USD')
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * Adds another MoneyDTO to this one, creating a new MoneyDTO instance.
     * Both amounts must have the same currency.
     *
     * @param MoneyDTO $other The money amount to add
     * @return self A new MoneyDTO instance with the sum
     * @throws \InvalidArgumentException If currencies don't match
     */
    public function add(MoneyDTO $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new \InvalidArgumentException('Cannot add money with different currencies');
        }
        return new self($this->amount + $other->amount, $this->currency);
    }

    /**
     * Subtracts another MoneyDTO from this one, creating a new MoneyDTO instance.
     * Both amounts must have the same currency and the result cannot be negative.
     *
     * @param MoneyDTO $other The money amount to subtract
     * @return self A new MoneyDTO instance with the difference
     * @throws \InvalidArgumentException If currencies don't match or result would be negative
     */
    public function subtract(MoneyDTO $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new \InvalidArgumentException('Cannot subtract money with different currencies');
        }
        $result = $this->amount - $other->amount;
        if ($result < 0) {
            throw new \InvalidArgumentException('Result cannot be negative');
        }
        return new self($result, $this->currency);
    }

    /**
     * Multiplies the money amount by a factor, creating a new MoneyDTO instance.
     * The multiplication factor cannot be negative.
     *
     * @param float $factor The multiplication factor
     * @return self A new MoneyDTO instance with the multiplied amount
     * @throws \InvalidArgumentException If the factor is negative
     */
    public function multiply(float $factor): self
    {
        if ($factor < 0) {
            throw new \InvalidArgumentException('Multiplication factor cannot be negative');
        }
        return new self($this->amount * $factor, $this->currency);
    }

    /**
     * Formats the money amount as a human-readable string with currency.
     *
     * @return string The formatted money string (e.g., "USD 123.45")
     */
    public function format(): string
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    /**
     * Converts the money object to an array representation.
     *
     * @return array An array containing amount, currency, and formatted string
     */
    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
            'formatted' => $this->format()
        ];
    }
}
