@extends('layouts.app')

@section('title', 'Reportes')
@section('subtitle', 'Resumen de ventas, compras y ganancias')

@section('content')
<style>
    .page-title {
        font-weight: 900;
        color: #111827;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 15px;
    }

    .module-card {
        border: 0;
        border-radius: 20px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .module-card .card-header {
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 20px;
    }

    .summary-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }

    .summary-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .summary-label {
        color: #6b7280;
        margin-bottom: 4px;
        font-weight: 700;
        font-size: 14px;
    }

    .summary-value {
        font-weight: 900;
        margin-bottom: 0;
        color: #111827;
    }

    .money-success {
        color: #198754;
        font-weight: 900;
    }

    .money-danger {
        color: #dc3545;
        font-weight: 900;
    }

    .badge-status {
        border-radius: 999px;
        padding: 7px 10px;
        font-size: 12px;
        text-transform: capitalize;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .empty-state {
        text-align: center;
        color: #6b7280;
        padding: 28px 12px;
    }

    .filter-box {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 18px;
        background: #f9fafb;
    }

    .download-card {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 18px;
        background: #ffffff;
        height: 100%;
    }

    .download-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: #dcfce7;
        color: #064420;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 24px;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            font-size: 20px;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Reportes</h2>
        <p class="page-subtitle mb-0">
            Consulta resumen general, ventas, compras y ganancias estimadas del sistema.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <a href="/reportes/pdf/resumen" target="_blank" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            PDF General
        </a>

        <a href="/reportes/excel/resumen" target="_blank" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>
            Excel General
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Pedidos</p>
                    <h3 class="summary-value" id="totalPedidos">0</h3>
                </div>
                <div class="summary-icon bg-success text-white">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Compras</p>
                    <h3 class="summary-value" id="totalCompras">0</h3>
                </div>
                <div class="summary-icon bg-primary text-white">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Clientes</p>
                    <h3 class="summary-value" id="totalClientes">0</h3>
                </div>
                <div class="summary-icon bg-warning text-dark">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Proveedores</p>
                    <h3 class="summary-value" id="totalProveedores">0</h3>
                </div>
                <div class="summary-icon bg-secondary text-white">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Total vendido</p>
                    <h3 class="summary-value money-success" id="totalVendido">$0.00</h3>
                </div>
                <div class="summary-icon bg-success text-white">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Total comprado</p>
                    <h3 class="summary-value money-danger" id="totalComprado">$0.00</h3>
                </div>
                <div class="summary-icon bg-danger text-white">
                    <i class="bi bi-bag-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Ganancia estimada</p>
                    <h3 class="summary-value" id="gananciaEstimada">$0.00</h3>
                </div>
                <div class="summary-icon bg-dark text-white">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card module-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-download text-success me-1"></i>
            Descargas rápidas
        </h5>
        <small class="text-muted">
            Exporta reportes generales en PDF o CSV compatible con Excel.
        </small>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="download-card d-flex align-items-center gap-3">
                    <div class="download-icon">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">Reporte general PDF</h6>
                        <p class="text-muted mb-2">
                            Resumen general de pedidos, compras, clientes y ganancias.
                        </p>

                        <a href="/reportes/pdf/resumen" target="_blank" class="btn btn-sm btn-danger">
                            Descargar PDF
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="download-card d-flex align-items-center gap-3">
                    <div class="download-icon">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">Reporte general Excel</h6>
                        <p class="text-muted mb-2">
                            Archivo CSV que puedes abrir directamente en Excel.
                        </p>

                        <a href="/reportes/excel/resumen" target="_blank" class="btn btn-sm btn-success">
                            Descargar Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card module-card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-calendar-range text-success me-1"></i>
            Reporte por rango de fechas
        </h5>
        <small class="text-muted">
            Consulta pedidos y compras entre dos fechas.
        </small>
    </div>

    <div class="card-body">
        <div class="filter-box mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Desde</label>
                    <input type="date" id="fechaDesde" class="form-control">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label">Hasta</label>
                    <input type="date" id="fechaHasta" class="form-control">
                </div>

                <div class="col-12 col-md-4">
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="button" class="btn btn-success w-100" onclick="consultarPorFechas()">
                            <i class="bi bi-search me-1"></i>
                            Consultar
                        </button>

                        <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFechas()">
                            <i class="bi bi-x-circle me-1"></i>
                            Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="bloqueResultadoFechas" class="d-none">
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="card summary-card h-100">
                        <div class="card-body">
                            <p class="summary-label">Pedidos encontrados</p>
                            <h3 class="summary-value" id="pedidosFechasTotal">0</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card summary-card h-100">
                        <div class="card-body">
                            <p class="summary-label">Compras encontradas</p>
                            <h3 class="summary-value" id="comprasFechasTotal">0</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card summary-card h-100">
                        <div class="card-body">
                            <p class="summary-label">Balance del rango</p>
                            <h3 class="summary-value" id="balanceFechas">$0.00</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2 mb-4">
                <button type="button" class="btn btn-danger" onclick="descargarPdfFechas()">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Descargar PDF del rango
                </button>

                <button type="button" class="btn btn-success" onclick="descargarExcelFechas()">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                    Descargar Excel del rango
                </button>
            </div>

            <div class="row g-4">
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h6 class="fw-bold mb-0">
                                <i class="bi bi-receipt text-success me-1"></i>
                                Pedidos del rango
                            </h6>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>PO</th>
                                            <th>Cliente</th>
                                            <th>Estado</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>

                                    <tbody id="tablaPedidosFechas">
                                        <tr>
                                            <td colspan="4" class="text-center">Sin datos</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h6 class="fw-bold mb-0">
                                <i class="bi bi-cart-check text-primary me-1"></i>
                                Compras del rango
                            </h6>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Proveedor</th>
                                            <th>PO</th>
                                            <th>Estado</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>

                                    <tbody id="tablaComprasFechas">
                                        <tr>
                                            <td colspan="4" class="text-center">Sin datos</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="sinConsultaFechas" class="empty-state">
            Selecciona un rango de fechas y presiona consultar.
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-6">
        <div class="card module-card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart text-success me-1"></i>
                    Pedidos por estado
                </h5>
                <small class="text-muted">
                    Cantidad de pedidos agrupados por estado.
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Estado</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>

                        <tbody id="tablaPedidosEstado">
                            <tr>
                                <td colspan="2" class="text-center">Cargando...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card module-card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart-fill text-primary me-1"></i>
                    Compras por estado
                </h5>
                <small class="text-muted">
                    Cantidad de compras agrupadas por estado.
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Estado</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>

                        <tbody id="tablaComprasEstado">
                            <tr>
                                <td colspan="2" class="text-center">Cargando...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let resumenGeneral = null;
let pedidosPorEstado = [];
let comprasPorEstado = [];
let pedidosFechas = [];
let comprasFechas = [];
let configuracionReportes = null;

document.addEventListener('DOMContentLoaded', function () {
    verificarToken();
    bloquearPaginaSiNoTienePermiso('ver_reportes');
    inicializarFechas();
    actualizarModulo();
});

function verificarToken() {
    if (!getToken()) {
        window.location.href = '/login';
    }
}

function headersJson() {
    return {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

function monedaSistema() {
    return configuracionReportes?.moneda || '$';
}

function formatoDinero(valor) {
    return monedaSistema() + Number(valor ?? 0).toFixed(2);
}

function inicializarFechas() {
    const hoy = new Date();
    const primerDiaMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);

    document.getElementById('fechaDesde').value = primerDiaMes.toISOString().slice(0, 10);
    document.getElementById('fechaHasta').value = hoy.toISOString().slice(0, 10);
}

async function actualizarModulo() {
    await Promise.all([
        cargarConfiguracion(),
        cargarResumenGeneral(),
        cargarPedidosPorEstado(),
        cargarComprasPorEstado()
    ]);

    pintarResumenGeneral();
    pintarPedidosPorEstado();
    pintarComprasPorEstado();
}

async function cargarConfiguracion() {
    try {
        const response = await fetch(`${API_URL}/configuracion`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (response.ok && data.success) {
            configuracionReportes = data.data;
        }
    } catch (error) {
        configuracionReportes = null;
    }
}

async function cargarResumenGeneral() {
    try {
        const response = await fetch(`${API_URL}/reportes/resumen`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            resumenGeneral = null;
            mostrarError(data.message || 'No se pudo cargar el resumen general.');
            return;
        }

        resumenGeneral = data.data;

    } catch (error) {
        resumenGeneral = null;
        mostrarError('Error de conexión al cargar el resumen general.');
    }
}

async function cargarPedidosPorEstado() {
    try {
        const response = await fetch(`${API_URL}/reportes/pedidos-por-estado`, {
            headers: headersJson()
        });

        const data = await response.json();

        pedidosPorEstado = response.ok && data.success ? data.data : [];

    } catch (error) {
        pedidosPorEstado = [];
    }
}

async function cargarComprasPorEstado() {
    try {
        const response = await fetch(`${API_URL}/reportes/compras-por-estado`, {
            headers: headersJson()
        });

        const data = await response.json();

        comprasPorEstado = response.ok && data.success ? data.data : [];

    } catch (error) {
        comprasPorEstado = [];
    }
}

function pintarResumenGeneral() {
    if (!resumenGeneral) {
        return;
    }

    const totalPedidos = resumenGeneral.total_pedidos ?? resumenGeneral.totalPedidos ?? 0;
    const totalCompras = resumenGeneral.total_compras ?? resumenGeneral.totalCompras ?? 0;
    const totalClientes = resumenGeneral.total_clientes ?? resumenGeneral.totalClientes ?? 0;
    const totalProveedores = resumenGeneral.total_proveedores ?? resumenGeneral.totalProveedores ?? 0;

    const totalVendido = resumenGeneral.total_vendido ?? resumenGeneral.totalVendido ?? 0;
    const totalComprado = resumenGeneral.total_comprado ?? resumenGeneral.totalComprado ?? 0;

    const ganancia = resumenGeneral.ganancia_estimada
        ?? resumenGeneral.gananciaEstimada
        ?? (Number(totalVendido) - Number(totalComprado));

    document.getElementById('totalPedidos').innerText = totalPedidos;
    document.getElementById('totalCompras').innerText = totalCompras;
    document.getElementById('totalClientes').innerText = totalClientes;
    document.getElementById('totalProveedores').innerText = totalProveedores;

    document.getElementById('totalVendido').innerText = formatoDinero(totalVendido);
    document.getElementById('totalComprado').innerText = formatoDinero(totalComprado);

    const gananciaElement = document.getElementById('gananciaEstimada');
    gananciaElement.innerText = formatoDinero(ganancia);

    if (Number(ganancia) >= 0) {
        gananciaElement.classList.remove('money-danger');
        gananciaElement.classList.add('money-success');
    } else {
        gananciaElement.classList.remove('money-success');
        gananciaElement.classList.add('money-danger');
    }
}

function pintarPedidosPorEstado() {
    const tbody = document.getElementById('tablaPedidosEstado');

    tbody.innerHTML = '';

    if (!pedidosPorEstado || pedidosPorEstado.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="2">
                    <div class="empty-state">No hay datos de pedidos por estado.</div>
                </td>
            </tr>
        `;
        return;
    }

    pedidosPorEstado.forEach(item => {
        const estado = item.estado ?? 'sin_estado';
        const total = item.total ?? item.cantidad ?? 0;

        tbody.innerHTML += `
            <tr>
                <td>${badgeEstado(estado)}</td>
                <td class="text-end fw-bold">${total}</td>
            </tr>
        `;
    });
}

function pintarComprasPorEstado() {
    const tbody = document.getElementById('tablaComprasEstado');

    tbody.innerHTML = '';

    if (!comprasPorEstado || comprasPorEstado.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="2">
                    <div class="empty-state">No hay datos de compras por estado.</div>
                </td>
            </tr>
        `;
        return;
    }

    comprasPorEstado.forEach(item => {
        const estado = item.estado ?? 'sin_estado';
        const total = item.total ?? item.cantidad ?? 0;

        tbody.innerHTML += `
            <tr>
                <td>${badgeEstado(estado)}</td>
                <td class="text-end fw-bold">${total}</td>
            </tr>
        `;
    });
}

async function consultarPorFechas() {
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;

    if (!desde || !hasta) {
        mostrarAdvertencia('Debes seleccionar la fecha desde y hasta.');
        return;
    }

    if (desde > hasta) {
        mostrarAdvertencia('La fecha desde no puede ser mayor que la fecha hasta.');
        return;
    }

    try {
        const [pedidosResponse, comprasResponse] = await Promise.all([
            fetch(`${API_URL}/reportes/pedidos-por-fecha?desde=${desde}&hasta=${hasta}`, {
                headers: headersJson()
            }),
            fetch(`${API_URL}/reportes/compras-por-fecha?desde=${desde}&hasta=${hasta}`, {
                headers: headersJson()
            })
        ]);

        const pedidosData = await pedidosResponse.json();
        const comprasData = await comprasResponse.json();

        if (!pedidosResponse.ok || !pedidosData.success) {
            mostrarError(pedidosData.message || 'No se pudieron cargar los pedidos por fecha.');
            return;
        }

        if (!comprasResponse.ok || !comprasData.success) {
            mostrarError(comprasData.message || 'No se pudieron cargar las compras por fecha.');
            return;
        }

        pedidosFechas = pedidosData.data ?? [];
        comprasFechas = comprasData.data ?? [];

        pintarResultadosFechas();
        mostrarToast('Reporte consultado correctamente.', 'success');

    } catch (error) {
        mostrarError('Error de conexión al consultar el reporte por fechas.');
    }
}

function pintarResultadosFechas() {
    document.getElementById('bloqueResultadoFechas').classList.remove('d-none');
    document.getElementById('sinConsultaFechas').classList.add('d-none');

    const totalPedidos = pedidosFechas.length;
    const totalCompras = comprasFechas.length;

    const totalVendido = pedidosFechas.reduce((sum, pedido) => {
        return sum + Number(pedido.total ?? 0);
    }, 0);

    const totalComprado = comprasFechas.reduce((sum, compra) => {
        return sum + Number(compra.total ?? 0);
    }, 0);

    const balance = totalVendido - totalComprado;

    document.getElementById('pedidosFechasTotal').innerText = totalPedidos;
    document.getElementById('comprasFechasTotal').innerText = totalCompras;

    const balanceElement = document.getElementById('balanceFechas');
    balanceElement.innerText = formatoDinero(balance);

    if (balance >= 0) {
        balanceElement.classList.remove('money-danger');
        balanceElement.classList.add('money-success');
    } else {
        balanceElement.classList.remove('money-success');
        balanceElement.classList.add('money-danger');
    }

    pintarTablaPedidosFechas();
    pintarTablaComprasFechas();
}

function pintarTablaPedidosFechas() {
    const tbody = document.getElementById('tablaPedidosFechas');

    tbody.innerHTML = '';

    if (pedidosFechas.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">No hay pedidos en este rango.</div>
                </td>
            </tr>
        `;
        return;
    }

    pedidosFechas.forEach(pedido => {
        tbody.innerHTML += `
            <tr>
                <td>
                    <strong>${pedido.numero_po ?? 'Sin PO'}</strong>
                    <br>
                    <small class="text-muted">${pedido.fecha_pedido ?? ''}</small>
                </td>

                <td>${pedido.cliente?.nombre ?? 'Sin cliente'}</td>

                <td>${badgeEstado(pedido.estado)}</td>

                <td class="fw-bold money-success">
                    ${formatoDinero(pedido.total)}
                </td>
            </tr>
        `;
    });
}

function pintarTablaComprasFechas() {
    const tbody = document.getElementById('tablaComprasFechas');

    tbody.innerHTML = '';

    if (comprasFechas.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">No hay compras en este rango.</div>
                </td>
            </tr>
        `;
        return;
    }

    comprasFechas.forEach(compra => {
        tbody.innerHTML += `
            <tr>
                <td>
                    <strong>${compra.proveedor?.nombre ?? 'Sin proveedor'}</strong>
                    <br>
                    <small class="text-muted">${compra.fecha_compra ?? ''}</small>
                </td>

                <td>${compra.pedido?.numero_po ?? 'Sin PO'}</td>

                <td>${badgeEstado(compra.estado)}</td>

                <td class="fw-bold money-danger">
                    ${formatoDinero(compra.total)}
                </td>
            </tr>
        `;
    });
}

function limpiarFechas() {
    inicializarFechas();

    pedidosFechas = [];
    comprasFechas = [];

    document.getElementById('bloqueResultadoFechas').classList.add('d-none');
    document.getElementById('sinConsultaFechas').classList.remove('d-none');

    document.getElementById('tablaPedidosFechas').innerHTML = `
        <tr>
            <td colspan="4" class="text-center">Sin datos</td>
        </tr>
    `;

    document.getElementById('tablaComprasFechas').innerHTML = `
        <tr>
            <td colspan="4" class="text-center">Sin datos</td>
        </tr>
    `;
}

function descargarPdfFechas() {
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;

    if (!validarFechasDescarga(desde, hasta)) {
        return;
    }

    window.open(`/reportes/pdf/fechas?desde=${desde}&hasta=${hasta}`, '_blank');
}

function descargarExcelFechas() {
    const desde = document.getElementById('fechaDesde').value;
    const hasta = document.getElementById('fechaHasta').value;

    if (!validarFechasDescarga(desde, hasta)) {
        return;
    }

    window.open(`/reportes/excel/fechas?desde=${desde}&hasta=${hasta}`, '_blank');
}

function validarFechasDescarga(desde, hasta) {
    if (!desde || !hasta) {
        mostrarAdvertencia('Debes seleccionar la fecha desde y hasta.');
        return false;
    }

    if (desde > hasta) {
        mostrarAdvertencia('La fecha desde no puede ser mayor que la fecha hasta.');
        return false;
    }

    return true;
}

function badgeEstado(estado) {
    const estadoTexto = estado ?? 'sin_estado';

    const clases = {
        pendiente: 'bg-warning text-dark',
        confirmado: 'bg-primary',
        en_compras: 'bg-info text-dark',
        en_preparacion: 'bg-secondary',
        enviado: 'bg-dark',
        entregado: 'bg-success',
        cancelado: 'bg-danger',
        confirmada: 'bg-primary',
        recibida: 'bg-success',
        cancelada: 'bg-danger',
        activo: 'bg-success',
        inactivo: 'bg-secondary'
    };

    return `
        <span class="badge badge-status ${clases[estadoTexto] ?? 'bg-secondary'}">
            ${String(estadoTexto).replaceAll('_', ' ')}
        </span>
    `;
}
</script>
@endsection
