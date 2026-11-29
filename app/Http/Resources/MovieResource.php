<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'synopsis'  => $this->synopsis,
            'image_url' => $this->image_url,
            'platforms' => $this->platforms->map(function ($platform) {
                return [
                    'id'   => $platform->id,
                    'name' => $platform->name,
                    'url'  => $platform->pivot->url,
                ];
            }),
        ];
    }
}