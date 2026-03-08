<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

session_start();

$view = $_GET['view'] ?? 'login';

// ── Vistas públicas (no requieren sesión) ────────────────────────────────────
$vistas_publicas = ['login'];

// ── Mapa vista → permiso requerido ───────────────────────────────────────────
// Los permisos deben coincidir exactamente con la columna "descripcion" en tabla permisos.
// Admin (rol_id=1) salta esta verificación y accede a todo.
$permisos_requeridos = [
    'inventario'            => 'ver_armazones',
    'agregar_armazon'       => 'editar_armazones',
    'Inventario_materiales' => 'ver_inventario',
    'garantias'             => 'gestionar_garantias',
    'reportes'              => 'ver_reportes',
    'admin'                 => 'gestionar_usuarios',
    'guardar_usuario'       => 'gestionar_usuarios',
    'toggle_usuario'        => 'gestionar_usuarios',
    'guardar_garantia'      => 'gestionar_garantias',
    'eliminar_garantia'     => 'gestionar_garantias',
    'estado_garantia'       => 'gestionar_garantias',
    'logout'                => null,
];

// ── Logout ───────────────────────────────────────────────────────────────────
if ($view === 'logout') {
    session_destroy();
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

// ── Vistas no reconocidas → 404 ───────────────────────────────────────────────
$vistas_permitidas = array_merge($vistas_publicas, array_keys($permisos_requeridos));
if (!in_array($view, $vistas_permitidas)) {
    http_response_code(404);
    echo "<h1 style='text-align:center;margin-top:50px;'>404 — Página no encontrada</h1>";
    exit;
}

// ── Vistas públicas: servir sin más ──────────────────────────────────────────
if (in_array($view, $vistas_publicas)) {
    require_once __DIR__ . '/../src/views/' . $view . '.php';
    exit;
}

// ── A partir de aquí: requiere sesión ────────────────────────────────────────
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

// ── Admin (rol_id = 1): acceso total ─────────────────────────────────────────
$es_admin = (isset($_SESSION['rol']) && (int)$_SESSION['rol'] === 1);

// ── Verificar permiso requerido para la vista ────────────────────────────────
$permiso_necesario = $permisos_requeridos[$view] ?? null;

if (!$es_admin && $permiso_necesario !== null) {
    $permisos_usuario = $_SESSION['permisos'] ?? [];
    if (!in_array($permiso_necesario, $permisos_usuario)) {
        http_response_code(403);
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Acceso denegado</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light d-flex justify-content-center align-items-center" style="min-height:100vh">
            <div class="text-center">
                <h1 class="display-1 text-danger fw-bold">403</h1>
                <h4 class="mb-3">No tienes permiso para acceder a esta sección</h4>
                <p class="text-muted mb-4">Tu cuenta no tiene el permiso <code><?= htmlspecialchars($permiso_necesario) ?></code>.</p>
                <a href="/optometria-inventario/public/index.php?view=inventario" class="btn btn-success">
                    Volver al inicio
                </a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// ── Servir la vista ───────────────────────────────────────────────────────────
require_once __DIR__ . '/../src/views/' . $view . '.php';

