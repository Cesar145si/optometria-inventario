<?php


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../config/database.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id, password_hash, nombre, apellido_paterno, apellido_materno, rol_id AS rol FROM usuarios WHERE username = :user AND activo = 1");
        $stmt->execute(['user' => $username]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            $_SESSION['usuario_id']        = $usuario['id'];
            $_SESSION['nombre_completo']   = trim($usuario['nombre'] . ' ' . $usuario['apellido_paterno'] . ' ' . $usuario['apellido_materno']);
            $_SESSION['rol']              = $usuario['rol'];

            // Cargar permisos del usuario en sesión para el middleware
            $stmtPerms = $pdo->prepare("
                SELECT p.descripcion
                FROM usuario_permisos up
                JOIN permisos p ON p.id = up.permiso_id
                WHERE up.usuario_id = :uid
            ");
            $stmtPerms->execute(['uid' => $usuario['id']]);
            $_SESSION['permisos'] = $stmtPerms->fetchAll(PDO::FETCH_COLUMN);

            header('Location: /optometria-inventario/public/index.php?view=inventario');
            exit;
        } else {
            $error = 'Credenciales incorrectas. Verifica el usuario y la contraseña.';
        }
    } else {
        $error = 'Debes ingresar usuario y contraseña.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - OptiStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/style.css">
    <link rel="stylesheet" href="/optometria-inventario/public/assets/css/index.css">
</head>
<body>
<div class="container-fluid h-100">
    <div class="row h-100">

        <div class="col-md-6 d-none d-md-flex flex-column justify-content-center align-items-center text-center left-panel">
            <h1 class="fw-bold display-5">OptiStock</h1>
            <p class="fs-5">Sistema de Gestión de Inventario</p>
            <p>Control total de almacenes ópticos</p>
        </div>

        <div class="col-md-6 d-flex justify-content-center align-items-center right-side">
            <div class="card login-card p-5">

                <h2 class="text-center fw-bold mb-2">Iniciar Sesión</h2>
                <p class="text-center text-muted mb-4">Ingresa tus credenciales para acceder al sistema</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger text-center p-2 mb-3" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" class="form-control custom-input" name="username" placeholder="Ingresa tu usuario" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" class="form-control custom-input" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                            <button class="btn btn-light border-0" type="button" onclick="togglePassword()">
                                <i class="bi bi-eye text-muted"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login btn-primary w-100 text-white mt-3">
                        Iniciar Sesión
                    </button>
                </form>

                <div class="text-center mt-5 text-muted small">
                    © 2026 OptiFrame - Sistema de Inventario de Almacenes<br>
                    Versión 1.0.0
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>
</body>
</html>