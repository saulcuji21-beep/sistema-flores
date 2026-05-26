@extends('layouts.app')

@section('title', 'Usuarios y Roles')
@section('subtitle', 'Gestión de usuarios, roles y permisos')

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
        background: #ecfdf5;
        color: #047857;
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

    .badge-role {
        border-radius: 999px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 900;
        background: #dcfce7;
        color: #166534;
        display: inline-block;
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

    .permisos-chip {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
        font-weight: 900;
        font-size: 12px;
        border-radius: 999px;
        padding: 8px 13px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .permisos-chip:hover {
        background: #dcfce7;
        transform: translateY(-1px);
    }

    .permissions-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .permission-group {
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 16px;
        background: #f8fafc;
        width: 100%;
    }

    .permission-group-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .permission-list {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .permission-item {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 12px;
        min-height: 86px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .permission-info strong {
        display: block;
        font-size: 13px;
        color: #0f172a;
    }

    .permission-info small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-top: 2px;
    }

    .switch-perm {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 30px;
        flex-shrink: 0;
    }

    .switch-perm input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .switch-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #cbd5e1;
        transition: .25s;
        border-radius: 999px;
    }

    .switch-slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        top: 4px;
        background-color: #ffffff;
        transition: .25s;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .18);
    }

    .switch-perm input:checked + .switch-slider {
        background-color: #16a34a;
    }

    .switch-perm input:checked + .switch-slider:before {
        transform: translateX(22px);
    }

    @media (max-width: 1200px) {
        .permission-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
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

        .permission-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Usuarios y Roles</h2>
        <p class="page-subtitle mb-0">Administra usuarios, roles del sistema y permisos de acceso.</p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="actualizarModulo()">
            <i class="bi bi-arrow-clockwise me-1"></i> Actualizar
        </button>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalUsuario" onclick="prepararNuevoUsuario()">
            <i class="bi bi-person-plus me-1"></i> Nuevo Usuario
        </button>

        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalRol" onclick="prepararNuevoRol()">
            <i class="bi bi-shield-plus me-1"></i> Nuevo Rol
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Usuarios</p>
                    <h3 class="fw-bold mb-0" id="totalUsuarios">0</h3>
                </div>
                <div class="summary-icon bg-success">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Usuarios Activos</p>
                    <h3 class="fw-bold mb-0" id="totalUsuariosActivos">0</h3>
                </div>
                <div class="summary-icon bg-primary">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Roles</p>
                    <h3 class="fw-bold mb-0" id="totalRoles">0</h3>
                </div>
                <div class="summary-icon bg-dark">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card summary-card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Roles Activos</p>
                    <h3 class="fw-bold mb-0" id="totalRolesActivos">0</h3>
                </div>
                <div class="summary-icon bg-warning text-dark">
                    <i class="bi bi-unlock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="filter-box">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-lg-5">
            <label class="form-label fw-bold">Buscar usuario</label>
            <input type="text" id="buscarUsuario" class="form-control" placeholder="Buscar nombre, email, teléfono..." onkeyup="renderizarUsuarios()">
        </div>

        <div class="col-12 col-lg-3">
            <label class="form-label fw-bold">Rol</label>
            <select id="filtroRol" class="form-select" onchange="renderizarUsuarios()">
                <option value="">Todos</option>
            </select>
        </div>

        <div class="col-12 col-lg-2">
            <label class="form-label fw-bold">Estado</label>
            <select id="filtroEstadoUsuario" class="form-select" onchange="renderizarUsuarios()">
                <option value="">Todos</option>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
                <option value="bloqueado">Bloqueado</option>
            </select>
        </div>

        <div class="col-12 col-lg-2">
            <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">
                <i class="bi bi-x-circle me-1"></i> Limpiar
            </button>
        </div>
    </div>
</div>

<div class="module-card">
    <div class="module-header">
        <div class="module-title">
            <div class="module-title-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h5>Lista de Usuarios</h5>
                <p>Crea, edita y administra los usuarios del sistema.</p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Contacto</th>
                    <th>Rol</th>
                    <th>Proveedor vinculado</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaUsuarios">
                <tr>
                    <td colspan="6" class="text-center">Cargando usuarios...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="module-card">
    <div class="module-header">
        <div class="module-title">
            <div class="module-title-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div>
                <h5>Roles del Sistema</h5>
                <p>Administra perfiles del sistema y activa permisos con interruptores.</p>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Rol</th>
                    <th>Descripción</th>
                    <th>Permisos</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaRoles">
                <tr>
                    <td colspan="5" class="text-center">Cargando roles...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarUsuario(event)">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalUsuarioTitulo">Nuevo Usuario</h5>
                    <small class="text-muted">Completa la información del usuario.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="usuario_id">

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" id="usuario_nombre" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Correo electrónico</label>
                        <input type="email" id="usuario_email" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Teléfono</label>
                        <input type="text" id="usuario_telefono" class="form-control">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Contraseña</label>
                        <input type="password" id="usuario_password" class="form-control" placeholder="Dejar vacío para no cambiar">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Rol</label>
                        <select id="usuario_rol_id" class="form-select">
                            <option value="">Seleccione rol...</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="usuario_estado" class="form-select">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="bloqueado">Bloqueado</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Proveedor vinculado</label>
                        <select id="usuario_proveedor_id" class="form-select">
                            <option value="">Sin proveedor vinculado</option>
                        </select>
                        <small class="text-muted">Usa esta opción cuando el usuario pertenece a un proveedor.</small>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i> Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalRol" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" onsubmit="guardarRol(event)">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalRolTitulo">Nuevo Rol</h5>
                    <small class="text-muted">Define el nombre y descripción del rol.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="rol_id">

                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre del rol</label>
                        <input type="text" id="rol_nombre" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label fw-bold">Estado</label>
                        <select id="rol_estado" class="form-select">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea id="rol_descripcion" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-dark w-100 w-sm-auto">
                    <i class="bi bi-save me-1"></i> Guardar Rol
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalPermisosRol" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-sliders text-success me-1"></i> Permisos del rol
                    </h5>
                    <small class="text-muted" id="modalPermisosRolNombre">Rol seleccionado</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                    <div>
                        <strong>Activa o desactiva permisos</strong>
                        <p class="text-muted mb-0 small">Los cambios se aplicarán al guardar.</p>
                    </div>

                    <button type="button" class="btn btn-outline-success btn-sm" onclick="alternarTodosPermisos()">
                        <i class="bi bi-check2-square me-1"></i> Seleccionar / quitar todos
                    </button>
                </div>

                <div id="contenedorPermisosRol">
                    <div class="empty-state">Cargando permisos...</div>
                </div>
            </div>

            <div class="modal-footer d-flex flex-column flex-sm-row">
                <button type="button" class="btn btn-secondary w-100 w-sm-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success w-100 w-sm-auto" id="btnGuardarPermisos" onclick="guardarPermisosRol()">
                    <i class="bi bi-check2-square me-1"></i> Guardar permisos
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let usuarios = [];
let roles = [];
let proveedores = [];
let catalogoPermisos = [];
let rolActualPermisos = null;
let permisosSeleccionadosRol = [];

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
    await cargarRoles();
    await cargarProveedores();
    await cargarPermisos();
    await cargarUsuarios();
}

