<?php
/**
 * ===================================================================
 * AURA URBANA - Modelo Usuario
 * Maneja la autenticación, roles y datos de los usuarios del sistema
 * ===================================================================
 */
class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Busca un usuario activo por su nombre de usuario
     */
    public function buscarPorUsuario(string $usuario): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND estado = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario' => $usuario]);
        return $stmt->fetch();
    }

    /**
     * Valida las credenciales del usuario (usuario + contraseña)
     */
    public function autenticar(string $usuario, string $password): array|false
    {
        $datos = $this->buscarPorUsuario($usuario);

        if ($datos && password_verify($password, $datos['password'])) {
            $this->actualizarUltimoAcceso((int) $datos['id']);
            return $datos;
        }

        return false;
    }

    private function actualizarUltimoAcceso(int $id): void
    {
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Crea un nuevo usuario (utilizado por ClienteController para
     * asignar credenciales de acceso a un cliente/suscriptor)
     */
    public function crear(array $datos): int
    {
        $sql = "INSERT INTO usuarios (nombre, usuario, correo, password, rol, estado)
                VALUES (:nombre, :usuario, :correo, :password, :rol, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nombre'   => $datos['nombre'],
            'usuario'  => $datos['usuario'],
            'correo'   => $datos['correo'] ?? null,
            'password' => password_hash($datos['password'], PASSWORD_BCRYPT),
            'rol'      => $datos['rol'] ?? 'cliente',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function existeUsuario(string $usuario): bool
    {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE usuario = :usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario' => $usuario]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
