<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Proveedor</title>

    <style>
        @page {
            margin: 28px 34px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
            background: #ffffff;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #14532d;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #064e3b;
            margin-bottom: 3px;
        }

        .brand-subtitle {
            color: #64748b;
            font-size: 11px;
        }

        .title-box {
            text-align: right;
        }

        .document-title {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
        }

        .document-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .period-box {
            display: inline-block;
            margin-top: 7px;
            background: #ecfdf5;
            color: #166534;
            border-radius: 14px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: bold;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 16px;
        }

        .info-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            background: #f8fafc;
            vertical-align: top;
        }

        .info-title {
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .info-main {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 4px;
        }

        .info-line {
            font-size: 10px;
            color: #475569;
            margin-bottom: 3px;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 18px;
        }

        .summary-card {
            border-radius: 12px;
            padding: 12px;
            vertical-align: top;
            color: #111827;
            border: 1px solid #e5e7eb;
        }

        .summary-card.green {
            background: #ecfdf5;
            border-color: #bbf7d0;
        }

        .summary-card.red {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .summary-card.blue {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .summary-card.dark {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .summary-label {
            font-size: 10px;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
        }

        .summary-value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #064e3b;
            margin: 16px 0 8px 0;
            border-left: 5px solid #16a34a;
            padding-left: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            background: #111827;
            color: #ffffff;
            font-size: 9px;
            text-transform: uppercase;
            padding: 8px 6px;
            text-align: left;
        }

        .items-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 7px 6px;
            vertical-align: top;
            font-size: 10px;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .muted {
            color: #64748b;
            font-size: 9px;
        }

        .money {
            font-weight: bold;
            color: #064e3b;
        }

        .danger-money {
            font-weight: bold;
            color: #dc2626;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 14px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status.pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .status.revisado {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status.aprobado,
        .status.recibida,
        .status.confirmada {
            background: #dcfce7;
            color: #166534;
        }

        .status.rechazado,
        .status.cancelada {
            background: #fee2e2;
            color: #991b1b;
        }

        .totals {
            width: 48%;
            margin-left: auto;
            margin-top: 16px;
        }

        .totals td {
            padding: 7px 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .totals .label {
            color: #475569;
        }

        .totals .value {
            text-align: right;
            font-weight: bold;
        }

        .totals .final {
            background: #ecfdf5;
            color: #064e3b;
            font-size: 14px;
        }

        .empty {
            padding: 14px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
        }

        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e5e7eb;
            padding-top: 7px;
        }

        .footer-table {
            width: 100%;
        }
    </style>
</head>

<body>
    <table class="header">
        <tr>
            <td>
                <div class="brand">Sistema Flores</div>
                <div class="brand-subtitle">Reporte mensual de proveedor</div>
            </td>

            <td class="title-box">
                <div class="document-title">REPORTE DE PROVEEDOR</div>
                <div class="document-subtitle">
                    Proveedor #{{ $proveedor->id }}
                </div>
                <div class="period-box">
                    {{ $desde }} al {{ $hasta }}
                </div>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-card" width="49%">
                <div class="info-title">Información del proveedor</div>
                <div class="info-main">
                    {{ $proveedor->empresa ?? $proveedor->finca ?? $proveedor->nombre ?? 'Proveedor' }}
                </div>
                <div class="info-line">
                    Contacto: {{ $proveedor->nombre ?? 'No registrado' }}
                </div>
                <div class="info-line">
                    Email: {{ $proveedor->email ?? 'No registrado' }}
                </div>
                <div class="info-line">
                    Teléfono: {{ $proveedor->telefono ?? 'No registrado' }}
                </div>
                <div class="info-line">
                    Dirección: {{ $proveedor->direccion ?? 'No registrada' }}
                </div>
                <div class="info-line">
                    Ciudad: {{ $proveedor->ciudad ?? 'No registrada' }}
                </div>
            </td>

            <td width="2%"></td>

            <td class="info-card" width="49%">
                <div class="info-title">Datos del reporte</div>
                <div class="info-main">
                    Resumen de entregas y créditos
                </div>
                <div class="info-line">
                    Desde: {{ $desde }}
                </div>
                <div class="info-line">
                    Hasta: {{ $hasta }}
                </div>
                <div class="info-line">
                    Generado: {{ $fecha_generacion }}
                </div>
                <div class="info-line">
                    Estado proveedor: {{ ucfirst($proveedor->estado ?? 'activo') }}
                </div>
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-card green" width="24%">
                <div class="summary-label">Total compras</div>
                <div class="summary-value">
                    ${{ number_format((float)($resumen['total_compras'] ?? 0), 2) }}
                </div>
            </td>

            <td width="1%"></td>

            <td class="summary-card red" width="24%">
                <div class="summary-label">Créditos/reclamos</div>
                <div class="summary-value">
                    ${{ number_format((float)($resumen['total_creditos'] ?? 0), 2) }}
                </div>
            </td>

            <td width="1%"></td>

            <td class="summary-card blue" width="24%">
                <div class="summary-label">Total final</div>
                <div class="summary-value">
                    ${{ number_format((float)($resumen['total_final'] ?? 0), 2) }}
                </div>
            </td>

            <td width="1%"></td>

            <td class="summary-card dark" width="24%">
                <div class="summary-label">Compras / Reclamos</div>
                <div class="summary-value">
                    {{ $resumen['cantidad_compras'] ?? 0 }} / {{ $resumen['cantidad_reclamos'] ?? 0 }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Compras realizadas al proveedor</div>

    @if (($compras ?? collect())->count() > 0)
        <table class="items-table">
            <thead>
                <tr>
                    <th width="10%">Fecha</th>
                    <th width="10%">Compra</th>
                    <th width="13%">PO</th>
                    <th width="12%">Estado</th>
                    <th width="15%" class="text-right">Total compra</th>
                    <th width="15%" class="text-right">Créditos</th>
                    <th width="15%" class="text-right">Total final</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($compras as $compra)
                    @php
                        $estadoCompra = strtolower($compra->estado ?? 'pendiente');
                    @endphp

                    <tr>
                        <td>{{ $compra->fecha_compra ?? '-' }}</td>

                        <td>
                            <strong>#{{ $compra->id }}</strong>
                        </td>

                        <td>
                            {{ $compra->pedido->numero_po ?? 'Sin PO' }}
                            <br>
                            <span class="muted">
                                Pedido #{{ $compra->pedido->id ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $estadoCompra }}">
                                {{ ucfirst($estadoCompra) }}
                            </span>
                        </td>

                        <td class="text-right money">
                            ${{ number_format((float)($compra->total_calculado ?? 0), 2) }}
                        </td>

                        <td class="text-right danger-money">
                            -${{ number_format((float)($compra->credito_reclamos ?? 0), 2) }}
                        </td>

                        <td class="text-right money">
                            ${{ number_format((float)($compra->total_final ?? 0), 2) }}
                        </td>
                    </tr>

                    @if (($compra->detalles ?? collect())->count() > 0)
                        <tr>
                            <td colspan="7">
                                <strong>Flores entregadas:</strong>
                                <br>
                                @foreach ($compra->detalles as $detalle)
                                    <span class="muted">
                                        {{ $detalle->flor->nombre ?? 'Flor' }}
                                        {{ $detalle->flor->variedad ? ' - ' . $detalle->flor->variedad : '' }}
                                        {{ $detalle->flor->color ? ' - ' . $detalle->flor->color : '' }}
                                        |
                                        Cantidad: {{ number_format((float)($detalle->cantidad ?? 0), 0) }}
                                        |
                                        Precio: ${{ number_format((float)($detalle->precio_unitario ?? 0), 2) }}
                                        |
                                        Subtotal: ${{ number_format((float)($detalle->subtotal_calculado ?? 0), 2) }}
                                    </span>
                                    <br>
                                @endforeach
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">
            No hay compras registradas para este proveedor en el periodo seleccionado.
        </div>
    @endif

    <div class="section-title">Reclamos y créditos aplicados</div>

    @if (($reclamos ?? collect())->count() > 0)
        <table class="items-table">
            <thead>
                <tr>
                    <th width="10%">Fecha</th>
                    <th width="10%">Compra</th>
                    <th width="22%">Flor afectada</th>
                    <th width="13%" class="text-center">Cantidad</th>
                    <th width="15%" class="text-right">Crédito</th>
                    <th width="12%">Estado</th>
                    <th width="18%">Descripción</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($reclamos as $reclamo)
                    @php
                        $estadoReclamo = strtolower($reclamo->estado ?? 'pendiente');
                    @endphp

                    <tr>
                        <td>{{ $reclamo->fecha_reclamo ?? '-' }}</td>

                        <td>#{{ $reclamo->compra_id ?? '-' }}</td>

                        <td>
                            <strong>{{ $reclamo->flor->nombre ?? 'Flor' }}</strong>
                            <br>
                            <span class="muted">
                                {{ $reclamo->flor->variedad ?? '-' }} · {{ $reclamo->flor->color ?? '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            {{ number_format((float)($reclamo->cantidad_afectada ?? 0), 0) }}
                        </td>

                        <td class="text-right danger-money">
                            -${{ number_format((float)($reclamo->valor_credito ?? 0), 2) }}
                        </td>

                        <td>
                            <span class="status {{ $estadoReclamo }}">
                                {{ ucfirst($estadoReclamo) }}
                            </span>
                        </td>

                        <td>
                            {{ $reclamo->descripcion ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">
            No hay reclamos registrados para este proveedor en el periodo seleccionado.
        </div>
    @endif

    <table class="totals">
        <tr>
            <td class="label">Total de compras</td>
            <td class="value">
                ${{ number_format((float)($resumen['total_compras'] ?? 0), 2) }}
            </td>
        </tr>

        <tr>
            <td class="label">Total créditos por flor afectada</td>
            <td class="value danger-money">
                -${{ number_format((float)($resumen['total_creditos'] ?? 0), 2) }}
            </td>
        </tr>

        <tr class="final">
            <td class="label">
                <strong>Total a pagar al proveedor</strong>
            </td>
            <td class="value">
                <strong>${{ number_format((float)($resumen['total_final'] ?? 0), 2) }}</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Sistema Flores - Reporte generado automáticamente</td>
                <td style="text-align: right;">{{ $fecha_generacion }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
