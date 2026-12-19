<?php
/**
 * ===================================================================
 * AURA URBANA - Controlador de Clientes
 * Gestiona el CRUD del módulo de clientes + asignación de credenciales
 * ===================================================================
 */
class ClienteController
{
    private Cliente $clienteModel;
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->clienteModel = new Cliente();
        $this->usuarioModel = new Usuario();
    }

    /**
     * Devuelve el listado paginado + total de páginas (usado por la vista)
     */
    public function index(string $busqueda = '', int $pagina = 1, int $porPagina = 8): array
    {
        $clientes    = $this->clienteModel->listar($busqueda, $pagina, $porPagina);
        $total       = $this->clienteModel->contar($busqueda);
        $totalPaginas = (int) ceil($total / $porPagina);

        return [
            'clientes'      => $clientes,
            'total'         => $total,
            'totalPaginas'  => max(1, $totalPaginas),
            'paginaActual'  => $pagina,
        ];
    }

    /**
     * Crea un nuevo cliente. Si se solicita, crea también su usuario de acceso.
     * Devuelve ['ok' => bool, 'mensaje' => string]
     */
    public function guardar(array $post): array
    {
        $datos = [
            'tipo_documento' => limpiar($post['tipo_documento'] ?? 'CC'),
            'documento'      => limpiar($post['documento'] ?? ''),
            'nombres'        => limpiar($post['nombres'] ?? ''),
            'apellidos'      => limpiar($post['apellidos'] ?? ''),
            'telefono'       => limpiar($post['telefono'] ?? ''),
            'direccion'      => limpiar($post['direccion'] ?? ''),
            'correo'         => limpiar($post['correo'] ?? ''),
        ];

        if ($datos['documento'] === '' || $datos['nombres'] === '' || $datos['apellidos'] === '') {
            return ['ok' => false, 'mensaje' => 'Los campos documento, nombres y apellidos son obligatorios.'];
        }

        if ($this->clienteModel->existeDocumento($datos['documento'])) {
            return ['ok' => false, 'mensaje' => 'Ya existe un cliente registrado con ese número de documento.'];
        }

        // --- Asignación opcional de credenciales de acceso al portal ---
        $usuarioId = null;
        if (!empty($post['crear_acceso']) && !empty($post['usuario_acceso']) && !empty($post['password_acceso'])) {
            $nombreUsuario = limpiar($post['usuario_acceso']);

            if ($this->usuarioModel->existeUsuario($nombreUsuario)) {
                return ['ok' => false, 'mensaje' => 'El nombre de usuario para el acceso ya está en uso.'];
            }

            $usuarioId = $this->usuarioModel->crear([
                'nombre'   => $datos['nombres'] . ' ' . $datos['apellidos'],
                'usuario'  => $nombreUsuario,
                'correo'   => $datos['correo'],
                'password' => $post['password_acceso'],
                'rol'      => 'cliente',
            ]);
        }

        $datos['usuario_id'] = $usuarioId;
        $this->clienteModel->crear($datos);

        return ['ok' => true, 'mensaje' => 'Cliente registrado exitosamente.'];
    }

    public function actualizar(int $id, array $post): array
    {
        $datos = [
            'tipo_documento' => limpiar($post['tipo_documento'] ?? 'CC'),
            'documento'      => limpiar($post['documento'] ?? ''),
            'nombres'        => limpiar($post['nombres'] ?? ''),
            'apellidos'      => limpiar($post['apellidos'] ?? ''),
            'telefono'       => limpiar($post['telefono'] ?? ''),
            'direccion'      => limpiar($post['direccion'] ?? ''),
            'correo'         => limpiar($post['correo'] ?? ''),
        ];

        if ($datos['documento'] === '' || $datos['nombres'] === '' || $datos['apellidos'] === '') {
            return ['ok' => false, 'mensaje' => 'Los campos documento, nombres y apellidos son obligatorios.'];
        }

        if ($this->clienteModel->existeDocumento($datos['documento'], $id)) {
            return ['ok' => false, 'mensaje' => 'Ya existe otro cliente con ese número de documento.'];
        }

        $this->clienteModel->actualizar($id, $datos);

        return ['ok' => true, 'mensaje' => 'Cliente actualizado correctamente.'];
    }

    public function eliminar(int $id): array
    {
        $this->clienteModel->eliminar($id);
        return ['ok' => true, 'mensaje' => 'Cliente eliminado correctamente.'];
    }

    public function obtener(int $id): array|false
    {
        return $this->clienteModel->obtenerPorId($id);
    }
}
