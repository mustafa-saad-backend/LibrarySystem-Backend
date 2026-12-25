<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

        'id'=>$this->id,
        'title'=>$this->title,
        'author'=>$this->author,
        'description'=>$this->description,
        'price'=> (float) $this->price,
        'quantity'=>$this->quantity,
        'image'=>$this->image,
        'rating'=>$this->rating,
        'category' => $this->whenLoaded('category', fn() => [
            'id' => $this->category->id,
            'name' => $this->category->name
        ]),

        // 'category_id'=>$this->category_id,
        // 'category_name'=>$this->category->name,



        ];
    }
}
