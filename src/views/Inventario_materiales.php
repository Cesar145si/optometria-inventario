<?php
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}
$API = '/optometria-inventario/src/views/api/api_materiales.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventario — Clínica Optometría</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
<!-- ══ HEADER ════════════════════════════════════════════════════════════ -->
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
            <li><a href="/optometria-inventario/public/index.php?view=inventario">Inventario de Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales" class="active">Inventario de Equipos</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<!-- ══ SPINNER ════════════════════════════════════════════════════════════ -->
<div class="spinner-overlay d-none" id="spinner">
    <div class="spin-ring"></div>
</div>

<!-- ══ CONTENIDO ══════════════════════════════════════════════════════════ -->
<div class="page-wrap">

    <!-- Cabecera -->
    <div class="page-top">
        <div>
            <h1 class="page-title" id="tituloSeccion">Equipos <span>Clínicos</span></h1>
            <p class="page-sub" id="subSeccion">Maquinaria y equipamiento médico de la clínica</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="tab-switcher">
                <button class="tab-btn activa" id="btnTabEquipos">
                    <i class="bi bi-cpu-fill"></i> Equipos Clínicos
                    <span class="cnt" id="cntEquipos">0</span>
                </button>
                <button class="tab-btn" id="btnTabInmo">
                    <i class="bi bi-building"></i> Inmobiliario
                    <span class="cnt" id="cntInmo">0</span>
                </button>
            </div>
            <button class="btn-verde" id="btnAbrirAgregar">
                <i class="bi bi-plus-lg"></i>
                <span id="lblBtnAgregar">Agregar equipo</span>
            </button>
        </div>
    </div>

    <div id="alertaGlobal" class="alert d-none mb-3" role="alert"></div>

    <!-- Pestaña: Equipos Clínicos -->
    <div id="seccionEquipos">
        <div class="row g-4" id="contenedorEquipos">
            <div class="col-12">
                <div class="empty-state" id="placeholderCarga">
                    <div class="spin-ring mx-auto mb-3"></div>
                    <p>Cargando equipos…</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pestaña: Inmobiliario -->
    <div id="seccionInmo" class="d-none">
        <div id="contenedorInmo"></div>
    </div>

</div><!-- /page-wrap -->

