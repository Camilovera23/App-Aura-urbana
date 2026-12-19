<?php
/**
 * ===================================================================
 * AURA URBANA - Controlador de Autenticación
 * ===================================================================
 */
class AuthController
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Procesa el intento de inicio de sesión
     */
    public function login(): void
    {
        $usuario  = limpiar($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            $_SESSION['error_login'] = 'Debes ingresar usuario y contraseña.';
            redireccionar('login.php');
        }

        $datos = $this->usuarioModel->autenticar($usuario, $password);

        if ($datos === false) {
            $_SESSION['error_login'] = 'Usuario o contraseña incorrectos.';
            redireccionar('login.php');
        }

        // Regenerar el ID de sesión previene ataques de fijación de sesión
        session_regenerate_id(true);

        $_SESSION['usuario_id']     = $datos['id'];
        $_SESSION['usuario_nombre'] = $datos['nombre'];
        $_SESSION['usuario_rol']    = $datos['rol'];
        $_SESSION['usuario_login']  = $datos['usuario'];

        redireccionar('index.php');
    }

    /**
     * Cierra la sesión activa del usuario
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        redireccionar('login.php');
    }

    /**
     * Verifica que exista una sesión activa, de lo contrario redirige al login
     */
    public static function verificarSesion(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            redireccionar('login.php');
        }
    }

    /**
     * Restringe el acceso únicamente a usuarios con rol de administrador
     */
    public static function requiereAdmin(): void
    {
        self::verificarSesion();
        if ($_SESSION['usuario_rol'] !== 'administrador') {
            $_SESSION['error_acceso'] = 'No tienes permisos para acceder a este módulo.';
            redireccionar('index.php');
        }
    }
}
