<?php

use Illuminate\Http\JsonResponse;
use Modules\Core\Support\Responses\ApiResponse;

if (! function_exists('api_success')) {
    function api_success(mixed $data = null, ?string $message = null, int $code = 200): JsonResponse
    {
        return ApiResponse::success($data, $message, $code);
    }
}

if (! function_exists('api_error')) {
    function api_error(?string $message = null, int $code = 422, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, $code, $errors);
    }
}

if (! function_exists('api_not_found')) {
    function api_not_found(?string $message = null, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, 404, $errors);
    }
}

if (! function_exists('api_unauthorized')) {
    function api_unauthorized(?string $message = null, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, 401, $errors);
    }
}

if (! function_exists('api_forbidden')) {
    function api_forbidden(?string $message = null, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, 403, $errors);
    }
}

if (! function_exists('api_server_error')) {
    function api_server_error(?string $message = null, mixed $errors = null): JsonResponse
    {
        return ApiResponse::error($message, 500, $errors);
    }
}
