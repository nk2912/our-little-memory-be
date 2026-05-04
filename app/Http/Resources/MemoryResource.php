<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemoryResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'memory_date' => $this->memory_date?->toDateString(),
            'mood' => $this->mood,
            'is_favorite' => $this->is_favorite,
            'created_by' => $this->created_by,
            'place' => new PlaceResource($this->whenLoaded('place')),
            'images' => MemoryImageResource::collection($this->whenLoaded('images')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'shares' => MemoryShareResource::collection($this->whenLoaded('shares')),
        ];
    }
}
