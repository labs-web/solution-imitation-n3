<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class AuthorSummaryResource extends JsonResource
{
    /**
     * Transform public author fields while hiding sensitive attributes.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'promotion' => $this->promotion,
        ];
    }
}
