<?php
/**
 * Header compartido - estilo AdminLTE
 * Espera opcionalmente $tituloPagina definido antes de incluirse
 */
$tituloPagina = $tituloPagina ?? 'Panel de Control';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?> | Aura Urbana</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="<?= url('assets/css/custom.css') ?>">
</head>
<body>
<div class="wrapper">

    <!-- ===================== SIDEBAR ===================== -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- ===================== CONTENIDO PRINCIPAL ===================== -->
    <div class="content-wrapper">

        <!-- Navbar superior -->
        <nav class="navbar navbar-expand navbar-top px-3">
            <button class="btn btn-link text-dark" id="btnToggleSidebar" type="button">
                <i class="bi bi-list fs-3"></i>
            </button>

            <span class="navbar-text fw-semibold d-none d-md-inline ms-2">
                <?= $tituloPagina ?>
            </span>

            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle"
                       href="#" role="button" data-bs-toggle="dropdown">
                        <div class="avatar-circle me-2">
                            <?= strtoupper(substr($_SESSION['usuario_nombre'] ?? 'U', 0, 1)) ?>
                        </div>
                        <span class="d-none d-md-inline">
                            <?= limpiar($_SESSION['usuario_nombre'] ?? 'Usuario') ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><span class="dropdown-item-text small text-muted">
                            Rol: <?= ucfirst($_SESSION['usuario_rol'] ?? '') ?>
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= url('logout.php') ?>"
                               onclick="return confirm('¿Deseas cerrar la sesión?');">
                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Contenido de cada vista -->
        <main class="content-body p-3 p-md-4">
