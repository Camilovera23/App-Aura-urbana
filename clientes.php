<?php
/**
 * ===================================================================
 * AURA URBANA - Módulo de Gestión de Clientes (CRUD)
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';
AuthController::verificarSesion();

$controller = new ClienteController();
$mensaje = null;
$tipoMensaje = 'success';

// --- Procesamiento de acciones (crear / actualizar / eliminar) --------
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
    redireccionar('clientes.php' . (isset($_GET['pagina']) ? '?pagina=' . (int) $_GET['pagina'] : ''));
}

if (isset($_SESSION['mensaje_flash'])) {
    $mensaje = $_SESSION['mensaje_flash'];
    $tipoMensaje = $_SESSION['tipo_mensaje_flash'];
    unset($_SESSION['mensaje_flash'], $_SESSION['tipo_mensaje_flash']);
}

$busqueda = limpiar($_GET['buscar'] ?? '');
$pagina   = max(1, (int) ($_GET['pagina'] ?? 1));
$datos    = $controller->index($busqueda, $pagina);

$tituloPagina = 'Gestión de Clientes';
include __DIR__ . '/views/layout/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show alert-auto-close" role="alert">
        <i class="bi bi-info-circle me-2"></i><?= limpiar($mensaje) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Clientes</h4>
        <p class="text-muted mb-0">Administra la información de tus clientes registrados.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCliente" onclick="abrirModalCrear()">
        <i class="bi bi-person-plus-fill me-1"></i> Nuevo cliente
    </button>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-people-fill me-2"></i>Listado de clientes (<?= $datos['total'] ?>)</span>
        <form class="d-flex" method="GET" action="<?= url('clientes.php') ?>">
            <input type="search" name="buscar" class="form-control form-control-sm" style="width:220px"
                   placeholder="Buscar cliente..." value="<?= $busqueda ?>">
            <button class="btn btn-sm btn-outline-secondary ms-2" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaClientes">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Nombre completo</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acceso al portal</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($datos['clientes'])): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron clientes.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($datos['clientes'] as $c): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark border"><?= limpiar($c['tipo_documento']) ?></span> <?= limpiar($c['documento']) ?></td>
                        <td><?= limpiar($c['nombres'] . ' ' . $c['apellidos']) ?></td>
                        <td><?= limpiar($c['telefono'] ?: '—') ?></td>
                        <td><?= limpiar($c['correo'] ?: '—') ?></td>
                        <td>
                            <?php if ($c['usuario_id']): ?>
                                <span class="badge badge-stock-ok">Con acceso</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border">Sin acceso</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary"
                                    onclick='abrirModalEditar(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                    data-bs-toggle="modal" data-bs-target="#modalCliente">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger btn-eliminar"
                                    data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                    data-form-id="formEliminar<?= $c['id'] ?>"
                                    data-nombre="<?= limpiar($c['nombres'] . ' ' . $c['apellidos']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                            <form id="formEliminar<?= $c['id'] ?>" method="POST" class="d-none">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($datos['totalPaginas'] > 1): ?>
    <div class="card-footer bg-white">
        <nav>
            <ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($p = 1; $p <= $datos['totalPaginas']; $p++): ?>
                    <li class="page-item <?= $p == $pagina ? 'active' : '' ?>">
                        <a class="page-link" href="<?= url('clientes.php?pagina=' . $p . '&buscar=' . urlencode($busqueda)) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- ===================== MODAL CREAR / EDITAR CLIENTE ===================== -->
<div class="modal fade" id="modalCliente" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?= url('clientes.php') ?>" id="formCliente">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalCliente">Nuevo cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" id="accionCliente" value="crear">
                    <input type="hidden" name="id" id="idCliente">

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tipo doc.</label>
                            <select name="tipo_documento" id="tipoDocumento" class="form-select">
                                <option value="CC">CC</option>
                                <option value="TI">TI</option>
                                <option value="CE">CE</option>
                                <option value="NIT">NIT</option>
                                <option value="PAS">Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Número de documento</label>
                            <input type="text" name="documento" id="documento" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombres</label>
                            <input type="text" name="nombres" id="nombres" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" id="apellidos" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="correo" id="correo" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" id="direccion" class="form-control">
                        </div>
                    </div>

                    <div class="border rounded p-3 mt-3" id="bloqueAcceso">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="crear_acceso" id="crearAcceso" value="1" onchange="toggleAcceso()">
                            <label class="form-check-label fw-semibold" for="crearAcceso">
                                Asignar credenciales de acceso al portal (cliente/suscriptor)
                            </label>
                        </div>
                        <div class="row g-3 mt-1 d-none" id="camposAcceso">
                            <div class="col-md-6">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="usuario_acceso" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password_acceso" class="form-control">
                            </div>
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
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de eliminar al cliente <strong id="nombreRegistroEliminar"></strong>? Esta acción no se puede deshacer.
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
function abrirModalCrear() {
    document.getElementById('formCliente').reset();
    document.getElementById('tituloModalCliente').textContent = 'Nuevo cliente';
    document.getElementById('accionCliente').value = 'crear';
    document.getElementById('idCliente').value = '';
    document.getElementById('bloqueAcceso').classList.remove('d-none');
}

function abrirModalEditar(cliente) {
    document.getElementById('formCliente').reset();
    document.getElementById('tituloModalCliente').textContent = 'Editar cliente';
    document.getElementById('accionCliente').value = 'actualizar';
    document.getElementById('idCliente').value = cliente.id;
    document.getElementById('tipoDocumento').value = cliente.tipo_documento;
    document.getElementById('documento').value = cliente.documento;
    document.getElementById('nombres').value = cliente.nombres;
    document.getElementById('apellidos').value = cliente.apellidos;
    document.getElementById('telefono').value = cliente.telefono || '';
    document.getElementById('correo').value = cliente.correo || '';
    document.getElementById('direccion').value = cliente.direccion || '';
    // Al editar, el bloque de credenciales se oculta (se gestiona aparte)
    document.getElementById('bloqueAcceso').classList.add('d-none');
}

function toggleAcceso() {
    document.getElementById('camposAcceso').classList.toggle('d-none', !document.getElementById('crearAcceso').checked);
}
</script>

<?php include __DIR__ . '/views/layout/footer.php'; ?>
