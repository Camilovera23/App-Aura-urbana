<?php
/**
 * ===================================================================
 * AURA URBANA - Modelo Cliente
 * CRUD completo + búsqueda dinámica + paginación
 * ===================================================================
 */
class Cliente
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Lista clientes de forma paginada, con filtro de búsqueda opcional
     */
    public function listar(string $busqueda = '', int $pagina = 1, int $porPagina = 10): array
    {
        $offset = max(0, ($pagina - 1) * $porPagina);

        $condicion = '';
        $params = [];

        if ($busqueda !== '') {
            $condicion = "WHERE nombres LIKE :b OR apellidos LIKE :b
                          OR documento LIKE :b OR correo LIKE :b OR telefono LIKE :b";
            $params['b'] = '%' . $busqueda . '%';
        }

        $sql = "SELECT * FROM clientes $condicion ORDER BY created_at DESC
                LIMIT :limite OFFSET :offset";
        $stmt = $this->db->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de registros (para la paginación)
     */
    public function contar(string $busqueda = ''): int
    {
        $condicion = '';
        $params = [];

        if ($busqueda !== '') {
            $condicion = "WHERE nombres LIKE :b OR apellidos LIKE :b
                          OR documento LIKE :b OR correo LIKE :b OR telefono LIKE :b";
            $params['b'] = '%' . $busqueda . '%';
        }

        $sql = "SELECT COUNT(*) FROM clientes $condicion";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM clientes WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $datos): int
    {
        $sql = "INSERT INTO clientes
                (usuario_id, tipo_documento, documento, nombres, apellidos, telefono, direccion, correo, estado)
                VALUES
                (:usuario_id, :tipo_documento, :documento, :nombres, :apellidos, :telefono, :direccion, :correo, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'usuario_id'     => $datos['usuario_id'] ?? null,
            'tipo_documento' => $datos['tipo_documento'],
            'documento'      => $datos['documento'],
            'nombres'        => $datos['nombres'],
            'apellidos'      => $datos['apellidos'],
            'telefono'       => $datos['telefono'] ?? null,
            'direccion'      => $datos['direccion'] ?? null,
            'correo'         => $datos['correo'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE clientes SET
                    tipo_documento = :tipo_documento,
                    documento      = :documento,
                    nombres        = :nombres,
                    apellidos      = :apellidos,
                    telefono       = :telefono,
                    direccion      = :direccion,
                    correo         = :correo
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'tipo_documento' => $datos['tipo_documento'],
            'documento'      => $datos['documento'],
            'nombres'        => $datos['nombres'],
            'apellidos'      => $datos['apellidos'],
            'telefono'       => $datos['telefono'] ?? null,
            'direccion'      => $datos['direccion'] ?? null,
            'correo'         => $datos['correo'] ?? null,
            'id'             => $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM clientes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function existeDocumento(string $documento, ?int $idExcluir = null): bool
    {
        $sql = "SELECT COUNT(*) FROM clientes WHERE documento = :documento";
        $params = ['documento' => $documento];

        if ($idExcluir !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $idExcluir;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function asignarUsuario(int $clienteId, int $usuarioId): bool
    {
        $sql = "UPDATE clientes SET usuario_id = :usuario_id WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['usuario_id' => $usuarioId, 'id' => $clienteId]);
    }

    public function totalClientes(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM clientes WHERE estado = 1")->fetchColumn();
    }
}
