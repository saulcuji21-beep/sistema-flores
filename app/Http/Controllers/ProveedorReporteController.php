<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\ReclamoProveedor;
use App\Models\Configuracion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Barryvdh\DomPDF\Facade\Pdf;

class ProveedorReporteController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Obtener usuario desde token
    |--------------------------------------------------------------------------
    |
    | Como el PDF se abre en una nueva pestaña, el navegador no envía
    | automáticamente el token Bearer del localStorage.
    |
    | Por eso el token se envía en la URL:
    | /proveedor-panel/reporte/pdf?token=TOKEN
    |
    | Esta función valida ese token y obtiene el usuario correspondiente.
    |
    */

    private function usuarioDesdeToken(Request $request)
    {
        $bearerToken = $request->bearerToken();
        $queryToken = $request->query('token');

        $token = $bearerToken ?: $queryToken;

        if (!$token) {
            return null;
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken) {
            return null;
        }

        return Usuario::with([
            'rol',
            'proveedor'
        ])->find($accessToken->tokenable_id);
    }

    /*
    |--------------------------------------------------------------------------
    | Reporte PDF del proveedor
    |--------------------------------------------------------------------------
    |
    | Genera un PDF con:
    | - Datos del proveedor
    | - Compras realizadas a ese proveedor
    | - Flores entregadas
    | - Reclamos recibidos por flor en mal estado
    |
    | Seguridad:
    | Solo muestra información del proveedor vinculado al usuario logueado.
    |
    */

    public function reportePdf(Request $request)
    {
        try {
            $usuario = $this->usuarioDesdeToken($request);

            if (!$usuario) {
                return response('Sesión no válida para generar reporte.', 401);
            }

            if (!$usuario->proveedor_id) {
                return response('Este usuario no tiene proveedor vinculado.', 403);
            }

            $proveedorId = $usuario->proveedor_id;

            $desde = $request->query('desde');
            $hasta = $request->query('hasta');

            $comprasQuery = Compra::with([
                'proveedor',
                'pedido.cliente',
                'encargado',
                'detalles.flor'
            ])->where('proveedor_id', $proveedorId);

            $reclamosQuery = ReclamoProveedor::with([
                'proveedor',
                'compra.pedido.cliente',
                'flor',
                'evidencias'
            ])->where('proveedor_id', $proveedorId);

            if ($desde && $hasta) {
                $comprasQuery->whereBetween('fecha_compra', [$desde, $hasta]);
                $reclamosQuery->whereBetween('fecha_reclamo', [$desde, $hasta]);
            }

            $compras = $comprasQuery
                ->orderBy('fecha_compra', 'desc')
                ->orderBy('id', 'desc')
                ->get();

            $reclamos = $reclamosQuery
                ->orderBy('fecha_reclamo', 'desc')
                ->orderBy('id', 'desc')
                ->get();

            $proveedor = $usuario->proveedor;

            $totalComprado = $compras->sum(function ($compra) {
                return floatval($compra->total ?? 0);
            });

            $totalEntregado = $compras->sum(function ($compra) {
                return $compra->detalles->sum(function ($detalle) {
                    return intval($detalle->cantidad ?? 0);
                });
            });

            $totalAfectado = $reclamos->sum(function ($reclamo) {
                return intval($reclamo->cantidad_afectada ?? 0);
            });

            $totalReclamos = $reclamos->count();

            $reclamosPendientes = $reclamos->where('estado', 'pendiente')->count();

            $configuracion = Configuracion::first();

            $pdf = Pdf::loadView('pdf.proveedor.reporte', [
                'configuracion' => $configuracion,
                'usuario' => $usuario,
                'proveedor' => $proveedor,
                'compras' => $compras,
                'reclamos' => $reclamos,
                'desde' => $desde,
                'hasta' => $hasta,
                'totalComprado' => $totalComprado,
                'totalEntregado' => $totalEntregado,
                'totalAfectado' => $totalAfectado,
                'totalReclamos' => $totalReclamos,
                'reclamosPendientes' => $reclamosPendientes,
            ])->setPaper('a4', 'portrait');

            $nombreArchivo = 'reporte-proveedor-' . ($proveedor->empresa ?? $proveedor->id ?? 'proveedor') . '.pdf';

            return $pdf->stream($nombreArchivo);

        } catch (\Exception $e) {
            return response('Error al generar reporte del proveedor: ' . $e->getMessage(), 500);
        }
    }
}
