<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class PerpustakaanException extends RuntimeException
{
    public function __construct(
        string $message = 'Terjadi kesalahan pada sistem perpustakaan.',
        protected int $statusCode = 400,
        protected array $data = [],
    ) {
        parent::__construct($message);
    }

    /**
     * Dipanggil otomatis oleh Laravel saat exception ini tidak tertangkap.
     */
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'data' => $this->data,
        ], $this->statusCode);
    }
}
