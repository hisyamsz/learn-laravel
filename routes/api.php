<?php

use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\MahasiswaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('mahasiswa', MahasiswaApiController::class);
Route::apiResource('buku', BukuApiController::class);
