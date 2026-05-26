@extends('layouts.app')

@section('title', 'Compras')
@section('subtitle', 'Gestión de compras realizadas a proveedores')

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

    .modal-content {
        border-radius: 22px;
        border: 0;
        overflow: hidden;
    }

    .detalle-box {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        background: #f8fafc;
        padding: 16px;
    }

    .detalle-flor {
        border-left: 4px solid #16a34a;
        background: #f8fafc;
        border-radius: 12px;
        padding: 10px 12px;
        margin-bottom: 8px;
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
        <h2 class="page-title mb-1">Compras</h2>
        <p class="page-subtitle mb-0">
            Registra compras realizadas a proveedores, tomando únicamente las flores pendientes del PO.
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
                data-bs-target="#modalCompra"
                onclick="prepararNuevaCompra()">
            <i class="bi bi-plus-circle me-1"></i>
            Nueva Compra
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Compras</p>
                    <h3 class="fw-bold mb-0" id="totalCompras">0</h3>
                </div>
                <div class="summary-icon bg-success">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Recibidas</p>
                    <h3 class="fw-bold mb-0" id="totalRecibidas">0</h3>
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
                    <p class="text-muted mb-1">Total Comprado</p>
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
                   id="buscarCompra"
                   class="form-control"
                   placeholder="Buscar proveedor, PO, cliente, estado..."
                   onkeyup="renderizarCompras()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Estado</label>
            <select id="filtroEstado" class="form-select" onchange="renderizarCompras()">
                <option value="">Todos</option>
                <option value="pendiente">Pendiente</option>
                <option value="confirmada">Confirmada</option>
                <option value="recibida">Recibida</option>
                <option value="cancelada">Cancelada</option>
            </select>
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Desde</label>
            <input type="date" id="filtroDesde" class="form-control" onchange="cargarCompras()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Hasta</label>
            <input type="date" id="filtroHasta" class="form-control" onchange="cargarCompras()">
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
                <h5>Lista de Compras</h5>
                <p>Para ver el detalle de flores compradas, presiona el icono del ojo.</p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Compra</th>
                    <th>Proveedor</th>
                    <th>PO / Cliente</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaCompras">
                <tr>
                    <td colspan="7" class="text-center">Cargando compras...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarCompra(event)">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalCompraTitulo">Nueva Compra</h5>
                    <small class="text-muted">Selecciona un PO y registra solo las flores pendientes de ese pedido.</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="compra_id">

                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Número compra</label>
                        <input type="text"
                               id="numero_compra"
                               class="form-control"
                               value="Se generará automáticamente"
                               readonly>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Proveedor</label>
                        <select id="proveedor_id" class="form-select" required>
                            <option value="">Seleccione proveedor...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Pedido / PO</label>
                        <select id="pedido_id"
                                class="form-select"
                                required
                                onchange="cambiarPedidoCompra()">
                            <option value="">Seleccione PO...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="estado_compra" class="form-select">
                            <option value="pendiente">Pendiente</option>
                            <option value="confirmada">Confirmada</option>
                            <option value="recibida">Recibida</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Fecha compra</label>
                        <input type="date" id="fecha_compra" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Fecha entrega</label>
                        <input type="date" id="fecha_entrega" class="form-control">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Total compra</label>
                        <input type="text"
                               id="total_compra"
                               class="form-control fw-bold text-success"
                               value="$0.00"
                               readonly>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Observaciones</label>
                        <textarea id="observaciones" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <div class="detalle-box mt-2">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-flower2 text-success me-1"></i>
                        Flores pendientes del PO
                    </h5>

                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-bold">Flor pendiente</label>
                            <select id="detalle_flor_id" class="form-select" disabled>
                                <option value="">Primero selecciona un PO...</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label fw-bold">Cantidad</label>
                            <input type="number"
                                   id="detalle_cantidad"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   placeholder="0"
                                   disabled>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label fw-bold">Precio</label>
                            <input type="number"
                                   id="detalle_precio"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   disabled>
                        </div>

                        <div class="col-12 col-md-3">
                            <button type="button" class="btn btn-success w-100" onclick="agregarDetalleCompra()">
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
                    Guardar Compra
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDetalleCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-eye text-success me-1"></i>
                        Detalle de Compra
                    </h5>
                    <small class="text-muted" id="detalleSubtitulo">Información de la compra</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">Compra</small>
                            <div class="fw-bold fs-5" id="detalleCompraNumero">---</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="border rounded-4 p-3 bg-light h-100">
                            <small class="text-muted fw-bold">Proveedor</small>
                            <div class="fw-bold fs-5" id="detalleProveedor">---</div>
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
                    Flores compradas
                </h5>

                <div id="detalleFlores"></div>
            </div>

            <div class="modal-footer">
                <a href="#"
                   target="_blank"
                   class="btn btn-success"
                   id="btnPdfCompra">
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

<div class="modal fade" id="modalEliminarCompra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="delete-modal-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h4 class="delete-modal-title">¿Eliminar esta compra?</h4>

                <p class="delete-modal-text">
                    Estás por eliminar la compra
                    <strong id="textoCompraEliminar">---</strong>.
                </p>

                <div class="delete-warning-box">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Esta acción eliminará también el detalle de flores compradas y liberará nuevamente las cantidades pendientes del PO.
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
                        id="btnConfirmarEliminarCompra"
                        onclick="confirmarEliminarCompra()">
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
let compras = [];
let proveedores = [];
let pedidos = [];
let detallesTemporales = [];
let compraIdAEliminar = null;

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
    await cargarProveedores();
    await cargarPedidos();
    await cargarCompras();
}

