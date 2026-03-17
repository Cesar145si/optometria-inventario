<?php
// ============================================================
// src/views/classes/add_frame.php
// Endpoint POST — Insertar un nuevo armazón.
//
// CORRECCIONES aplicadas:
//   - PDO con prepared statements (elimina SQL injection)
//   - Validación de campos obligatorios antes del INSERT
//   - Campo 'costo' incluido (antes siempre era NULL)
//   - Redirect con mensaje de error vía GET para mostrarlo en
//     agregar_armazon.php si algo falla
// ============================================================

// Sesión iniciada por index.php; solo verificamos que exista
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header('Location: /optometria-inventario/public/index.php?view=login');
    exit;
}

require_once __DIR__ . '/../../../config/database.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /optometria-inventario/public/index.php?view=agregar_armazon');
    exit;
}

// ── Leer y sanear campos ────────────────────────────────────
$codigo    = trim($_POST['codigo']      ?? '');
$desc      = trim($_POST['descripcion'] ?? '') ?: null;
$area      = trim($_POST['area']        ?? '');
$marca_id  = intval($_POST['marca']     ?? 0);
$material  = trim($_POST['material']    ?? '');
$modelo    = trim($_POST['modelo']      ?? '');
$garantia  = isset($_POST['garantia']) ? 1 : 0;
$stock     = max(0, intval($_POST['stock'] ?? 1));
$costo     = !empty($_POST['costo']) ? floatval($_POST['costo']) : null;

// Si tiene garantía el estado inicial es 'en_garantia', si no 'disponible'
$estado_inicial = $garantia ? 'en_garantia' : 'disponible';

// proveedor_id puede venir vacío (sin proveedor)
$proveedor_id = !empty($_POST['proveedor']) ? intval($_POST['proveedor']) : null;

$created_by = (int)$_SESSION['usuario_id'];

// ── Validar obligatorios ─────────────────────────────────────
$errores = [];
if (!$codigo)   $errores[] = 'El código es obligatorio.';
if (!$area)     $errores[] = 'El área es obligatoria.';
if ($marca_id <= 0) $errores[] = 'Selecciona una marca.';
if (!$material) $errores[] = 'El material es obligatorio.';
if (!$modelo)   $errores[] = 'El modelo es obligatorio.';

if (!empty($errores)) {
    $msg = urlencode(implode(' ', $errores));
    header('Location: /optometria-inventario/public/index.php?view=agregar_armazon&error=' . $msg);
    exit;
}

// ── Verificar que el código no esté duplicado ────────────────
try {
    $chk = $pdo->prepare('SELECT id FROM armazones WHERE codigo = :codigo');
    $chk->execute(['codigo' => $codigo]);
    if ($chk->fetch()) {
        $msg = urlencode('El código "' . $codigo . '" ya existe. Usa otro código.');
        header('Location: /optometria-inventario/public/index.php?view=agregar_armazon&error=' . $msg);
        exit;
    }

    // ── INSERT con prepared statement ────────────────────────
    $stmt = $pdo->prepare('
        INSERT INTO armazones
            (codigo, descripcion, area, marca_id, material, modelo,
             proveedor_id, tiene_garantia, cantidad_stock, costo,
             estado, created_by)
        VALUES
            (:codigo, :descripcion, :area, :marca_id, :material, :modelo,
             :proveedor_id, :tiene_garantia, :cantidad_stock, :costo,
             :estado, :created_by)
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
        'estado'         => $estado_inicial,
        'created_by'     => $created_by,
    ]);

    header('Location: /optometria-inventario/public/index.php?view=inventario&ok=1');
    exit;

} catch (PDOException $e) {
    $msg = urlencode('Error al guardar el armazón. Intenta de nuevo.');
    header('Location: /optometria-inventario/public/index.php?view=agregar_armazon&error=' . $msg);
    exit;
}