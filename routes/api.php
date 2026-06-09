<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

// Controladores V1 (Los que ya tenías)
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;

// Controlador V2 (El que vamos a crear)
use App\Http\Controllers\Api\V2\ProductoController as ProductoControllerV2;

// Autorizar WebSockets (De la práctica 12)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// ── Versión 1 (Estable, la que usa tu Vue actualmente) ──────────────────
Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout',   [AuthController::class, 'logout']);
        Route::get('/me',        [AuthController::class, 'me']);
        Route::apiResource('productos',  ProductoController::class);
        Route::apiResource('categorias', CategoriaController::class);
        Route::apiResource('pedidos',    PedidoController::class);
    });
});

// ── Versión 2 (Nuevas funcionalidades) ──────────────────────────────────
Route::prefix('v2')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        // En v2, sobreescribimos solo la forma en que se buscan los productos [cite: 178-179]
        Route::apiResource('productos', ProductoControllerV2::class);
    });
});