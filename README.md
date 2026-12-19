# 🛍️ Aura Urbana — Sistema de Gestión Comercial y Facturación Web

Proyecto final formativo — **Tecnología en Análisis y Desarrollo de Sistemas de Información (SENA)**

Sistema web de gestión comercial y facturación electrónica digital para una tienda de ropa urbana, desarrollado bajo el patrón de arquitectura **MVC (Modelo-Vista-Controlador)** en **PHP puro**, con base de datos **MySQL/MariaDB**, interfaz **Bootstrap 5** (estilo AdminLTE) totalmente responsiva, y listo para desplegarse en un entorno **XAMPP**.

---

## 📋 Tabla de contenido

1. [Descripción del proyecto](#-descripción-del-proyecto)
2. [Módulos y funcionalidades](#-módulos-y-funcionalidades)
3. [Tecnologías utilizadas](#-tecnologías-utilizadas)
4. [Estructura del proyecto](#-estructura-del-proyecto)
5. [Requisitos previos](#-requisitos-previos)
6. [Guía de instalación paso a paso (XAMPP)](#-guía-de-instalación-paso-a-paso-xampp)
7. [Importar la base de datos](#-importar-la-base-de-datos)
8. [Credenciales de acceso por defecto](#-credenciales-de-acceso-por-defecto)
9. [Cómo clonar/descargar desde GitHub](#-cómo-clonardescargar-desde-github)
10. [Buenas prácticas y notas de seguridad](#-buenas-prácticas-y-notas-de-seguridad)
11. [Autor](#-autor)

---

## 📖 Descripción del proyecto

**Aura Urbana** es una aplicación web diseñada para digitalizar y optimizar los procesos comerciales de una tienda de ropa urbana: registro de clientes, control de inventario de prendas, generación de ventas y facturación electrónica digital, todo desde un panel administrativo moderno, intuitivo y adaptable a dispositivos móviles.

El sistema cuenta con **control de acceso por roles** (Administrador y Vendedor), un **dashboard** con métricas clave del negocio en tiempo real, y un módulo de **facturación digital** que permite generar, visualizar e imprimir/exportar comprobantes de venta en formato PDF directamente desde el navegador.

---

## 🧩 Módulos y funcionalidades

- **🔐 Autenticación y control de acceso:** login con contraseñas encriptadas (bcrypt), manejo de sesiones, roles (Administrador / Vendedor) y cierre de sesión seguro.
- **📊 Dashboard:** tarjetas con total de clientes, ingresos del mes, prendas en inventario, alertas de stock bajo y actividad de ventas recientes.
- **👥 Gestión de clientes (CRUD):** registro, listado paginado, buscador dinámico, edición, eliminación con confirmación modal y asignación opcional de credenciales de acceso al portal.
- **👕 Inventario de ropa (CRUD):** administración de prendas por código, categoría, talla, color, precio y stock, con alertas automáticas de stock bajo.
- **🧾 Ventas y facturación electrónica digital:** selección de cliente y prendas, cálculo automático de subtotal/IVA/total, generación de factura con encabezado de la tienda, NIT, ID de transacción, y exportación/impresión en PDF.
- **🔎 Búsqueda y filtrado:** filtros en tiempo real en los listados de clientes, inventario y facturas.

---

## 🛠️ Tecnologías utilizadas

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.x (Programación Orientada a Objetos, patrón MVC) |
| Base de datos | MySQL / MariaDB |
| Servidor local | XAMPP (Apache + MySQL) |
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| Framework UI | Bootstrap 5 + Bootstrap Icons (estilo AdminLTE) |
| Control de versiones | Git / GitHub |
| Acceso a datos | PDO (PHP Data Objects) con consultas preparadas |

---

## 📁 Estructura del proyecto

```
aura-urbana/
│
├── config/
│   ├── db.php              # Conexión PDO a MySQL
│   └── config.php          # Configuración general, sesiones y helpers
│
├── controllers/
│   ├── AuthController.php      # Login, logout, control de sesión y roles
│   ├── ClienteController.php   # CRUD de clientes
│   ├── ProductoController.php  # CRUD de inventario
│   └── VentaController.php     # Registro de ventas y facturación
│
├── models/
│   ├── Usuario.php         # Autenticación y gestión de usuarios
│   ├── Cliente.php         # Acceso a datos de clientes
│   ├── Producto.php        # Acceso a datos de inventario
│   └── Venta.php           # Registro transaccional de ventas
│
├── views/
│   ├── layout/
│   │   ├── header.php      # Encabezado + apertura de HTML
│   │   ├── sidebar.php     # Menú lateral de navegación
│   │   └── footer.php      # Cierre de HTML + scripts
│
├── assets/
│   ├── css/custom.css      # Estilos personalizados (tema AdminLTE)
│   └── js/custom.js        # Lógica de UI: sidebar, filtros, facturación
│
├── index.php                # Dashboard principal
├── login.php                # Formulario de inicio de sesión
├── logout.php                # Cierre de sesión
├── clientes.php              # Módulo de clientes (vista + acciones)
├── productos.php             # Módulo de inventario (vista + acciones)
├── ventas.php                 # Listado de ventas/facturas
├── nueva_venta.php            # Formulario de nueva factura
├── factura.php                 # Vista de factura digital (imprimible)
│
├── schema.sql                # Script SQL de la base de datos + datos de prueba
├── .gitignore
└── README.md
```

> **Nota:** el sistema utiliza un *autoload* sencillo (`spl_autoload_register`) definido en `config/config.php`, por lo que los modelos y controladores se cargan automáticamente sin necesidad de múltiples `require` manuales.

---

## ✅ Requisitos previos

- [XAMPP](https://www.apachefriends.org/es/index.html) con **PHP 8.0 o superior** y **MySQL/MariaDB**.
- Navegador web actualizado (Chrome, Edge, Firefox).
- (Opcional) [Git](https://git-scm.com/) instalado para clonar el repositorio.

---

## 🚀 Guía de instalación paso a paso (XAMPP)

### 1. Instalar XAMPP
Descarga e instala XAMPP desde el sitio oficial si aún no lo tienes.

### 2. Ubicar la carpeta del proyecto
Copia (o clona) la carpeta completa **`aura-urbana`** dentro del directorio `htdocs` de tu instalación de XAMPP:

- **Windows:** `C:\xampp\htdocs\aura-urbana`
- **Linux:** `/opt/lampp/htdocs/aura-urbana`
- **macOS:** `/Applications/XAMPP/htdocs/aura-urbana`

### 3. Iniciar los servicios
Abre el **Panel de Control de XAMPP** y activa los módulos:
- ✅ **Apache**
- ✅ **MySQL**

### 4. Configurar la conexión a la base de datos (si es necesario)
El archivo `config/db.php` ya viene configurado con los valores por defecto de XAMPP:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aura_urbana');
define('DB_USER', 'root');
define('DB_PASS', ''); // Vacío por defecto en XAMPP
```

Si tu instalación de MySQL usa un usuario o contraseña distintos, edítalos en este archivo.

### 5. Ajustar la URL base (opcional)
Si tu carpeta del proyecto tiene un nombre diferente a `aura-urbana`, actualiza la constante en `config/config.php`:

```php
define('BASE_URL', '/aura-urbana/');
```

---

## 🗄️ Importar la base de datos

1. Abre tu navegador y entra a **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Haz clic en la pestaña **"Importar"**.
3. Selecciona el archivo **`schema.sql`** incluido en la raíz del proyecto.
4. Presiona **"Continuar / Ejecutar"**.

Esto creará automáticamente:
- La base de datos `aura_urbana`.
- Las tablas: `usuarios`, `clientes`, `productos`, `ventas` y `detalle_ventas`.
- Datos de prueba (clientes, productos e inventario, y facturas de ejemplo).
- El usuario **administrador por defecto**.

> **Alternativa por línea de comandos:**
> ```bash
> mysql -u root -p < schema.sql
> ```

---

## 🔑 Credenciales de acceso por defecto

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `admin123` |
| Vendedor (demo) | `vendedor1` | `vendedor123` |

> ⚠️ **Importante:** estas credenciales son únicamente para fines de prueba y evaluación del proyecto formativo. Se recomienda cambiarlas antes de cualquier uso en un entorno real, ya que las contraseñas se almacenan cifradas con `password_hash()` (BCRYPT).

---

## 🌐 Cómo clonar/descargar desde GitHub

### Opción A — Clonar con Git

```bash
# 1. Clona el repositorio dentro de htdocs
cd C:\xampp\htdocs        # Windows (ajusta la ruta según tu SO)
git clone https://github.com/tu-usuario/aura-urbana.git

# 2. Ingresa a la carpeta del proyecto
cd aura-urbana
```

### Opción B — Descargar el ZIP

1. Entra al repositorio en GitHub.
2. Haz clic en **Code → Download ZIP**.
3. Descomprime el archivo dentro de la carpeta `htdocs` de XAMPP.
4. Asegúrate de que la carpeta se llame `aura-urbana` (o ajusta `BASE_URL` en `config/config.php` si le cambias el nombre).

### 3. Ejecutar el proyecto

Con Apache y MySQL activos en XAMPP, abre tu navegador y visita:

```
http://localhost/aura-urbana/login.php
```

¡Listo! Ya puedes iniciar sesión con las credenciales por defecto y comenzar a usar el sistema.

---

## 🔒 Buenas prácticas y notas de seguridad implementadas

- Contraseñas cifradas con `password_hash()` / `password_verify()` (BCRYPT).
- Consultas preparadas con **PDO** en todas las operaciones a la base de datos (previene inyección SQL).
- Sanitización de entradas de usuario (`htmlspecialchars`) para prevenir XSS.
- Regeneración del ID de sesión al iniciar sesión (previene *session fixation*).
- Transacciones SQL (`beginTransaction` / `commit` / `rollBack`) en el registro de ventas, garantizando que la factura y el descuento de inventario se realicen de forma atómica.
- Control de acceso por sesión en todas las vistas internas (`AuthController::verificarSesion()`).

---

## 👨‍💻 Autor

Proyecto desarrollado como trabajo final del programa **Tecnología en Análisis y Desarrollo de Sistemas de Información — SENA**.

**Aura Urbana** © 2026 — Todos los derechos reservados.
