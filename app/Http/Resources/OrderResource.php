<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'location' => $this->location,
            'payment_info' => $this->payment_info,
            'total_price' => (float) $this->total_price,
            'created_at' => $this->created_at->toDateTimeString(),

             'items' => OrderItemResource::collection($this->whenLoaded('items')),

             'customer' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
            ]),
        ];
    }
}
// 23|t5ECvdKFVCy3y2wXo9WfoU1DfZgpFxXIrhCYLnbt0cedd6e7
