<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optistock/public');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/d4435a1b16.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="/optistock/public/assets/css/materiales.css">
<link rel="stylesheet" href="assets/css/administrador.css">
</head>
<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-logo">
            <a href="inventario.php">
                <img src="assets/img/Logo.png" alt="Logo Clínica" class="logo-img">
                <span class="logo-text">Clínica Optometría</span>
            </a>
        </div>
        <button class="hamburger" id="menuToggle" aria-label="Abrir menú">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="inventario.php"> Armazones</a></li>
                <li><a href="Inventario_materiales.php"> Inventario</a></li>
                <li><a href="garantias.php"> Garantías</a></li>
                <li><a href="reportes.php"> Reportes</a></li>
                <li><a href="admin.php" class="active"> Usuarios</a></li>
                <li><a href="../src/views/logout.php"> Salir</a></li>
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

            <!-- ===== FORMULARIO NUEVO USUARIO ===== -->
            <div class="col-lg-5">
                <div class="form-card">
                    <div class="form-card-header">
                        <h5>Nuevo Usuario</h5>
                    </div>

                    <div class="form-card-body">

                        <p class="section-label">Datos del usuario</p>

                        <div class="mb-3">
                            <label class="form-label">Nombre completo <span class="req">*</span></label>
                            <input type="text" id="inputNombre" class="form-control custom-input" placeholder="Ej. María González López">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alías <span class="req">*</span></label>
                            <input type="text" id="inputAlias" class="form-control custom-input" placeholder="Ej. mgonzalez">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña <span class="req">*</span></label>
                            <div class="input-pass">
                                <input type="password" class="form-control custom-input" id="passInput">
                                <button type="button" class="toggle-pass" onclick="togglePass()">

                                    <!-- Ojo abierto: se muestra cuando la contraseña está OCULTA -->
                                    <svg id="iconoOjoAbierto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                                    <!-- Ojo cerrado: se muestra cuando la contraseña ES VISIBLE -->
                                    <svg id="iconoOjoCerrado" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="display:none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>

                                </button>
                            </div>
                        </div>

                        <hr class="divider">

                        <!-- Permisos -->
                        <p class="section-label">Permisos de acceso</p>

                        <div class="permisos-grid" id="permisosGrid">

                            <div class="permiso-grupo">
                                <p class="permiso-modulo"> Armazones</p>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="inventario" value="ver"> Ver armazones
                                </label>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="inventario" value="editar"> Editar armazones
                                </label>
                            </div>

                            <div class="permiso-grupo">
                                <p class="permiso-modulo"> Inventario</p>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="inventario" value="ver"> Ver inventario
                                </label>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="inventario" value="editar"> Editar inventario
                                </label>
                            </div>

                            <div class="permiso-grupo">
                                <p class="permiso-modulo"> Reportes</p>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="reportes" value="ver"> Ver reportes
                                </label>
                            </div>

                            <div class="permiso-grupo">
                                <p class="permiso-modulo"> Usuarios</p>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="usuarios" value="gestionar"> Gestionar usuarios
                                </label>
                            </div>

                            <div class="permiso-grupo">
                                <p class="permiso-modulo"> Garantías</p>
                                <label class="permiso-check">
                                    <input type="checkbox" class="perm-cb" data-modulo="garantias" value="gestionar"> Gestionar garantías
                                </label>
                            </div>

                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-outline-secondary flex-fill" onclick="limpiarFormulario()">Limpiar</button>
                            <button class="btn btn-guardar flex-fill" onclick="guardarUsuario()"> Guardar Usuario</button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ===== TABLA DE USUARIOS ===== -->
            <div class="col-lg-7">
                <div class="form-card">
                    <div class="form-card-header">
                        <h5>Usuarios Registrados</h5>
                        <span class="badge-count" id="userCount">3</span>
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
                                        <th>Estado</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="userTableBody">
                                    <tr>
                                        <td>
                                            <div class="user-cell">
                                                <div class="user-avatar" style="background:#c8e6c9;color:#2e7d32">MG</div>
                                                <p class="user-name">María González</p>
                                            </div>
                                        </td>
                                        <td><span class="user-alias">mgonzalez</span></td>
                                        <td><span class="estado-badge activo">Activo</span></td>
                                        <td>
                                            <div class="action-btns">
                                                <button class="btn-accion editar" title="Editar">✏️</button>
                                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="user-cell">
                                                <div class="user-avatar" style="background:#bbdefb;color:#1565c0">JR</div>
                                                <p class="user-name">José Ramírez</p>
                                            </div>
                                        </td>
                                        <td><span class="user-alias">jramirez</span></td>
                                        <td><span class="estado-badge activo">Activo</span></td>
                                        <td>
                                            <div class="action-btns">
                                                <button class="btn-accion editar" title="Editar">✏️</button>
                                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="user-cell">
                                                <div class="user-avatar" style="background:#ffe0b2;color:#e65100">LP</div>
                                                <p class="user-name">Laura Pérez</p>
                                            </div>
                                        </td>
                                        <td><span class="user-alias">lperez</span></td>
                                        <td><span class="estado-badge inactivo">Inactivo</span></td>
                                        <td>
                                            <div class="action-btns">
                                                <button class="btn-accion editar" title="Editar">✏️</button>
                                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Toast notificación -->
    <div class="toast-notif" id="toast"></div>

