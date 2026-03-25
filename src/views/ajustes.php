<?php

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}
// Panel de administración: exclusivo para rol admin (rol_id = 1)
if ((int)($_SESSION['rol'] ?? 0) !== 1) {
    http_response_code(403);
    require_once __DIR__ . '/errores/403.php';
    exit;
}

if ($_POST["autosave"]) {
    $settingsFile = __DIR__ . '/settings.php';

    $phpContent  = "<?php\n";
    $phpContent .= "\$autosaveInterval = '" . $_POST["autosave"] . "';\n?>";

    file_put_contents($settingsFile, $phpContent);
}

include __DIR__ . '/../../src/views/settings.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajustes</title>
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap.min.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap-icons.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/administrador.css">
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <div class="header-logo">
        <a href="/optometria-inventario/public/index.php?view=inventario">
            <img src="/optometria-inventario/public/assets/img/Logo.png" alt="Logo" class="logo-img">
            <span class="logo-text">Clínica Optometría</span>
        </a>
    </div>
    <button class="hamburger" id="menuToggle" aria-label="Abrir menú">
        <span></span><span></span><span></span>
    </button>
    <nav class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="/optometria-inventario/public/index.php?view=inventario">Inventario de Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario de Equipos</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=ajustes" class="active">Configuración</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container py-5">

    <div class="page-title-row">
        
    </div>

    <div class="row g-4">
        <?php if ($_POST["autosave"]): ?>
            <div id="alert-respaldo" 
                style="position: fixed; top: 70px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 420px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center;"
                class="alert alert-success alert-dismissible fade show py-2 px-3" 
                role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> ¡Configuración guardada!
                <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert" style="position: relative; top: auto; right: auto;"></button>
            </div>
        <?php endif; ?>
        <div class="col-lg-12">
            <h2 class="page-title"><i class="bi bi-gear me-2"></i>Configuración</h2>
            <p></p>
                <div class="form-card">
                    <div class="form-card-header"><h5>Autoguardado</h5></div>
                    <div class="form-card-body">
                        <form method=POST>
                            <label for=autosave>Días entre guardado automatico:</label>
                            <input id=autosave name=autosave type=number min=1 max=365 value=<?php echo($autosaveInterval) ?>>
                            <br>
                            <button class="btn btn-outline-secondary" value=ajustes name=view>Guardar</button>
                        </form>
                    </div>
            </div>
        </div>

    </div>
</div>

<div class="toast-notif" id="toast"></div>

<script src="/optometria-inventario/public/assets/js/bootstrap.bundle.min.js"></script>
<script>
// Menú hamburguesa
const toggle = document.getElementById('menuToggle');
const menu   = document.getElementById('mobileMenu');
toggle.addEventListener('click', e => { e.stopPropagation(); menu.classList.toggle('show'); toggle.classList.toggle('open'); });
document.addEventListener('click', e => {
    if (!toggle.contains(e.target) && !menu.contains(e.target)) { menu.classList.remove('show'); toggle.classList.remove('open'); }
});

function togglePass() {
    const input = document.getElementById('passInput');
    const icono = document.getElementById('iconoOjo');
    if (input.type === 'password') {
        input.type = 'text';
        icono.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icono.className = 'bi bi-eye';
    }
}

// ── Validaciones de formulario ──────────────────────────────

// Permite solo letras (incluyendo tildes y ñ) y espacios.
// Bloquea la escritura de números y caracteres inválidos en tiempo real.
function soloLetras(input, errId) {
    // Eliminar cualquier caracter que no sea letra o espacio mientras escribe
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const val = input.value.trim();
    const err = document.getElementById(errId);
    if (val.length > 0 && (val.length < 3 || val.length > 30)) {
        input.classList.add('is-invalid');
        err.classList.remove('d-none');
    } else {
        input.classList.remove('is-invalid');
        err.classList.add('d-none');
    }
}

