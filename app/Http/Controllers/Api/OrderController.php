<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Application\Commands\Order\CreateOrder\CreateOrderCommand;
use App\Application\Commands\Order\CreateOrder\CreateOrderHandler;
use App\Application\Queries\Order\GetOrder\GetOrderHandler;
use App\Application\Commands\Order\UpdateOrder\UpdateOrderCommand;
use App\Application\Commands\Order\UpdateOrder\UpdateOrderHandler;
use App\Application\Commands\Order\DeleteOrder\DeleteOrderCommand;
use App\Application\Commands\Order\DeleteOrder\DeleteOrderHandler;
use App\Application\DTOs\Order\MoneyDTO;
use App\Application\Queries\Order\ListOrders\ListOrdersHandler;
use App\Application\Queries\Order\GetOrderPricing\GetOrderPricingHandler;
use App\Application\Queries\Order\GetOrderPricing\GetOrderPricingQuery;
use App\Infrastructure\Services\Order\PaymentService;
use App\Models\Order;
use App\Domain\Order\ValueObjects\OrderId;
use App\Domain\Order\ValueObjects\CustomerName;
use Illuminate\Http\Request;
use App\Infrastructure\Presenters\Api\OrderPresenter;
use App\Infrastructure\Presenters\Api\ResponsePresenter;
use OpenApi\Annotations as OA;
use App\Application\Queries\Order\GetOrder\GetOrderQuery;
use App\Application\Queries\Order\ListOrders\ListOrdersQuery;

class OrderController extends Controller
{
    public function __construct(
        private CreateOrderHandler $createHandler,
        private GetOrderHandler $getHandler,
        private UpdateOrderHandler $updateHandler,
        private DeleteOrderHandler $deleteHandler,
        private ListOrdersHandler $listHandler,
        private GetOrderPricingHandler $pricingHandler,
        private ?PaymentService $paymentService = null,
        private OrderPresenter $orderPresenter,
        private ResponsePresenter $responsePresenter,
    ) {}

    /**
     * @OA\Post(
     *     path="/api/orders",
     *     operationId="storeOrder",
     *     tags={"Orders"},
     *     summary="Create a new order",
     *     description="Creates a new order with items and customer name.",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Order details",
     *         @OA\JsonContent(ref="#/components/schemas/CreateOrderRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Order created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", ref="#/components/schemas/Order"),
     *             @OA\Property(property="message", type="string", example="Order created successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function store(CreateOrderRequest $req)
    {
        // $cmd = new CreateOrderCommand($req->input('items'), $req->getCustomerName());
        // $res = $this->createHandler->handle($cmd);
        // return response()->json($res->toArray(), 201);

        try {
            $cmd = new CreateOrderCommand($req->input('items'), $req->getCustomerName());
            $order = $this->createHandler->handle($cmd);
            
            $presentedOrder = $this->orderPresenter->present($order);
            $response = $this->responsePresenter->presentSuccess(
                $presentedOrder,
                'Order created successfully'
            );
            
            return response()->json($response, 201);
        } catch (\Exception $e) {
            $errorResponse = $this->responsePresenter->presentError('Failed to create order: ' . $e->getMessage());
            return response()->json($errorResponse, 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/orders/{id}",
     *     operationId="getOrderById",
     *     tags={"Orders"},
     *     summary="Get a single order by ID",
     *     description="Returns a single order by its ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the order to retrieve",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", ref="#/components/schemas/Order")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Order not found")
     *         )
     *     )
     * )
     */
    // public function show(
    //     int $id,
    //     \App\Application\Queries\Order\GetOrder\GetOrderHandler $getHandler
    // ) {
    //     $order = $getHandler->handle(
    //         new \App\Application\Queries\Order\GetOrder\GetOrderQuery(
    //             \App\Domain\Order\ValueObjects\OrderId::fromInt($id)
    //         )
    //     );

    //     if (!$order) {
    //         return response()->json(['message' => 'Order not found'], 404);
    //     }

    //     return response()->json(['data' => $order->toArray()]);
    // }

