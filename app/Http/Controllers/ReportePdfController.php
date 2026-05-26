<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\ReclamoProveedor;
use App\Models\Configuracion;
use Illuminate\Http\Request;

class ReportePdfController extends Controller
{
    public function resumen()
    {
        $configuracion = $this->obtenerConfiguracion();
        $logoBase64 = $this->obtenerLogoBase64($configuracion);

        $totalPedidos = Pedido::count();
        $totalCompras = Compra::count();
        $totalClientes = Cliente::count();
        $totalProveedores = Proveedor::count();
        $totalReclamos = ReclamoProveedor::count();

        $totalVendido = Pedido::sum('total');
        $totalComprado = Compra::sum('total');
        $gananciaEstimada = $totalVendido - $totalComprado;

        $ultimosPedidos = Pedido::with(['cliente', 'vendedor'])
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        $ultimasCompras = Compra::with(['proveedor', 'pedido'])
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        $reclamosPendientes = ReclamoProveedor::with([
                'proveedor',
                'flor',
                'compra'
            ])
            ->where('estado', 'pendiente')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        $pdf = app('dompdf.wrapper');

        $pdf->loadView('pdf.reportes.resumen', [
            'configuracion' => $configuracion,
            'logoBase64' => $logoBase64,
            'totalPedidos' => $totalPedidos,
            'totalCompras' => $totalCompras,
            'totalClientes' => $totalClientes,
            'totalProveedores' => $totalProveedores,
            'totalReclamos' => $totalReclamos,
            'totalVendido' => $totalVendido,
            'totalComprado' => $totalComprado,
            'gananciaEstimada' => $gananciaEstimada,
            'ultimosPedidos' => $ultimosPedidos,
            'ultimasCompras' => $ultimasCompras,
            'reclamosPendientes' => $reclamosPendientes,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_resumen.pdf');
    }

    public function fechas(Request $request)
    {
        $configuracion = $this->obtenerConfiguracion();
        $logoBase64 = $this->obtenerLogoBase64($configuracion);

        $desde = $request->query('desde');
        $hasta = $request->query('hasta');

        $pedidos = Pedido::with(['cliente', 'vendedor'])
            ->when($desde, function ($query) use ($desde) {
                $query->whereDate('fecha_pedido', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('fecha_pedido', '<=', $hasta);
            })
            ->orderBy('fecha_pedido', 'desc')
            ->get();

        $compras = Compra::with(['proveedor', 'pedido'])
            ->when($desde, function ($query) use ($desde) {
                $query->whereDate('fecha_compra', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('fecha_compra', '<=', $hasta);
            })
            ->orderBy('fecha_compra', 'desc')
            ->get();

        $totalVendido = $pedidos->sum('total');
        $totalComprado = $compras->sum('total');
        $gananciaEstimada = $totalVendido - $totalComprado;

        $pdf = app('dompdf.wrapper');

        $pdf->loadView('pdf.reportes.fechas', [
            'configuracion' => $configuracion,
            'logoBase64' => $logoBase64,
            'desde' => $desde,
            'hasta' => $hasta,
            'pedidos' => $pedidos,
            'compras' => $compras,
            'totalVendido' => $totalVendido,
            'totalComprado' => $totalComprado,
            'gananciaEstimada' => $gananciaEstimada,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_fechas.pdf');
    }

    private function obtenerConfiguracion()
    {
        $configuracion = Configuracion::first();

        if (!$configuracion) {
            return (object) [
                'nombre_sistema' => 'Sistema Flores',
                'nombre_empresa' => 'Flor Export S.A.',
                'ruc' => '',
                'email' => 'correo@empresa.com',
                'telefono' => '0999999999',
                'direccion' => '',
                'ciudad' => 'Latacunga',
                'pais' => 'Ecuador',
                'simbolo_moneda' => '$',
                'logo' => null,
            ];
        }

        return $configuracion;
    }

    private function obtenerLogoBase64($configuracion)
    {
        if (empty($configuracion->logo)) {
            return null;
        }

        $rutaLogo = storage_path('app/public/' . $configuracion->logo);

        if (!file_exists($rutaLogo)) {
            return null;
        }

        $infoImagen = @getimagesize($rutaLogo);

        if (!$infoImagen || empty($infoImagen['mime'])) {
            return null;
        }

        $mime = $infoImagen['mime'];

        if (!in_array($mime, ['image/jpeg', 'image/png'])) {
            return null;
        }

        $contenido = file_get_contents($rutaLogo);

        if (!$contenido) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contenido);
    }
}
