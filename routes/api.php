<?php

use App\Http\Controllers\MuridController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/cek-sertifikat', [MuridController::class, 'cekdata']);
Route::post('/login', [App\Http\Controllers\AdminController::class, 'login']);

Route::prefix('admin')->middleware('auth:sanctum', 'role:admin')->group(function () {
    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Welcome to the admin dashboard!']);
    });

    // Logout Route
    Route::post('/logout', [App\Http\Controllers\AdminController::class, 'logout']);

    // Crud Admin Route
    
    // murid
    Route::post('/murid', [App\Http\Controllers\MuridController::class, 'store']);
    Route::get('/murid', [App\Http\Controllers\MuridController::class, 'index']);
    Route::get('/murid/{id}', [App\Http\Controllers\MuridController::class, 'show']);
    Route::put('/murid/{id}', [App\Http\Controllers\MuridController::class, 'update']);
    Route::delete('/murid/{id}', [App\Http\Controllers\MuridController::class, 'destroy']);

    // categori
    Route::post('/categori', [App\Http\Controllers\CategoriController::class, 'store']);
    Route::get('/categori', [App\Http\Controllers\CategoriController::class, 'index']);
    Route::get('/categori/{id}', [App\Http\Controllers\CategoriController::class, 'show']);
    Route::put('/categori/{id}', [App\Http\Controllers\CategoriController::class, 'update']);
    Route::delete('/categori/{id}', [App\Http\Controllers\CategoriController::class, 'destroy']);

    // nilai
    Route::post('/nilai', [App\Http\Controllers\NilaiController::class, 'store']);
    Route::get('/nilai', [App\Http\Controllers\NilaiController::class, 'index']);
    Route::get('/nilai/{id}', [App\Http\Controllers\NilaiController::class, 'show']);
    Route::put('/nilai/{id}', [App\Http\Controllers\NilaiController::class, 'update']);
    Route::delete('/nilai/{id}', [App\Http\Controllers\NilaiController::class, 'destroy']);
});