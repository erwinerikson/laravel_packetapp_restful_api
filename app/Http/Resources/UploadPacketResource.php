<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UploadPacketResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {

        return [
            'id' => $this->id,
            'pick_up_courier' => $this->pick_up_courier,
            'seller_id' => $this->seller_id,
            'photo_packet_label' => $this->photo_packet_label,
            'packet_area_code' => $this->packet_area_code,
            'price_packet' => $this->price_packet,
            'shipping_cost' => $this->shipping_cost,
            'is_paid_cash' => $this->is_paid_cash,
            'is_return_packet' => $this->is_return_packet,
        ];
    }
}
