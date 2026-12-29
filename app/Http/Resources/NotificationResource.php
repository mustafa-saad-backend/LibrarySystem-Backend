<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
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
            'type' => $this->data['type'] ?? null,
            'message' => $this->data['message'] ?? '',
            'data' => $this->data,
            'is_read' => $this->read_at !== null,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
