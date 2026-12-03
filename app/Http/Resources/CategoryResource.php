<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class CategoryResource extends JsonResource
{
    protected const string TYPE = 'categories';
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
                'name' => $this->category_name,
                'description' => $this->description
            ],
            'links' =>[
                'self' => route(static::TYPE . '.show', $this->id)
            ]
        ];
    }
}
