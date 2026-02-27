<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// Sistema de enrutamiento básico
$view = isset($_GET['view']) ? $_GET['view'] : 'login';

// Vistas seguras permitidas
$vistas_permitidas = [
    'login',
    'inventario',
    'Inventario_materiales',
    'admin',
    'agregar_armazon',
    'garantias',
    'reportes',
    'logout'
];

if (in_array($view, $vistas_permitidas)) {
    require_once __DIR__ . '/../src/views/' . $view . '.php';
} else {
    http_response_code(404);
    echo "<h1 style='text-align:center; margin-top:50px;'>Error 404 - Página no encontrada</h1>";
}
?>









