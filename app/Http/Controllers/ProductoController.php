<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use App\Models\DetallePedido;
use App\Models\DetalleCompra;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Flor::orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $productos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'variedad' => 'nullable|string|max:150',
            'color' => 'nullable|string|max:100',
            'tipo' => 'nullable|string|max:100',
            'precio_base' => 'required|numeric|min:0',
            'estado' => 'nullable|in:activo,inactivo'
        ]);

        $producto = Flor::create([
            'nombre' => $request->nombre,
            'variedad' => $request->variedad,
            'color' => $request->color,
            'tipo' => $request->tipo,
            'precio_base' => $request->precio_base,
            'estado' => $request->estado ?? 'activo'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Flor creada correctamente',
            'data' => $producto
        ], 201);
    }

    public function show(string $id)
    {
        $producto = Flor::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Flor no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $producto
        ]);
    }

    public function update(Request $request, string $id)
    {
        $producto = Flor::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Flor no encontrada'
            ], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:150',
            'variedad' => 'nullable|string|max:150',
            'color' => 'nullable|string|max:100',
            'tipo' => 'nullable|string|max:100',
            'precio_base' => 'required|numeric|min:0',
            'estado' => 'nullable|in:activo,inactivo'
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'variedad' => $request->variedad,
            'color' => $request->color,
            'tipo' => $request->tipo,
            'precio_base' => $request->precio_base,
            'estado' => $request->estado ?? $producto->estado
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Flor actualizada correctamente',
            'data' => $producto
        ]);
    }

    public function destroy(string $id)
    {
        $producto = Flor::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Flor no encontrada'
            ], 404);
        }

        $usadoEnPedidos = DetallePedido::where('flor_id', $producto->id)->exists();
        $usadoEnCompras = DetalleCompra::where('flor_id', $producto->id)->exists();

        if ($usadoEnPedidos || $usadoEnCompras) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar esta flor porque ya está relacionada con pedidos o compras. Puedes cambiarla a estado inactivo.'
            ], 409);
        }

        $producto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Flor eliminada correctamente'
        ]);
    }
}
