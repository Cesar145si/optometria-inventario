<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="Viewport" content="width=device-width, initial-scale=1.0">
        <title>
            Login
        </title>
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="assets/css/style.css">

        <!-- Bootstrap 5 CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        
        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/index.css">
    </head>
    <body>
    <div class="container-fluid h-100">
    <div class="row h-100">

        <!-- LADO IZQUIERDO -->
        <div class="col-md-6 d-none d-md-flex flex-column justify-content-center align-items-center text-center left-panel">
            <h1 class="fw-bold display-5">OptiStock</h1>
            <p class="fs-5">Sistema de Gestión de Inventario</p>
            <p>Control total de almacenes ópticos</p>
        </div>

        <!-- LADO DERECHO -->
        <div class="col-md-6 d-flex justify-content-center align-items-center right-side">

        <div class="card login-card p-5">
        
        <h2 class="text-center fw-bold mb-2">Iniciar Sesión</h2>
        <p class="text-center text-muted mb-4">
            Ingresa tus credenciales para acceder al sistema
        </p>

        <form>

            <div class="mb-4">
                <label class="form-label fw-semibold">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person text-muted"></i>
                    </span>
                    <input type="text" class="form-control custom-input"
                           placeholder="Ingresa tu usuario">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock text-muted"></i>
                    </span>

                    <input type="password" 
                        class="form-control custom-input" 
                        id="password"
                        placeholder="Ingresa tu contraseña">

                    <button class="btn btn-light border-0" type="button" onclick="togglePassword()">
                        <i class="bi bi-eye text-muted"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100 text-white mt-3">
                Iniciar Sesión
            </button>

        </form>

                <!-- Footer -->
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