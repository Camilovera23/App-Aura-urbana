<?php
/**
 * ===================================================================
 * AURA URBANA - Página de inicio de sesión
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';

// Si ya hay una sesión activa, redirige directamente al dashboard
if (isset($_SESSION['usuario_id'])) {
    redireccionar('index.php');
}

// Procesa el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->login();
}

$error = $_SESSION['error_login'] ?? null;
unset($_SESSION['error_login']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Aura Urbana</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/custom.css') ?>">
</head>
<body class="login-page">

    <div class="login-card d-flex flex-column flex-md-row">

        <!-- Panel decorativo izquierdo -->
        <div class="login-side col-md-5">
            <i class="bi bi-bag-heart-fill fs-1 mb-3"></i>
            <h2 class="fw-bold">Aura Urbana</h2>
            <p class="opacity-75 mb-4">Sistema de Gestión Comercial y Facturación para tiendas de ropa urbana.</p>
            <ul class="list-unstyled small opacity-75">
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Control de inventario en tiempo real</li>
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Facturación electrónica digital</li>
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Gestión de clientes centralizada</li>
            </ul>
        </div>

        <!-- Formulario de acceso -->
        <div class="col-md-7 p-4 p-md-5">
            <h4 class="fw-bold mb-1">Bienvenido de nuevo</h4>
            <p class="text-muted mb-4">Ingresa tus credenciales para continuar</p>

            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= limpiar($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('login.php') ?>" novalidate>
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                        <input type="text" name="usuario" class="form-control" placeholder="Ingresa tu usuario" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Ingresa tu contraseña" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                            <i class="bi bi-eye" id="iconoPassword"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
                </button>
            </form>

            <hr class="my-4">
            <p class="small text-muted mb-1"><strong>Credenciales de prueba:</strong></p>
            <p class="small text-muted mb-0">Administrador &rarr; usuario: <code>admin</code> / clave: <code>admin123</code></p>
            <p class="small text-muted">Vendedor &rarr; usuario: <code>vendedor1</code> / clave: <code>vendedor123</code></p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icono = document.getElementById('iconoPassword');
            const esTexto = input.type === 'text';
            input.type = esTexto ? 'password' : 'text';
            icono.className = esTexto ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    </script>
</body>
</html>
