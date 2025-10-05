<?php

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // O $this representa o modelo Product
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => number_format($this->price, 2, ',', '.'), // Formatação simples do preço
            'created_at' => $this->created_at->format('d/m/Y H:i:s'),
            // Exemplo de inclusão condicional de relacionamento (opcional, mas útil)
            'user' => new UseResource($this->whenLoaded('user')),
        ];
    }
}
