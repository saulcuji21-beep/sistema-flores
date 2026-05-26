<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProveedorPanelController extends Controller
{
    private function tieneTabla($tabla)
    {
        return Schema::hasTable($tabla);
    }

    public function index()
    {
        return view('proveedor.index');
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

    private function obtenerProveedorIdDesdeRequest(Request $request)
    {
        if ($request->filled('proveedor_id')) {
            return (int) $request->proveedor_id;
        }

        if ($request->header('X-Proveedor-Id')) {
            return (int) $request->header('X-Proveedor-Id');
        }

        if ($request->filled('usuario_id') && $this->tieneTabla('usuarios')) {
            $usuario = DB::table('usuarios')
                ->where('id', $request->usuario_id)
                ->first();

            if ($usuario) {
                return (int) ($usuario->proveedor_id ?? $usuario->id_proveedor ?? 0);
            }
        }

        if ($request->header('X-Usuario-Id') && $this->tieneTabla('usuarios')) {
            $usuario = DB::table('usuarios')
                ->where('id', $request->header('X-Usuario-Id'))
                ->first();

            if ($usuario) {
                return (int) ($usuario->proveedor_id ?? $usuario->id_proveedor ?? 0);
            }
        }

        if ($request->header('X-Usuario-Email') && $this->tieneTabla('usuarios')) {
            $usuario = DB::table('usuarios')
                ->where('email', $request->header('X-Usuario-Email'))
                ->first();

            if ($usuario) {
                return (int) ($usuario->proveedor_id ?? $usuario->id_proveedor ?? 0);
            }
        }

        if (auth()->check()) {
            $user = auth()->user();

            if (!empty($user->proveedor_id)) {
                return (int) $user->proveedor_id;
            }

            if (!empty($user->id_proveedor)) {
                return (int) $user->id_proveedor;
            }

            if ($this->tieneTabla('usuarios')) {
                $usuario = DB::table('usuarios')->where('id', $user->id)->first();

                if ($usuario) {
                    return (int) ($usuario->proveedor_id ?? $usuario->id_proveedor ?? 0);
                }
            }
        }

        return null;
    }

    private function obtenerProveedor($proveedorId)
    {
        if (!$proveedorId || !$this->tieneTabla('proveedores')) {
            return null;
        }

        return DB::table('proveedores')
            ->where('id', $proveedorId)
            ->first();
    }

    private function obtenerCliente($clienteId)
    {
        if (!$clienteId || !$this->tieneTabla('clientes')) {
            return null;
        }

        return DB::table('clientes')
            ->where('id', $clienteId)
            ->first();
    }

    private function obtenerPedido($pedidoId)
    {
        if (!$pedidoId || !$this->tieneTabla('pedidos')) {
            return null;
        }

        $pedido = DB::table('pedidos')
            ->where('id', $pedidoId)
            ->first();

        if (!$pedido) {
            return null;
        }

        $pedido->numero_po = $pedido->numero_po
            ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

        $pedido->cliente = $this->obtenerCliente($pedido->cliente_id ?? null);

        return $pedido;
    }

    private function obtenerFlor($florId)
    {
        if (!$florId || !$this->tieneTabla('flores')) {
            return null;
        }

        return DB::table('flores')
            ->where('id', $florId)
            ->first();
    }

    private function obtenerDetallesCompra($compraId)
    {
        if (!$compraId || !$this->tieneTabla('detalle_compra')) {
            return collect();
        }

        return DB::table('detalle_compra')
            ->where('compra_id', $compraId)
            ->get()
            ->map(function ($detalle) {
                $detalle->flor = $this->obtenerFlor($detalle->flor_id ?? null);

                $cantidad = (float) ($detalle->cantidad ?? 0);
                $precio = (float) ($detalle->precio_unitario ?? 0);

                $detalle->subtotal_calculado = (float) ($detalle->subtotal ?? ($cantidad * $precio));

                return $detalle;
            })
            ->values();
    }

    private function obtenerEvidenciasReclamo($reclamoId)
    {
        if (!$reclamoId || !$this->tieneTabla('evidencias_reclamos')) {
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
                    'nombre_original' => $evidencia->nombre_original ?? null,
                    'tipo_archivo' => $evidencia->tipo_archivo ?? null,
                    'tamanio_archivo' => $evidencia->tamanio_archivo ?? null,
                    'created_at' => $evidencia->created_at ?? null,
                ];
            })
            ->values();
    }

    private function obtenerReclamosCompra($compraId)
    {
        if (!$compraId || !$this->tieneTabla('reclamos_proveedores')) {
            return collect();
        }

        return DB::table('reclamos_proveedores')
            ->where('compra_id', $compraId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($reclamo) {
                $reclamo->flor = $this->obtenerFlor($reclamo->flor_id ?? null);
                $reclamo->evidencias = $this->obtenerEvidenciasReclamo($reclamo->id);
                $reclamo->evidencia_principal = $reclamo->evidencias->first();

                return $reclamo;
            })
            ->values();
    }

    private function formatearCompra($compra)
    {
        $pedido = $this->obtenerPedido($compra->pedido_id ?? null);
        $detalles = $this->obtenerDetallesCompra($compra->id);
        $reclamos = $this->obtenerReclamosCompra($compra->id);

        $subtotal = $detalles->sum(function ($detalle) {
            return (float) ($detalle->subtotal_calculado ?? 0);
        });

        $totalRegistrado = (float) ($compra->total ?? $subtotal);

        $creditoReclamos = $reclamos->sum(function ($reclamo) {
            return (float) ($reclamo->valor_credito ?? 0);
        });

        return [
            'id' => $compra->id,
            'proveedor_id' => $compra->proveedor_id ?? null,
            'pedido_id' => $compra->pedido_id ?? null,
            'fecha_compra' => $compra->fecha_compra ?? $compra->fecha ?? $compra->created_at ?? null,
            'estado' => $compra->estado ?? 'pendiente',
            'total' => $totalRegistrado,
            'observaciones' => $compra->observaciones ?? '',
            'pedido' => $pedido,
            'detalles' => $detalles,
            'reclamos' => $reclamos,
            'subtotal_calculado' => $subtotal,
            'credito_reclamos' => $creditoReclamos,
            'total_final' => max(0, $totalRegistrado - $creditoReclamos),
            'created_at' => $compra->created_at ?? null,
            'updated_at' => $compra->updated_at ?? null,
        ];
    }

    private function obtenerComprasProveedor($proveedorId, $desde = null, $hasta = null)
    {
        if (!$proveedorId || !$this->tieneTabla('compras')) {
            return collect();
        }

        $query = DB::table('compras')
            ->where('proveedor_id', $proveedorId);

        if ($desde) {
            $query->whereDate('fecha_compra', '>=', $desde);
        }

        if ($hasta) {
            $query->whereDate('fecha_compra', '<=', $hasta);
        }

        return $query
            ->orderBy('fecha_compra', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($compra) {
                return $this->formatearCompra($compra);
            })
            ->values();
    }

    private function obtenerReclamosProveedor($proveedorId, $desde = null, $hasta = null)
    {
        if (!$proveedorId || !$this->tieneTabla('reclamos_proveedores')) {
            return collect();
        }

        $query = DB::table('reclamos_proveedores')
            ->where('proveedor_id', $proveedorId);

        if ($desde) {
            $query->whereDate('fecha_reclamo', '>=', $desde);
        }

        if ($hasta) {
            $query->whereDate('fecha_reclamo', '<=', $hasta);
        }

        return $query
            ->orderBy('fecha_reclamo', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($reclamo) {
                $flor = $this->obtenerFlor($reclamo->flor_id ?? null);

                $compra = null;
                $pedido = null;

                if ($this->tieneTabla('compras')) {
                    $compra = DB::table('compras')
                        ->where('id', $reclamo->compra_id)
                        ->first();

                    if ($compra) {
                        $pedido = $this->obtenerPedido($compra->pedido_id ?? null);
                    }
                }

                $evidencias = $this->obtenerEvidenciasReclamo($reclamo->id);
                $evidenciaPrincipal = $evidencias->first();

                return [
                    'id' => $reclamo->id,
                    'proveedor_id' => $reclamo->proveedor_id,
                    'compra_id' => $reclamo->compra_id,
                    'flor_id' => $reclamo->flor_id,
                    'fecha_reclamo' => $reclamo->fecha_reclamo,
                    'cantidad_afectada' => (float) ($reclamo->cantidad_afectada ?? 0),
                    'valor_credito' => (float) ($reclamo->valor_credito ?? 0),
                    'descripcion' => $reclamo->descripcion ?? '',
                    'estado' => $reclamo->estado ?? 'pendiente',
                    'flor' => $flor,
                    'compra' => $compra,
                    'pedido' => $pedido,
                    'evidencias' => $evidencias,
                    'evidencia_principal' => $evidenciaPrincipal,
                    'evidencia_url' => $evidenciaPrincipal['url'] ?? null,
                    'created_at' => $reclamo->created_at ?? null,
                    'updated_at' => $reclamo->updated_at ?? null,
                ];
            })
            ->values();
    }

    private function obtenerPOsProveedor($compras)
    {
        return $compras
            ->map(function ($compra) {
                $pedido = $compra['pedido'] ?? null;

                if (!$pedido) {
                    return null;
                }

                return [
                    'pedido_id' => $pedido->id ?? null,
                    'numero_po' => $pedido->numero_po ?? null,
                    'cliente' => $pedido->cliente ?? null,
                    'fecha_pedido' => $pedido->fecha_pedido ?? null,
                    'fecha_entrega' => $pedido->fecha_entrega ?? null,
                    'estado' => $pedido->estado ?? null,
                    'compra_id' => $compra['id'],
                    'fecha_compra' => $compra['fecha_compra'],
                    'total_compra' => $compra['total'],
                    'total_final' => $compra['total_final'],
                    'detalles' => $compra['detalles'],
                ];
            })
            ->filter()
            ->unique('pedido_id')
            ->values();
    }

    public function datos(Request $request)
    {
        try {
            $proveedorId = $this->obtenerProveedorIdDesdeRequest($request);

            if (!$proveedorId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudo identificar el proveedor del usuario. Verifica que el usuario tenga proveedor_id vinculado.',
                    'data' => null,
                ], 403);
            }

            $proveedor = $this->obtenerProveedor($proveedorId);

            if (!$proveedor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Proveedor no encontrado.',
                    'data' => null,
                ], 404);
            }

            $desde = $request->get('desde') ?: now()->startOfMonth()->format('Y-m-d');
            $hasta = $request->get('hasta') ?: now()->endOfMonth()->format('Y-m-d');

            $compras = $this->obtenerComprasProveedor($proveedorId, $desde, $hasta);
            $reclamos = $this->obtenerReclamosProveedor($proveedorId, $desde, $hasta);
            $pos = $this->obtenerPOsProveedor($compras);

            $totalCompras = $compras->sum(function ($compra) {
                return (float) ($compra['total'] ?? 0);
            });

            $totalCreditos = $reclamos->sum(function ($reclamo) {
                return (float) ($reclamo['valor_credito'] ?? 0);
            });

            $floresCompradas = $compras->sum(function ($compra) {
                return collect($compra['detalles'])->sum(function ($detalle) {
                    return (float) ($detalle->cantidad ?? 0);
                });
            });

            $floresAfectadas = $reclamos->sum(function ($reclamo) {
                return (float) ($reclamo['cantidad_afectada'] ?? 0);
            });

            return response()->json([
                'success' => true,
                'message' => 'Panel de proveedor cargado correctamente.',
                'data' => [
                    'proveedor' => $proveedor,
                    'desde' => $desde,
                    'hasta' => $hasta,
                    'resumen' => [
                        'total_compras' => $totalCompras,
                        'total_creditos' => $totalCreditos,
                        'total_final' => max(0, $totalCompras - $totalCreditos),
                        'cantidad_compras' => $compras->count(),
                        'cantidad_pos' => $pos->count(),
                        'cantidad_reclamos' => $reclamos->count(),
                        'flores_compradas' => $floresCompradas,
                        'flores_afectadas' => $floresAfectadas,
                    ],
                    'compras' => $compras,
                    'pos' => $pos,
                    'reclamos' => $reclamos,
                ],
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar panel del proveedor.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
