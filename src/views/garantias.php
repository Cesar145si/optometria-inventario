<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Garantías — Armazones</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/administrador.css">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/garantias.css">
</head>
<body>

<!-- HEADER -->
<header class="site-header">
    <div class="header-logo">
        <a href="/optometria-inventario/public/index.php?view=garantias">
            <img src="/optometria-inventario/public/assets/img/Logo.png" alt="Logo Clínica" class="logo-img">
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
            <li><a href="/optometria-inventario/public/index.php?view=inventario">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias" class=active>Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=reportes">Reportes</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<!-- CONTENIDO PRINCIPAL  -->
<div class="container py-5">

    <!-- TÍTULO -->
    <div class="page-title-row">
        <div>
            <h2 class="page-title">Garantías — Armazones</h2>
            <p class="page-subtitle">Gestiona los folios de garantía abiertos con proveedores</p>
        </div>
        <button class="btn btn-guardar px-4" onclick="abrirModal()">＋ Nuevo Folio</button>
    </div>

    <!-- FILTROS -->
    <div class="filters-bar">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchGrt" class="form-control custom-input"
                   placeholder="Buscar por folio, armazón, motivo…"
                   oninput="filtrarTabla()">
        </div>
        <select class="filter-select" id="filtroProveedor" onchange="filtrarTabla()">
            <option value="">Todos los proveedores</option>
            <option>Essilor México</option>
            <option>Safilo Group</option>
            <option>Marchon</option>
            <option>Luxottica</option>
        </select>
    </div>

    <!-- TABLA DE FOLIOS -->
    <div class="grt-table-wrap">
        <div class="grt-table-head">
            <span class="grt-table-title">Folios registrados</span>
            <span class="grt-table-count" id="tableCount">Mostrando 8 registros</span>
        </div>
        <div class="table-responsive">
            <table class="grt-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Armazón</th>
                        <th>Motivo</th>
                        <th>Proveedor</th>
                        <th>Apertura</th>
                        <th>Resolución</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="grtTableBody">

                    <tr data-estado="abierto" data-proveedor="Essilor México"
                        onclick="abrirDetalle('GRT-2026-00008','Ray-Ban RB5154','Luxottica Group','Bisagra desprendida tras uso normal. Defecto de fábrica en soldadura.','abierto','Essilor México','20 Feb 2026','—')">
                        <td><span class="folio-code">GRT-2026-00008</span></td>
                        <td>
                            <div class="armazon-model">Ray-Ban RB5154</div>
                            <div class="armazon-brand">Luxottica Group</div>
                        </td>
                        <td><div class="motivo-cell">Bisagra desprendida tras uso normal</div></td>
                        <td><span class="proveedor-tag">Essilor México</span></td>
                        <td class="fecha-cell">20 Feb 2026</td>
                        <td class="fecha-cell">—</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="enviado" data-proveedor="Marchon"
                        onclick="abrirDetalle('GRT-2026-00007','Oakley OX8046','EssilorLuxottica','Varilla izquierda fisurada sin impacto. Posible daño en manufactura.','enviado','Marchon','12 Feb 2026','—')">
                        <td><span class="folio-code">GRT-2026-00007</span></td>
                        <td>
                            <div class="armazon-model">Oakley OX8046</div>
                            <div class="armazon-brand">EssilorLuxottica</div>
                        </td>
                        <td><div class="motivo-cell">Varilla izquierda fisurada sin impacto</div></td>
                        <td><span class="proveedor-tag">Marchon</span></td>
                        <td class="fecha-cell">12 Feb 2026</td>
                        <td class="fecha-cell">—</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="abierto" data-proveedor="Safilo Group"
                        onclick="abrirDetalle('GRT-2026-00006','Guess GU2755','Safilo Group','Recubrimiento de acetato descascarándose en frontal tras 3 semanas de uso.','abierto','Safilo Group','10 Feb 2026','—')">
                        <td><span class="folio-code">GRT-2026-00006</span></td>
                        <td>
                            <div class="armazon-model">Guess GU2755</div>
                            <div class="armazon-brand">Safilo Group</div>
                        </td>
                        <td><div class="motivo-cell">Recubrimiento descascarándose en frontal</div></td>
                        <td><span class="proveedor-tag">Safilo Group</span></td>
                        <td class="fecha-cell">10 Feb 2026</td>
                        <td class="fecha-cell">—</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="resuelto" data-proveedor="Luxottica"
                        onclick="abrirDetalle('GRT-2026-00005','Prada PR 07YS','Luxottica','Plaqueta nasal con defecto de fijación. Se salía sola al mes de uso.','resuelto','Luxottica','28 Ene 2026','09 Feb 2026')">
                        <td><span class="folio-code">GRT-2026-00005</span></td>
                        <td>
                            <div class="armazon-model">Prada PR 07YS</div>
                            <div class="armazon-brand">Luxottica</div>
                        </td>
                        <td><div class="motivo-cell">Plaqueta nasal con defecto de fijación</div></td>
                        <td><span class="proveedor-tag">Luxottica</span></td>
                        <td class="fecha-cell">28 Ene 2026</td>
                        <td class="fecha-cell">09 Feb 2026</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="rechazado" data-proveedor="Safilo Group"
                        onclick="abrirDetalle('GRT-2026-00004','Tom Ford FT5401','Safilo Group','Tornillo del aro central se perdió. Defecto de rosca en manufactura.','rechazado','Safilo Group','20 Ene 2026','01 Feb 2026')">
                        <td><span class="folio-code">GRT-2026-00004</span></td>
                        <td>
                            <div class="armazon-model">Tom Ford FT5401</div>
                            <div class="armazon-brand">Safilo Group</div>
                        </td>
                        <td><div class="motivo-cell">Tornillo del aro central defectuoso</div></td>
                        <td><span class="proveedor-tag">Safilo Group</span></td>
                        <td class="fecha-cell">20 Ene 2026</td>
                        <td class="fecha-cell">01 Feb 2026</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="enviado" data-proveedor="Marchon"
                        onclick="abrirDetalle('GRT-2026-00003','Silhouette 5521','Marchon','Armazón se dobló sin presión excesiva. Material posiblemente deficiente.','enviado','Marchon','15 Ene 2026','—')">
                        <td><span class="folio-code">GRT-2026-00003</span></td>
                        <td>
                            <div class="armazon-model">Silhouette 5521</div>
                            <div class="armazon-brand">Marchon</div>
                        </td>
                        <td><div class="motivo-cell">Armazón se dobló sin presión excesiva</div></td>
                        <td><span class="proveedor-tag">Marchon</span></td>
                        <td class="fecha-cell">15 Ene 2026</td>
                        <td class="fecha-cell">—</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="resuelto" data-proveedor="Essilor México"
                        onclick="abrirDetalle('GRT-2026-00002','Persol PO3007V','Essilor México','Pintura del frontal se descascaró al mes de uso. Cliente presentó pieza.','resuelto','Essilor México','08 Ene 2026','22 Ene 2026')">
                        <td><span class="folio-code">GRT-2026-00002</span></td>
                        <td>
                            <div class="armazon-model">Persol PO3007V</div>
                            <div class="armazon-brand">Essilor México</div>
                        </td>
                        <td><div class="motivo-cell">Pintura del frontal descascarada al mes</div></td>
                        <td><span class="proveedor-tag">Essilor México</span></td>
                        <td class="fecha-cell">08 Ene 2026</td>
                        <td class="fecha-cell">22 Ene 2026</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                    <tr data-estado="abierto" data-proveedor="Safilo Group"
                        onclick="abrirDetalle('GRT-2026-00001','Carrera CA5547','Safilo Group','Varilla derecha se quebró espontáneamente. Sin caída ni golpe reportado.','abierto','Safilo Group','03 Ene 2026','—')">
                        <td><span class="folio-code">GRT-2026-00001</span></td>
                        <td>
                            <div class="armazon-model">Carrera CA5547</div>
                            <div class="armazon-brand">Safilo Group</div>
                        </td>
                        <td><div class="motivo-cell">Varilla derecha se quebró espontáneamente</div></td>
                        <td><span class="proveedor-tag">Safilo Group</span></td>
                        <td class="fecha-cell">03 Ene 2026</td>
                        <td class="fecha-cell">—</td>
                        <td>
                            <div class="action-btns" onclick="event.stopPropagation()">
                                <button class="btn-accion editar"   title="Editar">✏️</button>
                                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</div><!-- /container -->


