<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT * FROM armazones");
$armazones = $stmt->fetchAll();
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
            <li><a href="/optometria-inventario/public/index.php?view=inventario" class=active>Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=reportes">Reportes</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container mt-4">
  <div class="mb-4">
    <h4 class="fw-semibold"><i class="bi bi-box-seam me-2"></i> Filtro de Inventario - Armazones</h4>
    <small class="text-muted"><?= count($armazones) ?> armazones encontrados</small> <a href="/optometria-inventario/public/index.php?view=agregar_armazon"><button class="btn btn" style="background:linear-gradient(90deg,#2A6F44,#3f9c63); color:white; border-color:white;"><b>+</b></button></a>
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
              <td><?= htmlspecialchars(null !== $a['descripcion'] ? $a['descripcion'] : "--") ?></td>
              <td><?= htmlspecialchars($a['area']) ?></td>
              <td><?= htmlspecialchars($a['marca_id']) ?></td>
              <td><?= htmlspecialchars($a['material']) ?></td>
              <td><?= htmlspecialchars($a['modelo']) ?></td>
              <td><?= htmlspecialchars(null !== $a['proveedor_id'] ? $a['proveedor_id'] : "") ?></td>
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
</script>
</body>
</html>