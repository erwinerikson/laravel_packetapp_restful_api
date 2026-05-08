<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SellerCreateRequest extends FormRequest {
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
            'init_courier' => ['max:3'],
            'username' => ['required', 'max:100'],
            'password' => ['required', 'max:100'],
            'name' => ['required', 'max:100'],
            'address' => ['max:255'],
            'phone' => ['max:20'],
            'bank_name' => ['max:100'],
            'bank_account' => ['max:100'],
            'account_holder_name' => ['max:100'],
            'seller_area_code' => ['max:3'],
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
