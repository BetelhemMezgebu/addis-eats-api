<?php

namespace App\Services;

use App\Models\Dish;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function place(array $data, int $userId): Order
    {
        return DB::transaction(function () use ($data, $userId) {

            // 1. Get all selected dish IDs.
            $dishIds = collect($data['lines'])
                ->pluck('dish_id')
                ->unique();

            // 2. Find those dishes in the database.
            $dishes = Dish::whereIn('id', $dishIds)
                ->get()
                ->keyBy('id');

            // 3. Check that all requested dishes exist.
            if ($dishes->count() !== $dishIds->count()) {
                throw ValidationException::withMessages([
                    'lines' => ['One or more selected dishes do not exist.'],
                ]);
            }

            $total = 0;
            $items = [];

            // 4. Calculate each dish line total.
            foreach ($data['lines'] as $line) {
                $dish = $dishes->get($line['dish_id']);

                // 5. Ensure the dish belongs to the selected area.
                if ($dish->area !== $data['area']) {
                    throw ValidationException::withMessages([
                        'area' => [
                            'All selected dishes must belong to the selected area.',
                        ],
                    ]);
                }

                $qty = (int) $line['qty'];
                $unitPrice = (int) $dish->price;
                $lineTotal = $unitPrice * $qty;

                $total += $lineTotal;

                $items[] = [
                    'dish_id' => $dish->id,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            // 6. Save the main order.
            $order = Order::create([
                'user_id' => $userId,
                'area' => $data['area'],
                'delivery_type' => $data['delivery_type'],
                'driver_note' => $data['driver_note'] ?? null,
                'contact' => $data['contact'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'promo_code' => $data['promo_code'] ?? null,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            // 7. Save all order items.
            $order->items()->createMany($items);

            return $order->load('items.dish');
        });
    }
}
