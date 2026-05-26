<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private function tieneTabla($tabla)
    {
        return Schema::hasTable($tabla);
    }

    private function tieneColumna($tabla, $columna)
    {
        return Schema::hasTable($tabla) && Schema::hasColumn($tabla, $columna);
    }

    private function tablaUsuarios()
    {
        if ($this->tieneTabla('usuarios')) {
            return 'usuarios';
        }

        if ($this->tieneTabla('users')) {
            return 'users';
        }

        return null;
    }

    private function normalizarEstado($estado)
    {
        $estado = strtolower(trim($estado ?? 'activo'));

        if ($estado === 'inactivo' || $estado === 'inactive') {
            return 'inactivo';
        }

        if ($estado === 'bloqueado' || $estado === 'blocked') {
            return 'bloqueado';
        }

        return 'activo';
    }

    private function obtenerRol($rolId)
    {
        if (!$rolId || !$this->tieneTabla('roles')) {
            return null;
        }

        return DB::table('roles')->where('id', $rolId)->first();
    }

    private function obtenerProveedor($proveedorId)
    {
        if (!$proveedorId || !$this->tieneTabla('proveedores')) {
            return null;
        }

        return DB::table('proveedores')->where('id', $proveedorId)->first();
    }

    private function formatearUsuario($usuario)
    {
        $rolId = $usuario->rol_id ?? $usuario->id_rol ?? null;
        $proveedorId = $usuario->proveedor_id ?? $usuario->id_proveedor ?? null;

        $rol = $this->obtenerRol($rolId);
        $proveedor = $this->obtenerProveedor($proveedorId);

        return [
            'id' => $usuario->id,

            'nombre' => $usuario->nombre
                ?? $usuario->name
                ?? 'Usuario #' . $usuario->id,

            'name' => $usuario->name
                ?? $usuario->nombre
                ?? 'Usuario #' . $usuario->id,

            'email' => $usuario->email ?? null,
            'telefono' => $usuario->telefono ?? $usuario->phone ?? null,

            'rol_id' => $rolId,
            'id_rol' => $rolId,

            'rol_nombre' => $rol->nombre ?? $rol->name ?? null,
            'rol' => $rol,

            'proveedor_id' => $proveedorId,
            'id_proveedor' => $proveedorId,

            'proveedor_nombre' => $proveedor->nombre ?? null,
            'proveedor_empresa' => $proveedor->empresa ?? $proveedor->finca ?? null,
            'proveedor' => $proveedor,

            'estado' => $usuario->estado ?? 'activo',
            'created_at' => $usuario->created_at ?? null,
            'updated_at' => $usuario->updated_at ?? null,
        ];
    }

    public function index(Request $request)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe la tabla usuarios ni users.',
                    'data' => [],
                    'usuarios' => [],
                ], 404);
            }

            $query = DB::table($tablaUsuarios);

            if ($request->filled('estado') && $this->tieneColumna($tablaUsuarios, 'estado')) {
                $query->where($tablaUsuarios . '.estado', $this->normalizarEstado($request->estado));
            }

            if ($request->filled('rol_id')) {
                if ($this->tieneColumna($tablaUsuarios, 'rol_id')) {
                    $query->where($tablaUsuarios . '.rol_id', $request->rol_id);
                } elseif ($this->tieneColumna($tablaUsuarios, 'id_rol')) {
                    $query->where($tablaUsuarios . '.id_rol', $request->rol_id);
                }
            }

            if ($request->filled('buscar')) {
                $buscar = $request->buscar;

                $query->where(function ($q) use ($tablaUsuarios, $buscar) {
                    if ($this->tieneColumna($tablaUsuarios, 'nombre')) {
                        $q->orWhere($tablaUsuarios . '.nombre', 'like', '%' . $buscar . '%');
                    }

                    if ($this->tieneColumna($tablaUsuarios, 'name')) {
                        $q->orWhere($tablaUsuarios . '.name', 'like', '%' . $buscar . '%');
                    }

                    if ($this->tieneColumna($tablaUsuarios, 'email')) {
                        $q->orWhere($tablaUsuarios . '.email', 'like', '%' . $buscar . '%');
                    }

                    if ($this->tieneColumna($tablaUsuarios, 'telefono')) {
                        $q->orWhere($tablaUsuarios . '.telefono', 'like', '%' . $buscar . '%');
                    }
                });
            }

            $usuarios = $query->orderBy($tablaUsuarios . '.id', 'desc')
                ->get()
                ->map(function ($usuario) {
                    return $this->formatearUsuario($usuario);
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Usuarios cargados correctamente.',
                'data' => $usuarios,
                'usuarios' => $usuarios,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar usuarios.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => [],
                'usuarios' => [],
            ], 500);
        }
    }

    public function usuarios(Request $request)
    {
        return $this->index($request);
    }

    public function show($id)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe la tabla usuarios ni users.',
                ], 404);
            }

            $usuario = DB::table($tablaUsuarios)->where('id', $id)->first();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Usuario cargado correctamente.',
                'data' => $this->formatearUsuario($usuario),
                'usuario' => $this->formatearUsuario($usuario),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar usuario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe la tabla usuarios ni users.',
                ], 404);
            }

            $request->validate([
                'nombre' => 'required|string|max:150',
                'email' => [
                    'required',
                    'email',
                    'max:150',
                    Rule::unique($tablaUsuarios, 'email'),
                ],
                'password' => 'nullable|string|min:6',
                'telefono' => 'nullable|string|max:50',
                'rol_id' => 'nullable|integer',
                'proveedor_id' => 'nullable|integer',
                'estado' => 'nullable|string|max:50',
            ]);

            $datos = [];

            if ($this->tieneColumna($tablaUsuarios, 'nombre')) {
                $datos['nombre'] = $request->nombre;
            }

            if ($this->tieneColumna($tablaUsuarios, 'name')) {
                $datos['name'] = $request->nombre;
            }

            if ($this->tieneColumna($tablaUsuarios, 'email')) {
                $datos['email'] = $request->email;
            }

            if ($this->tieneColumna($tablaUsuarios, 'telefono')) {
                $datos['telefono'] = $request->telefono;
            }

            if ($this->tieneColumna($tablaUsuarios, 'phone')) {
                $datos['phone'] = $request->telefono;
            }

            if ($this->tieneColumna($tablaUsuarios, 'rol_id')) {
                $datos['rol_id'] = $request->rol_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'id_rol')) {
                $datos['id_rol'] = $request->rol_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'proveedor_id')) {
                $datos['proveedor_id'] = $request->proveedor_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'id_proveedor')) {
                $datos['id_proveedor'] = $request->proveedor_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'estado')) {
                $datos['estado'] = $this->normalizarEstado($request->estado ?? 'activo');
            }

            if ($this->tieneColumna($tablaUsuarios, 'password')) {
                $datos['password'] = Hash::make($request->password ?? '12345678');
            }

            if ($this->tieneColumna($tablaUsuarios, 'created_at')) {
                $datos['created_at'] = now();
            }

            if ($this->tieneColumna($tablaUsuarios, 'updated_at')) {
                $datos['updated_at'] = now();
            }

            $id = DB::table($tablaUsuarios)->insertGetId($datos);

            $usuario = DB::table($tablaUsuarios)->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado correctamente.',
                'data' => $this->formatearUsuario($usuario),
                'usuario' => $this->formatearUsuario($usuario),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear usuario.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe la tabla usuarios ni users.',
                ], 404);
            }

            $usuario = DB::table($tablaUsuarios)->where('id', $id)->first();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado.',
                ], 404);
            }

            $request->validate([
                'nombre' => 'required|string|max:150',
                'email' => [
                    'required',
                    'email',
                    'max:150',
                    Rule::unique($tablaUsuarios, 'email')->ignore($id),
                ],
                'password' => 'nullable|string|min:6',
                'telefono' => 'nullable|string|max:50',
                'rol_id' => 'nullable|integer',
                'proveedor_id' => 'nullable|integer',
                'estado' => 'nullable|string|max:50',
            ]);

            $datos = [];

            if ($this->tieneColumna($tablaUsuarios, 'nombre')) {
                $datos['nombre'] = $request->nombre;
            }

            if ($this->tieneColumna($tablaUsuarios, 'name')) {
                $datos['name'] = $request->nombre;
            }

            if ($this->tieneColumna($tablaUsuarios, 'email')) {
                $datos['email'] = $request->email;
            }

            if ($this->tieneColumna($tablaUsuarios, 'telefono')) {
                $datos['telefono'] = $request->telefono;
            }

            if ($this->tieneColumna($tablaUsuarios, 'phone')) {
                $datos['phone'] = $request->telefono;
            }

            if ($this->tieneColumna($tablaUsuarios, 'rol_id')) {
                $datos['rol_id'] = $request->rol_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'id_rol')) {
                $datos['id_rol'] = $request->rol_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'proveedor_id')) {
                $datos['proveedor_id'] = $request->proveedor_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'id_proveedor')) {
                $datos['id_proveedor'] = $request->proveedor_id;
            }

            if ($this->tieneColumna($tablaUsuarios, 'estado')) {
                $datos['estado'] = $this->normalizarEstado($request->estado ?? 'activo');
            }

            if ($request->filled('password') && $this->tieneColumna($tablaUsuarios, 'password')) {
                $datos['password'] = Hash::make($request->password);
            }

            if ($this->tieneColumna($tablaUsuarios, 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table($tablaUsuarios)->where('id', $id)->update($datos);

            $usuarioActualizado = DB::table($tablaUsuarios)->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado correctamente.',
                'data' => $this->formatearUsuario($usuarioActualizado),
                'usuario' => $this->formatearUsuario($usuarioActualizado),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar usuario.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe la tabla usuarios ni users.',
                ], 404);
            }

            $usuario = DB::table($tablaUsuarios)->where('id', $id)->first();

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado.',
                ], 404);
            }

            DB::table($tablaUsuarios)->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado correctamente.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function cambiarEstado(Request $request, $id)
    {
        try {
            $tablaUsuarios = $this->tablaUsuarios();

            if (!$tablaUsuarios || !$this->tieneColumna($tablaUsuarios, 'estado')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede cambiar el estado del usuario.',
                ], 400);
            }

            $request->validate([
                'estado' => 'required|string|max:50',
            ]);

            DB::table($tablaUsuarios)
                ->where('id', $id)
                ->update([
                    'estado' => $this->normalizarEstado($request->estado),
                    'updated_at' => $this->tieneColumna($tablaUsuarios, 'updated_at') ? now() : null,
                ]);

            $usuario = DB::table($tablaUsuarios)->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente.',
                'data' => $this->formatearUsuario($usuario),
                'usuario' => $this->formatearUsuario($usuario),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
