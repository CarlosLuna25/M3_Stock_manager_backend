<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\InventoryMovementController;
use App\Http\Controllers\Api\InventorySummaryController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar las rutas API para tu aplicación.
| Estas rutas son cargadas por el RouteServiceProvider dentro del grupo
| que tiene el middleware "api" asignado.
|
*/

// Rutas públicas de autenticación
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas (requieren autenticación)
Route::middleware('auth.token')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/verify-token', [AuthController::class, 'verifyToken']);
});

// API v1 - Recursos MVP (autenticación + usuario activo)
Route::prefix('v1')->middleware(['auth.token', 'user.active'])->group(function () {

    // Resumen inventario: valor total + materiales críticos
    Route::get('/inventory/summary', [InventorySummaryController::class, 'index']);

    // Categorías: listar todos; crear/editar/eliminar solo admin
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::middleware('role:admin')->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::patch('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    });

    // Materiales: listar todos; CRUD completo solo admin
    Route::get('/materials', [MaterialController::class, 'index']);
    Route::get('/materials/{material}', [MaterialController::class, 'show']);
    Route::middleware('role:admin')->group(function () {
        Route::post('/materials', [MaterialController::class, 'store']);
        Route::put('/materials/{material}', [MaterialController::class, 'update']);
        Route::patch('/materials/{material}', [MaterialController::class, 'update']);
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy']);
    });

    // Proyectos: listar/crear/editar admin y encargado; eliminar solo admin
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::middleware('role:admin,encargado')->group(function () {
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::put('/projects/{project}', [ProjectController::class, 'update']);
        Route::patch('/projects/{project}', [ProjectController::class, 'update']);
    });
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->middleware('role:admin');

    // Movimientos: listar todos; registrar cualquier rol autenticado
    Route::get('/movements', [InventoryMovementController::class, 'index']);
    Route::post('/movements', [InventoryMovementController::class, 'store']);
    Route::get('/movements/{movement}', [InventoryMovementController::class, 'show']);
});
