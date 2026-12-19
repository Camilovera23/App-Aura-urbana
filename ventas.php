<?php
/**
 * ===================================================================
 * AURA URBANA - Listado de Ventas / Facturas
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new VentaController();
$busqueda = limpiar($_GET['buscar'] ?? '');
$ventas = $controller->index($busqueda);

$tituloPagina = 'Ventas y Facturación';
include __DIR__ . '/views/layout/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Ventas</h4>
        <p class="text-muted mb-0">Historial de facturas generadas en la tienda.</p>
    </div>
    <a href="<?= url('nueva_venta.php') ?>" class="btn btn-primary">
        <i class="bi bi-cart-plus-fill me-1"></i> Nueva factura
    </a>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-receipt me-2"></i>Facturas registradas (<?= count($ventas) ?>)</span>
        <form class="d-flex" method="GET" action="<?= url('ventas.php') ?>">
            <input type="search" name="buscar" class="form-control form-control-sm" style="width:230px"
                   placeholder="Buscar por N° factura o cliente..." value="<?= $busqueda ?>">
            <button class="btn btn-sm btn-outline-secondary ms-2" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaVentas">
                <thead>
                    <tr>
                        <th>N° Factura</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Fecha</th>
                        <th>Método de pago</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventas)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron ventas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($ventas as $v): ?>
                    <tr>
                        <td class="fw-semibold text-primary-au"><?= limpiar($v['numero_factura']) ?></td>
                        <td><?= limpiar($v['cliente_nombre']) ?></td>
                        <td><?= limpiar($v['vendedor_nombre']) ?></td>
                        <td><?= date('d/m/Y h:i A', strtotime($v['fecha'])) ?></td>
                        <td><?= limpiar($v['metodo_pago']) ?></td>
                        <td class="text-end fw-semibold"><?= formatoMoneda($v['total']) ?></td>
                        <td>
                            <?php
                                $badgeEstado = match ($v['estado']) {
                                    'Pagada'   => 'badge-stock-ok',
                                    'Anulada'  => 'badge-stock-bajo',
                                    default    => 'bg-light text-dark border',
                                };
                            ?>
                            <span class="badge <?= $badgeEstado ?>"><?= limpiar($v['estado']) ?></span>
                        </td>
                        <td class="text-center">
                            <a href="<?= url('factura.php?id=' . $v['id']) ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Ver factura
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
