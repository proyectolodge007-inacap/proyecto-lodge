<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function apiLogin(Request $request)
    {
        // Validar campos de entrada
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intentar autenticación
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        /** @var User $user */
        $user = Auth::user();

        // Crear token Sanctum
        $token = $user->createToken('api')->plainTextToken;

        // Respuesta JSON con token + usuario
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function me(Request $request)
    {
        // Devuelve el usuario autenticado
        return response()->json($request->user());
    }
}