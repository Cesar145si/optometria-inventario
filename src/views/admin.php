<?php
// ============================================================
// src/views/admin.php
//
// CAMBIOS respecto a la versión anterior:
//   - Botón "Eliminar usuario" en cada fila (llama a eliminar_usuario.php)
//   - Solo el JS mínimo de Bootstrap + lógica inline de admin
//     (sin fetch de negocio externo, excepto el toggle y el nuevo eliminar)
// ============================================================

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$stmtPermisos = $pdo->query('SELECT id, descripcion FROM permisos ORDER BY id');
$permisosDisponibles = $stmtPermisos->fetchAll();

$stmtUsuarios = $pdo->query("
    SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno,
           u.username, u.activo, r.nombre AS rol, r.id AS rol_id
    FROM usuarios u
    JOIN roles r ON r.id = u.rol_id
    ORDER BY u.created_at DESC
");
$usuarios = $stmtUsuarios->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Usuarios — OptiStock</title>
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
            <li><a href="/optometria-inventario/public/index.php?view=admin" class="active">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container py-5">

    <div class="page-title-row">
        <div>
            <h2 class="page-title"><i class="bi bi-person-fill-gear me-2"></i>Gestión de Usuarios</h2>
            <p class="page-subtitle">Crea, activa/desactiva y elimina usuarios del sistema</p>
        </div>
        <a href="/optometria-inventario/public/index.php?view=catalogs"
           class="btn btn-outline-success btn-sm">
            <i class=""></i> Proveedores y Marcas
        </a>
    </div>

    <div class="row g-4">

        <!-- FORMULARIO NUEVO USUARIO -->
        <div class="col-lg-5">
            <div class="form-card">
                <div class="form-card-header"><h5>Nuevo Usuario</h5></div>
                <div class="form-card-body">

                    <div class="mb-3">
                        <label class="form-label">Nombre <span class="req">*</span></label>
                        <input type="text" id="inputNombre" class="form-control custom-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido Paterno <span class="req">*</span></label>
                        <input type="text" id="inputApaterno" class="form-control custom-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido Materno</label>
                        <input type="text" id="inputAmaterno" class="form-control custom-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario (alias) <span class="req">*</span></label>
                        <input type="text" id="inputAlias" class="form-control custom-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña <span class="req">*</span></label>
                        <div class="input-pass">
                            <input type="password" class="form-control custom-input" id="passInput">
                            <button type="button" class="toggle-pass" onclick="togglePass()">
                                <i class="bi bi-eye" id="iconoOjo"></i>
                            </button>
                        </div>
                        <small class="text-muted">Mínimo 8 caracteres</small>
                    </div>

                    <hr class="divider">
                    <p class="section-label">Permisos de acceso</p>

                    <div class="permisos-grid" id="permisosGrid">
                        <?php
                        $grupos = [
                            'Armazones'  => ['Ver armazones','Editar armazones','Gestionar inventario armazones'],
                            'Inventario' => ['Ver inventario','Editar inventario','Gestionar inmobiliario'],
                            'Reportes'   => ['Ver reportes','Generar reportes'],
                            'Usuarios'   => ['Gestionar usuarios'],
                            'Garantías'  => ['Gestionar garantias'],
                        ];
                        $permisosIdx = array_column($permisosDisponibles, 'id', 'descripcion');

                        foreach ($grupos as $modulo => $lista): ?>
                            <div class="permiso-grupo">
                                <p class="permiso-modulo"><?= htmlspecialchars($modulo) ?></p>
                                <?php foreach ($lista as $desc):
                                    $pid = $permisosIdx[$desc] ?? null;
                                    if ($pid === null) continue;
                                ?>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb"
                                           value="<?= $pid ?>"
                                           data-desc="<?= htmlspecialchars($desc) ?>">
                                    <?= htmlspecialchars($desc) ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="advertenciaPermisos" class="alert alert-warning py-2 mt-3 d-none">
                        No seleccionaste ningún permiso. El usuario no podrá ver ninguna sección.
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-outline-secondary flex-fill" onclick="limpiarFormulario()">Limpiar</button>
                        <button class="btn btn-guardar flex-fill" id="btnGuardar" onclick="guardarUsuario()">Guardar Usuario</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLA DE USUARIOS -->
        <div class="col-lg-7">
            <div class="form-card">
                <div class="form-card-header">
                    <h5>Usuarios Registrados</h5>
                    <span class="badge-count" id="userCount"><?= count($usuarios) ?></span>
                </div>
                <div class="form-card-body p-0">
                    <div class="search-bar-wrap">
                        <input type="text" class="form-control custom-input" id="searchInput"
                               placeholder="🔍  Buscar por nombre o alias…" oninput="filtrarUsuarios()">
                    </div>
                    <div class="table-responsive">
                        <table class="table user-table mb-0">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Alias</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="userTableBody">
                                <?php foreach ($usuarios as $u):
                                    $nombre_completo = trim($u['nombre'] . ' ' . $u['apellido_paterno'] . ' ' . $u['apellido_materno']);
                                    $iniciales = mb_strtoupper(mb_substr($u['nombre'] ?? '', 0, 1) . mb_substr($u['apellido_paterno'] ?? '', 0, 1));
                                    $colores = [
                                        ['bg'=>'#c8e6c9','fg'=>'#2e7d32'],
                                        ['bg'=>'#bbdefb','fg'=>'#1565c0'],
                                        ['bg'=>'#ffe0b2','fg'=>'#e65100'],
                                        ['bg'=>'#f3e5f5','fg'=>'#6a1b9a'],
                                        ['bg'=>'#fce4ec','fg'=>'#c62828'],
                                    ];
                                    $c = $colores[$u['id'] % count($colores)];
                                    $esAdmin = (int)$u['rol_id'] === 1;
                                ?>
                                <tr data-id="<?= $u['id'] ?>">
                                    <td>
                                        <div class="user-cell">
                                            <div class="user-avatar" style="background:<?= $c['bg'] ?>;color:<?= $c['fg'] ?>">
                                                <?= htmlspecialchars($iniciales) ?>
                                            </div>
                                            <p class="user-name"><?= htmlspecialchars($nombre_completo) ?></p>
                                        </div>
                                    </td>
                                    <td><span class="user-alias"><?= htmlspecialchars($u['username']) ?></span></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($u['rol']) ?></span></td>
                                    <td>
                                        <span class="estado-badge <?= $u['activo'] ? 'activo' : 'inactivo' ?>">
                                            <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns d-flex gap-1">
                                            <?php if (!$esAdmin): ?>
                                            <button class="btn-accion" title="<?= $u['activo'] ? 'Desactivar' : 'Activar' ?>"
                                                onclick="toggleUsuario(this, <?= $u['id'] ?>, <?= $u['activo'] ?>)">
                                                <?= $u['activo'] ? '🚫' : '✅' ?>
                                            </button>
                                            <button class="btn-accion eliminar" title="Eliminar usuario"
                                                onclick="eliminarUsuario(this, <?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($nombre_completo)) ?>')">
                                                🗑️
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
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

async function guardarUsuario() {
    const nombre   = document.getElementById('inputNombre').value.trim();
    const apaterno = document.getElementById('inputApaterno').value.trim();
    const amaterno = document.getElementById('inputAmaterno').value.trim();
    const alias    = document.getElementById('inputAlias').value.trim();
    const password = document.getElementById('passInput').value;
    const adv      = document.getElementById('advertenciaPermisos');

    if (!nombre || !apaterno || !alias || !password) { showToast('Completa todos los campos obligatorios'); return; }
    if (password.length < 8) { showToast('La contraseña debe tener al menos 8 caracteres'); return; }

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
    ['inputNombre','inputApaterno','inputAmaterno','inputAlias','passInput'].forEach(id => { document.getElementById(id).value = ''; });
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
</body>
</html>