<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\OrderController;
use App\Http\Requests\CreateOrderRequest;

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::get('orders', [OrderController::class, 'index']);
Route::options('orders', function () {
    return response('', 204)
        ->header('Access-Control-Allow-Origin', 'http://localhost:3000')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
});
Route::post('orders', [OrderController::class, 'store']);

Route::middleware([\App\Http\Middleware\Cors::class])->group(function () {
    // Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
});

// Route::post('orders', function (Request $request) {
//     // Call the controller method directly
//     $controller = app()->make(OrderController::class);
//     $response = $controller->store(new CreateOrderRequest($request->all()));

//     // Add CORS headers
//     return $response
//         ->header('Access-Control-Allow-Origin', 'http://localhost:3000')
//         ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
//         ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
// });

Route::get('orders/{id}', [OrderController::class, 'show']);
Route::put('orders/{id}', [OrderController::class, 'update']);
Route::delete('orders/{id}', [OrderController::class, 'destroy']);

// Domain Service endpoints
Route::get('orders/{id}/pricing', [OrderController::class, 'getPricing']);
Route::post('orders/{orderId}/pay', [OrderController::class, 'processPayment']);