<!--  MODAL — NUEVO FOLIO  -->
<div class="modal-overlay" id="modalNuevo" onclick="handleModalClick(event)">
    <div class="modal-box">

        <div class="modal-header-bar">
            <h5>Nuevo Folio de Garantía</h5>
            <button class="modal-close-btn" onclick="cerrarModal()">✕</button>
        </div>

        <div class="modal-body-inner">
            <p class="section-label mb-3">Datos del folio</p>

            <div class="form-grid-2">

                <div class="mb-3">
                    <label class="form-label">Folio <span class="req">*</span></label>
                    <input type="text" id="mFolio" class="form-control custom-input"
                           value="GRT-2026-00009" readonly style="color:#2e7d32;font-family:'Courier New',monospace;font-weight:700">
                </div>

                <div class="mb-3 full">
                    <label class="form-label">Armazón <span class="req">*</span></label>
                    <select class="form-select custom-input" id="mArmazon">
                        <option value="">— Seleccionar armazón —</option>
                        <option>Ray-Ban RB5154 — Luxottica</option>
                        <option>Oakley OX8046 — EssilorLuxottica</option>
                        <option>Prada PR 07YS — Luxottica</option>
                        <option>Tom Ford FT5401 — Safilo Group</option>
                        <option>Silhouette 5521 — Marchon</option>
                    </select>
                </div>

                <div class="mb-3 full">
                    <label class="form-label">Motivo de garantía <span class="req">*</span></label>
                    <textarea id="mMotivo" class="form-control custom-input" rows="3"
                              placeholder="Describe el defecto o problema observado en el armazón…"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proveedor</label>
                    <select class="form-select custom-input" id="mProveedor">
                        <option value="">— Sin asignar —</option>
                        <option>Essilor México</option>
                        <option>Safilo Group</option>
                        <option>Marchon</option>
                        <option>Luxottica</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de apertura <span class="req">*</span></label>
                    <input type="date" id="mFechaApertura" class="form-control custom-input">
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de resolución</label>
                    <input type="date" id="mFechaResolucion" class="form-control custom-input">
                </div>

                <div class="mb-0 full">
                    <label class="form-label">Resolución / Notas</label>
                    <textarea id="mResolucion" class="form-control custom-input" rows="2"
                              placeholder="Dejar vacío si el caso sigue abierto…"></textarea>
                </div>

            </div>
        </div>

        <div class="modal-footer-bar">
            <button class="btn btn-outline-secondary" onclick="cerrarModal()">Cancelar</button>
            <button class="btn btn-guardar px-4" onclick="guardarFolio()">Guardar Folio</button>
        </div>

    </div>
