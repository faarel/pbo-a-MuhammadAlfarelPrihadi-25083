<?php

use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\PeminjamanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku', [BukuController::class, 'store']);
Route::get('/buku/{id}', [BukuController::class, 'show'])->whereNumber('id');
Route::put('/buku/{id}', [BukuController::class, 'update'])->whereNumber('id');
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->whereNumber('id');

Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman', [PeminjamanController::class, 'store']);
Route::put('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->whereNumber('id');
