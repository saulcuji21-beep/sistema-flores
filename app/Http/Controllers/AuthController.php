<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    private function tablaUsuarios()
    {
        return 'usuarios';
    }

    private function tieneColumna($tabla, $columna)
    {
        return Schema::hasTable($tabla) && Schema::hasColumn($tabla, $columna);
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $usuario = Usuario::where('email', $request->email)->first();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Correo o contraseña incorrectos.',
                ], 401);
            }

            if (!Hash::check($request->password, $usuario->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Correo o contraseña incorrectos.',
                ], 401);
            }

            if ($this->tieneColumna($this->tablaUsuarios(), 'estado')) {
                if (($usuario->estado ?? 'activo') !== 'activo') {
                    return response()->json([
                        'success' => false,
                        'message' => 'El usuario está inactivo.',
                    ], 403);
                }
            }

            $usuario->load(['rol', 'proveedor']);

            $token = $usuario->createToken('auth_token')->plainTextToken;

            $userData = [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre ?? $usuario->name ?? '',
                'name' => $usuario->name ?? $usuario->nombre ?? '',
                'email' => $usuario->email,
                'telefono' => $usuario->telefono ?? null,
                'estado' => $usuario->estado ?? 'activo',
                'rol_id' => $usuario->rol_id ?? null,
                'role_id' => $usuario->role_id ?? null,
                'proveedor_id' => $usuario->proveedor_id ?? null,
                'rol' => $usuario->rol,
                'proveedor' => $usuario->proveedor,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión correcto.',

                // Formato directo
                'token' => $token,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $userData,
                'usuario' => $userData,

                // Formato agrupado por si tu frontend espera data
                'data' => [
                    'token' => $token,
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'user' => $userData,
                    'usuario' => $userData,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al iniciar sesión.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function me(Request $request)
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado.',
                ], 401);
            }

            $usuario->load(['rol', 'proveedor']);

            $userData = [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre ?? $usuario->name ?? '',
                'name' => $usuario->name ?? $usuario->nombre ?? '',
                'email' => $usuario->email,
                'telefono' => $usuario->telefono ?? null,
                'estado' => $usuario->estado ?? 'activo',
                'rol_id' => $usuario->rol_id ?? null,
                'role_id' => $usuario->role_id ?? null,
                'proveedor_id' => $usuario->proveedor_id ?? null,
                'rol' => $usuario->rol,
                'proveedor' => $usuario->proveedor,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Usuario autenticado.',
                'user' => $userData,
                'usuario' => $userData,
                'data' => [
                    'user' => $userData,
                    'usuario' => $userData,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            if ($request->user() && $request->user()->currentAccessToken()) {
                $request->user()->currentAccessToken()->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Sesión cerrada correctamente.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cerrar sesión.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
