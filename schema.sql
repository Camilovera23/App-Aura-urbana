-- =====================================================================
-- AURA URBANA - Sistema de Gestión Comercial y Facturación Web
-- Script de creación de Base de Datos (MySQL / MariaDB - XAMPP)
-- =====================================================================
-- Autor: Proyecto Formativo SENA - Tecnología en Análisis y Desarrollo
--        de Sistemas de Información
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "-05:00";
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Creación de la base de datos
-- ---------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `aura_urbana`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `aura_urbana`;

-- =====================================================================
-- TABLA: usuarios
-- Usuarios internos del sistema (Administradores y Vendedores) y
-- también usuarios de tipo cliente/suscriptor con acceso al portal.
-- =====================================================================
CREATE TABLE `usuarios` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre`        VARCHAR(100)        NOT NULL,
    `usuario`       VARCHAR(50)         NOT NULL UNIQUE,
    `correo`        VARCHAR(120)        DEFAULT NULL,
    `password`      VARCHAR(255)        NOT NULL,
    `rol`           ENUM('administrador','vendedor','cliente') NOT NULL DEFAULT 'vendedor',
    `estado`        TINYINT(1)          NOT NULL DEFAULT 1 COMMENT '1=Activo, 0=Inactivo',
    `ultimo_acceso` DATETIME            DEFAULT NULL,
    `created_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- TABLA: clientes
-- Registro de clientes de la tienda (pueden o no tener usuario/portal)
-- =====================================================================
CREATE TABLE `clientes` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `usuario_id`    INT UNSIGNED        DEFAULT NULL COMMENT 'FK opcional a usuarios (acceso portal cliente)',
    `tipo_documento` ENUM('CC','TI','CE','NIT','PAS') NOT NULL DEFAULT 'CC',
    `documento`     VARCHAR(20)         NOT NULL UNIQUE,
    `nombres`       VARCHAR(100)        NOT NULL,
    `apellidos`     VARCHAR(100)        NOT NULL,
    `telefono`      VARCHAR(20)         DEFAULT NULL,
    `direccion`     VARCHAR(150)        DEFAULT NULL,
    `correo`        VARCHAR(120)        DEFAULT NULL,
    `estado`        TINYINT(1)          NOT NULL DEFAULT 1 COMMENT '1=Activo, 0=Inactivo',
    `created_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_clientes_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- TABLA: productos
-- Inventario de prendas de ropa urbana
-- =====================================================================
CREATE TABLE `productos` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `codigo`        VARCHAR(20)         NOT NULL UNIQUE,
    `nombre`        VARCHAR(120)        NOT NULL,
    `categoria`     ENUM('Camisetas','Pantalones','Chaquetas','Accesorios','Buzos','Gorras','Calzado') NOT NULL,
    `talla`         ENUM('XS','S','M','L','XL','XXL','Unica') NOT NULL DEFAULT 'M',
    `color`         VARCHAR(40)         NOT NULL,
    `descripcion`   VARCHAR(255)        DEFAULT NULL,
    `precio_compra` DECIMAL(10,2)       NOT NULL DEFAULT 0,
    `precio_venta`  DECIMAL(10,2)       NOT NULL,
    `stock`         INT UNSIGNED        NOT NULL DEFAULT 0,
    `stock_minimo`  INT UNSIGNED        NOT NULL DEFAULT 5,
    `imagen`        VARCHAR(255)        DEFAULT NULL,
    `estado`        TINYINT(1)          NOT NULL DEFAULT 1 COMMENT '1=Activo, 0=Descontinuado',
    `created_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- TABLA: ventas
