<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Services\PeminjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PeminjamanController extends Controller
{
    public function __construct(
        private readonly PeminjamanService $peminjamanService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return PeminjamanResource::collection($this->peminjamanService->daftar());
    }

    public function store(StorePeminjamanRequest $request): JsonResponse
    {
        $peminjaman = $this->peminjamanService->pinjam($request->validated());

        return (new PeminjamanResource($peminjaman))->response()->setStatusCode(201);
    }

    public function kembalikan(int $id): PeminjamanResource
    {
        return new PeminjamanResource($this->peminjamanService->kembalikan($id));
    }
}
