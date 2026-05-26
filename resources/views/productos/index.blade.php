@extends('layouts.app')

@section('title', 'Flores / Productos')
@section('subtitle', 'Gestión del catálogo de flores')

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

    .table td,
    .table th {
        vertical-align: middle;
    }

    .badge-status {
        border-radius: 999px;
        padding: 7px 10px;
        font-size: 12px;
    }

    .empty-state {
        text-align: center;
        color: #6b7280;
        padding: 28px 12px;
    }

    .money-success {
        color: #198754;
        font-weight: 900;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center;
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

        .action-buttons .btn {
            width: 36px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Flores / Productos</h2>
        <p class="page-subtitle mb-0">
            Gestiona flores, variedades, colores, precios y disponibilidad.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button"
                class="btn btn-success btn-crear-producto"
                data-bs-toggle="modal"
                data-bs-target="#modalProducto"
                onclick="prepararNuevoProducto()">
            <i class="bi bi-plus-circle me-1"></i>
            Nueva Flor
        </button>
    </div>
</div>

<!-- Resumen -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Flores</p>
                    <h3 class="fw-bold mb-0" id="totalProductos">0</h3>
                </div>
                <div class="summary-icon bg-success text-white">
                    <i class="bi bi-flower1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Activas</p>
                    <h3 class="fw-bold mb-0" id="totalActivas">0</h3>
                </div>
                <div class="summary-icon bg-primary text-white">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Inactivas</p>
                    <h3 class="fw-bold mb-0" id="totalInactivas">0</h3>
                </div>
                <div class="summary-icon bg-secondary text-white">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Tipos</p>
                    <h3 class="fw-bold mb-0" id="totalTipos">0</h3>
                </div>
                <div class="summary-icon bg-warning text-dark">
                    <i class="bi bi-tags"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla -->
<div class="card module-card">
    <div class="card-header">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-1 text-success"></i>
                    Lista de Flores
                </h5>
                <small class="text-muted">
                    Consulta, crea, edita o elimina flores según tus permisos.
                </small>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <input type="text"
                       id="buscarProducto"
                       class="form-control form-control-sm"
                       placeholder="Buscar flor, variedad, color..."
                       onkeyup="renderizarProductos()">

                <select id="filtroEstado" class="form-select form-select-sm" onchange="renderizarProductos()">
                    <option value="">Todos</option>
                    <option value="activo">Activas</option>
                    <option value="inactivo">Inactivas</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Flor</th>
                        <th>Características</th>
                        <th>Precio Base</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody id="tablaProductos">
                    <tr>
                        <td colspan="5" class="text-center">Cargando flores...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarProducto(event)">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProductoTitulo">Nueva Flor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="producto_id">

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" id="nombre" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Variedad</label>
                        <input type="text" id="variedad" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Color</label>
                        <input type="text" id="color" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Tipo</label>
                        <input type="text" id="tipo" class="form-control" placeholder="Ej: Follaje, Cortada, Ramo">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Precio Base</label>
                        <input type="number"
                               id="precio_base"
                               class="form-control"
                               min="0"
                               step="0.01"
                               placeholder="0.00"
                               required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select id="estado" class="form-select">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-success w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i>
                    Guardar Flor
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ver Producto -->
<div class="modal fade" id="modalVerProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Flor / Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="contenidoVerProducto">
                Cargando...
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let productos = [];

document.addEventListener('DOMContentLoaded', function () {
    verificarToken();
    actualizarModulo();

    setTimeout(() => {
        aplicarPermisosProductos();
    }, 400);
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

function formatoDinero(valor) {
    return '$' + Number(valor ?? 0).toFixed(2);
}

async function actualizarModulo() {
    await cargarProductos();
    renderizarProductos();
    actualizarResumen();
    aplicarPermisosProductos();
}

async function cargarProductos() {
    try {
        const response = await fetch(`${API_URL}/productos`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            productos = [];
            mostrarError(data.message || 'No se pudieron cargar las flores.');
            return;
        }

        productos = data.data;

    } catch (error) {
        productos = [];
        mostrarError('Error de conexión al cargar flores.');
    }
}

function renderizarProductos() {
    const tabla = document.getElementById('tablaProductos');
    const busqueda = document.getElementById('buscarProducto').value.toLowerCase();
    const estadoFiltro = document.getElementById('filtroEstado').value;

    const lista = productos.filter(producto => {
        const texto = `
            ${producto.nombre ?? ''}
            ${producto.variedad ?? ''}
            ${producto.color ?? ''}
            ${producto.tipo ?? ''}
            ${producto.estado ?? ''}
            ${producto.precio_base ?? ''}
        `.toLowerCase();

        const cumpleBusqueda = texto.includes(busqueda);
        const cumpleEstado = estadoFiltro ? producto.estado === estadoFiltro : true;

        return cumpleBusqueda && cumpleEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">No hay flores para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(producto => {
        const estadoClass = producto.estado === 'activo' ? 'bg-success' : 'bg-secondary';

        tabla.innerHTML += `
            <tr>
                <td>
                    <strong>${producto.nombre ?? ''}</strong>
                    <br>
                    <small class="text-muted">${producto.variedad ?? 'Sin variedad'}</small>
                </td>

                <td>
                    <div><strong>Color:</strong> ${producto.color ?? 'No definido'}</div>
                    <small class="text-muted"><strong>Tipo:</strong> ${producto.tipo ?? 'No definido'}</small>
                </td>

                <td>
                    <span class="money-success">${formatoDinero(producto.precio_base)}</span>
                </td>

                <td>
                    <span class="badge badge-status ${estadoClass}">
                        ${producto.estado ?? 'activo'}
                    </span>
                </td>

                <td>
                    <div class="action-buttons">
                        <button type="button"
                                class="btn btn-sm btn-outline-info"
                                onclick="verProducto(${producto.id})"
                                title="Ver detalle">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary btn-editar-producto"
                                onclick="editarProducto(${producto.id})"
                                title="Editar flor">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger btn-eliminar-producto"
                                onclick="eliminarProducto(${producto.id})"
                                title="Eliminar flor">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    aplicarPermisosProductos();
}

function actualizarResumen() {
    document.getElementById('totalProductos').innerText = productos.length;

    const activas = productos.filter(producto => producto.estado === 'activo').length;
    const inactivas = productos.filter(producto => producto.estado === 'inactivo').length;

    const tipos = new Set(
        productos
            .map(producto => producto.tipo)
            .filter(tipo => tipo && tipo.trim() !== '')
    );

    document.getElementById('totalActivas').innerText = activas;
    document.getElementById('totalInactivas').innerText = inactivas;
    document.getElementById('totalTipos').innerText = tipos.size;
}

function prepararNuevoProducto() {
    document.getElementById('modalProductoTitulo').innerText = 'Nueva Flor';
    document.getElementById('producto_id').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('variedad').value = '';
    document.getElementById('color').value = '';
    document.getElementById('tipo').value = '';
    document.getElementById('precio_base').value = '';
    document.getElementById('estado').value = 'activo';
}

function editarProducto(id) {
    if (!tienePermiso('editar_productos')) {
        mostrarError('No tienes permiso para editar flores.');
        return;
    }

    const producto = productos.find(item => Number(item.id) === Number(id));

    if (!producto) {
        mostrarError('Flor no encontrada.');
        return;
    }

    document.getElementById('modalProductoTitulo').innerText = 'Editar Flor';
    document.getElementById('producto_id').value = producto.id;
    document.getElementById('nombre').value = producto.nombre ?? '';
    document.getElementById('variedad').value = producto.variedad ?? '';
    document.getElementById('color').value = producto.color ?? '';
    document.getElementById('tipo').value = producto.tipo ?? '';
    document.getElementById('precio_base').value = producto.precio_base ?? 0;
    document.getElementById('estado').value = producto.estado ?? 'activo';

    const modal = new bootstrap.Modal(document.getElementById('modalProducto'));
    modal.show();
}

function verProducto(id) {
    const producto = productos.find(item => Number(item.id) === Number(id));

    if (!producto) {
        mostrarError('Flor no encontrada.');
        return;
    }

    const estadoClass = producto.estado === 'activo' ? 'bg-success' : 'bg-secondary';

    document.getElementById('contenidoVerProducto').innerHTML = `
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Nombre</small>
                        <h5 class="fw-bold">${producto.nombre ?? ''}</h5>

                        <small class="text-muted">Variedad</small>
                        <p>${producto.variedad ?? 'Sin variedad'}</p>

                        <small class="text-muted">Estado</small>
                        <br>
                        <span class="badge badge-status ${estadoClass}">
                            ${producto.estado ?? 'activo'}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Color</small>
                        <p>${producto.color ?? 'No definido'}</p>

                        <small class="text-muted">Tipo</small>
                        <p>${producto.tipo ?? 'No definido'}</p>

                        <small class="text-muted">Precio Base</small>
                        <h5 class="money-success mb-0">
                            ${formatoDinero(producto.precio_base)}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('modalVerProducto'));
    modal.show();
}

async function guardarProducto(event) {
    event.preventDefault();

    const id = document.getElementById('producto_id').value;

    if (!id && !tienePermiso('crear_productos')) {
        mostrarError('No tienes permiso para crear flores.');
        return;
    }

    if (id && !tienePermiso('editar_productos')) {
        mostrarError('No tienes permiso para editar flores.');
        return;
    }

    const precioBase = document.getElementById('precio_base').value;

    if (precioBase === '' || precioBase === null) {
        mostrarAdvertencia('Debes ingresar el precio base.');
        return;
    }

    const payload = {
        nombre: document.getElementById('nombre').value,
        variedad: document.getElementById('variedad').value,
        color: document.getElementById('color').value,
        tipo: document.getElementById('tipo').value,
        precio_base: precioBase,
        estado: document.getElementById('estado').value
    };

    const url = id ? `${API_URL}/productos/${id}` : `${API_URL}/productos`;
    const metodo = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: metodo,
            headers: headersJson(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.message || 'No se pudo guardar la flor.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalProducto')).hide();

        mostrarToast(id ? 'Flor actualizada correctamente.' : 'Flor creada correctamente.', 'success');

        await cargarProductos();
        renderizarProductos();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al guardar flor.');
    }
}

async function eliminarProducto(id) {
    if (!tienePermiso('eliminar_productos')) {
        mostrarError('No tienes permiso para eliminar flores.');
        return;
    }

    const confirmado = await confirmarAccion({
        titulo: '¿Eliminar flor?',
        texto: 'Esta acción no se puede deshacer. Si la flor está relacionada con pedidos o compras, no se podrá eliminar.',
        textoConfirmar: 'Sí, eliminar',
        colorConfirmar: '#dc2626'
    });

    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/productos/${id}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.message || 'No se pudo eliminar la flor.');
            return;
        }

        mostrarToast('Flor eliminada correctamente.', 'success');

        await cargarProductos();
        renderizarProductos();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al eliminar flor.');
    }
}

function aplicarPermisosProductos() {
    bloquearPaginaSiNoTienePermiso('ver_productos');

    ocultarSiNoTienePermiso('.btn-crear-producto', 'crear_productos');
    ocultarSiNoTienePermiso('.btn-editar-producto', 'editar_productos');
    ocultarSiNoTienePermiso('.btn-eliminar-producto', 'eliminar_productos');
}
</script>
@endsection
