<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourierResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        
        return [
            'initial' => $this->initial,
            'username' => $this->username,
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'courier_area_code' => $this->courier_area_code,
            'is_active' => $this->is_active
        ];
    }
}
