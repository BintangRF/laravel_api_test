<?php

namespace App\Traits;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

trait ApiResponse {
    protected function successResponse($data = null, string $message = 'Success', int $status = 200) {
        $response = [
            'status' => $status,
            'message' => $message,
        ];

        if ($data !== null) {
            if ($data instanceof AbstractPaginator) {
                $response['data'] = $data->items();
                $response['meta'] = [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                ];
            } elseif ($data instanceof ResourceCollection) {
                $response['data'] = $data;
            } else {
                $response['data'] = $data;
            }
        }

        return response()->json($response, $status);
    }

    protected function errorResponse(string $message = 'Error', int $status = 400, $errors = null ) {
        $response = [
            'status' => $status,
            'message' => $message,
        ];

        if ($errors !== null ) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }
}
