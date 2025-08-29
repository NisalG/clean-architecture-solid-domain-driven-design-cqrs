<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Domain\Order\ValueObjects\CustomerName;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="UpdateOrderRequest",
 *     type="object",
 *     required={"customer_name", "items"},
 *     @OA\Property(
 *         property="customer_name",
 *         type="string",
 *         example="John Doe",
 *         description="Name of the customer placing the order"
 *     ),
 *     @OA\Property(
 *         property="items",
 *         type="array",
 *         @OA\Items(
 *             type="object",
 *             required={"product_id", "quantity", "product_name"},
 *             @OA\Property(property="product_id", type="integer", example=123),
 *             @OA\Property(property="quantity", type="integer", example=1),
 *             @OA\Property(property="product_name", type="string", example="Sample Product")
 *         ),
 *         description="List of items in the order"
 *     )
 * )
 */
class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required'], // allow string or structured
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|min:1',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.product_name' => 'required|string|min:1|max:255',
        ];
    }

    public function getCustomerName(): CustomerName
    {
        $nameInput = $this->input('customer_name');
        if (is_array($nameInput)) {
            $first = trim((string)($nameInput['first_name'] ?? ''));
            $last = trim((string)($nameInput['last_name'] ?? ''));
            $full = trim($first . ' ' . $last);
            return CustomerName::fromString($full);
        }
        return CustomerName::fromString((string)$nameInput);
    }

    /**
     * Get the order items as OrderItem instances
     *
     * @return array Array of OrderItem instances
     */
    public function getOrderItems(): array
    {
        return array_map(function ($item) {
            return new \App\Domain\Order\Entities\OrderItem(
                $item['product_name'],
                (string)$item['product_id'],
                $item['quantity'],
                new \App\Application\DTOs\Order\MoneyDTO(0), // Price will be set by the pricing service
                $item['product_name'] // Using product_name as description
            );
        }, $this->input('items', []));
    }
}
