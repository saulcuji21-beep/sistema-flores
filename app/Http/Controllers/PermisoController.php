<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermisoController extends Controller
{
    public function index()
    {
        $permisos = Permiso::orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $permisos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:permisos,nombre',
            'descripcion' => 'nullable|string|max:255'
        ]);

        $permiso = Permiso::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permiso creado correctamente',
            'data' => $permiso
        ], 201);
    }

    public function show(string $id)
    {
        $permiso = Permiso::find($id);

        if (!$permiso) {
            return response()->json([
                'success' => false,
                'message' => 'Permiso no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $permiso
        ]);
    }

    public function update(Request $request, string $id)
    {
        $permiso = Permiso::find($id);

        if (!$permiso) {
            return response()->json([
                'success' => false,
                'message' => 'Permiso no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permisos', 'nombre')->ignore($permiso->id)
            ],
            'descripcion' => 'nullable|string|max:255'
        ]);

        $permiso->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permiso actualizado correctamente',
            'data' => $permiso
        ]);
    }

    public function destroy(string $id)
    {
        $permiso = Permiso::find($id);

        if (!$permiso) {
            return response()->json([
                'success' => false,
                'message' => 'Permiso no encontrado'
            ], 404);
        }

        $permiso->roles()->detach();
        $permiso->delete();

        return response()->json([
            'success' => true,
            'message' => 'Permiso eliminado correctamente'
        ]);
    }

    public function permisosPorRol(string $rol_id)
    {
        $rol = Rol::with('permisos')->find($rol_id);

        if (!$rol) {
            return response()->json([
                'success' => false,
                'message' => 'Rol no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $rol->permisos
        ]);
    }

    public function asignarPermisosARol(Request $request, string $rol_id)
    {
        $request->validate([
            'permisos' => 'required|array',
            'permisos.*' => 'integer|exists:permisos,id'
        ]);

        $rol = Rol::find($rol_id);

        if (!$rol) {
            return response()->json([
                'success' => false,
                'message' => 'Rol no encontrado'
            ], 404);
        }

        $rol->permisos()->sync($request->permisos);
        $rol->load('permisos');

        return response()->json([
            'success' => true,
            'message' => 'Permisos asignados correctamente',
            'data' => $rol->permisos
        ]);
    }
}
