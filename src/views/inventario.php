<?php
session_start();

// 1. SEGURIDAD: Control de acceso
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

// 2. CONEXIÓN
require_once __DIR__ . '/../../config/database.php';

// 3. CONFIGURACIÓN DE PAGINACIÓN
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// 4. OBTENCIÓN DE DATOS
try {
    $stmt_todos = $pdo->query("SELECT * FROM armazones");
    $todos_los_armazones = $stmt_todos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $todos_los_armazones = [];
}

/** 5. APLICAR FILTROS */
$armazones_filtrados = $todos_los_armazones;

if(isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = strtolower(trim($_GET['buscar']));
    $armazones_filtrados = array_filter($armazones_filtrados, function($a) use ($busqueda) {
        return strpos(strtolower($a['codigo'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['descripcion'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['modelo'] ?? ''), $busqueda) !== false;
    });
}

if(isset($_GET['estado']) && $_GET['estado'] != "") {
    $estado_filtro = strtolower($_GET['estado']); 
    $armazones_filtrados = array_filter($armazones_filtrados, function($a) use ($estado_filtro) {
        return strtolower($a['estado'] ?? '') === $estado_filtro;
    });
}

/** 6. CONTADORES */
$disponibles = count(array_filter($armazones_filtrados, fn($a) => trim(strtolower($a['estado'] ?? '')) === 'disponible'));
$vendidos    = count(array_filter($armazones_filtrados, fn($a) => trim(strtolower($a['estado'] ?? '')) === 'baja'));
$reservados  = count(array_filter($armazones_filtrados, fn($a) => trim(strtolower($a['estado'] ?? '')) === 'en_garantia'));

/** 7. PAGINACIÓN */
$total_registros = count($armazones_filtrados);
$total_paginas = ceil($total_registros / $registros_por_pagina);
$armazones = array_slice($armazones_filtrados, $offset, $registros_por_pagina);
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
        <span></span><span></span><span></span>
    </button>
    <nav class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="index.php?view=agregar_armazon">Armazones</a></li>
            <li><a href="index.php?view=inventario">Inventario</a></li>
            <li><a href="index.php?view=garantias">Garantías</a></li>
            <li><a href="index.php?view=reportes">Reportes</a></li>
            <li><a href="index.php?view=admin">Usuarios</a></li>
            <li><a href="index.php?view=logout" class="text-danger">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container mt-4">

    <div class="mb-4">
        <h4 class="fw-semibold d-flex align-items-center">
            <svg width="24" height="24" fill="currentColor" class="me-2" viewBox="0 0 16 16"><path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.747L8.5 6.752V14.445l6.5-2.6V4.286zm-7.5 10.159V6.752L1.5 4.286v7.559l6.5 2.6z"/></svg>
            Filtro de Inventario - Armazones
        </h4>
        <small class="text-muted"><?= count($armazones) ?> registros mostrados</small>
    </div>

    <div class="row mb-4 text-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-success border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Disponibles</small><h3 class="fw-bold mb-0 text-success"><?= $disponibles ?></h3></div>
                    <svg width="32" height="32" fill="#3f9c63" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-danger border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Vendidos (Baja)</small><h3 class="fw-bold mb-0 text-danger"><?= $vendidos ?></h3></div>
                    <svg width="32" height="32" fill="#dc3545" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/></svg>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">En Garantía</small><h3 class="fw-bold mb-0 text-warning"><?= $reservados ?></h3></div>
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
                        placeholder="Buscar por código, marca, modelo..." 
                        value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
                    <button class="btn btn-success px-4" type="submit">Buscar</button>
                    <?php if(isset($_GET['buscar']) || isset($_GET['estado'])): ?>
                        <a href="index.php?view=inventario" class="btn btn-outline-secondary">Limpiar</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" id="filterMenu">
                    Filtros
                </button>
                <ul class="dropdown-menu" id="filterDropdown">
                    <li><a class="dropdown-item" href="?view=inventario&estado=disponible">Disponible</a></li>
                    <li><a class="dropdown-item" href="?view=inventario&estado=baja">Vendido</a></li>
                    <li><a class="dropdown-item" href="?view=inventario&estado=en_garantia">Garantía</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="?view=inventario">Quitar filtro</a></li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-primary d-flex align-items-center gap-2 shadow-sm" type="button" id="reporteMenu">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/></svg>
                    Generar Reporte
                </button>
                <ul class="dropdown-menu shadow border-0" id="reporteDropdown">
                    <li><h6 class="dropdown-header text-center fw-bold text-dark border-bottom mb-1 pb-2">Exportar registros de:</h6></li>
                    <li><a class="dropdown-item py-2" href="#" onclick="exportarMesActual()">Este mes (<?= date('F') ?>)</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="#" onclick="abrirModal()">Rango de fechas personalizado</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light">
                    <tr class="text-secondary small fw-bold">
                        <th>CÓDIGO</th>
                        <th class="text-start">DESCRIPCIÓN</th>
                        <th>MARCA</th>
                        <th>MODELO</th>
                        <th>ESTADO</th>
                        <th>STOCK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($armazones)): ?>
                        <tr><td colspan="6" class="py-5 text-muted">No se encontraron registros</td></tr>
                    <?php else: ?>
                        <?php foreach($armazones as $a): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($a["codigo"]) ?></td>
                                <td class="text-start small"><?= htmlspecialchars($a["descripcion"]) ?></td>
                                <td><?= htmlspecialchars($a["marca_id"] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($a["modelo"]) ?></td>
                                <td>
                                    <?php 
                                        $status = strtolower($a['estado']);
                                        $badge = ($status == 'disponible') ? 'bg-success' : (($status == 'baja') ? 'bg-danger' : 'bg-warning');
                                    ?>
                                    <span class="badge <?= $badge ?> text-capitalize"><?= $status ?></span>
                                </td>
                                <td class="fw-bold"><?= $a["cantidad_stock"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <small class="text-muted">Página <?= $pagina_actual ?> de <?= $total_paginas ?></small>
            <div class="btn-group gap-1">
                <?php $params = $_GET; ?>
                <?php if ($pagina_actual > 1): ?>
                    <?php $params['pagina'] = $pagina_actual - 1; ?>
                    <a href="?<?= http_build_query($params) ?>" class="btn btn-outline-secondary btn-sm">Anterior</a>
                <?php endif; ?>
                
                <button class="btn btn-success btn-sm disabled"><?= $pagina_actual ?></button>

                <?php if ($pagina_actual < $total_paginas): ?>
                    <?php $params['pagina'] = $pagina_actual + 1; ?>
                    <a href="?<?= http_build_query($params) ?>" class="btn btn-outline-secondary btn-sm">Siguiente</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div id="modalRangoFechas" class="custom-modal">
    <div class="modal-overlay" onclick="cerrarModal()"></div>
    <div class="modal-content shadow">
        <div class="modal-header bg-primary text-white">
            <h5 class="fw-semibold">Seleccionar Rango</h5>
            <button type="button" class="btn-close-white" onclick="cerrarModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="small fw-bold">Fecha Inicio:</label>
                <input type="date" id="fechaInicio" class="form-control">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Fecha Fin:</label>
                <input type="date" id="fechaFin" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-light btn-sm" onclick="cerrarModal()">Cancelar</button>
            <button type="button" class="btn btn-primary btn-sm px-4" onclick="exportarPorRango()">Generar PDF</button>
        </div>
    </div>
</div>

<script src="assets/js/inventario.js"></script>

</body>
</html>