<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión - Sistema Flores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #063f20 0%, #047857 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 30px 75px rgba(0, 0, 0, .28);
        }

        .login-header {
            background: #063f20;
            color: #ffffff;
            padding: 38px 34px;
            text-align: center;
        }

        .logo-box {
            width: 84px;
            height: 84px;
            border-radius: 24px;
            margin: 0 auto 22px;
            background: rgba(255, 255, 255, .12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .login-header h1 {
            font-weight: 900;
            margin: 0;
            font-size: 30px;
            letter-spacing: .5px;
        }

        .login-header p {
            margin: 8px 0 0;
            color: #d1fae5;
        }

        .login-body {
            padding: 34px;
        }

        .form-label {
            font-weight: 900;
            color: #0f172a;
        }

        .form-control {
            height: 60px;
            border-radius: 16px;
            font-size: 17px;
        }

        .btn-login {
            height: 60px;
            border-radius: 16px;
            background: #047857;
            color: #ffffff;
            font-weight: 900;
            border: 0;
            font-size: 18px;
        }

        .btn-login:hover {
            background: #065f46;
            color: #ffffff;
        }

        .alert-custom {
            border-radius: 16px;
            padding: 16px 18px;
            margin-bottom: 24px;
            display: none;
        }

        .test-box {
            background: #f3f4f6;
            border-radius: 18px;
            padding: 18px;
            margin-top: 24px;
            color: #374151;
            font-size: 14px;
        }

        @media (max-width: 576px) {
            .login-body {
                padding: 26px 22px;
            }

            .login-header {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>
<div class="login-card">
    <div class="login-header">
        <div class="logo-box">
            <i class="bi bi-flower1"></i>
        </div>

        <h1>Sistema Flores</h1>
        <p>Ventas · Compras · POs</p>
    </div>

    <div class="login-body">
        <div class="alert alert-danger alert-custom" id="loginError">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <span id="loginErrorText">Error al iniciar sesión.</span>
        </div>

        <form onsubmit="iniciarSesion(event)">
            <div class="mb-4">
                <label class="form-label">Correo electrónico</label>
                <input type="email"
                       id="email"
                       class="form-control"
                       value=""
                       placeholder="correo@sistema.com"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input type="password"
                       id="password"
                       class="form-control"
                       placeholder="Contraseña"
                       required>
            </div>

            <button type="submit" class="btn btn-login w-100" id="btnLogin">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Iniciar sesión
            </button>
        </form>

        <div class="test-box">
            <strong>Usuarios de prueba:</strong>
            <br>
            <strong>Administrador:</strong> admin@sistema.com / 12345678
            <br>
            <strong>Proveedor:</strong> saul@gmail.com / 12345678
        </div>
    </div>
</div>

<script>
    const API_URL = '/api';

    document.addEventListener('DOMContentLoaded', function () {
        const token = localStorage.getItem('token') || localStorage.getItem('access_token');
        const usuarioRaw = localStorage.getItem('user') || localStorage.getItem('usuario');

        if (token && usuarioRaw) {
            const usuario = JSON.parse(usuarioRaw);
            window.location.href = rutaInicialPorUsuario(usuario);
        }
    });

    function mostrarErrorLogin(mensaje) {
        document.getElementById('loginErrorText').innerText = mensaje || 'Error al iniciar sesión.';
        document.getElementById('loginError').style.display = 'block';
    }

    function ocultarErrorLogin() {
        document.getElementById('loginError').style.display = 'none';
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

    function obtenerRolUsuario(usuario) {
        const rol = usuario?.rol?.nombre
            || usuario?.rol?.name
            || usuario?.role?.nombre
            || usuario?.role?.name
            || '';

        return normalizarRol(rol);
    }

    function rutaInicialPorUsuario(usuario) {
        const rol = obtenerRolUsuario(usuario);

        if (rol === 'proveedor') {
            return '/proveedor-panel';
        }

        if (rol === 'administrador') {
            return '/dashboard';
        }

        if (rol === 'vendedor') {
            return '/dashboard';
        }

        if (rol === 'compras') {
            return '/dashboard';
        }

        return '/dashboard';
    }

    async function iniciarSesion(event) {
        event.preventDefault();

        ocultarErrorLogin();

        const btn = document.getElementById('btnLogin');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Ingresando...';

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        try {
            const response = await fetch(`${API_URL}/login`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    password: password,
                })
            });

            const data = await response.json();

            if (!response.ok || data.success === false) {
                mostrarErrorLogin(data.message || data.error || 'Correo o contraseña incorrectos.');
                return;
            }

            const token = data.token
                || data.access_token
                || data.data?.token
                || data.data?.access_token;

            const usuario = data.user
                || data.usuario
                || data.data?.user
                || data.data?.usuario;

            if (!token || !usuario) {
                mostrarErrorLogin('La respuesta del servidor no contiene los datos de sesión.');
                return;
            }

            localStorage.setItem('token', token);
            localStorage.setItem('access_token', token);
            localStorage.setItem('user', JSON.stringify(usuario));
            localStorage.setItem('usuario', JSON.stringify(usuario));

            window.location.href = rutaInicialPorUsuario(usuario);

        } catch (error) {
            mostrarErrorLogin('Error de conexión con el servidor.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Iniciar sesión';
        }
    }
</script>
</body>
</html>
