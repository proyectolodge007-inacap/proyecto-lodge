<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Aquí definimos las rutas de la API del backend.
| Se usa autenticación con Sanctum y control de roles con Spatie.
|--------------------------------------------------------------------------
*/

// 🔹 Login sin sesión (autenticación stateless)
Route::post('/login', [UserController::class, 'apiLogin']); 

// 🔹 Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Retorna datos del usuario autenticado
    Route::get('/me', [UserController::class, 'me']);

    // Dashboard visible solo para usuarios con rol "admin"
    Route::get('/admin/dashboard', function () {
        return response()->json([
            'ok' => true,
            'role' => 'admin',
            'message' => 'Acceso permitido al dashboard de administrador',
        ]);
    })->middleware('role:admin');

    // Ejemplo adicional: ping para verificar autenticación
    Route::get('/admin/ping', function () {
        return response()->json([
            'ok' => true,
            'message' => 'Ping OK — Usuario autenticado como Admin',
        ]);
    })->middleware('role:admin');
});
