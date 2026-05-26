<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProveedorController extends Controller
{
    public function index()
    {
        try {
            $proveedores = Proveedor::with('usuarios')
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Proveedores cargados correctamente.',
                'data' => $proveedores
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar proveedores.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $rolProveedor = Rol::where('nombre', 'Proveedor')->first();

            if (!$rolProveedor) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe el rol Proveedor. Primero crea el rol Proveedor.'
                ], 422);
            }

            $request->validate([
                'nombre' => 'required|string|max:150',
                'empresa' => 'required|string|max:150',
                'email' => 'nullable|email|max:150',
                'telefono' => 'nullable|string|max:50',
                'direccion' => 'nullable|string|max:255',
                'finca' => 'nullable|string|max:150',
                'ciudad' => 'nullable|string|max:100',
                'estado' => 'required|string',

                'usuario_nombre' => 'required|string|max:150',
                'usuario_email' => 'required|email|max:150|unique:usuarios,email',
                'usuario_telefono' => 'nullable|string|max:50',
                'usuario_password' => 'required|string|min:6',
            ]);

            DB::beginTransaction();

            $proveedor = Proveedor::create([
                'nombre' => $request->nombre,
                'empresa' => $request->empresa,
                'email' => $request->email,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'finca' => $request->finca,
                'ciudad' => $request->ciudad,
                'estado' => $request->estado ?? 'activo',
            ]);

            $usuario = Usuario::create([
                'nombre' => $request->usuario_nombre,
                'email' => $request->usuario_email,
                'password' => Hash::make($request->usuario_password),
                'telefono' => $request->usuario_telefono ?? $request->telefono,
                'rol_id' => $rolProveedor->id,
                'proveedor_id' => $proveedor->id,
                'estado' => 'activo',
            ]);

            DB::commit();

            $proveedor->load('usuarios');
            $usuario->load('rol', 'proveedor');

            return response()->json([
                'success' => true,
                'message' => 'Proveedor y usuario de acceso creados correctamente.',
                'data' => [
                    'proveedor' => $proveedor,
                    'usuario' => $usuario
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $proveedor = Proveedor::with('usuarios')->find($id);

            if (!$proveedor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Proveedor no encontrado.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Proveedor encontrado.',
                'data' => $proveedor
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $proveedor = Proveedor::with('usuarios')->find($id);

            if (!$proveedor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Proveedor no encontrado.'
                ], 404);
            }

            $usuarioProveedor = $proveedor->usuarios()->first();

            $request->validate([
                'nombre' => 'required|string|max:150',
                'empresa' => 'required|string|max:150',
                'email' => 'nullable|email|max:150',
                'telefono' => 'nullable|string|max:50',
                'direccion' => 'nullable|string|max:255',
                'finca' => 'nullable|string|max:150',
                'ciudad' => 'nullable|string|max:100',
                'estado' => 'required|string',

                'usuario_nombre' => 'nullable|string|max:150',
                'usuario_email' => 'nullable|email|max:150|unique:usuarios,email,' . optional($usuarioProveedor)->id,
                'usuario_telefono' => 'nullable|string|max:50',
                'usuario_password' => 'nullable|string|min:6',
            ]);

            DB::beginTransaction();

            $proveedor->update([
                'nombre' => $request->nombre,
                'empresa' => $request->empresa,
                'email' => $request->email,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'finca' => $request->finca,
                'ciudad' => $request->ciudad,
                'estado' => $request->estado,
            ]);

            if ($usuarioProveedor) {
                $datosUsuario = [
                    'nombre' => $request->usuario_nombre ?: $usuarioProveedor->nombre,
                    'email' => $request->usuario_email ?: $usuarioProveedor->email,
                    'telefono' => $request->usuario_telefono ?: $usuarioProveedor->telefono,
                    'estado' => $request->estado,
                    'proveedor_id' => $proveedor->id,
                ];

                if (!empty($request->usuario_password)) {
                    $datosUsuario['password'] = Hash::make($request->usuario_password);
                }

                $usuarioProveedor->update($datosUsuario);
            } else {
                $rolProveedor = Rol::where('nombre', 'Proveedor')->first();

                if ($rolProveedor && $request->usuario_nombre && $request->usuario_email && $request->usuario_password) {
                    Usuario::create([
                        'nombre' => $request->usuario_nombre,
                        'email' => $request->usuario_email,
                        'password' => Hash::make($request->usuario_password),
                        'telefono' => $request->usuario_telefono ?? $request->telefono,
                        'rol_id' => $rolProveedor->id,
                        'proveedor_id' => $proveedor->id,
                        'estado' => $request->estado,
                    ]);
                }
            }

            DB::commit();

            $proveedor->load('usuarios');

            return response()->json([
                'success' => true,
                'message' => 'Proveedor actualizado correctamente.',
                'data' => $proveedor
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar proveedor.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $proveedor = Proveedor::with('usuarios')->find($id);

            if (!$proveedor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Proveedor no encontrado.'
                ], 404);
            }

            DB::beginTransaction();

            foreach ($proveedor->usuarios as $usuario) {
                $usuario->delete();
            }

            $proveedor->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proveedor y usuario vinculado eliminados correctamente.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar el proveedor. Puede tener compras o reclamos relacionados.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
