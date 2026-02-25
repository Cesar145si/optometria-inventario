<?php
$armazones = []; // Modo diseño
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema de Inventario - Óptica</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons.css">

</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid">

    <!-- LOGO + TITULO -->
    <div class="d-flex align-items-center">
      <img src="img/Logo.jpeg"
           alt="Logo UAL"
           class="img-fluid me-3"
           style="max-height:50px;">
      <span class="navbar-brand fw-bold mb-0">
        Sistema de Inventario – Óptica
      </span>
    </div>

    <!-- BOTONES + USUARIO -->
    <div class="d-flex align-items-center gap-3">

      <button class="btn btn-light btn-sm fw-semibold">
        Inventario
      </button>

      <button class="btn btn-success btn-sm">
        Maquinaria
      </button>

      <!-- USUARIO DROPDOWN -->
      <div class="dropdown">
        <button class="btn btn-success dropdown-toggle d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
          <i class="bi bi-person-circle fs-5"></i>
          Admin
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="#">
              <i class="bi bi-person me-2"></i> Perfil
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="#">
              <i class="bi bi-gear me-2"></i> Configuración
            </a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item text-danger" href="#">
              <i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión
            </a>
          </li>
        </ul>
      </div>

    </div>
  </div>
</nav>
<div class="container mt-4">

  <!-- ================= TITULO ================= -->
  <div class="mb-4">
    <h4 class="fw-semibold">
      <i class="bi bi-box-seam me-2"></i>
      Filtro de Inventario - Armazones
    </h4>
    <small class="text-muted">0 de 0 armazones encontrados</small>
  </div>

  <!-- ================= TARJETAS ================= -->
  <div class="row mb-4">

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">No han salido</small>
            <h3 class="fw-bold mb-0">0</h3>
          </div>
          <i class="bi bi-check-circle-fill text-success fs-2"></i>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Ya salieron</small>
            <h3 class="fw-bold mb-0">0</h3>
          </div>
          <i class="bi bi-x-circle-fill text-danger fs-2"></i>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <small class="text-muted">Reservados</small>
            <h3 class="fw-bold mb-0">0</h3>
          </div>
          <i class="bi bi-clock-fill text-warning fs-2"></i>
        </div>
      </div>
    </div>

  </div>

  <!-- ================= BUSCADOR Y BOTONES ================= -->
  <div class="card shadow-sm mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

      <div class="input-group w-50">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" placeholder="Buscar por código, marca, modelo o descripción...">
      </div>

      <div class="d-flex gap-2">

        <button class="btn btn-outline-secondary">
          <i class="bi bi-funnel"></i> Filtros
        </button>

        <!-- NUEVO BOTÓN -->
        <button class="btn btn-primary">
          <i class="bi bi-file-earmark-bar-graph"></i> Generar Reporte
        </button>

      </div>

    </div>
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
              <small class="text-muted">
                Cuando el cliente confirme el formato de inventario, se habilitará la carga de datos.
              </small>
            </td>
          </tr>
        <?php endif; ?>

        </tbody>
      </table>
    </div>

    <!-- ================= PAGINACIÓN ================= -->
    <div class="card-footer d-flex justify-content-between align-items-center">
      <small class="text-muted">Mostrando 0 de 0 registros</small>
      <div>
        <button class="btn btn-outline-secondary btn-sm">Anterior</button>
        <button class="btn btn-success btn-sm">1</button>
        <button class="btn btn-outline-secondary btn-sm">Siguiente</button>
      </div>
    </div>

  </div>

</div>

</body>
</html>