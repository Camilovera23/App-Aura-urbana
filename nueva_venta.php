<?php
/**
 * ===================================================================
 * AURA URBANA - Nueva Venta / Facturación Electrónica
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new VentaController();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controller->registrar($_POST);

    if ($resultado['ok']) {
        redireccionar('factura.php?id=' . $resultado['venta_id'] . '&nueva=1');
    } else {
        $error = $resultado['mensaje'];
    }
}

$clientes  = $controller->clientesDisponibles();
$productos = $controller->productosDisponibles();

$tituloPagina = 'Nueva Factura';
include __DIR__ . '/views/layout/header.php';
?>

<div class="mb-3">
    <h4 class="fw-bold mb-0">Nueva Factura de Venta</h4>
    <p class="text-muted mb-0">Selecciona el cliente y las prendas a facturar.</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= limpiar($error) ?>
    </div>
<?php endif; ?>

<?php if (empty($clientes)): ?>
    <div class="alert alert-warning">
        Debes registrar al menos un cliente antes de poder generar una factura.
        <a href="<?= url('clientes.php') ?>" class="alert-link">Ir a Clientes</a>
    </div>
<?php elseif (empty($productos)): ?>
    <div class="alert alert-warning">
        Debes registrar prendas en el inventario antes de poder generar una factura.
        <a href="<?= url('productos.php') ?>" class="alert-link">Ir a Inventario</a>
    </div>
<?php else: ?>

<form method="POST" action="<?= url('nueva_venta.php') ?>" id="formVenta">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-person-fill me-2"></i>Datos del cliente</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Cliente</label>
                            <select name="cliente_id" class="form-select" required>
                                <option value="">-- Seleccione un cliente --</option>
                                <?php foreach ($clientes as $c): ?>
                                    <option value="<?= $c['id'] ?>">
                                        <?= limpiar($c['nombres'] . ' ' . $c['apellidos']) ?> — <?= limpiar($c['documento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Método de pago</label>
                            <select name="metodo_pago" class="form-select">
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bag-check-fill me-2"></i>Prendas a facturar</span>
                    <button type="button" class="btn btn-sm btn-primary" onclick="FacturaModulo.agregarFila(productosJS)">
                        <i class="bi bi-plus-lg"></i> Agregar prenda
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Prenda</th>
                                    <th>Cantidad</th>
                                    <th class="text-end">Precio unit.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tablaProductosFactura"></tbody>
                        </table>
                    </div>
                    <p class="text-muted text-center small py-3 mb-0" id="mensajeSinProductos">
                        Haz clic en "Agregar prenda" para comenzar a construir la factura.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><i class="bi bi-receipt-cutoff me-2"></i>Resumen de la factura</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span id="resumenSubtotal">$ 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">IVA (19%)</span>
                        <span id="resumenIva">$ 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold text-primary-au">
                        <span>Total</span>
                        <span id="resumenTotal">$ 0</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Generar factura
                    </button>
                    <a href="<?= url('ventas.php') ?>" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const productosJS = <?= json_encode(array_map(function ($p) {
        return [
            'id' => $p['id'],
            'codigo' => $p['codigo'],
            'nombre' => $p['nombre'],
            'talla' => $p['talla'],
            'color' => $p['color'],
            'precio_venta' => $p['precio_venta'],
            'stock' => $p['stock'],
        ];
    }, $productos)) ?>;

    // Agrega automáticamente una primera fila al cargar la página
    document.addEventListener('DOMContentLoaded', function () {
        FacturaModulo.agregarFila(productosJS);
        document.getElementById('mensajeSinProductos').style.display = 'none';
    });
</script>

<?php endif; ?>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
