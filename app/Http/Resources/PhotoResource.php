<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PhotoResource extends JsonResource
{
    protected const string TYPE = 'photos';
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string)$this->id,
            'type' => Str::singular(static::TYPE),
            'attributes' =>[
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->description,
                'path' => $this->image_path
            ],
            'links' =>[
                'self' => route(static::TYPE . '.show', $this->id)
            ]
        ];
    }
}
