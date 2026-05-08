<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CourierAppUploadRequest extends FormRequest {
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
            'pick_up_courier' => ['required', 'max:3'],
            'seller_id' => ['nullable',],
            'packet_area_code' => ['nullable', 'max:3'],
            'price_packet' => ['required'],
            'shipping_cost' => ['required'],
            'is_paid_cash' => ['nullable'],
            'is_return_packet' => ['nullable'],
            'image' => ['required',],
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
