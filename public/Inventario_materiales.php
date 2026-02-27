<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optistock/public');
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
<link rel="stylesheet" href="/optistock/public/assets/css/materiales.css">  

</head>
<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="header-logo">
            <a href="inventario.php">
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
                <li><a href="inventario.php"> Armazones</a></li>
                <li><a href="Inventario_materiales.php" class="active"> Inventario</a></li>
                <li><a href="garantias.php"> Garantías</a></li>
                <li><a href="reportes.php"> Reportes</a></li>
                <li><a href="admin.php"> Usuarios</a></li>
                <li><a href="../src/views/logout.php"> Salir</a></li>
            </ul>
        </nav>
    </header>

        <!-- Menú desplegable -->
        <nav class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="armazones.html"> Armazones</a></li>
                <li><a href="Inventario_materiales.html" class="active"> Inventario</a></li>
                <li><a href="citas.html"> Citas</a></li>
                <li><a href="reportes.html"> Reportes</a></li>
                <li><a href="admin.html"> Usuarios</a></li>
                <li><a href="index.html"> Salir</a></li>
            </ul>
        </nav>
    </header>

    <div class="container py-5">
        <h2 class="mb-4 text-center">Inventario Clínica de Optometría</h2>
        <div class="row g-4">
            <!-- Material 1 -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm">
                    <img src="assets/img/autorrefractometro.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Autorrefractómetro</h5>
                        <div class="contenido">
                            <!-- AQUÍ VA LA DESCRIPCIÓN -->
                            <p class="card-text text-muted small">
                                Equipo utilizado para medir automáticamente el error refractivo del paciente 
                                y determinar la graduación preliminar.
                            </p>

                            <hr>

                            <p>Total: 5</p>
                            <p class="text-success">En servicio: 4</p>
                            <p class="text-danger alert-mantenimiento">
                                ⚠ En espera: 1
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Material 2 -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm">
                    <img src="assets/img/foroptero.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Foróptero</h5>
                            <div class="contenido">
                            <!-- AQUÍ VA LA DESCRIPCIÓN -->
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
            <!-- Material 3 -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm">
                    <img src="assets/img/lensometro.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Lensómetro</h5>
                            <div class="contenido">
                            <!-- AQUÍ VA LA DESCRIPCIÓN -->
                            <p class="card-text text-muted small">
                                Es útil para establecer y verificar una prescripción refractiva
                                de referencia antes de un examen de la vista.
                            </p>

                            <hr>

                            <p>Total: 2</p>
                            <p class="text-success">En servicio: 1</p>
                            <p class="text-danger alert-mantenimiento">
                                ⚠ En espera: 1
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
const toggle = document.getElementById("menuToggle");
const menu = document.getElementById("mobileMenu");

toggle.addEventListener("click", (e) => {
    e.stopPropagation();
    menu.classList.toggle("show");
    toggle.classList.toggle("open");
});

// cerrar al hacer click fuera
document.addEventListener("click", (e) => {
    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove("show");
        toggle.classList.remove("open");
    }
});
</script>
</body>
</html>