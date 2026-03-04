<?php


if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// ── Cargar permisos disponibles desde BD ─────────────────────────────────────
$stmtPermisos = $pdo->query("SELECT id, descripcion FROM permisos ORDER BY id");
$permisosDisponibles = $stmtPermisos->fetchAll();

// ── Cargar usuarios registrados desde BD ─────────────────────────────────────
$stmtUsuarios = $pdo->query("
    SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.username, u.activo, r.nombre AS rol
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
<title>Gestión de Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/d4435a1b16.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/administrador.css">
<style>
/* ── Hamburguesa: estilos garantizados ── */
.site-header{position:relative}
.hamburger{display:flex;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:6px;z-index:1001}
.hamburger span{display:block;width:24px;height:2px;background:currentColor;transition:transform .3s,opacity .3s}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.mobile-menu{display:none;position:absolute;top:100%;right:0;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.15);border-radius:8px;min-width:200px;z-index:1000}
.mobile-menu.show{display:block}
.mobile-menu ul{list-style:none;margin:0;padding:8px 0}
.mobile-menu ul li a{display:block;padding:10px 20px;color:#333;text-decoration:none;font-size:.95rem;transition:background .2s}
.mobile-menu ul li a:hover{background:#f5f5f5}
</style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <div class="header-logo">
        <a href="/optometria-inventario/public/index.php?view=inventario">
            <img src="/optometria-inventario/public/assets/img/Logo.png" alt="Logo Clínica" class="logo-img">
            <span class="logo-text">Clínica Optometría</span>
        </a>
    </div>
    <button class="hamburger" id="menuToggle" aria-label="Abrir menú">
        <span></span><span></span><span></span>
    </button>
    <nav class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="/optometria-inventario/public/index.php?view=inventario">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin" class="active">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container py-5">

    <div class="page-title-row">
        <div>
            <h2 class="page-title">Gestión de Usuarios</h2>
            <p class="page-subtitle">Crea nuevos usuarios y configura sus permisos de acceso</p>
        </div>
    </div>

    <div class="row g-4">

        <!-- FORMULARIO NUEVO USUARIO -->
        <div class="col-lg-5">
            <div class="form-card">
                <div class="form-card-header"><h5>Nuevo Usuario</h5></div>
                <div class="form-card-body">

                    <p class="section-label">Datos del usuario</p>

                    <div class="mb-3">
                        <label class="form-label">Nombre <span class="req">*</span></label>
                        <input type="text" id="inputNombre" class="form-control custom-input" placeholder="Ej. María">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido Paterno <span class="req">*</span></label>
                        <input type="text" id="inputApaterno" class="form-control custom-input" placeholder="Ej. González">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido Materno</label>
                        <input type="text" id="inputAmaterno" class="form-control custom-input" placeholder="Ej. López">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alías (username) <span class="req">*</span></label>
                        <input type="text" id="inputAlias" class="form-control custom-input" placeholder="Ej. mgonzalez">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña <span class="req">*</span></label>
                        <div class="input-pass">
                            <input type="password" class="form-control custom-input" id="passInput">
                            <button type="button" class="toggle-pass" onclick="togglePass()">
                                <svg id="iconoOjoAbierto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg id="iconoOjoCerrado" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <small class="text-muted">Mínimo 8 caracteres</small>
                    </div>

                    <hr class="divider">
                    <p class="section-label">Permisos de acceso</p>

                    <!-- Permisos generados desde BD -->
                    <div class="permisos-grid" id="permisosGrid">
                        <?php
                        // Agrupar los permisos por módulo para mostrarlos igual que el diseño original
                        $grupos = [
                            'Armazones'  => ['ver_armazones','editar_armazones'],
                            'Inventario' => ['ver_inventario','editar_inventario'],
                            'Reportes'   => ['ver_reportes'],
                            'Usuarios'   => ['gestionar_usuarios'],
                            'Garantías'  => ['gestionar_garantias'],
                        ];
                        $etiquetas = [
                            'ver_armazones'      => 'Ver armazones',
                            'editar_armazones'   => 'Editar armazones',
                            'ver_inventario'     => 'Ver inventario',
                            'editar_inventario'  => 'Editar inventario',
                            'ver_reportes'       => 'Ver reportes',
                            'gestionar_usuarios' => 'Gestionar usuarios',
                            'gestionar_garantias'=> 'Gestionar garantías',
                        ];
                        // Indexar permisos de BD por descripcion → id
                        $permisosIdx = [];
                        foreach ($permisosDisponibles as $p) {
                            $permisosIdx[$p['descripcion']] = $p['id'];
                        }

                        foreach ($grupos as $modulo => $lista): ?>
                            <div class="permiso-grupo">
                                <p class="permiso-modulo"><?= htmlspecialchars($modulo) ?></p>
                                <?php foreach ($lista as $desc):
                                    $pid = $permisosIdx[$desc] ?? null;
                                    if ($pid === null) continue; // permiso no seedeado aún
                                ?>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb"
                                           name="permisos[]"
                                           value="<?= $pid ?>"
                                           data-desc="<?= htmlspecialchars($desc) ?>">
                                    <?= htmlspecialchars($etiquetas[$desc] ?? $desc) ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div id="advertenciaPermisos" class="alert alert-warning py-2 mt-3 d-none" role="alert">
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
                            placeholder="🔍  Buscar por nombre o alías..." oninput="filtrarUsuarios()">
                    </div>
                    <div class="table-responsive">
                        <table class="table user-table mb-0">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Alías</th>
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
                                    $estadoClass = $u['activo'] ? 'activo' : 'inactivo';
                                    $estadoLabel = $u['activo'] ? 'Activo' : 'Inactivo';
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
                                    <td><span class="estado-badge <?= $estadoClass ?>"><?= $estadoLabel ?></span></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn-accion eliminar" title="Desactivar"
                                                onclick="toggleUsuario(this, <?= $u['id'] ?>, <?= $u['activo'] ?>)">
                                                <?= $u['activo'] ? '🚫' : '✅' ?>
                                            </button>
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

<script>
// ── Menú hamburguesa ─────────────────────────────────────────────────────────
const toggle = document.getElementById("menuToggle");
const menu   = document.getElementById("mobileMenu");
toggle.addEventListener("click", (e) => {
    e.stopPropagation();
    menu.classList.toggle("show");
    toggle.classList.toggle("open");
});
document.addEventListener("click", (e) => {
    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove("show");
        toggle.classList.remove("open");
    }
});

// ── Toggle contraseña ────────────────────────────────────────────────────────
function togglePass() {
    const input      = document.getElementById("passInput");
    const ojoAbierto = document.getElementById("iconoOjoAbierto");
    const ojoCerrado = document.getElementById("iconoOjoCerrado");
    if (input.type === "password") {
        input.type = "text";
        ojoAbierto.style.display = "none";
        ojoCerrado.style.display = "block";
    } else {
        input.type = "password";
        ojoAbierto.style.display = "block";
        ojoCerrado.style.display = "none";
    }
}

// ── Guardar usuario (fetch → guardar_usuario.php) ─────────────────────────────
async function guardarUsuario() {
    const nombre    = document.getElementById("inputNombre").value.trim();
    const apaterno  = document.getElementById("inputApaterno").value.trim();
    const amaterno  = document.getElementById("inputAmaterno").value.trim();
    const alias     = document.getElementById("inputAlias").value.trim();
    const password  = document.getElementById("passInput").value.trim();

    if (!nombre || !apaterno || !alias || !password) {
        showToast(" Completa todos los campos obligatorios");
        return;
    }
    if (password.length < 8) {
        showToast(" La contraseña debe tener al menos 8 caracteres");
        return;
    }

    const checks = document.querySelectorAll(".perm-cb:checked");
    const adv    = document.getElementById("advertenciaPermisos");

    if (checks.length === 0) {
        adv.classList.remove("d-none");
        return;
    }
    adv.classList.add("d-none");
    // Construir FormData
    const fd = new FormData();
    fd.append("nombre",           nombre);
    fd.append("apellido_paterno", apaterno);
    fd.append("apellido_materno", amaterno);
    fd.append("username",         alias);
    fd.append("password",         password);
    checks.forEach(cb => fd.append("permisos[]", cb.value));

    const btn = document.getElementById("btnGuardar");
    btn.disabled = true;
    btn.textContent = "Guardando…";

    try {
        const res  = await fetch("/optometria-inventario/public/index.php?view=guardar_usuario", {
            method: "POST",
            body: fd
        });
        const data = await res.json();

        if (data.ok) {
            showToast("✅ " + data.msg);
            agregarFilaTabla(data.usuario);
            limpiarFormulario();
        } else {
            showToast("❌ " + data.msg);
        }
    } catch(e) {
        showToast("❌ Error de conexión");
    } finally {
        btn.disabled = false;
        btn.textContent = "Guardar Usuario";
    }
}

// ── Agregar fila en tabla sin recargar ────────────────────────────────────────
function agregarFilaTabla(u) {
    const colores = [
        {bg:"#c8e6c9",fg:"#2e7d32"},{bg:"#bbdefb",fg:"#1565c0"},
        {bg:"#ffe0b2",fg:"#e65100"},{bg:"#f3e5f5",fg:"#6a1b9a"},{bg:"#fce4ec",fg:"#c62828"}
    ];
    const c = colores[u.id % colores.length];
    const iniciales = u.nombre.split(" ").map(p => p[0]).slice(0,2).join("").toUpperCase();
    const tbody = document.getElementById("userTableBody");
    const tr = document.createElement("tr");
    tr.dataset.id = u.id;
    tr.innerHTML = `
        <td><div class="user-cell">
            <div class="user-avatar" style="background:${c.bg};color:${c.fg}">${iniciales}</div>
            <p class="user-name">${u.nombre}</p>
        </div></td>
        <td><span class="user-alias">${u.alias}</span></td>
        <td><span class="badge bg-secondary">invitado</span></td>
        <td><span class="estado-badge activo">Activo</span></td>
        <td><div class="action-btns">
            <button class="btn-accion eliminar" title="Desactivar"
                onclick="toggleUsuario(this, ${u.id}, 1)">🚫</button>
        </div></td>`;
    tbody.insertBefore(tr, tbody.firstChild);
    actualizarConteo();
}

// ── Activar / Desactivar usuario ─────────────────────────────────────────────
async function toggleUsuario(btn, id, estadoActual) {
    const nuevoEstado = estadoActual ? 0 : 1;
    const accion      = nuevoEstado ? "activar" : "desactivar";

    if (!confirm(`¿Seguro que quieres ${accion} este usuario?`)) return;

    try {
        const fd = new FormData();
        fd.append("id",     id);
        fd.append("activo", nuevoEstado);
        const res  = await fetch("/optometria-inventario/public/index.php?view=toggle_usuario", {
            method: "POST",
            body: fd
        });
        const data = await res.json();
        if (data.ok) {
            const tr = btn.closest("tr");
            const badge = tr.querySelector(".estado-badge");
            badge.className = "estado-badge " + (nuevoEstado ? "activo" : "inactivo");
            badge.textContent = nuevoEstado ? "Activo" : "Inactivo";
            btn.textContent = nuevoEstado ? "🚫" : "✅";
            btn.setAttribute("onclick", `toggleUsuario(this, ${id}, ${nuevoEstado})`);
            showToast("✅ Usuario " + (nuevoEstado ? "activado" : "desactivado"));
        } else {
            showToast("No se le dieron permisos al invitado" );
        }
    } catch(e) {
        showToast("❌ Error de conexión");
    }
}

function actualizarConteo() {
    document.getElementById("userCount").textContent = document.querySelectorAll("#userTableBody tr").length;
}
function limpiarFormulario() {
    ["inputNombre","inputApaterno","inputAmaterno","inputAlias","passInput"].forEach(id => { document.getElementById(id).value = ""; });
    document.querySelectorAll(".perm-cb").forEach(cb => { cb.checked = false; });
    document.getElementById("advertenciaPermisos").classList.add("d-none");
}
function filtrarUsuarios() {
    const q = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll("#userTableBody tr").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? "" : "none";
    });
}
function showToast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 3500);
}
</script>
</body>
</html>