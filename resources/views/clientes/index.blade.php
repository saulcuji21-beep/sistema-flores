@extends('layouts.app')

@section('title', 'Clientes')
@section('subtitle', 'Gestión de clientes del sistema')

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
        <h2 class="page-title mb-1">Clientes</h2>
        <p class="page-subtitle mb-0">
            Registra, consulta y administra los clientes de la empresa.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button"
                class="btn btn-success btn-crear-cliente"
                data-bs-toggle="modal"
                data-bs-target="#modalCliente"
                onclick="prepararNuevoCliente()">
            <i class="bi bi-plus-circle me-1"></i>
            Nuevo Cliente
        </button>
    </div>
</div>

<!-- Resumen -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Clientes</p>
                    <h3 class="fw-bold mb-0" id="totalClientes">0</h3>
                </div>
                <div class="summary-icon bg-success text-white">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Activos</p>
                    <h3 class="fw-bold mb-0" id="totalActivos">0</h3>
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
                    <p class="text-muted mb-1">Inactivos</p>
                    <h3 class="fw-bold mb-0" id="totalInactivos">0</h3>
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
                    <p class="text-muted mb-1">Ciudades</p>
                    <h3 class="fw-bold mb-0" id="totalCiudades">0</h3>
                </div>
                <div class="summary-icon bg-warning text-dark">
                    <i class="bi bi-geo-alt"></i>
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
                    Lista de Clientes
                </h5>
                <small class="text-muted">
                    Consulta, crea, edita o elimina clientes según tus permisos.
                </small>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <input type="text"
                       id="buscarCliente"
                       class="form-control form-control-sm"
                       placeholder="Buscar cliente, empresa, email..."
                       onkeyup="renderizarClientes()">

                <select id="filtroEstado" class="form-select form-select-sm" onchange="renderizarClientes()">
                    <option value="">Todos</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody id="tablaClientes">
                    <tr>
                        <td colspan="5" class="text-center">Cargando clientes...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Cliente -->
<div class="modal fade" id="modalCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarCliente(event)">
            <div class="modal-header">
                <h5 class="modal-title" id="modalClienteTitulo">Nuevo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="cliente_id">

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" id="nombre" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Empresa</label>
                        <input type="text" id="empresa" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" id="telefono" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">País</label>
                        <input type="text" id="pais" class="form-control" value="Ecuador">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Ciudad</label>
                        <input type="text" id="ciudad" class="form-control">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea id="direccion" class="form-control" rows="2"></textarea>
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
                    Guardar Cliente
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ver Cliente -->
<div class="modal fade" id="modalVerCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="contenidoVerCliente">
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
let clientes = [];