function validarAlias(input) {
    // Eliminar caracteres no permitidos en tiempo real
    input.value = input.value.replace(/[^a-zA-Z0-9_]/g, '');
    const err = document.getElementById('errAlias');
    if (input.value.length > 0 && (input.value.length < 3 || input.value.length > 20)) {
        input.classList.add('is-invalid');
        err.classList.remove('d-none');
    } else {
        input.classList.remove('is-invalid');
        err.classList.add('d-none');
    }
}

function validarCampoLetras(val, min, max) {
    return /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(val) && val.length >= min && val.length <= max;
}

function marcarError(inputId, errId) {
    document.getElementById(inputId).classList.add('is-invalid');
    document.getElementById(errId).classList.remove('d-none');
}

async function guardarUsuario() {
    const nombre   = document.getElementById('inputNombre').value.trim();
    const apaterno = document.getElementById('inputApaterno').value.trim();
    const amaterno = document.getElementById('inputAmaterno').value.trim();
    const alias    = document.getElementById('inputAlias').value.trim();
    const password = document.getElementById('passInput').value;
    const adv      = document.getElementById('advertenciaPermisos');

    // Validar nombre
    if (!validarCampoLetras(nombre, 3, 30)) {
        marcarError('inputNombre', 'errNombre'); showToast('❌ El nombre solo acepta letras (3–30 caracteres)'); return;
    }
    // Validar apellido paterno
    if (!validarCampoLetras(apaterno, 3, 30)) {
        marcarError('inputApaterno', 'errApaterno'); showToast('❌ El apellido paterno solo acepta letras (3–30 caracteres)'); return;
    }
    // Apellido materno es opcional pero si se llena debe ser válido
    if (amaterno && !validarCampoLetras(amaterno, 3, 30)) {
        marcarError('inputAmaterno', 'errAmaterno'); showToast('❌ El apellido materno solo acepta letras (3–30 si se llena)'); return;
    }
    // Validar alias
    if (!/^[a-zA-Z0-9_]{3,20}$/.test(alias)) {
        marcarError('inputAlias', 'errAlias'); showToast('❌ El usuario solo acepta letras, números y _ (3–20 caracteres)'); return;
    }
    // Validar contraseña
    if (!/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,16}$/.test(password)) {
        document.getElementById('passInput').classList.add('is-invalid');
        document.getElementById('errPass').classList.remove('d-none');
        showToast('❌ La contraseña debe tener 8–16 caracteres, al menos una letra y un número'); return;
    }
    document.getElementById('passInput').classList.remove('is-invalid');
    document.getElementById('errPass').classList.add('d-none');
    if (!nombre || !apaterno || !alias || !password) { showToast('Completa todos los campos obligatorios'); return; }

    const checks = document.querySelectorAll('.perm-cb:checked');
    if (checks.length === 0) { adv.classList.remove('d-none'); return; }
    adv.classList.add('d-none');

    const fd = new FormData();
    fd.append('nombre',           nombre);
    fd.append('apellido_paterno', apaterno);
    fd.append('apellido_materno', amaterno);
    fd.append('username',         alias);
    fd.append('password',         password);
    checks.forEach(cb => fd.append('permisos[]', cb.value));

    const btn = document.getElementById('btnGuardar');
    btn.disabled = true; btn.textContent = 'Guardando…';

    try {
        const res  = await fetch('/optometria-inventario/public/index.php?view=guardar_usuario', { method:'POST', body:fd });
        const data = await res.json();
        if (data.ok) { showToast('✅ ' + data.msg); agregarFilaTabla(data.usuario); limpiarFormulario(); }
        else showToast('❌ ' + data.msg);
    } catch { showToast('❌ Error de conexión'); }
    finally { btn.disabled = false; btn.textContent = 'Guardar Usuario'; }
}

