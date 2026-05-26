<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Compra;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteExcelController extends Controller
{
    public function resumen()
    {
        $pedidos = Pedido::with(['cliente', 'vendedor'])
            ->orderBy('id', 'desc')
            ->get();

        $compras = Compra::with(['proveedor', 'pedido.cliente'])
            ->orderBy('id', 'desc')
            ->get();

        $filename = 'reporte-general.csv';

        return new StreamedResponse(function () use ($pedidos, $compras) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['REPORTE GENERAL DEL SISTEMA'], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['PEDIDOS'], ';');
            fputcsv($handle, ['ID', 'PO', 'Cliente', 'Vendedor', 'Fecha Pedido', 'Fecha Entrega', 'Estado', 'Total'], ';');

            foreach ($pedidos as $pedido) {
                fputcsv($handle, [
                    $pedido->id,
                    $pedido->numero_po,
                    $pedido->cliente->nombre ?? '',
                    $pedido->vendedor->nombre ?? '',
                    $pedido->fecha_pedido,
                    $pedido->fecha_entrega,
                    $pedido->estado,
                    $pedido->total
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['COMPRAS'], ';');
            fputcsv($handle, ['ID', 'PO Relacionado', 'Proveedor', 'Fecha Compra', 'Estado', 'Total'], ';');

            foreach ($compras as $compra) {
                fputcsv($handle, [
                    $compra->id,
                    $compra->pedido->numero_po ?? '',
                    $compra->proveedor->nombre ?? '',
                    $compra->fecha_compra,
                    $compra->estado,
                    $compra->total
                ], ';');
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function porFechas(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde'
        ]);

        $pedidos = Pedido::with(['cliente', 'vendedor'])
            ->whereBetween('fecha_pedido', [$request->desde, $request->hasta])
            ->orderBy('fecha_pedido', 'desc')
            ->get();

        $compras = Compra::with(['proveedor', 'pedido.cliente'])
            ->whereBetween('fecha_compra', [$request->desde, $request->hasta])
            ->orderBy('fecha_compra', 'desc')
            ->get();

        $filename = 'reporte-fechas-' . $request->desde . '-a-' . $request->hasta . '.csv';

        return new StreamedResponse(function () use ($pedidos, $compras, $request) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['REPORTE POR FECHAS'], ';');
            fputcsv($handle, ['Desde', $request->desde, 'Hasta', $request->hasta], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['PEDIDOS'], ';');
            fputcsv($handle, ['ID', 'PO', 'Cliente', 'Vendedor', 'Fecha Pedido', 'Fecha Entrega', 'Estado', 'Total'], ';');

            foreach ($pedidos as $pedido) {
                fputcsv($handle, [
                    $pedido->id,
                    $pedido->numero_po,
                    $pedido->cliente->nombre ?? '',
                    $pedido->vendedor->nombre ?? '',
                    $pedido->fecha_pedido,
                    $pedido->fecha_entrega,
                    $pedido->estado,
                    $pedido->total
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['COMPRAS'], ';');
            fputcsv($handle, ['ID', 'PO Relacionado', 'Proveedor', 'Fecha Compra', 'Estado', 'Total'], ';');

            foreach ($compras as $compra) {
                fputcsv($handle, [
                    $compra->id,
                    $compra->pedido->numero_po ?? '',
                    $compra->proveedor->nombre ?? '',
                    $compra->fecha_compra,
                    $compra->estado,
                    $compra->total
                ], ';');
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }
}
