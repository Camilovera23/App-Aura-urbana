<?php
/**
 * ===================================================================
 * AURA URBANA - Conexión a la Base de Datos
 * Archivo: config/db.php
 * Descripción: Establece la conexión PDO con MySQL/MariaDB (XAMPP)
 * ===================================================================
 */

// --- Parámetros de conexión (ajustar según entorno) -----------------
define('DB_HOST', 'sql106.infinityfree.com');
define('DB_NAME', 'if0_43662473_aura_urbana');
define('DB_USER', 'if0_43662473');
define('DB_PASS', 'v3MKYYMW9IcGTB');
define('DB_CHARSET', 'utf8mb4');
/**
 * Clase Database
 * Implementa un patrón Singleton para reutilizar una única
 * instancia de conexión PDO durante toda la petición.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            } catch (PDOException $e) {
                // En producción esto debería registrarse en un log, no mostrarse al usuario
                die('Error de conexión a la base de datos: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
