@extends('layouts.app')

@section('title', 'Reclamos a Proveedores')
@section('subtitle', 'Notifica flor en mal estado con evidencia fotográfica y valor de crédito')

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
        background: #fee2e2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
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

    .evidencia-thumb {
        width: 76px;
        height: 76px;
        border-radius: 14px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .evidencia-thumb-grande {
        max-width: 100%;
        max-height: 360px;
        border-radius: 18px;
        object-fit: contain;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
        padding: 6px;
    }

    .evidencia-error {
        width: 76px;
        height: 76px;
        border-radius: 14px;
        border: 1px dashed #f87171;
        background: #fef2f2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        text-align: center;
        padding: 5px;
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
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Reclamos a Proveedores</h2>
        <p class="page-subtitle mb-0">
            Notifica flor en mal estado con evidencia fotográfica y valor de crédito.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button"
                class="btn btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#modalReclamo"
                onclick="prepararNuevoReclamo()">
            <i class="bi bi-plus-circle me-1"></i>
            Nuevo Reclamo
        </button>
    </div>
</div>

<div class="filter-box">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-lg-5">
            <label class="form-label fw-bold">Buscar</label>
            <input type="text"
                   id="buscarReclamo"
                   class="form-control"
                   placeholder="Buscar proveedor, compra, PO, flor..."
                   onkeyup="renderizarReclamos()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Estado</label>
            <select id="filtroEstado" class="form-select" onchange="renderizarReclamos()">
                <option value="">Todos</option>
                <option value="pendiente">Pendiente</option>
                <option value="revisado">Revisado</option>
                <option value="aprobado">Aprobado</option>
                <option value="rechazado">Rechazado</option>
            </select>
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Desde</label>
            <input type="date" id="filtroDesde" class="form-control" onchange="cargarReclamos()">
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Hasta</label>
            <input type="date" id="filtroHasta" class="form-control" onchange="cargarReclamos()">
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
                <i class="bi bi-card-checklist"></i>
            </div>

            <div>
                <h5>Lista de Reclamos</h5>
                <p>El valor crédito será descontado del total mensual del proveedor.</p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Proveedor</th>
                    <th>Compra / PO</th>
                    <th>Flor</th>
                    <th>Cant. afectada</th>
                    <th>Crédito</th>
                    <th>Estado</th>
                    <th>Evidencia</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaReclamos">
                <tr>
                    <td colspan="9" class="text-center">Cargando reclamos...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalReclamo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarReclamo(event)" enctype="multipart/form-data">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalReclamoTitulo">Nuevo Reclamo</h5>
                    <small class="text-muted">Registra la flor afectada y el crédito a descontar al proveedor.</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="reclamo_id">

                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Proveedor</label>
                        <select id="proveedor_id" class="form-select" required onchange="filtrarComprasPorProveedor()">
                            <option value="">Seleccione proveedor...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Compra / PO</label>
                        <select id="compra_id" class="form-select" required onchange="cargarFloresCompraSeleccionada()">
                            <option value="">Seleccione compra...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label fw-bold">Flor afectada</label>
                        <select id="flor_id" class="form-select" required>
                            <option value="">Seleccione flor...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label fw-bold">Fecha reclamo</label>
                        <input type="date" id="fecha_reclamo" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label fw-bold">Cantidad afectada</label>
                        <input type="number" id="cantidad_afectada" class="form-control" min="1" step="1" required>
                    </div>

                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label fw-bold">Valor crédito</label>
                        <input type="number" id="valor_credito" class="form-control" min="0" step="0.01" placeholder="0.00">
                    </div>

                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="estado_reclamo" class="form-select">
                            <option value="pendiente">Pendiente</option>
                            <option value="revisado">Revisado</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="rechazado">Rechazado</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Descripción del problema</label>
                        <textarea id="descripcion" class="form-control" rows="3" placeholder="Ejemplo: tallos delgados, flor quemada, flor marchita..."></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Evidencia fotográfica</label>
                        <input type="file" id="evidencia" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <small class="text-muted">Si editas y no eliges archivo, se mantiene la evidencia actual.</small>

                        <div id="previewEvidenciaActual" class="mt-3"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-danger w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i>
                    Guardar Reclamo
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDetalleReclamo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-eye text-primary me-1"></i>
                        Detalle del Reclamo
                    </h5>
                    <small class="text-muted" id="detalleSubtitulo">Información del reclamo</small>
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

<div class="modal fade" id="modalEliminarReclamo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="delete-modal-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h4 class="delete-modal-title">¿Eliminar este reclamo?</h4>

                <p class="delete-modal-text">
                    Estás por eliminar el reclamo
                    <strong id="textoReclamoEliminar">---</strong>.
                </p>

                <div class="delete-warning-box">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Esta acción eliminará también la evidencia asociada y no se podrá deshacer.
                </div>
            </div>

            <div class="modal-footer border-0 d-flex flex-column flex-sm-row px-4 pb-4">
                <button type="button" class="btn btn-light border w-100" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button" class="btn btn-danger w-100" id="btnConfirmarEliminarReclamo" onclick="confirmarEliminarReclamo()">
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
let reclamos = [];
let proveedores = [];
let compras = [];
let floresCompra = [];
let reclamoIdAEliminar = null;

document.addEventListener('DOMContentLoaded', function () {
    actualizarModulo();
});

function headersJson() {
    return {
        'Accept': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

function extraerLista(data, claves = []) {
    for (const clave of claves) {
        if (Array.isArray(data?.[clave])) {
            return data[clave];
        }
    }

    if (Array.isArray(data?.data)) {
        return data.data;
    }

    if (Array.isArray(data)) {
        return data;
    }

    return [];
}

async function actualizarModulo() {
    await cargarProveedores();
    await cargarCompras();
    await cargarReclamos();
}

async function cargarProveedores() {
    try {
        const response = await fetch(`${API_URL}/proveedores`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        proveedores = response.ok && data.success !== false
            ? extraerLista(data, ['proveedores', 'data'])
            : [];

        llenarProveedores();

    } catch (error) {
        console.error('Error proveedores:', error);
        proveedores = [];
        llenarProveedores();
    }
}

async function cargarCompras() {
    try {
        const response = await fetch(`${API_URL}/compras`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        compras = response.ok && data.success !== false
            ? extraerLista(data, ['compras', 'data'])
            : [];

        llenarCompras();

    } catch (error) {
        console.error('Error compras:', error);
        compras = [];
        llenarCompras();
    }
}

async function cargarReclamos() {
    const tabla = document.getElementById('tablaReclamos');

    tabla.innerHTML = `
        <tr>
            <td colspan="9" class="text-center">Cargando reclamos...</td>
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

        const response = await fetch(`${API_URL}/reclamos-proveedores?${params.toString()}`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            reclamos = [];
            renderizarReclamos();
            mostrarError(data.error || data.message || 'Error al cargar reclamos.');
            return;
        }

        reclamos = extraerLista(data, ['reclamos', 'data']);
        renderizarReclamos();

    } catch (error) {
        console.error('Error reclamos:', error);
        reclamos = [];
        renderizarReclamos();
        mostrarError('Error de conexión al cargar reclamos.');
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
                ${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Proveedor #' + proveedor.id}
            </option>
        `;
    });
}

function llenarCompras(lista = compras) {
    const select = document.getElementById('compra_id');

    if (!select) {
        return;
    }

    select.innerHTML = '<option value="">Seleccione compra...</option>';

    lista.forEach(compra => {
        const proveedor = compra.proveedor ?? {};
        const pedido = compra.pedido ?? {};

        select.innerHTML += `
            <option value="${compra.id}">
                Compra #${compra.id}
                ${pedido.numero_po ? ' - ' + pedido.numero_po : ''}
                ${proveedor.empresa ? ' - ' + proveedor.empresa : ''}
            </option>
        `;
    });
}

function filtrarComprasPorProveedor() {
    const proveedorId = document.getElementById('proveedor_id').value;

    if (!proveedorId) {
        llenarCompras(compras);
        limpiarFloresCompra();
        return;
    }

    const filtradas = compras.filter(compra => {
        const idProveedor = compra.proveedor_id
            ?? compra.id_proveedor
            ?? compra.proveedor?.id
            ?? '';

        return Number(idProveedor) === Number(proveedorId);
    });

    llenarCompras(filtradas);
    limpiarFloresCompra();
}

function limpiarFloresCompra() {
    const select = document.getElementById('flor_id');

    select.innerHTML = '<option value="">Seleccione flor...</option>';
    floresCompra = [];
}

function cargarFloresCompraSeleccionada() {
    const compraId = document.getElementById('compra_id').value;
    const select = document.getElementById('flor_id');

    select.innerHTML = '<option value="">Seleccione flor...</option>';
    floresCompra = [];

    if (!compraId) {
        return;
    }

    const compra = compras.find(item => Number(item.id) === Number(compraId));

    if (!compra || !Array.isArray(compra.detalles)) {
        return;
    }

    compra.detalles.forEach(detalle => {
        const flor = detalle.flor ?? {};
        const florId = detalle.flor_id
            ?? detalle.producto_id
            ?? detalle.id_flor
            ?? detalle.id_producto
            ?? flor.id;

        if (!florId) {
            return;
        }

        const item = {
            id: florId,
            nombre: flor.nombre ?? 'Flor',
            variedad: flor.variedad ?? '',
            color: flor.color ?? '',
            cantidad: detalle.cantidad ?? 0
        };

        floresCompra.push(item);

        select.innerHTML += `
            <option value="${item.id}">
                ${item.nombre}
                ${item.variedad ? '- ' + item.variedad : ''}
                ${item.color ? '- ' + item.color : ''}
                | Comprado: ${item.cantidad}
            </option>
        `;
    });
}

function obtenerEvidenciaPrincipal(reclamo) {
    if (Array.isArray(reclamo.evidencias) && reclamo.evidencias.length > 0) {
        const evidenciaValida = reclamo.evidencias.find(item => item.url || item.ruta);

        if (evidenciaValida) {
            return evidenciaValida;
        }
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

function esImagenUrl(url) {
    if (!url) {
        return false;
    }

    return /\.(jpg|jpeg|png|webp|gif|bmp)(\?.*)?$/i.test(url);
}

function renderEvidencia(evidencia, grande = false) {
    if (!evidencia) {
        return '<span class="text-muted">Sin evidencia</span>';
    }

    const url = evidencia.url || evidencia.ruta;

    if (!url) {
        return '<span class="text-muted">Sin evidencia</span>';
    }

    if (esImagenUrl(url)) {
        const clase = grande ? 'evidencia-thumb-grande' : 'evidencia-thumb';

        return `
            <a href="${url}" target="_blank" title="Abrir evidencia">
                <img src="${url}"
                     class="${clase}"
                     alt="Evidencia"
                     onerror="this.outerHTML='<div class=&quot;evidencia-error&quot;>No carga imagen</div>'">
            </a>
        `;
    }

    return `
        <a href="${url}" target="_blank" class="btn btn-sm btn-outline-danger">
            Abrir
        </a>
    `;
}

function renderizarReclamos() {
    const tabla = document.getElementById('tablaReclamos');
    const busqueda = document.getElementById('buscarReclamo')?.value.toLowerCase() || '';
    const estadoFiltro = document.getElementById('filtroEstado')?.value || '';

    const lista = reclamos.filter(reclamo => {
        const proveedor = reclamo.proveedor ?? {};
        const compra = reclamo.compra ?? {};
        const pedido = compra.pedido ?? {};
        const flor = reclamo.flor ?? {};

        const texto = `
            ${reclamo.id ?? ''}
            ${proveedor.empresa ?? ''}
            ${proveedor.finca ?? ''}
            ${proveedor.nombre ?? ''}
            ${compra.id ?? ''}
            ${pedido.numero_po ?? ''}
            ${flor.nombre ?? ''}
            ${flor.variedad ?? ''}
            ${flor.color ?? ''}
            ${reclamo.estado ?? ''}
        `.toLowerCase();

        const coincideBusqueda = texto.includes(busqueda);
        const coincideEstado = estadoFiltro ? normalizarEstado(reclamo.estado) === estadoFiltro : true;

        return coincideBusqueda && coincideEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="empty-state">No hay reclamos para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(reclamo => {
        const proveedor = reclamo.proveedor ?? {};
        const compra = reclamo.compra ?? {};
        const pedido = compra.pedido ?? {};
        const flor = reclamo.flor ?? {};
        const evidencia = obtenerEvidenciaPrincipal(reclamo);

        tabla.innerHTML += `
            <tr>
                <td>${formatearFecha(reclamo.fecha_reclamo)}</td>

                <td>
                    <span class="main-text">${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Sin proveedor'}</span>
                    <br>
                    <span class="sub-text">${proveedor.contacto ?? proveedor.nombre ?? ''}</span>
                </td>

                <td>
                    <span class="main-text">Compra #${compra.id ?? reclamo.compra_id ?? '-'}</span>
                    <br>
                    <span class="sub-text">${pedido.numero_po ?? 'Sin PO'}</span>
                </td>

                <td>
                    <span class="main-text">${flor.nombre ?? 'Flor'}</span>
                    <br>
                    <span class="sub-text">${flor.variedad ?? '-'} · ${flor.color ?? '-'}</span>
                </td>

                <td>${Number(reclamo.cantidad_afectada ?? 0)}</td>

                <td class="fw-bold text-danger">${formatearDinero(reclamo.valor_credito)}</td>

                <td>${badgeEstado(reclamo.estado)}</td>

                <td>${renderEvidencia(evidencia)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="verDetalleReclamo(${reclamo.id})" title="Ver detalle">
                        <i class="bi bi-eye"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-success" onclick="editarReclamo(${reclamo.id})" title="Editar reclamo">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarReclamo(${reclamo.id})" title="Eliminar reclamo">
                        <i class="bi bi-trash"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-success" onclick="marcarRevisado(${reclamo.id})" title="Marcar revisado">
                        <i class="bi bi-check-circle"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function prepararNuevoReclamo() {
    document.getElementById('modalReclamoTitulo').innerText = 'Nuevo Reclamo';
    document.getElementById('reclamo_id').value = '';
    document.getElementById('proveedor_id').value = '';
    document.getElementById('fecha_reclamo').value = new Date().toISOString().slice(0, 10);
    document.getElementById('cantidad_afectada').value = '';
    document.getElementById('valor_credito').value = '';
    document.getElementById('descripcion').value = '';
    document.getElementById('estado_reclamo').value = 'pendiente';
    document.getElementById('evidencia').value = '';
    document.getElementById('previewEvidenciaActual').innerHTML = '';

    llenarCompras(compras);
    limpiarFloresCompra();
}

function editarReclamo(id) {
    const reclamo = reclamos.find(item => Number(item.id) === Number(id));

    if (!reclamo) {
        mostrarError('Reclamo no encontrado.');
        return;
    }

    document.getElementById('modalReclamoTitulo').innerText = 'Editar Reclamo';
    document.getElementById('reclamo_id').value = reclamo.id;

    document.getElementById('proveedor_id').value = reclamo.proveedor_id ?? '';
    filtrarComprasPorProveedor();

    document.getElementById('compra_id').value = reclamo.compra_id ?? '';
    cargarFloresCompraSeleccionada();

    document.getElementById('flor_id').value = reclamo.flor_id ?? '';
    document.getElementById('fecha_reclamo').value = formatearFechaInput(reclamo.fecha_reclamo);
    document.getElementById('cantidad_afectada').value = reclamo.cantidad_afectada ?? '';
    document.getElementById('valor_credito').value = reclamo.valor_credito ?? '';
    document.getElementById('descripcion').value = reclamo.descripcion ?? '';
    document.getElementById('estado_reclamo').value = normalizarEstado(reclamo.estado);
    document.getElementById('evidencia').value = '';

    const evidencia = obtenerEvidenciaPrincipal(reclamo);

    document.getElementById('previewEvidenciaActual').innerHTML = evidencia
        ? `
            <div class="border rounded-4 p-3 bg-light">
                <small class="text-muted fw-bold d-block mb-2">Evidencia actual</small>
                ${renderEvidencia(evidencia)}
            </div>
        `
        : '';

    const modal = new bootstrap.Modal(document.getElementById('modalReclamo'));
    modal.show();
}

async function guardarReclamo(event) {
    event.preventDefault();

    const id = document.getElementById('reclamo_id').value;

    const formData = new FormData();

    formData.append('proveedor_id', document.getElementById('proveedor_id').value);
    formData.append('compra_id', document.getElementById('compra_id').value);
    formData.append('flor_id', document.getElementById('flor_id').value);
    formData.append('fecha_reclamo', document.getElementById('fecha_reclamo').value);
    formData.append('cantidad_afectada', document.getElementById('cantidad_afectada').value);
    formData.append('valor_credito', document.getElementById('valor_credito').value || 0);
    formData.append('descripcion', document.getElementById('descripcion').value || '');
    formData.append('estado', document.getElementById('estado_reclamo').value);

    const archivo = document.getElementById('evidencia').files[0];

    if (archivo) {
        formData.append('evidencia', archivo);
    }

    let url = `${API_URL}/reclamos-proveedores`;
    let method = 'POST';

    if (id) {
        url = `${API_URL}/reclamos-proveedores/${id}`;
        formData.append('_method', 'PUT');
    }

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${getToken()}`
            },
            body: formData
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo guardar el reclamo.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalReclamo')).hide();

        mostrarToast(id ? 'Reclamo actualizado correctamente.' : 'Reclamo creado correctamente.', 'success');

        await cargarReclamos();

    } catch (error) {
        console.error('Error guardar reclamo:', error);
        mostrarError('Error al guardar reclamo.');
    }
}

function verDetalleReclamo(id) {
    const reclamo = reclamos.find(item => Number(item.id) === Number(id));

    if (!reclamo) {
        mostrarError('Reclamo no encontrado.');
        return;
    }

    const proveedor = reclamo.proveedor ?? {};
    const compra = reclamo.compra ?? {};
    const pedido = compra.pedido ?? {};
    const flor = reclamo.flor ?? {};
    const evidencias = Array.isArray(reclamo.evidencias) ? reclamo.evidencias : [];
    const evidenciaPrincipal = obtenerEvidenciaPrincipal(reclamo);

    document.getElementById('detalleSubtitulo').innerText = `Reclamo #${reclamo.id}`;

    let evidenciasHtml = '';

    if (evidencias.length === 0 && !evidenciaPrincipal) {
        evidenciasHtml = '<div class="text-muted">Sin evidencia registrada.</div>';
    } else {
        const lista = evidencias.length > 0 ? evidencias : [evidenciaPrincipal];

        lista.forEach(evidencia => {
            evidenciasHtml += `<div class="mb-3">${renderEvidencia(evidencia, true)}</div>`;
        });
    }

    document.getElementById('detalleContenido').innerHTML = `
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Proveedor</small>
                    <div class="fw-bold">${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Sin proveedor'}</div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Compra / PO</small>
                    <div class="fw-bold">Compra #${compra.id ?? reclamo.compra_id ?? '-'} / ${pedido.numero_po ?? 'Sin PO'}</div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Flor</small>
                    <div class="fw-bold">${flor.nombre ?? 'Flor'} ${flor.variedad ? '- ' + flor.variedad : ''} ${flor.color ? '- ' + flor.color : ''}</div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Crédito</small>
                    <div class="fw-bold text-danger">${formatearDinero(reclamo.valor_credito)}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Descripción</small>
                    <div>${reclamo.descripcion ?? 'Sin descripción'}</div>
                </div>
            </div>

            <div class="col-12">
                <div class="border rounded-4 p-3 bg-light">
                    <small class="text-muted fw-bold">Evidencia</small>
                    <div class="mt-2">${evidenciasHtml}</div>
                </div>
            </div>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('modalDetalleReclamo'));
    modal.show();
}

function eliminarReclamo(id) {
    const reclamo = reclamos.find(item => Number(item.id) === Number(id));

    if (!reclamo) {
        mostrarError('Reclamo no encontrado.');
        return;
    }

    reclamoIdAEliminar = id;

    document.getElementById('textoReclamoEliminar').innerText = `#${id}`;

    const modal = new bootstrap.Modal(document.getElementById('modalEliminarReclamo'));
    modal.show();
}

async function confirmarEliminarReclamo() {
    if (!reclamoIdAEliminar) {
        mostrarError('No se seleccionó ningún reclamo.');
        return;
    }

    const boton = document.getElementById('btnConfirmarEliminarReclamo');
    const textoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Eliminando...';

    try {
        const response = await fetch(`${API_URL}/reclamos-proveedores/${reclamoIdAEliminar}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo eliminar el reclamo.');
            return;
        }

        const modal = bootstrap.Modal.getInstance(document.getElementById('modalEliminarReclamo'));

        if (modal) {
            modal.hide();
        }

        reclamoIdAEliminar = null;

        mostrarToast('Reclamo eliminado correctamente.', 'success');

        await cargarReclamos();

    } catch (error) {
        console.error('Error eliminar reclamo:', error);
        mostrarError('Error al eliminar reclamo.');
    } finally {
        boton.disabled = false;
        boton.innerHTML = textoOriginal;
    }
}

async function marcarRevisado(id) {
    try {
        const response = await fetch(`${API_URL}/reclamos-proveedores/${id}/revisado`, {
            method: 'PATCH',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${getToken()}`
            },
            body: JSON.stringify({
                estado: 'revisado'
            })
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo marcar como revisado.');
            return;
        }

        mostrarToast('Reclamo marcado como revisado.', 'success');

        await cargarReclamos();

    } catch (error) {
        console.error('Error revisado:', error);
        mostrarError('Error al marcar reclamo.');
    }
}

function badgeEstado(estado) {
    const normalizado = normalizarEstado(estado);

    if (normalizado === 'revisado') {
        return `<span class="badge badge-status bg-primary">Revisado</span>`;
    }

    if (normalizado === 'aprobado') {
        return `<span class="badge badge-status bg-success">Aprobado</span>`;
    }

    if (normalizado === 'rechazado') {
        return `<span class="badge badge-status bg-danger">Rechazado</span>`;
    }

    return `<span class="badge badge-status bg-warning text-dark">Pendiente</span>`;
}

function normalizarEstado(estado) {
    estado = String(estado ?? 'pendiente').toLowerCase().trim();

    if (estado === 'revisado' || estado === 'revisada') {
        return 'revisado';
    }

    if (estado === 'aprobado' || estado === 'aprobada') {
        return 'aprobado';
    }

    if (estado === 'rechazado' || estado === 'rechazada') {
        return 'rechazado';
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
    document.getElementById('buscarReclamo').value = '';
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroDesde').value = '';
    document.getElementById('filtroHasta').value = '';

    cargarReclamos();
}
</script>
@endsection
