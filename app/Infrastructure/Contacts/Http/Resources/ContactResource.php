<?php

namespace App\Infrastructure\Contacts\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Domain\Contacts\Entities\Contact;

class ContactResource extends JsonResource
{
    public function toArray($request): array
    {
        // Normaliza: aceita tanto a entidade quanto um array puro
        $data = $this->resource instanceof Contact
            ? $this->resource->toArray()
            : $this->resource;

        return [
            'id'           => $data['id'],
            'name'         => $data['name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'score'        => $data['score'],
            'status'       => $data['status'],
            'processed_at' => $data['processed_at'],
            'created_at'   => $data['created_at'],
            'updated_at'   => $data['updated_at'],
        ];
    }
}