</div>


<!--  PANEL LATERAL — DETALLE  -->
<div class="detail-overlay" id="detailOverlay" onclick="handleDetailClick(event)">
    <div class="detail-panel">

        <div class="detail-top">
            <div>
                <div class="detail-folio-label" id="dFolio">GRT-2026-00008</div>
                <div class="detail-armazon-name" id="dArmazon">Ray-Ban RB5154</div>
            </div>
            <button class="modal-close-btn" onclick="cerrarDetalle()">✕</button>
        </div>

        <div class="detail-body">

            <!-- Info general -->
            <div class="detail-section-title">Información del folio</div>
            <div class="detail-grid mb-4">
                <div>
                    <div class="detail-item-label">Estado</div>
                    <div class="detail-item-value" id="dEstadoBadge">
                        <span class="estado-badge abierto">Abierto</span>
                    </div>
                </div>
                <div>
                    <div class="detail-item-label">Proveedor</div>
                    <div class="detail-item-value">
                        <span class="proveedor-tag" id="dProveedor">Essilor México</span>
                    </div>
                </div>
                <div>
                    <div class="detail-item-label">Fecha apertura</div>
                    <div class="detail-item-value fecha-cell" id="dApertura">20 Feb 2026</div>
                </div>
                <div>
                    <div class="detail-item-label">Fecha resolución</div>
                    <div class="detail-item-value fecha-cell" id="dResolucion">—</div>
                </div>
                <div>
                    <div class="detail-item-label">Marca</div>
                    <div class="detail-item-value" id="dMarca">—</div>
                </div>
            </div>

            <!-- Motivo -->
            <div class="detail-section-title">Motivo reportado</div>
            <div class="detail-motivo-box" id="dMotivo">
                Bisagra desprendida tras uso normal. Defecto de fábrica en soldadura.
            </div>

            <!-- Timeline -->
            <div class="detail-section-title">Historial</div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot">📋</div>
                    <div>
                        <div class="tl-event">Folio abierto</div>
                        <div class="tl-date" id="dTlApertura">20 Feb 2026 — Sistema</div>
                    </div>
                </div>
                <div class="tl-item" id="dTlEnviado" style="display:none">
                    <div class="tl-dot">📦</div>
                    <div>
                        <div class="tl-event">Enviado a proveedor</div>
                        <div class="tl-date">Pendiente de confirmación</div>
                    </div>
                </div>
                <div class="tl-item" id="dTlFinal" style="display:none">
                    <div class="tl-dot" id="dTlFinalDot">✅</div>
                    <div>
                        <div class="tl-event" id="dTlFinalTexto">Caso resuelto</div>
                        <div class="tl-date" id="dTlFinalFecha">—</div>
                    </div>
                </div>
            </div>

        </div><!-- /detail-body -->

        <!-- Acciones -->
        <div class="detail-actions">
            <button class="btn-accion-proveedor btn-full"> Enviar a proveedor</button>
            <button class="btn-accion-resolver  btn-full"> Marcar como resuelto</button>
            <button class="btn-accion-rechazar  btn-full"> Marcar como rechazado</button>
        </div>

    </div>
