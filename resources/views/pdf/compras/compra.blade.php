<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra #{{ $compra->id }}</title>

    <style>
        @page {
            margin: 28px 34px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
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

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 14px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            background: #dcfce7;
            color: #166534;
            margin-top: 7px;
        }

        .status.pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .status.cancelada,
        .status.rechazada {
            background: #fee2e2;
            color: #991b1b;
        }

        .status.recibida,
        .status.confirmada,
        .status.completada {
            background: #dcfce7;
            color: #166534;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 18px;
        }

        .info-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            background: #f8fafc;
            vertical-align: top;
        }

        .info-title {
            font-size: 11px;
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
            font-size: 11px;
            color: #475569;
            margin-bottom: 3px;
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
            font-size: 10px;
            text-transform: uppercase;
            padding: 9px 7px;
            text-align: left;
        }

        .items-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 7px;
            vertical-align: top;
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
            font-size: 10px;
        }

        .money {
            font-weight: bold;
            color: #064e3b;
        }

        .danger-money {
            font-weight: bold;
            color: #dc2626;
        }

        .totals {
            width: 45%;
            margin-left: auto;
            margin-top: 15px;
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

        .observaciones {
            margin-top: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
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
                <div class="brand-subtitle">Ventas · Compras · POs</div>
            </td>

            <td class="title-box">
                <div class="document-title">ORDEN DE COMPRA</div>
                <div class="document-subtitle">Compra #{{ $compra->id }}</div>

                @php
                    $estadoCompra = strtolower($compra->estado ?? 'pendiente');
                @endphp

                <div class="status {{ $estadoCompra }}">
                    {{ ucfirst($estadoCompra) }}
                </div>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-card" width="33%">
                <div class="info-title">Proveedor</div>
                <div class="info-main">
                    {{ $compra->proveedor->empresa ?? $compra->proveedor->finca ?? $compra->proveedor->nombre ?? 'Sin proveedor' }}
                </div>
                <div class="info-line">
                    Contacto: {{ $compra->proveedor->nombre ?? $compra->proveedor->contacto ?? 'No registrado' }}
                </div>
                <div class="info-line">
                    Email: {{ $compra->proveedor->email ?? 'No registrado' }}
                </div>
                <div class="info-line">
                    Teléfono: {{ $compra->proveedor->telefono ?? 'No registrado' }}
                </div>
            </td>

            <td width="2%"></td>

            <td class="info-card" width="31%">
                <div class="info-title">Pedido / PO asociado</div>
                <div class="info-main">
                    {{ $compra->pedido->numero_po ?? 'Sin PO' }}
                </div>
                <div class="info-line">
                    Pedido ID: {{ $compra->pedido->id ?? 'No vinculado' }}
                </div>
                <div class="info-line">
                    Fecha pedido: {{ $compra->pedido->fecha_pedido ?? 'No registrada' }}
                </div>
                <div class="info-line">
                    Fecha entrega: {{ $compra->pedido->fecha_entrega ?? 'No registrada' }}
                </div>
            </td>

            <td width="2%"></td>

            <td class="info-card" width="32%">
                <div class="info-title">Datos de compra</div>
                <div class="info-main">
                    Compra #{{ $compra->id }}
                </div>
                <div class="info-line">
                    Fecha compra: {{ $compra->fecha_compra ?? $compra->fecha ?? $compra->created_at ?? 'No registrada' }}
                </div>
                <div class="info-line">
                    Fecha generación: {{ $fecha_generacion }}
                </div>
                <div class="info-line">
                    Total registrado: ${{ number_format((float)($compra->total ?? 0), 2) }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Detalle de flores compradas</div>

    <table class="items-table">
        <thead>
            <tr>
                <th width="32%">Flor</th>
                <th width="18%">Variedad / Color</th>
                <th width="12%" class="text-center">Cantidad</th>
                <th width="16%" class="text-right">Precio unit.</th>
                <th width="16%" class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($compra->detalles as $detalle)
                <tr>
                    <td>
                        <strong>{{ $detalle->flor->nombre ?? 'Flor no registrada' }}</strong>
                        <br>
                        <span class="muted">ID flor: {{ $detalle->flor_id ?? '-' }}</span>
                    </td>

                    <td>
                        {{ $detalle->flor->variedad ?? '-' }}
                        <br>
                        <span class="muted">{{ $detalle->flor->color ?? '-' }}</span>
                    </td>

                    <td class="text-center">
                        {{ number_format((float)($detalle->cantidad ?? 0), 0) }}
                    </td>

                    <td class="text-right">
                        ${{ number_format((float)($detalle->precio_unitario ?? $detalle->precio ?? 0), 2) }}
                    </td>

                    <td class="text-right money">
                        ${{ number_format((float)($detalle->subtotal_calculado ?? 0), 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">
                        No hay detalles registrados para esta compra.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (($compra->reclamos ?? collect())->count() > 0)
        <div class="section-title">Reclamos aplicados a esta compra</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Flor</th>
                    <th class="text-center">Cant. afectada</th>
                    <th class="text-right">Crédito</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($compra->reclamos as $reclamo)
                    <tr>
                        <td>{{ $reclamo->fecha_reclamo ?? '-' }}</td>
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
                        <td>{{ ucfirst($reclamo->estado ?? 'pendiente') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="totals">
        <tr>
            <td class="label">Subtotal calculado</td>
            <td class="value">${{ number_format((float)($compra->subtotal_calculado ?? 0), 2) }}</td>
        </tr>

        <tr>
            <td class="label">Total registrado</td>
            <td class="value">${{ number_format((float)($compra->total_calculado ?? 0), 2) }}</td>
        </tr>

        <tr>
            <td class="label">Créditos por reclamos</td>
            <td class="value danger-money">-${{ number_format((float)($compra->credito_reclamos ?? 0), 2) }}</td>
        </tr>

        <tr class="final">
            <td class="label"><strong>Total final</strong></td>
            <td class="value"><strong>${{ number_format((float)($compra->total_final ?? 0), 2) }}</strong></td>
        </tr>
    </table>

    @if (!empty($compra->observaciones))
        <div class="observaciones">
            <strong>Observaciones:</strong>
            <br>
            {{ $compra->observaciones }}
        </div>
    @endif

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Sistema Flores - Documento generado automáticamente</td>
                <td style="text-align: right;">{{ $fecha_generacion }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
