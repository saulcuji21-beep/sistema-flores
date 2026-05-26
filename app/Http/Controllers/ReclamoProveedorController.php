<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ReclamoProveedorController extends Controller
{
    private function normalizarEstado($estado)
    {
        $estado = strtolower(trim($estado ?? 'pendiente'));

        $permitidos = [
            'pendiente',
            'revisado',
            'aprobado',
            'rechazado',
        ];

        return in_array($estado, $permitidos) ? $estado : 'pendiente';
    }

    private function crearUrlArchivo($ruta)
    {
        if (!$ruta) {
            return null;
        }

        $ruta = trim($ruta);

        if (str_starts_with($ruta, 'http://') || str_starts_with($ruta, 'https://')) {
            return $ruta;
        }

        if (str_starts_with($ruta, '/storage/')) {
            return asset(ltrim($ruta, '/'));
        }

        if (str_starts_with($ruta, 'storage/')) {
            return asset($ruta);
        }

        if (str_starts_with($ruta, 'public/')) {
            $ruta = str_replace('public/', '', $ruta);
        }

        return asset('storage/' . ltrim($ruta, '/'));
    }

    private function eliminarArchivoSiExiste($ruta)
    {
        if (!$ruta) {
            return;
        }

        if (str_starts_with($ruta, 'http://') || str_starts_with($ruta, 'https://')) {
            return;
        }

        $ruta = str_replace('/storage/', '', $ruta);
        $ruta = str_replace('storage/', '', $ruta);
        $ruta = str_replace('public/', '', $ruta);

        Storage::disk('public')->delete($ruta);
    }

    private function obtenerProveedor($id)
    {
        if (!$id || !Schema::hasTable('proveedores')) {
            return null;
        }

        return DB::table('proveedores')->where('id', $id)->first();
    }

    private function obtenerPedido($id)
    {
        if (!$id || !Schema::hasTable('pedidos')) {
            return null;
        }

        $pedido = DB::table('pedidos')->where('id', $id)->first();

        if (!$pedido) {
            return null;
        }

        $pedido->numero_po = $pedido->numero_po
            ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

        return $pedido;
    }

    private function obtenerCompra($id)
    {
        if (!$id || !Schema::hasTable('compras')) {
            return null;
        }

        $compra = DB::table('compras')->where('id', $id)->first();

        if (!$compra) {
            return null;
        }

        $compra->pedido = $this->obtenerPedido($compra->pedido_id ?? null);
        $compra->detalles = $this->obtenerDetallesCompra($compra->id);

        return $compra;
    }

    private function obtenerFlor($id)
    {
        if (!$id || !Schema::hasTable('flores')) {
            return null;
        }

        return DB::table('flores')->where('id', $id)->first();
    }

    private function obtenerDetallesCompra($compraId)
    {
        if (!$compraId || !Schema::hasTable('detalle_compra')) {
            return collect();
        }

        return DB::table('detalle_compra')
            ->where('compra_id', $compraId)
            ->get()
            ->map(function ($detalle) {
                $detalle->flor = $this->obtenerFlor($detalle->flor_id);
                return $detalle;
            })
            ->values();
    }

    private function obtenerCantidadComprada($compraId, $florId)
    {
        if (!$compraId || !$florId || !Schema::hasTable('detalle_compra')) {
            return 0;
        }

        return (float) DB::table('detalle_compra')
            ->where('compra_id', $compraId)
            ->where('flor_id', $florId)
            ->sum('cantidad');
    }

    private function obtenerEvidencias($reclamoId)
    {
        if (!$reclamoId || !Schema::hasTable('evidencias_reclamos')) {
            return collect();
        }

        return DB::table('evidencias_reclamos')
            ->where('reclamo_proveedor_id', $reclamoId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($evidencia) {
                return [
                    'id' => $evidencia->id,
                    'ruta' => $evidencia->ruta_imagen,
                    'url' => $this->crearUrlArchivo($evidencia->ruta_imagen),
                    'nombre_original' => $evidencia->nombre_original,
                    'tipo_archivo' => $evidencia->tipo_archivo,
                    'tamanio_archivo' => $evidencia->tamanio_archivo,
                    'created_at' => $evidencia->created_at,
                    'updated_at' => $evidencia->updated_at,
                ];
            })
            ->values();
    }

    private function guardarEvidencia($reclamoId, Request $request)
    {
        if (!$request->hasFile('evidencia')) {
            return;
        }

        if (!Schema::hasTable('evidencias_reclamos')) {
            return;
        }

        $archivo = $request->file('evidencia');

        if (!$archivo || !$archivo->isValid()) {
            return;
        }

        $ruta = $archivo->store('evidencias/reclamos', 'public');

        DB::table('evidencias_reclamos')->insert([
            'reclamo_proveedor_id' => $reclamoId,
            'ruta_imagen' => $ruta,
            'nombre_original' => $archivo->getClientOriginalName(),
            'tipo_archivo' => $archivo->getMimeType(),
            'tamanio_archivo' => $archivo->getSize(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function eliminarEvidencias($reclamoId)
    {
        if (!Schema::hasTable('evidencias_reclamos')) {
            return;
        }

        $evidencias = DB::table('evidencias_reclamos')
            ->where('reclamo_proveedor_id', $reclamoId)
            ->get();

        foreach ($evidencias as $evidencia) {
            $this->eliminarArchivoSiExiste($evidencia->ruta_imagen);
        }

        DB::table('evidencias_reclamos')
            ->where('reclamo_proveedor_id', $reclamoId)
            ->delete();
    }

    private function formatearReclamo($reclamo)
    {
        $evidencias = $this->obtenerEvidencias($reclamo->id);
        $evidenciaPrincipal = $evidencias->first();

        return [
            'id' => $reclamo->id,

            'proveedor_id' => $reclamo->proveedor_id,
            'compra_id' => $reclamo->compra_id,
            'flor_id' => $reclamo->flor_id,

            'fecha_reclamo' => $reclamo->fecha_reclamo,
            'cantidad_afectada' => (float) $reclamo->cantidad_afectada,
            'valor_credito' => (float) ($reclamo->valor_credito ?? 0),
            'descripcion' => $reclamo->descripcion ?? '',
            'estado' => $reclamo->estado ?? 'pendiente',

            'evidencia' => $evidenciaPrincipal['ruta'] ?? null,
            'evidencia_url' => $evidenciaPrincipal['url'] ?? null,
            'evidencia_principal' => $evidenciaPrincipal,
            'evidencias' => $evidencias,

            'proveedor' => $this->obtenerProveedor($reclamo->proveedor_id),
            'compra' => $this->obtenerCompra($reclamo->compra_id),
            'flor' => $this->obtenerFlor($reclamo->flor_id),

            'created_at' => $reclamo->created_at,
            'updated_at' => $reclamo->updated_at,
        ];
    }

    public function index(Request $request)
    {
        try {
            if (!Schema::hasTable('reclamos_proveedores')) {
                return response()->json([
                    'success' => false,
                    'message' => 'La tabla reclamos_proveedores no existe.',
                    'data' => [],
                    'reclamos' => [],
                ], 404);
            }

            $query = DB::table('reclamos_proveedores');

            if ($request->filled('estado')) {
                $query->where('estado', $this->normalizarEstado($request->estado));
            }

            if ($request->filled('desde')) {
                $query->whereDate('fecha_reclamo', '>=', $request->desde);
            }

            if ($request->filled('hasta')) {
                $query->whereDate('fecha_reclamo', '<=', $request->hasta);
            }

            $reclamos = $query
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($reclamo) {
                    return $this->formatearReclamo($reclamo);
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Reclamos cargados correctamente.',
                'data' => $reclamos,
                'reclamos' => $reclamos,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar reclamos.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => [],
                'reclamos' => [],
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $reclamo = DB::table('reclamos_proveedores')->where('id', $id)->first();

            if (!$reclamo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reclamo no encontrado.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Reclamo cargado correctamente.',
                'data' => $this->formatearReclamo($reclamo),
                'reclamo' => $this->formatearReclamo($reclamo),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar reclamo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'proveedor_id' => 'required|integer|exists:proveedores,id',
                'compra_id' => 'required|integer|exists:compras,id',
                'flor_id' => 'required|integer|exists:flores,id',
                'fecha_reclamo' => 'required|date',
                'cantidad_afectada' => 'required|numeric|min:1',
                'valor_credito' => 'nullable|numeric|min:0',
                'descripcion' => 'required|string',
                'estado' => 'nullable|string|max:50',
                'evidencia' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            ]);

            $estado = $this->normalizarEstado($request->estado);

            $cantidadComprada = $this->obtenerCantidadComprada($request->compra_id, $request->flor_id);

            if ($cantidadComprada > 0 && (float) $request->cantidad_afectada > $cantidadComprada) {
                return response()->json([
                    'success' => false,
                    'message' => 'La cantidad afectada no puede superar la cantidad comprada de esa flor.',
                ], 422);
            }

            DB::beginTransaction();

            $id = DB::table('reclamos_proveedores')->insertGetId([
                'proveedor_id' => $request->proveedor_id,
                'compra_id' => $request->compra_id,
                'flor_id' => $request->flor_id,
                'cantidad_afectada' => $request->cantidad_afectada,
                'valor_credito' => $request->valor_credito ?? 0,
                'fecha_reclamo' => $request->fecha_reclamo,
                'descripcion' => $request->descripcion,
                'estado' => $estado,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->guardarEvidencia($id, $request);

            DB::commit();

            $reclamo = DB::table('reclamos_proveedores')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Reclamo creado correctamente.',
                'data' => $this->formatearReclamo($reclamo),
                'reclamo' => $this->formatearReclamo($reclamo),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al crear reclamo.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $reclamo = DB::table('reclamos_proveedores')->where('id', $id)->first();

            if (!$reclamo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reclamo no encontrado.',
                ], 404);
            }

            $request->validate([
                'proveedor_id' => 'required|integer|exists:proveedores,id',
                'compra_id' => 'required|integer|exists:compras,id',
                'flor_id' => 'required|integer|exists:flores,id',
                'fecha_reclamo' => 'required|date',
                'cantidad_afectada' => 'required|numeric|min:1',
                'valor_credito' => 'nullable|numeric|min:0',
                'descripcion' => 'required|string',
                'estado' => 'nullable|string|max:50',
                'evidencia' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            ]);

            $estado = $this->normalizarEstado($request->estado);

            $cantidadComprada = $this->obtenerCantidadComprada($request->compra_id, $request->flor_id);

            if ($cantidadComprada > 0 && (float) $request->cantidad_afectada > $cantidadComprada) {
                return response()->json([
                    'success' => false,
                    'message' => 'La cantidad afectada no puede superar la cantidad comprada de esa flor.',
                ], 422);
            }

            DB::beginTransaction();

            DB::table('reclamos_proveedores')
                ->where('id', $id)
                ->update([
                    'proveedor_id' => $request->proveedor_id,
                    'compra_id' => $request->compra_id,
                    'flor_id' => $request->flor_id,
                    'cantidad_afectada' => $request->cantidad_afectada,
                    'valor_credito' => $request->valor_credito ?? 0,
                    'fecha_reclamo' => $request->fecha_reclamo,
                    'descripcion' => $request->descripcion,
                    'estado' => $estado,
                    'updated_at' => now(),
                ]);

            if ($request->hasFile('evidencia')) {
                $this->guardarEvidencia($id, $request);
            }

            DB::commit();

            $actualizado = DB::table('reclamos_proveedores')->where('id', $id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Reclamo actualizado correctamente.',
                'data' => $this->formatearReclamo($actualizado),
                'reclamo' => $this->formatearReclamo($actualizado),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar reclamo.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function marcarRevisado($id)
    {
        try {
            $reclamo = DB::table('reclamos_proveedores')->where('id', $id)->first();

            if (!$reclamo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reclamo no encontrado.',
                ], 404);
            }

            DB::table('reclamos_proveedores')
                ->where('id', $id)
                ->update([
                    'estado' => 'revisado',
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Reclamo marcado como revisado.',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar reclamo.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $reclamo = DB::table('reclamos_proveedores')->where('id', $id)->first();

            if (!$reclamo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reclamo no encontrado.',
                ], 404);
            }

            DB::beginTransaction();

            $this->eliminarEvidencias($id);

            DB::table('reclamos_proveedores')->where('id', $id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Reclamo eliminado correctamente.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar reclamo.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
