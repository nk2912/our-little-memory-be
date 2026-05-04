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
            'type' => $this->type,
            'channel' => $this->channel,
            'sent' => $this->sent,
            'scheduled_at' => $this->scheduled_at,
            'special_date' => new SpecialDateResource($this->whenLoaded('specialDate')),
        ];
    }
}
