<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Http\Requests\StoreRestaurantRequest;
use App\Http\Resources\RestaurantResource;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $restaurants = Restaurant::withCount('dishes')
            ->when(
                $request->query('include') === 'dishes',
                fn ($q) => $q->with('dishes')
            )
            ->get();

        return RestaurantResource::collection($restaurants);
    }

    public function store(StoreRestaurantRequest $request)
    {
        $restaurant = Restaurant::create($request->validated());

        return new RestaurantResource($restaurant);
    }
}
