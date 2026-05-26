<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;

class ProveedorPdfController extends Controller
{
    private function existeTabla($tabla)
    {
        return Schema::hasTable($tabla);
    }

    private function obtenerProveedor($proveedorId)
    {
        if (!$proveedorId || !$this->existeTabla('proveedores')) {
            abort(404, 'Proveedor no encontrado.');
        }

        $proveedor = DB::table('proveedores')
            ->where('id', $proveedorId)
            ->first();

        if (!$proveedor) {
            abort(404, 'Proveedor no encontrado.');
        }

        return $proveedor;
    }

    private function obtenerPedido($pedidoId)
    {
        if (!$pedidoId || !$this->existeTabla('pedidos')) {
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

        return $pedido;
    }

    private function obtenerFlor($florId)
    {
        if (!$florId || !$this->existeTabla('flores')) {
            return null;
        }

        return DB::table('flores')
            ->where('id', $florId)
            ->first();
    }

    private function obtenerDetallesCompra($compraId)
    {
        if (!$compraId || !$this->existeTabla('detalle_compra')) {
            return collect();
        }

        return DB::table('detalle_compra')
            ->where('compra_id', $compraId)
            ->get()
            ->map(function ($detalle) {
                $detalle->flor = $this->obtenerFlor($detalle->flor_id);

                $cantidad = (float) ($detalle->cantidad ?? 0);
                $precio = (float) ($detalle->precio_unitario ?? 0);

                $detalle->subtotal_calculado = (float) ($detalle->subtotal ?? ($cantidad * $precio));

                return $detalle;
            })
            ->values();
    }

    private function obtenerReclamosCompra($compraId)
    {
        if (!$compraId || !$this->existeTabla('reclamos_proveedores')) {
            return collect();
        }

        return DB::table('reclamos_proveedores')
            ->where('compra_id', $compraId)
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($reclamo) {
                $reclamo->flor = $this->obtenerFlor($reclamo->flor_id);
                return $reclamo;
            })
            ->values();
    }

    private function obtenerComprasProveedor($proveedorId, $desde = null, $hasta = null)
    {
        if (!$this->existeTabla('compras')) {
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
            ->orderBy('fecha_compra', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($compra) {
                $compra->pedido = $this->obtenerPedido($compra->pedido_id);
                $compra->detalles = $this->obtenerDetallesCompra($compra->id);
                $compra->reclamos = $this->obtenerReclamosCompra($compra->id);

                $compra->subtotal_calculado = $compra->detalles->sum('subtotal_calculado');
                $compra->total_calculado = (float) ($compra->total ?? $compra->subtotal_calculado);

                $compra->credito_reclamos = $compra->reclamos->sum(function ($reclamo) {
                    return (float) ($reclamo->valor_credito ?? 0);
                });

                $compra->total_final = max(0, $compra->total_calculado - $compra->credito_reclamos);

                return $compra;
            })
            ->values();
    }

    private function obtenerReclamosProveedor($proveedorId, $desde = null, $hasta = null)
    {
        if (!$this->existeTabla('reclamos_proveedores')) {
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
            ->orderBy('fecha_reclamo', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($reclamo) {
                $reclamo->flor = $this->obtenerFlor($reclamo->flor_id);
                return $reclamo;
            })
            ->values();
    }

    private function prepararReporte($proveedorId, Request $request)
    {
        $proveedor = $this->obtenerProveedor($proveedorId);

        $desde = $request->get('desde');
        $hasta = $request->get('hasta');

        if (!$desde) {
            $desde = now()->startOfMonth()->format('Y-m-d');
        }

        if (!$hasta) {
            $hasta = now()->endOfMonth()->format('Y-m-d');
        }

        $compras = $this->obtenerComprasProveedor($proveedorId, $desde, $hasta);
        $reclamos = $this->obtenerReclamosProveedor($proveedorId, $desde, $hasta);

        $totalCompras = $compras->sum(function ($compra) {
            return (float) ($compra->total_calculado ?? 0);
        });

        $totalCreditos = $reclamos->sum(function ($reclamo) {
            return (float) ($reclamo->valor_credito ?? 0);
        });

        $totalFinal = max(0, $totalCompras - $totalCreditos);

        $totalFloresCompradas = $compras->sum(function ($compra) {
            return $compra->detalles->sum(function ($detalle) {
                return (float) ($detalle->cantidad ?? 0);
            });
        });

        $totalFloresAfectadas = $reclamos->sum(function ($reclamo) {
            return (float) ($reclamo->cantidad_afectada ?? 0);
        });

        return [
            'proveedor' => $proveedor,
            'compras' => $compras,
            'reclamos' => $reclamos,
            'desde' => $desde,
            'hasta' => $hasta,
            'resumen' => [
                'total_compras' => $totalCompras,
                'total_creditos' => $totalCreditos,
                'total_final' => $totalFinal,
                'cantidad_compras' => $compras->count(),
                'cantidad_reclamos' => $reclamos->count(),
                'total_flores_compradas' => $totalFloresCompradas,
                'total_flores_afectadas' => $totalFloresAfectadas,
            ],
            'fecha_generacion' => now()->format('Y-m-d H:i:s'),
        ];
    }

    public function ver(Request $request, $proveedorId)
    {
        try {
            $data = $this->prepararReporte($proveedorId, $request);

            $pdf = Pdf::loadView('pdf.proveedor.reporte', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->stream('reporte-proveedor-' . $proveedorId . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al visualizar reporte de proveedor: ' . $e->getMessage());
        }
    }

    public function descargar(Request $request, $proveedorId)
    {
        try {
            $data = $this->prepararReporte($proveedorId, $request);

            $pdf = Pdf::loadView('pdf.proveedor.reporte', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->download('reporte-proveedor-' . $proveedorId . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al descargar reporte de proveedor: ' . $e->getMessage());
        }
    }
}