document.addEventListener('DOMContentLoaded', function () {
    verificarToken();
    actualizarModulo();

    setTimeout(() => {
        aplicarPermisosClientes();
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

async function actualizarModulo() {
    await cargarClientes();
    renderizarClientes();
    actualizarResumen();
    aplicarPermisosClientes();
}

async function cargarClientes() {
    try {
        const response = await fetch(`${API_URL}/clientes`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            clientes = [];
            mostrarError(data.message || 'No se pudieron cargar los clientes.');
            return;
        }

        clientes = data.data;

    } catch (error) {
        clientes = [];
        mostrarError('Error de conexión al cargar clientes.');
    }
}

function renderizarClientes() {
    const tabla = document.getElementById('tablaClientes');
    const busqueda = document.getElementById('buscarCliente').value.toLowerCase();
    const estadoFiltro = document.getElementById('filtroEstado').value;

    const lista = clientes.filter(cliente => {
        const texto = `
            ${cliente.nombre ?? ''}
            ${cliente.empresa ?? ''}
            ${cliente.email ?? ''}
            ${cliente.telefono ?? ''}
            ${cliente.pais ?? ''}
            ${cliente.ciudad ?? ''}
            ${cliente.estado ?? ''}
        `.toLowerCase();

        const cumpleBusqueda = texto.includes(busqueda);
        const cumpleEstado = estadoFiltro ? cliente.estado === estadoFiltro : true;

        return cumpleBusqueda && cumpleEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">No hay clientes para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(cliente => {
        const estadoClass = cliente.estado === 'activo' ? 'bg-success' : 'bg-secondary';

        tabla.innerHTML += `
            <tr>
                <td>
                    <strong>${cliente.nombre ?? ''}</strong>
                    <br>
                    <small class="text-muted">${cliente.empresa ?? 'Sin empresa'}</small>
                </td>

                <td>
                    <div>${cliente.email ?? 'Sin email'}</div>
                    <small class="text-muted">${cliente.telefono ?? 'Sin teléfono'}</small>
                </td>

                <td>
                    <div>${cliente.ciudad ?? 'Sin ciudad'}</div>
                    <small class="text-muted">${cliente.pais ?? 'Sin país'}</small>
                </td>

                <td>
                    <span class="badge badge-status ${estadoClass}">
                        ${cliente.estado ?? 'activo'}
                    </span>
                </td>

                <td>
                    <div class="action-buttons">
                        <button type="button"
                                class="btn btn-sm btn-outline-info"
                                onclick="verCliente(${cliente.id})"
                                title="Ver detalle">
                            <i class="bi bi-eye"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary btn-editar-cliente"
                                onclick="editarCliente(${cliente.id})"
                                title="Editar cliente">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger btn-eliminar-cliente"
                                onclick="eliminarCliente(${cliente.id})"
                                title="Eliminar cliente">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    aplicarPermisosClientes();
}

function actualizarResumen() {
    document.getElementById('totalClientes').innerText = clientes.length;

    const activos = clientes.filter(cliente => cliente.estado === 'activo').length;
    const inactivos = clientes.filter(cliente => cliente.estado === 'inactivo').length;

    const ciudades = new Set(
        clientes
            .map(cliente => cliente.ciudad)
            .filter(ciudad => ciudad && ciudad.trim() !== '')
    );

    document.getElementById('totalActivos').innerText = activos;
    document.getElementById('totalInactivos').innerText = inactivos;
    document.getElementById('totalCiudades').innerText = ciudades.size;
}

function prepararNuevoCliente() {
    document.getElementById('modalClienteTitulo').innerText = 'Nuevo Cliente';
    document.getElementById('cliente_id').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('empresa').value = '';
    document.getElementById('email').value = '';
    document.getElementById('telefono').value = '';
    document.getElementById('pais').value = 'Ecuador';
    document.getElementById('ciudad').value = '';
    document.getElementById('direccion').value = '';
    document.getElementById('estado').value = 'activo';
}

function editarCliente(id) {
    if (!tienePermiso('editar_clientes')) {
        mostrarError('No tienes permiso para editar clientes.');
        return;
    }

    const cliente = clientes.find(item => Number(item.id) === Number(id));

    if (!cliente) {
        mostrarError('Cliente no encontrado.');
        return;
    }

    document.getElementById('modalClienteTitulo').innerText = 'Editar Cliente';
    document.getElementById('cliente_id').value = cliente.id;
    document.getElementById('nombre').value = cliente.nombre ?? '';
    document.getElementById('empresa').value = cliente.empresa ?? '';
    document.getElementById('email').value = cliente.email ?? '';
    document.getElementById('telefono').value = cliente.telefono ?? '';
    document.getElementById('pais').value = cliente.pais ?? 'Ecuador';
    document.getElementById('ciudad').value = cliente.ciudad ?? '';
    document.getElementById('direccion').value = cliente.direccion ?? '';
    document.getElementById('estado').value = cliente.estado ?? 'activo';

    const modal = new bootstrap.Modal(document.getElementById('modalCliente'));
    modal.show();
}

function verCliente(id) {
    const cliente = clientes.find(item => Number(item.id) === Number(id));

    if (!cliente) {
        mostrarError('Cliente no encontrado.');
        return;
    }

    const estadoClass = cliente.estado === 'activo' ? 'bg-success' : 'bg-secondary';

    document.getElementById('contenidoVerCliente').innerHTML = `
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Nombre</small>
                        <h5 class="fw-bold">${cliente.nombre ?? ''}</h5>

                        <small class="text-muted">Empresa</small>
                        <p>${cliente.empresa ?? 'Sin empresa'}</p>

                        <small class="text-muted">Estado</small>
                        <br>
                        <span class="badge badge-status ${estadoClass}">
                            ${cliente.estado ?? 'activo'}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Email</small>
                        <p>${cliente.email ?? 'Sin email'}</p>

                        <small class="text-muted">Teléfono</small>
                        <p>${cliente.telefono ?? 'Sin teléfono'}</p>

                        <small class="text-muted">Ubicación</small>
                        <p>${cliente.ciudad ?? 'Sin ciudad'} - ${cliente.pais ?? 'Sin país'}</p>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Dirección</small>
                        <p class="mb-0">${cliente.direccion ?? 'Sin dirección'}</p>
                    </div>
                </div>
            </div>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('modalVerCliente'));
    modal.show();
}

async function guardarCliente(event) {
    event.preventDefault();

    const id = document.getElementById('cliente_id').value;

    if (!id && !tienePermiso('crear_clientes')) {
        mostrarError('No tienes permiso para crear clientes.');
        return;
    }

    if (id && !tienePermiso('editar_clientes')) {
        mostrarError('No tienes permiso para editar clientes.');
        return;
    }

    const payload = {
        nombre: document.getElementById('nombre').value,
        empresa: document.getElementById('empresa').value,
        email: document.getElementById('email').value,
        telefono: document.getElementById('telefono').value,
        direccion: document.getElementById('direccion').value,
        pais: document.getElementById('pais').value,
        ciudad: document.getElementById('ciudad').value,
        estado: document.getElementById('estado').value
    };

    const url = id ? `${API_URL}/clientes/${id}` : `${API_URL}/clientes`;
    const metodo = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: metodo,
            headers: headersJson(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.message || 'No se pudo guardar el cliente.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalCliente')).hide();

        mostrarToast(id ? 'Cliente actualizado correctamente.' : 'Cliente creado correctamente.', 'success');

        await cargarClientes();
        renderizarClientes();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al guardar cliente.');
    }
}

async function eliminarCliente(id) {
    if (!tienePermiso('eliminar_clientes')) {
        mostrarError('No tienes permiso para eliminar clientes.');
        return;
    }

    const confirmado = await confirmarAccion({
        titulo: '¿Eliminar cliente?',
        texto: 'Esta acción no se puede deshacer. Si el cliente tiene pedidos relacionados, no se podrá eliminar.',
        textoConfirmar: 'Sí, eliminar',
        colorConfirmar: '#dc2626'
    });

    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/clientes/${id}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.message || 'No se pudo eliminar el cliente.');
            return;
        }

        mostrarToast('Cliente eliminado correctamente.', 'success');

        await cargarClientes();
        renderizarClientes();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al eliminar cliente.');
    }
}

function aplicarPermisosClientes() {
    bloquearPaginaSiNoTienePermiso('ver_clientes');

    ocultarSiNoTienePermiso('.btn-crear-cliente', 'crear_clientes');
    ocultarSiNoTienePermiso('.btn-editar-cliente', 'editar_clientes');
    ocultarSiNoTienePermiso('.btn-eliminar-cliente', 'eliminar_clientes');
}
</script>
@endsection
