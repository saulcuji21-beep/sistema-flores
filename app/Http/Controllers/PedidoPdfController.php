<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PedidoPdfController extends Controller
{
    public function descargar($id)
    {
        try {
            $pedido = DB::table('pedidos')->where('id', $id)->first();

            if (!$pedido) {
                abort(404, 'Pedido no encontrado.');
            }

            $cliente = DB::table('clientes')
                ->where('id', $pedido->cliente_id)
                ->first();

            $vendedor = null;

            if (!empty($pedido->vendedor_id)) {
                $vendedor = DB::table('usuarios')
                    ->where('id', $pedido->vendedor_id)
                    ->first();
            }

            $detalles = DB::table('detalle_pedido')
                ->where('pedido_id', $pedido->id)
                ->get()
                ->map(function ($detalle) {
                    $flor = DB::table('flores')
                        ->where('id', $detalle->flor_id)
                        ->first();

                    $detalle->flor = $flor;
                    $detalle->subtotal = (float) ($detalle->subtotal ?? (($detalle->cantidad ?? 0) * ($detalle->precio_unitario ?? 0)));

                    return $detalle;
                });

            $pedido->cliente = $cliente;
            $pedido->vendedor = $vendedor;
            $pedido->detalles = $detalles;
            $pedido->total_calculado = $detalles->sum('subtotal');
            $pedido->numero_po = $pedido->numero_po ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

            $pdf = Pdf::loadView('pdf.pedidos.pedido', [
                'pedido' => $pedido,
                'fecha_generacion' => now()->format('Y-m-d H:i:s'),
            ])->setPaper('a4', 'portrait');

            return $pdf->download('pedido-' . $pedido->numero_po . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al generar PDF del pedido: ' . $e->getMessage());
        }
    }

    public function ver($id)
    {
        try {
            $pedido = DB::table('pedidos')->where('id', $id)->first();

            if (!$pedido) {
                abort(404, 'Pedido no encontrado.');
            }

            $cliente = DB::table('clientes')
                ->where('id', $pedido->cliente_id)
                ->first();

            $vendedor = null;

            if (!empty($pedido->vendedor_id)) {
                $vendedor = DB::table('usuarios')
                    ->where('id', $pedido->vendedor_id)
                    ->first();
            }

            $detalles = DB::table('detalle_pedido')
                ->where('pedido_id', $pedido->id)
                ->get()
                ->map(function ($detalle) {
                    $flor = DB::table('flores')
                        ->where('id', $detalle->flor_id)
                        ->first();

                    $detalle->flor = $flor;
                    $detalle->subtotal = (float) ($detalle->subtotal ?? (($detalle->cantidad ?? 0) * ($detalle->precio_unitario ?? 0)));

                    return $detalle;
                });

            $pedido->cliente = $cliente;
            $pedido->vendedor = $vendedor;
            $pedido->detalles = $detalles;
            $pedido->total_calculado = $detalles->sum('subtotal');
            $pedido->numero_po = $pedido->numero_po ?? 'PO-' . str_pad($pedido->id, 3, '0', STR_PAD_LEFT);

            $pdf = Pdf::loadView('pdf.pedidos.pedido', [
                'pedido' => $pedido,
                'fecha_generacion' => now()->format('Y-m-d H:i:s'),
            ])->setPaper('a4', 'portrait');

            return $pdf->stream('pedido-' . $pedido->numero_po . '.pdf');

        } catch (\Throwable $e) {
            abort(500, 'Error al visualizar PDF del pedido: ' . $e->getMessage());
        }
    }
}
