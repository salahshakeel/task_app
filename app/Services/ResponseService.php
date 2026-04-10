<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ResponseService
{
    /**
     * Redirect for web requests.
     */
    public function redirectWeb(string $route, string $message = null, string $type = 'success'): RedirectResponse
    {
        $redirect = redirect()->route($route);
        if ($message) {
            $redirect->with([
                'type' => $type,
                'message' => $message,
            ]);
        }
        return $redirect;
    }

    /**
     * API JSON response.
     */
    public function respondApi(array $data = [], string $message = null, int $status = 200): JsonResponse
    {
        $response = [
            'success' => $status >= 200 && $status < 300,
            'data' => $data,
        ];

        if ($message) {
            $response['message'] = $message;
        }

        return response()->json($response, $status);
    }

    /**
     * API error response.
     */
    public function respondApiError(string $message, int $status = 422, array $errors = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }
}