<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;

class CompraPdfController extends Controller
{
    private function existeTabla($tabla)
    {
        return Schema::hasTable($tabla);
    }

    private function obtenerPedido($pedidoId)
    {
        if (!$pedidoId || !$this->existeTabla('pedidos')) {
            return null;
        }

        $pedido = DB::table('pedidos')->where('id', $pedidoId)->first();

        if (!$pedido) {
            return null;
        }

        $pedido->numero_po = $pedido->numero_po
            ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

        return $pedido;
    }

    private function obtenerProveedor($proveedorId)
    {
        if (!$proveedorId || !$this->existeTabla('proveedores')) {
            return null;
        }

        return DB::table('proveedores')->where('id', $proveedorId)->first();
    }

    private function obtenerFlor($florId)
    {
        if (!$florId || !$this->existeTabla('flores')) {
            return null;
        }

        return DB::table('flores')->where('id', $florId)->first();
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
                $detalle->flor = $this->obtenerFlor($detalle->flor_id ?? null);

                $cantidad = (float) ($detalle->cantidad ?? 0);
                $precio = (float) ($detalle->precio_unitario ?? $detalle->precio ?? 0);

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
                $reclamo->flor = $this->obtenerFlor($reclamo->flor_id ?? null);
                return $reclamo;
            })
            ->values();
    }

    private function prepararCompra($id)
    {
        if (!$this->existeTabla('compras')) {
            abort(500, 'La tabla compras no existe.');
        }

        $compra = DB::table('compras')->where('id', $id)->first();

        if (!$compra) {
            abort(404, 'Compra no encontrada.');
        }

        $compra->proveedor = $this->obtenerProveedor($compra->proveedor_id ?? null);
        $compra->pedido = $this->obtenerPedido($compra->pedido_id ?? null);
        $compra->detalles = $this->obtenerDetallesCompra($compra->id);
        $compra->reclamos = $this->obtenerReclamosCompra($compra->id);

        $compra->subtotal_calculado = $compra->detalles->sum('subtotal_calculado');
        $compra->credito_reclamos = $compra->reclamos->sum(function ($reclamo) {
            return (float) ($reclamo->valor_credito ?? 0);
        });

        $compra->total_calculado = (float) ($compra->total ?? $compra->subtotal_calculado);
        $compra->total_final = max(0, $compra->total_calculado - $compra->credito_reclamos);

        return $compra;
    }

    public function ver($id)
    {
        try {
            $compra = $this->prepararCompra($id);

            $pdf = Pdf::loadView('pdf.compras.compra', [
                'compra' => $compra,
                'fecha_generacion' => now()->format('Y-m-d H:i:s'),
            ])->setPaper('a4', 'portrait');

            return $pdf->stream('compra-' . $compra->id . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al visualizar PDF de compra: ' . $e->getMessage());
        }
    }

    public function descargar($id)
    {
        try {
            $compra = $this->prepararCompra($id);

            $pdf = Pdf::loadView('pdf.compras.compra', [
                'compra' => $compra,
                'fecha_generacion' => now()->format('Y-m-d H:i:s'),
            ])->setPaper('a4', 'portrait');

            return $pdf->download('compra-' . $compra->id . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al generar PDF de compra: ' . $e->getMessage());
        }
    }
}
