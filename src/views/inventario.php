<?php
session_start();

// Si no hay sesión activa, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../../public/');
    exit;
}

// Conexión a la base de datos
require_once __DIR__ . '/../../config/database.php';

// Consulta de armazones (ajusta según tu tabla real en la BD)
$stmt = $pdo->query("SELECT * FROM armazones");
$armazones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema de Inventario - Óptica</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">

    <!-- LOGO + TITULO -->
    <div class="d-flex align-items-center">
      <img src="../../public/assets/img/Logo.jpeg"
           alt="Logo UAL"
           class="img-fluid me-3"
           style="max-height:50px;">
      <span class="navbar-brand fw-bold mb-0">
        Sistema de Inventario – Óptica
      </span>
    </div>

    <!-- BOTONES + USUARIO -->
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-light btn-sm fw-semibold">Inventario</button>
      <button class="btn btn-success btn-sm">Maquinaria</button>

      <!-- USUARIO DROPDOWN -->
      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
          <i class="bi bi-person-circle fs-5"></i>
          <?= htmlspecialchars($_SESSION['nombre_completo']) ?>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Perfil</a></li>
          <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Configuración</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <!-- ================= TITULO ================= -->
  <div class="mb-4">
    <h4 class="fw-semibold"><i class="bi bi-box-seam me-2"></i> Filtro de Inventario - Armazones</h4>
    <small class="text-muted"><?= count($armazones) ?> armazones encontrados</small>
  </div>

  <!-- ================= TABLA ================= -->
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
        <?php if(empty($armazones)): ?>
          <tr>
            <td colspan="9" class="text-center py-5">
              <i class="bi bi-box fs-1 text-muted"></i>
              <p class="mt-3 fw-semibold">No hay armazones registrados</p>
              <small class="text-muted">Cuando el cliente confirme el formato de inventario, se habilitará la carga de datos.</small>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach($armazones as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['codigo']) ?></td>
              <td><?= htmlspecialchars($a['descripcion']) ?></td>
              <td><?= htmlspecialchars($a['area']) ?></td>
              <td><?= htmlspecialchars($a['marca_id']) ?></td>
              <td><?= htmlspecialchars($a['material']) ?></td>
              <td><?= htmlspecialchars($a['modelo']) ?></td>
              <td><?= htmlspecialchars($a['proveedor_id']) ?></td>
              <td><?= htmlspecialchars($a['estado']) ?></td>
              <td class="text-center"><?= htmlspecialchars($a['cantidad_stock']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