<script>
// ===== MENÚ HAMBURGUESA =====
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



// ===== MOSTRAR/OCULTAR CONTRASEÑA =====
function togglePass() {
    const input       = document.getElementById("passInput");
    const ojoAbierto  = document.getElementById("iconoOjoAbierto");
    const ojoCerrado  = document.getElementById("iconoOjoCerrado");

    if (input.type === "password") {
        // Mostrar contraseña → ojo abierto se oculta, ojo cerrado aparece
        input.type            = "text";
        ojoAbierto.style.display = "none";
        ojoCerrado.style.display = "block";
    } else {
        // Ocultar contraseña → ojo abierto aparece, ojo cerrado se oculta
        input.type            = "password";
        ojoAbierto.style.display = "block";
        ojoCerrado.style.display = "none";
    }
}

// ===== GUARDAR USUARIO =====
function guardarUsuario() {
    const nombre = document.getElementById("inputNombre").value.trim();
    const alias  = document.getElementById("inputAlias").value.trim();
    const pass   = document.getElementById("passInput").value.trim();

    if (!nombre || !alias || !pass) {
        showToast("⚠️ Completa todos los campos obligatorios");
        return;
    }

    const iniciales = nombre.split(" ").map(p => p[0]).slice(0,2).join("").toUpperCase();
    const colores = [
        {bg:"#c8e6c9",fg:"#2e7d32"},{bg:"#bbdefb",fg:"#1565c0"},
        {bg:"#ffe0b2",fg:"#e65100"},{bg:"#f3e5f5",fg:"#6a1b9a"},
        {bg:"#fce4ec",fg:"#c62828"}
    ];
    const c = colores[Math.floor(Math.random() * colores.length)];

    const tbody = document.getElementById("userTableBody");
    const tr = document.createElement("tr");
    tr.innerHTML = `
        <td>
            <div class="user-cell">
                <div class="user-avatar" style="background:${c.bg};color:${c.fg}">${iniciales}</div>
                <p class="user-name">${nombre}</p>
            </div>
        </td>
        <td><span class="user-alias">${alias}</span></td>
        <td><span class="estado-badge activo">Activo</span></td>
        <td>
            <div class="action-btns">
                <button class="btn-accion editar" title="Editar">✏️</button>
                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
            </div>
        </td>`;
    tbody.appendChild(tr);
    actualizarConteo();
    showToast("✅ Usuario guardado correctamente");
    limpiarFormulario();
}
function eliminarFila(btn) {
    btn.closest("tr").remove();
    actualizarConteo();
    showToast("🗑️ Usuario eliminado");
}

function actualizarConteo() {
    document.getElementById("userCount").textContent =
        document.querySelectorAll("#userTableBody tr").length;
}

function limpiarFormulario() {
    ["inputNombre","inputAlias","passInput"].forEach(id => {
        document.getElementById(id).value = "";
    });
    document.querySelectorAll(".perm-cb").forEach(cb => { cb.checked = false; });
}

// ===== FILTRAR TABLA =====
function filtrarUsuarios() {
    const query = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll("#userTableBody tr").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(query) ? "" : "none";
    });
}

// ===== TOAST =====
function showToast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 3000);
}
</script>
</body>
</html>