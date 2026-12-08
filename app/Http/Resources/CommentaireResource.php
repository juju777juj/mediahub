<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentaireResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'texte' => $this->texte,
            'user_id' => $this->user_id,
            'nom_auteur' => $this->nom_auteur,
            'created_at' => $this->created_at,
        ];
    }
}
