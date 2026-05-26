<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
    private function tieneTabla($tabla)
    {
        return Schema::hasTable($tabla);
    }

    private function tieneColumna($tabla, $columna)
    {
        return Schema::hasTable($tabla) && Schema::hasColumn($tabla, $columna);
    }

    private function normalizarEstado($estado)
    {
        $estado = strtolower(trim($estado ?? 'activo'));

        if ($estado === 'inactivo' || $estado === 'inactive') {
            return 'inactivo';
        }

        return 'activo';
    }

    private function permisosBase()
    {
        return [
            [
                'grupo' => 'Principal',
                'permisos' => [
                    [
                        'id' => 'dashboard.ver',
                        'clave' => 'dashboard.ver',
                        'nombre' => 'Ver dashboard',
                        'descripcion' => 'Permite visualizar el panel principal.',
                        'modulo' => 'Principal',
                    ],
                ],
            ],
            [
                'grupo' => 'Gestión Comercial',
                'permisos' => [
                    [
                        'id' => 'clientes.ver',
                        'clave' => 'clientes.ver',
                        'nombre' => 'Ver clientes',
                        'descripcion' => 'Permite consultar clientes.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'clientes.crear',
                        'clave' => 'clientes.crear',
                        'nombre' => 'Crear clientes',
                        'descripcion' => 'Permite registrar nuevos clientes.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'clientes.editar',
                        'clave' => 'clientes.editar',
                        'nombre' => 'Editar clientes',
                        'descripcion' => 'Permite modificar clientes.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'clientes.eliminar',
                        'clave' => 'clientes.eliminar',
                        'nombre' => 'Eliminar clientes',
                        'descripcion' => 'Permite eliminar clientes.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'pedidos.ver',
                        'clave' => 'pedidos.ver',
                        'nombre' => 'Ver pedidos / POs',
                        'descripcion' => 'Permite consultar pedidos y órdenes.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'pedidos.crear',
                        'clave' => 'pedidos.crear',
                        'nombre' => 'Crear pedidos / POs',
                        'descripcion' => 'Permite crear pedidos.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'pedidos.editar',
                        'clave' => 'pedidos.editar',
                        'nombre' => 'Editar pedidos / POs',
                        'descripcion' => 'Permite editar pedidos.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'pedidos.eliminar',
                        'clave' => 'pedidos.eliminar',
                        'nombre' => 'Eliminar pedidos / POs',
                        'descripcion' => 'Permite eliminar pedidos.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'flores.ver',
                        'clave' => 'flores.ver',
                        'nombre' => 'Ver flores',
                        'descripcion' => 'Permite consultar flores.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'flores.crear',
                        'clave' => 'flores.crear',
                        'nombre' => 'Crear flores',
                        'descripcion' => 'Permite registrar flores.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'flores.editar',
                        'clave' => 'flores.editar',
                        'nombre' => 'Editar flores',
                        'descripcion' => 'Permite modificar flores.',
                        'modulo' => 'Gestión Comercial',
                    ],
                    [
                        'id' => 'flores.eliminar',
                        'clave' => 'flores.eliminar',
                        'nombre' => 'Eliminar flores',
                        'descripcion' => 'Permite eliminar flores.',
                        'modulo' => 'Gestión Comercial',
                    ],
                ],
            ],
            [
                'grupo' => 'Compras',
                'permisos' => [
                    [
                        'id' => 'proveedores.ver',
                        'clave' => 'proveedores.ver',
                        'nombre' => 'Ver proveedores',
                        'descripcion' => 'Permite consultar proveedores.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'proveedores.crear',
                        'clave' => 'proveedores.crear',
                        'nombre' => 'Crear proveedores',
                        'descripcion' => 'Permite registrar proveedores.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'proveedores.editar',
                        'clave' => 'proveedores.editar',
                        'nombre' => 'Editar proveedores',
                        'descripcion' => 'Permite modificar proveedores.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'proveedores.eliminar',
                        'clave' => 'proveedores.eliminar',
                        'nombre' => 'Eliminar proveedores',
                        'descripcion' => 'Permite eliminar proveedores.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'compras.ver',
                        'clave' => 'compras.ver',
                        'nombre' => 'Ver compras',
                        'descripcion' => 'Permite consultar compras.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'compras.crear',
                        'clave' => 'compras.crear',
                        'nombre' => 'Crear compras',
                        'descripcion' => 'Permite registrar compras.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'compras.editar',
                        'clave' => 'compras.editar',
                        'nombre' => 'Editar compras',
                        'descripcion' => 'Permite modificar compras.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'compras.eliminar',
                        'clave' => 'compras.eliminar',
                        'nombre' => 'Eliminar compras',
                        'descripcion' => 'Permite eliminar compras.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'reclamos.ver',
                        'clave' => 'reclamos.ver',
                        'nombre' => 'Ver reclamos',
                        'descripcion' => 'Permite consultar reclamos.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'reclamos.crear',
                        'clave' => 'reclamos.crear',
                        'nombre' => 'Crear reclamos',
                        'descripcion' => 'Permite registrar reclamos.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'reclamos.editar',
                        'clave' => 'reclamos.editar',
                        'nombre' => 'Editar reclamos',
                        'descripcion' => 'Permite modificar reclamos.',
                        'modulo' => 'Compras',
                    ],
                    [
                        'id' => 'reclamos.eliminar',
                        'clave' => 'reclamos.eliminar',
                        'nombre' => 'Eliminar reclamos',
                        'descripcion' => 'Permite eliminar reclamos.',
                        'modulo' => 'Compras',
                    ],
                ],
            ],
            [
                'grupo' => 'Administración',
                'permisos' => [
                    [
                        'id' => 'usuarios.ver',
                        'clave' => 'usuarios.ver',
                        'nombre' => 'Ver usuarios',
                        'descripcion' => 'Permite consultar usuarios.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'usuarios.crear',
                        'clave' => 'usuarios.crear',
                        'nombre' => 'Crear usuarios',
                        'descripcion' => 'Permite crear usuarios.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'usuarios.editar',
                        'clave' => 'usuarios.editar',
                        'nombre' => 'Editar usuarios',
                        'descripcion' => 'Permite modificar usuarios.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'usuarios.eliminar',
                        'clave' => 'usuarios.eliminar',
                        'nombre' => 'Eliminar usuarios',
                        'descripcion' => 'Permite eliminar usuarios.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'roles.ver',
                        'clave' => 'roles.ver',
                        'nombre' => 'Ver roles',
                        'descripcion' => 'Permite consultar roles.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'roles.crear',
                        'clave' => 'roles.crear',
                        'nombre' => 'Crear roles',
                        'descripcion' => 'Permite crear roles.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'roles.editar',
                        'clave' => 'roles.editar',
                        'nombre' => 'Editar roles',
                        'descripcion' => 'Permite modificar roles.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'roles.eliminar',
                        'clave' => 'roles.eliminar',
                        'nombre' => 'Eliminar roles',
                        'descripcion' => 'Permite eliminar roles.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'configuracion.ver',
                        'clave' => 'configuracion.ver',
                        'nombre' => 'Ver configuración',
                        'descripcion' => 'Permite consultar configuración.',
                        'modulo' => 'Administración',
                    ],
                    [
                        'id' => 'reportes.ver',
                        'clave' => 'reportes.ver',
                        'nombre' => 'Ver reportes',
                        'descripcion' => 'Permite consultar reportes.',
                        'modulo' => 'Administración',
                    ],
                ],
            ],
        ];
    }

    private function permisosPlanosBase()
    {
        return collect($this->permisosBase())
            ->flatMap(function ($grupo) {
                return $grupo['permisos'];
            })
            ->values();
    }

    private function obtenerPermisosRol($rolId)
    {
        if (!$rolId || !$this->tieneTabla('roles')) {
            return [];
        }

        if ($this->tieneTabla('permiso_rol')) {
            if ($this->tieneColumna('permiso_rol', 'rol_id') && $this->tieneColumna('permiso_rol', 'permiso_id')) {
                return DB::table('permiso_rol')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso_id')
                    ->map(fn ($item) => is_numeric($item) ? (int) $item : $item)
                    ->toArray();
            }

            if ($this->tieneColumna('permiso_rol', 'rol_id') && $this->tieneColumna('permiso_rol', 'permiso')) {
                return DB::table('permiso_rol')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso')
                    ->toArray();
            }
        }

        if ($this->tieneTabla('rol_permisos')) {
            if ($this->tieneColumna('rol_permisos', 'rol_id') && $this->tieneColumna('rol_permisos', 'permiso_id')) {
                return DB::table('rol_permisos')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso_id')
                    ->map(fn ($item) => is_numeric($item) ? (int) $item : $item)
                    ->toArray();
            }

            if ($this->tieneColumna('rol_permisos', 'rol_id') && $this->tieneColumna('rol_permisos', 'permiso')) {
                return DB::table('rol_permisos')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso')
                    ->toArray();
            }
        }

        if ($this->tieneTabla('permisos_roles')) {
            if ($this->tieneColumna('permisos_roles', 'rol_id') && $this->tieneColumna('permisos_roles', 'permiso_id')) {
                return DB::table('permisos_roles')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso_id')
                    ->map(fn ($item) => is_numeric($item) ? (int) $item : $item)
                    ->toArray();
            }

            if ($this->tieneColumna('permisos_roles', 'rol_id') && $this->tieneColumna('permisos_roles', 'permiso')) {
                return DB::table('permisos_roles')
                    ->where('rol_id', $rolId)
                    ->pluck('permiso')
                    ->toArray();
            }
        }

        if ($this->tieneColumna('roles', 'permisos')) {
            $rol = DB::table('roles')->where('id', $rolId)->first();

            if ($rol && isset($rol->permisos)) {
                $permisos = json_decode($rol->permisos, true);

                return is_array($permisos) ? $permisos : [];
            }
        }

        return [];
    }

    private function guardarPermisosRol($rolId, $permisos)
    {
        $permisos = is_array($permisos) ? array_values(array_unique($permisos)) : [];

        if ($this->tieneTabla('permiso_rol')) {
            if ($this->tieneColumna('permiso_rol', 'rol_id') && $this->tieneColumna('permiso_rol', 'permiso_id')) {
                DB::table('permiso_rol')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso_id' => $permiso,
                    ];

                    if ($this->tieneColumna('permiso_rol', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('permiso_rol', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('permiso_rol')->insert($datos);
                }

                return;
            }

            if ($this->tieneColumna('permiso_rol', 'rol_id') && $this->tieneColumna('permiso_rol', 'permiso')) {
                DB::table('permiso_rol')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso' => $permiso,
                    ];

                    if ($this->tieneColumna('permiso_rol', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('permiso_rol', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('permiso_rol')->insert($datos);
                }

                return;
            }
        }

        if ($this->tieneTabla('rol_permisos')) {
            if ($this->tieneColumna('rol_permisos', 'rol_id') && $this->tieneColumna('rol_permisos', 'permiso_id')) {
                DB::table('rol_permisos')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso_id' => $permiso,
                    ];

                    if ($this->tieneColumna('rol_permisos', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('rol_permisos', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('rol_permisos')->insert($datos);
                }

                return;
            }

            if ($this->tieneColumna('rol_permisos', 'rol_id') && $this->tieneColumna('rol_permisos', 'permiso')) {
                DB::table('rol_permisos')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso' => $permiso,
                    ];

                    if ($this->tieneColumna('rol_permisos', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('rol_permisos', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('rol_permisos')->insert($datos);
                }

                return;
            }
        }

        if ($this->tieneTabla('permisos_roles')) {
            if ($this->tieneColumna('permisos_roles', 'rol_id') && $this->tieneColumna('permisos_roles', 'permiso_id')) {
                DB::table('permisos_roles')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso_id' => $permiso,
                    ];

                    if ($this->tieneColumna('permisos_roles', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('permisos_roles', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('permisos_roles')->insert($datos);
                }

                return;
            }

            if ($this->tieneColumna('permisos_roles', 'rol_id') && $this->tieneColumna('permisos_roles', 'permiso')) {
                DB::table('permisos_roles')->where('rol_id', $rolId)->delete();

                foreach ($permisos as $permiso) {
                    $datos = [
                        'rol_id' => $rolId,
                        'permiso' => $permiso,
                    ];

                    if ($this->tieneColumna('permisos_roles', 'created_at')) {
                        $datos['created_at'] = now();
                    }

                    if ($this->tieneColumna('permisos_roles', 'updated_at')) {
                        $datos['updated_at'] = now();
                    }

                    DB::table('permisos_roles')->insert($datos);
                }

                return;
            }
        }

        if ($this->tieneColumna('roles', 'permisos')) {
            $datos = [
                'permisos' => json_encode($permisos),
            ];

            if ($this->tieneColumna('roles', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table('roles')->where('id', $rolId)->update($datos);
        }
    }

    private function formatearRol($rol)
    {
        $permisos = $this->obtenerPermisosRol($rol->id);

        return [
            'id' => $rol->id,
            'nombre' => $rol->nombre ?? $rol->name ?? 'Rol #' . $rol->id,
            'name' => $rol->name ?? $rol->nombre ?? 'Rol #' . $rol->id,
            'descripcion' => $rol->descripcion ?? $rol->description ?? null,
            'description' => $rol->description ?? $rol->descripcion ?? null,
            'estado' => $rol->estado ?? 'activo',
            'permisos' => $permisos,
            'total_permisos' => count($permisos),
            'created_at' => $rol->created_at ?? null,
            'updated_at' => $rol->updated_at ?? null,
        ];
    }

    public function index()
    {
        return $this->roles();
    }

    public function roles()
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                    'data' => [],
                    'roles' => [],
                ], 404);
            }

            $roles = DB::table('roles')
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($rol) {
                    return $this->formatearRol($rol);
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Roles cargados correctamente.',
                'data' => $roles,
                'roles' => $roles,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar roles.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => [],
                'roles' => [],
            ], 500);
        }
    }

    public function permisos()
    {
        try {
            if ($this->tieneTabla('permisos')) {
                $permisos = DB::table('permisos')
                    ->orderBy($this->tieneColumna('permisos', 'modulo') ? 'modulo' : 'id')
                    ->orderBy($this->tieneColumna('permisos', 'nombre') ? 'nombre' : 'id')
                    ->get()
                    ->map(function ($permiso) {
                        return [
                            'id' => $permiso->id,
                            'clave' => $permiso->clave ?? $permiso->key ?? $permiso->nombre ?? ('permiso_' . $permiso->id),
                            'nombre' => $permiso->nombre ?? $permiso->name ?? $permiso->clave ?? ('Permiso #' . $permiso->id),
                            'descripcion' => $permiso->descripcion ?? $permiso->description ?? 'Sin descripción',
                            'modulo' => $permiso->modulo ?? $permiso->grupo ?? 'General',
                        ];
                    })
                    ->values();

                return response()->json([
                    'success' => true,
                    'message' => 'Permisos cargados correctamente.',
                    'data' => $permisos,
                    'permisos' => $permisos,
                    'tipo' => 'tabla',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Permisos base cargados correctamente.',
                'data' => $this->permisosBase(),
                'permisos' => $this->permisosBase(),
                'tipo' => 'base',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar permisos.',
                'error' => $e->getMessage(),
                'data' => [],
                'permisos' => [],
            ], 500);
        }
    }

    public function permisosDeRol($id)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $rol = DB::table('roles')->where('id', $id)->first();

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado.',
                ], 404);
            }

            $permisos = $this->obtenerPermisosRol($id);

            return response()->json([
                'success' => true,
                'message' => 'Permisos del rol cargados correctamente.',
                'data' => [
                    'rol_id' => (int) $id,
                    'permisos' => $permisos,
                    'total' => count($permisos),
                ],
                'permisos' => $permisos,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar permisos del rol.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function guardarPermisos(Request $request, $id)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $rol = DB::table('roles')->where('id', $id)->first();

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado.',
                ], 404);
            }

            $request->validate([
                'permisos' => 'nullable|array',
            ]);

            $permisos = $request->permisos ?? [];

            DB::beginTransaction();

            $this->guardarPermisosRol($id, $permisos);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permisos actualizados correctamente.',
                'data' => [
                    'rol_id' => (int) $id,
                    'permisos' => $permisos,
                    'total_permisos' => count($permisos),
                ],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar permisos.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $rol = DB::table('roles')->where('id', $id)->first();

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Rol cargado correctamente.',
                'data' => $this->formatearRol($rol),
                'rol' => $this->formatearRol($rol),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar rol.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $columnaNombre = $this->tieneColumna('roles', 'nombre') ? 'nombre' : 'name';

            $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('roles', $columnaNombre),
                ],
                'descripcion' => 'nullable|string',
                'estado' => 'nullable|string|max:50',
                'permisos' => 'nullable|array',
            ]);

            DB::beginTransaction();

            $datos = [];

            if ($this->tieneColumna('roles', 'nombre')) {
                $datos['nombre'] = $request->nombre;
            }

            if ($this->tieneColumna('roles', 'name')) {
                $datos['name'] = $request->nombre;
            }

            if ($this->tieneColumna('roles', 'descripcion')) {
                $datos['descripcion'] = $request->descripcion;
            }

            if ($this->tieneColumna('roles', 'description')) {
                $datos['description'] = $request->descripcion;
            }

            if ($this->tieneColumna('roles', 'estado')) {
                $datos['estado'] = $this->normalizarEstado($request->estado ?? 'activo');
            }

            if ($this->tieneColumna('roles', 'permisos')) {
                $datos['permisos'] = json_encode($request->permisos ?? []);
            }

            if ($this->tieneColumna('roles', 'created_at')) {
                $datos['created_at'] = now();
            }

            if ($this->tieneColumna('roles', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            $id = DB::table('roles')->insertGetId($datos);

            if (!$this->tieneColumna('roles', 'permisos')) {
                $this->guardarPermisosRol($id, $request->permisos ?? []);
            }

            DB::commit();

            $rol = DB::table('roles')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Rol creado correctamente.',
                'data' => $this->formatearRol($rol),
                'rol' => $this->formatearRol($rol),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear rol.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $rol = DB::table('roles')->where('id', $id)->first();

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado.',
                ], 404);
            }

            $columnaNombre = $this->tieneColumna('roles', 'nombre') ? 'nombre' : 'name';

            $request->validate([
                'nombre' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::unique('roles', $columnaNombre)->ignore($id),
                ],
                'descripcion' => 'nullable|string',
                'estado' => 'nullable|string|max:50',
                'permisos' => 'nullable|array',
            ]);

            DB::beginTransaction();

            $datos = [];

            if ($this->tieneColumna('roles', 'nombre')) {
                $datos['nombre'] = $request->nombre;
            }

            if ($this->tieneColumna('roles', 'name')) {
                $datos['name'] = $request->nombre;
            }

            if ($this->tieneColumna('roles', 'descripcion')) {
                $datos['descripcion'] = $request->descripcion;
            }

            if ($this->tieneColumna('roles', 'description')) {
                $datos['description'] = $request->descripcion;
            }

            if ($this->tieneColumna('roles', 'estado')) {
                $datos['estado'] = $this->normalizarEstado($request->estado ?? 'activo');
            }

            if ($this->tieneColumna('roles', 'permisos')) {
                $datos['permisos'] = json_encode($request->permisos ?? $this->obtenerPermisosRol($id));
            }

            if ($this->tieneColumna('roles', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table('roles')->where('id', $id)->update($datos);

            if ($request->has('permisos') && !$this->tieneColumna('roles', 'permisos')) {
                $this->guardarPermisosRol($id, $request->permisos ?? []);
            }

            DB::commit();

            $rolActualizado = DB::table('roles')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Rol actualizado correctamente.',
                'data' => $this->formatearRol($rolActualizado),
                'rol' => $this->formatearRol($rolActualizado),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar rol.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (!$this->tieneTabla('roles')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla roles no existe.',
                ], 404);
            }

            $rol = DB::table('roles')->where('id', $id)->first();

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado.',
                ], 404);
            }

            if ($this->tieneTabla('usuarios')) {
                if ($this->tieneColumna('usuarios', 'rol_id')) {
                    $usuariosConRol = DB::table('usuarios')->where('rol_id', $id)->count();

                    if ($usuariosConRol > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No puedes eliminar este rol porque está asignado a usuarios.',
                        ], 400);
                    }
                }

                if ($this->tieneColumna('usuarios', 'id_rol')) {
                    $usuariosConRol = DB::table('usuarios')->where('id_rol', $id)->count();

                    if ($usuariosConRol > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No puedes eliminar este rol porque está asignado a usuarios.',
                        ], 400);
                    }
                }
            }

            DB::beginTransaction();

            foreach (['permiso_rol', 'rol_permisos', 'permisos_roles'] as $tabla) {
                if ($this->tieneTabla($tabla) && $this->tieneColumna($tabla, 'rol_id')) {
                    DB::table($tabla)->where('rol_id', $id)->delete();
                }
            }

            DB::table('roles')->where('id', $id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol eliminado correctamente.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar rol.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
