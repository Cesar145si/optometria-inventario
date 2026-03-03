<?php
/**
 * guardar_usuario.php
 * Endpoint POST — crear usuario con permisos desde el panel admin.
 * Ubicación esperada: /src/views/guardar_usuario.php
 * (index.php lo carga igual que las otras vistas)
 */


require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// ── 1. Autenticación ────────────────────────────────────────────────────────
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'msg' => 'No autenticado.']);
    exit;
}

// ── 2. Solo POST ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido.']);
    exit;
}

// ── 3. Leer y validar campos ─────────────────────────────────────────────────
$nombre   = trim($_POST['nombre']   ?? '');
$username = trim($_POST['username'] ?? '');
$password =      $_POST['password'] ?? '';
$permisos = $_POST['permisos'] ?? [];   // array de IDs de permisos

if (!$nombre || !$username || !$password) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'msg' => 'Nombre, usuario y contraseña son obligatorios.']);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'msg' => 'La contraseña debe tener al menos 6 caracteres.']);
    exit;
}

// ── 4. Verificar que el username no esté tomado ───────────────────────────────
$check = $pdo->prepare("SELECT id FROM usuarios WHERE username = :u");
$check->execute(['u' => $username]);
if ($check->fetch()) {
    http_response_code(409);
    echo json_encode(['ok' => false, 'msg' => "El usuario \"$username\" ya existe."]);
    exit;
}

// ── 5. Obtener o crear el rol "invitado" ──────────────────────────────────────
$stmtRol = $pdo->prepare("SELECT id FROM roles WHERE nombre = 'invitado'");
$stmtRol->execute();
$rol = $stmtRol->fetch();

if (!$rol) {
    // Crear el rol si todavía no existe (primera vez)
    $pdo->exec("INSERT INTO roles (nombre) VALUES ('invitado')");
    $rolId = (int) $pdo->lastInsertId();
} else {
    $rolId = (int) $rol['id'];
}

// ── 6. Insertar usuario ───────────────────────────────────────────────────────
try {
    $pdo->beginTransaction();

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $ins = $pdo->prepare("
        INSERT INTO usuarios (username, password_hash, nombre_completo, rol_id, activo, creado_por)
        VALUES (:u, :h, :n, :r, 1, :cp)
    ");
    $ins->execute([
        'u'  => $username,
        'h'  => $hash,
        'n'  => $nombre,
        'r'  => $rolId,
        'cp' => $_SESSION['usuario_id'],
    ]);
    $nuevoId = (int) $pdo->lastInsertId();

    // ── 7. Insertar permisos seleccionados ────────────────────────────────────
    if (!empty($permisos)) {
        $insPerm = $pdo->prepare("
            INSERT IGNORE INTO usuario_permisos (usuario_id, permiso_id)
            VALUES (:uid, :pid)
        ");
        foreach ($permisos as $pid) {
            $pid = (int) $pid;
            if ($pid > 0) {
                $insPerm->execute(['uid' => $nuevoId, 'pid' => $pid]);
            }
        }
    }

    $pdo->commit();

    echo json_encode([
        'ok'      => true,
        'msg'     => 'Usuario creado correctamente.',
        'usuario' => [
            'id'     => $nuevoId,
            'nombre' => $nombre,
            'alias'  => $username,
        ]
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Error al guardar: ' . $e->getMessage()]);
}