async function cargarProveedores() {
    try {
        const response = await fetch(`${API_URL}/proveedores`, {
            headers: headersJson()
        });

        const data = await response.json();
        proveedores = response.ok && data.success ? data.data : [];
        llenarProveedores();

    } catch (error) {
        console.error('Error al cargar proveedores:', error);
        proveedores = [];
        llenarProveedores();
    }
}

async function cargarPedidos() {
    try {
        const response = await fetch(`${API_URL}/pedidos`, {
            headers: headersJson()
        });

        const data = await response.json();
        pedidos = response.ok && data.success ? data.data : [];
        llenarPedidos();

    } catch (error) {
        console.error('Error al cargar pedidos:', error);
        pedidos = [];
        llenarPedidos();
    }
}

async function cargarCompras() {
    const tabla = document.getElementById('tablaCompras');

    tabla.innerHTML = `
        <tr>
            <td colspan="7" class="text-center">Cargando compras...</td>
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

        const response = await fetch(`${API_URL}/compras?${params.toString()}`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            compras = [];
            renderizarCompras();
            actualizarResumen();
            mostrarError(data.error || data.message || 'Error al cargar compras.');
            return;
        }

        compras = data.data || data.compras || [];

        renderizarCompras();
        actualizarResumen();

    } catch (error) {
        console.error('Error al cargar compras:', error);
        compras = [];
        renderizarCompras();
        actualizarResumen();
        mostrarError('Error de conexión al cargar compras.');
    }
}

function llenarProveedores() {
    const select = document.getElementById('proveedor_id');

    if (!select) {
        return;
    }

    select.innerHTML = '<option value="">Seleccione proveedor...</option>';

    proveedores.forEach(proveedor => {
        select.innerHTML += `
            <option value="${proveedor.id}">
                ${proveedor.empresa ?? proveedor.nombre ?? proveedor.finca ?? 'Proveedor #' + proveedor.id}
            </option>
        `;
    });
}

function llenarPedidos() {
    const select = document.getElementById('pedido_id');

    if (!select) {
        return;
    }

    select.innerHTML = '<option value="">Seleccione PO...</option>';

    pedidos.forEach(pedido => {
        const cliente = pedido.cliente ?? {};

        select.innerHTML += `
            <option value="${pedido.id}">
                ${pedido.numero_po ?? 'PO-' + pedido.id}
                ${cliente.empresa ? '- ' + cliente.empresa : ''}
            </option>
        `;
    });
}

function obtenerPedidoSeleccionado() {
    const pedidoId = document.getElementById('pedido_id')?.value;

    if (!pedidoId) {
        return null;
    }

    return pedidos.find(pedido => Number(pedido.id) === Number(pedidoId)) ?? null;
}

function obtenerFloresDelPedidoSeleccionado() {
    const pedido = obtenerPedidoSeleccionado();

    if (!pedido || !pedido.detalles || pedido.detalles.length === 0) {
        return [];
    }

    const mapa = {};

    pedido.detalles.forEach(detalle => {
        const flor = detalle.flor ?? {};

        const florId =
            detalle.flor_id ??
            detalle.producto_id ??
            detalle.id_flor ??
            detalle.id_producto ??
            detalle.flor_id_real ??
            flor.id;

        if (!florId) {
            return;
        }

        const cantidadSolicitada = Number(detalle.cantidad_solicitada ?? detalle.cantidad ?? 0);
        const cantidadComprada = Number(detalle.cantidad_comprada ?? 0);
        const cantidadPendiente = Number(detalle.cantidad_pendiente ?? (cantidadSolicitada - cantidadComprada));

        const precio = Number(
            detalle.precio_unitario ??
            detalle.precio ??
            flor.precio_base ??
            flor.precio ??
            0
        );

        if (!mapa[florId]) {
            mapa[florId] = {
                id: Number(florId),
                nombre: flor.nombre ?? 'Flor',
                variedad: flor.variedad ?? '',
                color: flor.color ?? '',
                tipo: flor.tipo ?? '',
                cantidad_solicitada: 0,
                cantidad_comprada: 0,
                cantidad_pendiente: 0,
                precio: precio
            };
        }

        mapa[florId].cantidad_solicitada += cantidadSolicitada;
        mapa[florId].cantidad_comprada += cantidadComprada;
        mapa[florId].cantidad_pendiente += Math.max(cantidadPendiente, 0);
    });

    return Object.values(mapa).filter(flor => Number(flor.cantidad_pendiente) > 0);
}

function llenarFloresPorPedido() {
    const select = document.getElementById('detalle_flor_id');
    const cantidadInput = document.getElementById('detalle_cantidad');
    const precioInput = document.getElementById('detalle_precio');

    if (!select) {
        return;
    }

    const floresPermitidas = obtenerFloresDelPedidoSeleccionado();

    select.innerHTML = '';

    if (floresPermitidas.length === 0) {
        select.innerHTML = '<option value="">El PO no tiene flores pendientes por comprar</option>';
        select.disabled = true;

        if (cantidadInput) {
            cantidadInput.value = '';
            cantidadInput.disabled = true;
        }

        if (precioInput) {
            precioInput.value = '';
            precioInput.disabled = true;
        }

        return;
    }

    select.disabled = false;

    if (cantidadInput) {
        cantidadInput.disabled = false;
        cantidadInput.value = '';
        cantidadInput.removeAttribute('max');
        cantidadInput.placeholder = '0';
    }

    if (precioInput) {
        precioInput.disabled = false;
        precioInput.value = '';
    }

    select.innerHTML = '<option value="">Seleccione flor pendiente del PO...</option>';

    floresPermitidas.forEach(flor => {
        select.innerHTML += `
            <option value="${flor.id}"
                    data-precio="${flor.precio}"
                    data-cantidad="${flor.cantidad_pendiente}">
                ${flor.nombre}
                ${flor.variedad ? '- ' + flor.variedad : ''}
                ${flor.color ? '- ' + flor.color : ''}
                | Solicitado: ${flor.cantidad_solicitada}
                | Comprado: ${flor.cantidad_comprada}
                | Pendiente: ${flor.cantidad_pendiente}
            </option>
        `;
    });

    select.onchange = function () {
        const option = select.options[select.selectedIndex];

        const precio = option ? option.getAttribute('data-precio') : 0;
        const cantidadPendiente = option ? option.getAttribute('data-cantidad') : '';

        document.getElementById('detalle_precio').value = precio || 0;

        if (cantidadPendiente) {
            document.getElementById('detalle_cantidad').max = cantidadPendiente;
            document.getElementById('detalle_cantidad').placeholder = `Pendiente máx. ${cantidadPendiente}`;
        }
    };
}

function cambiarPedidoCompra() {
    detallesTemporales = [];
    limpiarFormularioDetalle();
    renderizarDetallesTemporales();
    llenarFloresPorPedido();
}

function renderizarCompras() {
    const tabla = document.getElementById('tablaCompras');
    const busqueda = document.getElementById('buscarCompra')?.value.toLowerCase() || '';
    const estado = document.getElementById('filtroEstado')?.value || '';

    const lista = compras.filter(compra => {
        const proveedor = compra.proveedor ?? {};
        const pedido = compra.pedido ?? {};
        const cliente = pedido.cliente ?? compra.cliente ?? {};

        const texto = `
            ${compra.id ?? ''}
            ${compra.numero_compra ?? ''}
            ${compra.estado ?? ''}
            ${proveedor.nombre ?? ''}
            ${proveedor.empresa ?? ''}
            ${proveedor.finca ?? ''}
            ${pedido.numero_po ?? ''}
            ${cliente.nombre ?? ''}
            ${cliente.empresa ?? ''}
        `.toLowerCase();

        const coincideBusqueda = texto.includes(busqueda);
        const coincideEstado = estado ? normalizarEstadoCompraVista(compra.estado) === estado : true;

        return coincideBusqueda && coincideEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="empty-state">No hay compras para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(compra => {
        const proveedor = compra.proveedor ?? {};
        const pedido = compra.pedido ?? {};
        const cliente = pedido.cliente ?? compra.cliente ?? {};

        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${compra.numero_compra ?? 'COMP-' + compra.id}</span>
                    <br>
                    <span class="sub-text">ID: ${compra.id}</span>
                </td>

                <td>
                    <span class="main-text">${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Sin proveedor'}</span>
                    <br>
                    <span class="sub-text">${proveedor.email ?? proveedor.telefono ?? ''}</span>
                </td>

                <td>
                    <span class="main-text">${pedido.numero_po ?? 'Sin PO'}</span>
                    <br>
                    <span class="sub-text">${cliente.empresa ?? cliente.nombre ?? ''}</span>
                </td>

                <td>
                    <span class="main-text">${formatearFecha(compra.fecha_compra)}</span>
                    <br>
                    <span class="sub-text">Entrega: ${formatearFecha(compra.fecha_entrega)}</span>
                </td>

                <td>${badgeEstadoCompra(compra.estado)}</td>

                <td class="text-end fw-bold text-success">
                    ${formatearDinero(compra.total)}
                </td>

                <td class="text-center">
                    <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="verDetalleCompra(${compra.id})"
                            title="Ver detalle">
                        <i class="bi bi-eye"></i>
                    </button>

                    <button type="button"
                            class="btn btn-sm btn-outline-success"
                            onclick="editarCompra(${compra.id})"
                            title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <a href="/compras/pdf/${compra.id}"
                       target="_blank"
                       class="btn btn-sm btn-outline-danger"
                       title="PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger"
                            onclick="eliminarCompra(${compra.id})"
                            title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function prepararNuevaCompra() {
    document.getElementById('modalCompraTitulo').innerText = 'Nueva Compra';
    document.getElementById('compra_id').value = '';
    document.getElementById('numero_compra').value = 'Se generará automáticamente';
    document.getElementById('proveedor_id').value = '';
    document.getElementById('pedido_id').value = '';
    document.getElementById('fecha_compra').value = new Date().toISOString().slice(0, 10);
    document.getElementById('fecha_entrega').value = '';
    document.getElementById('estado_compra').value = 'pendiente';
    document.getElementById('observaciones').value = '';

    detallesTemporales = [];
    limpiarFormularioDetalle();
    renderizarDetallesTemporales();
    llenarFloresPorPedido();
}

function editarCompra(id) {
    const compra = compras.find(item => Number(item.id) === Number(id));

    if (!compra) {
        mostrarError('Compra no encontrada.');
        return;
    }

    document.getElementById('modalCompraTitulo').innerText = 'Editar Compra';
    document.getElementById('compra_id').value = compra.id;
    document.getElementById('numero_compra').value = compra.numero_compra ?? 'COMP-' + compra.id;
    document.getElementById('proveedor_id').value = compra.proveedor_id ?? '';
    document.getElementById('pedido_id').value = compra.pedido_id ?? '';
    document.getElementById('fecha_compra').value = formatearFechaInput(compra.fecha_compra);
    document.getElementById('fecha_entrega').value = formatearFechaInput(compra.fecha_entrega);
    document.getElementById('estado_compra').value = normalizarEstadoCompraVista(compra.estado);
    document.getElementById('observaciones').value = compra.observaciones ?? '';

    llenarFloresPorPedido();

    detallesTemporales = (compra.detalles ?? []).map(detalle => {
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

    const modal = new bootstrap.Modal(document.getElementById('modalCompra'));
    modal.show();
}

function agregarDetalleCompra() {
    const pedido = obtenerPedidoSeleccionado();

    if (!pedido) {
        mostrarError('Primero selecciona un PO.');
        return;
    }

    const florSelect = document.getElementById('detalle_flor_id');
    const florId = florSelect.value;
    const cantidad = Number(document.getElementById('detalle_cantidad').value || 0);
    const precio = Number(document.getElementById('detalle_precio').value || 0);

    if (!florId) {
        mostrarError('Selecciona una flor pendiente del PO.');
        return;
    }

    if (cantidad <= 0) {
        mostrarError('Ingresa una cantidad válida.');
        return;
    }

    const floresPermitidas = obtenerFloresDelPedidoSeleccionado();
    const flor = floresPermitidas.find(item => Number(item.id) === Number(florId));

    if (!flor) {
        mostrarError('Esta flor no pertenece al PO seleccionado o ya fue comprada completamente.');
        return;
    }

    const cantidadYaAgregada = detallesTemporales
        .filter(item => Number(item.flor_id) === Number(florId))
        .reduce((suma, item) => suma + Number(item.cantidad ?? 0), 0);

    if ((cantidadYaAgregada + cantidad) > Number(flor.cantidad_pendiente)) {
        mostrarError(`La cantidad no puede superar lo pendiente del PO: ${flor.cantidad_pendiente}. Ya agregaste ${cantidadYaAgregada}.`);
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

function quitarDetalleCompra(index) {
    detallesTemporales.splice(index, 1);
    renderizarDetallesTemporales();
}

function limpiarFormularioDetalle() {
    const flor = document.getElementById('detalle_flor_id');
    const cantidad = document.getElementById('detalle_cantidad');
    const precio = document.getElementById('detalle_precio');

    if (flor) {
        flor.value = '';
    }

    if (cantidad) {
        cantidad.value = '';
        cantidad.removeAttribute('max');
        cantidad.placeholder = '0';
    }

    if (precio) {
        precio.value = '';
    }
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
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="quitarDetalleCompra(${index})">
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

    document.getElementById('total_compra').value = formatearDinero(total);
}

async function guardarCompra(event) {
    event.preventDefault();

    if (!document.getElementById('pedido_id').value) {
        mostrarError('Debes seleccionar un PO.');
        return;
    }

    if (detallesTemporales.length === 0) {
        mostrarError('Debes agregar al menos una flor pendiente del PO.');
        return;
    }

    const id = document.getElementById('compra_id').value;

    const payload = {
        proveedor_id: document.getElementById('proveedor_id').value,
        pedido_id: document.getElementById('pedido_id').value,
        fecha_compra: document.getElementById('fecha_compra').value,
        fecha_entrega: document.getElementById('fecha_entrega').value,
        estado: document.getElementById('estado_compra').value,
        observaciones: document.getElementById('observaciones').value,
        detalles: detallesTemporales.map(detalle => ({
            flor_id: detalle.flor_id,
            cantidad: detalle.cantidad,
            precio_unitario: detalle.precio_unitario
        }))
    };

    const url = id ? `${API_URL}/compras/${id}` : `${API_URL}/compras`;
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: headersJsonNormal(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.error || data.message || 'No se pudo guardar la compra.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalCompra')).hide();

        mostrarToast(id ? 'Compra actualizada correctamente.' : 'Compra creada correctamente.', 'success');

        await cargarPedidos();
        await cargarCompras();

    } catch (error) {
        console.error('Error al guardar compra:', error);
        mostrarError('Error al guardar compra.');
    }
}

function eliminarCompra(id) {
    const compra = compras.find(item => Number(item.id) === Number(id));

    if (!compra) {
        mostrarError('Compra no encontrada.');
        return;
    }

    compraIdAEliminar = id;

    const numeroCompra = compra.numero_compra ?? 'COMP-' + compra.id;

    document.getElementById('textoCompraEliminar').innerText = numeroCompra;

    const modal = new bootstrap.Modal(document.getElementById('modalEliminarCompra'));
    modal.show();
}

async function confirmarEliminarCompra() {
    if (!compraIdAEliminar) {
        mostrarError('No se seleccionó ninguna compra para eliminar.');
        return;
    }

    const boton = document.getElementById('btnConfirmarEliminarCompra');
    const textoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = `
        <span class="spinner-border spinner-border-sm me-1"></span>
        Eliminando...
    `;

    try {
        const response = await fetch(`${API_URL}/compras/${compraIdAEliminar}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.error || data.message || 'No se pudo eliminar la compra.');
            return;
        }

        const modalElement = document.getElementById('modalEliminarCompra');
        const modal = bootstrap.Modal.getInstance(modalElement);

        if (modal) {
            modal.hide();
        }

        compraIdAEliminar = null;

        mostrarToast('Compra eliminada correctamente.', 'success');

        await cargarPedidos();
        await cargarCompras();

    } catch (error) {
        console.error('Error al eliminar compra:', error);
        mostrarError('Error de conexión al eliminar compra.');
    } finally {
        boton.disabled = false;
        boton.innerHTML = textoOriginal;
    }
}

