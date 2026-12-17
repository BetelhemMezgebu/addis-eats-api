<?php
use App\Http\Controllers\Api\V1\RestaurantController;
use App\Http\Controllers\Api\V1\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AreasController;
use App\Http\Controllers\Api\V1\DishController;
use App\Http\Controllers\Api\V1\OrderStatusController;
use App\Http\Controllers\Api\V1\RestaurantDishController;
use App\Http\Controllers\Api\V1\AuthController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('v1.')->prefix('v1')->group(function () {
 Route::get('/dishes/popular', function () {
        return 'Popular dishes';
    });
    Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
    Route::get('/restaurants', [RestaurantController::class, 'index']);
    Route::get('/restaurant', [RestaurantDishController::class, 'index']);
    
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('orders', OrderController::class)
    ->middleware('auth:sanctum');
    Route::apiResource('dishes', DishController::class)
    ->except(['show', 'update', 'destroy'])
    ->whereNumber('dish');

Route::get('/dishes/{dish}', [DishController::class, 'show'])
    ->whereNumber('dish')
    ->name('dishes.show');

Route::match(['put', 'patch'], '/dishes/{dish}', [DishController::class, 'update'])
    ->whereNumber('dish')
    ->name('dishes.update');

Route::delete('/dishes/{dish}', [DishController::class, 'destroy'])
    ->whereNumber('dish')
    ->name('dishes.destroy');
    
    Route::get('/areas', [AreasController::class, 'index']);
    Route::get('/text', [AreasController::class, 'text']);

    
    Route::get('/menu/{area?}', function (?string $area = 'Bole') {
        return ['area' => $area];
    });


Route::get('/orders/{order}/status', OrderStatusController::class)
    ->whereNumber('order')
    ->middleware('auth:sanctum');
   
Route::apiResource('restaurants.dishes', RestaurantDishController::class)
    ->only(['index', 'store']);
});


Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'addis-eats-api',
        'time' => now()->toIso8601String(),
    ]);
   
    
});
