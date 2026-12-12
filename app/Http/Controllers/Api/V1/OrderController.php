<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Http\Resources\MenuCollection;
use App\Services\OrderService;
use App\Http\Resources\OrderResource;
class OrderController extends Controller
{
    public function __construct(
    private readonly OrderService $orders,
) {

}
public function store(Request $request)
{
    $order = $this->orders->place(
        $request->string('area'),
        $request->collect('lines'),
    );

    return (new OrderResource($order))
        ->response()
        ->setStatusCode(201);
}
    public function show(int $id): Order
    {
        $rows = new Collection();      // Illuminate's
        $menu = new MenuCollection();  // ours, aliased
        $now  = new \DateTimeImmutable();  // global class
    }
 //
}
