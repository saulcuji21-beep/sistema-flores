<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use Illuminate\Http\Request;

class DetallePedidoController extends Controller
{
    public function index()
    {
        $detalles = DetallePedido::with(['pedido', 'flor'])
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $detalles
        ]);
    }

    public function show(string $id)
    {
        $detalle = DetallePedido::with(['pedido', 'flor'])->find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de pedido no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $detalle
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'flor_id' => 'required|exists:flores,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'observacion' => 'nullable|string'
        ]);

        $detalle = DetallePedido::create([
            'pedido_id' => $request->pedido_id,
            'flor_id' => $request->flor_id,
            'cantidad' => $request->cantidad,
            'precio_unitario' => $request->precio_unitario,
            'observacion' => $request->observacion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detalle de pedido creado correctamente',
            'data' => $detalle
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $detalle = DetallePedido::find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de pedido no encontrado'
            ], 404);
        }

        $request->validate([
            'flor_id' => 'required|exists:flores,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'observacion' => 'nullable|string'
        ]);

        $detalle->update([
            'flor_id' => $request->flor_id,
            'cantidad' => $request->cantidad,
            'precio_unitario' => $request->precio_unitario,
            'observacion' => $request->observacion
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detalle de pedido actualizado correctamente',
            'data' => $detalle
        ]);
    }

    public function destroy(string $id)
    {
        $detalle = DetallePedido::find($id);

        if (!$detalle) {
            return response()->json([
                'success' => false,
                'message' => 'Detalle de pedido no encontrado'
            ], 404);
        }

        $detalle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Detalle de pedido eliminado correctamente'
        ]);
    }
}
