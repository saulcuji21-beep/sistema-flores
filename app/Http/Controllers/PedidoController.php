<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PedidoController extends Controller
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
        if (Schema::hasTable('usuarios')) {
            return 'usuarios';
        }

        if (Schema::hasTable('users')) {
            return 'users';
        }

        return null;
    }

    private function tablaFlores()
    {
        if (Schema::hasTable('flores')) {
            return 'flores';
        }

        if (Schema::hasTable('productos')) {
            return 'productos';
        }

        return null;
    }

    private function tablaDetallePedidos()
    {
        if (Schema::hasTable('detalle_pedido')) {
            return 'detalle_pedido';
        }

        if (Schema::hasTable('detalle_pedidos')) {
            return 'detalle_pedidos';
        }

        if (Schema::hasTable('pedido_detalles')) {
            return 'pedido_detalles';
        }

        return null;
    }

    private function generarNumeroPo()
    {
        $ultimoPedido = DB::table('pedidos')
            ->orderBy('id', 'desc')
            ->first();

        $siguienteNumero = $ultimoPedido ? ((int) $ultimoPedido->id + 1) : 1;

        return 'PO-' . str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
    }

    private function normalizarEstadoPedido($estado)
    {
        $estado = strtolower(trim($estado ?? 'pendiente'));

        if ($estado === 'confirmada' || $estado === 'confirmado') {
            return 'confirmado';
        }

        if ($estado === 'cancelada' || $estado === 'cancelado') {
            return 'cancelado';
        }

        if ($estado === 'entregada' || $estado === 'entregado') {
            return 'entregado';
        }

        if (
            $estado === 'en preparación' ||
            $estado === 'en preparacion' ||
            $estado === 'preparacion' ||
            $estado === 'preparando' ||
            $estado === 'en_preparacion'
        ) {
            return 'en_preparacion';
        }

        return 'pendiente';
    }

    private function obtenerCliente($clienteId)
    {
        if (!$clienteId || !$this->tieneTabla('clientes')) {
            return null;
        }

        return DB::table('clientes')->where('id', $clienteId)->first();
    }

    private function obtenerVendedor($vendedorId)
    {
        if (!$vendedorId) {
            return null;
        }

        $tablaUsuarios = $this->tablaUsuarios();

        if (!$tablaUsuarios) {
            return null;
        }

        return DB::table($tablaUsuarios)->where('id', $vendedorId)->first();
    }

    private function obtenerFlor($florId)
    {
        if (!$florId) {
            return null;
        }

        $tablaFlores = $this->tablaFlores();

        if (!$tablaFlores) {
            return null;
        }

        return DB::table($tablaFlores)->where('id', $florId)->first();
    }

    private function obtenerDetallesPedido($pedidoId)
    {
        $tablaDetalle = $this->tablaDetallePedidos();

        if (!$tablaDetalle) {
            return collect();
        }

        $columnaPedido = null;

        foreach (['pedido_id', 'id_pedido'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaPedido = $columna;
                break;
            }
        }

        if (!$columnaPedido) {
            return collect();
        }

        $detalles = DB::table($tablaDetalle)
            ->where($columnaPedido, $pedidoId)
            ->get();

        return $detalles->map(function ($detalle) {
            $florId = $detalle->flor_id
                ?? $detalle->producto_id
                ?? $detalle->id_flor
                ?? $detalle->id_producto
                ?? null;

            $detalle->flor = $this->obtenerFlor($florId);

            $cantidad = (float) ($detalle->cantidad ?? 0);
            $precio = (float) ($detalle->precio_unitario ?? $detalle->precio ?? 0);

            if (!isset($detalle->subtotal)) {
                $detalle->subtotal = $cantidad * $precio;
            }

            return $detalle;
        })->values();
    }

    private function formatearPedido($pedido)
    {
        $clienteId = $pedido->cliente_id ?? $pedido->id_cliente ?? null;
        $vendedorId = $pedido->vendedor_id ?? $pedido->usuario_id ?? $pedido->user_id ?? null;

        return [
            'id' => $pedido->id,
            'numero_po' => $pedido->numero_po ?? $pedido->po ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT),
            'cliente_id' => $clienteId,
            'vendedor_id' => $vendedorId,
            'fecha_pedido' => $pedido->fecha_pedido ?? $pedido->fecha ?? $pedido->created_at ?? null,
            'fecha_entrega' => $pedido->fecha_entrega ?? null,
            'estado' => $pedido->estado ?? 'pendiente',
            'total' => $pedido->total ?? 0,
            'observaciones' => $pedido->observaciones ?? $pedido->descripcion ?? null,
            'created_at' => $pedido->created_at ?? null,
            'updated_at' => $pedido->updated_at ?? null,
            'cliente' => $this->obtenerCliente($clienteId),
            'vendedor' => $this->obtenerVendedor($vendedorId),
            'detalles' => $this->obtenerDetallesPedido($pedido->id),
        ];
    }

    private function obtenerIdVendedor(Request $request)
    {
        $usuario = $request->user();

        if ($usuario && !empty($usuario->id)) {
            return $usuario->id;
        }

        return $request->vendedor_id ?? $request->usuario_id ?? null;
    }

    private function calcularTotalDetalles($detalles)
    {
        $total = 0;

        if (!is_array($detalles)) {
            return 0;
        }

        foreach ($detalles as $detalle) {
            $cantidad = (float) ($detalle['cantidad'] ?? 0);
            $precio = (float) ($detalle['precio_unitario'] ?? $detalle['precio'] ?? 0);

            $total += $cantidad * $precio;
        }

        return $total;
    }

    private function guardarDetallesPedido($pedidoId, $detalles)
    {
        $tablaDetalle = $this->tablaDetallePedidos();

        if (!$tablaDetalle || !is_array($detalles)) {
            return;
        }

        $columnaPedido = null;

        foreach (['pedido_id', 'id_pedido'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaPedido = $columna;
                break;
            }
        }

        if (!$columnaPedido) {
            return;
        }

        DB::table($tablaDetalle)
            ->where($columnaPedido, $pedidoId)
            ->delete();

        foreach ($detalles as $detalle) {
            $florId = $detalle['flor_id'] ?? $detalle['producto_id'] ?? null;
            $cantidad = (float) ($detalle['cantidad'] ?? 0);
            $precio = (float) ($detalle['precio_unitario'] ?? $detalle['precio'] ?? 0);

            if (!$florId || $cantidad <= 0) {
                continue;
            }

            $datos = [];
            $datos[$columnaPedido] = $pedidoId;

            foreach (['flor_id', 'producto_id', 'id_flor', 'id_producto'] as $columnaFlor) {
                if ($this->tieneColumna($tablaDetalle, $columnaFlor)) {
                    $datos[$columnaFlor] = $florId;
                    break;
                }
            }

            if ($this->tieneColumna($tablaDetalle, 'cantidad')) {
                $datos['cantidad'] = $cantidad;
            }

            if ($this->tieneColumna($tablaDetalle, 'precio_unitario')) {
                $datos['precio_unitario'] = $precio;
            }

            if ($this->tieneColumna($tablaDetalle, 'precio')) {
                $datos['precio'] = $precio;
            }

            if ($this->tieneColumna($tablaDetalle, 'created_at')) {
                $datos['created_at'] = now();
            }

            if ($this->tieneColumna($tablaDetalle, 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table($tablaDetalle)->insert($datos);
        }
    }

    public function index(Request $request)
    {
        try {
            if (!$this->tieneTabla('pedidos')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla pedidos no existe.',
                    'data' => [],
                ], 404);
            }

            $query = DB::table('pedidos');

            if ($request->filled('estado') && $this->tieneColumna('pedidos', 'estado')) {
                $query->where('estado', $this->normalizarEstadoPedido($request->estado));
            }

            if ($request->filled('desde')) {
                if ($this->tieneColumna('pedidos', 'fecha_pedido')) {
                    $query->whereDate('fecha_pedido', '>=', $request->desde);
                } elseif ($this->tieneColumna('pedidos', 'fecha')) {
                    $query->whereDate('fecha', '>=', $request->desde);
                }
            }

            if ($request->filled('hasta')) {
                if ($this->tieneColumna('pedidos', 'fecha_pedido')) {
                    $query->whereDate('fecha_pedido', '<=', $request->hasta);
                } elseif ($this->tieneColumna('pedidos', 'fecha')) {
                    $query->whereDate('fecha', '<=', $request->hasta);
                }
            }

            $pedidos = $query->orderBy('id', 'desc')
                ->get()
                ->map(function ($pedido) {
                    return $this->formatearPedido($pedido);
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Pedidos cargados correctamente.',
                'data' => $pedidos,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar pedidos.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $pedido = DB::table('pedidos')->where('id', $id)->first();

            if (!$pedido) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pedido cargado correctamente.',
                'data' => $this->formatearPedido($pedido),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar pedido.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'cliente_id' => 'required|integer',
                'fecha_pedido' => 'required|date',
                'fecha_entrega' => 'nullable|date',
                'estado' => 'nullable|string|max:100',
                'observaciones' => 'nullable|string',
                'detalles' => 'required|array|min:1',
                'detalles.*.flor_id' => 'required|integer',
                'detalles.*.cantidad' => 'required|numeric|min:1',
                'detalles.*.precio_unitario' => 'nullable|numeric|min:0',
            ]);

            DB::beginTransaction();

            $datos = [];
            $numeroPo = $this->generarNumeroPo();

            if ($this->tieneColumna('pedidos', 'numero_po')) {
                $datos['numero_po'] = $numeroPo;
            }

            if ($this->tieneColumna('pedidos', 'po')) {
                $datos['po'] = $numeroPo;
            }

            if ($this->tieneColumna('pedidos', 'cliente_id')) {
                $datos['cliente_id'] = $request->cliente_id;
            }

            if ($this->tieneColumna('pedidos', 'id_cliente')) {
                $datos['id_cliente'] = $request->cliente_id;
            }

            $vendedorId = $this->obtenerIdVendedor($request);

            if ($this->tieneColumna('pedidos', 'vendedor_id')) {
                $datos['vendedor_id'] = $vendedorId;
            }

            if ($this->tieneColumna('pedidos', 'usuario_id')) {
                $datos['usuario_id'] = $vendedorId;
            }

            if ($this->tieneColumna('pedidos', 'user_id')) {
                $datos['user_id'] = $vendedorId;
            }

            if ($this->tieneColumna('pedidos', 'fecha_pedido')) {
                $datos['fecha_pedido'] = $request->fecha_pedido;
            }

            if ($this->tieneColumna('pedidos', 'fecha')) {
                $datos['fecha'] = $request->fecha_pedido;
            }

            if ($this->tieneColumna('pedidos', 'fecha_entrega')) {
                $datos['fecha_entrega'] = $request->fecha_entrega;
            }

            if ($this->tieneColumna('pedidos', 'estado')) {
                $datos['estado'] = $this->normalizarEstadoPedido($request->estado ?? 'pendiente');
            }

            if ($this->tieneColumna('pedidos', 'total')) {
                $datos['total'] = $this->calcularTotalDetalles($request->detalles);
            }

            if ($this->tieneColumna('pedidos', 'observaciones')) {
                $datos['observaciones'] = $request->observaciones;
            }

            if ($this->tieneColumna('pedidos', 'descripcion')) {
                $datos['descripcion'] = $request->observaciones;
            }

            if ($this->tieneColumna('pedidos', 'created_at')) {
                $datos['created_at'] = now();
            }

            if ($this->tieneColumna('pedidos', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            $id = DB::table('pedidos')->insertGetId($datos);

            $this->guardarDetallesPedido($id, $request->detalles);

            DB::commit();

            $pedido = DB::table('pedidos')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Pedido creado correctamente.',
                'data' => $this->formatearPedido($pedido),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear pedido.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $pedido = DB::table('pedidos')->where('id', $id)->first();

            if (!$pedido) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado.',
                ], 404);
            }

            $request->validate([
                'cliente_id' => 'required|integer',
                'fecha_pedido' => 'required|date',
                'fecha_entrega' => 'nullable|date',
                'estado' => 'nullable|string|max:100',
                'observaciones' => 'nullable|string',
                'detalles' => 'required|array|min:1',
                'detalles.*.flor_id' => 'required|integer',
                'detalles.*.cantidad' => 'required|numeric|min:1',
                'detalles.*.precio_unitario' => 'nullable|numeric|min:0',
            ]);

            DB::beginTransaction();

            $datos = [];

            if ($this->tieneColumna('pedidos', 'cliente_id')) {
                $datos['cliente_id'] = $request->cliente_id;
            }

            if ($this->tieneColumna('pedidos', 'id_cliente')) {
                $datos['id_cliente'] = $request->cliente_id;
            }

            if ($this->tieneColumna('pedidos', 'fecha_pedido')) {
                $datos['fecha_pedido'] = $request->fecha_pedido;
            }

            if ($this->tieneColumna('pedidos', 'fecha')) {
                $datos['fecha'] = $request->fecha_pedido;
            }

            if ($this->tieneColumna('pedidos', 'fecha_entrega')) {
                $datos['fecha_entrega'] = $request->fecha_entrega;
            }

            if ($this->tieneColumna('pedidos', 'estado')) {
                $datos['estado'] = $this->normalizarEstadoPedido($request->estado ?? 'pendiente');
            }

            if ($this->tieneColumna('pedidos', 'total')) {
                $datos['total'] = $this->calcularTotalDetalles($request->detalles);
            }

            if ($this->tieneColumna('pedidos', 'observaciones')) {
                $datos['observaciones'] = $request->observaciones;
            }

            if ($this->tieneColumna('pedidos', 'descripcion')) {
                $datos['descripcion'] = $request->observaciones;
            }

            if ($this->tieneColumna('pedidos', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table('pedidos')->where('id', $id)->update($datos);

            $this->guardarDetallesPedido($id, $request->detalles);

            DB::commit();

            $pedidoActualizado = DB::table('pedidos')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Pedido actualizado correctamente.',
                'data' => $this->formatearPedido($pedidoActualizado),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar pedido.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (!$this->tieneTabla('pedidos')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla pedidos no existe.',
                ], 404);
            }

            $pedido = DB::table('pedidos')->where('id', $id)->first();

            if (!$pedido) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado.',
                ], 404);
            }

            DB::beginTransaction();

            $tablaDetalle = $this->tablaDetallePedidos();

            if ($tablaDetalle) {
                foreach (['pedido_id', 'id_pedido'] as $columna) {
                    if ($this->tieneColumna($tablaDetalle, $columna)) {
                        DB::table($tablaDetalle)->where($columna, $id)->delete();
                        break;
                    }
                }
            }

            DB::table('pedidos')->where('id', $id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pedido eliminado correctamente.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar pedido.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
