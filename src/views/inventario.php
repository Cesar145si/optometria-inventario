<?php
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// 1. CONFIGURACIÓN DE PAGINACIÓN (Recuperada)
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// 2. OBTENER DATOS
try {
    $stmt = $pdo->query("
        SELECT a.*, m.nombre AS nombre_marca, p.nombre AS nombre_proveedor
        FROM armazones a
        LEFT JOIN marcas_armazon m ON m.id = a.marca_id
        LEFT JOIN proveedores p    ON p.id = a.proveedor_id
    ");
    $todos_los_armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $todos_los_armazones = [];
}

// 3. APLICAR FILTROS (Corregidos)
$armazones_filtrados = $todos_los_armazones;

if (isset($_GET['buscar']) && trim($_GET['buscar']) != "") {
    $busqueda = strtolower(trim($_GET['buscar']));
    $armazones_filtrados = array_filter($armazones_filtrados, function($a) use ($busqueda) {
        return strpos(strtolower($a['codigo'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['descripcion'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['modelo'] ?? ''), $busqueda) !== false;
    });
}

if (isset($_GET['estado']) && $_GET['estado'] != "") {
    $estado_filtro = strtolower($_GET['estado']);
    $armazones_filtrados = array_filter($armazones_filtrados, function($a) use ($estado_filtro) {
        return strtolower($a['estado'] ?? '') === $estado_filtro;
    });
}

// 4. CONTADORES Y PAGINACIÓN
$disponibles = count(array_filter($armazones_filtrados, function($a) {
    return trim(strtolower($a['estado'] ?? '')) === 'disponible';
}));

$total_registros = count($armazones_filtrados);
$total_paginas = ceil($total_registros / $registros_por_pagina);
if ($total_paginas == 0) $total_paginas = 1; // Evita mostrar "Página 1 de 0"

$armazones = array_slice($armazones_filtrados, $offset, $registros_por_pagina);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inventario - Óptica</title>
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/bootstrap-icons.css">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/inventario.css"> 
</head>
<body class="bg-light">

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
            <li><a href="/optometria-inventario/public/index.php?view=inventario" class="active">Inventario de Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario de Equipos</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container mt-4">

    <div class="mb-4">
        <h4 class="fw-semibold"><i class="bi bi-box-seam me-2"></i> Inventario - Armazones</h4>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body d-flex align-items-center gap-2 flex-nowrap">
            <form method="GET" action="/optometria-inventario/public/index.php" class="flex-grow-1 mb-0">
                <input type="hidden" name="view" value="inventario">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="buscar" class="form-control border-start-0"
                        placeholder="Buscar por código, marca o modelo..."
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

            <div class="dropdown flex-shrink-0">
                <button class="btn btn-primary dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-file-earmark-bar-graph"></i> Reportes
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" id="reporteDropdown">
                    <li><h6 class="dropdown-header text-center fw-bold text-dark border-bottom mb-1 pb-2">Exportar de:</h6></li>
                    <li><a class="dropdown-item py-2" href="#" onclick="exportarMesActual()">Este mes (<?= date('F') ?>)</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="#" onclick="abrirModal()">Rango personalizado</a></li>
                </ul>
            </div>

            <a href="/optometria-inventario/public/index.php?view=agregar_armazon" class="flex-shrink-0">
                <button class="btn" style="background: #2e7d32; color: white;"><b>+</b></button>
            </a>
        </div>
    </div>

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
                                <p class="mt-3 fw-semibold">No hay armazones registrados o no coinciden con la búsqueda</p>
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
                                <td><?= htmlspecialchars($a['area'] ?? '--') ?></td>
                                <td><?= htmlspecialchars($a['nombre_marca'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($a['material'] ?? '--') ?></td>
                                <td><?= htmlspecialchars($a['modelo']) ?></td>
                                <td><?= htmlspecialchars($a['nombre_proveedor'] ?? '--') ?></td>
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
        <div class="modal-header">
            <h5 class="fw-semibold m-0">Seleccionar Rango</h5>
            <button type="button" class="btn-close-white" onclick="cerrarModal()">✕</button>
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
        <div class="modal-footer d-flex justify-content-end gap-2 border-top pt-3">
            <button type="button" class="btn btn-light btn-sm" onclick="cerrarModal()">Cancelar</button>
            <button type="button" class="btn btn-success btn-sm px-4" onclick="exportarPorRango()">Generar PDF</button>
        </div>
    </div>
</div>

<script src="/optometria-inventario/public/assets/js/bootstrap.bundle.min.js"></script>
<script src="/optometria-inventario/public/assets/js/inventario.js"></script>

</body>
</html>