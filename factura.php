<?php
/**
 * ===================================================================
 * AURA URBANA - Factura Digital (visualización, impresión y "PDF")
 * La exportación a PDF se realiza mediante el diálogo de impresión
 * del navegador ("Guardar como PDF"), sin dependencias externas.
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new VentaController();
$ventaId = (int) ($_GET['id'] ?? 0);
$esNueva = isset($_GET['nueva']);

$factura = $controller->obtenerFacturaCompleta($ventaId);

if (!$factura) {
    $_SESSION['mensaje_flash'] = 'La factura solicitada no existe.';
    $_SESSION['tipo_mensaje_flash'] = 'danger';
    redireccionar('ventas.php');
}

$tituloPagina = 'Factura ' . $factura['numero_factura'];
include __DIR__ . '/views/layout/header.php';
?>

<?php if ($esNueva): ?>
    <div class="alert alert-success alert-auto-close no-print" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>¡Factura generada exitosamente!
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="<?= url('ventas.php') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver a ventas
    </a>
    <div>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Imprimir / Exportar PDF
        </button>
    </div>
</div>

<div class="factura-box mx-auto" style="max-width: 850px;">

    <!-- ===================== ENCABEZADO DE LA TIENDA ===================== -->
    <div class="factura-header d-flex flex-wrap justify-content-between align-items-start">
        <div>
            <h3 class="fw-bold text-primary-au mb-0"><i class="bi bi-bag-heart-fill me-2"></i><?= APP_NAME ?></h3>
            <p class="mb-0 small text-muted">NIT: <?= APP_NIT ?></p>
            <p class="mb-0 small text-muted"><?= APP_DIRECCION ?></p>
            <p class="mb-0 small text-muted">Tel: <?= APP_TELEFONO ?></p>
        </div>
        <div class="text-md-end mt-3 mt-md-0">
            <h5 class="fw-bold mb-1">Factura de Venta</h5>
            <p class="mb-0"><strong>N°:</strong> <?= limpiar($factura['numero_factura']) ?></p>
            <p class="mb-0"><strong>ID Transacción:</strong> #<?= str_pad((string) $factura['id'], 8, '0', STR_PAD_LEFT) ?></p>
            <p class="mb-0"><strong>Fecha:</strong> <?= date('d/m/Y h:i A', strtotime($factura['fecha'])) ?></p>
        </div>
    </div>

    <!-- ===================== DATOS DEL CLIENTE ===================== -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h6 class="text-muted text-uppercase small fw-bold">Facturar a</h6>
            <p class="mb-0 fw-semibold"><?= limpiar($factura['nombres'] . ' ' . $factura['apellidos']) ?></p>
            <p class="mb-0 small">Documento: <?= limpiar($factura['documento']) ?></p>
            <p class="mb-0 small">Tel: <?= limpiar($factura['telefono'] ?: '—') ?></p>
            <p class="mb-0 small">Correo: <?= limpiar($factura['correo'] ?: '—') ?></p>
            <p class="mb-0 small">Dirección: <?= limpiar($factura['direccion'] ?: '—') ?></p>
        </div>
        <div class="col-md-6 text-md-end">
            <h6 class="text-muted text-uppercase small fw-bold">Detalles del pago</h6>
            <p class="mb-0 small">Método de pago: <strong><?= limpiar($factura['metodo_pago']) ?></strong></p>
            <p class="mb-0 small">Estado: <span class="badge badge-stock-ok"><?= limpiar($factura['estado']) ?></span></p>
            <p class="mb-0 small">Atendido por: <?= limpiar($factura['vendedor_nombre']) ?></p>
        </div>
    </div>

    <!-- ===================== DETALLE DE PRENDAS ===================== -->
    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Prenda</th>
                    <th>Talla</th>
                    <th>Color</th>
                    <th class="text-center">Cant.</th>
                    <th class="text-end">Precio unit.</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($factura['detalle'] as $item): ?>
                <tr>
                    <td><code><?= limpiar($item['codigo']) ?></code></td>
                    <td><?= limpiar($item['nombre']) ?></td>
                    <td><?= limpiar($item['talla']) ?></td>
                    <td><?= limpiar($item['color']) ?></td>
                    <td class="text-center"><?= (int) $item['cantidad'] ?></td>
                    <td class="text-end"><?= formatoMoneda($item['precio_unitario']) ?></td>
                    <td class="text-end"><?= formatoMoneda($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ===================== TOTALES ===================== -->
    <div class="row justify-content-end">
        <div class="col-md-5">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">Subtotal</span>
                <span><?= formatoMoneda($factura['subtotal']) ?></span>
            </div>
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted">IVA (19%)</span>
                <span><?= formatoMoneda($factura['iva']) ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 fs-5 fw-bold text-primary-au">
                <span>Total a pagar</span>
                <span><?= formatoMoneda($factura['total']) ?></span>
            </div>
        </div>
    </div>

    <hr class="mt-4">
    <p class="text-center small text-muted mb-0">
        Gracias por tu compra en <strong><?= APP_NAME ?></strong> — Este documento constituye tu factura de venta.
    </p>
</div>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
