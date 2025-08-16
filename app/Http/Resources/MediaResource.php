<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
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
            'url' => $this->url,
            'type' => new TypeResource($this->whenLoaded('type')),
            'mediable_type' => $this->mediable_type,
            'mediable_id' => $this->mediable_id,
        ];
    }
}
