<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Domain\Order\ValueObjects\CustomerName;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CreateOrderRequest",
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

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|min:2|max:100|regex:/^[a-zA-Z\s\'-]+$/u',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|min:1',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.product_name' => 'required|string|min:1|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.regex' => 'Customer name can only contain letters, spaces, hyphens, and apostrophes.',
        ];
    }

    public function getCustomerName(): CustomerName
    {
        return CustomerName::fromString($this->input('customer_name'));
    }
}
