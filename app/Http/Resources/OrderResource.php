<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,

            'area' => $this->area,
            'delivery_type' => $this->delivery_type,
            'driver_note' => $this->driver_note,

            'contact' => $this->contact,
            'phone' => $this->phone,
            'email' => $this->email,

            'promo_code' => $this->promo_code,

            'total_price_santim' => $this->total_price,
            'total_price_etb' => number_format(
                $this->total_price / 100,
                2,
                '.',
                ''
            ),

            'status' => $this->status,

            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
