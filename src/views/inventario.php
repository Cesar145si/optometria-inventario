<?php
session_start();

// 1. SEGURIDAD: Control de acceso del equipo
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

// 2. CONEXIÓN: Ruta ajustada
require_once __DIR__ . '/../../config/database.php';

// 3. OBTENCIÓN DE DATOS
try {
    $stmt = $pdo->query("SELECT * FROM armazones");
    $armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $armazones = [];
}

/** * 4.FILTROS */
if(isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = strtolower(trim($_GET['buscar']));
    $armazones = array_filter($armazones, function($a) use ($busqueda) {
        return strpos(strtolower($a['codigo'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['descripcion'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['marca_id'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['modelo'] ?? ''), $busqueda) !== false;
    });
}

if(isset($_GET['estado']) && $_GET['estado'] != "") {
    $estado_filtro = strtolower($_GET['estado']); 
    $armazones = array_filter($armazones, function($a) use ($estado_filtro) {
        return strtolower($a['estado'] ?? '') === $estado_filtro;
    });
}

/** * CONTADORES */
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
    <link rel="stylesheet" href="assets/css/inventario.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    
<header class="site-header">
    <div class="header-logo">
        <a href="/optometria-inventario/public/index.php?view=inventario">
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
            <li><a href="/optometria-inventario/public/index.php?view=agregar_armazon">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=reportes">Reportes</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout" class="text-danger">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container mt-4">

    <div class="mb-4">
        <h4 class="fw-semibold d-flex align-items-center">
            <svg width="24" height="24" fill="currentColor" class="me-2" viewBox="0 0 16 16"><path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.747L8.5 6.752V14.445l6.5-2.6V4.286zm-7.5 10.159V6.752L1.5 4.286v7.559l6.5 2.6z"/></svg>
            Filtro de Inventario - Armazones
        </h4>
        <small class="text-muted"><?= count($armazones) ?> armazones encontrados</small>
    </div>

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

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" action="index.php" class="flex-grow-1">
                <input type="hidden" name="view" value="inventario">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    </span>
                    <input type="text" name="buscar" class="form-control border-start-0" 
                        placeholder="Buscar por código, marca, modelo o descripción..." 
                        value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
                    <button class="btn btn-success" type="submit">Buscar</button>
                    <?php if(isset($_GET['buscar']) || isset($_GET['estado'])): ?>
                        <a href="index.php?view=inventario" class="btn btn-outline-secondary">Limpiar</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterMenu">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5v-2z"/></svg>
                    Filtros
                </button>
                <ul class="dropdown-menu" id="filterDropdown">
                    <li><a class="dropdown-item text-success fw-semibold" href="?view=inventario&estado=disponible">Disponible</a></li>
                    <li><a class="dropdown-item text-danger fw-semibold" href="?view=inventario&estado=baja">Vendido (Baja)</a></li>
                    <li><a class="dropdown-item text-warning fw-semibold" href="?view=inventario&estado=en_garantia">Reservado (Garantía)</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="?view=inventario">Quitar filtro</a></li>
                </ul>
            </div>
            <button type="button" class="btn btn-primary d-flex align-items-center gap-2" onclick="exportarPDF()">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/>
                    <path d="M10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7zm-3 2a1 1 0 1 1 2 0v3a1 1 0 1 1-2 0V9zm-3 1a1 1 0 1 1 2 0v2a1 1 0 1 1-2 0v-2z"/>
                </svg>
                Generar Reporte
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light">
                    <tr class="text-secondary small fw-bold">
                        <th>CÓDIGO</th>
                        <th class="text-start">DESCRIPCIÓN</th>
                        <th>ÁREA/MEDIDA</th>
                        <th>MARCA</th>
                        <th>MATERIAL</th>
                        <th>MODELO</th>
                        <th>PROVEEDOR</th>
                        <th>ESTADO</th>
                        <th>STOCK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($armazones)): ?>
                        <tr><td colspan="9" class="py-5 text-muted">No hay armazones registrados</td></tr>
                    <?php else: ?>
                        <?php foreach($armazones as $a): ?>
                            <tr>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($a["codigo"]) ?></td>
                                <td class="text-start"><?= htmlspecialchars($a["descripcion"]) ?></td>
                                <td><?= htmlspecialchars($a["area"]) ?></td>
                                <td><?= htmlspecialchars($a["marca_id"] ?? $a["marca"] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($a["material"]) ?></td>
                                <td><?= htmlspecialchars($a["modelo"]) ?></td>
                                <td><?= htmlspecialchars($a["proveedor_id"] ?? $a["proveedor"] ?? 'N/A') ?></td>
                                <td>
                                    <?php 
                                        $status = strtolower($a['estado']);
                                        $badge = ($status == 'disponible') ? 'bg-success-subtle text-success' : 
                                                 (($status == 'baja') ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning');
                                    ?>
                                    <span class="badge rounded-pill <?= $badge ?> px-3 text-capitalize"><?= $status ?></span>
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($a["cantidad_stock"] ?? $a["stock"] ?? 0) ?></td>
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

<script src="assets/js/inventario.js"></script>

<script>
function exportarPDF() {
    const urlParams = new URLSearchParams(window.location.search);
    const buscar = urlParams.get('buscar') || '';
    const estado = urlParams.get('estado') || '';

    // Ruta absoluta para evitar errores de navegación
    const url = `/optometria-inventario/public/generar_reporte.php?buscar=${encodeURIComponent(buscar)}&estado=${encodeURIComponent(estado)}`;
    
    console.log("Intentando abrir:", url); 
    window.open(url, '_blank');
}
</script>
</body>
</html>