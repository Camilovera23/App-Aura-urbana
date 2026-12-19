<?php
/**
 * ===================================================================
 * AURA URBANA - Configuración General de la Aplicación
 * Archivo: config/config.php
 * ===================================================================
 */

// Evitar acceso directo si no se define la constante de entrada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Configuración de la aplicación ----------------------------------
define('APP_NAME', 'Aura Urbana');
define('APP_NIT', '900.123.456-7');
define('APP_DIRECCION', 'Cra 25 # 18-40, Pasto, Nariño');
define('APP_TELEFONO', '(602) 731-4567');
define('APP_IVA', 0.19); // 19% IVA Colombia

// Ruta base del proyecto (ajustar el nombre de la carpeta si cambia)
define('BASE_URL', '/');
// --- Zona horaria -----------------------------------------------------
date_default_timezone_set('America/Bogota');

// --- Conexión a la base de datos --------------------------------------
require_once __DIR__ . '/db.php';

// --- Autoload sencillo de modelos y controladores ----------------------
spl_autoload_register(function ($clase) {
    $rutas = [
        __DIR__ . '/../models/' . $clase . '.php',
        __DIR__ . '/../controllers/' . $clase . '.php',
    ];
    foreach ($rutas as $ruta) {
        if (file_exists($ruta)) {
            require_once $ruta;
            return;
        }
    }
});

/**
 * Genera una URL absoluta dentro del proyecto
 */
function url(string $ruta = ''): string
{
    return BASE_URL . ltrim($ruta, '/');
}

/**
 * Redirecciona a una ruta interna del proyecto
 */
function redireccionar(string $ruta): void
{
    header('Location: ' . url($ruta));
    exit;
}

/**
 * Sanitiza cadenas de entrada
 */
function limpiar(string $dato): string
{
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

/**
 * Formatea un valor numérico como moneda en pesos colombianos
 */
function formatoMoneda(float $valor): string
{
    return '$ ' . number_format($valor, 0, ',', '.');
}
