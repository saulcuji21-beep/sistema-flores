@extends('layouts.app')

@section('title', 'Pedidos / POs')
@section('subtitle', 'Gestión de pedidos y órdenes de compra')

@section('content')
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

    .filter-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        margin-bottom: 28px;
    }

    .module-card {
        border: 0;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 28px;
    }

    .module-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .module-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .module-title-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #ecfdf5;
        color: #047857;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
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

    .detalle-flor {
        border-left: 4px solid #16a34a;
        background: #f8fafc;
        border-radius: 12px;
        padding: 10px 12px;
        margin-bottom: 8px;
    }

    .modal-content {
        border-radius: 22px;
        border: 0;
        overflow: hidden;
    }

    .pedido-detalle-box {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        background: #f8fafc;
        padding: 16px;
    }

    .detalle-temp-table th {
        font-size: 12px;
        background: #111827;
        color: #ffffff;
    }

    .detalle-temp-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    .delete-modal-icon {
        width: 78px;
        height: 78px;
        border-radius: 24px;
        background: #fee2e2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        margin: 0 auto 18px;
    }

    .delete-modal-title {
        font-weight: 900;
        color: #111827;
        margin-bottom: 8px;
    }

    .delete-modal-text {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .delete-warning-box {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #9a3412;
        border-radius: 16px;
        padding: 12px 14px;
        font-size: 13px;
        margin-top: 16px;
    }

    @media (max-width: 768px) {
        .module-header {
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
        <h2 class="page-title mb-1">Pedidos / POs</h2>
        <p class="page-subtitle mb-0">
            Consulta y administra los pedidos registrados en el sistema.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button"
                class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#modalPedido"
                onclick="prepararNuevoPedido()">
            <i class="bi bi-plus-circle me-1"></i>
            Nuevo Pedido
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Pedidos</p>
                    <h3 class="fw-bold mb-0" id="totalPedidos">0</h3>
                </div>
                <div class="summary-icon bg-success">
                    <i class="bi bi-card-checklist"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Confirmados</p>
                    <h3 class="fw-bold mb-0" id="totalConfirmados">0</h3>
                </div>
                <div class="summary-icon bg-primary">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Pendientes</p>
                    <h3 class="fw-bold mb-0" id="totalPendientes">0</h3>
                </div>
                <div class="summary-icon bg-warning text-dark">
                    <i class="bi bi-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total</p>
                    <h3 class="fw-bold mb-0 text-success" id="totalValor">$0.00</h3>
                </div>
                <div class="summary-icon bg-dark">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="filter-box">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-lg-5">
            <label class="form-label fw-bold">Buscar</label>
            <input type="text"
                   id="buscarPedido"
                   class="form-control"
                   placeholder="Buscar PO, cliente, vendedor o estado..."
                   onkeyup="renderizarPedidos()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Estado</label>
            <select id="filtroEstado" class="form-select" onchange="renderizarPedidos()">
                <option value="">Todos</option>
                <option value="pendiente">Pendiente</option>
                <option value="confirmado">Confirmado</option>
                <option value="en_preparacion">En preparación</option>
                <option value="entregado">Entregado</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Desde</label>
            <input type="date" id="filtroDesde" class="form-control" onchange="cargarPedidos()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Hasta</label>
            <input type="date" id="filtroHasta" class="form-control" onchange="cargarPedidos()">
        </div>

        <div class="col-12 col-lg-1">
            <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">
                <i class="bi bi-x-circle"></i>
            </button>
        </div>
    </div>
</div>

<div class="module-card">
    <div class="module-header">
        <div class="module-title">
            <div class="module-title-icon">
                <i class="bi bi-list-check"></i>
            </div>

            <div>
                <h5>Lista de Pedidos</h5>
                <p>Para ver el detalle de flores, presiona el icono del ojo.</p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>PO</th>
                    <th>Cliente</th>
                    <th>Vendedor</th>
                    <th>Fechas</th>
                    <th>Estado</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaPedidos">
                <tr>
                    <td colspan="7" class="text-center">Cargando pedidos...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalPedido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarPedido(event)">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalPedidoTitulo">Nuevo Pedido</h5>
                    <small class="text-muted">Agrega cliente, fechas y flores del pedido.</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="pedido_id">

                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Número PO</label>
                        <input type="text"
                               id="numero_po"
                               class="form-control"
                               value="Se generará automáticamente"
                               readonly>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Cliente</label>
                        <select id="cliente_id" class="form-select" required>
                            <option value="">Seleccione cliente...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="estado_pedido" class="form-select">
                            <option value="pendiente">Pendiente</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="en_preparacion">En preparación</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Fecha pedido</label>
                        <input type="date" id="fecha_pedido" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Fecha entrega</label>
                        <input type="date" id="fecha_entrega" class="form-control">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Total pedido</label>
                        <input type="text"
                               id="total_pedido"
                               class="form-control fw-bold text-success"
                               value="$0.00"
                               readonly>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Observaciones</label>
                        <textarea id="observaciones" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <div class="pedido-detalle-box mt-2">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-flower2 text-success me-1"></i>
                        Flores del pedido
                    </h5>

                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-bold">Flor</label>
                            <select id="detalle_flor_id" class="form-select">
                                <option value="">Seleccione flor...</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label fw-bold">Cantidad</label>
                            <input type="number"
                                   id="detalle_cantidad"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   placeholder="0">
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label fw-bold">Precio</label>
                            <input type="number"
                                   id="detalle_precio"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00">
                        </div>

                        <div class="col-12 col-md-3">
                            <button type="button" class="btn btn-success w-100" onclick="agregarDetallePedido()">
                                <i class="bi bi-plus-circle me-1"></i>
                                Agregar flor
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table detalle-temp-table mb-0">
                            <thead>
                                <tr>
                                    <th>Flor</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                    <th class="text-center">Quitar</th>
                                </tr>
                            </thead>

                            <tbody id="tablaDetallesTemporales">
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No hay flores agregadas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-success w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i>
                    Guardar Pedido
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDetallePedido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-eye text-success me-1"></i>
                        Detalle del Pedido
                    </h5>
                    <small class="text-muted" id="detalleSubtitulo">Información del pedido</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">PO</small>
                            <div class="fw-bold fs-5" id="detallePO">---</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">Cliente</small>
                            <div class="fw-bold fs-5" id="detalleCliente">---</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">Estado</small>
                            <div class="fw-bold fs-5" id="detalleEstado">---</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">Total</small>
                            <div class="fw-bold fs-5 text-success" id="detalleTotal">$0.00</div>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-flower2 text-success me-1"></i>
                    Flores del pedido
                </h5>

                <div id="detalleFlores"></div>
            </div>

            <div class="modal-footer">
                <a href="#"
                   target="_blank"
                   class="btn btn-success"
                   id="btnPdfPedido">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Descargar PDF
                </a>

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEliminarPedido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="delete-modal-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h4 class="delete-modal-title">¿Eliminar este pedido?</h4>

                <p class="delete-modal-text">
                    Estás por eliminar el pedido
                    <strong id="textoPedidoEliminar">---</strong>.
                </p>

                <div class="delete-warning-box">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Esta acción eliminará también el detalle de flores del pedido.
                </div>
            </div>

            <div class="modal-footer border-0 d-flex flex-column flex-sm-row px-4 pb-4">
                <button type="button"
                        class="btn btn-light border w-100"
                        data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button"
                        class="btn btn-danger w-100"
                        id="btnConfirmarEliminarPedido"
                        onclick="confirmarEliminarPedido()">
                    <i class="bi bi-trash me-1"></i>
                    Sí, eliminar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let pedidos = [];
let clientes = [];
let flores = [];
let detallesTemporales = [];
let pedidoIdAEliminar = null;

document.addEventListener('DOMContentLoaded', function () {
    actualizarModulo();
});

function headersJson() {
    return {
        'Accept': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

function headersJsonNormal() {
    return {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

async function actualizarModulo() {
    await cargarClientes();
    await cargarFlores();
    await cargarPedidos();
}

async function cargarClientes() {
    try {
        const response = await fetch(`${API_URL}/clientes`, {
            headers: headersJson()
        });

        const data = await response.json();
        clientes = response.ok && data.success ? data.data : [];
        llenarClientes();

    } catch (error) {
        console.error('Error al cargar clientes:', error);
        clientes = [];
        llenarClientes();
    }
}

async function cargarFlores() {
    try {
        const response = await fetch(`${API_URL}/productos`, {
            headers: headersJson()
        });

        const data = await response.json();
        flores = response.ok && data.success ? data.data : [];
        llenarFlores();

    } catch (error) {
        console.error('Error al cargar flores:', error);
        flores = [];
        llenarFlores();
    }
}

async function cargarPedidos() {
    const tabla = document.getElementById('tablaPedidos');

    tabla.innerHTML = `
        <tr>
            <td colspan="7" class="text-center">Cargando pedidos...</td>
        </tr>
    `;

    try {
        const params = new URLSearchParams();

        const desde = document.getElementById('filtroDesde')?.value;
        const hasta = document.getElementById('filtroHasta')?.value;

        if (desde) {
            params.append('desde', desde);
        }

        if (hasta) {
            params.append('hasta', hasta);
        }

        const response = await fetch(`${API_URL}/pedidos?${params.toString()}`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            pedidos = [];
            renderizarPedidos();
            actualizarResumen();
            mostrarError(data.error || data.message || 'Error al cargar pedidos.');
            return;
        }

        pedidos = data.data || data.pedidos || [];

        renderizarPedidos();
        actualizarResumen();

    } catch (error) {
        console.error('Error al cargar pedidos:', error);
        pedidos = [];
        renderizarPedidos();
        actualizarResumen();
        mostrarError('Error de conexión al cargar pedidos.');
    }
}

function llenarClientes() {
    const select = document.getElementById('cliente_id');

    if (!select) {
        return;
    }

    select.innerHTML = '<option value="">Seleccione cliente...</option>';

    clientes.forEach(cliente => {
        select.innerHTML += `
            <option value="${cliente.id}">
                ${cliente.empresa ?? cliente.nombre ?? 'Cliente #' + cliente.id}
            </option>
        `;
    });
}

function llenarFlores() {
    const select = document.getElementById('detalle_flor_id');

    if (!select) {
        return;
    }

    select.innerHTML = '<option value="">Seleccione flor...</option>';

    flores.forEach(flor => {
        const precio = Number(flor.precio_base ?? flor.precio ?? flor.precio_unitario ?? 0);

        select.innerHTML += `
            <option value="${flor.id}" data-precio="${precio}">
                ${flor.nombre ?? 'Flor'} ${flor.variedad ? '- ' + flor.variedad : ''} ${flor.color ? '- ' + flor.color : ''}
            </option>
        `;
    });

    select.onchange = function () {
        const option = select.options[select.selectedIndex];
        const precio = option ? option.getAttribute('data-precio') : 0;

        document.getElementById('detalle_precio').value = precio || 0;
    };
}

function renderizarPedidos() {
    const tabla = document.getElementById('tablaPedidos');
    const busqueda = document.getElementById('buscarPedido')?.value.toLowerCase() || '';
    const estado = document.getElementById('filtroEstado')?.value || '';

    const lista = pedidos.filter(pedido => {
        const cliente = pedido.cliente ?? {};
        const vendedor = pedido.vendedor ?? {};

        const texto = `
            ${pedido.id ?? ''}
            ${pedido.numero_po ?? ''}
            ${pedido.estado ?? ''}
            ${cliente.nombre ?? ''}
            ${cliente.empresa ?? ''}
            ${cliente.email ?? ''}
            ${vendedor.nombre ?? ''}
            ${vendedor.name ?? ''}
            ${vendedor.email ?? ''}
        `.toLowerCase();

        const coincideBusqueda = texto.includes(busqueda);
        const coincideEstado = estado ? normalizarEstadoVista(pedido.estado) === estado : true;

        return coincideBusqueda && coincideEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty-state">No hay pedidos para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(pedido => {
        const cliente = pedido.cliente ?? {};
        const vendedor = pedido.vendedor ?? {};

        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${pedido.numero_po ?? 'PO-' + pedido.id}</span>
                    <br>
                    <span class="sub-text">ID: ${pedido.id}</span>
                </td>

                <td>
                    <span class="main-text">${cliente.empresa ?? cliente.nombre ?? 'Sin cliente'}</span>
                    <br>
                    <span class="sub-text">${cliente.email ?? cliente.telefono ?? ''}</span>
                </td>

                <td>
                    <span class="main-text">${vendedor.nombre ?? vendedor.name ?? 'Sin vendedor'}</span>
                    <br>
                    <span class="sub-text">${vendedor.email ?? ''}</span>
                </td>

                <td>
                    <span class="main-text">Pedido: ${formatearFecha(pedido.fecha_pedido)}</span>
                    <br>
                    <span class="sub-text">Entrega: ${formatearFecha(pedido.fecha_entrega)}</span>
                </td>

                <td>${badgeEstado(pedido.estado)}</td>

                <td class="text-end fw-bold text-success">
                    ${formatearDinero(pedido.total)}
                </td>

                <td class="text-center">
                    <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="verDetallePedido(${pedido.id})"
                            title="Ver detalle">
                        <i class="bi bi-eye"></i>
                    </button>

                    <button type="button"
                            class="btn btn-sm btn-outline-success"
                            onclick="editarPedido(${pedido.id})"
                            title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <a href="/pedidos/pdf/${pedido.id}"
                       target="_blank"
                       class="btn btn-sm btn-outline-danger"
                       title="PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger"
                            onclick="eliminarPedido(${pedido.id})"
                            title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function prepararNuevoPedido() {
    document.getElementById('modalPedidoTitulo').innerText = 'Nuevo Pedido';
    document.getElementById('pedido_id').value = '';
    document.getElementById('numero_po').value = 'Se generará automáticamente';
    document.getElementById('cliente_id').value = '';
    document.getElementById('fecha_pedido').value = new Date().toISOString().slice(0, 10);
    document.getElementById('fecha_entrega').value = '';
    document.getElementById('estado_pedido').value = 'pendiente';
    document.getElementById('observaciones').value = '';

    detallesTemporales = [];
    limpiarFormularioDetalle();
    renderizarDetallesTemporales();
}

function editarPedido(id) {
    const pedido = pedidos.find(item => Number(item.id) === Number(id));

    if (!pedido) {
        mostrarError('Pedido no encontrado.');
        return;
    }

    document.getElementById('modalPedidoTitulo').innerText = 'Editar Pedido';
    document.getElementById('pedido_id').value = pedido.id;
    document.getElementById('numero_po').value = pedido.numero_po ?? 'PO automático';
    document.getElementById('cliente_id').value = pedido.cliente_id ?? '';
    document.getElementById('fecha_pedido').value = formatearFechaInput(pedido.fecha_pedido);
    document.getElementById('fecha_entrega').value = formatearFechaInput(pedido.fecha_entrega);
    document.getElementById('estado_pedido').value = normalizarEstadoVista(pedido.estado);
    document.getElementById('observaciones').value = pedido.observaciones ?? '';

    detallesTemporales = (pedido.detalles ?? []).map(detalle => {
        const flor = detalle.flor ?? {};
        const cantidad = Number(detalle.cantidad ?? 0);
        const precio = Number(detalle.precio_unitario ?? detalle.precio ?? 0);

        return {
            flor_id: detalle.flor_id ?? detalle.producto_id ?? detalle.id_flor ?? detalle.id_producto ?? flor.id,
            nombre: flor.nombre ?? 'Flor',
            variedad: flor.variedad ?? '',
            color: flor.color ?? '',
            cantidad: cantidad,
            precio_unitario: precio,
            subtotal: cantidad * precio
        };
    });

    limpiarFormularioDetalle();
    renderizarDetallesTemporales();

    const modal = new bootstrap.Modal(document.getElementById('modalPedido'));
    modal.show();
}

function agregarDetallePedido() {
    const florSelect = document.getElementById('detalle_flor_id');
    const florId = florSelect.value;
    const cantidad = Number(document.getElementById('detalle_cantidad').value || 0);
    const precio = Number(document.getElementById('detalle_precio').value || 0);

    if (!florId) {
        mostrarError('Selecciona una flor.');
        return;
    }

    if (cantidad <= 0) {
        mostrarError('Ingresa una cantidad válida.');
        return;
    }

    const flor = flores.find(item => Number(item.id) === Number(florId));

    if (!flor) {
        mostrarError('Flor no encontrada.');
        return;
    }

    detallesTemporales.push({
        flor_id: Number(florId),
        nombre: flor.nombre ?? 'Flor',
        variedad: flor.variedad ?? '',
        color: flor.color ?? '',
        cantidad: cantidad,
        precio_unitario: precio,
        subtotal: cantidad * precio
    });

    limpiarFormularioDetalle();
    renderizarDetallesTemporales();
}

function quitarDetallePedido(index) {
    detallesTemporales.splice(index, 1);
    renderizarDetallesTemporales();
}

function limpiarFormularioDetalle() {
    document.getElementById('detalle_flor_id').value = '';
    document.getElementById('detalle_cantidad').value = '';
    document.getElementById('detalle_precio').value = '';
}

function renderizarDetallesTemporales() {
    const tabla = document.getElementById('tablaDetallesTemporales');

    tabla.innerHTML = '';

    if (detallesTemporales.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted">No hay flores agregadas.</td>
            </tr>
        `;

        actualizarTotalModal();
        return;
    }

    detallesTemporales.forEach((detalle, index) => {
        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${detalle.nombre}</span>
                    <br>
                    <span class="sub-text">${detalle.variedad || '-'} · ${detalle.color || '-'}</span>
                </td>

                <td>${detalle.cantidad}</td>
                <td>${formatearDinero(detalle.precio_unitario)}</td>
                <td class="fw-bold text-success">${formatearDinero(detalle.subtotal)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="quitarDetallePedido(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    actualizarTotalModal();
}

function actualizarTotalModal() {
    const total = detallesTemporales.reduce((suma, detalle) => {
        return suma + Number(detalle.subtotal ?? 0);
    }, 0);

    document.getElementById('total_pedido').value = formatearDinero(total);
}

async function guardarPedido(event) {
    event.preventDefault();

    if (detallesTemporales.length === 0) {
        mostrarError('Agrega al menos una flor al pedido.');
        return;
    }

    const id = document.getElementById('pedido_id').value;

    const payload = {
        cliente_id: document.getElementById('cliente_id').value,
        fecha_pedido: document.getElementById('fecha_pedido').value,
        fecha_entrega: document.getElementById('fecha_entrega').value,
        estado: document.getElementById('estado_pedido').value,
        observaciones: document.getElementById('observaciones').value,
        detalles: detallesTemporales.map(detalle => ({
            flor_id: detalle.flor_id,
            cantidad: detalle.cantidad,
            precio_unitario: detalle.precio_unitario
        }))
    };

    const url = id ? `${API_URL}/pedidos/${id}` : `${API_URL}/pedidos`;
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: headersJsonNormal(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.error || data.message || 'No se pudo guardar el pedido.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalPedido')).hide();

        mostrarToast(id ? 'Pedido actualizado correctamente.' : 'Pedido creado correctamente.', 'success');

        await cargarPedidos();

    } catch (error) {
        console.error('Error al guardar pedido:', error);
        mostrarError('Error al guardar pedido.');
    }
}

function verDetallePedido(id) {
    const pedido = pedidos.find(item => Number(item.id) === Number(id));

    if (!pedido) {
        mostrarError('Pedido no encontrado.');
        return;
    }

    const cliente = pedido.cliente ?? {};

    document.getElementById('detalleSubtitulo').innerText =
        `Pedido ${pedido.numero_po ?? 'PO-' + pedido.id}`;

    document.getElementById('detallePO').innerText =
        pedido.numero_po ?? 'PO-' + pedido.id;

    document.getElementById('detalleCliente').innerText =
        cliente.empresa ?? cliente.nombre ?? 'Sin cliente';

    document.getElementById('detalleEstado').innerHTML =
        badgeEstado(pedido.estado);

    document.getElementById('detalleTotal').innerText =
        formatearDinero(pedido.total);

    document.getElementById('btnPdfPedido').href =
        `/pedidos/pdf/${pedido.id}`;

    renderizarDetalleFlores(pedido.detalles ?? []);

    const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
    modal.show();
}

function renderizarDetalleFlores(detalles) {
    const contenedor = document.getElementById('detalleFlores');

    contenedor.innerHTML = '';

    if (!detalles || detalles.length === 0) {
        contenedor.innerHTML = `
            <div class="empty-state border rounded-4">
                Este pedido no tiene flores registradas.
            </div>
        `;
        return;
    }

    detalles.forEach(detalle => {
        const flor = detalle.flor ?? {};

        const cantidad = Number(detalle.cantidad ?? 0);
        const precio = Number(detalle.precio_unitario ?? detalle.precio ?? 0);
        const subtotal = Number(detalle.subtotal ?? (cantidad * precio));

        contenedor.innerHTML += `
            <div class="detalle-flor">
                <strong>${flor.nombre ?? 'Flor no registrada'}</strong>
                <br>
                <span class="sub-text">
                    ${flor.variedad ?? '-'} ·
                    ${flor.color ?? '-'} ·
                    Tipo: ${flor.tipo ?? '-'}
                </span>
                <br>
                <span class="sub-text">
                    Cantidad: ${cantidad} |
                    Precio: ${formatearDinero(precio)} |
                    Subtotal: ${formatearDinero(subtotal)}
                </span>
            </div>
        `;
    });
}

function eliminarPedido(id) {
    const pedido = pedidos.find(item => Number(item.id) === Number(id));

    if (!pedido) {
        mostrarError('Pedido no encontrado.');
        return;
    }

    pedidoIdAEliminar = id;

    const numeroPedido = pedido.numero_po ?? 'PO-' + pedido.id;

    document.getElementById('textoPedidoEliminar').innerText = numeroPedido;

    const modal = new bootstrap.Modal(document.getElementById('modalEliminarPedido'));
    modal.show();
}

async function confirmarEliminarPedido() {
    if (!pedidoIdAEliminar) {
        mostrarError('No se seleccionó ningún pedido para eliminar.');
        return;
    }

    const boton = document.getElementById('btnConfirmarEliminarPedido');
    const textoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = `
        <span class="spinner-border spinner-border-sm me-1"></span>
        Eliminando...
    `;

    try {
        const response = await fetch(`${API_URL}/pedidos/${pedidoIdAEliminar}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.error || data.message || 'No se pudo eliminar el pedido.');
            return;
        }

        const modalElement = document.getElementById('modalEliminarPedido');
        const modal = bootstrap.Modal.getInstance(modalElement);

        if (modal) {
            modal.hide();
        }

        pedidoIdAEliminar = null;

        mostrarToast('Pedido eliminado correctamente.', 'success');

        await cargarPedidos();

    } catch (error) {
        console.error('Error al eliminar pedido:', error);
        mostrarError('Error de conexión al eliminar pedido.');
    } finally {
        boton.disabled = false;
        boton.innerHTML = textoOriginal;
    }
}

function actualizarResumen() {
    document.getElementById('totalPedidos').innerText = pedidos.length;

    document.getElementById('totalConfirmados').innerText =
        pedidos.filter(p => normalizarEstadoVista(p.estado) === 'confirmado').length;

    document.getElementById('totalPendientes').innerText =
        pedidos.filter(p => normalizarEstadoVista(p.estado) === 'pendiente').length;

    const total = pedidos.reduce((suma, pedido) => {
        return suma + Number(pedido.total ?? 0);
    }, 0);

    document.getElementById('totalValor').innerText = formatearDinero(total);
}

function badgeEstado(estado) {
    const normalizado = normalizarEstadoVista(estado);

    let clase = 'bg-secondary';
    let etiqueta = 'Pendiente';

    if (normalizado === 'confirmado') {
        clase = 'bg-success';
        etiqueta = 'Confirmado';
    }

    if (normalizado === 'pendiente') {
        clase = 'bg-warning text-dark';
        etiqueta = 'Pendiente';
    }

    if (normalizado === 'cancelado') {
        clase = 'bg-danger';
        etiqueta = 'Cancelado';
    }

    if (normalizado === 'entregado') {
        clase = 'bg-success';
        etiqueta = 'Entregado';
    }

    if (normalizado === 'en_preparacion') {
        clase = 'bg-secondary';
        etiqueta = 'En preparación';
    }

    return `<span class="badge badge-status ${clase}">${etiqueta}</span>`;
}

function normalizarEstadoVista(estado) {
    estado = String(estado ?? 'pendiente').toLowerCase().trim();

    if (estado === 'confirmada' || estado === 'confirmado') {
        return 'confirmado';
    }

    if (estado === 'cancelada' || estado === 'cancelado') {
        return 'cancelado';
    }

    if (estado === 'entregada' || estado === 'entregado') {
        return 'entregado';
    }

    if (
        estado === 'en preparación' ||
        estado === 'en preparacion' ||
        estado === 'preparacion' ||
        estado === 'preparando' ||
        estado === 'en_preparacion'
    ) {
        return 'en_preparacion';
    }

    return 'pendiente';
}

function formatearFecha(fecha) {
    if (!fecha) {
        return 'No definida';
    }

    try {
        return new Date(fecha).toISOString().slice(0, 10);
    } catch (error) {
        return fecha;
    }
}

function formatearFechaInput(fecha) {
    if (!fecha) {
        return '';
    }

    try {
        return new Date(fecha).toISOString().slice(0, 10);
    } catch (error) {
        return fecha;
    }
}

function formatearDinero(valor) {
    return `$${Number(valor ?? 0).toFixed(2)}`;
}

function limpiarFiltros() {
    document.getElementById('buscarPedido').value = '';
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroDesde').value = '';
    document.getElementById('filtroHasta').value = '';

    cargarPedidos();
}
</script>
@endsection