async function cargarUsuarios() {
    const tabla = document.getElementById('tablaUsuarios');

    tabla.innerHTML = `
        <tr>
            <td colspan="6" class="text-center">Cargando usuarios...</td>
        </tr>
    `;

    try {
        const response = await fetch(`${API_URL}/usuarios`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            usuarios = [];
            renderizarUsuarios();
            actualizarResumen();
            mostrarError(data.error || data.message || 'Error al cargar usuarios.');
            return;
        }

        usuarios = extraerLista(data, ['usuarios', 'data']);
        renderizarUsuarios();
        actualizarResumen();

    } catch (error) {
        console.error('Error al cargar usuarios:', error);
        usuarios = [];
        renderizarUsuarios();
        actualizarResumen();
        mostrarError('Error de conexión al cargar usuarios.');
    }
}

async function cargarRoles() {
    try {
        const response = await fetch(`${API_URL}/roles`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            roles = [];
            llenarSelectRoles();
            renderizarRoles();
            actualizarResumen();
            mostrarError(data.error || data.message || 'Error al cargar roles.');
            return;
        }

        roles = extraerLista(data, ['roles', 'data']);
        llenarSelectRoles();
        renderizarRoles();
        actualizarResumen();

    } catch (error) {
        console.error('Error al cargar roles:', error);
        roles = [];
        llenarSelectRoles();
        renderizarRoles();
        actualizarResumen();
        mostrarError('Error de conexión al cargar roles.');
    }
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

        llenarSelectProveedores();

    } catch (error) {
        console.error('Error al cargar proveedores:', error);
        proveedores = [];
        llenarSelectProveedores();
    }
}

