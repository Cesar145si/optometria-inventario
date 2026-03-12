<?php
// ============================================================
// src/views/classes/editar_armazon_guardar.php
// Endpoint POST — actualizar armazón existente con PDO.
// ============================================================

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /optometria-inventario/public/index.php?view=inventario');
    exit;
}

$id          = intval($_POST['id'] ?? 0);
$codigo      = trim($_POST['codigo']      ?? '');
$area        = trim($_POST['area']        ?? '');
$marca_id    = intval($_POST['marca']     ?? 0);
$material    = trim($_POST['material']    ?? '');
$modelo      = trim($_POST['modelo']      ?? '');
$desc        = trim($_POST['descripcion'] ?? '') ?: null;
$stock       = max(0, intval($_POST['stock'] ?? 0));
$costo       = !empty($_POST['costo']) ? floatval($_POST['costo']) : null;
$estado      = $_POST['estado'] ?? 'disponible';
$garantia    = isset($_POST['garantia']) ? 1 : 0;
$proveedor_id = !empty($_POST['proveedor']) ? intval($_POST['proveedor']) : null;

$estados_validos = ['disponible', 'dañado', 'en_garantia', 'baja'];

$errores = [];
if ($id <= 0)       $errores[] = 'ID inválido.';
if (!$codigo)       $errores[] = 'El código es obligatorio.';
if (!$area)         $errores[] = 'El área es obligatoria.';
if ($marca_id <= 0) $errores[] = 'Selecciona una marca.';
if (!$material)     $errores[] = 'El material es obligatorio.';
if (!$modelo)       $errores[] = 'El modelo es obligatorio.';
if (!in_array($estado, $estados_validos)) $errores[] = 'Estado inválido.';

if (!empty($errores)) {
    $msg = urlencode(implode(' ', $errores));
    header('Location: /optometria-inventario/public/index.php?view=editar_armazon&id=' . $id . '&error=' . $msg);
    exit;
}

try {
    // Verificar código duplicado (ignorando el mismo registro)
    $chk = $pdo->prepare('SELECT id FROM armazones WHERE codigo = :codigo AND id != :id');
    $chk->execute(['codigo' => $codigo, 'id' => $id]);
    if ($chk->fetch()) {
        $msg = urlencode('El código "' . $codigo . '" ya está en uso.');
        header('Location: /optometria-inventario/public/index.php?view=editar_armazon&id=' . $id . '&error=' . $msg);
        exit;
    }

    $stmt = $pdo->prepare('
        UPDATE armazones SET
            codigo         = :codigo,
            descripcion    = :descripcion,
            area           = :area,
            marca_id       = :marca_id,
            material       = :material,
            modelo         = :modelo,
            proveedor_id   = :proveedor_id,
            tiene_garantia = :tiene_garantia,
            cantidad_stock = :cantidad_stock,
            costo          = :costo,
            estado         = :estado
        WHERE id = :id
    ');
    $stmt->execute([
        'codigo'         => $codigo,
        'descripcion'    => $desc,
        'area'           => $area,
        'marca_id'       => $marca_id,
        'material'       => $material,
        'modelo'         => $modelo,
        'proveedor_id'   => $proveedor_id,
        'tiene_garantia' => $garantia,
        'cantidad_stock' => $stock,
        'costo'          => $costo,
        'estado'         => $estado,
        'id'             => $id,
    ]);

    header('Location: /optometria-inventario/public/index.php?view=inventario&ok=1');
    exit;

} catch (PDOException $e) {
    $msg = urlencode('Error al actualizar el armazón.');
    header('Location: /optometria-inventario/public/index.php?view=editar_armazon&id=' . $id . '&error=' . $msg);
    exit;
}