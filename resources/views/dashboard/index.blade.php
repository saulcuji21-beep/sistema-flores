@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Resumen general del sistema')

@section('content')
<script>
    /*
    |--------------------------------------------------------------------------
    | Bloqueo visual para rol proveedor
    |--------------------------------------------------------------------------
    | Si un usuario proveedor intenta entrar al dashboard general,
    | se redirige automáticamente a su panel.
    */
    (function () {
        try {
            const usuarioGuardado =
                localStorage.getItem('usuario') ||
                localStorage.getItem('user') ||
                localStorage.getItem('auth_user');

            if (!usuarioGuardado) {
                window.location.href = '/login';
                return;
            }

            const usuario = JSON.parse(usuarioGuardado);

            let rol = '';

            if (usuario.rol && usuario.rol.nombre) {
                rol = String(usuario.rol.nombre).toLowerCase();
            } else if (usuario.rol_nombre) {
                rol = String(usuario.rol_nombre).toLowerCase();
            } else if (usuario.role) {
                rol = String(usuario.role).toLowerCase();
            }

            if (rol === 'proveedor') {
                window.location.replace('/proveedor-panel');
            }
        } catch (error) {
            window.location.href = '/login';
        }
    })();
</script>

<style>
    .page-title {
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.6px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .dashboard-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .summary-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        height: 100%;
        transition: all .15s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
    }

    .summary-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.6px;
    }

    .summary-money-green {
        color: #047857;
    }

    .summary-money-red {
        color: #dc2626;
    }

    .summary-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        color: #ffffff;
        flex-shrink: 0;
    }

    .quick-access-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .quick-access-header {
        padding: 22px 24px 14px;
        border-bottom: 1px solid #e5e7eb;
    }

    .quick-access-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 4px;
    }

    .quick-access-title i {
        color: #047857;
        font-size: 22px;
    }

    .quick-access-title h5 {
        margin: 0;
        font-weight: 900;
        color: #0f172a;
    }

    .quick-access-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .quick-access-body {
        padding: 18px 24px 24px;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .quick-link {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 18px;
        background: #f8fafc;
        text-decoration: none;
        color: #0f172a;
        transition: all .15s ease;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .quick-link:hover {
        background: #ffffff;
        border-color: #047857;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        color: #0f172a;
    }

    .quick-icon {
        width: 44px;
        height: 44px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        color: #ffffff;
        margin-bottom: 12px;
    }

    .quick-title {
        font-weight: 900;
        font-size: 15px;
        margin-bottom: 3px;
    }

    .quick-desc {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .module-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        height: 100%;
    }

    .module-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .module-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .module-title-icon {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        background: #ecfdf5;
        color: #047857;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .module-title h5 {
        margin: 0;
        color: #0f172a;
        font-weight: 900;
    }

    .module-title p {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .table-wrapper {
        max-height: 380px;
        overflow-y: auto;
    }

    .table thead th {
        background: #111827 !important;
        color: #ffffff !important;
        border: 0;
        font-size: 12px;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 5;
    }

    .table tbody td {
        font-size: 13px;
        vertical-align: middle;
    }

    .main-text {
        font-weight: 900;
        color: #0f172a;
    }

    .sub-text {
        color: #64748b;
        font-size: 12px;
    }

    .badge-soft {
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .empty-state {
        text-align: center;
        color: #64748b;
        padding: 34px 16px;
    }

    .report-card {
        border: 0;
        border-radius: 22px;
        background: linear-gradient(135deg, #064420 0%, #047857 100%);
        color: #ffffff;
        box-shadow: 0 12px 30px rgba(4, 120, 87, 0.20);
        overflow: hidden;
    }

    .report-card .card-body {
        padding: 24px;
    }

    .report-title {
        font-weight: 900;
        font-size: 20px;
        margin-bottom: 6px;
    }

    .report-text {
        color: #d1fae5;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .report-card .btn {
        font-weight: 900;
        border-radius: 13px;
    }

    @media (max-width: 1200px) {
        .quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .quick-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-actions {
            width: 100%;
        }

        .dashboard-actions .btn {
            width: 100%;
        }

        .summary-value {
            font-size: 24px;
        }

        .summary-icon {
            width: 50px;
            height: 50px;
            font-size: 22px;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Dashboard</h2>
        <p class="page-subtitle mb-0">
            Resumen general de pedidos, compras, clientes, proveedores y ganancias.
        </p>
    </div>

    <div class="dashboard-actions">
        <button type="button" class="btn btn-outline-success" onclick="actualizarDashboard()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <a href="/reportes/pdf/resumen"
           target="_blank"
           class="btn btn-success btn-reporte-general">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Reporte general
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Pedidos</p>
                    <h3 class="summary-value" id="totalPedidos">0</h3>
                </div>

                <div class="summary-icon bg-success">
                    <i class="bi bi-card-checklist"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Compras</p>
                    <h3 class="summary-value" id="totalCompras">0</h3>
                </div>

                <div class="summary-icon bg-primary">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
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
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Proveedores</p>
                    <h3 class="summary-value" id="totalProveedores">0</h3>
                </div>

                <div class="summary-icon bg-secondary">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Total vendido</p>
                    <h3 class="summary-value summary-money-green" id="totalVendido">USD0.00</h3>
                </div>

                <div class="summary-icon bg-success">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Total comprado</p>
                    <h3 class="summary-value summary-money-red" id="totalComprado">USD0.00</h3>
                </div>

                <div class="summary-icon bg-danger">
                    <i class="bi bi-bag-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card summary-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="summary-label">Ganancia estimada</p>
                    <h3 class="summary-value summary-money-green" id="gananciaEstimada">USD0.00</h3>
                </div>

                <div class="summary-icon bg-dark">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="quick-access-card mb-4" id="quickAccessCard">
    <div class="quick-access-header">
        <div class="quick-access-title">
            <i class="bi bi-lightning-charge"></i>
            <h5>Accesos rápidos</h5>
        </div>

        <p>Solo se muestran módulos permitidos para tu rol.</p>
    </div>

    <div class="quick-access-body">
        <div class="quick-grid">
            <a href="/pedidos" class="quick-link quick-pedidos">
                <div>
                    <div class="quick-icon bg-success">
                        <i class="bi bi-card-checklist"></i>
                    </div>

                    <div class="quick-title">Pedidos / POs</div>
                    <p class="quick-desc">Gestionar pedidos de clientes.</p>
                </div>
            </a>

            <a href="/compras" class="quick-link quick-compras">
                <div>
                    <div class="quick-icon bg-primary">
                        <i class="bi bi-cart-check"></i>
                    </div>

                    <div class="quick-title">Compras</div>
                    <p class="quick-desc">Registrar compras a proveedores.</p>
                </div>
            </a>

            <a href="/clientes" class="quick-link quick-clientes">
                <div>
                    <div class="quick-icon bg-warning text-dark">
                        <i class="bi bi-people"></i>
                    </div>

                    <div class="quick-title">Clientes</div>
                    <p class="quick-desc">Administrar cartera de clientes.</p>
                </div>
            </a>

            <a href="/proveedores" class="quick-link quick-proveedores">
                <div>
                    <div class="quick-icon bg-secondary">
                        <i class="bi bi-truck"></i>
                    </div>

                    <div class="quick-title">Proveedores</div>
                    <p class="quick-desc">Gestionar fincas y proveedores.</p>
                </div>
            </a>

            <a href="/productos" class="quick-link quick-productos">
                <div>
                    <div class="quick-icon bg-success">
                        <i class="bi bi-flower2"></i>
                    </div>

                    <div class="quick-title">Flores</div>
                    <p class="quick-desc">Catálogo de flores y variedades.</p>
                </div>
            </a>

            <a href="/reclamos-proveedores" class="quick-link quick-reclamos">
                <div>
                    <div class="quick-icon bg-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <div class="quick-title">Reclamos</div>
                    <p class="quick-desc">Seguimiento de reclamos a proveedor.</p>
                </div>
            </a>

            <a href="/usuarios" class="quick-link quick-usuarios">
                <div>
                    <div class="quick-icon bg-dark">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="quick-title">Usuarios y Roles</div>
                    <p class="quick-desc">Permisos, roles y accesos.</p>
                </div>
            </a>

            <a href="/configuracion" class="quick-link quick-configuracion">
                <div>
                    <div class="quick-icon bg-secondary">
                        <i class="bi bi-gear"></i>
                    </div>

                    <div class="quick-title">Configuración</div>
                    <p class="quick-desc">Datos generales del sistema.</p>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-6">
        <div class="module-card">
            <div class="module-header">
                <div class="module-title">
                    <div class="module-title-icon">
                        <i class="bi bi-card-checklist"></i>
                    </div>

                    <div>
                        <h5>Últimos pedidos</h5>
                        <p>Pedidos registrados recientemente</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive table-wrapper">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>PO</th>
                            <th>Cliente</th>
                            <th>Estado</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>

                    <tbody id="tablaUltimosPedidos">
                        <tr>
                            <td colspan="4" class="text-center">Cargando pedidos...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="module-card">
            <div class="module-header">
                <div class="module-title">
                    <div class="module-title-icon text-primary">
                        <i class="bi bi-cart-check"></i>
                    </div>

                    <div>
                        <h5>Últimas compras</h5>
                        <p>Compras registradas recientemente</p>
                    </div>
                </div>
            </div>

            <div class="table-responsive table-wrapper">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>Pedido</th>
                            <th>Estado</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>

                    <tbody id="tablaUltimasCompras">
                        <tr>
                            <td colspan="4" class="text-center">Cargando compras...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card report-card mt-4">
    <div class="card-body d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="report-title">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Reportes del sistema
            </div>

            <p class="report-text mb-0">
                Descarga reportes generales o reportes filtrados por rango de fechas.
            </p>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="/reportes/pdf/resumen"
               target="_blank"
               class="btn btn-light btn-reporte-general">
                <i class="bi bi-download me-1"></i>
                Resumen PDF
            </a>

            <button type="button"
                    class="btn btn-outline-light"
                    data-bs-toggle="modal"
                    data-bs-target="#modalReporteFechas">
                <i class="bi bi-calendar-range me-1"></i>
                Reporte por fechas
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="modalReporteFechas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" onsubmit="generarReporteFechas(event)">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-calendar-range text-success me-1"></i>
                    Reporte por fechas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="text-muted">
                    Selecciona el rango de fechas para generar un reporte PDF.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-bold">Desde</label>
                    <input type="date" id="reporteDesde" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Hasta</label>
                    <input type="date" id="reporteHasta" class="form-control">
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-success w-100 w-sm-auto">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Generar PDF
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let pedidos = [];
let compras = [];
let clientes = [];
let proveedores = [];
let configuracionDashboard = {
    simbolo_moneda: '$',
    moneda: 'USD'
};

document.addEventListener('DOMContentLoaded', function () {
    protegerDashboardProveedor();
    bloquearPaginaSiNoTienePermiso('ver_dashboard');
    aplicarAccesosRapidos();
    actualizarDashboard();
});

function protegerDashboardProveedor() {
    const usuario = getUsuarioActual();

    if (!usuario) {
        window.location.href = '/login';
        return;
    }

    const rol = obtenerRolUsuario(usuario);

    if (rol === 'proveedor') {
        window.location.replace('/proveedor-panel');
    }
}

function headersJson() {
    return {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

async function actualizarDashboard() {
    await Promise.all([
        cargarConfiguracionDashboard(),
        cargarPedidos(),
        cargarCompras(),
        cargarClientes(),
        cargarProveedores()
    ]);

    actualizarResumen();
    renderizarUltimosPedidos();
    renderizarUltimasCompras();
    aplicarAccesosRapidos();
}

async function cargarConfiguracionDashboard() {
    try {
        const response = await fetch(`${API_URL}/configuracion`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (response.ok && data.success && data.data) {
            configuracionDashboard = data.data;
        }
    } catch (error) {
        configuracionDashboard = {
            simbolo_moneda: '$',
            moneda: 'USD'
        };
    }
}

async function cargarPedidos() {
    try {
        const response = await fetch(`${API_URL}/pedidos`, {
            headers: headersJson()
        });

        const data = await response.json();
        pedidos = response.ok && data.success ? data.data : [];
    } catch (error) {
        pedidos = [];
        mostrarError('Error al cargar pedidos.');
    }
}

async function cargarCompras() {
    try {
        const response = await fetch(`${API_URL}/compras`, {
            headers: headersJson()
        });

        const data = await response.json();
        compras = response.ok && data.success ? data.data : [];
    } catch (error) {
        compras = [];
        mostrarError('Error al cargar compras.');
    }
}

async function cargarClientes() {
    try {
        const response = await fetch(`${API_URL}/clientes`, {
            headers: headersJson()
        });

        const data = await response.json();
        clientes = response.ok && data.success ? data.data : [];
    } catch (error) {
        clientes = [];
        mostrarError('Error al cargar clientes.');
    }
}

async function cargarProveedores() {
    try {
        const response = await fetch(`${API_URL}/proveedores`, {
            headers: headersJson()
        });

        const data = await response.json();
        proveedores = response.ok && data.success ? data.data : [];
    } catch (error) {
        proveedores = [];
        mostrarError('Error al cargar proveedores.');
    }
}

function actualizarResumen() {
    const totalVendido = pedidos.reduce((suma, pedido) => suma + Number(pedido.total ?? 0), 0);
    const totalComprado = compras.reduce((suma, compra) => suma + Number(compra.total ?? 0), 0);
    const ganancia = totalVendido - totalComprado;

    document.getElementById('totalPedidos').innerText = pedidos.length;
    document.getElementById('totalCompras').innerText = compras.length;
    document.getElementById('totalClientes').innerText = clientes.length;
    document.getElementById('totalProveedores').innerText = proveedores.length;

    document.getElementById('totalVendido').innerText = formatearMoneda(totalVendido);
    document.getElementById('totalComprado').innerText = formatearMoneda(totalComprado);
    document.getElementById('gananciaEstimada').innerText = formatearMoneda(ganancia);
}

function renderizarUltimosPedidos() {
    const tabla = document.getElementById('tablaUltimosPedidos');
    const lista = [...pedidos]
        .sort((a, b) => Number(b.id) - Number(a.id))
        .slice(0, 10);

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">No hay pedidos registrados.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(pedido => {
        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${pedido.numero_po ?? 'PO-' + String(pedido.id).padStart(3, '0')}</span>
                    <br>
                    <span class="sub-text">${pedido.fecha_pedido ?? ''}</span>
                </td>

                <td>
                    <span>${pedido.cliente?.nombre ?? 'Sin cliente'}</span>
                    <br>
                    <span class="sub-text">${pedido.cliente?.empresa ?? ''}</span>
                </td>

                <td>
                    ${badgeEstado(pedido.estado)}
                </td>

                <td class="text-end fw-bold text-success">
                    ${formatearMoneda(pedido.total ?? 0)}
                </td>
            </tr>
        `;
    });
}

function renderizarUltimasCompras() {
    const tabla = document.getElementById('tablaUltimasCompras');
    const lista = [...compras]
        .sort((a, b) => Number(b.id) - Number(a.id))
        .slice(0, 10);

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">No hay compras registradas.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(compra => {
        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${compra.proveedor?.empresa ?? compra.proveedor?.nombre ?? 'Sin proveedor'}</span>
                    <br>
                    <span class="sub-text">${compra.fecha_compra ?? ''}</span>
                </td>

                <td>
                    ${compra.pedido?.numero_po ?? 'Sin PO'}
                </td>

                <td>
                    ${badgeEstado(compra.estado)}
                </td>

                <td class="text-end fw-bold text-danger">
                    ${formatearMoneda(compra.total ?? 0)}
                </td>
            </tr>
        `;
    });
}

function badgeEstado(estado) {
    const texto = estado ?? 'pendiente';
    let clase = 'bg-secondary';

    if (texto === 'activo' || texto === 'entregado' || texto === 'recibida' || texto === 'confirmada') {
        clase = 'bg-success';
    }

    if (texto === 'pendiente') {
        clase = 'bg-warning text-dark';
    }

    if (texto === 'cancelado' || texto === 'cancelada' || texto === 'inactivo') {
        clase = 'bg-danger';
    }

    if (texto === 'en preparacion') {
        clase = 'bg-secondary';
    }

    return `
        <span class="badge badge-soft ${clase}">
            ${texto}
        </span>
    `;
}

function formatearMoneda(valor) {
    const numero = Number(valor ?? 0);
    const simbolo = configuracionDashboard.simbolo_moneda || '$';
    const moneda = configuracionDashboard.moneda || 'USD';

    return `${moneda}${numero.toFixed(2)}`;
}

function aplicarAccesosRapidos() {
    ocultarSiNoTienePermiso('.quick-pedidos', 'ver_pedidos');
    ocultarSiNoTienePermiso('.quick-compras', 'ver_compras');
    ocultarSiNoTienePermiso('.quick-clientes', 'ver_clientes');
    ocultarSiNoTienePermiso('.quick-proveedores', 'ver_proveedores');
    ocultarSiNoTienePermiso('.quick-productos', 'ver_productos');
    ocultarSiNoTienePermiso('.quick-reclamos', 'ver_reclamos');
    ocultarSiNoTienePermiso('.quick-usuarios', 'ver_usuarios');
    ocultarSiNoTienePermiso('.quick-configuracion', 'ver_configuracion');
    ocultarSiNoTienePermiso('.btn-reporte-general', 'ver_reportes');

    const quickLinks = document.querySelectorAll('.quick-link');
    const visibles = Array.from(quickLinks).filter(link => link.style.display !== 'none');

    const quickCard = document.getElementById('quickAccessCard');

    if (quickCard && visibles.length === 0) {
        quickCard.style.display = 'none';
    }
}

function generarReporteFechas(event) {
    event.preventDefault();

    if (!tienePermiso('ver_reportes')) {
        mostrarError('No tienes permiso para generar reportes.');
        return;
    }

    const desde = document.getElementById('reporteDesde').value;
    const hasta = document.getElementById('reporteHasta').value;

    const params = new URLSearchParams();

    if (desde) {
        params.append('desde', desde);
    }

    if (hasta) {
        params.append('hasta', hasta);
    }

    const url = `/reportes/pdf/fechas?${params.toString()}`;

    window.open(url, '_blank');
}
</script>
@endsection