async function cargarPermisos() {
    try {
        const response = await fetch(`${API_URL}/permisos`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            catalogoPermisos = [];
            return;
        }

        const lista = extraerLista(data, ['permisos', 'data']);

        if (lista.length > 0 && lista[0].permisos) {
            catalogoPermisos = lista;
        } else {
            catalogoPermisos = agruparPermisos(lista);
        }

    } catch (error) {
        console.error('Error al cargar permisos:', error);
        catalogoPermisos = [];
    }
}

function agruparPermisos(lista) {
    const grupos = {};

    lista.forEach(permiso => {
        const modulo = permiso.modulo ?? permiso.grupo ?? 'General';

        if (!grupos[modulo]) {
            grupos[modulo] = [];
        }

        grupos[modulo].push(permiso);
    });

    return Object.keys(grupos).map(nombreGrupo => ({
        grupo: nombreGrupo,
        permisos: grupos[nombreGrupo]
    }));
}

function llenarSelectRoles() {
    const selects = [
        document.getElementById('usuario_rol_id'),
        document.getElementById('filtroRol')
    ];

    selects.forEach(select => {
        if (!select) return;

        const esFiltro = select.id === 'filtroRol';

        select.innerHTML = esFiltro
            ? '<option value="">Todos</option>'
            : '<option value="">Seleccione rol...</option>';

        roles.forEach(rol => {
            select.innerHTML += `
                <option value="${rol.id}">
                    ${rol.nombre ?? rol.name ?? 'Rol #' + rol.id}
                </option>
            `;
        });
    });
}

function llenarSelectProveedores() {
    const select = document.getElementById('usuario_proveedor_id');

    if (!select) return;

    select.innerHTML = '<option value="">Sin proveedor vinculado</option>';

    proveedores.forEach(proveedor => {
        select.innerHTML += `
            <option value="${proveedor.id}">
                ${proveedor.empresa ?? proveedor.finca ?? proveedor.nombre ?? 'Proveedor #' + proveedor.id}
            </option>
        `;
    });
}

