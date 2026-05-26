@extends('layouts.app')

@section('title', 'Panel del Proveedor')
@section('subtitle', 'Consulta tus POs, compras entregadas, reclamos y créditos aplicados')

@section('content')
<style>
    .provider-page-title {
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.6px;
    }

    .provider-page-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .provider-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 26px;
    }

    .provider-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .provider-header-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .provider-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 15px;
        background: #ecfdf5;
        color: #047857;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .provider-header-title h5 {
        margin: 0;
        font-weight: 900;
        color: #0f172a;
    }

    .provider-header-title p {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .summary-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        height: 100%;
    }

    .summary-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #ffffff;
    }

    .summary-label {
        color: #64748b;
        margin-bottom: 3px;
        font-size: 13px;
    }

    .summary-value {
        font-weight: 900;
        color: #0f172a;
        margin: 0;
    }

    .filter-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        margin-bottom: 26px;
    }

    .table thead th {
        background: #111827 !important;
        color: #ffffff !important;
        border: 0;
        white-space: nowrap;
        font-size: 12px;
    }

    .table tbody td {
        vertical-align: middle;
        font-size: 13px;
    }

    .main-text {
        font-weight: 900;
        color: #0f172a;
    }

    .sub-text {
        color: #64748b;
        font-size: 12px;
    }

    .badge-status {
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .empty-state {
        text-align: center;
        color: #64748b;
        padding: 34px 14px;
    }

    .provider-info-box {
        background: linear-gradient(135deg, #064e3b, #16a34a);
        color: #ffffff;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 36px rgba(22, 163, 74, 0.25);
        margin-bottom: 26px;
    }

    .provider-info-box h4 {
        font-weight: 900;
        margin-bottom: 4px;
    }

    .provider-info-box p {
        margin: 0;
        opacity: 0.9;
    }

    .provider-info-pill {
        display: inline-block;
        margin-top: 12px;
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        color: #ffffff;
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 800;
    }

    .evidencia-thumb {
        width: 72px;
        height: 72px;
        border-radius: 14px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .modal-content {
        border-radius: 22px;
        border: 0;
        overflow: hidden;
    }

    .tab-button {
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #334155;
        border-radius: 999px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 800;
        transition: all .2s ease;
    }

    .tab-button.active,
    .tab-button:hover {
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }

    .section-panel {
        display: none;
    }

    .section-panel.active {
        display: block;
    }

    @media (max-width: 768px) {
        .provider-header {
            padding: 16px;
        }

        .filter-box {
            padding: 14px;
        }

        .summary-icon {
            width: 52px;
            height: 52px;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="provider-page-title mb-1">Panel del Proveedor</h2>
        <p class="provider-page-subtitle mb-0">
            Consulta tus POs, compras entregadas, reclamos y créditos aplicados.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="cargarPanelProveedor()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button" class="btn btn-success" onclick="descargarReporteProveedor()">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Reporte PDF
        </button>
    </div>
</div>

<div class="filter-box">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label fw-bold">Desde</label>
            <input type="date" id="filtroDesdeProveedor" class="form-control">
        </div>

        <div class="col-12 col-md-4">
            <label class="form-label fw-bold">Hasta</label>
            <input type="date" id="filtroHastaProveedor" class="form-control">
        </div>

        <div class="col-12 col-md-4">
            <button type="button" class="btn btn-success w-100" onclick="cargarPanelProveedor()">
                <i class="bi bi-search me-1"></i>
                Consultar
            </button>
        </div>
    </div>
</div>

<div id="proveedorInfo" class="provider-info-box">
    <h4>Cargando proveedor...</h4>
    <p>Espere un momento mientras se carga la información.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Total compras</p>
                    <h3 class="summary-value" id="totalCompras">$0.00</h3>
                </div>
                <div class="summary-icon bg-success">
                    <i class="bi bi-bag-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Créditos</p>
                    <h3 class="summary-value text-danger" id="totalCreditos">$0.00</h3>
                </div>
                <div class="summary-icon bg-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">Total final</p>
                    <h3 class="summary-value" id="totalFinal">$0.00</h3>
                </div>
                <div class="summary-icon bg-primary">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="summary-label">POs / Reclamos</p>
                    <h3 class="summary-value" id="totalPosReclamos">0 / 0</h3>
                </div>
                <div class="summary-icon bg-dark">
                    <i class="bi bi-clipboard-data"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <button type="button" class="tab-button active" onclick="mostrarSeccion('pos', this)">
        <i class="bi bi-file-earmark-text me-1"></i>
        POs Asociados
    </button>

    <button type="button" class="tab-button" onclick="mostrarSeccion('compras', this)">
        <i class="bi bi-bag-check me-1"></i>
        Compras / Entregas
    </button>

    <button type="button" class="tab-button" onclick="mostrarSeccion('reclamos', this)">
        <i class="bi bi-exclamation-circle me-1"></i>
        Reclamos y Créditos
    </button>
</div>

<div id="seccion-pos" class="section-panel active">
    <div class="provider-card">
        <div class="provider-header">
            <div class="provider-header-title">
                <div class="provider-header-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <div>
                    <h5>POs Asociados</h5>
                    <p>Solo aparecen los POs que tienen compras asociadas a este proveedor.</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>PO</th>
                        <th>Cliente</th>
                        <th>Entrega</th>
                        <th>Compra</th>
                        <th>Total final</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody id="tablaPosProveedor">
                    <tr>
                        <td colspan="7" class="text-center">Cargando POs...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="seccion-compras" class="section-panel">
    <div class="provider-card">
        <div class="provider-header">
            <div class="provider-header-title">
                <div class="provider-header-icon">
                    <i class="bi bi-bag-check"></i>
                </div>

                <div>
                    <h5>Compras / Entregas</h5>
                    <p>Detalle de flores entregadas por el proveedor.</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Compra</th>
                        <th>PO</th>
                        <th>Flores</th>
                        <th>Total</th>
                        <th>Crédito</th>
                        <th>Total final</th>
                        <th class="text-center">Detalle</th>
                    </tr>
                </thead>

                <tbody id="tablaComprasProveedor">
                    <tr>
                        <td colspan="8" class="text-center">Cargando compras...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="seccion-reclamos" class="section-panel">
    <div class="provider-card">
        <div class="provider-header">
            <div class="provider-header-title">
                <div class="provider-header-icon" style="background:#fee2e2;color:#dc2626;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

                <div>
                    <h5>Reclamos y Créditos</h5>
                    <p>Créditos descontados por flor afectada o en mal estado.</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>PO / Compra</th>
                        <th>Flor</th>
                        <th>Cant. afectada</th>
                        <th>Crédito</th>
                        <th>Estado</th>
                        <th>Evidencia</th>
                    </tr>
                </thead>

                <tbody id="tablaReclamosProveedor">
                    <tr>
                        <td colspan="7" class="text-center">Cargando reclamos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetalleProveedor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="detalleTitulo">Detalle</h5>
                    <small class="text-muted" id="detalleSubtitulo">Información detallada</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="detalleContenido"></div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let proveedorPanel = null;
let proveedorActual = null;
let comprasProveedor = [];
let posProveedor = [];
let reclamosProveedor = [];

document.addEventListener('DOMContentLoaded', function () {
    const hoy = new Date();
    const inicioMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
    const finMes = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0);

    document.getElementById('filtroDesdeProveedor').value = inicioMes.toISOString().slice(0, 10);
    document.getElementById('filtroHastaProveedor').value = finMes.toISOString().slice(0, 10);

    cargarPanelProveedor();
});

function headersJsonProveedor() {
    const headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };

    const proveedorId = obtenerProveedorIdLocal();

    if (proveedorId) {
        headers['X-Proveedor-Id'] = proveedorId;
    }

    return headers;
}

function obtenerProveedorIdLocal() {
    try {
        const userRaw = localStorage.getItem('user') || localStorage.getItem('usuario');
        const user = userRaw ? JSON.parse(userRaw) : null;

        return user?.proveedor_id
            || user?.id_proveedor
            || user?.proveedor?.id
            || localStorage.getItem('proveedor_id')
            || '';
    } catch (error) {
        return localStorage.getItem('proveedor_id') || '';
    }
}

function extraerData(data) {
    return data?.data ?? data ?? {};
}

async function cargarPanelProveedor() {
    const desde = document.getElementById('filtroDesdeProveedor').value;
    const hasta = document.getElementById('filtroHastaProveedor').value;

    document.getElementById('tablaPosProveedor').innerHTML = `
        <tr><td colspan="7" class="text-center">Cargando POs...</td></tr>
    `;

    document.getElementById('tablaComprasProveedor').innerHTML = `
        <tr><td colspan="8" class="text-center">Cargando compras...</td></tr>
    `;

    document.getElementById('tablaReclamosProveedor').innerHTML = `
        <tr><td colspan="7" class="text-center">Cargando reclamos...</td></tr>
    `;

    try {
        const params = new URLSearchParams();

        if (desde) params.append('desde', desde);
        if (hasta) params.append('hasta', hasta);

        const response = await fetch(`${API_URL}/proveedor-panel/datos?${params.toString()}`, {
            method: 'GET',
            headers: headersJsonProveedor()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.message || data.error || 'No se pudo cargar el panel del proveedor.');
            limpiarPanel();
            return;
        }

        proveedorPanel = extraerData(data);
        proveedorActual = proveedorPanel.proveedor ?? null;
        comprasProveedor = proveedorPanel.compras ?? [];
        posProveedor = proveedorPanel.pos ?? [];
        reclamosProveedor = proveedorPanel.reclamos ?? [];

        renderProveedorInfo();
        renderResumen();
        renderPos();
        renderCompras();
        renderReclamos();

    } catch (error) {
        console.error('Error panel proveedor:', error);
        mostrarError('Error de conexión al cargar el panel del proveedor.');
        limpiarPanel();
    }
}

function limpiarPanel() {
    document.getElementById('proveedorInfo').innerHTML = `
        <h4>No se pudo cargar el proveedor</h4>
        <p>Verifica que el usuario proveedor tenga proveedor_id vinculado.</p>
    `;

    comprasProveedor = [];
    posProveedor = [];
    reclamosProveedor = [];

    renderResumen();
    renderPos();
    renderCompras();
    renderReclamos();
}

function renderProveedorInfo() {
    const proveedor = proveedorActual ?? {};

    document.getElementById('proveedorInfo').innerHTML = `
        <h4>${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Proveedor'}</h4>
        <p>
            ${proveedor.nombre ? 'Contacto: ' + proveedor.nombre : 'Proveedor vinculado al usuario actual'}
            ${proveedor.email ? ' · ' + proveedor.email : ''}
            ${proveedor.telefono ? ' · ' + proveedor.telefono : ''}
        </p>

        <span class="provider-info-pill">
            Periodo: ${proveedorPanel.desde} al ${proveedorPanel.hasta}
        </span>
    `;
}

function renderResumen() {
    const resumen = proveedorPanel?.resumen ?? {};

    document.getElementById('totalCompras').innerText = formatearDinero(resumen.total_compras ?? 0);
    document.getElementById('totalCreditos').innerText = formatearDinero(resumen.total_creditos ?? 0);
    document.getElementById('totalFinal').innerText = formatearDinero(resumen.total_final ?? 0);
    document.getElementById('totalPosReclamos').innerText = `${resumen.cantidad_pos ?? 0} / ${resumen.cantidad_reclamos ?? 0}`;
}

function renderPos() {
    const tbody = document.getElementById('tablaPosProveedor');
    tbody.innerHTML = '';

    if (!posProveedor.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty-state">No hay POs asociados para este periodo.</div>
                </td>
            </tr>
        `;
        return;
    }

    posProveedor.forEach(po => {
        const cliente = po.cliente ?? {};

        tbody.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${po.numero_po ?? 'Sin PO'}</span>
                    <br>
                    <span class="sub-text">Pedido #${po.pedido_id ?? '-'}</span>
                </td>

                <td>
                    <span class="main-text">${cliente.empresa ?? cliente.nombre ?? 'Sin cliente'}</span>
                    <br>
                    <span class="sub-text">${cliente.email ?? ''}</span>
                </td>

                <td>
                    ${formatearFecha(po.fecha_entrega)}
                    <br>
                    <span class="sub-text">Pedido: ${formatearFecha(po.fecha_pedido)}</span>
                </td>

                <td>
                    Compra #${po.compra_id ?? '-'}
                    <br>
                    <span class="sub-text">${formatearFecha(po.fecha_compra)}</span>
                </td>

                <td class="fw-bold text-success">${formatearDinero(po.total_final ?? 0)}</td>

                <td>${badgeEstado(po.estado)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="verDetallePO(${po.pedido_id})">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function renderCompras() {
    const tbody = document.getElementById('tablaComprasProveedor');
    tbody.innerHTML = '';

    if (!comprasProveedor.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="empty-state">No hay compras registradas para este periodo.</div>
                </td>
            </tr>
        `;
        return;
    }

    comprasProveedor.forEach(compra => {
        const pedido = compra.pedido ?? {};
        const detalles = compra.detalles ?? [];

        tbody.innerHTML += `
            <tr>
                <td>${formatearFecha(compra.fecha_compra)}</td>

                <td>
                    <span class="main-text">Compra #${compra.id}</span>
                    <br>
                    <span class="sub-text">${badgeEstado(compra.estado)}</span>
                </td>

                <td>${pedido.numero_po ?? 'Sin PO'}</td>

                <td>
                    ${detalles.length} flores
                    <br>
                    <span class="sub-text">${totalFloresDetalle(detalles)} unidades</span>
                </td>

                <td class="fw-bold">${formatearDinero(compra.total ?? 0)}</td>

                <td class="fw-bold text-danger">-${formatearDinero(compra.credito_reclamos ?? 0)}</td>

                <td class="fw-bold text-success">${formatearDinero(compra.total_final ?? 0)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="verDetalleCompra(${compra.id})">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function renderReclamos() {
    const tbody = document.getElementById('tablaReclamosProveedor');
    tbody.innerHTML = '';

    if (!reclamosProveedor.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty-state">No hay reclamos registrados para este periodo.</div>
                </td>
            </tr>
        `;
        return;
    }

    reclamosProveedor.forEach(reclamo => {
        const flor = reclamo.flor ?? {};
        const pedido = reclamo.pedido ?? {};
        const evidencia = obtenerEvidenciaPrincipal(reclamo);

        tbody.innerHTML += `
            <tr>
                <td>${formatearFecha(reclamo.fecha_reclamo)}</td>

                <td>
                    <span class="main-text">${pedido.numero_po ?? 'Sin PO'}</span>
                    <br>
                    <span class="sub-text">Compra #${reclamo.compra_id ?? '-'}</span>
                </td>

                <td>
                    <span class="main-text">${flor.nombre ?? 'Flor'}</span>
                    <br>
                    <span class="sub-text">${flor.variedad ?? '-'} · ${flor.color ?? '-'}</span>
                </td>

                <td>${Number(reclamo.cantidad_afectada ?? 0)}</td>

                <td class="fw-bold text-danger">-${formatearDinero(reclamo.valor_credito ?? 0)}</td>

                <td>${badgeEstado(reclamo.estado)}</td>

                <td>${renderEvidencia(evidencia)}</td>
            </tr>
        `;
    });
}

function verDetallePO(pedidoId) {
    const po = posProveedor.find(item => Number(item.pedido_id) === Number(pedidoId));

    if (!po) {
        mostrarError('PO no encontrado.');
        return;
    }

    const cliente = po.cliente ?? {};
    const detalles = po.detalles ?? [];

    document.getElementById('detalleTitulo').innerText = `PO ${po.numero_po ?? ''}`;
    document.getElementById('detalleSubtitulo').innerText = `Pedido #${po.pedido_id}`;

    document.getElementById('detalleContenido').innerHTML = `
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Cliente</small>
                    <div class="fw-bold">${cliente.empresa ?? cliente.nombre ?? 'Sin cliente'}</div>
                    <div class="text-muted small">${cliente.email ?? ''}</div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Fechas</small>
                    <div>Pedido: ${formatearFecha(po.fecha_pedido)}</div>
                    <div>Entrega: ${formatearFecha(po.fecha_entrega)}</div>
                </div>
            </div>

            <div class="col-12">
                ${tablaDetallesFlores(detalles)}
            </div>
        </div>
    `;

    new bootstrap.Modal(document.getElementById('modalDetalleProveedor')).show();
}

function verDetalleCompra(compraId) {
    const compra = comprasProveedor.find(item => Number(item.id) === Number(compraId));

    if (!compra) {
        mostrarError('Compra no encontrada.');
        return;
    }

    document.getElementById('detalleTitulo').innerText = `Compra #${compra.id}`;
    document.getElementById('detalleSubtitulo').innerText = `${compra.pedido?.numero_po ?? 'Sin PO'}`;

    document.getElementById('detalleContenido').innerHTML = `
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Total compra</small>
                    <div class="fw-bold">${formatearDinero(compra.total ?? 0)}</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Créditos</small>
                    <div class="fw-bold text-danger">-${formatearDinero(compra.credito_reclamos ?? 0)}</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Total final</small>
                    <div class="fw-bold text-success">${formatearDinero(compra.total_final ?? 0)}</div>
                </div>
            </div>

            <div class="col-12">
                ${tablaDetallesFlores(compra.detalles ?? [])}
            </div>
        </div>
    `;

    new bootstrap.Modal(document.getElementById('modalDetalleProveedor')).show();
}

function tablaDetallesFlores(detalles) {
    if (!detalles.length) {
        return `<div class="empty-state">No hay flores registradas.</div>`;
    }

    let html = `
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Flor</th>
                        <th>Variedad</th>
                        <th>Color</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
    `;

    detalles.forEach(detalle => {
        const flor = detalle.flor ?? {};

        html += `
            <tr>
                <td>${flor.nombre ?? 'Flor'}</td>
                <td>${flor.variedad ?? '-'}</td>
                <td>${flor.color ?? '-'}</td>
                <td>${Number(detalle.cantidad ?? 0)}</td>
                <td>${formatearDinero(detalle.precio_unitario ?? 0)}</td>
                <td>${formatearDinero(detalle.subtotal_calculado ?? 0)}</td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    return html;
}

function mostrarSeccion(nombre, boton) {
    document.querySelectorAll('.section-panel').forEach(panel => panel.classList.remove('active'));
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));

    document.getElementById(`seccion-${nombre}`).classList.add('active');
    boton.classList.add('active');
}

function obtenerEvidenciaPrincipal(reclamo) {
    if (Array.isArray(reclamo.evidencias) && reclamo.evidencias.length > 0) {
        return reclamo.evidencias.find(item => item.url || item.ruta) ?? null;
    }

    if (reclamo.evidencia_url || reclamo.evidencia) {
        return {
            url: reclamo.evidencia_url,
            ruta: reclamo.evidencia
        };
    }

    if (reclamo.evidencia_principal?.url || reclamo.evidencia_principal?.ruta) {
        return reclamo.evidencia_principal;
    }

    return null;
}

function renderEvidencia(evidencia) {
    if (!evidencia) {
        return '<span class="text-muted">Sin evidencia</span>';
    }

    const url = evidencia.url || evidencia.ruta;

    if (!url) {
        return '<span class="text-muted">Sin evidencia</span>';
    }

    const esImagen = /\.(jpg|jpeg|png|webp|gif|bmp)(\?.*)?$/i.test(url);

    if (esImagen) {
        return `
            <a href="${url}" target="_blank">
                <img src="${url}" class="evidencia-thumb" alt="Evidencia">
            </a>
        `;
    }

    return `
        <a href="${url}" target="_blank" class="btn btn-sm btn-outline-danger">
            Abrir
        </a>
    `;
}

function descargarReporteProveedor() {
    const proveedorId = proveedorActual?.id || obtenerProveedorIdLocal();

    if (!proveedorId) {
        mostrarError('No se pudo identificar el proveedor para generar el PDF.');
        return;
    }

    const desde = document.getElementById('filtroDesdeProveedor').value;
    const hasta = document.getElementById('filtroHastaProveedor').value;

    let url = `/proveedores/pdf/${proveedorId}`;

    const params = new URLSearchParams();

    if (desde) params.append('desde', desde);
    if (hasta) params.append('hasta', hasta);

    if (params.toString()) {
        url += `?${params.toString()}`;
    }

    window.open(url, '_blank');
}

function totalFloresDetalle(detalles) {
    return detalles.reduce((total, detalle) => total + Number(detalle.cantidad ?? 0), 0);
}

function formatearDinero(valor) {
    return `$${Number(valor ?? 0).toFixed(2)}`;
}

function formatearFecha(fecha) {
    if (!fecha) {
        return '-';
    }

    try {
        return new Date(fecha).toISOString().slice(0, 10);
    } catch (error) {
        return fecha;
    }
}

function badgeEstado(estado) {
    estado = String(estado ?? 'pendiente').toLowerCase();

    if (estado === 'aprobado' || estado === 'recibida' || estado === 'confirmada' || estado === 'completada') {
        return `<span class="badge badge-status bg-success">${estado}</span>`;
    }

    if (estado === 'rechazado' || estado === 'cancelada') {
        return `<span class="badge badge-status bg-danger">${estado}</span>`;
    }

    if (estado === 'revisado') {
        return `<span class="badge badge-status bg-primary">${estado}</span>`;
    }

    return `<span class="badge badge-status bg-warning text-dark">${estado}</span>`;
}
</script>
@endsection
