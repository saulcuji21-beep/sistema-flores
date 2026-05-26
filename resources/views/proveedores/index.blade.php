@extends('layouts.app')

@section('title', 'Proveedores')
@section('subtitle', 'Gestión de proveedores y usuarios de acceso')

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
        text-transform: capitalize;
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

    .section-box {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 18px;
        background: #f9fafb;
        margin-bottom: 18px;
    }

    .section-title-form {
        font-weight: 900;
        color: #064420;
        margin-bottom: 4px;
    }

    .section-subtitle-form {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 16px;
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
        <h2 class="page-title mb-1">Proveedores</h2>
        <p class="page-subtitle mb-0">
            Registra proveedores y crea automáticamente su usuario de acceso al sistema.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button"
                class="btn btn-success btn-crear-proveedor"
                data-bs-toggle="modal"
                data-bs-target="#modalProveedor"
                onclick="prepararNuevoProveedor()">
            <i class="bi bi-plus-circle me-1"></i>
            Nuevo Proveedor
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Proveedores</p>
                    <h3 class="fw-bold mb-0" id="totalProveedores">0</h3>
                </div>
                <div class="summary-icon bg-success text-white">
                    <i class="bi bi-truck"></i>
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
                    <i class="bi bi-check-circle"></i>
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
                    <p class="text-muted mb-1">Con Usuario</p>
                    <h3 class="fw-bold mb-0" id="totalConUsuario">0</h3>
                </div>
                <div class="summary-icon bg-dark text-white">
                    <i class="bi bi-person-lock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card module-card">
    <div class="card-header">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-1 text-success"></i>
                    Lista de Proveedores
                </h5>
                <small class="text-muted">
                    Consulta, crea, edita y elimina proveedores vinculados a usuarios.
                </small>
            </div>

            <div>
                <input type="text"
                       id="buscarProveedor"
                       class="form-control form-control-sm"
                       placeholder="Buscar proveedor, empresa, email..."
                       onkeyup="renderizarProveedores()">
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Proveedor</th>
                        <th>Contacto</th>
                        <th>Finca / Ciudad</th>
                        <th>Usuario de acceso</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody id="tablaProveedores">
                    <tr>
                        <td colspan="6" class="text-center">Cargando proveedores...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalProveedor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarProveedor(event)">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProveedorTitulo">Nuevo Proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="proveedor_id">

                <div class="section-box">
                    <h5 class="section-title-form">
                        <i class="bi bi-truck me-1"></i>
                        Datos del proveedor
                    </h5>
                    <p class="section-subtitle-form">
                        Información comercial de la empresa o finca proveedora.
                    </p>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nombre del representante</label>
                            <input type="text" id="nombre" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Empresa</label>
                            <input type="text" id="empresa" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Email comercial</label>
                            <input type="email" id="email" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" id="telefono" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Finca</label>
                            <input type="text" id="finca" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" id="ciudad" class="form-control">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Dirección</label>
                            <textarea id="direccion" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <label class="form-label">Estado</label>
                            <select id="estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="section-box">
                    <h5 class="section-title-form">
                        <i class="bi bi-person-lock me-1"></i>
                        Usuario de acceso al sistema
                    </h5>
                    <p class="section-subtitle-form">
                        Este usuario podrá iniciar sesión como proveedor y solo verá su información.
                    </p>

                    <div class="alert alert-info mb-3">
                        <strong>Importante:</strong>
                        al crear un proveedor nuevo, estos datos son obligatorios para crear su usuario.
                        En edición, la contraseña puede quedar vacía para no cambiarla.
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nombre del usuario</label>
                            <input type="text" id="usuario_nombre" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Email de acceso</label>
                            <input type="email" id="usuario_email" class="form-control" required>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Teléfono usuario</label>
                            <input type="text" id="usuario_telefono" class="form-control">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Contraseña temporal</label>
                            <input type="password" id="usuario_password" class="form-control" required>
                            <small class="text-muted" id="passwordHelp">
                                Ejemplo: 12345678
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-success w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i>
                    Guardar Proveedor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let proveedores = [];

document.addEventListener('DOMContentLoaded', function () {
    verificarToken();
    actualizarModulo();

    setTimeout(() => {
        aplicarPermisosProveedores();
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
    await cargarProveedores();
    renderizarProveedores();
    actualizarResumen();
    aplicarPermisosProveedores();
}

async function cargarProveedores() {
    try {
        const response = await fetch(`${API_URL}/proveedores`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            proveedores = [];
            mostrarError(data.message || 'No se pudieron cargar los proveedores.');
            return;
        }

        proveedores = data.data;

    } catch (error) {
        proveedores = [];
        mostrarError('Error de conexión al cargar proveedores.');
    }
}

function renderizarProveedores() {
    const tabla = document.getElementById('tablaProveedores');
    const busqueda = document.getElementById('buscarProveedor').value.toLowerCase();

    const lista = proveedores.filter(proveedor => {
        const usuario = proveedor.usuarios && proveedor.usuarios.length > 0
            ? proveedor.usuarios[0]
            : null;

        const texto = `
            ${proveedor.nombre ?? ''}
            ${proveedor.empresa ?? ''}
            ${proveedor.email ?? ''}
            ${proveedor.telefono ?? ''}
            ${proveedor.finca ?? ''}
            ${proveedor.ciudad ?? ''}
            ${proveedor.estado ?? ''}
            ${usuario?.nombre ?? ''}
            ${usuario?.email ?? ''}
        `.toLowerCase();

        return texto.includes(busqueda);
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="6">
                    <div class="empty-state">No hay proveedores para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(proveedor => {
        const usuario = proveedor.usuarios && proveedor.usuarios.length > 0
            ? proveedor.usuarios[0]
            : null;

        tabla.innerHTML += `
            <tr>
                <td>
                    <strong>${proveedor.empresa ?? 'Sin empresa'}</strong>
                    <br>
                    <small class="text-muted">${proveedor.nombre ?? 'Sin representante'}</small>
                </td>

                <td>
                    <div>${proveedor.email ?? 'Sin email'}</div>
                    <small class="text-muted">${proveedor.telefono ?? 'Sin teléfono'}</small>
                </td>

                <td>
                    <div>${proveedor.finca ?? 'Sin finca'}</div>
                    <small class="text-muted">${proveedor.ciudad ?? 'Sin ciudad'}</small>
                </td>

                <td>
                    ${
                        usuario
                        ? `
                            <strong>${usuario.nombre ?? 'Usuario'}</strong>
                            <br>
                            <small class="text-muted">${usuario.email ?? 'Sin email'}</small>
                        `
                        : `
                            <span class="badge bg-danger">Sin usuario</span>
                        `
                    }
                </td>

                <td>${badgeEstado(proveedor.estado)}</td>

                <td>
                    <div class="action-buttons">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary btn-editar-proveedor"
                                onclick="editarProveedor(${proveedor.id})"
                                title="Editar proveedor">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger btn-eliminar-proveedor"
                                onclick="eliminarProveedor(${proveedor.id})"
                                title="Eliminar proveedor">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    aplicarPermisosProveedores();
}

function actualizarResumen() {
    const activos = proveedores.filter(proveedor => proveedor.estado === 'activo').length;
    const inactivos = proveedores.filter(proveedor => proveedor.estado === 'inactivo').length;
    const conUsuario = proveedores.filter(proveedor => proveedor.usuarios && proveedor.usuarios.length > 0).length;

    document.getElementById('totalProveedores').innerText = proveedores.length;
    document.getElementById('totalActivos').innerText = activos;
    document.getElementById('totalInactivos').innerText = inactivos;
    document.getElementById('totalConUsuario').innerText = conUsuario;
}

function badgeEstado(estado) {
    const estadoTexto = estado ?? 'inactivo';

    const clases = {
        activo: 'bg-success',
        inactivo: 'bg-secondary'
    };

    return `
        <span class="badge badge-status ${clases[estadoTexto] ?? 'bg-secondary'}">
            ${estadoTexto}
        </span>
    `;
}

function prepararNuevoProveedor() {
    document.getElementById('modalProveedorTitulo').innerText = 'Nuevo Proveedor';
    document.getElementById('proveedor_id').value = '';

    document.getElementById('nombre').value = '';
    document.getElementById('empresa').value = '';
    document.getElementById('email').value = '';
    document.getElementById('telefono').value = '';
    document.getElementById('direccion').value = '';
    document.getElementById('finca').value = '';
    document.getElementById('ciudad').value = '';
    document.getElementById('estado').value = 'activo';

    document.getElementById('usuario_nombre').value = '';
    document.getElementById('usuario_email').value = '';
    document.getElementById('usuario_telefono').value = '';
    document.getElementById('usuario_password').value = '';
    document.getElementById('usuario_password').required = true;
    document.getElementById('passwordHelp').innerText = 'Ejemplo: 12345678';
}

function editarProveedor(id) {
    if (!tienePermiso('editar_proveedores')) {
        mostrarError('No tienes permiso para editar proveedores.');
        return;
    }

    const proveedor = proveedores.find(item => Number(item.id) === Number(id));

    if (!proveedor) {
        mostrarError('Proveedor no encontrado.');
        return;
    }

    const usuario = proveedor.usuarios && proveedor.usuarios.length > 0
        ? proveedor.usuarios[0]
        : null;

    document.getElementById('modalProveedorTitulo').innerText = 'Editar Proveedor';
    document.getElementById('proveedor_id').value = proveedor.id;

    document.getElementById('nombre').value = proveedor.nombre ?? '';
    document.getElementById('empresa').value = proveedor.empresa ?? '';
    document.getElementById('email').value = proveedor.email ?? '';
    document.getElementById('telefono').value = proveedor.telefono ?? '';
    document.getElementById('direccion').value = proveedor.direccion ?? '';
    document.getElementById('finca').value = proveedor.finca ?? '';
    document.getElementById('ciudad').value = proveedor.ciudad ?? '';
    document.getElementById('estado').value = proveedor.estado ?? 'activo';

    document.getElementById('usuario_nombre').value = usuario?.nombre ?? proveedor.nombre ?? '';
    document.getElementById('usuario_email').value = usuario?.email ?? proveedor.email ?? '';
    document.getElementById('usuario_telefono').value = usuario?.telefono ?? proveedor.telefono ?? '';
    document.getElementById('usuario_password').value = '';
    document.getElementById('usuario_password').required = false;
    document.getElementById('passwordHelp').innerText = 'Déjala vacía si no deseas cambiar la contraseña.';

    const modal = new bootstrap.Modal(document.getElementById('modalProveedor'));
    modal.show();
}

async function guardarProveedor(event) {
    event.preventDefault();

    const id = document.getElementById('proveedor_id').value;

    if (!id && !tienePermiso('crear_proveedores')) {
        mostrarError('No tienes permiso para crear proveedores.');
        return;
    }

    if (id && !tienePermiso('editar_proveedores')) {
        mostrarError('No tienes permiso para editar proveedores.');
        return;
    }

    const payload = {
        nombre: document.getElementById('nombre').value,
        empresa: document.getElementById('empresa').value,
        email: document.getElementById('email').value,
        telefono: document.getElementById('telefono').value,
        direccion: document.getElementById('direccion').value,
        finca: document.getElementById('finca').value,
        ciudad: document.getElementById('ciudad').value,
        estado: document.getElementById('estado').value,

        usuario_nombre: document.getElementById('usuario_nombre').value,
        usuario_email: document.getElementById('usuario_email').value,
        usuario_telefono: document.getElementById('usuario_telefono').value,
        usuario_password: document.getElementById('usuario_password').value
    };

    if (id && payload.usuario_password === '') {
        delete payload.usuario_password;
    }

    const url = id ? `${API_URL}/proveedores/${id}` : `${API_URL}/proveedores`;
    const metodo = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: metodo,
            headers: headersJson(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            if (data.errors) {
                const mensajes = Object.values(data.errors).flat().join('\n');
                mostrarError(mensajes);
            } else {
                mostrarError(data.message || 'No se pudo guardar el proveedor.');
            }
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalProveedor')).hide();

        mostrarToast(id ? 'Proveedor actualizado correctamente.' : 'Proveedor y usuario creados correctamente.', 'success');

        await cargarProveedores();
        renderizarProveedores();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al guardar proveedor.');
    }
}

async function eliminarProveedor(id) {
    if (!tienePermiso('eliminar_proveedores')) {
        mostrarError('No tienes permiso para eliminar proveedores.');
        return;
    }

    const confirmado = await confirmarAccion({
        titulo: '¿Eliminar proveedor?',
        texto: 'También se eliminará el usuario vinculado. Si tiene compras o reclamos relacionados, no se podrá eliminar.',
        textoConfirmar: 'Sí, eliminar',
        colorConfirmar: '#dc2626'
    });

    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/proveedores/${id}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            mostrarError(data.message || 'No se pudo eliminar el proveedor.');
            return;
        }

        mostrarToast('Proveedor eliminado correctamente.', 'success');

        await cargarProveedores();
        renderizarProveedores();
        actualizarResumen();

    } catch (error) {
        mostrarError('Error de conexión al eliminar proveedor.');
    }
}

function aplicarPermisosProveedores() {
    bloquearPaginaSiNoTienePermiso('ver_proveedores');

    ocultarSiNoTienePermiso('.btn-crear-proveedor', 'crear_proveedores');
    ocultarSiNoTienePermiso('.btn-editar-proveedor', 'editar_proveedores');
    ocultarSiNoTienePermiso('.btn-eliminar-proveedor', 'eliminar_proveedores');
}
</script>
@endsection
