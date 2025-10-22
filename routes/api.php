<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('/login', [UserController::class, 'apiLogin']); // <— stateless, sin CSRF
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserController::class, 'me']);
    Route::get('/admin/dashboard', function () {
        return ['ok' => true, 'who' => 'admin'];
    })->middleware('role:admin');
});