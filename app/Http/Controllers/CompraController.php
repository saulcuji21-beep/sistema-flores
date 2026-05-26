<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CompraController extends Controller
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

    private function tablaDetalleCompras()
    {
        if (Schema::hasTable('detalle_compra')) {
            return 'detalle_compra';
        }

        if (Schema::hasTable('detalle_compras')) {
            return 'detalle_compras';
        }

        if (Schema::hasTable('compra_detalles')) {
            return 'compra_detalles';
        }

        if (Schema::hasTable('compras_detalles')) {
            return 'compras_detalles';
        }

        return null;
    }

    private function tablaDetallePedido()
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

    private function normalizarEstadoCompra($estado)
    {
        $estado = strtolower(trim($estado ?? 'pendiente'));

        if ($estado === 'recibida' || $estado === 'recibido') {
            return 'recibida';
        }

        if ($estado === 'confirmada' || $estado === 'confirmado') {
            return 'confirmada';
        }

        if ($estado === 'cancelada' || $estado === 'cancelado') {
            return 'cancelada';
        }

        return 'pendiente';
    }

    private function generarNumeroCompra()
    {
        $ultimaCompra = DB::table('compras')->orderBy('id', 'desc')->first();
        $siguienteNumero = $ultimaCompra ? ((int) $ultimaCompra->id + 1) : 1;

        return 'COMP-' . str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
    }

    private function obtenerProveedor($proveedorId)
    {
        if (!$proveedorId || !$this->tieneTabla('proveedores')) {
            return null;
        }

        return DB::table('proveedores')->where('id', $proveedorId)->first();
    }

    private function obtenerCliente($clienteId)
    {
        if (!$clienteId || !$this->tieneTabla('clientes')) {
            return null;
        }

        return DB::table('clientes')->where('id', $clienteId)->first();
    }

    private function obtenerUsuario($usuarioId)
    {
        if (!$usuarioId) {
            return null;
        }

        $tablaUsuarios = $this->tablaUsuarios();

        if (!$tablaUsuarios) {
            return null;
        }

        return DB::table($tablaUsuarios)->where('id', $usuarioId)->first();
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

    private function obtenerCantidadCompradaPorPedidoFlor($pedidoId, $florId, $compraIdExcluir = null)
    {
        if (!$pedidoId || !$florId || !$this->tieneTabla('compras')) {
            return 0;
        }

        $tablaDetalle = $this->tablaDetalleCompras();

        if (!$tablaDetalle) {
            return 0;
        }

        $columnaCompra = null;

        foreach (['compra_id', 'id_compra'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaCompra = $columna;
                break;
            }
        }

        if (!$columnaCompra) {
            return 0;
        }

        $columnaPedidoCompra = null;

        foreach (['pedido_id', 'id_pedido'] as $columna) {
            if ($this->tieneColumna('compras', $columna)) {
                $columnaPedidoCompra = $columna;
                break;
            }
        }

        if (!$columnaPedidoCompra) {
            return 0;
        }

        $columnaFlor = null;

        foreach (['flor_id', 'producto_id', 'id_flor', 'id_producto'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaFlor = $columna;
                break;
            }
        }

        if (!$columnaFlor || !$this->tieneColumna($tablaDetalle, 'cantidad')) {
            return 0;
        }

        $query = DB::table($tablaDetalle)
            ->join('compras', 'compras.id', '=', $tablaDetalle . '.' . $columnaCompra)
            ->where('compras.' . $columnaPedidoCompra, $pedidoId)
            ->where($tablaDetalle . '.' . $columnaFlor, $florId);

        if ($this->tieneColumna('compras', 'estado')) {
            $query->where(function ($q) {
                $q->whereNull('compras.estado')
                    ->orWhere('compras.estado', '!=', 'cancelada');
            });
        }

        if ($compraIdExcluir) {
            $query->where('compras.id', '!=', $compraIdExcluir);
        }

        return (float) $query->sum($tablaDetalle . '.cantidad');
    }

    private function obtenerDetallesPedido($pedidoId, $compraIdExcluir = null)
    {
        $tablaDetalle = $this->tablaDetallePedido();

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

        return $detalles->map(function ($detalle) use ($pedidoId, $compraIdExcluir) {
            $florId = $detalle->flor_id
                ?? $detalle->producto_id
                ?? $detalle->id_flor
                ?? $detalle->id_producto
                ?? null;

            $detalle->flor_id_real = $florId;
            $detalle->flor = $this->obtenerFlor($florId);

            $cantidadSolicitada = (float) ($detalle->cantidad ?? 0);
            $cantidadComprada = $this->obtenerCantidadCompradaPorPedidoFlor($pedidoId, $florId, $compraIdExcluir);
            $cantidadPendiente = max($cantidadSolicitada - $cantidadComprada, 0);

            $precio = (float) ($detalle->precio_unitario ?? $detalle->precio ?? 0);

            $detalle->cantidad_solicitada = $cantidadSolicitada;
            $detalle->cantidad_comprada = $cantidadComprada;
            $detalle->cantidad_pendiente = $cantidadPendiente;

            if (!isset($detalle->subtotal)) {
                $detalle->subtotal = $cantidadSolicitada * $precio;
            }

            return $detalle;
        })->values();
    }

    private function obtenerPedido($pedidoId)
    {
        if (!$pedidoId || !$this->tieneTabla('pedidos')) {
            return null;
        }

        $pedido = DB::table('pedidos')->where('id', $pedidoId)->first();

        if (!$pedido) {
            return null;
        }

        $pedido->numero_po = $pedido->numero_po
            ?? $pedido->po
            ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

        $clienteId = $pedido->cliente_id ?? $pedido->id_cliente ?? null;

        $pedido->cliente = $this->obtenerCliente($clienteId);
        $pedido->detalles = $this->obtenerDetallesPedido($pedido->id);

        return $pedido;
    }

    private function obtenerDetallesCompra($compraId)
    {
        $tablaDetalle = $this->tablaDetalleCompras();

        if (!$tablaDetalle) {
            return collect();
        }

        $columnaCompra = null;

        foreach (['compra_id', 'id_compra'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaCompra = $columna;
                break;
            }
        }

        if (!$columnaCompra) {
            return collect();
        }

        $detalles = DB::table($tablaDetalle)
            ->where($columnaCompra, $compraId)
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

    private function formatearCompra($compra)
    {
        $proveedorId = $compra->proveedor_id ?? $compra->id_proveedor ?? null;
        $pedidoId = $compra->pedido_id ?? $compra->id_pedido ?? null;
        $usuarioId = $compra->usuario_id ?? $compra->user_id ?? $compra->comprador_id ?? null;

        return [
            'id' => $compra->id,
            'numero_compra' => $compra->numero_compra
                ?? $compra->codigo
                ?? $compra->numero
                ?? 'COMP-' . str_pad($compra->id, 3, '0', STR_PAD_LEFT),
            'proveedor_id' => $proveedorId,
            'pedido_id' => $pedidoId,
            'usuario_id' => $usuarioId,
            'fecha_compra' => $compra->fecha_compra ?? $compra->fecha ?? $compra->created_at ?? null,
            'fecha_entrega' => $compra->fecha_entrega ?? null,
            'estado' => $compra->estado ?? 'pendiente',
            'total' => $compra->total ?? 0,
            'observaciones' => $compra->observaciones ?? $compra->descripcion ?? null,
            'created_at' => $compra->created_at ?? null,
            'updated_at' => $compra->updated_at ?? null,
            'proveedor' => $this->obtenerProveedor($proveedorId),
            'pedido' => $this->obtenerPedido($pedidoId),
            'usuario' => $this->obtenerUsuario($usuarioId),
            'detalles' => $this->obtenerDetallesCompra($compra->id),
        ];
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

    private function validarFloresContraPedido($pedidoId, $detalles, $compraIdExcluir = null)
    {
        if (!$pedidoId) {
            throw new \Exception('Debes seleccionar un PO para registrar la compra.');
        }

        if (!is_array($detalles) || count($detalles) === 0) {
            throw new \Exception('Debes agregar al menos una flor pendiente del PO.');
        }

        $detallesPedido = $this->obtenerDetallesPedido($pedidoId, $compraIdExcluir);

        if ($detallesPedido->count() === 0) {
            throw new \Exception('El PO seleccionado no tiene flores registradas.');
        }

        $mapaPendientes = [];

        foreach ($detallesPedido as $detallePedido) {
            $florId = (int) ($detallePedido->flor_id_real ?? 0);

            if (!$florId) {
                continue;
            }

            if (!isset($mapaPendientes[$florId])) {
                $mapaPendientes[$florId] = 0;
            }

            $mapaPendientes[$florId] += (float) ($detallePedido->cantidad_pendiente ?? 0);
        }

        $mapaCompraActual = [];

        foreach ($detalles as $detalle) {
            $florId = (int) ($detalle['flor_id'] ?? $detalle['producto_id'] ?? 0);
            $cantidad = (float) ($detalle['cantidad'] ?? 0);

            if (!$florId || !isset($mapaPendientes[$florId])) {
                throw new \Exception('Solo puedes comprar flores que estén solicitadas en el PO seleccionado.');
            }

            if (!isset($mapaCompraActual[$florId])) {
                $mapaCompraActual[$florId] = 0;
            }

            $mapaCompraActual[$florId] += $cantidad;
        }

        foreach ($mapaCompraActual as $florId => $cantidadCompra) {
            $pendiente = $mapaPendientes[$florId] ?? 0;

            if ($cantidadCompra > $pendiente) {
                $flor = $this->obtenerFlor($florId);
                $nombreFlor = $flor->nombre ?? 'Flor';

                throw new \Exception("La cantidad de {$nombreFlor} supera lo pendiente del PO. Pendiente: {$pendiente}, intentas comprar: {$cantidadCompra}.");
            }
        }
    }

    private function guardarDetallesCompra($compraId, $detalles)
    {
        $tablaDetalle = $this->tablaDetalleCompras();

        if (!$tablaDetalle || !is_array($detalles)) {
            return;
        }

        $columnaCompra = null;

        foreach (['compra_id', 'id_compra'] as $columna) {
            if ($this->tieneColumna($tablaDetalle, $columna)) {
                $columnaCompra = $columna;
                break;
            }
        }

        if (!$columnaCompra) {
            return;
        }

        DB::table($tablaDetalle)->where($columnaCompra, $compraId)->delete();

        foreach ($detalles as $detalle) {
            $florId = $detalle['flor_id'] ?? $detalle['producto_id'] ?? null;
            $cantidad = (float) ($detalle['cantidad'] ?? 0);
            $precio = (float) ($detalle['precio_unitario'] ?? $detalle['precio'] ?? 0);

            if (!$florId || $cantidad <= 0) {
                continue;
            }

            $datos = [];
            $datos[$columnaCompra] = $compraId;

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
            if (!$this->tieneTabla('compras')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla compras no existe.',
                    'data' => [],
                ], 404);
            }

            $query = DB::table('compras');

            if ($request->filled('estado') && $this->tieneColumna('compras', 'estado')) {
                $query->where('estado', $this->normalizarEstadoCompra($request->estado));
            }

            if ($request->filled('desde')) {
                if ($this->tieneColumna('compras', 'fecha_compra')) {
                    $query->whereDate('fecha_compra', '>=', $request->desde);
                } elseif ($this->tieneColumna('compras', 'fecha')) {
                    $query->whereDate('fecha', '>=', $request->desde);
                }
            }

            if ($request->filled('hasta')) {
                if ($this->tieneColumna('compras', 'fecha_compra')) {
                    $query->whereDate('fecha_compra', '<=', $request->hasta);
                } elseif ($this->tieneColumna('compras', 'fecha')) {
                    $query->whereDate('fecha', '<=', $request->hasta);
                }
            }

            $compras = $query->orderBy('id', 'desc')
                ->get()
                ->map(function ($compra) {
                    return $this->formatearCompra($compra);
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Compras cargadas correctamente.',
                'data' => $compras,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar compras.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $compra = DB::table('compras')->where('id', $id)->first();

            if (!$compra) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compra no encontrada.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Compra cargada correctamente.',
                'data' => $this->formatearCompra($compra),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar compra.',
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
                'proveedor_id' => 'required|integer',
                'pedido_id' => 'required|integer',
                'fecha_compra' => 'required|date',
                'fecha_entrega' => 'nullable|date',
                'estado' => 'nullable|string|max:100',
                'observaciones' => 'nullable|string',
                'detalles' => 'required|array|min:1',
                'detalles.*.flor_id' => 'required|integer',
                'detalles.*.cantidad' => 'required|numeric|min:1',
                'detalles.*.precio_unitario' => 'nullable|numeric|min:0',
            ]);

            $this->validarFloresContraPedido($request->pedido_id, $request->detalles, null);

            DB::beginTransaction();

            $datos = [];
            $numeroCompra = $this->generarNumeroCompra();

            if ($this->tieneColumna('compras', 'numero_compra')) {
                $datos['numero_compra'] = $numeroCompra;
            }

            if ($this->tieneColumna('compras', 'codigo')) {
                $datos['codigo'] = $numeroCompra;
            }

            if ($this->tieneColumna('compras', 'numero')) {
                $datos['numero'] = $numeroCompra;
            }

            if ($this->tieneColumna('compras', 'proveedor_id')) {
                $datos['proveedor_id'] = $request->proveedor_id;
            }

            if ($this->tieneColumna('compras', 'id_proveedor')) {
                $datos['id_proveedor'] = $request->proveedor_id;
            }

            if ($this->tieneColumna('compras', 'pedido_id')) {
                $datos['pedido_id'] = $request->pedido_id;
            }

            if ($this->tieneColumna('compras', 'id_pedido')) {
                $datos['id_pedido'] = $request->pedido_id;
            }

            $usuario = $request->user();

            if ($usuario && !empty($usuario->id)) {
                if ($this->tieneColumna('compras', 'usuario_id')) {
                    $datos['usuario_id'] = $usuario->id;
                }

                if ($this->tieneColumna('compras', 'user_id')) {
                    $datos['user_id'] = $usuario->id;
                }

                if ($this->tieneColumna('compras', 'comprador_id')) {
                    $datos['comprador_id'] = $usuario->id;
                }
            }

            if ($this->tieneColumna('compras', 'fecha_compra')) {
                $datos['fecha_compra'] = $request->fecha_compra;
            }

            if ($this->tieneColumna('compras', 'fecha')) {
                $datos['fecha'] = $request->fecha_compra;
            }

            if ($this->tieneColumna('compras', 'fecha_entrega')) {
                $datos['fecha_entrega'] = $request->fecha_entrega;
            }

            if ($this->tieneColumna('compras', 'estado')) {
                $datos['estado'] = $this->normalizarEstadoCompra($request->estado ?? 'pendiente');
            }

            if ($this->tieneColumna('compras', 'total')) {
                $datos['total'] = $this->calcularTotalDetalles($request->detalles);
            }

            if ($this->tieneColumna('compras', 'observaciones')) {
                $datos['observaciones'] = $request->observaciones;
            }

            if ($this->tieneColumna('compras', 'descripcion')) {
                $datos['descripcion'] = $request->observaciones;
            }

            if ($this->tieneColumna('compras', 'created_at')) {
                $datos['created_at'] = now();
            }

            if ($this->tieneColumna('compras', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            $id = DB::table('compras')->insertGetId($datos);

            $this->guardarDetallesCompra($id, $request->detalles);

            DB::commit();

            $compra = DB::table('compras')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Compra creada correctamente.',
                'data' => $this->formatearCompra($compra),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear compra.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $compra = DB::table('compras')->where('id', $id)->first();

            if (!$compra) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compra no encontrada.',
                ], 404);
            }

            $request->validate([
                'proveedor_id' => 'required|integer',
                'pedido_id' => 'required|integer',
                'fecha_compra' => 'required|date',
                'fecha_entrega' => 'nullable|date',
                'estado' => 'nullable|string|max:100',
                'observaciones' => 'nullable|string',
                'detalles' => 'required|array|min:1',
                'detalles.*.flor_id' => 'required|integer',
                'detalles.*.cantidad' => 'required|numeric|min:1',
                'detalles.*.precio_unitario' => 'nullable|numeric|min:0',
            ]);

            $this->validarFloresContraPedido($request->pedido_id, $request->detalles, $id);

            DB::beginTransaction();

            $datos = [];

            if ($this->tieneColumna('compras', 'proveedor_id')) {
                $datos['proveedor_id'] = $request->proveedor_id;
            }

            if ($this->tieneColumna('compras', 'id_proveedor')) {
                $datos['id_proveedor'] = $request->proveedor_id;
            }

            if ($this->tieneColumna('compras', 'pedido_id')) {
                $datos['pedido_id'] = $request->pedido_id;
            }

            if ($this->tieneColumna('compras', 'id_pedido')) {
                $datos['id_pedido'] = $request->pedido_id;
            }

            if ($this->tieneColumna('compras', 'fecha_compra')) {
                $datos['fecha_compra'] = $request->fecha_compra;
            }

            if ($this->tieneColumna('compras', 'fecha')) {
                $datos['fecha'] = $request->fecha_compra;
            }

            if ($this->tieneColumna('compras', 'fecha_entrega')) {
                $datos['fecha_entrega'] = $request->fecha_entrega;
            }

            if ($this->tieneColumna('compras', 'estado')) {
                $datos['estado'] = $this->normalizarEstadoCompra($request->estado ?? 'pendiente');
            }

            if ($this->tieneColumna('compras', 'total')) {
                $datos['total'] = $this->calcularTotalDetalles($request->detalles);
            }

            if ($this->tieneColumna('compras', 'observaciones')) {
                $datos['observaciones'] = $request->observaciones;
            }

            if ($this->tieneColumna('compras', 'descripcion')) {
                $datos['descripcion'] = $request->observaciones;
            }

            if ($this->tieneColumna('compras', 'updated_at')) {
                $datos['updated_at'] = now();
            }

            DB::table('compras')->where('id', $id)->update($datos);

            $this->guardarDetallesCompra($id, $request->detalles);

            DB::commit();

            $compraActualizada = DB::table('compras')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Compra actualizada correctamente.',
                'data' => $this->formatearCompra($compraActualizada),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar compra.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (!$this->tieneTabla('compras')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla compras no existe.',
                ], 404);
            }

            $compra = DB::table('compras')->where('id', $id)->first();

            if (!$compra) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compra no encontrada.',
                ], 404);
            }

            DB::beginTransaction();

            $tablaDetalle = $this->tablaDetalleCompras();

            if ($tablaDetalle) {
                foreach (['compra_id', 'id_compra'] as $columna) {
                    if ($this->tieneColumna($tablaDetalle, $columna)) {
                        DB::table($tablaDetalle)->where($columna, $id)->delete();
                        break;
                    }
                }
            }

            DB::table('compras')->where('id', $id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Compra eliminada correctamente.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar compra.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
