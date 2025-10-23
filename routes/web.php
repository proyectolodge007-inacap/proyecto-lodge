<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

// Página base opcional
Route::view('/', 'welcome');

// Login por sesión (guard web)
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    if (! Auth::attempt($credentials)) {
        return response()->json(['message' => 'Credenciales inválidas'], 401);
    }

    $request->session()->regenerate();
    return response()->json(['ok' => true]);
})->name('login');

// Logout por sesión
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return response()->json(['ok' => true]);
});

// Test PDF (Dompdf)
Route::get('/test-pdf', function () {
    // Puedes usar la Facade:
    $pdf = Pdf::loadHTML('<h1>Reserva Bosque y Río</h1><p>PDF de prueba</p>');
    return $pdf->download('prueba.pdf');

    // Alternativa con alias global:
    // $pdf = \PDF::loadHTML('<h1>...</h1>');
    // return $pdf->download('prueba.pdf');
});