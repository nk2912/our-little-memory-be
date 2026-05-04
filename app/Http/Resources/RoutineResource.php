<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoutineResource extends JsonResource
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
            'repeat_type' => $this->repeat_type,
            'day_of_week' => $this->day_of_week,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'color' => $this->color,
            'is_active' => $this->is_active,
            'place' => new PlaceResource($this->whenLoaded('place')),
            'occurrences' => RoutineOccurrenceResource::collection($this->whenLoaded('occurrences')),
        ];
    }
}
