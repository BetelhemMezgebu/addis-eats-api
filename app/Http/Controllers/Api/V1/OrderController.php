<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders
    ) {
    }

    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

$order = $this->orders->place(
    $validated,
    (int) $request->user()->id
);
        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): OrderResource
    {
        $order = Order::with('items.dish')->findOrFail($id);

        return new OrderResource($order);
    }
}