function verDetalleCompra(id) {
    const compra = compras.find(item => Number(item.id) === Number(id));

    if (!compra) {
        mostrarError('Compra no encontrada.');
        return;
    }

    const proveedor = compra.proveedor ?? {};

    document.getElementById('detalleSubtitulo').innerText =
        `Compra ${compra.numero_compra ?? 'COMP-' + compra.id}`;

    document.getElementById('detalleCompraNumero').innerText =
        compra.numero_compra ?? 'COMP-' + compra.id;

    document.getElementById('detalleProveedor').innerText =
        proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Sin proveedor';

    document.getElementById('detalleEstado').innerHTML =
        badgeEstadoCompra(compra.estado);

    document.getElementById('detalleTotal').innerText =
        formatearDinero(compra.total);

    document.getElementById('btnPdfCompra').href =
        `/compras/pdf/${compra.id}`;

    renderizarDetalleFlores(compra.detalles ?? []);

    const modal = new bootstrap.Modal(document.getElementById('modalDetalleCompra'));
    modal.show();
}

function renderizarDetalleFlores(detalles) {
    const contenedor = document.getElementById('detalleFlores');

    contenedor.innerHTML = '';

    if (!detalles || detalles.length === 0) {
        contenedor.innerHTML = `
            <div class="empty-state border rounded-4">
                Esta compra no tiene flores registradas.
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

function actualizarResumen() {
    document.getElementById('totalCompras').innerText = compras.length;

    document.getElementById('totalRecibidas').innerText =
        compras.filter(compra => normalizarEstadoCompraVista(compra.estado) === 'recibida').length;

    document.getElementById('totalPendientes').innerText =
        compras.filter(compra => normalizarEstadoCompraVista(compra.estado) === 'pendiente').length;

    const total = compras.reduce((suma, compra) => {
        return suma + Number(compra.total ?? 0);
    }, 0);

    document.getElementById('totalValor').innerText = formatearDinero(total);
}

function badgeEstadoCompra(estado) {
    const normalizado = normalizarEstadoCompraVista(estado);

    let clase = 'bg-secondary';
    let etiqueta = 'Pendiente';

    if (normalizado === 'pendiente') {
        clase = 'bg-warning text-dark';
        etiqueta = 'Pendiente';
    }

    if (normalizado === 'confirmada') {
        clase = 'bg-primary';
        etiqueta = 'Confirmada';
    }

    if (normalizado === 'recibida') {
        clase = 'bg-success';
        etiqueta = 'Recibida';
    }

    if (normalizado === 'cancelada') {
        clase = 'bg-danger';
        etiqueta = 'Cancelada';
    }

    return `<span class="badge badge-status ${clase}">${etiqueta}</span>`;
}

function normalizarEstadoCompraVista(estado) {
    estado = String(estado ?? 'pendiente').toLowerCase().trim();

    if (estado === 'confirmada' || estado === 'confirmado') {
        return 'confirmada';
    }

    if (estado === 'recibida' || estado === 'recibido') {
        return 'recibida';
    }

    if (estado === 'cancelada' || estado === 'cancelado') {
        return 'cancelada';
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
    document.getElementById('buscarCompra').value = '';
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroDesde').value = '';
    document.getElementById('filtroHasta').value = '';

    cargarCompras();
}
</script>
@endsection
