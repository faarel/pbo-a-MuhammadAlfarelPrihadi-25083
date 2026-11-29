<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Http\Resources\BukuResource;
use App\Services\BukuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BukuController extends Controller
{
    public function __construct(
        private readonly BukuService $bukuService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $bahasa = $request->query('bahasa');

        return BukuResource::collection($this->bukuService->daftar($bahasa));
    }

    public function store(StoreBukuRequest $request): JsonResponse
    {
        $buku = $this->bukuService->simpan($request->validated());

        return (new BukuResource($buku))->response()->setStatusCode(201);
    }

    public function show(int $id): BukuResource
    {
        return new BukuResource($this->bukuService->cari($id));
    }

    public function update(UpdateBukuRequest $request, int $id): BukuResource
    {
        return new BukuResource($this->bukuService->perbarui($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->bukuService->hapus($id);

        return response()->json(['message' => 'Buku berhasil dihapus.']);
    }
}
