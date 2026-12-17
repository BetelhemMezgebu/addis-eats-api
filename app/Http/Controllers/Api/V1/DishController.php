<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;
use App\Http\Resources\DishResource;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Responses\ApiResponse;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Http\Requests\StoreOrderhRequest;
class DishController extends Controller implements HasMiddleware
{
  private const SORTABLE = ['name', 'price', 'created_at'];
    /**
     * Display a listing of the resource.
     */

public static function middleware(): array
{
    return [
        'auth:sanctum',
        new Middleware('throttle:30,1', only: ['store', 'update']),
    ];
}
public function index(Request $request)
{
    $query = Dish::query();
$query->when($request->filled('q'), fn ($qb) =>
    $qb->where('name', 'like', '%'.$request->query('q').'%'));
   $query->inArea($request->query('area'))
      ->under($request->integer('max_price'))
      ->fasting($request->boolean('fasting'));
$sort = $request->string('sort', 'price')->toString();

$direction = str_starts_with($sort, '-') ? 'desc' : 'asc';

$column = ltrim($sort, '-');

if (! in_array($column, self::SORTABLE, true)) {
    $column = 'price';
}
return DishResource::collection(
    $query->orderBy($column, $direction)
          ->paginate(15)
          ->withQueryString()
);
}

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreDishRequest $request)
{
    $validated = $request->validated();

    $dish = Dish::create($validated);

return ApiResponse::created(
    new DishResource($dish),
    route('v1.dishes.show', $dish),
);
}

public function show(Dish $dish)
{
    return response()->json([
        'data' => new DishResource($dish),
    ], 200);
}

    /**
     * Update the specified resource in storage.
     */

public function update(UpdateDishRequest $request, Dish $dish)
{
    $validated = $request->validated();
    $dish->update($validated);
    return response()->jsexiton([
    'data' => new DishResource($dish),
], 200);
}

    /**
     * Remove the specified resource from storage.
     */

public function destroy(Dish $dish)
{
    $dish->delete();

    return response()->noContent();
}
}
