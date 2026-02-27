<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventario Materiales</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
</head>
<body>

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
            <li><a href="/optometria-inventario/public/index.php?view=inventario">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales" class=active>Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=reportes">Reportes</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
        </ul>
    </nav>
</header>

<div class="container py-5">
    <h2 class="mb-4 text-center">Inventario Clínica de Optometría</h2>
    <div class="row g-4">

        <div class="col-md-4 d-flex">
            <div class="card shadow-sm">
                <img src="/optometria-inventario/public/assets/img/autorrefractometro.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Autorrefractómetro</h5>
                    <div class="contenido">
                        <p class="card-text text-muted small">
                            Equipo utilizado para medir automáticamente el error refractivo del paciente
                            y determinar la graduación preliminar.
                        </p>
                        <hr>
                        <p>Total: 5</p>
                        <p class="text-success">En servicio: 4</p>
                        <p class="text-danger alert-mantenimiento">⚠ En espera: 1</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="card shadow-sm">
                <img src="/optometria-inventario/public/assets/img/foroptero.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Foróptero</h5>
                    <div class="contenido">
                        <p class="card-text text-muted small">
                            Se utilizan para la refracción del ojo durante la prueba de la vista,
                            para medir el error refractivo de una persona y determinar su prescripción de gafas.
                        </p>
                        <hr>
                        <p>Total: 3</p>
                        <p class="text-success">En servicio: 3</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="card shadow-sm">
                <img src="/optometria-inventario/public/assets/img/lensometro.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Lensómetro</h5>
                    <div class="contenido">
                        <p class="card-text text-muted small">
                            Es útil para establecer y verificar una prescripción refractiva
                            de referencia antes de un examen de la vista.
                        </p>
                        <hr>
                        <p>Total: 2</p>
                        <p class="text-success">En servicio: 1</p>
                        <p class="text-danger alert-mantenimiento">⚠ En espera: 1</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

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