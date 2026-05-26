<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Resumen</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
            margin: 24px;
        }

        .header {
            width: 100%;
            padding: 18px 22px;
            border-radius: 14px;
            background: #f8fffb;
            border: 1px solid #cfead8;
            margin-bottom: 12px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .empresa-info {
            width: 75%;
        }

        .logo-container {
            width: 25%;
            text-align: right;
        }

        .logo-box {
            display: inline-block;
            padding: 8px;
            border-radius: 14px;
            border: 1px solid #d9eee1;
            background: #ffffff;
        }

        .logo {
            width: 72px;
            height: auto;
            max-height: 72px;
        }

        .empresa-nombre {
            font-size: 26px;
            font-weight: bold;
            color: #065f46;
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        .empresa-subtitulo {
            font-size: 15px;
            color: #166534;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .empresa-detalles {
            font-size: 11.5px;
            line-height: 1.7;
            color: #374151;
        }

        .empresa-detalles strong {
            color: #1f2937;
        }

        .header-line {
            width: 100%;
            height: 3px;
            background: #047857;
            border-radius: 20px;
            margin-bottom: 18px;
        }

        .document-title {
            background: #064420;
            color: #ffffff;
            padding: 11px 14px;
            margin-bottom: 14px;
            border-radius: 8px;
        }

        .document-title h2 {
            margin: 0;
            font-size: 17px;
        }

        .document-title p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #d1fae5;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .stats-table td {
            width: 33.33%;
            padding: 6px;
            border: none;
        }

        .stat-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px;
            background: #ffffff;
        }

        .stat-label {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 17px;
            font-weight: bold;
            color: #064420;
        }

        .section-title {
            margin-top: 18px;
            margin-bottom: 8px;
            color: #047857;
            font-size: 12px;
            font-weight: bold;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }

        .detalle-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .detalle-table th {
            background: #111827;
            color: #ffffff;
            padding: 8px;
            font-size: 10px;
            text-align: left;
            border: none;
        }

        .detalle-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 7px;
            font-size: 10px;
        }

        .detalle-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            font-size: 9px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>

<body>
@php
    $moneda = $configuracion->simbolo_moneda ?? '$';
    $nombreSistema = $configuracion->nombre_sistema ?? 'Sistema Flores';
    $nombreEmpresa = $configuracion->nombre_empresa ?? 'Flor Export S.A.';
    $ciudad = $configuracion->ciudad ?? '';
    $pais = $configuracion->pais ?? '';
    $ubicacion = trim($ciudad . ($pais ? ', ' . $pais : ''));
@endphp

<div class="header">
    <table class="header-table">
        <tr>
            <td class="empresa-info">
                <div class="empresa-nombre">{{ $nombreSistema }}</div>
                <div class="empresa-subtitulo">{{ $nombreEmpresa }}</div>

                <div class="empresa-detalles">
                    @if(!empty($configuracion->ruc))
                        <div><strong>RUC:</strong> {{ $configuracion->ruc }}</div>
                    @endif

                    @if(!empty($configuracion->email))
                        <div><strong>Email:</strong> {{ $configuracion->email }}</div>
                    @endif

                    @if(!empty($configuracion->telefono))
                        <div><strong>Teléfono:</strong> {{ $configuracion->telefono }}</div>
                    @endif

                    @if(!empty($configuracion->direccion))
                        <div><strong>Dirección:</strong> {{ $configuracion->direccion }}</div>
                    @endif

                    @if($ubicacion)
                        <div>{{ $ubicacion }}</div>
                    @endif
                </div>
            </td>

            <td class="logo-container">
                @if(!empty($logoBase64))
                    <div class="logo-box">
                        <img src="{{ $logoBase64 }}" class="logo">
                    </div>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="header-line"></div>

<div class="document-title">
    <h2>Reporte Resumen General</h2>
    <p>Documento generado automáticamente por {{ $nombreSistema }}</p>
</div>

