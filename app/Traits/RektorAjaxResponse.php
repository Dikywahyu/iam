<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Vinkla\Hashids\Facades\Hashids;

trait RektorAjaxResponse
{
    protected function successResponse($data = null, string $message = 'Berhasil diproses', int $code = 200): JsonResponse
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function errorResponse(string $message = 'Terjadi kesalahan', int $code = 400, $errors = null): JsonResponse
    {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    // Mendukung parameter ID numerik maupun Hashid dari frontend AJAX
    protected function resolveId(string|int $id): int
    {
        if (is_numeric($id)) {
            return (int) $id;
        }

        $decoded = Hashids::decode($id);
        return $decoded[0] ?? 0;
    }
}