<!-- ══════════════════════════════════════════════════════════════════════
     MODAL — Agregar / Editar equipo clínico
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="modalEquipo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header mh-verde">
        <h5 class="modal-title" id="tituloModalEquipo">
            <i class="bi bi-plus-circle me-2"></i>Agregar equipo clínico
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="equipoId">
        <div class="row g-3">

          <div class="col-sm-8">
            <label class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="equipoNombre"
                   placeholder="Ej. Autorrefractómetro">
          </div>
          <div class="col-sm-4">
            <label class="form-label">Código <small class="text-muted fw-normal">(auto)</small></label>
            <input type="text" class="form-control" id="equipoCodigo" disabled
                   placeholder="EC-AUT-001">
          </div>

          <div class="col-sm-6">
            <label class="form-label">Marca</label>
            <div class="input-group">
                <select class="form-select" id="equipoMarca">
                    <option value="">— Sin marca —</option>
                </select>
                <button class="btn btn-outline-secondary" type="button" id="btnNuevaMarca">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div id="formMarcaRapida" class="d-none rapida-wrap">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="inputMarcaRapida"
                           placeholder="Nueva marca">
                    <button class="btn btn-success" id="btnGuardarMarcaRapida">
                        <i class="bi bi-check-lg"></i>
                    </button>
                    <button class="btn btn-secondary" id="btnCancelarMarcaRapida">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
          </div>

          <div class="col-sm-6">
            <label class="form-label">Modelo</label>
            <input type="text" class="form-control" id="equipoModelo" placeholder="Ej. KR-800">
          </div>

          <div class="col-12">
            <label class="form-label">Foto del equipo</label>
            <div class="foto-drop" id="fotoDropEq">
                <input type="file" id="equipoFoto" accept="image/*">
                <img class="foto-drop__preview" id="equipoFotoPreview" src="" alt="Preview">
                <div class="foto-drop__label" id="equipoFotoLabel">
                    <i class="bi bi-image"></i>
                    Arrastra una imagen o haz clic para seleccionar
                </div>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" id="equipoDesc" rows="2"
                      placeholder="Uso clínico, características…"></textarea>
          </div>

          <div class="col-12">
            <label class="form-label">Cantidades</label>
            <div class="row g-2">
                <div class="col-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-stack text-success"></i></span>
                        <input type="number" class="form-control" id="equipoCantTotal" min="1" value="1">
                        <span class="input-group-text" style="font-size:.75rem">Total</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-check-circle" style="color:var(--exito)"></i></span>
                        <input type="number" class="form-control" id="equipoCantServicio" min="0" value="1">
                        <span class="input-group-text" style="font-size:.75rem">Servicio</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tools" style="color:var(--ambar)"></i></span>
                        <input type="number" class="form-control" id="equipoCantMant" min="0" value="0">
                        <span class="input-group-text" style="font-size:.75rem">Mant.</span>
                    </div>
                </div>
            </div>
            <small class="text-muted">Servicio + Mantenimiento no puede superar el Total.</small>
          </div>

          <div class="col-sm-6">
            <label class="form-label">Estado</label>
            <select class="form-select" id="equipoEstado">
                <option value="activo">Activo</option>
                <option value="en_mantenimiento">En mantenimiento</option>
                <option value="baja">Baja</option>
            </select>
          </div>

        </div>
        <div class="alert d-none mt-3" id="alertaEquipo"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn-verde" id="btnGuardarEquipo">
            <i class="bi bi-floppy me-1"></i> Guardar
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════
     MODAL — Confirmar eliminación equipo
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header mh-rojo">
        <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Eliminar equipo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>¿Confirmas la eliminación de <strong id="nombreEliminar"></strong>
           <code id="codigoEliminar"></code>?</p>
        <p class="text-danger small mb-0">
            <i class="bi bi-exclamation-triangle me-1"></i>Esta acción no se puede deshacer.
        </p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-danger" id="btnConfirmarEliminar">
            <i class="bi bi-trash me-1"></i> Sí, eliminar
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════
     MODAL — Agregar / Editar inmobiliario
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="modalInmo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header mh-verde">
        <h5 class="modal-title" id="tituloModalInmo">
            <i class="bi bi-plus-circle me-2"></i>Agregar inmobiliario
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="inmoId">
        <div class="row g-3">

          <div class="col-sm-8">
            <label class="form-label">Nombre <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="inmoNombre"
                   placeholder="Ej. Silla ergonómica, Escritorio, Laptop">
          </div>
          <div class="col-sm-4">
            <label class="form-label">Código <small class="text-muted fw-normal">(auto)</small></label>
            <input type="text" class="form-control" id="inmoCodigo" disabled
                   placeholder="INM-SIL-001">
          </div>

          <div class="col-sm-6">
            <label class="form-label">Categoría <span class="text-danger">*</span></label>
            <div class="input-group">
                <select class="form-select" id="inmoCategoria">
                    <option selected hidden value="">— Selecciona —</option>
                </select>
                <button class="btn btn-outline-secondary" type="button" id="btnNuevaCategoria">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div id="formCatRapida" class="d-none rapida-wrap">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="inputCatRapida"
                           placeholder="Nueva categoría">
                    <button class="btn btn-success" id="btnGuardarCatRapida">
                        <i class="bi bi-check-lg"></i>
                    </button>
                    <button class="btn btn-secondary" id="btnCancelarCatRapida">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Foto del item</label>
            <div class="foto-drop" id="fotoDropInmo">
                <input type="file" id="inmoFoto" accept="image/*">
                <img class="foto-drop__preview" id="inmoFotoPreview" src="" alt="Preview">
                <div class="foto-drop__label" id="inmoFotoLabel">
                    <i class="bi bi-image"></i>
                    Arrastra una imagen o haz clic para seleccionar
                </div>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" id="inmoDesc" rows="2"
                      placeholder="Color, características, observaciones…"></textarea>
          </div>

          <div class="col-sm-6">
            <label class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="inmoCantidad" min="1" value="1">
          </div>
          <div class="col-sm-6">
            <label class="form-label">Estado</label>
            <select class="form-select" id="inmoEstado">
                <option value="activo">Activo</option>
                <option value="en_espera">En espera</option>
                <option value="en_reparacion">En reparación</option>
                <option value="baja">Baja</option>
            </select>
          </div>

        </div>
        <div class="alert d-none mt-3" id="alertaInmo"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn-verde" id="btnGuardarInmo">
            <i class="bi bi-floppy me-1"></i> Guardar
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal eliminar inmobiliario -->
<div class="modal fade" id="modalEliminarInmo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header mh-rojo">
        <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Eliminar registro</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>¿Confirmas la eliminación de <strong id="nombreEliminarInmo"></strong>
           <code id="codigoEliminarInmo"></code>?</p>
        <p class="text-danger small mb-0">
            <i class="bi bi-exclamation-triangle me-1"></i>Esta acción no se puede deshacer.
        </p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-danger" id="btnConfirmarEliminarInmo">
            <i class="bi bi-trash me-1"></i> Sí, eliminar
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ══════════════════════════════════════════════════════
   CONFIG & UTILS
