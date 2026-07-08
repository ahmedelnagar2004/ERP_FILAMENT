<?php

namespace Modules\Favorites\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'favoriteable_type' => $this->favoriteable_type,
            'favoriteable_id' => $this->favoriteable_id,
            'favoriteable' => $this->whenLoaded('favoriteable'),
            'created_at' => $this->created_at,
        ];
    }
}