    public function show(int $id)
    {
        try {
            $orderId = OrderId::fromInt($id);
            $order = $this->getHandler->handle(new GetOrderQuery($orderId));
            
            if (!$order) {
                $errorResponse = $this->responsePresenter->presentNotFound('Order not found');
                return response()->json($errorResponse, 404);
            }
            
            $presentedData = $this->orderPresenter->present($order);
            $response = $this->responsePresenter->presentSuccess($presentedData, 'Order retrieved successfully');
            
            return response()->json($response);
        } catch (\Exception $e) {
            $errorResponse = $this->responsePresenter->presentError('Failed to retrieve order: ' . $e->getMessage());
            return response()->json($errorResponse, 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/orders",
     *     operationId="listOrders",
     *     tags={"Orders"},
     *     summary="List all orders",
     *     description="Returns a paginated list of all orders",
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Order")),
     *             @OA\Property(property="links", type="object",
     *                 @OA\Property(property="first", type="string", example="http://example.com/api/orders?page=1"),
     *                 @OA\Property(property="last", type="string", example="http://example.com/api/orders?page=5"),
     *                 @OA\Property(property="prev", type="string", nullable=true, example=null),
     *                 @OA\Property(property="next", type="string", nullable=true, example="http://example.com/api/orders?page=2")
     *             ),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="from", type="integer", example=1),
     *                 @OA\Property(property="last_page", type="integer", example=5),
     *                 @OA\Property(property="path", type="string", example="http://example.com/api/orders"),
     *                 @OA\Property(property="per_page", type="integer", example=15),
     *                 @OA\Property(property="to", type="integer", example=15),
     *                 @OA\Property(property="total", type="integer", example=75)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error"
     *     )
     * )
     */
    public function index()
    {
        try {
            $list = $this->listHandler->handle(new ListOrdersQuery(15, 1));
            return response()->json($list);
        } catch (\Exception $e) {
            $errorResponse = $this->responsePresenter->presentError('Failed to retrieve orders: ' . $e->getMessage());
            return response()->json($errorResponse, 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/orders/{id}",
     *     operationId="updateOrder",
     *     tags={"Orders"},
     *     summary="Update an existing order",
     *     description="Updates an order with new items and/or customer name",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the order to update",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         description="Order update details",
     *         @OA\JsonContent(
     *             ref="#/components/schemas/UpdateOrderRequest"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Order updated successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", ref="#/components/schemas/Order"),
     *             @OA\Property(property="message", type="string", example="Order updated successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Order not found")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function update(\App\Http\Requests\UpdateOrderRequest $req, int $id)
    {
        $orderId = OrderId::fromInt($id);
        $items = $req->getOrderItems();
        $customerName = $req->has('customer_name') ? CustomerName::fromString($req->input('customer_name')) : null;
        $cmd = new UpdateOrderCommand($orderId, $items, $customerName);
        $updated = $this->updateHandler->handle($cmd);
        if (!$updated) return response()->json(['message' => 'Not found'], 404);
        return response()->json($updated);
    }

    /**
     * @OA\Delete(
     *     path="/api/orders/{id}",
     *     operationId="deleteOrder",
     *     tags={"Orders"},
     *     summary="Delete an order",
     *     description="Deletes a specific order by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the order to delete",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Order deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="deleted", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Order deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Order not found")
     *         )
     *     )
     * )
     */
    public function destroy(int $id)
    {
        $orderId = OrderId::fromInt($id);
        $ok = $this->deleteHandler->handle(new DeleteOrderCommand($orderId));
        return response()->json(['deleted' => $ok]);
    }

    /**
     * @OA\Post(
     *     path="/api/orders/{orderId}/pay",
     *     operationId="processPayment",
     *     tags={"Orders"},
     *     summary="Process payment for an order",
     *     description="Handles payment processing for a specific order",
     *     @OA\Parameter(
     *         name="orderId",
     *         in="path",
     *         required=true,
     *         description="ID of the order to pay",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payment details",
     *         @OA\JsonContent(
     *             required={"amount", "payment_method"},
     *             @OA\Property(property="amount", type="number", format="float", example=100.50),
     *             @OA\Property(property="payment_method", type="string", example="credit_card", enum={"credit_card", "debit_card", "paypal", "bank_transfer"}),
     *             @OA\Property(property="card_details", type="object",
     *                 @OA\Property(property="card_number", type="string", example="4111111111111111"),
     *                 @OA\Property(property="expiry_date", type="string", example="12/25"),
     *                 @OA\Property(property="cvv", type="string", example="123")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Payment processed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="transaction_id", type="string", example="txn_1234567890"),
     *             @OA\Property(property="status", type="string", example="completed"),
     *             @OA\Property(property="amount", type="object",
     *                 @OA\Property(property="amount", type="number", example=100.50),
     *                 @OA\Property(property="currency", type="string", example="USD")
     *             ),
     *             @OA\Property(property="processed_at", type="string", format="date-time")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid payment method")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Order not found")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=503,
     *         description="Payment service not available",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Payment service is currently unavailable. Please try again later.")
     *         )
     *     )
     * )
     */
    public function processPayment(Request $request, int $orderId)
    {
        if (!$this->paymentService) {
            return response()->json(['error' => 'Payment service not available'], 503);
        }

        // Get the order from the repository to ensure we have a domain entity
        $order = $this->getHandler->handle(new GetOrderQuery(OrderId::fromInt($orderId)));
        
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $amount = new MoneyDTO($request->input('amount'));
        $paymentMethod = [
            'type' => $request->input('payment_method'),
            'details' => $request->input('card_details', [])
        ];

        $result = $this->paymentService->processPayment($order, $amount, $paymentMethod);

        return response()->json($result);
    }

    /**
     * Get order pricing with discounts using Domain Service
     * 
     * @OA\Get(
     *     path="/api/orders/{id}/pricing",
     *     operationId="getOrderPricing",
     *     tags={"Orders"},
     *     summary="Get order pricing",
     *     description="Calculates and returns the price of an order with any applicable discounts including volume and bulk item discounts.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the order to get pricing for",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="order_id", type="integer", example=123),
     *             @OA\Property(property="pricing", type="object",
     *                 @OA\Property(property="base_total", type="object",
     *                     @OA\Property(property="amount", type="number", format="float", example=100.00),
     *                     @OA\Property(property="currency", type="string", example="USD")
     *                 ),
     *                 @OA\Property(property="discounts", type="object",
     *                     @OA\Property(property="volume_discount", type="object",
     *                         @OA\Property(property="amount", type="number", format="float", example=10.00),
     *                         @OA\Property(property="currency", type="string", example="USD")
     *                     ),
     *                     @OA\Property(property="bulk_item_discount", type="object",
     *                         @OA\Property(property="amount", type="number", format="float", example=5.00),
     *                         @OA\Property(property="currency", type="string", example="USD")
     *                     ),
     *                     @OA\Property(property="total_discount", type="object",
     *                         @OA\Property(property="amount", type="number", format="float", example=15.00),
     *                         @OA\Property(property="currency", type="string", example="USD")
     *                     )
     *                 ),
     *                 @OA\Property(property="final_price", type="object",
     *                     @OA\Property(property="amount", type="number", format="float", example=85.00),
     *                     @OA\Property(property="currency", type="string", example="USD")
     *                 )
     *             ),
     *             @OA\Property(property="discount_rules", type="object",
     *                 @OA\Property(property="volume_discount", type="string", example="10% off for orders over $500, 15% off for orders over $1000"),
     *                 @OA\Property(property="bulk_item_discount", type="string", example="5% off when buying 5+ of the same item")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid order ID")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Order not found")
     *         )
     *     )
     * )
     */
    public function getPricing(int $id)
    {
        try {
            $orderId = OrderId::fromInt($id);
            $query = new GetOrderPricingQuery($orderId);
            
            $pricingResponse = $this->pricingHandler->handle($query);
            
            if (!$pricingResponse) {
                $errorResponse = $this->responsePresenter->presentNotFound('Order not found');
                return response()->json($errorResponse, 404);
            }

            $response = $this->responsePresenter->presentSuccess(
                $pricingResponse->toArray(), 
                'Order pricing calculated successfully'
            );
            
            return response()->json($response);
        } catch (\Exception $e) {
            $errorResponse = $this->responsePresenter->presentError('Failed to calculate pricing: ' . $e->getMessage());
            return response()->json($errorResponse, 500);
        }
    }
}