<table class="stats-table">
    <tr>
        <td>
            <div class="stat-box">
                <div class="stat-label">Pedidos</div>
                <div class="stat-value">{{ $totalPedidos }}</div>
            </div>
        </td>

        <td>
            <div class="stat-box">
                <div class="stat-label">Compras</div>
                <div class="stat-value">{{ $totalCompras }}</div>
            </div>
        </td>

        <td>
            <div class="stat-box">
                <div class="stat-label">Clientes</div>
                <div class="stat-value">{{ $totalClientes }}</div>
            </div>
        </td>
    </tr>

    <tr>
        <td>
            <div class="stat-box">
                <div class="stat-label">Proveedores</div>
                <div class="stat-value">{{ $totalProveedores }}</div>
            </div>
        </td>

        <td>
            <div class="stat-box">
                <div class="stat-label">Reclamos</div>
                <div class="stat-value">{{ $totalReclamos }}</div>
            </div>
        </td>

        <td>
            <div class="stat-box">
                <div class="stat-label">Ganancia estimada</div>
                <div class="stat-value">
                    {{ $moneda }}{{ number_format($gananciaEstimada ?? 0, 2) }}
                </div>
            </div>
        </td>
    </tr>
</table>

<div class="section-title">Resumen financiero</div>

<table class="detalle-table">
    <thead>
        <tr>
            <th>Concepto</th>
            <th class="text-right">Valor</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Total vendido</td>
            <td class="text-right">{{ $moneda }}{{ number_format($totalVendido ?? 0, 2) }}</td>
        </tr>

        <tr>
            <td>Total comprado</td>
            <td class="text-right">{{ $moneda }}{{ number_format($totalComprado ?? 0, 2) }}</td>
        </tr>

        <tr>
            <td>Ganancia estimada</td>
            <td class="text-right">{{ $moneda }}{{ number_format($gananciaEstimada ?? 0, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="section-title">Últimos pedidos</div>

<table class="detalle-table">
    <thead>
        <tr>
            <th>PO</th>
            <th>Cliente</th>
            <th>Estado</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>

    <tbody>
        @forelse($ultimosPedidos as $pedido)
            <tr>
                <td>{{ $pedido->numero_po ?? 'PO-' . $pedido->id }}</td>
                <td>{{ $pedido->cliente->nombre ?? 'Sin cliente' }}</td>
                <td>{{ ucfirst($pedido->estado ?? 'pendiente') }}</td>
                <td class="text-right">{{ $moneda }}{{ number_format($pedido->total ?? 0, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay pedidos registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="section-title">Últimas compras</div>

<table class="detalle-table">
    <thead>
        <tr>
            <th>Compra</th>
            <th>Proveedor</th>
            <th>Estado</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>

    <tbody>
        @forelse($ultimasCompras as $compra)
            <tr>
                <td>#{{ $compra->id }}</td>
                <td>{{ $compra->proveedor->empresa ?? $compra->proveedor->nombre ?? 'Sin proveedor' }}</td>
                <td>{{ ucfirst($compra->estado ?? 'pendiente') }}</td>
                <td class="text-right">{{ $moneda }}{{ number_format($compra->total ?? 0, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay compras registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="section-title">Reclamos pendientes</div>

<table class="detalle-table">
    <thead>
        <tr>
            <th>Proveedor</th>
            <th>Flor</th>
            <th>Fecha</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>
        @forelse($reclamosPendientes as $reclamo)
            <tr>
                <td>{{ $reclamo->proveedor->empresa ?? $reclamo->proveedor->nombre ?? 'Sin proveedor' }}</td>
                <td>{{ $reclamo->flor->nombre ?? 'Flor no registrada' }}</td>
                <td>{{ $reclamo->fecha_reclamo ?? 'No definida' }}</td>
                <td>{{ ucfirst($reclamo->estado ?? 'pendiente') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay reclamos pendientes.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    {{ $nombreSistema }} - {{ $nombreEmpresa }}
    <br>
    Documento generado automáticamente. Este archivo no requiere firma física.
</div>

</body>
</html>