</div>


<!-- Toast -->
<div class="toast-notif" id="toast"></div>


<!--  SCRIPTS  -->
<script>
// ── Menú hamburguesa ────────────────────────────────────────────
const menuToggle = document.getElementById("menuToggle");
const mobileMenu = document.getElementById("mobileMenu");

menuToggle.addEventListener("click", (e) => {
    e.stopPropagation();
    mobileMenu.classList.toggle("show");
    menuToggle.classList.toggle("open");
});
document.addEventListener("click", (e) => {
    if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
        mobileMenu.classList.remove("show");
        menuToggle.classList.remove("open");
    }
});

// ── Fecha de hoy en el modal 
document.getElementById("mFechaApertura").valueAsDate = new Date();

// ── Modal nuevo folio
function abrirModal() {
    document.getElementById("modalNuevo").classList.add("open");
}
function cerrarModal() {
    document.getElementById("modalNuevo").classList.remove("open");
    limpiarModal();
}
function handleModalClick(e) {
    if (e.target.id === "modalNuevo") cerrarModal();
}
function limpiarModal() {
    document.getElementById("mArmazon").value   = "";
    document.getElementById("mMotivo").value    = "";
    document.getElementById("mProveedor").value = "";
    document.getElementById("mResolucion").value= "";
    document.getElementById("mFechaResolucion").value = "";
    document.getElementById("mEstado").value    = "abierto";
    document.getElementById("mFechaApertura").valueAsDate = new Date();
}

// ── Guardar folio 
const etiquetasEstado = {
    abierto:  "Abierto",
    enviado:  "Con proveedor",
    resuelto: "Resuelto",
    rechazado:"Rechazado"
};

function guardarFolio() {
    const armazon  = document.getElementById("mArmazon").value.trim();
    const motivo   = document.getElementById("mMotivo").value.trim();
    const estado   = document.getElementById("mEstado").value;
    const proveedor= document.getElementById("mProveedor").value;
    const apertura = document.getElementById("mFechaApertura").value;
    const resolucion=document.getElementById("mFechaResolucion").value;
    const folio    = document.getElementById("mFolio").value;

    if (!armazon || !motivo || !apertura) {
        showToast("⚠️ Completa los campos obligatorios");
        return;
    }

    const partes   = armazon.split(" — ");
    const modelo   = partes[0] || armazon;
    const marca    = partes[1] || "—";
    const apFmt    = formatDateInput(apertura);
    const resFmt   = resolucion ? formatDateInput(resolucion) : "—";

    const tbody = document.getElementById("grtTableBody");
    const tr    = document.createElement("tr");
    tr.dataset.estado    = estado;
    tr.dataset.proveedor = proveedor;
    tr.setAttribute("onclick",
        `abrirDetalle('${folio}','${modelo}','${marca}','${motivo}','${estado}','${proveedor || "—"}','${apFmt}','${resFmt}')`);

    tr.innerHTML = `
        <td><span class="folio-code">${folio}</span></td>
        <td>
            <div class="armazon-model">${modelo}</div>
            <div class="armazon-brand">${marca}</div>
        </td>
        <td><div class="motivo-cell">${motivo}</div></td>
        <td><span class="estado-badge ${estado}">${etiquetasEstado[estado]}</span></td>
        <td><span class="proveedor-tag">${proveedor || "—"}</span></td>
        <td class="fecha-cell">${apFmt}</td>
        <td class="fecha-cell">${resFmt}</td>
        <td>
            <div class="action-btns" onclick="event.stopPropagation()">
                <button class="btn-accion editar"   title="Editar">✏️</button>
                <button class="btn-accion eliminar" title="Eliminar" onclick="eliminarFila(this)">🗑️</button>
            </div>
        </td>`;

    tbody.insertBefore(tr, tbody.firstChild);
    actualizarConteo();
    actualizarStats();
    cerrarModal();
    showToast("✅ Folio guardado correctamente");

    // Incrementar número de folio
    const num = parseInt(folio.split("-")[2]) + 1;
    document.getElementById("mFolio").value = `GRT-2026-${String(num).padStart(5,"0")}`;
}

