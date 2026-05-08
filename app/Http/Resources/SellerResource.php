<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        
        return [
            'init_courier' => $this->init_courier,
            'username' => $this->username,
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'bank_name' => $this->bank_name,
            'bank_account' => $this->bank_account,
            'account_holder_name' => $this->account_holder_name,
            'seller_area_code' => $this->seller_area_code,
            'is_active' => $this->is_active
        ];
    }
}
