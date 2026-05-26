<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $clientes
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'empresa' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:150|unique:clientes,email',
            'telefono' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'pais' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|in:activo,inactivo'
        ]);

        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'empresa' => $request->empresa,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'pais' => $request->pais,
            'ciudad' => $request->ciudad,
            'estado' => $request->estado ?? 'activo'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cliente creado correctamente',
            'data' => $cliente
        ], 201);
    }

    public function show(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $cliente
        ]);
    }

    public function update(Request $request, string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:150',
            'empresa' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:150|unique:clientes,email,' . $cliente->id,
            'telefono' => 'nullable|string|max:30',
            'direccion' => 'nullable|string|max:255',
            'pais' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|in:activo,inactivo'
        ]);

        $cliente->update([
            'nombre' => $request->nombre,
            'empresa' => $request->empresa,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'pais' => $request->pais,
            'ciudad' => $request->ciudad,
            'estado' => $request->estado ?? $cliente->estado
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cliente actualizado correctamente',
            'data' => $cliente
        ]);
    }

    public function destroy(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente no encontrado'
            ], 404);
        }

        $tienePedidos = Pedido::where('cliente_id', $cliente->id)->exists();

        if ($tienePedidos) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar este cliente porque tiene pedidos / POs relacionados. Puedes cambiarlo a estado inactivo.'
            ], 409);
        }

        $cliente->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado correctamente'
        ]);
    }
}
