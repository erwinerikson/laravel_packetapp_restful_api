<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SellerUpdateRequest extends FormRequest {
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
            'init_courier' => ['nullable', 'max:3'],
            'password' => ['nullable', 'max:100'],
            'name' => ['nullable', 'max:100'],
            'address' => ['nullable', 'max:255'],
            'phone' => ['nullable', 'max:20'],
            'bank_name' => ['nullable', 'max:100'],
            'bank_account' => ['nullable', 'max:100'],
            'account_holder_name' => ['nullable', 'max:100'],
            'seller_area_code' => ['nullable', 'max:3'],
            'is_active' => ['nullable', 'in:0,1']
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