function renderizarUsuarios() {
    const tabla = document.getElementById('tablaUsuarios');
    const busqueda = document.getElementById('buscarUsuario')?.value.toLowerCase() || '';
    const rolFiltro = document.getElementById('filtroRol')?.value || '';
    const estadoFiltro = document.getElementById('filtroEstadoUsuario')?.value || '';

    const lista = usuarios.filter(usuario => {
        const texto = `
            ${usuario.id ?? ''}
            ${usuario.nombre ?? ''}
            ${usuario.name ?? ''}
            ${usuario.email ?? ''}
            ${usuario.telefono ?? ''}
            ${usuario.phone ?? ''}
            ${usuario.rol_nombre ?? ''}
            ${usuario.proveedor_nombre ?? ''}
            ${usuario.proveedor_empresa ?? ''}
            ${usuario.estado ?? ''}
        `.toLowerCase();

        const rolId = usuario.rol_id ?? usuario.id_rol ?? '';
        const estado = normalizarEstado(usuario.estado);

        const coincideBusqueda = texto.includes(busqueda);
        const coincideRol = rolFiltro ? Number(rolId) === Number(rolFiltro) : true;
        const coincideEstado = estadoFiltro ? estado === estadoFiltro : true;

        return coincideBusqueda && coincideRol && coincideEstado;
    });

    tabla.innerHTML = '';

    if (lista.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="6">
                    <div class="empty-state">No hay usuarios para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    lista.forEach(usuario => {
        const rolNombre = usuario.rol_nombre
            ?? usuario.rol?.nombre
            ?? usuario.rol?.name
            ?? 'Sin rol';

        const proveedorNombre = usuario.proveedor_empresa
            ?? usuario.proveedor_nombre
            ?? usuario.proveedor?.empresa
            ?? usuario.proveedor?.finca
            ?? usuario.proveedor?.nombre
            ?? 'No vinculado';

        const proveedorSub = usuario.proveedor?.nombre
            ?? usuario.proveedor?.contacto
            ?? '';

        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${usuario.nombre ?? usuario.name ?? 'Usuario #' + usuario.id}</span>
                    <br>
                    <span class="sub-text">ID: ${usuario.id}</span>
                </td>

                <td>
                    <span>${usuario.email ?? 'Sin email'}</span>
                    <br>
                    <span class="sub-text">${usuario.telefono ?? usuario.phone ?? ''}</span>
                </td>

                <td>
                    <span class="badge-role">${rolNombre}</span>
                </td>

                <td>
                    <span class="main-text">${proveedorNombre}</span>
                    <br>
                    <span class="sub-text">${proveedorSub}</span>
                </td>

                <td>${badgeEstado(usuario.estado)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="editarUsuario(${usuario.id})" title="Editar usuario">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(${usuario.id})" title="Eliminar usuario">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function renderizarRoles() {
    const tabla = document.getElementById('tablaRoles');

    tabla.innerHTML = '';

    if (roles.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">No hay roles para mostrar.</div>
                </td>
            </tr>
        `;
        return;
    }

    roles.forEach(rol => {
        const totalPermisos = Number(rol.total_permisos ?? (Array.isArray(rol.permisos) ? rol.permisos.length : 0));

        tabla.innerHTML += `
            <tr>
                <td>
                    <span class="main-text">${rol.nombre ?? rol.name ?? 'Rol #' + rol.id}</span>
                    <br>
                    <span class="sub-text">ID: ${rol.id}</span>
                </td>

                <td>${rol.descripcion ?? rol.description ?? 'Sin descripción'}</td>

                <td>
                    <button type="button" class="permisos-chip" onclick="abrirModalPermisosRol(${rol.id})">
                        <i class="bi bi-toggle-on me-1"></i>
                        ${totalPermisos} permisos
                    </button>
                </td>

                <td>${badgeEstado(rol.estado)}</td>

                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="editarRol(${rol.id})" title="Editar rol">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarRol(${rol.id})" title="Eliminar rol">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

async function abrirModalPermisosRol(id) {
    const rol = roles.find(item => Number(item.id) === Number(id));

    if (!rol) {
        mostrarError('Rol no encontrado.');
        return;
    }

    rolActualPermisos = id;
    permisosSeleccionadosRol = [];

    document.getElementById('modalPermisosRolNombre').innerText =
        `Rol: ${rol.nombre ?? rol.name ?? 'Rol #' + rol.id}`;

    document.getElementById('contenedorPermisosRol').innerHTML =
        '<div class="empty-state">Cargando permisos...</div>';

    const modal = new bootstrap.Modal(document.getElementById('modalPermisosRol'));
    modal.show();

    try {
        if (catalogoPermisos.length === 0) {
            await cargarPermisos();
        }

        const response = await fetch(`${API_URL}/roles/${id}/permisos`, {
            method: 'GET',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            throw new Error(data.message || 'No se pudieron cargar los permisos.');
        }

        permisosSeleccionadosRol = data.data?.permisos ?? data.permisos ?? [];
        permisosSeleccionadosRol = permisosSeleccionadosRol.map(item => String(item));

        renderizarInterruptoresPermisos();

    } catch (error) {
        console.error('Error permisos rol:', error);
        document.getElementById('contenedorPermisosRol').innerHTML =
            '<div class="empty-state text-danger">Error al cargar permisos del rol.</div>';
    }
}

function renderizarInterruptoresPermisos() {
    const contenedor = document.getElementById('contenedorPermisosRol');

    if (!catalogoPermisos || catalogoPermisos.length === 0) {
        contenedor.innerHTML = '<div class="empty-state">No hay permisos disponibles.</div>';
        return;
    }

    let html = '<div class="permissions-grid">';

    catalogoPermisos.forEach(grupo => {
        const permisosGrupo = grupo.permisos ?? [];

        html += `
            <div class="permission-group">
                <div class="permission-group-title">
                    <i class="bi bi-folder2-open text-success"></i>
                    ${grupo.grupo ?? grupo.nombre ?? 'General'}
                </div>

                <div class="permission-list">
        `;

        permisosGrupo.forEach(permiso => {
            const valor = String(permiso.id ?? permiso.clave ?? permiso.key ?? permiso.nombre);
            const nombre = permiso.nombre ?? permiso.name ?? permiso.clave ?? valor;
            const descripcion = permiso.descripcion ?? permiso.description ?? permiso.clave ?? valor;

            const checked = permisosSeleccionadosRol.includes(valor) ? 'checked' : '';

            html += `
                <div class="permission-item">
                    <div class="permission-info">
                        <strong>${nombre}</strong>
                        <small>${descripcion}</small>
                    </div>

                    <label class="switch-perm">
                        <input type="checkbox" class="permiso-switch" value="${valor}" ${checked}>
                        <span class="switch-slider"></span>
                    </label>
                </div>
            `;
        });

        html += `
                </div>
            </div>
        `;
    });

    html += '</div>';

    contenedor.innerHTML = html;
}

function obtenerPermisosSeleccionadosRol() {
    return Array.from(document.querySelectorAll('.permiso-switch:checked'))
        .map(input => input.value);
}

function alternarTodosPermisos() {
    const checks = Array.from(document.querySelectorAll('.permiso-switch'));

    if (checks.length === 0) return;

    const todosSeleccionados = checks.every(check => check.checked);

    checks.forEach(check => {
        check.checked = !todosSeleccionados;
    });
}

async function guardarPermisosRol() {
    if (!rolActualPermisos) {
        mostrarError('No hay rol seleccionado.');
        return;
    }

    const boton = document.getElementById('btnGuardarPermisos');
    const textoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';

    try {
        const permisos = obtenerPermisosSeleccionadosRol();

        const response = await fetch(`${API_URL}/roles/${rolActualPermisos}/permisos`, {
            method: 'PUT',
            headers: headersJsonNormal(),
            body: JSON.stringify({
                permisos: permisos
            })
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudieron guardar los permisos.');
            return;
        }

        const modal = bootstrap.Modal.getInstance(document.getElementById('modalPermisosRol'));

        if (modal) {
            modal.hide();
        }

        rolActualPermisos = null;
        permisosSeleccionadosRol = [];

        mostrarToast('Permisos actualizados correctamente.', 'success');

        await cargarRoles();

    } catch (error) {
        console.error('Error al guardar permisos:', error);
        mostrarError('Error al guardar permisos.');
    } finally {
        boton.disabled = false;
        boton.innerHTML = textoOriginal;
    }
}

function prepararNuevoUsuario() {
    document.getElementById('modalUsuarioTitulo').innerText = 'Nuevo Usuario';
    document.getElementById('usuario_id').value = '';
    document.getElementById('usuario_nombre').value = '';
    document.getElementById('usuario_email').value = '';
    document.getElementById('usuario_telefono').value = '';
    document.getElementById('usuario_password').value = '';
    document.getElementById('usuario_password').placeholder = 'Contraseña inicial';
    document.getElementById('usuario_rol_id').value = '';
    document.getElementById('usuario_proveedor_id').value = '';
    document.getElementById('usuario_estado').value = 'activo';
}

function editarUsuario(id) {
    const usuario = usuarios.find(item => Number(item.id) === Number(id));

    if (!usuario) {
        mostrarError('Usuario no encontrado.');
        return;
    }

    document.getElementById('modalUsuarioTitulo').innerText = 'Editar Usuario';
    document.getElementById('usuario_id').value = usuario.id;
    document.getElementById('usuario_nombre').value = usuario.nombre ?? usuario.name ?? '';
    document.getElementById('usuario_email').value = usuario.email ?? '';
    document.getElementById('usuario_telefono').value = usuario.telefono ?? usuario.phone ?? '';
    document.getElementById('usuario_password').value = '';
    document.getElementById('usuario_password').placeholder = 'Dejar vacío para no cambiar';
    document.getElementById('usuario_rol_id').value = usuario.rol_id ?? usuario.id_rol ?? '';
    document.getElementById('usuario_proveedor_id').value = usuario.proveedor_id ?? usuario.id_proveedor ?? '';
    document.getElementById('usuario_estado').value = normalizarEstado(usuario.estado);

    const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
    modal.show();
}

async function guardarUsuario(event) {
    event.preventDefault();

    const id = document.getElementById('usuario_id').value;

    const payload = {
        nombre: document.getElementById('usuario_nombre').value,
        email: document.getElementById('usuario_email').value,
        telefono: document.getElementById('usuario_telefono').value,
        password: document.getElementById('usuario_password').value,
        rol_id: document.getElementById('usuario_rol_id').value || null,
        proveedor_id: document.getElementById('usuario_proveedor_id').value || null,
        estado: document.getElementById('usuario_estado').value
    };

    if (!payload.password) {
        delete payload.password;
    }

    const url = id ? `${API_URL}/usuarios/${id}` : `${API_URL}/usuarios`;
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: headersJsonNormal(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo guardar el usuario.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalUsuario')).hide();

        mostrarToast(id ? 'Usuario actualizado correctamente.' : 'Usuario creado correctamente.', 'success');

        await cargarUsuarios();

    } catch (error) {
        console.error('Error al guardar usuario:', error);
        mostrarError('Error al guardar usuario.');
    }
}

async function eliminarUsuario(id) {
    const usuario = usuarios.find(item => Number(item.id) === Number(id));

    if (!usuario) {
        mostrarError('Usuario no encontrado.');
        return;
    }

    const nombre = usuario.nombre ?? usuario.name ?? 'Usuario #' + usuario.id;

    if (!confirm(`¿Seguro que deseas eliminar el usuario ${nombre}?`)) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/usuarios/${id}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo eliminar el usuario.');
            return;
        }

        mostrarToast('Usuario eliminado correctamente.', 'success');

        await cargarUsuarios();

    } catch (error) {
        console.error('Error al eliminar usuario:', error);
        mostrarError('Error al eliminar usuario.');
    }
}

function prepararNuevoRol() {
    document.getElementById('modalRolTitulo').innerText = 'Nuevo Rol';
    document.getElementById('rol_id').value = '';
    document.getElementById('rol_nombre').value = '';
    document.getElementById('rol_descripcion').value = '';
    document.getElementById('rol_estado').value = 'activo';
}

function editarRol(id) {
    const rol = roles.find(item => Number(item.id) === Number(id));

    if (!rol) {
        mostrarError('Rol no encontrado.');
        return;
    }

    document.getElementById('modalRolTitulo').innerText = 'Editar Rol';
    document.getElementById('rol_id').value = rol.id;
    document.getElementById('rol_nombre').value = rol.nombre ?? rol.name ?? '';
    document.getElementById('rol_descripcion').value = rol.descripcion ?? rol.description ?? '';
    document.getElementById('rol_estado').value = normalizarEstado(rol.estado);

    const modal = new bootstrap.Modal(document.getElementById('modalRol'));
    modal.show();
}

async function guardarRol(event) {
    event.preventDefault();

    const id = document.getElementById('rol_id').value;

    const payload = {
        nombre: document.getElementById('rol_nombre').value,
        descripcion: document.getElementById('rol_descripcion').value,
        estado: document.getElementById('rol_estado').value
    };

    const url = id ? `${API_URL}/roles/${id}` : `${API_URL}/roles`;
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: headersJsonNormal(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo guardar el rol.');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalRol')).hide();

        mostrarToast(id ? 'Rol actualizado correctamente.' : 'Rol creado correctamente.', 'success');

        await cargarRoles();

    } catch (error) {
        console.error('Error al guardar rol:', error);
        mostrarError('Error al guardar rol.');
    }
}

async function eliminarRol(id) {
    const rol = roles.find(item => Number(item.id) === Number(id));

    if (!rol) {
        mostrarError('Rol no encontrado.');
        return;
    }

    const nombre = rol.nombre ?? rol.name ?? 'Rol #' + rol.id;

    if (!confirm(`¿Seguro que deseas eliminar el rol ${nombre}?`)) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/roles/${id}`, {
            method: 'DELETE',
            headers: headersJson()
        });

        const data = await response.json();

        if (!response.ok || data.success === false) {
            mostrarError(data.error || data.message || 'No se pudo eliminar el rol.');
            return;
        }

        mostrarToast('Rol eliminado correctamente.', 'success');

        await cargarRoles();

    } catch (error) {
        console.error('Error al eliminar rol:', error);
        mostrarError('Error al eliminar rol.');
    }
}

function actualizarResumen() {
    document.getElementById('totalUsuarios').innerText = usuarios.length;

    document.getElementById('totalUsuariosActivos').innerText =
        usuarios.filter(usuario => normalizarEstado(usuario.estado) === 'activo').length;

    document.getElementById('totalRoles').innerText = roles.length;

    document.getElementById('totalRolesActivos').innerText =
        roles.filter(rol => normalizarEstado(rol.estado) === 'activo').length;
}

function badgeEstado(estado) {
    const normalizado = normalizarEstado(estado);

    if (normalizado === 'activo') {
        return `<span class="badge badge-status bg-success">Activo</span>`;
    }

    if (normalizado === 'bloqueado') {
        return `<span class="badge badge-status bg-danger">Bloqueado</span>`;
    }

    return `<span class="badge badge-status bg-secondary">Inactivo</span>`;
}

function normalizarEstado(estado) {
    estado = String(estado ?? 'activo').toLowerCase().trim();

    if (estado === 'inactivo' || estado === 'inactive') {
        return 'inactivo';
    }

    if (estado === 'bloqueado' || estado === 'blocked') {
        return 'bloqueado';
    }

    return 'activo';
}

function limpiarFiltros() {
    document.getElementById('buscarUsuario').value = '';
    document.getElementById('filtroRol').value = '';
    document.getElementById('filtroEstadoUsuario').value = '';

    renderizarUsuarios();
}
</script>
@endsection
