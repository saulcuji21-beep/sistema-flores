@extends('layouts.app')

@section('title', 'Configuración')
@section('subtitle', 'Ajustes generales del sistema')

@section('content')
<style>
    .page-title {
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.5px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .config-card {
        border: 0;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .config-header {
        padding: 24px 26px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }

    .config-title-box {
        display: flex;
        gap: 14px;
        align-items: center;
    }

    .config-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        color: #047857;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .config-title-box h4 {
        margin: 0;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.4px;
    }

    .config-title-box p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .config-body {
        padding: 26px;
    }

    .section-box {
        border: 1px solid #e5e7eb;
        border-radius: 22px;
        padding: 20px;
        background: #f8fafc;
        margin-bottom: 22px;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: #047857;
    }

    .section-subtitle {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .form-label {
        font-weight: 800;
        color: #334155;
        font-size: 13px;
    }

    .logo-preview-box {
        width: 150px;
        height: 150px;
        border-radius: 24px;
        border: 1px dashed #94a3b8;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .logo-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
    }

    .logo-preview-placeholder {
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    .logo-preview-placeholder i {
        font-size: 36px;
        display: block;
        color: #047857;
        margin-bottom: 6px;
    }

    .preview-card {
        border: 0;
        border-radius: 22px;
        background: linear-gradient(135deg, #043b1e 0%, #065f2c 100%);
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        padding: 24px;
        height: 100%;
    }

    .preview-logo {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: rgba(255,255,255,0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 16px;
        overflow: hidden;
    }

    .preview-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .preview-card h4 {
        font-weight: 900;
        margin-bottom: 6px;
    }

    .preview-card p {
        margin-bottom: 6px;
        color: #d1fae5;
        font-size: 14px;
    }

    .preview-line {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        font-size: 14px;
        color: #ecfdf5;
    }

    .config-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 8px;
    }

    @media (max-width: 768px) {
        .config-body {
            padding: 18px;
        }

        .config-header {
            padding: 20px;
        }

        .logo-preview-box {
            width: 120px;
            height: 120px;
        }

        .config-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="page-title mb-1">Configuración</h2>
        <p class="page-subtitle mb-0">
            Administra la información general que se mostrará en el sistema y reportes.
        </p>
    </div>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <button type="button" class="btn btn-outline-success" onclick="cargarConfiguracion()">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Actualizar
        </button>

        <button type="button" class="btn btn-success" onclick="guardarConfiguracion()">
            <i class="bi bi-save me-1"></i>
            Guardar cambios
        </button>
    </div>
</div>

<div class="config-card">
    <div class="config-header">
        <div class="config-title-box">
            <div class="config-icon">
                <i class="bi bi-gear-fill"></i>
            </div>

            <div>
                <h4>Ajustes del sistema</h4>
                <p>Configura datos de la empresa, contacto, logo y preferencias generales.</p>
            </div>
        </div>

        <span class="badge bg-success rounded-pill px-3 py-2">
            <i class="bi bi-check-circle me-1"></i>
            Configuración activa
        </span>
    </div>

    <div class="config-body">
        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="section-box">
                    <h5 class="section-title">
                        <i class="bi bi-building"></i>
                        Datos de la empresa
                    </h5>
                    <p class="section-subtitle">
                        Esta información aparecerá en el sistema, paneles y documentos PDF.
                    </p>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nombre del sistema</label>
                            <input type="text" id="nombre_sistema" class="form-control"
                                   placeholder="Sistema Flores">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nombre de la empresa</label>
                            <input type="text" id="nombre_empresa" class="form-control"
                                   placeholder="Ejemplo: Flor Export S.A.">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">RUC / Identificación</label>
                            <input type="text" id="ruc" class="form-control"
                                   placeholder="0999999999001">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Representante</label>
                            <input type="text" id="representante" class="form-control"
                                   placeholder="Nombre del representante">
                        </div>
                    </div>
                </div>

                <div class="section-box">
                    <h5 class="section-title">
                        <i class="bi bi-telephone"></i>
                        Datos de contacto
                    </h5>
                    <p class="section-subtitle">
                        Información visible para clientes, proveedores y reportes.
                    </p>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" id="email" class="form-control"
                                   placeholder="correo@empresa.com">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" id="telefono" class="form-control"
                                   placeholder="0999999999">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" id="ciudad" class="form-control"
                                   placeholder="Latacunga">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">País</label>
                            <input type="text" id="pais" class="form-control"
                                   placeholder="Ecuador">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Dirección</label>
                            <textarea id="direccion" class="form-control" rows="2"
                                      placeholder="Dirección completa de la empresa"></textarea>
                        </div>
                    </div>
                </div>

                <div class="section-box">
                    <h5 class="section-title">
                        <i class="bi bi-sliders"></i>
                        Preferencias generales
                    </h5>
                    <p class="section-subtitle">
                        Ajustes visuales y de formato para el sistema.
                    </p>

                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                            <label class="form-label">Moneda</label>
                            <select id="moneda" class="form-select">
                                <option value="USD">USD - Dólar</option>
                                <option value="EUR">EUR - Euro</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <label class="form-label">Símbolo de moneda</label>
                            <input type="text" id="simbolo_moneda" class="form-control"
                                   placeholder="$">
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <label class="form-label">Formato de fecha</label>
                            <select id="formato_fecha" class="form-select">
                                <option value="dd/mm/yyyy">dd/mm/yyyy</option>
                                <option value="yyyy-mm-dd">yyyy-mm-dd</option>
                                <option value="mm/dd/yyyy">mm/dd/yyyy</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="config-actions">
                    <button type="button" class="btn btn-outline-secondary" onclick="restaurarValores()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Restaurar
                    </button>

                    <button type="button" class="btn btn-success" onclick="guardarConfiguracion()">
                        <i class="bi bi-save me-1"></i>
                        Guardar configuración
                    </button>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="section-box">
                    <h5 class="section-title">
                        <i class="bi bi-image"></i>
                        Logo del sistema
                    </h5>
                    <p class="section-subtitle">
                        Sube un logo para mostrarlo en documentos y vista previa.
                    </p>

                    <div class="logo-preview-box" id="logoPreviewBox">
                        <div class="logo-preview-placeholder">
                            <i class="bi bi-flower1"></i>
                            Sin logo
                        </div>
                    </div>

                    <input type="file"
                           id="logo"
                           class="form-control"
                           accept="image/*"
                           onchange="previsualizarLogo()">

                    <small class="text-muted d-block mt-2">
                        Recomendado: PNG o JPG con fondo transparente.
                    </small>
                </div>

                <div class="preview-card">
                    <div class="preview-logo" id="previewLogoEmpresa">
                        <i class="bi bi-flower1"></i>
                    </div>

                    <h4 id="previewNombreSistema">Sistema Flores</h4>
                    <p id="previewNombreEmpresa">Nombre de la empresa</p>

                    <div class="preview-line">
                        <i class="bi bi-envelope"></i>
                        <span id="previewEmail">correo@empresa.com</span>
                    </div>

                    <div class="preview-line">
                        <i class="bi bi-telephone"></i>
                        <span id="previewTelefono">0999999999</span>
                    </div>

                    <div class="preview-line">
                        <i class="bi bi-geo-alt"></i>
                        <span id="previewUbicacion">Ciudad, País</span>
                    </div>

                    <hr style="border-color: rgba(255,255,255,.25);">

                    <small>
                        Vista previa de cómo podría mostrarse la información en reportes y documentos.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let configuracionActual = null;
let logoBase64 = null;

document.addEventListener('DOMContentLoaded', function () {
    bloquearPaginaSiNoTienePermiso('ver_configuracion');
    cargarConfiguracion();
});

function headersJson() {
    return {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

async function cargarConfiguracion() {
    try {
        const response = await fetch(`${API_URL}/configuracion`, {
            headers: headersJson()
        });

        const data = await response.json();

        if (response.ok && data.success && data.data) {
            configuracionActual = data.data;
            llenarFormulario(data.data);
        } else {
            configuracionActual = valoresPorDefecto();
            llenarFormulario(configuracionActual);
        }

        actualizarVistaPrevia();

    } catch (error) {
        configuracionActual = valoresPorDefecto();
        llenarFormulario(configuracionActual);
        actualizarVistaPrevia();
        mostrarAdvertencia('No se pudo cargar la configuración. Se muestran valores por defecto.');
    }
}

function valoresPorDefecto() {
    return {
        nombre_sistema: 'Sistema Flores',
        nombre_empresa: 'Flor Export S.A.',
        ruc: '',
        representante: '',
        email: 'correo@empresa.com',
        telefono: '0999999999',
        ciudad: 'Latacunga',
        pais: 'Ecuador',
        direccion: '',
        moneda: 'USD',
        simbolo_moneda: '$',
        formato_fecha: 'dd/mm/yyyy',
        logo_url: null
    };
}

function llenarFormulario(data) {
    document.getElementById('nombre_sistema').value = data.nombre_sistema ?? '';
    document.getElementById('nombre_empresa').value = data.nombre_empresa ?? '';
    document.getElementById('ruc').value = data.ruc ?? '';
    document.getElementById('representante').value = data.representante ?? '';
    document.getElementById('email').value = data.email ?? '';
    document.getElementById('telefono').value = data.telefono ?? '';
    document.getElementById('ciudad').value = data.ciudad ?? '';
    document.getElementById('pais').value = data.pais ?? '';
    document.getElementById('direccion').value = data.direccion ?? '';
    document.getElementById('moneda').value = data.moneda ?? 'USD';
    document.getElementById('simbolo_moneda').value = data.simbolo_moneda ?? '$';
    document.getElementById('formato_fecha').value = data.formato_fecha ?? 'dd/mm/yyyy';

    if (data.logo_url) {
        mostrarLogo(data.logo_url);
    }
}

function obtenerDatosFormulario() {
    return {
        nombre_sistema: document.getElementById('nombre_sistema').value,
        nombre_empresa: document.getElementById('nombre_empresa').value,
        ruc: document.getElementById('ruc').value,
        representante: document.getElementById('representante').value,
        email: document.getElementById('email').value,
        telefono: document.getElementById('telefono').value,
        ciudad: document.getElementById('ciudad').value,
        pais: document.getElementById('pais').value,
        direccion: document.getElementById('direccion').value,
        moneda: document.getElementById('moneda').value,
        simbolo_moneda: document.getElementById('simbolo_moneda').value,
        formato_fecha: document.getElementById('formato_fecha').value,
        logo_base64: logoBase64
    };
}

async function guardarConfiguracion() {
    if (!tienePermiso('editar_configuracion')) {
        mostrarError('No tienes permiso para editar configuración.');
        return;
    }

    const payload = obtenerDatosFormulario();

    try {
        const response = await fetch(`${API_URL}/configuracion`, {
            method: 'POST',
            headers: headersJson(),
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            if (data.errors) {
                mostrarError(Object.values(data.errors).flat().join('\n'));
            } else {
                mostrarError(data.message || 'No se pudo guardar la configuración.');
            }
            return;
        }

        configuracionActual = data.data;
        logoBase64 = null;

        mostrarToast('Configuración guardada correctamente.', 'success');

        if (data.data) {
            llenarFormulario(data.data);
        }

        actualizarVistaPrevia();

    } catch (error) {
        mostrarError('Error de conexión al guardar configuración.');
    }
}

function restaurarValores() {
    llenarFormulario(configuracionActual ?? valoresPorDefecto());
    logoBase64 = null;
    actualizarVistaPrevia();
    mostrarToast('Valores restaurados.', 'success');
}

function previsualizarLogo() {
    const input = document.getElementById('logo');
    const archivo = input.files[0];

    if (!archivo) {
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        logoBase64 = event.target.result;
        mostrarLogo(event.target.result);
        actualizarVistaPrevia();
    };

    reader.readAsDataURL(archivo);
}

function mostrarLogo(url) {
    const box = document.getElementById('logoPreviewBox');
    const preview = document.getElementById('previewLogoEmpresa');

    box.innerHTML = `
        <img src="${url}" alt="Logo del sistema">
    `;

    preview.innerHTML = `
        <img src="${url}" alt="Logo">
    `;
}

function actualizarVistaPrevia() {
    const nombreSistema = document.getElementById('nombre_sistema').value || 'Sistema Flores';
    const nombreEmpresa = document.getElementById('nombre_empresa').value || 'Nombre de la empresa';
    const email = document.getElementById('email').value || 'correo@empresa.com';
    const telefono = document.getElementById('telefono').value || '0999999999';
    const ciudad = document.getElementById('ciudad').value || 'Ciudad';
    const pais = document.getElementById('pais').value || 'País';

    document.getElementById('previewNombreSistema').innerText = nombreSistema;
    document.getElementById('previewNombreEmpresa').innerText = nombreEmpresa;
    document.getElementById('previewEmail').innerText = email;
    document.getElementById('previewTelefono').innerText = telefono;
    document.getElementById('previewUbicacion').innerText = `${ciudad}, ${pais}`;
}

[
    'nombre_sistema',
    'nombre_empresa',
    'email',
    'telefono',
    'ciudad',
    'pais'
].forEach(id => {
    document.addEventListener('input', function (event) {
        if (event.target && event.target.id === id) {
            actualizarVistaPrevia();
        }
    });
});
</script>
@endsection
