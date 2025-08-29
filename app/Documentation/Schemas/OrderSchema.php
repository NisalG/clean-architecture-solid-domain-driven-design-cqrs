<?php

namespace App\Documentation\Schemas;

use OpenApi\Annotations as OA;

/**
 * Order Schema
 */
class OrderSchema
{
    /**
     * @OA\Schema(
     *     schema="Order",
     *     type="object",
     *     description="Order information",
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="customer_name", type="string", example="John Doe"),
     *     @OA\Property(
     *         property="items",
     *         type="array",
     *         @OA\Items(ref="#/components/schemas/OrderItem")
     *     ),
     *     @OA\Property(property="status", type="string", example="pending"),
     *     @OA\Property(property="created_at", type="string", format="date-time"),
     *     @OA\Property(property="updated_at", type="string", format="date-time"),
     *     @OA\Property(
     *         property="total_amount",
     *         type="object",
     *         @OA\Property(property="amount", type="number", format="float", example=100.50),
     *         @OA\Property(property="currency", type="string", example="USD")
     *     )
     * )
     */
    public function order() {}
    
    /**
     * @OA\Schema(
     *     schema="OrderItem",
     *     type="object",
     *     description="Order item information",
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="product_id", type="integer", example=123),
     *     @OA\Property(property="product_name", type="string", example="Sample Product"),
     *     @OA\Property(property="quantity", type="integer", example=2),
     *     @OA\Property(property="unit_price", type="number", format="float", example=50.25),
     *     @OA\Property(property="description", type="string", nullable=true, example="Sample description")
     * )
     */
    public function orderItem() {}
}