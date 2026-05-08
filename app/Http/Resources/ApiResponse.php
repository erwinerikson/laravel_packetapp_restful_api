<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;

trait ApiResponse {
    /**
     * Success response format.
     *
     * @return JsonResponse<string, mixed>
     */
    public function successResponse(mixed $data, $message = "Success", $code = 200): JsonResponse {

        return response()->json([
            'header' => [
                'statusCode' => $code,
                'responseType' => 'application/json'
            ],
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public function searchResponse(mixed $data, $message = "Success", $code = 200): JsonResponse {

        $header = [
                'header' => [
                    'statusCode' => $code,
                    'responseType' => 'application/json'
                ],
                'message' => $message,
            ];

        foreach ($data as $dt) {
            $dt->token = null;
        }
        $combined = array_merge($header, $data->toArray());

        return response()->json($combined);
    }

    public function throwResponse(string $item, string $message, $code = 400): JsonResponse {

        return response()->json([
            'header' => [
                'statusCode' => $code,
                'responseType' => 'application/json'
            ],
            'message' => [
                $item => [
                    $message
                ]
            ],
            'data' => NULL
        ], $code);
    }

    public function throwResponseMessage(string $message, $code = 400): JsonResponse {

        return response()->json([
            'header' => [
                'statusCode' => $code,
                'responseType' => 'application/json'
            ],
            'message' => $message,
            'data' => NULL
        ], $code);
    }
}
