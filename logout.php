<?php
/**
 * ===================================================================
 * AURA URBANA - Cierre de sesión
 * ===================================================================
 */
require_once __DIR__ . '/config/config.php';

(new AuthController())->logout();
