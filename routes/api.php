<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\KategoriController;

// API Barang
Route::apiResource('barang', BarangController::class);

// API Kategori
Route::apiResource('kategori', KategoriController::class);