<?php
/**
 * ===================================================================
 * AURA URBANA - Catálogo de Productos (vista con imágenes)
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new ProductoController();
$busqueda   = limpiar($_GET['buscar'] ?? '');
$categoria  = limpiar($_GET['categoria'] ?? '');
$productos  = $controller->index($busqueda, $categoria);

$categorias = ['Camisetas', 'Pantalones', 'Chaquetas', 'Accesorios', 'Buzos', 'Gorras', 'Calzado'];

$tituloPagina = 'Productos';
include __DIR__ . '/views/layout/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Productos</h4>
        <p class="text-muted mb-0">Catálogo visual de tus prendas.</p>
    </div>
    <form class="d-flex gap-2" method="get">
        <select name="categoria" class="form-select" onchange="this.form.submit()">
            <option value="">Todas las categorías</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c ?>" <?= $categoria === $c ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="buscar" class="form-control" placeholder="Buscar..." value="<?= $busqueda ?>">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
</div>

<?php if (empty($productos)): ?>
    <div class="alert alert-info">No se encontraron productos.</div>
<?php else: ?>
<div class="galeria-productos">
    <?php foreach ($productos as $p): ?>
        <?php
            $ruta = !empty($p['imagen']) ? 'assets/img/' . $p['imagen'] : '';
            $existe = $ruta !== '' && file_exists(__DIR__ . '/' . $ruta);
        ?>
        <div class="tarjeta-producto">
            <div class="tarjeta-img">
                <?php if ($existe): ?>
                    <img src="<?= url($ruta) ?>" alt="<?= limpiar($p['nombre']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="sin-imagen"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <?php if ((int) $p['stock'] <= (int) $p['stock_minimo']): ?>
                    <span class="badge bg-danger etiqueta-stock">Quedan <?= (int) $p['stock'] ?></span>
                <?php endif; ?>
            </div>
            <div class="tarjeta-info">
                <small class="text-muted"><?= limpiar($p['codigo']) ?> · <?= limpiar($p['categoria']) ?></small>
                <h6 class="fw-semibold mb-1"><?= limpiar($p['nombre']) ?></h6>
                <small class="text-muted d-block mb-2">Talla <?= limpiar($p['talla']) ?> · <?= limpiar($p['color']) ?></small>
                <div class="fw-bold text-primary"><?= formatoMoneda((float) $p['precio_venta']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
