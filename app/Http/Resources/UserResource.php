<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->created_at,
            'posts' => PostResource::collection($this->whenLoaded('posts')), // Conditional relationship
            'is_admin' => $this->when($request->user()->isAdmin(), true), // Conditional attribute
        ];
    }
}
// ```<grok-card data-id="cf10c1" data-type="citation_card"></grok-card>
