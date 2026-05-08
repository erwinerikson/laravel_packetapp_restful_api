<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PacketUpdateRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {

        return $this->user() != null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        
        return [
            'delivery_courier' => ['nullable', 'max:3'],
            'packet_area_code' => ['nullable', 'max:3'],
            'delivery_date' => ['nullable', 'max:20', 'date_format:Y-m-d H:i:s'],
            'delivered_date' => ['nullable', 'max:20', 'date_format:Y-m-d H:i:s'],
            'transaction_date' => ['nullable', 'max:20', 'date_format:Y-m-d H:i:s'],
            'user_transaction' => ['nullable'],
            'price_packet' => ['nullable'],
            'shipping_cost' => ['nullable'],
            'is_paid_cash' => ['nullable'],
            'is_return_packet' => ['nullable'],
            'status_packet' => ['nullable']
        ];
    }

    protected function failedValidation(Validator $validator) {

        throw new HttpResponseException(response()->json([
            "header" => [
                "statusCode" => 400,
                "responseType" => "application/json"
            ],
            "message" => $validator->getMessageBag(),
            "data" => null
        ], 400));
    }
}
