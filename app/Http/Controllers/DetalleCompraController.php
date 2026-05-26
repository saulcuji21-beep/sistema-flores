<?php

namespace App\Http\Controllers;

use App\Models\DetalleCompra;
use Illuminate\Http\Request;

class DetalleCompraController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => DetalleCompra::with(['compra', 'flor'])
                ->orderBy('id', 'desc')
                ->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'compra_id' => 'required|exists:compras,id',
            'flor_id' => 'required|exists:flores,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $detalle = DetalleCompra::create([
            'compra_id' => $request->compra_id,
            'flor_id' => $request->flor_id,
            'cantidad' => $request->cantidad,
            'precio_unitario' => $request->precio_unitario,
            'subtotal' => $request->cantidad * $request->precio_unitario,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detalle de compra creado correctamente',
            'data' => $detalle
        ], 201);
    }

    public function show(string $id)
    {
        $detalle = DetalleCompra::with(['compra', 'flor'])->find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de compra no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $detalle
        ]);
    }

    public function update(Request $request, string $id)
    {
        $detalle = DetalleCompra::find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de compra no encontrado'
            ], 404);
        }

        $request->validate([
            'flor_id' => 'required|exists:flores,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
        ]);

        $detalle->update([
            'flor_id' => $request->flor_id,
            'cantidad' => $request->cantidad,
            'precio_unitario' => $request->precio_unitario,
            'subtotal' => $request->cantidad * $request->precio_unitario,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detalle de compra actualizado correctamente',
            'data' => $detalle
        ]);
    }

    public function destroy(string $id)
    {
        $detalle = DetalleCompra::find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de compra no encontrado'
            ], 404);
        }

        $detalle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Detalle de compra eliminado correctamente'
        ]);
    }
}
