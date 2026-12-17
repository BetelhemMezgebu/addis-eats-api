<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'dish' => $this->whenLoaded('dish', function () {
                return [
                    'id' => $this->dish->id,
                    'name' => $this->dish->name,
                    'area' => $this->dish->area,
                ];
            }),

            'qty' => $this->qty,

            'unit_price_santim' => $this->unit_price,
            'unit_price_etb' => number_format(
                $this->unit_price / 100,
                2,
                '.',
                ''
            ),

            'line_total_santim' => $this->line_total,
            'line_total_etb' => number_format(
                $this->line_total / 100,
                2,
                '.',
                ''
            ),
        ];
    }
}
