<?php
session_start();

// 1. SEGURIDAD: Control de acceso del equipo
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

// 2. CONEXIÓN: Ruta ajustada a tu nueva estructura
require_once __DIR__ . '/../../config/database.php';

// 3. OBTENCIÓN DE DATOS: Reemplaza las 100 líneas de datos manuales
try {
    $stmt = $pdo->query("SELECT * FROM armazones");
    $armazones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $armazones = [];
}

/** * 4. TUS FILTROS (Mantenidos exactamente como los programaste)
 */
// Filtro de búsqueda por texto
if(isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = strtolower(trim($_GET['buscar']));
    $armazones = array_filter($armazones, function($a) use ($busqueda) {
        return strpos(strtolower($a['codigo'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['descripcion'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['marca_id'] ?? ''), $busqueda) !== false ||
               strpos(strtolower($a['modelo'] ?? ''), $busqueda) !== false;
    });
}

// Filtro por estado (Sincronizado con la BD)
if(isset($_GET['estado']) && $_GET['estado'] != "") {
    $estado_filtro = strtolower($_GET['estado']); // Convertimos a minúsculas
    $armazones = array_filter($armazones, function($a) use ($estado_filtro) {
        // Comparamos minúscula con minúscula
        return strtolower($a['estado'] ?? '') === $estado_filtro;
    });
}

/** * 5. TUS CONTADORES (Sincronizados con los nombres de la BD) */
$disponibles = count(array_filter($armazones, fn($a) => strtolower($a['estado'] ?? '') == 'disponible'));
$vendidos    = count(array_filter($armazones, fn($a) => strtolower($a['estado'] ?? '') == 'baja'));
$reservados  = count(array_filter($armazones, fn($a) => strtolower($a['estado'] ?? '') == 'en_garantia'));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inventario - Óptica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">
    <div class="d-flex align-items-center">
      <img src="../../public/assets/img/Logo.jpeg" alt="Logo" class="img-fluid me-3" style="max-height:50px;">
      <span class="navbar-brand fw-bold mb-0">Sistema de Inventario – Óptica</span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a href="index.php?view=inventario" class="btn btn-light btn-sm fw-semibold">Inventario</a>
      <a href="index.php?view=agregar_armazon" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Nuevo Armazón
        </a>
      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle fs-5"></i>
          <?= $_SESSION['usuario_nombre'] ?? 'Admin' ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item text-danger" href="index.php?view=logout"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4" style="max-width:1150px;">

    <div class="mb-4">
        <h4 class="fw-semibold"><i class="bi bi-box-seam me-2"></i> Filtro de Inventario - Armazones</h4>
        <small class="text-muted"><?= count($armazones) ?> armazones encontrados</small>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-success border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">No han salido</small><h3 class="fw-bold mb-0"><?= $disponibles ?></h3></div>
                    <i class="bi bi-check-circle-fill text-success fs-2"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-danger border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Ya salieron</small><h3 class="fw-bold mb-0"><?= $vendidos ?></h3></div>
                    <i class="bi bi-x-circle-fill text-danger fs-2"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-warning border-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><small class="text-muted">Reservados</small><h3 class="fw-bold mb-0"><?= $reservados ?></h3></div>
                    <i class="bi bi-clock-fill text-warning fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" action="index.php" class="flex-grow-1">
                <input type="hidden" name="view" value="inventario">

                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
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
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-funnel"></i> Filtros
                </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?view=inventario&estado=disponible">Disponible</a></li>
                        <li><a class="dropdown-item" href="?view=inventario&estado=baja">Vendido (Baja)</a></li>
                        <li><a class="dropdown-item" href="?view=inventario&estado=en_garantia">Reservado (Garantía)</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="?view=inventario">Quitar filtro</a></li>
                    </ul>
            </div>
            <button class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph"></i> Generar Reporte</button>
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
                                        $status = $a['estado'];
                                        $badge = ($status == 'Disponible') ? 'bg-success-subtle text-success' : 
                                                 (($status == 'Vendido') ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning');
                                    ?>
                                    <span class="badge rounded-pill <?= $badge ?> px-3"><?= $status ?></span>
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
            <div class="btn-group">
                <button class="btn btn-outline-secondary btn-sm">Anterior</button>
                <button class="btn btn-success btn-sm">1</button>
                <button class="btn btn-outline-secondary btn-sm">Siguiente</button>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</body>
</html>