<?php

namespace App\Traits;

use Symfony\Component\HttpFoundation\Response;

trait ApiResponse
{
    protected function success($data = null, $message = 'Success', $status = Response::HTTP_OK)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Raw success response without data wrapper (useful for pagination)
     */
    protected function successRaw(array $response, $message = 'Success', $status = Response::HTTP_OK)
    {
        return response()->json(array_merge([
            'status' => $status,
            'message' => $message,
        ], $response), $status);
    }

    protected function error($message = 'Error', $status = Response::HTTP_BAD_REQUEST, $errors = null)
    {
        $response = [
            'status' => $status,
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }

}
