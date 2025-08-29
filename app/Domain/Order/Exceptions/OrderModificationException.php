<?php

namespace App\Domain\Order\Exceptions;

use Exception;

class OrderModificationException extends Exception 
{
    public const INVALID_ITEMS = 1001;
    public const INVALID_ITEM_INSTANCE = 1002;
    public const INVALID_ORDER_STATUS = 1003;
    public const UNAUTHORIZED_MODIFICATION = 1004;
    public const INVALID_AMOUNT = 1005;
    public const INVALID_CUSTOMER = 1006;
    public const ORDER_ALREADY_COMPLETED = 1007;
    public const ORDER_ALREADY_CANCELLED = 1008;
    public const INVALID_ITEM_QUANTITY = 1009;
    public const INSUFFICIENT_STOCK = 1010;

    private array $context = [];

    /**
     * Context support for additional error details
     * A factory method withContext() to create exceptions with context
     */
    public static function withContext(string $message, int $code, array $context = []): self
    {
        $exception = new self($message, $code);
        $exception->context = $context;
        return $exception;
    }

    /**
     * Gets the additional context data associated with this exception.
     *
     * @return array The context data providing additional error details
     */
    public function getContext(): array
    {
        return $this->context;
    }
}
