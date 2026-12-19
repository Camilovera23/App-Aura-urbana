<?php
/**
 * ===================================================================
 * AURA URBANA - Dashboard Principal (Panel de Control)
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$clienteModel  = new Cliente();
$productoModel = new Producto();
$ventaModel    = new Venta();

$totalClientes    = $clienteModel->totalClientes();
$ventasMes        = $ventaModel->totalVentasMes();
$totalInventario   = $productoModel->totalProductos();
$stockBajoCantidad = $productoModel->contarStockBajo();
$productosStockBajo = $productoModel->productosStockBajo();
$ventasRecientes    = $ventaModel->ventasRecientes(6);

$tituloPagina = 'Dashboard';
$errorAcceso = $_SESSION['error_acceso'] ?? null;
unset($_SESSION['error_acceso']);

include __DIR__ . '/views/layout/header.php';
?>

<?php if ($errorAcceso): ?>
    <div class="alert alert-warning alert-auto-close" role="alert">
        <i class="bi bi-shield-exclamation me-2"></i><?= limpiar($errorAcceso) ?>
    </div>
<?php endif; ?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Hola, <?= limpiar(explode(' ', $_SESSION['usuario_nombre'])[0]) ?> 👋</h4>
    <p class="text-muted">Este es el resumen general de tu tienda hoy.</p>
</div>

<!-- ===================== TARJETAS DE MÉTRICAS ===================== -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-grad-purple d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-value"><?= number_format($totalClientes) ?></div>
                <div class="stat-label">Clientes registrados</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-grad-green d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="stat-value"><?= formatoMoneda($ventasMes) ?></div>
                <div class="stat-label">Ingresos del mes</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-grad-orange d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-bag-check-fill"></i></div>
            <div>
                <div class="stat-value"><?= number_format($totalInventario) ?></div>
                <div class="stat-label">Prendas en inventario</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-grad-red d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div>
                <div class="stat-value"><?= number_format($stockBajoCantidad) ?></div>
                <div class="stat-label">Alertas de stock bajo</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===================== VENTAS RECIENTES ===================== -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2"></i>Actividad y ventas recientes</span>
                <a href="<?= url('ventas.php') ?>" class="small text-decoration-none">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($ventasRecientes)): ?>
                    <p class="text-muted text-center py-4 mb-0">Aún no se han registrado ventas.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Factura</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Ver</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ventasRecientes as $v): ?>
                                <tr>
                                    <td class="fw-semibold text-primary-au"><?= limpiar($v['numero_factura']) ?></td>
                                    <td><?= limpiar($v['cliente_nombre']) ?></td>
                                    <td><?= date('d/m/Y h:i A', strtotime($v['fecha'])) ?></td>
                                    <td class="text-end fw-semibold"><?= formatoMoneda($v['total']) ?></td>
                                    <td class="text-center">
                                        <a href="<?= url('factura.php?id=' . $v['id']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===================== ALERTAS DE STOCK BAJO ===================== -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-exclamation-diamond me-2"></i>Prendas con stock bajo</span>
                <a href="<?= url('productos.php') ?>" class="small text-decoration-none">Ver inventario</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($productosStockBajo)): ?>
                    <p class="text-muted text-center py-4 mb-0">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-2"></i>
                        Todo el inventario está en niveles óptimos.
                    </p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($productosStockBajo as $p): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= limpiar($p['nombre']) ?></div>
                                <small class="text-muted"><?= limpiar($p['codigo']) ?> · <?= limpiar($p['talla']) ?> · <?= limpiar($p['color']) ?></small>
                            </div>
                            <span class="badge badge-stock-bajo rounded-pill">Quedan <?= (int) $p['stock'] ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