function agregarFilaTabla(u) {
    const colores = [{bg:'#c8e6c9',fg:'#2e7d32'},{bg:'#bbdefb',fg:'#1565c0'},{bg:'#ffe0b2',fg:'#e65100'},{bg:'#f3e5f5',fg:'#6a1b9a'},{bg:'#fce4ec',fg:'#c62828'}];
    const c = colores[u.id % colores.length];
    const iniciales = u.nombre.split(' ').map(p => p[0]).slice(0,2).join('').toUpperCase();
    const tbody = document.getElementById('userTableBody');
    const tr = document.createElement('tr');
    tr.dataset.id = u.id;
    tr.innerHTML = `
        <td><div class="user-cell">
            <div class="user-avatar" style="background:${c.bg};color:${c.fg}">${iniciales}</div>
            <p class="user-name">${u.nombre}</p>
        </div></td>
        <td><span class="user-alias">${u.alias}</span></td>
        <td><span class="badge bg-secondary">invitado</span></td>
        <td><span class="estado-badge activo">Activo</span></td>
        <td><div class="action-btns d-flex gap-1">
            <button class="btn-accion" onclick="toggleUsuario(this,${u.id},1)">🚫</button>
            <button class="btn-accion eliminar" onclick="eliminarUsuario(this,${u.id},'${u.nombre}')">🗑️</button>
        </div></td>`;
    tbody.insertBefore(tr, tbody.firstChild);
    actualizarConteo();
}

async function toggleUsuario(btn, id, estadoActual) {
    const nuevoEstado = estadoActual ? 0 : 1;
    if (!confirm(`¿${nuevoEstado ? 'Activar' : 'Desactivar'} este usuario?`)) return;
    const fd = new FormData();
    fd.append('id', id); fd.append('activo', nuevoEstado);
    try {
        const res  = await fetch('/optometria-inventario/public/index.php?view=toggle_usuario', { method:'POST', body:fd });
        const data = await res.json();
        if (data.ok) {
            const tr    = btn.closest('tr');
            const badge = tr.querySelector('.estado-badge');
            badge.className  = 'estado-badge ' + (nuevoEstado ? 'activo' : 'inactivo');
            badge.textContent = nuevoEstado ? 'Activo' : 'Inactivo';
            btn.textContent   = nuevoEstado ? '🚫' : '✅';
            btn.setAttribute('onclick', `toggleUsuario(this,${id},${nuevoEstado})`);
            showToast(' Usuario ' + (nuevoEstado ? 'activado' : 'desactivado'));
        } else showToast('❌ ' + data.msg);
    } catch { showToast('❌ Error de conexión'); }
}

async function eliminarUsuario(btn, id, nombre) {
    if (!confirm(`¿Eliminar permanentemente al usuario "${nombre}"? Esta acción no se puede deshacer.`)) return;
    const fd = new FormData();
    fd.append('id', id);
    try {
        const res  = await fetch('/optometria-inventario/public/index.php?view=eliminar_usuario', { method:'POST', body:fd });
        const data = await res.json();
        if (data.ok) {
            btn.closest('tr').remove();
            actualizarConteo();
            showToast(' Usuario eliminado.');
        } else showToast(' ' + data.msg);
    } catch { showToast(' Error de conexión'); }
}

function actualizarConteo() {
    document.getElementById('userCount').textContent = document.querySelectorAll('#userTableBody tr').length;
}
function limpiarFormulario() {
    ['inputNombre','inputApaterno','inputAmaterno','inputAlias','passInput'].forEach(id => {
        const el = document.getElementById(id);
        el.value = '';
        el.classList.remove('is-invalid');
    });
    ['errNombre','errApaterno','errAmaterno','errAlias','errPass'].forEach(id => {
        document.getElementById(id).classList.add('d-none');
    });
    document.querySelectorAll('.perm-cb').forEach(cb => { cb.checked = false; });
    document.getElementById('advertenciaPermisos').classList.add('d-none');
}
function filtrarUsuarios() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#userTableBody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg; t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3500);
}
</script>
<script>
  setTimeout(() => {
    const a = document.getElementById('alert-respaldo');
    if (a) bootstrap.Alert.getOrCreateInstance(a).close();
  }, 4000);
</script>
</body>
</html>