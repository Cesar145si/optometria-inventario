<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;

}

// Conexión a la base de datos
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT ID, NOMBRE FROM marcas_armazon");
$marcas = $stmt->fetchAll();

$stmt = $pdo->query("SELECT ID, NOMBRE FROM proveedores");
$provedoor = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="Viewport" content="width=device-width, initial-scale=1.0">
        <title>
            Agregar Armazón
        </title>
        <link href="/optometria-inventario/public/assets/css/style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="/optometria-inventario/public/assets/css/materiales.css">
        <script>
function showReason(checked) {
    if (checked) {
        let reason = document.getElementById("reason");
        reason.required = true;
        reason.disabled = false;
        reason.hidden = false;
        reason.style = "resize:none; height:45px; width:95%";
    } else {
        let reason = document.getElementById("reason");
        reason.required = false;
        reason.disabled = true;
        reason.hidden = true;
        reason.style = "resize:none; height:0px; width:95%;";
    }
}
        </script>
    </head>
    <body>

        <!-- HEADER -->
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
                <li><a href="/optometria-inventario/public/index.php?view=inventario">Armazones</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=Inventario_materiales">Inventario</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=garantias">Garantías</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=reportes">Reportes</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=admin">Usuarios</a></li>
            <li><a href="/optometria-inventario/public/index.php?view=logout">Salir</a></li>
            </ul>
        </nav>
    </header>

        <div>
            <form class="box" action="/optometria-inventario/src/views/classes/add_frame.php" method="post">
                <table>
                    <tr>
                        <th>Código <span class=required>*</span></th>
                        <th>Descripción</th>
                        <th>Area <span class=required>*</span></th>
                        <th>Marca <span class=required>*</span></th>
                        <th>Material <span class=required>*</span></th>
                        <th>Modelo <span class=required>*</span></th>
                        <th>Proveedor</th>
                        <th>Garantia</th>
                    </tr>
                    <tr>
                        <td><textarea name=codigo placeholder="Código" style="resize:none; height:50px; width:95%" required></textarea></td>
                        <td><textarea name=descripcion placeholder="Inserte su descripción aquí..." style="resize:none; height:50px; width:95%"></textarea></td>
                        <td><textarea name=area placeholder="Medida" style="resize:none; height:50px; width:95%" required></textarea></td>
                        <td>
                            <select name=marca style="resize:none; height:50px; width:95%" required>
<?php
if (empty($marcas)) {
    echo("<option hidden selected value=''>No hay marcas disponibles</option>");
} else {
    echo("<option hidden selected value=''>Seleccionar marca...</option>");
    foreach ($marcas as $marca) {
        echo("<option value='" . $marca['ID'] . "'>" . $marca['NOMBRE'] . "</option>");
    }
}
?>
                            </select>
                        </td>
                        <td><textarea name=material placeholder="Material" style="resize:none; height:50px; width:95%" required></textarea></td>
                        <td><textarea name=modelo placeholder="Modelo" style="resize:none; height:50px; width:95%" required></textarea></td>
                        <td>
                            <select name=proveedor style="resize:none; height:50px; width:95%">
<?php
if (empty($provedoor)) {
    echo("<option hidden selected value=''>No hay provedores disponibles</option>");
} else {
        echo("<option hidden selected value=''>Seleccionar provedor...</option>");
        foreach ($provedoor as $provedor) {
            echo("<option value='" . $provedor['ID'] . "'>" . $provedor['NOMBRE'] . "</option>");
        }
}
?>
                            </select>
                        </td>
                        <td>
                            <input type="checkbox" name=garantia id="garantiaBox" onclick="showReason(checked)">
                            <textarea name="reason" placeholder="Motivo por garantia" style="resize:none; height:0px; width:95%" hidden disabled id=reason required></textarea>
                        </td>
                    </tr>
                </table>
                <br>
                <input type="submit" class="submit">
            </form>
        </div>
<script>
// ===== MENÚ HAMBURGUESA =====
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