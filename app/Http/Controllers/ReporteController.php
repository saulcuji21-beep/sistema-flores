<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Compra;
use App\Models\Cliente;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function resumen()
    {
        try {
            $totalPedidos = Pedido::count();
            $totalCompras = Compra::count();
            $totalClientes = Cliente::count();
            $totalProveedores = Proveedor::count();

            $totalVendido = Pedido::sum('total');
            $totalComprado = Compra::sum('total');
            $gananciaEstimada = $totalVendido - $totalComprado;

            return response()->json([
                'success' => true,
                'message' => 'Resumen cargado correctamente.',
                'data' => [
                    'total_pedidos' => $totalPedidos,
                    'total_compras' => $totalCompras,
                    'total_clientes' => $totalClientes,
                    'total_proveedores' => $totalProveedores,
                    'total_vendido' => round($totalVendido, 2),
                    'total_comprado' => round($totalComprado, 2),
                    'ganancia_estimada' => round($gananciaEstimada, 2),

                    // También se envían en formato camelCase por compatibilidad con vistas anteriores
                    'totalPedidos' => $totalPedidos,
                    'totalCompras' => $totalCompras,
                    'totalClientes' => $totalClientes,
                    'totalProveedores' => $totalProveedores,
                    'totalVendido' => round($totalVendido, 2),
                    'totalComprado' => round($totalComprado, 2),
                    'gananciaEstimada' => round($gananciaEstimada, 2),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar el resumen.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function pedidosPorEstado()
    {
        try {
            $datos = Pedido::selectRaw('estado, COUNT(*) as total')
                ->groupBy('estado')
                ->orderBy('estado')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Pedidos por estado cargados correctamente.',
                'data' => $datos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar pedidos por estado.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function comprasPorEstado()
    {
        try {
            $datos = Compra::selectRaw('estado, COUNT(*) as total')
                ->groupBy('estado')
                ->orderBy('estado')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Compras por estado cargadas correctamente.',
                'data' => $datos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar compras por estado.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function pedidosPorFecha(Request $request)
    {
        try {
            $request->validate([
                'desde' => 'required|date',
                'hasta' => 'required|date|after_or_equal:desde'
            ]);

            $pedidos = Pedido::with(['cliente', 'vendedor', 'detalles.flor'])
                ->whereBetween('fecha_pedido', [$request->desde, $request->hasta])
                ->orderBy('fecha_pedido', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Pedidos por fecha cargados correctamente.',
                'data' => $pedidos
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Las fechas ingresadas no son válidas.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar pedidos por fecha.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function comprasPorFecha(Request $request)
    {
        try {
            $request->validate([
                'desde' => 'required|date',
                'hasta' => 'required|date|after_or_equal:desde'
            ]);

            $compras = Compra::with(['proveedor', 'pedido.cliente', 'encargado', 'detalles.flor'])
                ->whereBetween('fecha_compra', [$request->desde, $request->hasta])
                ->orderBy('fecha_compra', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Compras por fecha cargadas correctamente.',
                'data' => $compras
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Las fechas ingresadas no son válidas.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar compras por fecha.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
