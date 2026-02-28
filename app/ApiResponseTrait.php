<?php

namespace App;

trait ApiResponseTrait
{
    protected function success( mixed $data = null, string $message ='', int $code = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);

    }

    protected function error( array $message =['Internal Server Error'], int $code = 500): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);

    }
}
