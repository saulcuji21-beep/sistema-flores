<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistema Flores')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green-dark: #063f20;
            --green-main: #047857;
            --green-soft: #ecfdf5;
            --green-light: #bbf7d0;
            --black-main: #111827;
            --gray-bg: #f4f6f5;
            --gray-border: #e5e7eb;
            --gray-text: #64748b;
            --white: #ffffff;
            --danger-main: #dc2626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--gray-bg);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--black-main);
            overflow-x: hidden;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            width: 100%;
        }

        /*
        |--------------------------------------------------------------------------
        | Sidebar compacto
        |--------------------------------------------------------------------------
        */

        .sidebar {
            width: 255px;
            background: linear-gradient(180deg, #063f20 0%, #023817 100%);
            color: #ffffff;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
            box-shadow: 8px 0 28px rgba(15, 23, 42, .12);
        }

        .sidebar-brand {
            padding: 18px 16px 10px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 15px;
            background: rgba(255, 255, 255, .14);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 19px;
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: .2px;
        }

        .brand-subtitle {
            font-size: 10.5px;
            color: #d1fae5;
            font-weight: 700;
            margin-top: 3px;
        }

        .sidebar-user {
            margin: 8px 12px 14px;
            padding: 12px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .10);
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--green-light);
            color: #064420;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 18px;
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 900;
            font-size: 13px;
            word-break: break-word;
            line-height: 1.2;
        }

        .user-role {
            font-size: 11px;
            color: #d1fae5;
            font-weight: 700;
            margin-top: 3px;
            text-transform: capitalize;
        }

        .sidebar-menu {
            padding: 0 10px 12px;
            overflow-y: auto;
            flex: 1;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, .22) transparent;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .22);
            border-radius: 20px;
        }

        .menu-section {
            margin: 13px 8px 7px;
            font-size: 9.5px;
            color: #86efac;
            font-weight: 900;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 40px;
            padding: 9px 12px;
            border-radius: 13px;
            text-decoration: none;
            color: #f8fafc;
            font-weight: 800;
            font-size: 13.5px;
            margin-bottom: 4px;
            transition: all .18s ease;
            position: relative;
        }

        .menu-link i {
            font-size: 16px;
            width: 19px;
            text-align: center;
            opacity: .95;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #ffffff;
            transform: translateX(2px);
        }

        .menu-link.active {
            background: #ffffff;
            color: #064420;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .12);
        }

        .menu-link.active::before {
            content: "";
            width: 4px;
            height: 22px;
            background: #22c55e;
            border-radius: 999px;
            position: absolute;
            left: -4px;
            top: 50%;
            transform: translateY(-50%);
        }

        .sidebar-footer {
            padding: 10px 12px 14px;
        }

        .logout-button {
            width: 100%;
            border: 0;
            padding: 11px 13px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .12);
            color: #ffffff;
            font-weight: 900;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 9px;
            justify-content: center;
            transition: all .2s ease;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, .18);
        }

        /*
        |--------------------------------------------------------------------------
        | Contenido principal
        |--------------------------------------------------------------------------
        */

        .main-wrapper {
            margin-left: 255px;
            width: calc(100% - 255px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 76px;
            background: rgba(255, 255, 255, .93);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-border);
            padding: 12px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar-title h1 {
            font-size: 22px;
            font-weight: 900;
            margin: 0;
            color: #111827;
            letter-spacing: -.3px;
        }

        .topbar-title p {
            margin: 2px 0 0;
            color: var(--gray-text);
            font-size: 13px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-pill {
            background: #dcfce7;
            color: #064420;
            padding: 9px 15px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-pill i {
            font-size: 9px;
        }

        .top-icon-btn {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border: 1px solid var(--gray-border);
            background: #ffffff;
            color: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
        }

        .top-icon-btn:hover {
            background: #f8fafc;
            transform: translateY(-1px);
        }

        .mobile-menu-btn {
            display: none;
        }

        .content-area {
            padding: 26px;
            flex: 1;
        }

        /*
        |--------------------------------------------------------------------------
        | Mobile
        |--------------------------------------------------------------------------
        */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            z-index: 1035;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 270px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .topbar {
                padding: 11px 15px;
                height: 70px;
            }

            .topbar-title h1 {
                font-size: 18px;
            }

            .topbar-title p {
                font-size: 12px;
            }

            .status-pill {
                display: none;
            }

            .content-area {
                padding: 18px 12px;
            }
        }

        @media (max-width: 576px) {
            .top-icon-btn {
                width: 40px;
                height: 40px;
                border-radius: 12px;
            }

            .topbar-actions {
                gap: 5px;
            }

            .content-area {
                padding: 16px 10px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Toasts
        |--------------------------------------------------------------------------
        */

        .toast-container-custom {
            position: fixed;
            top: 92px;
            right: 24px;
            z-index: 3000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 360px;
        }

        .custom-toast {
            border-radius: 16px;
            padding: 15px 17px;
            color: #ffffff;
            box-shadow: 0 14px 35px rgba(15, 23, 42, .2);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: slideIn .25s ease;
            font-weight: 650;
        }

        .custom-toast.success {
            background: #047857;
        }

        .custom-toast.error {
            background: #dc2626;
        }

        .custom-toast.warning {
            background: #f59e0b;
            color: #111827;
        }

        .custom-toast.info {
            background: #2563eb;
        }

        .custom-toast .toast-close {
            margin-left: auto;
            border: 0;
            background: transparent;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 576px) {
            .toast-container-custom {
                left: 14px;
                right: 14px;
                max-width: none;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Confirmación cerrar sesión
        |--------------------------------------------------------------------------
        */

        .confirm-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .55);
            z-index: 4000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .confirm-box {
            width: 100%;
            max-width: 410px;
            background: #ffffff;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .25);
        }

        .confirm-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: #fff1f2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 15px;
        }

        .confirm-title {
            font-size: 21px;
            font-weight: 900;
            margin: 0 0 8px;
        }

        .confirm-text {
            color: #64748b;
            margin-bottom: 21px;
        }

        .confirm-actions {
            display: flex;
            gap: 10px;
        }

        .confirm-actions button {
            flex: 1;
            border-radius: 14px;
            font-weight: 900;
            padding: 11px 15px;
        }

        @media (max-width: 576px) {
            .confirm-actions {
                flex-direction: column;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
<div class="app-shell">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="cerrarSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="bi bi-flower1"></i>
            </div>

            <div>
                <div class="brand-title">Sistema Flores</div>
                <div class="brand-subtitle">Ventas · Compras · POs</div>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar" id="sidebarUserInitial">U</div>

            <div>
                <div class="user-name" id="sidebarUserName">Usuario</div>
                <div class="user-role" id="sidebarUserRole">Rol</div>
            </div>
        </div>

        <nav class="sidebar-menu" id="sidebarMenu">
            <div class="menu-section menu-admin menu-vendedor menu-compras">Principal</div>

            <a href="/dashboard"
               class="menu-link menu-admin menu-vendedor menu-compras"
               data-path="/dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-section menu-admin menu-vendedor">Gestión comercial</div>

            <a href="/clientes"
               class="menu-link menu-admin menu-vendedor"
               data-path="/clientes">
                <i class="bi bi-people"></i>
                <span>Clientes</span>
            </a>

            <a href="/pedidos"
               class="menu-link menu-admin menu-vendedor"
               data-path="/pedidos">
                <i class="bi bi-card-checklist"></i>
                <span>Pedidos / POs</span>
            </a>

            <a href="/productos"
               class="menu-link menu-admin menu-vendedor menu-compras"
               data-path="/productos">
                <i class="bi bi-flower2"></i>
                <span>Flores</span>
            </a>

            <div class="menu-section menu-admin menu-compras">Compras</div>

            <a href="/proveedores"
               class="menu-link menu-admin menu-compras"
               data-path="/proveedores">
                <i class="bi bi-truck"></i>
                <span>Proveedores</span>
            </a>

            <a href="/compras"
               class="menu-link menu-admin menu-compras"
               data-path="/compras">
                <i class="bi bi-cart-check"></i>
                <span>Compras</span>
            </a>

            <a href="/reclamos-proveedores"
               class="menu-link menu-admin menu-compras"
               data-path="/reclamos-proveedores">
                <i class="bi bi-exclamation-triangle"></i>
                <span>Reclamos</span>
            </a>

            <div class="menu-section menu-proveedor">Proveedor</div>

            <a href="/proveedor-panel"
               class="menu-link menu-proveedor"
               data-path="/proveedor-panel">
                <i class="bi bi-person-badge"></i>
                <span>Mi Panel</span>
            </a>

            <div class="menu-section menu-admin">Administración</div>

            <a href="/usuarios-roles"
               class="menu-link menu-admin"
               data-path="/usuarios-roles">
                <i class="bi bi-shield-lock"></i>
                <span>Usuarios y Roles</span>
            </a>

            <a href="/configuracion"
               class="menu-link menu-admin"
               data-path="/configuracion">
                <i class="bi bi-gear"></i>
                <span>Configuración</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <button type="button" class="logout-button" onclick="mostrarConfirmacionCerrarSesion()">
                <i class="bi bi-box-arrow-left"></i>
                Cerrar sesión
            </button>
        </div>
    </aside>

    <main class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="top-icon-btn mobile-menu-btn" onclick="abrirSidebar()">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-title">
                    <h1>@yield('title', 'Sistema Flores')</h1>
                    <p>@yield('subtitle', 'Panel general del sistema')</p>
                </div>
            </div>

            <div class="topbar-actions">
                <div class="status-pill">
                    <i class="bi bi-circle-fill"></i>
                    Sistema activo
                </div>

                <button type="button" class="top-icon-btn" onclick="location.reload()" title="Actualizar">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>

                <button type="button" class="top-icon-btn" onclick="mostrarConfirmacionCerrarSesion()" title="Cuenta">
                    <i class="bi bi-person-circle"></i>
                </button>
            </div>
        </header>

        <section class="content-area">
            @yield('content')
        </section>
    </main>
</div>

<div class="toast-container-custom" id="toastContainer"></div>

<div class="confirm-backdrop" id="logoutConfirm">
    <div class="confirm-box">
        <div class="confirm-icon">
            <i class="bi bi-box-arrow-left"></i>
        </div>

        <h3 class="confirm-title">¿Cerrar sesión?</h3>

        <p class="confirm-text">
            Se cerrará tu sesión actual y volverás a la pantalla de inicio.
        </p>

        <div class="confirm-actions">
            <button type="button" class="btn btn-outline-secondary" onclick="ocultarConfirmacionCerrarSesion()">
                Cancelar
            </button>

            <button type="button" class="btn btn-danger" onclick="cerrarSesion()">
                Sí, cerrar
            </button>
        </div>
    </div>
</div>

<script>
    const API_URL = '/api';

    function getToken() {
        return localStorage.getItem('token')
            || localStorage.getItem('access_token')
            || '';
    }

    function getUsuarioActual() {
        const rawUser = localStorage.getItem('user')
            || localStorage.getItem('usuario');

        if (!rawUser) {
            return null;
        }

        try {
            return JSON.parse(rawUser);
        } catch (error) {
            return null;
        }
    }

    function getRolActual() {
        const usuario = getUsuarioActual();

        if (!usuario) {
            return '';
        }

        const rolNombre = usuario.rol?.nombre
            || usuario.rol?.name
            || usuario.role?.nombre
            || usuario.role?.name
            || '';

        return String(rolNombre).toLowerCase().trim();
    }

    function normalizarRol(rol) {
        rol = String(rol || '').toLowerCase().trim();

        if (rol.includes('admin')) return 'administrador';
        if (rol.includes('vende')) return 'vendedor';
        if (rol.includes('compra')) return 'compras';
        if (rol.includes('provee')) return 'proveedor';
        if (rol.includes('cliente')) return 'cliente';

        return rol;
    }

    function rutaPermitidaPorRol(rol, path) {
        rol = normalizarRol(rol);

        const rutasPublicas = [
            '/login'
        ];

        const rutasAdministrador = [
            '/dashboard',
            '/clientes',
            '/pedidos',
            '/productos',
            '/flores',
            '/proveedores',
            '/compras',
            '/reclamos-proveedores',
            '/usuarios-roles',
            '/roles',
            '/configuracion',
            '/reportes/resumen',
            '/reportes/fechas'
        ];

        const rutasVendedor = [
            '/dashboard',
            '/clientes',
            '/pedidos',
            '/productos',
            '/flores'
        ];

        const rutasCompras = [
            '/dashboard',
            '/productos',
            '/flores',
            '/proveedores',
            '/compras',
            '/reclamos-proveedores'
        ];

        const rutasProveedor = [
            '/proveedor-panel'
        ];

        if (rutasPublicas.includes(path)) {
            return true;
        }

        if (rol === 'administrador') {
            return rutasAdministrador.includes(path);
        }

        if (rol === 'vendedor') {
            return rutasVendedor.includes(path);
        }

        if (rol === 'compras') {
            return rutasCompras.includes(path);
        }

        if (rol === 'proveedor') {
            return rutasProveedor.includes(path);
        }

        return false;
    }

    function rutaInicialPorRol(rol) {
        rol = normalizarRol(rol);

        if (rol === 'proveedor') {
            return '/proveedor-panel';
        }

        return '/dashboard';
    }

    function protegerVistaActual() {
        const token = getToken();
        const usuario = getUsuarioActual();

        if (!token || !usuario) {
            window.location.href = '/login';
            return;
        }

        const rol = normalizarRol(getRolActual());
        const path = window.location.pathname;

        if (!rutaPermitidaPorRol(rol, path)) {
            window.location.href = rutaInicialPorRol(rol);
        }
    }

    function aplicarPermisosMenu() {
        const usuario = getUsuarioActual();
        const rol = normalizarRol(getRolActual());

        if (!usuario) {
            return;
        }

        const nombreUsuario = usuario.nombre || usuario.name || usuario.email || 'Usuario';
        const nombreRol = usuario.rol?.nombre || usuario.rol?.name || rol || 'Sin rol';

        document.getElementById('sidebarUserName').innerText = nombreUsuario;
        document.getElementById('sidebarUserRole').innerText = nombreRol;
        document.getElementById('sidebarUserInitial').innerText = nombreUsuario.trim().charAt(0).toUpperCase();

        const grupos = [
            'menu-admin',
            'menu-vendedor',
            'menu-compras',
            'menu-proveedor'
        ];

        grupos.forEach(clase => {
            document.querySelectorAll('.' + clase).forEach(elemento => {
                elemento.style.display = 'none';
            });
        });

        let claseRol = '';

        if (rol === 'administrador') {
            claseRol = 'menu-admin';
        }

        if (rol === 'vendedor') {
            claseRol = 'menu-vendedor';
        }

        if (rol === 'compras') {
            claseRol = 'menu-compras';
        }

        if (rol === 'proveedor') {
            claseRol = 'menu-proveedor';
        }

        if (claseRol) {
            document.querySelectorAll('.' + claseRol).forEach(elemento => {
                elemento.style.display = '';
            });
        }

        const path = window.location.pathname;

        document.querySelectorAll('.menu-link').forEach(link => {
            const linkPath = link.getAttribute('data-path');

            if (linkPath === path) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    function abrirSidebar() {
        document.getElementById('sidebar').classList.add('show');
        document.getElementById('sidebarOverlay').classList.add('show');
    }

    function cerrarSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }

    function mostrarToast(mensaje, tipo = 'info') {
        const container = document.getElementById('toastContainer');

        if (!container) {
            alert(mensaje);
            return;
        }

        const toast = document.createElement('div');
        toast.className = `custom-toast ${tipo}`;

        let icono = 'bi-info-circle';

        if (tipo === 'success') {
            icono = 'bi-check-circle';
        }

        if (tipo === 'error') {
            icono = 'bi-exclamation-triangle';
        }

        if (tipo === 'warning') {
            icono = 'bi-exclamation-circle';
        }

        toast.innerHTML = `
            <i class="bi ${icono}"></i>
            <div>${mensaje}</div>
            <button class="toast-close" onclick="this.parentElement.remove()">×</button>
        `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 4500);
    }

    function mostrarError(mensaje) {
        mostrarToast(mensaje || 'Ocurrió un error.', 'error');
    }

    function mostrarConfirmacionCerrarSesion() {
        document.getElementById('logoutConfirm').style.display = 'flex';
    }

    function ocultarConfirmacionCerrarSesion() {
        document.getElementById('logoutConfirm').style.display = 'none';
    }

    async function cerrarSesion() {
        try {
            const token = getToken();

            if (token) {
                await fetch(`${API_URL}/logout`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
            }
        } catch (error) {
            console.warn('No se pudo cerrar sesión en servidor.');
        }

        localStorage.removeItem('token');
        localStorage.removeItem('access_token');
        localStorage.removeItem('user');
        localStorage.removeItem('usuario');

        window.location.href = '/login';
    }

    document.addEventListener('DOMContentLoaded', function () {
        protegerVistaActual();
        aplicarPermisosMenu();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>
</html>
