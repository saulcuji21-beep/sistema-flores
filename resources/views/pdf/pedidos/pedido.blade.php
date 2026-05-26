<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $pedido->numero_po }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        .header {
            border-bottom: 3px solid #16a34a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            color: #14532d;
            margin: 0;
        }

        .subtitle {
            color: #64748b;
            margin-top: 4px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
            font-size: 11px;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 18px;
        }

        .info-grid td {
            width: 50%;
            vertical-align: top;
            padding: 8px;
        }

        .box {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            background: #f8fafc;
        }

        .box-title {
            font-weight: bold;
            color: #14532d;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .label {
            color: #64748b;
            font-size: 11px;
        }

        .value {
            font-weight: bold;
            margin-bottom: 5px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        table.items th {
            background: #111827;
            color: white;
            padding: 9px;
            font-size: 11px;
            text-align: left;
        }

        table.items td {
            border-bottom: 1px solid #e5e7eb;
            padding: 8px;
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .total-box {
            margin-top: 16px;
            width: 100%;
        }

        .total-table {
            width: 280px;
            float: right;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .total-final {
            background: #dcfce7;
            color: #14532d;
            font-weight: bold;
            font-size: 15px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
            font-size: 10px;
            color: #64748b;
        }

        .clearfix {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="header">
        <table width="100%">
            <tr>
                <td>
                    <h1 class="title">Pedido / PO</h1>
                    <div class="subtitle">Sistema de compra y venta de flores</div>
                </td>
                <td class="text-right">
                    <div style="font-size: 18px; font-weight: bold;">
                        {{ $pedido->numero_po }}
                    </div>
                    <div class="badge">
                        {{ ucfirst(str_replace('_', ' ', $pedido->estado ?? 'pendiente')) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid">
        <tr>
            <td>
                <div class="box">
                    <div class="box-title">Datos del cliente</div>

                    <div class="label">Cliente / Empresa</div>
                    <div class="value">
                        {{ $pedido->cliente->empresa ?? $pedido->cliente->nombre ?? 'Sin cliente' }}
                    </div>

                    <div class="label">Email</div>
                    <div class="value">
                        {{ $pedido->cliente->email ?? 'No registrado' }}
                    </div>

                    <div class="label">Teléfono</div>
                    <div class="value">
                        {{ $pedido->cliente->telefono ?? 'No registrado' }}
                    </div>

                    <div class="label">Dirección</div>
                    <div class="value">
                        {{ $pedido->cliente->direccion ?? 'No registrada' }}
                    </div>
                </div>
            </td>

            <td>
                <div class="box">
                    <div class="box-title">Datos del pedido</div>

                    <div class="label">Número PO</div>
                    <div class="value">{{ $pedido->numero_po }}</div>

                    <div class="label">Fecha pedido</div>
                    <div class="value">{{ $pedido->fecha_pedido ?? 'No definida' }}</div>

                    <div class="label">Fecha entrega</div>
                    <div class="value">{{ $pedido->fecha_entrega ?? 'No definida' }}</div>

                    <div class="label">Vendedor</div>
                    <div class="value">
                        {{ $pedido->vendedor->nombre ?? $pedido->vendedor->name ?? $pedido->vendedor->email ?? 'No registrado' }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <div class="box-title">Detalle de flores solicitadas</div>

    <table class="items">
        <thead>
            <tr>
                <th>Flor</th>
                <th>Variedad / Color</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pedido->detalles as $detalle)
                <tr>
                    <td>
                        <strong>{{ $detalle->flor->nombre ?? 'Flor no registrada' }}</strong>
                        <br>
                        <small>{{ $detalle->flor->tipo ?? '' }}</small>
                    </td>

                    <td>
                        {{ $detalle->flor->variedad ?? '-' }}
                        /
                        {{ $detalle->flor->color ?? '-' }}
                    </td>

                    <td class="text-right">{{ number_format($detalle->cantidad, 2) }}</td>
                    <td class="text-right">${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td class="text-right">${{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Este pedido no tiene flores registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        <table class="total-table">
            <tr>
                <td>Subtotal</td>
                <td class="text-right">
                    ${{ number_format($pedido->total_calculado ?? $pedido->total ?? 0, 2) }}
                </td>
            </tr>

            <tr class="total-final">
                <td>Total</td>
                <td class="text-right">
                    ${{ number_format($pedido->total ?? $pedido->total_calculado ?? 0, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <div class="clearfix"></div>

    @if (!empty($pedido->observaciones))
        <div style="margin-top: 24px;">
            <div class="box-title">Observaciones</div>
            <div class="box">
                {{ $pedido->observaciones }}
            </div>
        </div>
    @endif

    <div class="footer">
        Generado el {{ $fecha_generacion }} · Sistema de Flores
    </div>
</body>
</html>