══════════════════════════════════════════════════════ */
const API = '<?= $API ?>';
const $id  = id => document.getElementById(id);
const spinner      = $id('spinner');
const alertaGlobal = $id('alertaGlobal');

const showSpinner = () => spinner.classList.remove('d-none');
const hideSpinner = () => spinner.classList.add('d-none');

function showAlert(el, msg, tipo = 'danger') {
    el.className = `alert alert-${tipo}`;
    el.innerHTML = msg;
    el.classList.remove('d-none');
}
const hideAlert = el => el.classList.add('d-none');

async function api(action, data = null, method = 'GET') {
    let url = `${API}?action=${action}`;
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (method === 'GET' && data) {
        url += '&' + new URLSearchParams(data).toString();
    } else if (data) {
        opts.body    = JSON.stringify({ action, ...data });
        opts.method  = 'POST';
    }
    const res  = await fetch(url, opts);
    const json = await res.json();
    if (json.error) throw new Error(json.error);
    return json;
}

/* ══════════════════════════════════════════════════════
   FOTO — leer archivo y mostrar preview
══════════════════════════════════════════════════════ */
function initFotoDrop(inputId, previewId, labelId, dropId) {
    const input   = $id(inputId);
    const preview = $id(previewId);
    const label   = $id(labelId);
    const drop    = $id(dropId);

    function mostrar(file) {
        if (!file || !file.type.startsWith('image/')) return;
        fotoBase64(file)
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.add('visible');
            label.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    input.addEventListener('change', () => mostrar(input.files[0]));
    drop.addEventListener('dragover',  e => { e.preventDefault(); drop.classList.add('dragover'); });
    drop.addEventListener('dragleave', () => drop.classList.remove('dragover'));
    drop.addEventListener('drop', e => {
        e.preventDefault(); drop.classList.remove('dragover');
        const file = e.dataTransfer.files[0];

        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;

        mostrar(file);
    });
}

function limpiarFoto(previewId, labelId, inputId) {
    const preview = $id(previewId);
    preview.src = ''; preview.classList.remove('visible');
    $id(labelId).style.display = '';
    $id(inputId).value = '';
}

async function fotoBase64(inputId) {
    const file = $id(inputId).files[0];
    if (!file) return null;
    return new Promise(res => {
        const r = new FileReader();
        r.onload = e => res(e.target.result); // data:image/...;base64,...
        r.readAsDataURL(file);
    });
}

// Inicializar ambos dropzones
initFotoDrop('equipoFoto', 'equipoFotoPreview', 'equipoFotoLabel', 'fotoDropEq');
initFotoDrop('inmoFoto',   'inmoFotoPreview',   'inmoFotoLabel',   'fotoDropInmo');

/* ══════════════════════════════════════════════════════
   ESTADO GLOBAL
══════════════════════════════════════════════════════ */
let equipos      = [];
let marcas       = [];
let inmobiliario = [];
let categorias   = [];
let eliminarId   = null;
let eliminarInmoId = null;
let tabActiva    = 'equipos';

/* ══════════════════════════════════════════════════════
   CARGA INICIAL
══════════════════════════════════════════════════════ */
async function cargarTodo() {
    showSpinner();
    try {
        [equipos, marcas, inmobiliario, categorias] = await Promise.all([
            api('listar_equipos'),
            api('listar_marcas'),
            api('listar_inmobiliario'),
            api('listar_categorias')
        ]);
        renderEquipos();
        renderInmobiliario();
        poblarMarcas();
        poblarCategorias();
        $id('cntEquipos').textContent = equipos.length;
        $id('cntInmo').textContent    = inmobiliario.length;
    } catch(e) {
        showAlert(alertaGlobal, '⚠ ' + e.message);
    } finally {
        hideSpinner();
        $id('placeholderCarga')?.remove();
    }
}

/* ══════════════════════════════════════════════════════
   SWITCHER
══════════════════════════════════════════════════════ */
$id('btnTabEquipos').addEventListener('click', () => cambiarTab('equipos'));
$id('btnTabInmo').addEventListener('click',    () => cambiarTab('inmo'));

function cambiarTab(tab) {
    tabActiva = tab;
    const eq = tab === 'equipos';
    $id('btnTabEquipos').classList.toggle('activa', eq);
    $id('btnTabInmo').classList.toggle('activa', !eq);
    $id('seccionEquipos').classList.toggle('d-none', !eq);
    $id('seccionInmo').classList.toggle('d-none', eq);
    if (eq) {
        $id('tituloSeccion').innerHTML = 'Equipos <span>Clínicos</span>';
        $id('subSeccion').textContent  = 'Maquinaria y equipamiento médico de la clínica';
        $id('lblBtnAgregar').textContent = 'Agregar equipo';
    } else {
        $id('tituloSeccion').innerHTML = 'Inmobiliario <span>y Mobiliario</span>';
        $id('subSeccion').textContent  = 'Muebles, laptops y equipos de oficina';
        $id('lblBtnAgregar').textContent = 'Agregar item';
    }
}

$id('btnAbrirAgregar').addEventListener('click', () => {
    if (tabActiva === 'equipos') {
        limpiarEq();
        $id('tituloModalEquipo').innerHTML =
            '<i class="bi bi-plus-circle me-2"></i>Agregar equipo clínico';
        modalEq.show();
    } else {
        limpiarInmo();
        $id('tituloModalInmo').innerHTML =
            '<i class="bi bi-plus-circle me-2"></i>Agregar inmobiliario';
        modalInmo.show();
    }
});

/* ══════════════════════════════════════════════════════
   RENDER — EQUIPOS CLÍNICOS
══════════════════════════════════════════════════════ */
const eqLabel  = { activo:'Activo', en_mantenimiento:'En mantenimiento', baja:'Baja' };
const eqClase  = { activo:'pill-activo', en_mantenimiento:'pill-en_mantenimiento', baja:'pill-baja' };

function renderEquipos() {
    const cont = $id('contenedorEquipos');
    cont.innerHTML = '';
    if (!equipos.length) {
        cont.innerHTML = `<div class="col-12"><div class="empty-state">
            <i class="bi bi-clipboard-x"></i>
            <p>No hay equipos clínicos registrados.</p>
            <p class="small">Usa <strong>Agregar equipo</strong> para comenzar.</p>
        </div></div>`;
        return;
    }
    equipos.forEach(eq => {
        const total   = parseInt(eq.cantidad_total)          || 0;
        const srv     = parseInt(eq.cantidad_servicio)       || 0;
        const mant    = parseInt(eq.cantidad_mantenimiento)  || 0;
        const imgSrc  = eq.imagen_url
            || '/optometria-inventario/public/assets/img/default-equipo.png';
        const mantHtml = mant > 0
            ? `<div class="alerta-mant"><i class="bi bi-tools"></i><span>${mant} en mantenimiento</span></div>` : '';

        cont.insertAdjacentHTML('beforeend', `
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
          <div class="eq-card">
          <div class="eq-card">
            <div class="inmo-card__stripe"></div>
            <img src="${imgSrc}" class="eq-card__img" alt="${eq.nombre}"
                 onerror="this.src='/optometria-inventario/public/assets/img/default-equipo.png'">
            <div class="eq-card__body">
              <div class="eq-card__head">
                <h3 class="eq-card__nombre">${eq.nombre}</h3>
                <span class="pill ${eqClase[eq.estado] ?? ''}">${eqLabel[eq.estado] ?? eq.estado}</span>
              </div>
              <code class="eq-card__codigo">${eq.codigo}</code>
              <div class="eq-card__meta">
                  <i class="bi bi-bookmark-fill" style="color:var(--verde)"></i> ${eq.marca}
              </div>
              ${eq.modelo ? `<div class="eq-card__meta"><i class="bi bi-tag"></i> ${eq.modelo}</div>` : ''}
              <p class="eq-card__desc">${eq.descripcion || '<em>Sin descripción</em>'}</p>
              <div class="eq-card__hr"></div>
              <div class="cant-grid">
                <div class="cant-cell c-total">
                  <div class="cant-cell__n">${total}</div>
                  <div class="cant-cell__l">Total</div>
                </div>
                <div class="cant-cell c-srv">
                  <div class="cant-cell__n">${srv}</div>
                  <div class="cant-cell__l">Servicio</div>
                </div>
                <div class="cant-cell c-mant">
                  <div class="cant-cell__n">${mant}</div>
                  <div class="cant-cell__l">Mant.</div>
                </div>
              </div>
              ${mantHtml}
              <div class="eq-card__actions">
                <button class="btn btn-outline-secondary btn-eq-editar" data-id="${eq.id}">
                    <i class="bi bi-pencil"></i> Editar
                </button>
                <button class="btn btn-outline-danger btn-eq-eliminar"
                        data-id="${eq.id}" data-nombre="${eq.nombre}" data-codigo="${eq.codigo}">
                    <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>
          </div>
        </div>`);
    });

    document.querySelectorAll('.btn-eq-editar').forEach(b =>
        b.addEventListener('click', () => abrirEditarEq(parseInt(b.dataset.id))));
    document.querySelectorAll('.btn-eq-eliminar').forEach(b =>
        b.addEventListener('click', () => abrirEliminarEq(b.dataset.id, b.dataset.nombre, b.dataset.codigo)));
}

/* ══════════════════════════════════════════════════════
   RENDER — INMOBILIARIO
══════════════════════════════════════════════════════ */
const inmoLabel = { activo:'Activo', en_espera:'En espera', en_reparacion:'En reparación', baja:'Baja' };
const inmoClase = { activo:'pill-activo', en_espera:'pill-en_espera', en_reparacion:'pill-en_reparacion', baja:'pill-baja' };
const catIcono  = { 'Laptops':'bi-laptop', 'Mobiliario':'bi-columns-gap', 'Equipos de oficina':'bi-printer' };

function renderInmobiliario() {
    const cont = $id('contenedorInmo');
    cont.innerHTML = '';
    if (!inmobiliario.length) {
        cont.innerHTML = `<div class="empty-state">
            <i class="bi bi-box-seam"></i>
            <p>No hay items de inmobiliario registrados.</p>
            <p class="small">Usa <strong>Agregar item</strong> para comenzar.</p>
        </div>`;
        return;
    }

    // Agrupar por categoría
    const grupos = {};
    inmobiliario.forEach(it => {
        const c = it.categoria || 'Sin categoría';
        (grupos[c] = grupos[c] || []).push(it);
    });

    Object.entries(grupos).forEach(([cat, items]) => {
        const ic = catIcono[cat] || 'bi-archive';
        cont.insertAdjacentHTML('beforeend', `
        <div class="cat-sep">
            <i class="bi ${ic} cat-sep__icon"></i>
            <span class="cat-sep__label">${cat} (${items.length})</span>
            <div class="cat-sep__line"></div>
        </div>
        <div class="row g-3 mb-2" id="grp-${cat.replace(/\s+/g,'-')}"></div>`);

        const row = document.getElementById(`grp-${cat.replace(/\s+/g,'-')}`);
        items.forEach(it => {
            row.insertAdjacentHTML('beforeend', `
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
              <div class="inmo-card">
                <div class="inmo-card__stripe"></div>
                ${it.imagen_url
                    ? `<img src="${it.imagen_url}" class="eq-card__img" alt="${it.nombre}"
                        onerror="this.src='/optometria-inventario/public/assets/img/default-equipo.png'">`
                    : ''}
                <div class="inmo-card__body">
                  <div class="inmo-card__head">
                    <h3 class="inmo-card__nombre">${it.nombre}</h3>
                    <span class="pill ${inmoClase[it.estado] ?? ''}">${inmoLabel[it.estado] ?? it.estado}</span>
                  </div>
                  <span class="inmo-card__cat"><i class="bi ${ic} me-1"></i>${it.categoria || 'Sin categoría'}</span>
                  <p class="inmo-card__desc">${it.descripcion || '<em>Sin descripción</em>'}</p>
                  <div class="inmo-card__hr"></div>
                  <div class="inmo-stat" style="color:var(--verde)">
                      <i class="bi bi-stack"></i> Cantidad: <strong>${it.cantidad}</strong>
                  </div>
                  <div class="inmo-card__hr"></div>
                  <code class="inmo-card__codigo">${it.codigo}</code>
                  <div class="inmo-card__actions">
                    <button class="btn btn-outline-secondary btn-inmo-editar" data-id="${it.id}">
                        <i class="bi bi-pencil"></i> Editar
                    </button>
                    <button class="btn btn-outline-danger btn-inmo-eliminar"
                            data-id="${it.id}" data-nombre="${it.nombre}" data-codigo="${it.codigo}">
                        <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>`);
        });
    });

    document.querySelectorAll('.btn-inmo-editar').forEach(b =>
        b.addEventListener('click', () => abrirEditarInmo(parseInt(b.dataset.id))));
    document.querySelectorAll('.btn-inmo-eliminar').forEach(b =>
        b.addEventListener('click', () => abrirEliminarInmo(b.dataset.id, b.dataset.nombre, b.dataset.codigo)));
}

/* ══════════════════════════════════════════════════════
   SELECTS
══════════════════════════════════════════════════════ */
function poblarMarcas() {
    const sel = $id('equipoMarca'), val = sel.value;
    sel.innerHTML = '<option value="">— Sin marca —</option>';
    marcas.forEach(m => sel.insertAdjacentHTML('beforeend',
        `<option value="${m.id}">${m.nombre}</option>`));
    sel.value = val;
}
function poblarCategorias() {
    const sel = $id('inmoCategoria'), val = sel.value;
    sel.innerHTML = '<option selected hidden value="">— Selecciona —</option>';
    categorias.forEach(c => sel.insertAdjacentHTML('beforeend',
        `<option value="${c.id}">${c.nombre}</option>`));
    sel.value = val;
}

/* ══════════════════════════════════════════════════════
   MODAL EQUIPOS — CRUD
══════════════════════════════════════════════════════ */
const modalEq      = new bootstrap.Modal($id('modalEquipo'));
const modalElimEq  = new bootstrap.Modal($id('modalEliminar'));

function limpiarEq() {
    ['equipoId','equipoCodigo','equipoNombre','equipoModelo','equipoDesc'].forEach(id => $id(id).value = '');
    $id('equipoMarca').value        = '';
    $id('equipoCantTotal').value    = '1';
    $id('equipoCantServicio').value = '1';
    $id('equipoCantMant').value     = '0';
    $id('equipoEstado').value       = 'activo';
    hideAlert($id('alertaEquipo'));
    $id('formMarcaRapida').classList.add('d-none');
    $id('inputMarcaRapida').value = '';
    limpiarFoto('equipoFotoPreview', 'equipoFotoLabel', 'equipoFoto');
}

$id('btnGuardarEquipo').addEventListener('click', async () => {
    const id = $id('equipoId').value, alerta = $id('alertaEquipo');
    hideAlert(alerta);
    const foto = await fotoBase64('equipoFoto');
    const payload = {
        nombre:                 $id('equipoNombre').value.trim(),
        descripcion:            $id('equipoDesc').value.trim(),
        marca_id:               $id('equipoMarca').value || null,
        modelo:                 $id('equipoModelo').value.trim(),
        cantidad_total:         $id('equipoCantTotal').value,
        cantidad_servicio:      $id('equipoCantServicio').value,
        cantidad_mantenimiento: $id('equipoCantMant').value,
        estado:                 $id('equipoEstado').value,
        foto_base64:            foto   // null si no se eligió foto nueva
    };
    if (!payload.nombre) { showAlert(alerta, 'El nombre es obligatorio.'); return; }
    showSpinner();
    try {
        if (id) {
            await api('editar_equipo', { id, ...payload }, 'POST');
            modalEq.hide();
        } else {
            const res = await api('agregar_equipo', payload, 'POST');
            showAlert(alerta, `<i class="bi bi-check-circle me-1"></i>Código asignado: <strong>${res.codigo}</strong>`, 'success');
        }
        await cargarTodo();
    } catch(e) { showAlert(alerta, e.message); }
    finally { hideSpinner(); }
});

function abrirEditarEq(id) {
    const eq = equipos.find(e => e.id === id); if (!eq) return;
    limpiarEq();
    $id('equipoId').value           = eq.id;
    $id('equipoCodigo').value       = eq.codigo;
    $id('equipoNombre').value       = eq.nombre;
    $id('equipoModelo').value       = eq.modelo || '';
    $id('equipoDesc').value         = eq.descripcion || '';
    $id('equipoCantTotal').value    = eq.cantidad_total;
    $id('equipoCantServicio').value = eq.cantidad_servicio;
    $id('equipoCantMant').value     = eq.cantidad_mantenimiento;
    $id('equipoEstado').value       = eq.estado;
    poblarMarcas(); $id('equipoMarca').value = eq.marca_id || '';
    // Mostrar foto actual si existe
    if (eq.imagen_url) {
        const prev = $id('equipoFotoPreview');
        prev.src = eq.imagen_url;
        prev.classList.add('visible');
        $id('equipoFotoLabel').style.display = 'none';
    }
    $id('tituloModalEquipo').innerHTML = `<i class="bi bi-pencil me-2"></i>Editar — ${eq.nombre}`;
    modalEq.show();
}

function abrirEliminarEq(id, nombre, codigo) {
    eliminarId = id;
    $id('nombreEliminar').textContent = nombre + ' ';
    $id('codigoEliminar').textContent = codigo;
    modalElimEq.show();
}
$id('btnConfirmarEliminar').addEventListener('click', async () => {
    showSpinner();
    try {
        await api('eliminar_equipo', { id: eliminarId }, 'POST');
        modalElimEq.hide(); await cargarTodo();
    } catch(e) { showAlert(alertaGlobal, e.message); }
    finally { hideSpinner(); }
});

/* Marca rápida */
$id('btnNuevaMarca').addEventListener('click', () => $id('formMarcaRapida').classList.toggle('d-none'));
$id('btnCancelarMarcaRapida').addEventListener('click', () => {
    $id('formMarcaRapida').classList.add('d-none'); $id('inputMarcaRapida').value = '';
});
$id('btnGuardarMarcaRapida').addEventListener('click', async () => {
    const nombre = $id('inputMarcaRapida').value.trim(), alerta = $id('alertaEquipo');
    if (!nombre) { showAlert(alerta, 'Escribe el nombre de la marca.'); return; }
    showSpinner();
    try {
        const res = await api('agregar_marca', { nombre }, 'POST');
        marcas.push({ id: res.id, nombre: res.nombre });
        marcas.sort((a,b) => a.nombre.localeCompare(b.nombre));
        poblarMarcas(); $id('equipoMarca').value = res.id;
        $id('formMarcaRapida').classList.add('d-none'); $id('inputMarcaRapida').value = '';
        showAlert(alerta, `<i class="bi bi-check-circle me-1"></i>Marca <strong>${res.nombre}</strong> agregada.`, 'success');
    } catch(e) { showAlert(alerta, e.message); }
    finally { hideSpinner(); }
});

/* ══════════════════════════════════════════════════════
   MODAL INMOBILIARIO — CRUD
══════════════════════════════════════════════════════ */
const modalInmo     = new bootstrap.Modal($id('modalInmo'));
const modalElimInmo = new bootstrap.Modal($id('modalEliminarInmo'));

function limpiarInmo() {
    ['inmoId','inmoCodigo','inmoNombre','inmoDesc'].forEach(id => $id(id).value = '');
    $id('inmoCategoria').value = '';
    $id('inmoCantidad').value  = '1';
    $id('inmoEstado').value    = 'activo';
    hideAlert($id('alertaInmo'));
    $id('formCatRapida').classList.add('d-none'); $id('inputCatRapida').value = '';
    limpiarFoto('inmoFotoPreview', 'inmoFotoLabel', 'inmoFoto');
}

$id('btnGuardarInmo').addEventListener('click', async () => {
    const id = $id('inmoId').value, alerta = $id('alertaInmo');
    hideAlert(alerta);
    const foto = await fotoBase64('inmoFoto');
    const payload = {
        nombre:       $id('inmoNombre').value.trim(),
        descripcion:  $id('inmoDesc').value.trim(),
        categoria_id: $id('inmoCategoria').value || null,
        cantidad:     $id('inmoCantidad').value,
        estado:       $id('inmoEstado').value,
        foto_base64:  foto   // null si no se eligió foto nueva
    };
    if (!payload.nombre)       { showAlert(alerta, 'El nombre es obligatorio.'); return; }
    if (!payload.categoria_id) { showAlert(alerta, 'Selecciona una categoría.'); return; }
    showSpinner();
    try {
        if (id) {
            await api('editar_inmobiliario', { id, ...payload }, 'POST');
            modalInmo.hide();
        } else {
            const res = await api('agregar_inmobiliario', payload, 'POST');
            showAlert(alerta, `<i class="bi bi-check-circle me-1"></i>Código asignado: <strong>${res.codigo}</strong>`, 'success');
        }
        await cargarTodo();
    } catch(e) { showAlert(alerta, e.message); }
    finally { hideSpinner(); }
});

function abrirEditarInmo(id) {
    const it = inmobiliario.find(i => i.id === id); if (!it) return;
    limpiarInmo();
    $id('inmoId').value        = it.id;
    $id('inmoCodigo').value    = it.codigo;
    $id('inmoNombre').value    = it.nombre;
    $id('inmoDesc').value      = it.descripcion || '';
    $id('inmoCantidad').value  = it.cantidad;
    $id('inmoEstado').value    = it.estado;
    poblarCategorias(); $id('inmoCategoria').value = it.categoria_id || '';
    // Mostrar foto actual si existe
    if (it.imagen_url) {
        const prev = $id('inmoFotoPreview');
        prev.src = it.imagen_url;
        prev.classList.add('visible');
        $id('inmoFotoLabel').style.display = 'none';
    }
    $id('tituloModalInmo').innerHTML = `<i class="bi bi-pencil me-2"></i>Editar — ${it.nombre}`;
    modalInmo.show();
}

function abrirEliminarInmo(id, nombre, codigo) {
    eliminarInmoId = id;
    $id('nombreEliminarInmo').textContent = nombre + ' ';
    $id('codigoEliminarInmo').textContent = codigo;
    modalElimInmo.show();
}
$id('btnConfirmarEliminarInmo').addEventListener('click', async () => {
    showSpinner();
    try {
        await api('eliminar_inmobiliario', { id: eliminarInmoId }, 'POST');
        modalElimInmo.hide(); await cargarTodo();
    } catch(e) { showAlert(alertaGlobal, e.message); }
    finally { hideSpinner(); }
});

/* Categoría rápida */
$id('btnNuevaCategoria').addEventListener('click', () => $id('formCatRapida').classList.toggle('d-none'));
$id('btnCancelarCatRapida').addEventListener('click', () => {
    $id('formCatRapida').classList.add('d-none'); $id('inputCatRapida').value = '';
});
$id('btnGuardarCatRapida').addEventListener('click', async () => {
    const nombre = $id('inputCatRapida').value.trim(), alerta = $id('alertaInmo');
    if (!nombre) { showAlert(alerta, 'Escribe el nombre de la categoría.'); return; }
    showSpinner();
    try {
        const res = await api('agregar_categoria', { nombre }, 'POST');
        categorias.push({ id: res.id, nombre: res.nombre });
        categorias.sort((a,b) => a.nombre.localeCompare(b.nombre));
        poblarCategorias(); $id('inmoCategoria').value = res.id;
        $id('formCatRapida').classList.add('d-none'); $id('inputCatRapida').value = '';
        showAlert(alerta, `<i class="bi bi-check-circle me-1"></i>Categoría <strong>${res.nombre}</strong> agregada.`, 'success');
    } catch(e) { showAlert(alerta, e.message); }
    finally { hideSpinner(); }
});

/* ══════════════════════════════════════════════════════
   MENÚ HAMBURGUESA
══════════════════════════════════════════════════════ */
const toggle = $id('menuToggle'), menu = $id('mobileMenu');
toggle.addEventListener('click', e => { e.stopPropagation(); menu.classList.toggle('show'); });
document.addEventListener('click', e => {
    if (!toggle.contains(e.target) && !menu.contains(e.target)) menu.classList.remove('show');
});

/* INIT */
cargarTodo();
</script>
</body>
</html>