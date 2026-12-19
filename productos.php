<?php
/**
 * ===================================================================
 * AURA URBANA - Módulo de Inventario de Ropa (Productos)
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new ProductoController();
$mensaje = null;
$tipoMensaje = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $resultado = $controller->guardar($_POST);
    } elseif ($accion === 'actualizar') {
        $resultado = $controller->actualizar((int) $_POST['id'], $_POST);
    } elseif ($accion === 'eliminar') {
        $resultado = $controller->eliminar((int) $_POST['id']);
    } else {
        $resultado = ['ok' => false, 'mensaje' => 'Acción no reconocida.'];
    }

    $_SESSION['mensaje_flash'] = $resultado['mensaje'];
    $_SESSION['tipo_mensaje_flash'] = $resultado['ok'] ? 'success' : 'danger';
    redireccionar('productos.php');
}

if (isset($_SESSION['mensaje_flash'])) {
    $mensaje = $_SESSION['mensaje_flash'];
    $tipoMensaje = $_SESSION['tipo_mensaje_flash'];
    unset($_SESSION['mensaje_flash'], $_SESSION['tipo_mensaje_flash']);
}

$busqueda  = limpiar($_GET['buscar'] ?? '');
$categoria = limpiar($_GET['categoria'] ?? '');
$productos = $controller->index($busqueda, $categoria);

$categorias = ['Camisetas', 'Pantalones', 'Chaquetas', 'Accesorios', 'Buzos', 'Gorras', 'Calzado'];
$tallas = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Unica'];

$tituloPagina = 'Inventario de Ropa';
include __DIR__ . '/views/layout/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show alert-auto-close" role="alert">
        <i class="bi bi-info-circle me-2"></i><?= limpiar($mensaje) ?>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Inventario</h4>
        <p class="text-muted mb-0">Gestiona las prendas disponibles en la tienda.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto" onclick="abrirModalCrearProd()">
        <i class="bi bi-plus-circle-fill me-1"></i> Nueva prenda
    </button>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-bag-check-fill me-2"></i>Prendas registradas (<?= count($productos) ?>)</span>
        <form class="d-flex gap-2" method="GET" action="<?= url('productos.php') ?>">
            <select name="categoria" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= $categoria === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="buscar" class="form-control form-control-sm" style="width:200px"
                   placeholder="Buscar prenda..." value="<?= $busqueda ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaProductos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Prenda</th>
                        <th>Categoría</th>
                        <th>Talla</th>
                        <th>Color</th>
                        <th class="text-end">Precio venta</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron prendas.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><code><?= limpiar($p['codigo']) ?></code></td>
                        <td><?= limpiar($p['nombre']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= limpiar($p['categoria']) ?></span></td>
                        <td><?= limpiar($p['talla']) ?></td>
                        <td><?= limpiar($p['color']) ?></td>
                        <td class="text-end fw-semibold"><?= formatoMoneda($p['precio_venta']) ?></td>
                        <td class="text-center">
                            <?php if ($p['stock'] <= $p['stock_minimo']): ?>
                                <span class="badge badge-stock-bajo"><?= (int) $p['stock'] ?> unid.</span>
                            <?php else: ?>
                                <span class="badge badge-stock-ok"><?= (int) $p['stock'] ?> unid.</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary"
                                    onclick='abrirModalEditarProd(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    data-bs-toggle="modal" data-bs-target="#modalProducto">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger btn-eliminar"
                                    data-bs-toggle="modal" data-bs-target="#modalEliminarProd"
                                    data-form-id="formEliminarProd<?= $p['id'] ?>"
                                    data-nombre="<?= limpiar($p['nombre']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                            <form id="formEliminarProd<?= $p['id'] ?>" method="POST" class="d-none">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ===================== MODAL CREAR / EDITAR PRODUCTO ===================== -->
<div class="modal fade" id="modalProducto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= url('productos.php') ?>" id="formProducto">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalProducto">Nueva prenda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" id="accionProducto" value="crear">
                    <input type="hidden" name="id" id="idProducto">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo" id="codigo" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nombre de la prenda</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Categoría</label>
                            <select name="categoria" id="categoria" class="form-select" required>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat ?>"><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Talla</label>
                            <select name="talla" id="talla" class="form-select">
                                <?php foreach ($tallas as $t): ?>
                                    <option value="<?= $t ?>"><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" id="color" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Precio compra</label>
                            <input type="number" step="0.01" min="0" name="precio_compra" id="precio_compra" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Precio venta</label>
                            <input type="number" step="0.01" min="0" name="precio_venta" id="precio_venta" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Stock actual</label>
                            <input type="number" min="0" name="stock" id="stock" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Stock mínimo</label>
                            <input type="number" min="0" name="stock_minimo" id="stock_minimo" class="form-control" value="5">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================== MODAL CONFIRMAR ELIMINACIÓN ===================== -->
<div class="modal fade" id="modalEliminarProd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de eliminar la prenda <strong id="nombreRegistroEliminar"></strong> del inventario?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar" data-bs-dismiss="modal">
                    <i class="bi bi-trash me-1"></i>Sí, eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function abrirModalCrearProd() {
    document.getElementById('formProducto').reset();
    document.getElementById('tituloModalProducto').textContent = 'Nueva prenda';
    document.getElementById('accionProducto').value = 'crear';
    document.getElementById('idProducto').value = '';
}

function abrirModalEditarProd(p) {
    document.getElementById('formProducto').reset();
    document.getElementById('tituloModalProducto').textContent = 'Editar prenda';
    document.getElementById('accionProducto').value = 'actualizar';
    document.getElementById('idProducto').value = p.id;
    document.getElementById('codigo').value = p.codigo;
    document.getElementById('nombre').value = p.nombre;
    document.getElementById('categoria').value = p.categoria;
    document.getElementById('talla').value = p.talla;
    document.getElementById('color').value = p.color;
    document.getElementById('descripcion').value = p.descripcion || '';
    document.getElementById('precio_compra').value = p.precio_compra;
    document.getElementById('precio_venta').value = p.precio_venta;
    document.getElementById('stock').value = p.stock;
    document.getElementById('stock_minimo').value = p.stock_minimo;
}
</script>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
