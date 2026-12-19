<?php
$rutaActual = basename($_SERVER['PHP_SELF']);
$esAdmin    = ($_SESSION['usuario_rol'] ?? '') === 'administrador';

function activo(string $archivo, string $actual): string
{
    return $archivo === $actual ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebarPrincipal">
    <div class="sidebar-brand">
        <i class="bi bi-bag-heart-fill fs-3 me-2"></i>
        <div>
            <div class="brand-text">Aura Urbana</div>
            <div class="brand-subtext">Gestión Comercial</div>
        </div>
    </div>

    <ul class="nav flex-column sidebar-menu">
        <li class="nav-item">
            <a class="nav-link <?= activo('index.php', $rutaActual) ?>" href="<?= url('index.php') ?>">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= activo('clientes.php', $rutaActual) ?>" href="<?= url('clientes.php') ?>">
                <i class="bi bi-people-fill"></i> <span>Clientes</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= activo('productos.php', $rutaActual) ?>" href="<?= url('productos.php') ?>">
                <i class="bi bi-bag-check-fill"></i> <span>Inventario</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= activo('catalogo.php', $rutaActual) ?>" href="<?= url('catalogo.php') ?>">
                <i class="bi bi-images"></i> <span>Productos</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= activo('ventas.php', $rutaActual) ?>" href="<?= url('ventas.php') ?>">
                <i class="bi bi-receipt"></i> <span>Ventas</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= activo('nueva_venta.php', $rutaActual) ?>" href="<?= url('nueva_venta.php') ?>">
                <i class="bi bi-cart-plus-fill"></i> <span>Nueva Factura</span>
            </a>
        </li>

        <?php if ($esAdmin): ?>
        <li class="sidebar-heading">Administración</li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-bs-toggle="tooltip" title="Próximamente">
                <i class="bi bi-gear-fill"></i> <span>Configuración</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <small>&copy; <?= date('Y') ?> Aura Urbana</small>
    </div>
</aside>