-- Cabecera de la factura de venta
-- =====================================================================
CREATE TABLE `ventas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `numero_factura`    VARCHAR(20)     NOT NULL UNIQUE,
    `cliente_id`        INT UNSIGNED    NOT NULL,
    `usuario_id`        INT UNSIGNED    NOT NULL COMMENT 'Vendedor que registra la venta',
    `fecha`             DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `subtotal`          DECIMAL(12,2)   NOT NULL DEFAULT 0,
    `iva`                DECIMAL(12,2)   NOT NULL DEFAULT 0,
    `total`             DECIMAL(12,2)   NOT NULL DEFAULT 0,
    `metodo_pago`       ENUM('Efectivo','Tarjeta','Transferencia','Otro') NOT NULL DEFAULT 'Efectivo',
    `estado`            ENUM('Pagada','Anulada','Pendiente') NOT NULL DEFAULT 'Pagada',
    `observaciones`     VARCHAR(255)    DEFAULT NULL,
    `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_ventas_cliente`
        FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ventas_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- TABLA: detalle_ventas
-- Detalle de las prendas incluidas en cada factura
-- =====================================================================
CREATE TABLE `detalle_ventas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `venta_id`          INT UNSIGNED    NOT NULL,
    `producto_id`       INT UNSIGNED    NOT NULL,
    `cantidad`          INT UNSIGNED    NOT NULL DEFAULT 1,
    `precio_unitario`   DECIMAL(10,2)   NOT NULL,
    `subtotal`          DECIMAL(12,2)   NOT NULL,
    CONSTRAINT `fk_detalle_venta`
        FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_detalle_producto`
        FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- DATOS DE PRUEBA (SEED)
-- =====================================================================

-- ---------------------------------------------------------------------
-- Usuario administrador por defecto -> usuario: admin | clave: admin123
-- Usuario vendedor de prueba        -> usuario: vendedor1 | clave: vendedor123
-- (Los hashes fueron generados con password_hash() de PHP - BCRYPT)
-- ---------------------------------------------------------------------
INSERT INTO `usuarios` (`nombre`, `usuario`, `correo`, `password`, `rol`, `estado`) VALUES
('Administrador General', 'admin', 'admin@auraurbana.com', '$2y$10$ZVpOrqb39pg5tFYDaePjpeNufWJW0r.qM3PFJLjOqQUgxHfd/2PKG', 'administrador', 1),
('Laura Gómez', 'vendedor1', 'laura.gomez@auraurbana.com', '$2y$10$zfyX3fGeR88tnZwyRxfp5.KRznih6imDn3Go/EXtOTRsE11e5JIK.', 'vendedor', 1);

-- ---------------------------------------------------------------------
-- Clientes de prueba
-- ---------------------------------------------------------------------
INSERT INTO `clientes` (`tipo_documento`, `documento`, `nombres`, `apellidos`, `telefono`, `direccion`, `correo`, `estado`) VALUES
('CC', '1093456789', 'Camilo', 'Rodríguez Pérez', '3216549870', 'Cra 20 # 15-30, Pasto', 'camilo.rodriguez@mail.com', 1),
('CC', '1087654321', 'Valentina', 'Muñoz Ortega', '3124567890', 'Calle 18 # 22-10, Pasto', 'valentina.munoz@mail.com', 1),
('TI', '1102233445', 'Santiago', 'López Bravo', '3009876543', 'Av. Panamericana # 5-40, Pasto', 'santiago.lopez@mail.com', 1),
('CC', '1076543219', 'Mariana', 'Chamorro Delgado', '3187654321', 'Barrio Centro, Cll 12 # 8-19, Pasto', 'mariana.chamorro@mail.com', 1);

-- ---------------------------------------------------------------------
-- Productos / Inventario de prueba
-- ---------------------------------------------------------------------
INSERT INTO `productos` (`codigo`, `nombre`, `categoria`, `talla`, `color`, `descripcion`, `precio_compra`, `precio_venta`, `stock`, `stock_minimo`, `estado`) VALUES
('CAM-001', 'Camiseta Oversize Urban Basic', 'Camisetas', 'M', 'Negro', 'Camiseta oversize 100% algodón', 25000, 45000, 30, 5, 1),
('CAM-002', 'Camiseta Estampada Street Art', 'Camisetas', 'L', 'Blanco', 'Camiseta con estampado urbano', 27000, 49900, 20, 5, 1),
('PAN-001', 'Pantalón Cargo Urban Fit', 'Pantalones', 'M', 'Verde Militar', 'Pantalón cargo con bolsillos laterales', 55000, 99900, 15, 5, 1),
('PAN-002', 'Jean Slim Fit Street', 'Pantalones', 'L', 'Azul Oscuro', 'Jean corte slim para uso urbano', 48000, 89900, 4, 5, 1),
('CHA-001', 'Chaqueta Bomber Urban', 'Chaquetas', 'M', 'Negro', 'Chaqueta bomber estilo urbano', 80000, 149900, 10, 3, 1),
('CHA-002', 'Chaqueta Denim Oversize', 'Chaquetas', 'L', 'Azul Claro', 'Chaqueta de jean oversize', 75000, 139900, 2, 3, 1),
('ACC-001', 'Gorra Snapback Aura', 'Accesorios', 'Unica', 'Negro/Blanco', 'Gorra plana ajustable', 15000, 35000, 40, 10, 1),
('ACC-002', 'Riñonera Urban Pack', 'Accesorios', 'Unica', 'Gris', 'Riñonera resistente al agua', 20000, 42000, 3, 5, 1),
('BUZ-001', 'Buzo Hoodie Aura Urbana', 'Buzos', 'XL', 'Gris Jaspe', 'Buzo con capota y bolsillo canguro', 45000, 89900, 18, 5, 1),
('GOR-001', 'Gorra Trucker Retro', 'Gorras', 'Unica', 'Beige', 'Gorra estilo trucker malla trasera', 14000, 32000, 25, 8, 1);

-- ---------------------------------------------------------------------
-- Ventas de prueba (facturas)
-- ---------------------------------------------------------------------
INSERT INTO `ventas` (`numero_factura`, `cliente_id`, `usuario_id`, `fecha`, `subtotal`, `iva`, `total`, `metodo_pago`, `estado`) VALUES
('FAC-000001', 1, 1, NOW() - INTERVAL 3 DAY, 94900, 18031, 112931, 'Efectivo', 'Pagada'),
('FAC-000002', 2, 2, NOW() - INTERVAL 1 DAY, 149900, 28481, 178381, 'Tarjeta', 'Pagada'),
('FAC-000003', 3, 1, NOW(), 77000, 14630, 91630, 'Transferencia', 'Pagada');

-- ---------------------------------------------------------------------
-- Detalle de ventas de prueba
-- ---------------------------------------------------------------------
INSERT INTO `detalle_ventas` (`venta_id`, `producto_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 1, 45000, 45000),
(1, 7, 1, 35000, 35000),
(1, 10, 1, 14900, 14900),
(2, 5, 1, 149900, 149900),
(3, 2, 1, 49900, 49900),
(3, 9, 1, 27100, 27100);

-- =====================================================================
-- FIN DEL SCRIPT
-- =====================================================================