// ── Eliminar fila 
function eliminarFila(btn) {
    btn.closest("tr").remove();
    actualizarConteo();
    actualizarStats();
    showToast("🗑️ Folio eliminado");
}

// ── Conteo y estadísticas 
function actualizarConteo() {
    const rows = document.querySelectorAll("#grtTableBody tr:not([style*='none'])");
    document.getElementById("tableCount").textContent = `Mostrando ${rows.length} registros`;
}

function actualizarStats() {
    const rows = Array.from(document.querySelectorAll("#grtTableBody tr"));
    const cnt  = { abierto:0, enviado:0, resuelto:0, rechazado:0 };
    rows.forEach(r => {
        const e = r.dataset.estado;
        if (cnt[e] !== undefined) cnt[e]++;
    });
    document.getElementById("cntAbierto").textContent   = cnt.abierto;
    document.getElementById("cntEnviado").textContent   = cnt.enviado;
    document.getElementById("cntResuelto").textContent  = cnt.resuelto;
    document.getElementById("cntRechazado").textContent = cnt.rechazado;
}

// ── Filtrar tabla 
function filtrarTabla() {
    const q         = document.getElementById("searchGrt").value.toLowerCase();
    const fEstado   = document.getElementById("filtroEstado").value;
    const fProv     = document.getElementById("filtroProveedor").value;
    let visible     = 0;

    document.querySelectorAll("#grtTableBody tr").forEach(row => {
        const texto   = row.textContent.toLowerCase();
        const estado  = row.dataset.estado  || "";
        const prov    = row.dataset.proveedor|| "";
        const ok = (!q       || texto.includes(q))
                && (!fEstado || estado === fEstado)
                && (!fProv   || prov   === fProv);
        row.style.display = ok ? "" : "none";
        if (ok) visible++;
    });

    document.getElementById("tableCount").textContent = `Mostrando ${visible} registros`;
}

// ── Panel de detalle 
function abrirDetalle(folio, armazon, marca, motivo, estado, proveedor, apertura, resolucion) {
    document.getElementById("dFolio").textContent   = folio;
    document.getElementById("dArmazon").textContent = armazon;
    document.getElementById("dMarca").textContent   = marca;
    document.getElementById("dMotivo").textContent  = motivo;
    document.getElementById("dProveedor").textContent = proveedor;
    document.getElementById("dApertura").textContent  = apertura;
    document.getElementById("dResolucion").textContent= resolucion;
    document.getElementById("dTlApertura").textContent= apertura + " — Sistema";

    const estadoBadgeEl = document.getElementById("dEstadoBadge");
    estadoBadgeEl.innerHTML = `<span class="estado-badge ${estado}">${etiquetasEstado[estado] || estado}</span>`;

    const enviado = document.getElementById("dTlEnviado");
    const final   = document.getElementById("dTlFinal");

    enviado.style.display = (estado === "enviado" || estado === "resuelto" || estado === "rechazado") ? "flex" : "none";

    if (resolucion && resolucion !== "—") {
        final.style.display = "flex";
        document.getElementById("dTlFinalDot").textContent   = estado === "rechazado" ? "❌" : "✅";
        document.getElementById("dTlFinalTexto").textContent = estado === "rechazado" ? "Rechazado por proveedor" : "Caso resuelto";
        document.getElementById("dTlFinalFecha").textContent = resolucion;
    } else {
        final.style.display = "none";
    }

    document.getElementById("detailOverlay").classList.add("open");
}

function cerrarDetalle() {
    document.getElementById("detailOverlay").classList.remove("open");
}
function handleDetailClick(e) {
    if (e.target.id === "detailOverlay") cerrarDetalle();
}

// ── Helpers 
const meses = ["Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic"];

function formatDateInput(str) {
    const d = new Date(str + "T12:00:00");
    return `${d.getDate()} ${meses[d.getMonth()]} ${d.getFullYear()}`;
}

// ── Toast 
function showToast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 3000);
}

// Inicializar stats al cargar
actualizarStats();
</script>
</body>
</html>