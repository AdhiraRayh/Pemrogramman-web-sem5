<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'type'        => $this->type,
            'genres'      => $this->genres ?? [],
            'score'       => $this->score,
            'year'        => $this->year,
            'total_units' => $this->total_units,
            'users'       => UserResource::collection($this->whenLoaded('users')),
            'created_at'  => $this->created_at,
            'thumbnail' => $this->thumbnail,

            'thumbnail_url' => $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : null,
        ];
    }
}
