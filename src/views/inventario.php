<?php

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

try {
    $stmt = $pdo->query("
    SELECT 
        a.*,
        m.nombre AS nombre_marca,
        p.nombre AS nombre_proveedor
    FROM armazones a
    LEFT JOIN marcas_armazon m ON m.id = a.marca_id
    LEFT JOIN proveedores p    ON p.id = a.proveedor_id
");
    $armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $armazones = [];
}

if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = strtolower(trim($_GET['buscar']));
    $armazones = array_filter($armazones, function($a) use ($busqueda) {
        return strpos(strtolower($a['codigo'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['descripcion'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['marca_id'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['modelo'] ?? ''), $busqueda) !== false;
    });
}

if (isset($_GET['estado']) && $_GET['estado'] != "") {
    $estado_filtro = strtolower($_GET['estado']);
    $armazones = array_filter($armazones, function($a) use ($estado_filtro) {
        return strtolower($a['estado'] ?? '') === $estado_filtro;
    });
}

$disponibles = count(array_filter($armazones, function($a) {
    return trim(strtolower($a['estado'] ?? '')) === 'disponible';
}));

$vendidos = count(array_filter($armazones, function($a) {
    return trim(strtolower($a['estado'] ?? '')) === 'baja';
}));

$reservados = count(array_filter($armazones, function($a) {
    return trim(strtolower($a['estado'] ?? '')) === 'en_garantia';
}));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inventario - Óptica</title>
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap-icons.css">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
</head>
<body class="bg-light">

<!-- HEADER -->
<header class="site-header">
    <div class="header-logo">
        <a href="/optometria-inventario/public/index.php?view=inventario">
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
            <li><a href="/optometria-inventario/public/index.php?view=inventario" class="active">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container mt-4">

    <!-- TÍTULO -->
    <div class="mb-4">
        <h4 class="fw-semibold"><i class="bi bi-box-seam me-2"></i> Filtro de Inventario - Armazones</h4>
    </div>

    <!-- CONTADORES -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-success border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">No han salido</small><h3 class="fw-bold mb-0"><?= $disponibles ?></h3></div>
                    <svg width="32" height="32" fill="#198754" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-danger border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Ya salieron</small><h3 class="fw-bold mb-0"><?= $vendidos ?></h3></div>
                    <svg width="32" height="32" fill="#dc3545" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/></svg>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Reservados</small><h3 class="fw-bold mb-0"><?= $reservados ?></h3></div>
                    <svg width="32" height="32" fill="#ffc107" viewBox="0 0 16 16"><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/><path d="M8 4.5a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5H5a.5.5 0 0 1 0-1h2.5V5a.5.5 0 0 1 .5-.5z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- BARRA DE BÚSQUEDA + FILTROS + REPORTE + AGREGAR -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body d-flex align-items-center gap-2 flex-nowrap">
            <form method="GET" action="/optometria-inventario/public/index.php" class="flex-grow-1 mb-0">
                <input type="hidden" name="view" value="inventario">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="buscar" class="form-control border-start-0"
                        placeholder="Buscar por código, marca, modelo o descripción..."
                        value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
                    <button class="btn btn-success" type="submit">Buscar</button>
                    <?php if (isset($_GET['buscar']) || isset($_GET['estado'])): ?>
                        <a href="/optometria-inventario/public/index.php?view=inventario" class="btn btn-outline-secondary">Limpiar</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="dropdown flex-shrink-0">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-funnel"></i> Filtros
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item text-success fw-semibold" href="?view=inventario&estado=disponible">Disponible</a></li>
                    <li><a class="dropdown-item text-danger fw-semibold" href="?view=inventario&estado=baja">Vendido (Baja)</a></li>
                    <li><a class="dropdown-item text-warning fw-semibold" href="?view=inventario&estado=en_garantia">Reservado (Garantía)</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="?view=inventario">Quitar filtro</a></li>
                </ul>
            </div>

            <button type="button" class="btn btn-primary d-flex align-items-center gap-1 flex-shrink-0" onclick="exportarPDF()">
                <i class="bi bi-file-earmark-bar-graph"></i> Generar Reporte
            </button>

            <a href="/optometria-inventario/public/index.php?view=agregar_armazon" class="flex-shrink-0">
                <button class="btn" style="background: linear-gradient(90deg,#2A6F44,#3f9c63); color: white; border-color: white;"><b>+</b></button>
            </a>
        </div>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Área/Medida</th>
                        <th>Marca</th>
                        <th>Material</th>
                        <th>Modelo</th>
                        <th>Proveedor</th>
                        <th>Estado</th>
                        <th class="text-center">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($armazones)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-box fs-1 text-muted"></i>
                                <p class="mt-3 fw-semibold">No hay armazones registrados</p>
                                <small class="text-muted">Cuando el cliente confirme el formato de inventario, se habilitará la carga de datos.</small>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($armazones as $a): ?>
                            <?php
                                $status = strtolower($a['estado'] ?? '');
                                $badge = ($status === 'disponible') ? 'bg-success-subtle text-success' :
                                         (($status === 'baja') ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning');
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($a['codigo']) ?></td>
                                <td><?= htmlspecialchars($a['descripcion'] ?? '--') ?></td>
                                <td><?= htmlspecialchars($a['area']) ?></td>
                                <td><?= htmlspecialchars($a['nombre_marca'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($a['material']) ?></td>
                                <td><?= htmlspecialchars($a['modelo']) ?></td>
                                <td><?= htmlspecialchars($a['nombre_proveedor'] ?? '') ?></td>
                                <td>
                                    <span class="badge rounded-pill <?= $badge ?> px-3 text-capitalize"><?= $status ?></span>
                                </td>
                                <td class="text-center"><?= htmlspecialchars($a['cantidad_stock'] ?? $a['stock'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <small class="text-muted">Mostrando <?= count($armazones) ?> registros</small>
            <div class="btn-group gap-2">
                <button class="btn btn-outline-secondary btn-sm">Anterior</button>
                <button class="btn btn-success btn-sm">1</button>
                <button class="btn btn-outline-secondary btn-sm">Siguiente</button>
            </div>
        </div>
    </div>
</div>

<script src="/optometria-inventario/public/assets/js/bootstrap.bundle.min.js"></script>
<script>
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

function exportarPDF() {
    const urlParams = new URLSearchParams(window.location.search);
    const buscar = urlParams.get('buscar') || '';
    const estado = urlParams.get('estado') || '';
    const url = `/optometria-inventario/public/generar_reporte.php?buscar=${encodeURIComponent(buscar)}&estado=${encodeURIComponent(estado)}`;
    window.open(url, '_blank');
}
</script>
</body>
</html>