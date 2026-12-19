<?php
/**
 * ===================================================================
 * AURA URBANA - Controlador de Productos (Inventario de ropa)
 * ===================================================================
 */
class ProductoController
{
    private Producto $productoModel;

    public function __construct()
    {
        $this->productoModel = new Producto();
    }

    public function index(string $busqueda = '', string $categoria = ''): array
    {
        return $this->productoModel->listar($busqueda, $categoria);
    }

    public function obtener(int $id): array|false
    {
        return $this->productoModel->obtenerPorId($id);
    }

    public function guardar(array $post): array
    {
        $datos = [
            'codigo'        => limpiar($post['codigo'] ?? ''),
            'nombre'        => limpiar($post['nombre'] ?? ''),
            'categoria'     => limpiar($post['categoria'] ?? ''),
            'talla'         => limpiar($post['talla'] ?? 'M'),
            'color'         => limpiar($post['color'] ?? ''),
            'descripcion'   => limpiar($post['descripcion'] ?? ''),
            'precio_compra' => (float) ($post['precio_compra'] ?? 0),
            'precio_venta'  => (float) ($post['precio_venta'] ?? 0),
            'stock'         => (int) ($post['stock'] ?? 0),
            'stock_minimo'  => (int) ($post['stock_minimo'] ?? 5),
        ];

        if ($datos['codigo'] === '' || $datos['nombre'] === '' || $datos['precio_venta'] <= 0) {
            return ['ok' => false, 'mensaje' => 'Código, nombre y precio de venta son obligatorios.'];
        }

        if ($this->productoModel->existeCodigo($datos['codigo'])) {
            return ['ok' => false, 'mensaje' => 'Ya existe un producto con ese código.'];
        }

        $this->productoModel->crear($datos);

        return ['ok' => true, 'mensaje' => 'Producto agregado al inventario correctamente.'];
    }

    public function actualizar(int $id, array $post): array
    {
        $datos = [
            'codigo'        => limpiar($post['codigo'] ?? ''),
            'nombre'        => limpiar($post['nombre'] ?? ''),
            'categoria'     => limpiar($post['categoria'] ?? ''),
            'talla'         => limpiar($post['talla'] ?? 'M'),
            'color'         => limpiar($post['color'] ?? ''),
            'descripcion'   => limpiar($post['descripcion'] ?? ''),
            'precio_compra' => (float) ($post['precio_compra'] ?? 0),
            'precio_venta'  => (float) ($post['precio_venta'] ?? 0),
            'stock'         => (int) ($post['stock'] ?? 0),
            'stock_minimo'  => (int) ($post['stock_minimo'] ?? 5),
        ];

        if ($datos['codigo'] === '' || $datos['nombre'] === '' || $datos['precio_venta'] <= 0) {
            return ['ok' => false, 'mensaje' => 'Código, nombre y precio de venta son obligatorios.'];
        }

        if ($this->productoModel->existeCodigo($datos['codigo'], $id)) {
            return ['ok' => false, 'mensaje' => 'Ya existe otro producto con ese código.'];
        }

        $this->productoModel->actualizar($id, $datos);

        return ['ok' => true, 'mensaje' => 'Producto actualizado correctamente.'];
    }

    public function eliminar(int $id): array
    {
        $this->productoModel->eliminar($id);
        return ['ok' => true, 'mensaje' => 'Producto eliminado del inventario.'];
    }
}
